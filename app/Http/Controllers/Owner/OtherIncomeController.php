<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\BusinessUser;
use App\Models\OtherIncome;
use Illuminate\Http\Request;

class OtherIncomeController extends Controller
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

    private function findIncome(OtherIncome $income): OtherIncome
    {
        abort_unless(
            $income->business_id == $this->businessId(),
            404
        );

        return $income;
    }

    public function index(Request $request)
    {
        $businessId = $this->businessId();

        $query = OtherIncome::where('business_id', $businessId)
            ->with('creator');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('reference', 'like', "%{$search}%");
            });
        }

        if ($request->filled('from_date')) {
            $query->whereDate('income_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('income_date', '<=', $request->to_date);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        $totalAmount = (clone $query)->sum('amount');

        $incomes = $query->latest('income_date')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('backend.owner.other-incomes.index', compact(
            'incomes',
            'totalAmount'
        ));
    }

    public function create()
    {
        return view('backend.owner.other-incomes.create');
    }

    public function store(Request $request)
    {
        $businessId = $this->businessId();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'amount' => 'required|numeric|gt:0|max:999999999999',
            'income_date' => 'required|date',
            'payment_method' => 'required|in:cash,bkash,nagad,bank,other',
            'reference' => 'nullable|string|max:255',
            'note' => 'nullable|string|max:2000',
        ]);

        OtherIncome::create(array_merge($validated, [
            'business_id' => $businessId,
            'created_by' => auth()->id(),
        ]));

        return redirect()
            ->route('owner.other-incomes.index')
            ->with('success', 'অন্যান্য আয় সফলভাবে যোগ হয়েছে।');
    }

    public function show(OtherIncome $otherIncome)
    {
        $income = $this->findIncome($otherIncome);

        $income->load('creator');

        return view('backend.owner.other-incomes.show', compact('income'));
    }

    public function edit(OtherIncome $otherIncome)
    {
        $income = $this->findIncome($otherIncome);

        return view('backend.owner.other-incomes.edit', compact('income'));
    }

    public function update(Request $request, OtherIncome $otherIncome)
    {
        $income = $this->findIncome($otherIncome);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'amount' => 'required|numeric|gt:0|max:999999999999',
            'income_date' => 'required|date',
            'payment_method' => 'required|in:cash,bkash,nagad,bank,other',
            'reference' => 'nullable|string|max:255',
            'note' => 'nullable|string|max:2000',
        ]);

        $income->update($validated);

        return redirect()
            ->route('owner.other-incomes.index')
            ->with('success', 'আয়ের তথ্য আপডেট হয়েছে।');
    }

    public function destroy(OtherIncome $otherIncome)
    {
        $income = $this->findIncome($otherIncome);

        $income->delete();

        return redirect()
            ->route('owner.other-incomes.index')
            ->with('success', 'আয়ের তথ্য মুছে ফেলা হয়েছে।');
    }
}