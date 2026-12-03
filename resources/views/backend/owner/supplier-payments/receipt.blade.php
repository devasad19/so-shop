
@extends('apps.shop_master')

@section('content')
<div class="p-4 md:p-6 max-w-3xl mx-auto">

    <div class="flex justify-between items-center mb-4 print:hidden">
        <a href="{{ route('owner.supplier-payments.history') }}"
           class="px-4 py-2 bg-gray-100 rounded-lg text-sm">
            Back
        </a>

        <button onclick="window.print()"
                class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm">
            Print Receipt
        </button>
    </div>

    <div class="bg-white border rounded-xl p-6 md:p-8 print:border-0 print:shadow-none">

        <div class="text-center border-b pb-5 mb-5">
            <h1 class="text-2xl font-bold text-gray-800">Supplier Payment Receipt</h1>
            <p class="text-sm text-gray-500 mt-1">Payment Confirmation</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm mb-6">
            <div>
                <p class="text-gray-500">Receipt Number</p>
                <p class="font-bold">{{ $payment->receipt_number }}</p>
            </div>

            <div class="sm:text-right">
                <p class="text-gray-500">Payment Date</p>
                <p class="font-semibold">
                    {{ $payment->created_at->format('d M Y, h:i A') }}
                </p>
            </div>

            <div>
                <p class="text-gray-500">Supplier Name</p>
                <p class="font-bold">{{ $payment->supplier?->name }}</p>
            </div>

            <div class="sm:text-right">
                <p class="text-gray-500">Phone</p>
                <p class="font-semibold">
                    {{ $payment->supplier?->phone ?: 'N/A' }}
                </p>
            </div>
        </div>

        <div class="bg-gray-50 rounded-xl p-5 text-center mb-6">
            <p class="text-sm text-gray-500">Total Payment</p>
            <h2 class="text-3xl font-bold text-green-700 mt-2">
                ৳{{ number_format((float) $payment->amount, 2) }}
            </h2>
        </div>

        <div class="grid grid-cols-2 gap-4 text-sm mb-6">
            <div>
                <p class="text-gray-500">Payment Method</p>
                <p class="font-semibold">
                    @switch($payment->payment_method)
                        @case('cash') Cash @break
                        @case('bkash') bKash @break
                        @case('nagad') Nagad @break
                        @case('bank') Bank @break
                        @default Other
                    @endswitch
                </p>
            </div>

            <div class="text-right">
                <p class="text-gray-500">Received By</p>
                <p class="font-semibold">
                    {{ $payment->creator?->name ?? 'N/A' }}
                </p>
            </div>
        </div>

        <div class="border rounded-lg overflow-hidden mb-5">
            <div class="bg-gray-50 p-3 font-semibold text-sm">
                Payment Allocation Details
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b text-gray-500">
                        <tr>
                            <th class="text-left p-3">Purchase</th>
                            <th class="text-left p-3">Product</th>
                            <th class="text-right p-3">Allocated Amount</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">
                        @foreach($payment->allocations as $allocation)
                            <tr>
                                <td class="p-3">
                                    #{{ $allocation->purchase?->id }}
                                </td>

                                <td class="p-3">
                                    {{ $allocation->purchase?->shopProduct?->product?->name ?? 'Product' }}
                                </td>

                                <td class="p-3 text-right font-semibold">
                                    ৳{{ number_format((float) $allocation->amount, 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                    <tfoot class="bg-gray-50 font-bold">
                        <tr>
                            <td colspan="2" class="p-3 text-right">Total</td>
                            <td class="p-3 text-right">
                                ৳{{ number_format((float) $payment->amount, 2) }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        @if($payment->note)
            <div class="text-sm mb-6">
                <p class="text-gray-500">Note</p>
                <p>{{ $payment->note }}</p>
            </div>
        @endif

        <div class="border-t pt-5 mt-8 text-center text-sm text-gray-500">
            <p>এই রসিদটি Supplier Payment-এর প্রমাণ হিসেবে সংরক্ষণ করুন।</p>
            <p class="mt-1">Thank you.</p>
        </div>

    </div>
</div>

<style>
@media print {
    @page {
        size: A4;
        margin: 12mm;
    }

    body {
        background: white !important;
    }

    body * {
        visibility: hidden;
    }

    .max-w-3xl,
    .max-w-3xl * {
        visibility: visible;
    }

    .max-w-3xl {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        max-width: none !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    .print\:hidden {
        display: none !important;
    }
}
</style>
@endsection
