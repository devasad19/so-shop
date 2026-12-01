<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\BusinessUser;
use App\Models\Customer;
use App\Models\CustomerDueCollection;
use App\Models\Sale;
use App\Models\SalePayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CustomerDueController extends Controller
{
    private function businessId(): int
    {
        $membership = BusinessUser::where('user_id', auth()->id())
            ->where('role', 'owner')
            ->where('status', 'active')
            ->first();

        abort_unless($membership, 403);

        return (int) $membership->business_id;
    }

    /**
     * Customer Due List
     */
    public function index(Request $request)
    {
        $businessId = $this->businessId();

        $customers = Customer::where('business_id', $businessId)
            ->where('status', true)
            ->whereHas('sales', function ($query) use ($businessId) {
                $query->where('business_id', $businessId)
                    ->where('due_amount', '>', 0);
            })
            ->withSum([
                'sales as total_sale' => function ($query) use ($businessId) {
                    $query->where('business_id', $businessId)
                        ->where('due_amount', '>', 0);
                }
            ], 'total')
            ->withSum([
                'sales as total_paid' => function ($query) use ($businessId) {
                    $query->where('business_id', $businessId)
                        ->where('due_amount', '>', 0);
                }
            ], 'paid_amount')
            ->withSum([
                'sales as total_due' => function ($query) use ($businessId) {
                    $query->where('business_id', $businessId)
                        ->where('due_amount', '>', 0);
                }
            ], 'due_amount')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $totalDue = Sale::where('business_id', $businessId)
            ->whereNotNull('customer_id')
            ->where('due_amount', '>', 0)
            ->sum('due_amount');

        return view('backend.owner.customer_due.index', compact(
            'customers',
            'totalDue'
        ));
    }

    /**
     * Customer Due Collection Form
     */
    public function create(Customer $customer)
    {
        $businessId = $this->businessId();

        abort_unless(
            $customer->business_id == $businessId,
            404
        );

        $sales = Sale::where('business_id', $businessId)
            ->where('customer_id', $customer->id)
            ->where('due_amount', '>', 0)
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        abort_if($sales->isEmpty(), 404);

        $totalDue = $sales->sum('due_amount');

        return view('backend.owner.customer_due.create', compact(
            'customer',
            'sales',
            'totalDue'
        ));
    }

    /**
     * Save Customer Due Collection
     */
    public function store(Request $request, Customer $customer)
    {
        $businessId = $this->businessId();

        abort_unless(
            $customer->business_id == $businessId,
            404
        );

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => [
                'required',
                Rule::in(['cash', 'bkash', 'nagad', 'bank', 'other']),
            ],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $collection = DB::transaction(function () use (
            $validated,
            $businessId,
            $customer
        ) {
            // Lock customer dues for safe collection
            $sales = Sale::where('business_id', $businessId)
                ->where('customer_id', $customer->id)
                ->where('due_amount', '>', 0)
                ->orderBy('created_at')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $totalDue = (float) $sales->sum('due_amount');

            $amount = round((float) $validated['amount'], 2);

            if ($totalDue <= 0 || $amount > $totalDue) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'amount' => 'Collection amount cannot exceed the current customer due.',
                ]);
            }

            // Create collection receipt record
            $collection = CustomerDueCollection::create([
                'business_id' => $businessId,
                'customer_id' => $customer->id,
                'receipt_number' => 'CD-' . now()->format('Ymd') . '-' . strtoupper(\Illuminate\Support\Str::random(8)),
                'amount' => $amount,
                'payment_method' => $validated['payment_method'],
                'note' => $validated['note'] ?? null,
                'received_by' => auth()->id(),
            ]);

            $remaining = $amount;

            // FIFO allocation: oldest due sale first
            foreach ($sales as $sale) {
                if ($remaining <= 0) {
                    break;
                }

                $saleDue = round((float) $sale->due_amount, 2);

                $allocated = min($remaining, $saleDue);

                if ($allocated <= 0) {
                    continue;
                }

                SalePayment::create([
                    'sale_id' => $sale->id,
                    'customer_due_collection_id' => $collection->id,
                    'amount' => $allocated,
                    'payment_method' => $validated['payment_method'],
                    'note' => $validated['note'] ?? null,
                    'received_by' => auth()->id(),
                ]);

                $sale->paid_amount = round(
                    (float) $sale->paid_amount + $allocated,
                    2
                );

                $sale->due_amount = round(
                    (float) $sale->due_amount - $allocated,
                    2
                );

                if ($sale->due_amount <= 0) {
                    $sale->due_amount = 0;
                }

                $sale->save();

                $remaining = round($remaining - $allocated, 2);
            }

            $remainingCustomerDue = Sale::where('business_id', $businessId)
                ->where('customer_id', $customer->id)
                ->where('due_amount', '>', 0)
                ->sum('due_amount');

            $collection->due_after = round((float) $remainingCustomerDue, 2);
            $collection->save();




            return $collection;
        });

        return redirect()
            ->route('owner.customer-due.receipt', $collection)
            ->with('success', 'Customer due collected successfully.');
    }

    /**
     * Collection Receipt
     */
    public function receipt(CustomerDueCollection $collection)
    {
        $businessId = $this->businessId();

        abort_unless(
            $collection->business_id == $businessId,
            404
        );

        $collection->load([
            'customer',
            'receiver',
            'payments.sale',
        ]);

        return view('backend.owner.customer_due.receipt', compact(
            'collection'
        ));
    }
}
