@extends('apps.shop_master')

@section('content')

<div class="max-w-4xl mx-auto space-y-5">

    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-gray-800">অন্যান্য আয় যোগ করুন</h2>
            <p class="text-sm text-gray-500">ব্যবসার অতিরিক্ত আয়ের তথ্য সংরক্ষণ করুন</p>
        </div>

        <a href="{{ route('owner.other-incomes.index') }}"
           class="px-4 py-2 border rounded-lg text-sm">
            ফিরে যান
        </a>
    </div>

    <form action="{{ route('owner.other-incomes.store') }}"
          method="POST"
          class="bg-white rounded-xl shadow-sm border p-5 space-y-5">

        @csrf

        @if ($errors->any())
            <div class="bg-red-50 text-red-700 p-3 rounded-lg text-sm">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <div>
                <label class="block text-sm font-medium mb-1">আয়ের বিবরণ *</label>
                <input type="text" name="title"
                       value="{{ old('title') }}"
                       placeholder="যেমন: ডেলিভারি চার্জ"
                       required
                       class="w-full border rounded-lg px-3 py-2">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">আয়ের ধরন</label>
                <input type="text" name="category"
                       value="{{ old('category') }}"
                       placeholder="যেমন: সার্ভিস চার্জ"
                       class="w-full border rounded-lg px-3 py-2">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">পরিমাণ (৳) *</label>
                <input type="number" name="amount"
                       value="{{ old('amount') }}"
                       min="0.01" step="0.01" required
                       class="w-full border rounded-lg px-3 py-2">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">আয়ের তারিখ *</label>
                <input type="date" name="income_date"
                       value="{{ old('income_date', date('Y-m-d')) }}"
                       required
                       class="w-full border rounded-lg px-3 py-2">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">পেমেন্ট মাধ্যম *</label>
                <select name="payment_method" required
                        class="w-full border rounded-lg px-3 py-2">
                    <option value="cash">Cash</option>
                    <option value="bkash">bKash</option>
                    <option value="nagad">Nagad</option>
                    <option value="bank">Bank</option>
                    <option value="other">Other</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">রেফারেন্স</label>
                <input type="text" name="reference"
                       value="{{ old('reference') }}"
                       placeholder="Transaction ID / Reference"
                       class="w-full border rounded-lg px-3 py-2">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">নোট</label>
                <textarea name="note" rows="3"
                          class="w-full border rounded-lg px-3 py-2"
                          placeholder="প্রয়োজনীয় বিস্তারিত লিখুন">{{ old('note') }}</textarea>
            </div>

        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('owner.other-incomes.index') }}"
               class="px-5 py-2 border rounded-lg">
                বাতিল
            </a>

            <button type="submit"
                    class="px-5 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                আয় সংরক্ষণ করুন
            </button>
        </div>

    </form>

</div>

@endsection