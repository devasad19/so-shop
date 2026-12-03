
@extends('apps.shop_master')

@section('content')

<div class="space-y-5">

    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-xl font-bold">আয়ের হিসাব</h2>
            <p class="text-sm text-gray-500">বিক্রয় ও অন্যান্য আয়</p>
        </div>

        <a href="{{ route('owner.other-incomes.create') }}"
           class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm">
            + অন্যান্য আয় যোগ করুন
        </a>
    </div>

    <form method="GET" class="bg-white border rounded-xl p-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            <input type="date" name="from_date" value="{{ $fromDate }}"
                   class="border rounded-lg px-3 py-2">

            <input type="date" name="to_date" value="{{ $toDate }}"
                   class="border rounded-lg px-3 py-2">

            <button class="bg-blue-600 text-white rounded-lg px-4 py-2">
                Filter
            </button>
        </div>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <div class="bg-white border rounded-xl p-4">
            <p class="text-sm text-gray-500">মোট বিক্রয়</p>
            <h3 class="text-2xl font-bold text-blue-600">
                ৳{{ number_format($salesTotal, 2) }}
            </h3>
        </div>

        <div class="bg-white border rounded-xl p-4">
            <p class="text-sm text-gray-500">মোট অন্যান্য আয়</p>
            <h3 class="text-2xl font-bold text-green-600">
                ৳{{ number_format($otherIncomeTotal, 2) }}
            </h3>
        </div>

    </div>

    {{-- Sales --}}
    <div class="bg-white border rounded-xl overflow-hidden">

        <div class="p-4 border-b font-semibold">
            বিক্রয়ের হিসাব
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-3 text-left">Invoice</th>
                        <th class="p-3 text-left">Customer</th>
                        <th class="p-3 text-left">তারিখ</th>
                        <th class="p-3 text-right">মোট বিল</th>
                        <th class="p-3 text-right">আদায়</th>
                        <th class="p-3 text-right">বাকি</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse($sales as $sale)
                        <tr>
                            <td class="p-3">{{ $sale->invoice_number }}</td>
                            <td class="p-3">{{ $sale->customer_name ?: 'Walk-in' }}</td>
                            <td class="p-3">{{ $sale->created_at->format('d M Y') }}</td>
                            <td class="p-3 text-right">
                                ৳{{ number_format($sale->total, 2) }}
                            </td>
                            <td class="p-3 text-right text-green-600">
                                ৳{{ number_format($sale->paid_amount, 2) }}
                            </td>
                            <td class="p-3 text-right text-red-600">
                                ৳{{ number_format($sale->due_amount, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-5 text-center text-gray-500">
                                কোনো বিক্রয় পাওয়া যায়নি।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4">
            {{ $sales->links() }}
        </div>

    </div>

    {{-- Other Income --}}
    <div class="bg-white border rounded-xl overflow-hidden">

        <div class="p-4 border-b font-semibold">
            অন্যান্য আয়ের হিসাব
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-3 text-left">তারিখ</th>
                        <th class="p-3 text-left">বিবরণ</th>
                        <th class="p-3 text-left">ধরন</th>
                        <th class="p-3 text-right">পরিমাণ</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse($incomes as $income)
                        <tr>
                            <td class="p-3">{{ $income->income_date->format('d M Y') }}</td>
                            <td class="p-3">{{ $income->title }}</td>
                            <td class="p-3">{{ $income->category ?: '-' }}</td>
                            <td class="p-3 text-right text-green-600">
                                ৳{{ number_format($income->amount, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-5 text-center text-gray-500">
                                কোনো অন্যান্য আয় পাওয়া যায়নি।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4">
            {{ $incomes->links() }}
        </div>

    </div>

</div>

@endsection
