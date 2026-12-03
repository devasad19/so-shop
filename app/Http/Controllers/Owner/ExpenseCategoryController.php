<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExpenseCategoryController extends Controller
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

    public function index(Request $request)
    {
        $businessId = $this->businessId();

        $query = ExpenseCategory::where('business_id', $businessId)
            ->withCount('expenses');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('name', 'like', "%{$search}%");
        }

        $categories = $query->latest()->paginate(15);

        return view('backend.owner.expense-categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $businessId = $this->businessId();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('expense_categories', 'name')
                    ->where('business_id', $businessId),
            ],
            'description' => ['nullable', 'string'],
        ]);

        ExpenseCategory::create([
            'business_id' => $businessId,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'status' => true,
        ]);

        return redirect()
            ->route('owner.expenses.categories.index')
            ->with('success', 'Expense category created successfully.');
    }

    public function edit(ExpenseCategory $category)
    {
        $this->authorizeCategory($category);

        $categories = ExpenseCategory::where(
            'business_id',
            $this->businessId()
        )->withCount('expenses')->latest()->paginate(15);

        return view('backend.owner.expense-categories.index', compact(
            'categories',
            'category'
        ));
    }

    public function update(Request $request, ExpenseCategory $category)
    {
        $this->authorizeCategory($category);

        $businessId = $this->businessId();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('expense_categories', 'name')
                    ->where('business_id', $businessId)
                    ->ignore($category->id),
            ],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'boolean'],
        ]);

        $category->update($validated);

        return redirect()
            ->route('owner.expenses.categories.index')
            ->with('success', 'Expense category updated successfully.');
    }

    public function destroy(ExpenseCategory $category)
    {
        $this->authorizeCategory($category);

        if ($category->expenses()->exists()) {
            return back()->with(
                'error',
                'এই Category-তে Expense রয়েছে। তাই এটি Delete করা যাবে না।'
            );
        }

        $category->delete();

        return redirect()
            ->route('owner.expenses.categories.index')
            ->with('success', 'Expense category deleted successfully.');
    }

    private function authorizeCategory(ExpenseCategory $category): void
    {
        abort_unless(
            $category->business_id === $this->businessId(),
            403
        );
    }
}