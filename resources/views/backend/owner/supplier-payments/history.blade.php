
@extends('apps.shop_master')

@section('content')
<div class="p-4 md:p-6 space-y-5">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Supplier Payment History</h1>
            <p class="text-sm text-gray-500">সকল Supplier Payment-এর তালিকা</p>
        </div>

        <a href="{{ route('owner.supplier-payments.index') }}"
           class="px-4 py-2 bg-gray-800 text-white rounded-lg text-sm text-center">
            Supplier Due List
        </a>
    </div>

    <form method="GET" class="flex flex-col sm:flex-row gap-2">
        <input type="text" name="search"
               value="{{ request('search') }}"
               placeholder="Supplier বা Receipt Number"
               class="w-full sm:max-w-sm border rounded-lg px-3 py-2">

        <button class="px-5 py-2 rounded-lg bg-blue-600 text-white">
            Search
        </button>

        @if(request('search'))
            <a href="{{ route('owner.supplier-payments.history') }}"
               class="px-4 py-2 rounded-lg bg-gray-100 text-center">
                Clear
            </a>
        @endif
    </form>

    <div class="bg-white border rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm whitespace-nowrap">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="text-left p-3">Date</th>
                        <th class="text-left p-3">Receipt No.</th>
                        <th class="text-left p-3">Supplier</th>
                        <th class="text-right p-3">Amount</th>
                        <th class="text-left p-3">Method</th>
                        <th class="text-left p-3">Received By</th>
                        <th class="text-center p-3">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse($payments as $payment)
                        <tr>
                            <td class="p-3">
                                {{ $payment->created_at->format('d M Y') }}
                                <div class="text-xs text-gray-400">
                                    {{ $payment->created_at->format('h:i A') }}
                                </div>
                            </td>

                            <td class="p-3 font-medium">
                                {{ $payment->receipt_number }}
                            </td>

                            <td class="p-3">
                                <div class="font-medium">{{ $payment->supplier?->name }}</div>
                                <div class="text-xs text-gray-400">
                                    {{ $payment->supplier?->phone }}
                                </div>
                            </td>

                            <td class="p-3 text-right font-semibold text-green-700">
                                ৳{{ number_format((float) $payment->amount, 2) }}
                            </td>

                            <td class="p-3">
                                @switch($payment->payment_method)
                                    @case('cash') Cash @break
                                    @case('bkash') bKash @break
                                    @case('nagad') Nagad @break
                                    @case('bank') Bank @break
                                    @default Other
                                @endswitch
                            </td>

                            <td class="p-3">
                                {{ $payment->creator?->name ?? 'N/A' }}
                            </td>

                            <td class="p-3 text-center">
                                <a href="{{ route('owner.supplier-payments.receipt', $payment->id) }}"
                                   class="inline-block px-3 py-1.5 bg-blue-600 text-white rounded-lg text-xs">
                                    Receipt
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-gray-500">
                                কোনো Payment পাওয়া যায়নি।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3 border-t">
            {{ $payments->links() }}
        </div>
    </div>

</div>
@endsection
