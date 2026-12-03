@extends('apps.shop_master')

@section('content')

<div class="space-y-5">

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-bold text-gray-800">অন্যান্য আয়ের তালিকা</h2>
            <p class="text-sm text-gray-500">ব্যবসার অতিরিক্ত আয়ের হিসাব</p>
        </div>

        <a href="{{ route('owner.other-incomes.create') }}"
           class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm">
            + নতুন আয় যোগ করুন
        </a>
    </div>

    <div class="bg-white border rounded-xl p-3 shadow-sm">
        <p class="text-xs text-gray-500 mb-1">ফিল্টার অনুযায়ী মোট অন্যান্য আয়</p>
        <h3 class="text-xl font-bold text-green-600">
            ৳{{ number_format($totalAmount, 2) }}
        </h3>
    </div>

    <form method="GET" class="bg-white border rounded-xl p-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">

            <input type="text" name="search"
                   value="{{ request('search') }}"
                   placeholder="আয়ের বিবরণ / রেফারেন্স"
                   class="border rounded-lg px-3 py-2">

            <input type="date" name="from_date"
                   value="{{ request('from_date') }}"
                   class="border rounded-lg px-3 py-2">

            <input type="date" name="to_date"
                   value="{{ request('to_date') }}"
                   class="border rounded-lg px-3 py-2">

            <select name="payment_method"
                    class="border rounded-lg px-3 py-2">
                <option value="">সব মাধ্যম</option>
                <option value="cash" @selected(request('payment_method') == 'cash')>Cash</option>
                <option value="bkash" @selected(request('payment_method') == 'bkash')>bKash</option>
                <option value="nagad" @selected(request('payment_method') == 'nagad')>Nagad</option>
                <option value="bank" @selected(request('payment_method') == 'bank')>Bank</option>
                <option value="other" @selected(request('payment_method') == 'other')>Other</option>
            </select>

        </div>

        <div class="flex gap-2 mt-3">
            <button class="px-4 py-2 bg-gray-800 text-white rounded-lg text-sm">
                Filter
            </button>

            <a href="{{ route('owner.other-incomes.index') }}"
               class="px-4 py-2 border rounded-lg text-sm">
                Reset
            </a>
        </div>
    </form>

    <div class="bg-white border rounded-xl shadow-sm overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3">তারিখ</th>
                        <th class="px-4 py-3">আয়ের বিবরণ</th>
                        <th class="px-4 py-3">ধরন</th>
                        <th class="px-4 py-3">মাধ্যম</th>
                        <th class="px-4 py-3 text-right">পরিমাণ</th>
                        <th class="px-4 py-3 text-center">অ্যাকশন</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @forelse($incomes as $income)
                        <tr>
                            <td class="px-4 py-3 whitespace-nowrap">
                                {{ $income->income_date->format('d M Y') }}
                            </td>

                            <td class="px-4 py-3">
                                <div class="font-medium">{{ $income->title }}</div>
                                @if($income->reference)
                                    <div class="text-xs text-gray-500">
                                        Ref: {{ $income->reference }}
                                    </div>
                                @endif
                            </td>

                            <td class="px-4 py-3">
                                {{ $income->category ?: '-' }}
                            </td>

                            <td class="px-4 py-3 uppercase">
                                {{ $income->payment_method }}
                            </td>

                            <td class="px-4 py-3 text-right font-semibold text-green-600">
                                ৳{{ number_format($income->amount, 2) }}
                            </td>

                            <td class="px-4 py-3">
                                <div class="flex justify-center gap-2">

                                    <a href="{{ route('owner.other-incomes.show', $income->id) }}"
                                       class="text-blue-600">View</a>

                                    <a href="{{ route('owner.other-incomes.edit', $income->id) }}"
                                       class="text-green-600">Edit</a>

                                    <form action="{{ route('owner.other-incomes.destroy', $income->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('এই আয়ের তথ্য মুছে ফেলতে চান?')">
                                        @csrf
                                        @method('DELETE')

                                        <button class="text-red-600">Delete</button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-gray-500">
                                কোনো আয়ের তথ্য পাওয়া যায়নি।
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