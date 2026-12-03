
@extends('apps.shop_master')

@section('content')
<div class="p-4 md:p-6 max-w-4xl mx-auto space-y-5">

    <div>
        <h1 class="text-xl font-bold text-gray-800">Supplier Payment</h1>
        <p class="text-sm text-gray-500">Supplier-এর বকেয়া পরিশোধ করুন</p>
    </div>

    <div class="bg-white border rounded-xl p-4 space-y-2">
        <div class="font-bold text-lg">{{ $supplier->name }}</div>
        <div class="text-sm text-gray-500">{{ $supplier->phone ?: 'Phone নেই' }}</div>

        <div class="pt-3 border-t flex justify-between items-center">
            <span class="text-gray-600">মোট বর্তমান বকেয়া</span>
            <strong class="text-xl text-red-600">
                ৳{{ number_format($totalDue, 2) }}
            </strong>
        </div>
    </div>

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-3">
            <ul class="list-disc pl-5 text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('owner.supplier-payments.store', $supplier->id) }}"
          class="bg-white border rounded-xl p-4 md:p-5 space-y-5">

        @csrf

        <div>
            <label class="block text-sm font-medium mb-1">
                Payment Amount (৳) <span class="text-red-500">*</span>
            </label>

            <input type="number"
                   name="amount"
                   value="{{ old('amount') }}"
                   min="0.01"
                   max="{{ $totalDue }}"
                   step="0.01"
                   required
                   placeholder="কত টাকা পরিশোধ করছেন?"
                   class="w-full border rounded-lg px-3 py-2">

            <p class="text-xs text-gray-500 mt-1">
                সর্বোচ্চ পরিশোধযোগ্য: ৳{{ number_format($totalDue, 2) }}
            </p>

            @error('amount')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">
                Payment Method <span class="text-red-500">*</span>
            </label>

            <select name="payment_method" required
                    class="w-full border rounded-lg px-3 py-2">
                <option value="">পেমেন্ট মাধ্যম নির্বাচন করুন</option>
                <option value="cash" @selected(old('payment_method') == 'cash')>Cash</option>
                <option value="bkash" @selected(old('payment_method') == 'bkash')>bKash</option>
                <option value="nagad" @selected(old('payment_method') == 'nagad')>Nagad</option>
                <option value="bank" @selected(old('payment_method') == 'bank')>Bank</option>
                <option value="other" @selected(old('payment_method') == 'other')>Other</option>
            </select>

            @error('payment_method')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Note (Optional)</label>

            <textarea name="note" rows="2"
                      class="w-full border rounded-lg px-3 py-2"
                      placeholder="পেমেন্ট সম্পর্কে কোনো মন্তব্য">{{ old('note') }}</textarea>
        </div>

        <div class="border rounded-lg overflow-hidden">
            <div class="bg-gray-50 p-3 font-semibold text-sm">
                Unpaid Purchase List
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm whitespace-nowrap">
                    <thead class="text-gray-500 border-b">
                        <tr>
                            <th class="text-left p-3">Purchase</th>
                            <th class="text-left p-3">Product</th>
                            <th class="text-right p-3">Total</th>
                            <th class="text-right p-3">Paid</th>
                            <th class="text-right p-3">Due</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">
                        @foreach($purchases as $purchase)
                            <tr>
                                <td class="p-3">
                                    #{{ $purchase->id }}
                                    <div class="text-xs text-gray-400">
                                        {{ $purchase->created_at->format('d M Y') }}
                                    </div>
                                </td>

                                <td class="p-3">
                                    {{ $purchase->shopProduct?->product?->name ?? 'Product' }}
                                </td>

                                <td class="p-3 text-right">
                                    ৳{{ number_format((float) $purchase->total_amount, 2) }}
                                </td>

                                <td class="p-3 text-right text-green-700">
                                    ৳{{ number_format((float) $purchase->paid_amount, 2) }}
                                </td>

                                <td class="p-3 text-right font-semibold text-red-600">
                                    ৳{{ number_format((float) $purchase->due_amount, 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="bg-blue-50 p-3 text-xs text-blue-800">
                আপনার দেওয়া টাকা প্রথমে সবচেয়ে পুরোনো Purchase-এর বকেয়া থেকে সমন্বয় হবে।
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-2">
            <button type="submit"
                    class="px-5 py-2.5 rounded-lg bg-blue-600 text-white font-medium">
                Confirm Payment
            </button>

            <a href="{{ route('owner.supplier-payments.index') }}"
               class="px-5 py-2.5 rounded-lg bg-gray-100 text-gray-700 text-center">
                Cancel
            </a>
        </div>

    </form>
</div>
@endsection
