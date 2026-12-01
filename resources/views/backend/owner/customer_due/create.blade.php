
@extends('apps.shop_master')

@section('content')

<div class="p-4 md:p-6 max-w-5xl mx-auto">

    <div class="mb-6">
        <a href="{{ route('owner.customer-due.index') }}"
           class="text-blue-600 text-sm">
            ← Back to Customer Due
        </a>

        <h1 class="text-2xl font-bold mt-3">
            Collect Customer Due
        </h1>
    </div>

    <div class="bg-white border rounded-xl shadow-sm p-5 mb-6">

        <h2 class="text-lg font-semibold mb-4">
            Customer Information
        </h2>

        <div class="grid md:grid-cols-2 gap-4">

            <div>
                <div class="text-sm text-gray-500">Customer Name</div>
                <div class="font-semibold">
                    {{ $customer->name }}
                </div>
            </div>

            <div>
                <div class="text-sm text-gray-500">Phone</div>
                <div class="font-semibold">
                    {{ $customer->phone ?? '—' }}
                </div>
            </div>

            <div>
                <div class="text-sm text-gray-500">Total Outstanding Due</div>
                <div class="text-2xl font-bold text-red-600">
                    ৳{{ number_format($totalDue, 2) }}
                </div>
            </div>

        </div>

    </div>

    <div class="bg-white border rounded-xl shadow-sm overflow-x-auto mb-6">

        <h2 class="text-lg font-semibold p-5">
            Outstanding Sales
        </h2>

        <table class="min-w-full divide-y">

            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left">Invoice</th>
                    <th class="px-4 py-3 text-left">Date</th>
                    <th class="px-4 py-3 text-right">Total</th>
                    <th class="px-4 py-3 text-right">Paid</th>
                    <th class="px-4 py-3 text-right">Due</th>
                </tr>
            </thead>

            <tbody class="divide-y">

                @foreach($sales as $sale)

                    <tr>
                        <td class="px-4 py-3">
                            {{ $sale->invoice_number }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $sale->created_at->format('d M Y') }}
                        </td>

                        <td class="px-4 py-3 text-right">
                            ৳{{ number_format($sale->total, 2) }}
                        </td>

                        <td class="px-4 py-3 text-right text-green-600">
                            ৳{{ number_format($sale->paid_amount, 2) }}
                        </td>

                        <td class="px-4 py-3 text-right font-bold text-red-600">
                            ৳{{ number_format($sale->due_amount, 2) }}
                        </td>
                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

    <div class="bg-white border rounded-xl shadow-sm p-5">

        <h2 class="text-lg font-semibold mb-5">
            Payment Collection
        </h2>

        <form action="{{ route('owner.customer-due.store', $customer) }}"
              method="POST">

            @csrf

            <div class="grid md:grid-cols-2 gap-5">

<div class="grid grid-cols-2 gap-3 mb-5">

    <div class="border rounded-lg p-3">
        <div class="text-sm text-gray-500">Current Due</div>

        <div class="font-bold text-red-600">
            ৳{{ number_format($totalDue, 2) }}
        </div>
    </div>

    <div class="border rounded-lg p-3">
        <div class="text-sm text-gray-500">Remaining Due</div>

        <div class="font-bold text-green-600" id="remainingDue">
            ৳{{ number_format($totalDue, 2) }}
        </div>
    </div>

</div>

<div>

    <label class="block font-medium mb-2">
        Collection Amount
    </label>

    <input type="number"
           name="amount"
           id="collectionAmount"
           step="0.01"
           min="0.01"
           max="{{ $totalDue }}"
           value="{{ old('amount') }}"
           required
           class="w-full border rounded-lg px-4 py-3">

    @error('amount')
        <div class="text-red-600 text-sm mt-1">
            {{ $message }}
        </div>
    @enderror

</div>

                <div>

                    <label class="block font-medium mb-2">
                        Payment Method
                    </label>

                    <select name="payment_method"
                            required
                            class="w-full border rounded-lg px-4 py-3">

                        <option value="">Select payment method</option>

                        <option value="cash" @selected(old('payment_method') == 'cash')>
                            Cash
                        </option>

                        <option value="bkash" @selected(old('payment_method') == 'bkash')>
                            bKash
                        </option>

                        <option value="nagad" @selected(old('payment_method') == 'nagad')>
                            Nagad
                        </option>

                        <option value="bank" @selected(old('payment_method') == 'bank')>
                            Bank
                        </option>

                        <option value="other" @selected(old('payment_method') == 'other')>
                            Other
                        </option>

                    </select>

                    @error('payment_method')
                        <div class="text-red-600 text-sm mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <div class="md:col-span-2">

                    <label class="block font-medium mb-2">
                        Note (Optional)
                    </label>

                    <textarea name="note"
                              rows="3"
                              class="w-full border rounded-lg px-4 py-3"
                              placeholder="Payment note...">{{ old('note') }}</textarea>

                    @error('note')
                        <div class="text-red-600 text-sm mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

            </div>

            <div class="mt-6 flex flex-col md:flex-row gap-3">

                <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-medium">
                    Collect Payment
                </button>

                <a href="{{ route('owner.customer-due.index') }}"
                   class="bg-gray-100 px-6 py-3 rounded-lg text-center">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

@endsection

@section('scripts')
<script>
    const currentDue = {{ (float) $totalDue }};
    const amountInput = document.getElementById('collectionAmount');
    const remainingDue = document.getElementById('remainingDue');

    function updateRemainingDue() {
        let amount = parseFloat(amountInput.value) || 0;

        amount = Math.max(0, Math.min(amount, currentDue));

        remainingDue.textContent =
            '৳' + (currentDue - amount).toFixed(2);
    }

    amountInput.addEventListener('input', updateRemainingDue);

    updateRemainingDue();
</script>
@endsection
