<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\BusinessUser;
use App\Models\Sale;
use App\Models\OtherIncome;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class IncomeExpenseController extends Controller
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

    private function dateRange(Request $request): array
    {
        $request->validate([
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
        ]);

        return [
            $request->input('from_date', now()->startOfMonth()->toDateString()),
            $request->input('to_date', now()->endOfMonth()->toDateString()),
        ];
    }

    /**
     * Dashboard
     */
    public function index(Request $request)
    {
        $businessId = $this->businessId();

        [$fromDate, $toDate] = $this->dateRange($request);

        $salesQuery = Sale::where('business_id', $businessId)
            ->where('status', 'completed')
            ->whereDate('created_at', '>=', $fromDate)
            ->whereDate('created_at', '<=', $toDate);

        $salesTotal = (clone $salesQuery)->sum('total');

        // COGS = Quantity x Per Unit Purchase Cost
        $cogs = DB::table('sale_items')
            ->join('sales', 'sales.id', '=', 'sale_items.sale_id')
            ->where('sales.business_id', $businessId)
            ->where('sales.status', 'completed')
            ->whereDate('sales.created_at', '>=', $fromDate)
            ->whereDate('sales.created_at', '<=', $toDate)
            ->selectRaw('COALESCE(SUM(sale_items.quantity * sale_items.purchase_cost), 0) as total')
            ->value('total');

        $otherIncome = OtherIncome::where('business_id', $businessId)
            ->whereDate('income_date', '>=', $fromDate)
            ->whereDate('income_date', '<=', $toDate)
            ->sum('amount');

        $expense = Expense::where('business_id', $businessId)
            ->whereDate('expense_date', '>=', $fromDate)
            ->whereDate('expense_date', '<=', $toDate)
            ->sum('amount');

        $grossProfit = $salesTotal - $cogs;

        $netProfit = $grossProfit + $otherIncome - $expense;

        $recentSales = (clone $salesQuery)
            ->latest('id')
            ->take(5)
            ->get();

        $recentIncomes = OtherIncome::where('business_id', $businessId)
            ->whereBetween('income_date', [$fromDate, $toDate])
            ->latest('income_date')
            ->take(5)
            ->get();

        $recentExpenses = Expense::with('category')
            ->where('business_id', $businessId)
            ->whereBetween('expense_date', [$fromDate, $toDate])
            ->latest('expense_date')
            ->take(5)
            ->get();

        return view('backend.owner.income-expense.index', compact(
            'fromDate',
            'toDate',
            'salesTotal',
            'cogs',
            'otherIncome',
            'expense',
            'grossProfit',
            'netProfit',
            'recentSales',
            'recentIncomes',
            'recentExpenses'
        ));
    }

    /**
     * Income Report
     */
    public function income(Request $request)
    {
        $businessId = $this->businessId();

        [$fromDate, $toDate] = $this->dateRange($request);

        $salesQuery = Sale::where('business_id', $businessId)
            ->where('status', 'completed')
            ->whereDate('created_at', '>=', $fromDate)
            ->whereDate('created_at', '<=', $toDate);

        $salesTotal = (clone $salesQuery)->sum('total');

        $sales = $salesQuery->latest('id')
            ->paginate(15, ['*'], 'sales_page')
            ->withQueryString();

        $incomesQuery = OtherIncome::where('business_id', $businessId)
            ->whereBetween('income_date', [$fromDate, $toDate]);

        $otherIncomeTotal = (clone $incomesQuery)->sum('amount');

        $incomes = $incomesQuery->latest('income_date')
            ->paginate(15, ['*'], 'income_page')
            ->withQueryString();

        return view('backend.owner.income-expense.income', compact(
            'fromDate',
            'toDate',
            'sales',
            'incomes',
            'salesTotal',
            'otherIncomeTotal'
        ));
    }

    /**
     * Expense Report
     */
    public function expense(Request $request)
    {
        $businessId = $this->businessId();

        [$fromDate, $toDate] = $this->dateRange($request);

        $query = Expense::with(['category', 'creator'])
            ->where('business_id', $businessId)
            ->whereDate('expense_date', '>=', $fromDate)
            ->whereDate('expense_date', '<=', $toDate);

        $totalExpense = (clone $query)->sum('amount');

        $expenses = $query->latest('expense_date')
            ->paginate(20)
            ->withQueryString();

        return view('backend.owner.income-expense.expense', compact(
            'fromDate',
            'toDate',
            'expenses',
            'totalExpense'
        ));
    }

    /**
     * Monthly / Yearly Report
     */
    public function report(Request $request)
    {
        $businessId = $this->businessId();

        $validated = $request->validate([
            'year' => 'nullable|integer|min:2000|max:2100',
        ]);

        $year = (int) ($validated['year'] ?? now()->year);

        // Monthly Sales
        $sales = DB::table('sales')
            ->where('business_id', $businessId)
            ->where('status', 'completed')
            ->whereYear('created_at', $year)
            ->selectRaw('MONTH(created_at) as month, SUM(total) as amount')
            ->groupByRaw('MONTH(created_at)')
            ->pluck('amount', 'month');

        // Monthly COGS
        $cogs = DB::table('sale_items')
            ->join('sales', 'sales.id', '=', 'sale_items.sale_id')
            ->where('sales.business_id', $businessId)
            ->where('sales.status', 'completed')
            ->whereYear('sales.created_at', $year)
            ->selectRaw('MONTH(sales.created_at) as month, SUM(sale_items.quantity * sale_items.purchase_cost) as amount')
            ->groupByRaw('MONTH(sales.created_at)')
            ->pluck('amount', 'month');

        // Monthly Other Income
        $otherIncomes = OtherIncome::where('business_id', $businessId)
            ->whereYear('income_date', $year)
            ->selectRaw('MONTH(income_date) as month, SUM(amount) as amount')
            ->groupByRaw('MONTH(income_date)')
            ->pluck('amount', 'month');

        // Monthly Expense
        $expenses = Expense::where('business_id', $businessId)
            ->whereYear('expense_date', $year)
            ->selectRaw('MONTH(expense_date) as month, SUM(amount) as amount')
            ->groupByRaw('MONTH(expense_date)')
            ->pluck('amount', 'month');

        $monthlyReports = collect();

        for ($month = 1; $month <= 12; $month++) {

            $salesAmount = (float) ($sales[$month] ?? 0);
            $cogsAmount = (float) ($cogs[$month] ?? 0);
            $otherAmount = (float) ($otherIncomes[$month] ?? 0);
            $expenseAmount = (float) ($expenses[$month] ?? 0);

            $grossProfit = $salesAmount - $cogsAmount;

            $netProfit = $grossProfit + $otherAmount - $expenseAmount;

            $monthlyReports->push([
                'month' => Carbon::create($year, $month, 1)->format('F'),
                'sales' => $salesAmount,
                'cogs' => $cogsAmount,
                'gross_profit' => $grossProfit,
                'other_income' => $otherAmount,
                'expense' => $expenseAmount,
                'net_profit' => $netProfit,
            ]);
        }

        return view('backend.owner.income-expense.report', compact(
            'year',
            'monthlyReports'
        ));
    }
}
