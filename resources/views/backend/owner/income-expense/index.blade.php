
@extends('apps.shop_master')

@section('content')

<div class="space-y-5">

    <div>
        <h2 class="text-xl font-bold text-gray-800">
            আয়-ব্যয়ের সারসংক্ষেপ
        </h2>
        <p class="text-sm text-gray-500">
            ব্যবসার আয়, ব্যয় ও লাভ-ক্ষতির হিসাব
        </p>
    </div>

    {{-- Date Filter --}}
    <form method="GET" class="bg-white border rounded-xl p-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">

            <div>
                <label class="block text-sm mb-1">শুরুর তারিখ</label>
                <input type="date" name="from_date"
                       value="{{ $fromDate }}"
                       class="w-full border rounded-lg px-3 py-2">
            </div>

            <div>
                <label class="block text-sm mb-1">শেষ তারিখ</label>
                <input type="date" name="to_date"
                       value="{{ $toDate }}"
                       class="w-full border rounded-lg px-3 py-2">
            </div>

            <div class="flex items-end gap-2">
                <button class="px-4 py-2 bg-blue-600 text-white rounded-lg">
                    হিসাব দেখুন
                </button>

                <a href="{{ route('owner.income-expense.index') }}"
                   class="px-4 py-2 border rounded-lg">
                    Reset
                </a>
            </div>

        </div>
    </form>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

        <div class="bg-white border rounded-xl p-4">
            <p class="text-sm text-gray-500">মোট বিক্রয়</p>
            <h3 class="text-2xl font-bold text-blue-600 mt-1">
                ৳{{ number_format($salesTotal, 2) }}
            </h3>
        </div>

        <div class="bg-white border rounded-xl p-4">
            <p class="text-sm text-gray-500">বিক্রিত পণ্যের ক্রয়মূল্য</p>
            <h3 class="text-2xl font-bold text-orange-600 mt-1">
                ৳{{ number_format($cogs, 2) }}
            </h3>
        </div>

        <div class="bg-white border rounded-xl p-4">
            <p class="text-sm text-gray-500">Gross Profit</p>
            <h3 class="text-2xl font-bold text-green-600 mt-1">
                ৳{{ number_format($grossProfit, 2) }}
            </h3>
        </div>

        <div class="bg-white border rounded-xl p-4">
            <p class="text-sm text-gray-500">অন্যান্য আয়</p>
            <h3 class="text-2xl font-bold text-green-600 mt-1">
                ৳{{ number_format($otherIncome, 2) }}
            </h3>
        </div>

        <div class="bg-white border rounded-xl p-4">
            <p class="text-sm text-gray-500">মোট ব্যয়</p>
            <h3 class="text-2xl font-bold text-red-600 mt-1">
                ৳{{ number_format($expense, 2) }}
            </h3>
        </div>

        <div class="bg-white border rounded-xl p-4">
            <p class="text-sm text-gray-500">Net Profit / Loss</p>
            <h3 class="text-2xl font-bold mt-1 {{ $netProfit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                ৳{{ number_format($netProfit, 2) }}
            </h3>
        </div>

    </div>

    {{-- Navigation --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">

        <a href="{{ route('owner.income-expense.income') }}"
           class="bg-white border rounded-xl p-4 hover:border-green-500">
            <div class="font-semibold text-green-700">আয়ের হিসাব</div>
            <p class="text-sm text-gray-500 mt-1">
                বিক্রয় ও অন্যান্য আয়ের বিস্তারিত
            </p>
        </a>

        <a href="{{ route('owner.income-expense.expense') }}"
           class="bg-white border rounded-xl p-4 hover:border-red-500">
            <div class="font-semibold text-red-700">ব্যয়ের হিসাব</div>
            <p class="text-sm text-gray-500 mt-1">
                ব্যবসার সকল পরিচালন ব্যয়
            </p>
        </a>

        <a href="{{ route('owner.income-expense.report') }}"
           class="bg-white border rounded-xl p-4 hover:border-blue-500">
            <div class="font-semibold text-blue-700">মাসিক ও বার্ষিক রিপোর্ট</div>
            <p class="text-sm text-gray-500 mt-1">
                মাসভিত্তিক লাভ-ক্ষতির রিপোর্ট
            </p>
        </a>

    </div>

    {{-- Recent Sales --}}
    <div class="bg-white border rounded-xl overflow-hidden">

        <div class="p-4 border-b font-semibold">
            সাম্প্রতিক বিক্রয়
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left p-3">Invoice</th>
                        <th class="text-left p-3">Customer</th>
                        <th class="text-left p-3">Date</th>
                        <th class="text-right p-3">Total</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse($recentSales as $sale)
                        <tr>
                            <td class="p-3">{{ $sale->invoice_number }}</td>
                            <td class="p-3">{{ $sale->customer_name ?: 'Walk-in Customer' }}</td>
                            <td class="p-3">{{ $sale->created_at->format('d M Y') }}</td>
                            <td class="p-3 text-right font-medium">
                                ৳{{ number_format($sale->total, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-5 text-center text-gray-500">
                                কোনো বিক্রয় পাওয়া যায়নি।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    {{-- Recent Other Income --}}
    <div class="bg-white border rounded-xl overflow-hidden">

        <div class="p-4 border-b font-semibold">
            সাম্প্রতিক অন্যান্য আয়
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left p-3">বিবরণ</th>
                        <th class="text-left p-3">তারিখ</th>
                        <th class="text-right p-3">পরিমাণ</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse($recentIncomes as $income)
                        <tr>
                            <td class="p-3">{{ $income->title }}</td>
                            <td class="p-3">{{ $income->income_date->format('d M Y') }}</td>
                            <td class="p-3 text-right text-green-600 font-medium">
                                ৳{{ number_format($income->amount, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="p-5 text-center text-gray-500">
                                কোনো অন্যান্য আয় নেই।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    {{-- Recent Expenses --}}
    <div class="bg-white border rounded-xl overflow-hidden">

        <div class="p-4 border-b font-semibold">
            সাম্প্রতিক ব্যয়
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left p-3">বিবরণ</th>
                        <th class="text-left p-3">ক্যাটাগরি</th>
                        <th class="text-left p-3">তারিখ</th>
                        <th class="text-right p-3">পরিমাণ</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse($recentExpenses as $item)
                        <tr>
                            <td class="p-3">{{ $item->title }}</td>
                            <td class="p-3">{{ $item->category->name ?? '-' }}</td>
                            <td class="p-3">{{ $item->expense_date->format('d M Y') }}</td>
                            <td class="p-3 text-right text-red-600 font-medium">
                                ৳{{ number_format($item->amount, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-5 text-center text-gray-500">
                                কোনো ব্যয় পাওয়া যায়নি।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection
