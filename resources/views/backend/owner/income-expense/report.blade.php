
@extends('apps.shop_master')

@section('content')

<div class="space-y-5">

    <div>
        <h2 class="text-xl font-bold">মাসিক ও বার্ষিক রিপোর্ট</h2>
        <p class="text-sm text-gray-500">মাসভিত্তিক আয়, ব্যয় ও লাভ-ক্ষতি</p>
    </div>

    <form method="GET" class="bg-white border rounded-xl p-4 flex gap-3">

        <select name="year" class="border rounded-lg px-3 py-2">
            @for($y = now()->year; $y >= now()->year - 10; $y--)
                <option value="{{ $y }}" @selected($year == $y)>
                    {{ $y }}
                </option>
            @endfor
        </select>

        <button class="px-5 py-2 bg-blue-600 text-white rounded-lg">
            রিপোর্ট দেখুন
        </button>

    </form>

    @php
        $yearSales = $monthlyReports->sum('sales');
        $yearCogs = $monthlyReports->sum('cogs');
        $yearGross = $monthlyReports->sum('gross_profit');
        $yearOther = $monthlyReports->sum('other_income');
        $yearExpense = $monthlyReports->sum('expense');
        $yearNet = $monthlyReports->sum('net_profit');
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">

        <div class="bg-white border rounded-xl p-4">
            <p class="text-sm text-gray-500">বার্ষিক বিক্রয়</p>
            <h3 class="text-xl font-bold text-blue-600">
                ৳{{ number_format($yearSales, 2) }}
            </h3>
        </div>

        <div class="bg-white border rounded-xl p-4">
            <p class="text-sm text-gray-500">বার্ষিক COGS</p>
            <h3 class="text-xl font-bold text-orange-600">
                ৳{{ number_format($yearCogs, 2) }}
            </h3>
        </div>

        <div class="bg-white border rounded-xl p-4">
            <p class="text-sm text-gray-500">Gross Profit</p>
            <h3 class="text-xl font-bold text-green-600">
                ৳{{ number_format($yearGross, 2) }}
            </h3>
        </div>

        <div class="bg-white border rounded-xl p-4">
            <p class="text-sm text-gray-500">অন্যান্য আয়</p>
            <h3 class="text-xl font-bold text-green-600">
                ৳{{ number_format($yearOther, 2) }}
            </h3>
        </div>

        <div class="bg-white border rounded-xl p-4">
            <p class="text-sm text-gray-500">মোট ব্যয়</p>
            <h3 class="text-xl font-bold text-red-600">
                ৳{{ number_format($yearExpense, 2) }}
            </h3>
        </div>

        <div class="bg-white border rounded-xl p-4">
            <p class="text-sm text-gray-500">Net Profit / Loss</p>
            <h3 class="text-xl font-bold {{ $yearNet >= 0 ? 'text-green-600' : 'text-red-600' }}">
                ৳{{ number_format($yearNet, 2) }}
            </h3>
        </div>

    </div>

    <div class="bg-white border rounded-xl overflow-hidden">

        <div class="p-4 border-b font-semibold">
            {{ $year }} সালের মাসভিত্তিক রিপোর্ট
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">

                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-3 text-left">মাস</th>
                        <th class="p-3 text-right">বিক্রয়</th>
                        <th class="p-3 text-right">COGS</th>
                        <th class="p-3 text-right">Gross Profit</th>
                        <th class="p-3 text-right">অন্যান্য আয়</th>
                        <th class="p-3 text-right">ব্যয়</th>
                        <th class="p-3 text-right">Net Profit</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @foreach($monthlyReports as $row)
                        <tr>
                            <td class="p-3 font-medium">{{ $row['month'] }}</td>

                            <td class="p-3 text-right">
                                {{ number_format($row['sales'], 2) }}
                            </td>

                            <td class="p-3 text-right">
                                {{ number_format($row['cogs'], 2) }}
                            </td>

                            <td class="p-3 text-right">
                                {{ number_format($row['gross_profit'], 2) }}
                            </td>

                            <td class="p-3 text-right">
                                {{ number_format($row['other_income'], 2) }}
                            </td>

                            <td class="p-3 text-right text-red-600">
                                {{ number_format($row['expense'], 2) }}
                            </td>

                            <td class="p-3 text-right font-semibold {{ $row['net_profit'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ number_format($row['net_profit'], 2) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>

                <tfoot class="bg-gray-50 font-bold">
                    <tr>
                        <td class="p-3">মোট</td>
                        <td class="p-3 text-right">{{ number_format($yearSales, 2) }}</td>
                        <td class="p-3 text-right">{{ number_format($yearCogs, 2) }}</td>
                        <td class="p-3 text-right">{{ number_format($yearGross, 2) }}</td>
                        <td class="p-3 text-right">{{ number_format($yearOther, 2) }}</td>
                        <td class="p-3 text-right">{{ number_format($yearExpense, 2) }}</td>
                        <td class="p-3 text-right {{ $yearNet >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ number_format($yearNet, 2) }}
                        </td>
                    </tr>
                </tfoot>

            </table>
        </div>

    </div>

</div>

@endsection
