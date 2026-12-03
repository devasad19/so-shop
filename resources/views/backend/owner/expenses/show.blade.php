
@extends('apps.shop_master')

@section('content')

<style>
@media print {

    @page {
        size: A4;
        margin: 10mm;
    }

    /* পুরো পেজের সবকিছু লুকানো */
    body * {
        visibility: hidden !important;
    }

    /* শুধু Voucher এবং তার ভেতরের অংশ দেখানো */
    .expense-voucher,
    .expense-voucher * {
        visibility: visible !important;
    }

    /* Voucher-কে প্রিন্ট পেজের শুরুতে নেওয়া */
    .expense-voucher {
        position: absolute !important;
        left: 0 !important;
        top: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        padding: 20px !important;
        border: 1px solid #ddd !important;
        box-shadow: none !important;
        background: #fff !important;
    }

    /* অপ্রয়োজনীয় UI লুকানো */
    .no-print {
        display: none !important;
    }

    html,
    body {
        width: 100% !important;
        height: auto !important;
        margin: 0 !important;
        padding: 0 !important;
        background: #fff !important;
    }
}
</style>

<div class="p-4">

    {{-- Page Header --}}
    <div class="flex flex-wrap justify-between items-center gap-3 mb-5 no-print">

        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Expense Details
            </h2>

            <p class="text-sm text-gray-500">
                Expense information and voucher
            </p>
        </div>

        <div class="flex flex-wrap gap-2">

            <a href="{{ route('owner.expenses.index') }}"
               class="border px-4 py-2 rounded-lg text-sm">
                Back
            </a>

            <a href="{{ route('owner.expenses.edit', $expense->id) }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">
                Edit Expense
            </a>

            <button type="button" onclick="window.print()"
                    class="no-print bg-gray-800 text-white px-4 py-2 rounded-lg text-sm">
                Print Voucher
            </button>

        </div>
    </div>

    {{-- Voucher --}}
    <div class="expense-voucher max-w-3xl mx-auto bg-white border border-gray-200 rounded-xl shadow-sm p-6 md:p-8">

        {{-- Voucher Header --}}
        <div class="flex justify-between items-start border-b-2 border-gray-800 pb-5 mb-5">

            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    EXPENSE VOUCHER
                </h1>

                <p class="text-sm text-gray-500 mt-1">
                    Business Expense Record
                </p>
            </div>

            <div class="text-right">
                <p class="text-xs text-gray-500">Voucher No.</p>

                <p class="font-bold text-gray-800">
                    EXP-{{ str_pad($expense->id, 6, '0', STR_PAD_LEFT) }}
                </p>

                <p class="text-xs text-gray-500 mt-1">
                    {{ $expense->expense_date->format('d M Y') }}
                </p>
            </div>

        </div>

        {{-- Amount --}}
        <div class="bg-gray-50 border rounded-xl p-2 mb-4 text-center">

            <p class="text-sm text-gray-500 mb-1">
                Total Expense Amount
            </p>

            <h2 class="text-3xl font-bold text-gray-800">
                ৳{{ number_format($expense->amount, 2) }}
            </h2>

        </div>

        {{-- Expense Information --}}
        <div class="mb-5">

            <h3 class="text-sm font-bold text-gray-800 border-b pb-2 mb-3">
                EXPENSE INFORMATION
            </h3>

            <table class="w-full text-sm">

                <tr>
                    <td class="py-2 text-gray-500 w-2/5">
                        Expense Title
                    </td>

                    <td class="py-2 font-semibold text-gray-800">
                        {{ $expense->title }}
                    </td>
                </tr>

                <tr>
                    <td class="py-2 text-gray-500">
                        Category
                    </td>

                    <td class="py-2 font-medium">
                        {{ $expense->category->name ?? '-' }}
                    </td>
                </tr>

                <tr>
                    <td class="py-2 text-gray-500">
                        Expense Date
                    </td>

                    <td class="py-2 font-medium">
                        {{ $expense->expense_date->format('d M Y') }}
                    </td>
                </tr>

                <tr>
                    <td class="py-2 text-gray-500">
                        Payment Method
                    </td>

                    <td class="py-2 font-medium capitalize">
                        {{ $expense->payment_method }}
                    </td>
                </tr>

                <tr>
                    <td class="py-2 text-gray-500">
                        Reference
                    </td>

                    <td class="py-2 font-medium">
                        {{ $expense->reference ?: '-' }}
                    </td>
                </tr>

                <tr>
                    <td class="py-2 text-gray-500">
                        Recorded By
                    </td>

                    <td class="py-2 font-medium">
                        {{ $expense->creator->name ?? '-' }}
                    </td>
                </tr>

            </table>

        </div>

        {{-- Note --}}
        @if($expense->note)
            <div class="mb-6">

                <h3 class="text-sm font-bold text-gray-800 border-b pb-2 mb-3">
                    NOTE
                </h3>

                <p class="text-sm text-gray-600 whitespace-pre-line">
                    {{ $expense->note }}
                </p>

            </div>
        @endif

        {{-- Signature --}}
        <div class="grid grid-cols-2 gap-10 mt-12 pt-5">

            <div class="text-center">
                <div class="border-t border-gray-400 pt-2 text-sm text-gray-600">
                    Prepared By
                </div>
            </div>

            <div class="text-center">
                <div class="border-t border-gray-400 pt-2 text-sm text-gray-600">
                    Authorized Signature
                </div>
            </div>

        </div>

        {{-- Footer --}}
        <div class="border-t mt-8 pt-3 text-center text-xs text-gray-400">
            This is a computer generated expense voucher.
        </div>

    </div>

</div>

@endsection
