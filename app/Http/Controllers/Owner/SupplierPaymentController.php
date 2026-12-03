<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use App\Models\ShopPurchase;
use App\Models\SupplierPayment;
use App\Models\SupplierPaymentAllocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SupplierPaymentController extends Controller
{
    private function businessId(): int
    {
        $membership = \App\Models\BusinessUser::where('user_id', auth()->id())
            ->where('role', 'owner')
            ->where('status', 'active')
            ->first();

        abort_unless($membership, 403);

        return (int) $membership->business_id;
    }

    /*
    |--------------------------------------------------------------------------
    | Supplier Due List
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $businessId = $this->businessId();

        $query = Supplier::where('business_id', $businessId)
            ->withSum('purchases as total_purchase', 'total_amount')
            ->withSum('purchases as total_paid', 'paid_amount')
            ->withSum('purchases as total_due', 'due_amount');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $suppliers = $query
            ->whereHas('purchases', function ($q) {
                $q->where('due_amount', '>', 0);
            })
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('backend.owner.supplier-payments.index', compact('suppliers'));
    }


public function ledgerIndex(Request $request)
{
    $businessId = $this->businessId();

    $query = Supplier::where('business_id', $businessId);

    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%");
        });
    }

    $suppliers = $query->latest()->paginate(15);

    return view('backend.owner.supplier-payments.ledger-index', compact('suppliers'));
}


    /*
    |--------------------------------------------------------------------------
    | Create Payment
    |--------------------------------------------------------------------------
    */

    public function create(Supplier $supplier)
    {
        $businessId = $this->businessId();

        abort_unless((int) $supplier->business_id === $businessId, 404);

        $purchases = ShopPurchase::where('business_id', $businessId)
            ->where('supplier_id', $supplier->id)
            ->where('due_amount', '>', 0)
            ->with('shopProduct.product')
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        $totalDue = round((float) $purchases->sum('due_amount'), 2);

        abort_if($totalDue <= 0, 404, 'এই Supplier-এর কোনো বকেয়া নেই।');

        return view(
            'backend.owner.supplier-payments.create',
            compact('supplier', 'purchases', 'totalDue')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Store Supplier Payment
    |--------------------------------------------------------------------------
    */

    public function store(Request $request, Supplier $supplier)
    {
        $businessId = $this->businessId();

        abort_unless((int) $supplier->business_id === $businessId, 404);

        $validated = $request->validate([
            'amount' => [
                'required',
                'numeric',
                'gt:0',
                'decimal:0,2',
            ],

            'payment_method' => [
                'required',
                Rule::in(['cash', 'bkash', 'nagad', 'bank', 'other']),
            ],

            'note' => [
                'nullable',
                'string',
                'max:500',
            ],
        ]);

        $payment = DB::transaction(function () use (
            $validated,
            $supplier,
            $businessId
        ) {
            // Supplier lock
            $lockedSupplier = Supplier::where('business_id', $businessId)
                ->whereKey($supplier->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Oldest due purchases first (FIFO)
            $purchases = ShopPurchase::where('business_id', $businessId)
                ->where('supplier_id', $lockedSupplier->id)
                ->where('due_amount', '>', 0)
                ->orderBy('created_at')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $totalDue = round((float) $purchases->sum('due_amount'), 2);
            $amount = round((float) $validated['amount'], 2);

            if ($amount > $totalDue) {
                throw ValidationException::withMessages([
                    'amount' => 'পরিশোধের পরিমাণ মোট বকেয়ার বেশি হতে পারবে না। বর্তমান বকেয়া: ' . number_format($totalDue, 2),
                ]);
            }

            // Create payment
            $payment = SupplierPayment::create([
                'business_id' => $businessId,
                'supplier_id' => $lockedSupplier->id,

                'receipt_number' => 'SP-' . now()->format('YmdHis')
                    . '-' . Str::upper(Str::random(5)),

                'amount' => $amount,
                'payment_method' => $validated['payment_method'],
                'note' => $validated['note'] ?? null,
                'created_by' => auth()->id(),
            ]);

            // Allocate payment to oldest purchases
            $remaining = $amount;

            foreach ($purchases as $purchase) {
                if ($remaining <= 0) {
                    break;
                }

                $purchaseDue = round((float) $purchase->due_amount, 2);

                if ($purchaseDue <= 0) {
                    continue;
                }

                $allocated = min($remaining, $purchaseDue);
                $allocated = round($allocated, 2);

                SupplierPaymentAllocation::create([
                    'supplier_payment_id' => $payment->id,
                    'shop_purchase_id' => $purchase->id,
                    'amount' => $allocated,
                ]);

                $newPaid = round((float) $purchase->paid_amount + $allocated, 2);
                $newDue = round((float) $purchase->total_amount - $newPaid, 2);

                $purchase->paid_amount = $newPaid;
                $purchase->due_amount = max(0, $newDue);

                $purchase->payment_status = $purchase->due_amount <= 0
                    ? 'paid'
                    : 'partial';

                $purchase->save();

                $remaining = round($remaining - $allocated, 2);
            }

            if ($remaining > 0) {
                throw ValidationException::withMessages([
                    'amount' => 'পেমেন্ট সম্পূর্ণভাবে Purchase-এর সঙ্গে সমন্বয় করা যায়নি।',
                ]);
            }

            return $payment;
        });

        return redirect()
            ->route('owner.supplier-payments.receipt', $payment->id)
            ->with('success', 'Supplier Payment সফলভাবে সংরক্ষিত হয়েছে।');
    }

    /*
    |--------------------------------------------------------------------------
    | Payment History
    |--------------------------------------------------------------------------
    */

    public function history(Request $request)
    {
        $businessId = $this->businessId();

        $query = SupplierPayment::with(['supplier', 'creator'])
            ->where('business_id', $businessId);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('receipt_number', 'like', "%{$search}%")
                    ->orWhereHas('supplier', function ($supplierQuery) use ($search) {
                        $supplierQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        $payments = $query
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('backend.owner.supplier-payments.history', compact('payments'));
    }

    /*
    |--------------------------------------------------------------------------
    | Supplier Ledger
    |--------------------------------------------------------------------------
    */

    public function ledger(Supplier $supplier, Request $request)
    {
        $businessId = $this->businessId();

        abort_unless((int) $supplier->business_id === $businessId, 404);

        $purchases = ShopPurchase::with('shopProduct.product')
            ->where('business_id', $businessId)
            ->where('supplier_id', $supplier->id)
            ->get()
            ->map(function ($purchase) {
                return [
                    'date' => $purchase->created_at,
                    'id' => $purchase->id,
                    'type' => 'purchase',
                    'reference' => 'Purchase #' . $purchase->id,
                    'description' => $purchase->shopProduct?->product?->name ?? 'Product Purchase',
                    'debit' => (float) $purchase->total_amount,
                    'credit' => 0,
                    'receipt_id' => null,
                ];
            });

        $payments = SupplierPayment::where('business_id', $businessId)
            ->where('supplier_id', $supplier->id)
            ->get()
            ->map(function ($payment) {
                return [
                    'date' => $payment->created_at,
                    'id' => $payment->id,
                    'type' => 'payment',
                    'reference' => $payment->receipt_number,
                    'description' => 'Supplier Payment',
                    'debit' => 0,
                    'credit' => (float) $payment->amount,
                    'receipt_id' => $payment->id,
                ];
            });

        $entries = $purchases
            ->concat($payments)
            ->sortBy(function ($entry) {
                return $entry['date']->format('Y-m-d H:i:s')
                    . '-' . str_pad((string) $entry['id'], 12, '0', STR_PAD_LEFT);
            })
            ->values();

        $balance = 0;

        $entries = $entries->map(function ($entry) use (&$balance) {
            $balance = round(
                $balance + $entry['debit'] - $entry['credit'],
                2
            );

            $entry['balance'] = $balance;

            return $entry;
        });

        $totalPurchase = round((float) $purchases->sum('debit'), 2);
        $totalPayment = round((float) $payments->sum('credit'), 2);

        return view('backend.owner.supplier-payments.ledger', compact(
            'supplier',
            'entries',
            'totalPurchase',
            'totalPayment',
            'balance'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Payment Receipt
    |--------------------------------------------------------------------------
    */

    public function receipt(SupplierPayment $payment)
    {
        $businessId = $this->businessId();

        abort_unless((int) $payment->business_id === $businessId, 404);

        $payment->load([
            'supplier',
            'creator',
            'allocations.purchase.shopProduct.product',
        ]);

        return view('backend.owner.supplier-payments.receipt', compact('payment'));
    }
}