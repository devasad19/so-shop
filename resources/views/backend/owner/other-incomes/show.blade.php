@extends('apps.shop_master')

@section('content')

<div class="max-w-3xl mx-auto space-y-5">

    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold">আয়ের বিবরণ</h2>

        <div class="flex gap-2">
            <a href="{{ route('owner.other-incomes.edit', $income->id) }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm">
                Edit
            </a>

            <a href="{{ route('owner.other-incomes.index') }}"
               class="px-4 py-2 border rounded-lg text-sm">
                Back
            </a>
        </div>
    </div>

    <div class="bg-white border rounded-xl shadow-sm p-6 space-y-5">

        <div class="text-center border-b pb-5">
            <p class="text-sm text-gray-500">অন্যান্য আয়</p>

            <h2 class="text-3xl font-bold text-green-600 mt-2">
                ৳{{ number_format($income->amount, 2) }}
            </h2>

            <p class="text-sm text-gray-500 mt-2">
                {{ $income->title }}
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">

            <div>
                <p class="text-gray-500">আয়ের তারিখ</p>
                <p class="font-medium">{{ $income->income_date->format('d M Y') }}</p>
            </div>

            <div>
                <p class="text-gray-500">আয়ের ধরন</p>
                <p class="font-medium">{{ $income->category ?: '-' }}</p>
            </div>

            <div>
                <p class="text-gray-500">পেমেন্ট মাধ্যম</p>
                <p class="font-medium">{{ ucfirst($income->payment_method) }}</p>
            </div>

            <div>
                <p class="text-gray-500">রেফারেন্স</p>
                <p class="font-medium">{{ $income->reference ?: '-' }}</p>
            </div>

            <div>
                <p class="text-gray-500">তথ্য সংরক্ষণকারী</p>
                <p class="font-medium">{{ $income->creator->name ?? '-' }}</p>
            </div>

            <div>
                <p class="text-gray-500">সংরক্ষণের সময়</p>
                <p class="font-medium">{{ $income->created_at->format('d M Y, h:i A') }}</p>
            </div>

        </div>

        @if($income->note)
            <div class="border-t pt-4">
                <p class="text-gray-500 text-sm mb-1">নোট</p>
                <p class="text-sm">{{ $income->note }}</p>
            </div>
        @endif

    </div>

</div>

@endsection