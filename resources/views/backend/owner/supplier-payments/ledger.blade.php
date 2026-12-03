
@extends('apps.shop_master')

@section('content')
<div class="p-4 md:p-6 space-y-5">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Supplier Ledger</h1>
            <p class="text-sm text-gray-500">Supplier-এর সম্পূর্ণ লেনদেনের হিসাব</p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('owner.supplier-payments.create', $supplier->id) }}"
               class="px-4 py-2 rounded-lg bg-blue-600 text-white text-sm text-center">
                Pay Due
            </a>

            <a href="{{ route('owner.supplier-payments.index') }}"
               class="px-4 py-2 rounded-lg bg-gray-100 text-gray-700 text-sm text-center">
                Back
            </a>
        </div>
    </div>

    <div class="bg-white border rounded-xl p-4">
        <h2 class="font-bold text-lg">{{ $supplier->name }}</h2>
        <p class="text-sm text-gray-500">{{ $supplier->phone ?: 'Phone নেই' }}</p>
        <p class="text-sm text-gray-500">{{ $supplier->address }}</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">

        <div class="bg-white border rounded-xl p-4">
            <p class="text-sm text-gray-500">Total Purchase</p>
            <h3 class="text-xl font-bold mt-1">
                ৳{{ number_format($totalPurchase, 2) }}
            </h3>
        </div>

        <div class="bg-white border rounded-xl p-4">
            <p class="text-sm text-gray-500">Total Payment</p>
            <h3 class="text-xl font-bold text-green-700 mt-1">
                ৳{{ number_format($totalPayment, 2) }}
            </h3>
        </div>

        <div class="bg-white border rounded-xl p-4">
            <p class="text-sm text-gray-500">Current Balance / Due</p>
            <h3 class="text-xl font-bold text-red-600 mt-1">
                ৳{{ number_format($balance, 2) }}
            </h3>
        </div>

    </div>

    <div class="bg-white border rounded-xl overflow-hidden">
        <div class="p-4 border-b font-semibold">
            Transaction History
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm whitespace-nowrap">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="text-left p-3">Date</th>
                        <th class="text-left p-3">Reference</th>
                        <th class="text-left p-3">Description</th>
                        <th class="text-right p-3">Purchase / Debit</th>
                        <th class="text-right p-3">Payment / Credit</th>
                        <th class="text-right p-3">Balance</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse($entries as $entry)
                        <tr>
                            <td class="p-3">
                                {{ $entry['date']->format('d M Y') }}
                                <div class="text-xs text-gray-400">
                                    {{ $entry['date']->format('h:i A') }}
                                </div>
                            </td>

                            <td class="p-3">
                                @if($entry['type'] === 'payment')
                                    <a href="{{ route('owner.supplier-payments.receipt', $entry['receipt_id']) }}"
                                       class="text-blue-600 hover:underline">
                                        {{ $entry['reference'] }}
                                    </a>
                                @else
                                    {{ $entry['reference'] }}
                                @endif
                            </td>

                            <td class="p-3">{{ $entry['description'] }}</td>

                            <td class="p-3 text-right">
                                @if($entry['debit'] > 0)
                                    ৳{{ number_format($entry['debit'], 2) }}
                                @else
                                    -
                                @endif
                            </td>

                            <td class="p-3 text-right text-green-700">
                                @if($entry['credit'] > 0)
                                    ৳{{ number_format($entry['credit'], 2) }}
                                @else
                                    -
                                @endif
                            </td>

                            <td class="p-3 text-right font-semibold
                                {{ $entry['balance'] > 0 ? 'text-red-600' : 'text-green-700' }}">
                                ৳{{ number_format($entry['balance'], 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-gray-500">
                                কোনো লেনদেন পাওয়া যায়নি।
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                @if($entries->isNotEmpty())
                    <tfoot class="bg-gray-50 font-bold">
                        <tr>
                            <td colspan="3" class="p-3 text-right">Total</td>
                            <td class="p-3 text-right">
                                ৳{{ number_format($totalPurchase, 2) }}
                            </td>
                            <td class="p-3 text-right text-green-700">
                                ৳{{ number_format($totalPayment, 2) }}
                            </td>
                            <td class="p-3 text-right text-red-600">
                                ৳{{ number_format($balance, 2) }}
                            </td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>

</div>
@endsection
