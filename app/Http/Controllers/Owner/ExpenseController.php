<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\BusinessUser;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExpenseController extends Controller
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

    private function findExpense(Expense $expense): Expense
    {
        abort_unless(
            $expense->business_id === $this->businessId(),
            403
        );

        return $expense;
    }

    // Expense List
    public function index(Request $request)
    {
        $businessId = $this->businessId();

        $query = Expense::where('business_id', $businessId)
            ->with(['category', 'creator']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('reference', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('expense_category_id', $request->category_id);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('expense_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('expense_date', '<=', $request->to_date);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        $totalAmount = (clone $query)->sum('amount');

        $expenses = $query->latest('expense_date')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        $categories = ExpenseCategory::where('business_id', $businessId)
            ->orderBy('name')
            ->get();

        return view('backend.owner.expenses.index', compact(
            'expenses',
            'categories',
            'totalAmount'
        ));
    }

    // Add Expense Form
    public function create()
    {
        $businessId = $this->businessId();

        $categories = ExpenseCategory::where('business_id', $businessId)
            ->where('status', true)
            ->orderBy('name')
            ->get();

        return view('backend.owner.expenses.create', compact('categories'));
    }

    // Store Expense
    public function store(Request $request)
    {
        $businessId = $this->businessId();

        $validated = $request->validate([
            'expense_category_id' => [
                'required',
                Rule::exists('expense_categories', 'id')
                    ->where('business_id', $businessId)
                    ->where('status', true),
            ],
            'title' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:999999999999'],
            'expense_date' => ['required', 'date'],
            'payment_method' => [
                'required',
                Rule::in(['cash', 'bkash', 'nagad', 'bank', 'other']),
            ],
            'reference' => ['nullable', 'string', 'max:255'],
            'note' => ['nullable', 'string'],
        ]);

        $expense = Expense::create([
            'business_id' => $businessId,
            'expense_category_id' => $validated['expense_category_id'],
            'title' => $validated['title'],
            'amount' => $validated['amount'],
            'expense_date' => $validated['expense_date'],
            'payment_method' => $validated['payment_method'],
            'reference' => $validated['reference'] ?? null,
            'note' => $validated['note'] ?? null,
            'created_by' => auth()->id(),
        ]);

        return redirect()
            ->route('owner.expenses.show', $expense->id)
            ->with('success', 'Expense added successfully.');
    }

    // Expense Details
    public function show(Expense $expense)
    {
        $expense = $this->findExpense($expense);

        $expense->load(['category', 'creator']);

        return view('backend.owner.expenses.show', compact('expense'));
    }

    // Edit Form
    public function edit(Expense $expense)
    {
        $expense = $this->findExpense($expense);

        $businessId = $this->businessId();

        $categories = ExpenseCategory::where('business_id', $businessId)
            ->where(function ($query) use ($expense) {
                $query->where('status', true)
                    ->orWhere('id', $expense->expense_category_id);
            })
            ->orderBy('name')
            ->get();

        return view('backend.owner.expenses.edit', compact(
            'expense',
            'categories'
        ));
    }

    // Update Expense
    public function update(Request $request, Expense $expense)
    {
        $expense = $this->findExpense($expense);

        $businessId = $this->businessId();

        $validated = $request->validate([
            'expense_category_id' => [
                'required',
                Rule::exists('expense_categories', 'id')
                    ->where('business_id', $businessId),
            ],
            'title' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:999999999999'],
            'expense_date' => ['required', 'date'],
            'payment_method' => [
                'required',
                Rule::in(['cash', 'bkash', 'nagad', 'bank', 'other']),
            ],
            'reference' => ['nullable', 'string', 'max:255'],
            'note' => ['nullable', 'string'],
        ]);

        $category = ExpenseCategory::where('business_id', $businessId)
            ->findOrFail($validated['expense_category_id']);

        abort_unless(
            $category->status || $category->id == $expense->expense_category_id,
            422,
            'Inactive category cannot be selected.'
        );

        $expense->update($validated);

        return redirect()
            ->route('owner.expenses.show', $expense->id)
            ->with('success', 'Expense updated successfully.');
    }

    // Delete Expense
    public function destroy(Expense $expense)
    {
        $expense = $this->findExpense($expense);

        $expense->delete();

        return redirect()
            ->route('owner.expenses.index')
            ->with('success', 'Expense deleted successfully.');
    }

 
}
