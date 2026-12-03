
@extends('apps.shop_master')

@section('content')

<div class="space-y-5">

    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold">ব্যয়ের হিসাব</h2>
            <p class="text-sm text-gray-500">ব্যবসার পরিচালন ব্যয়ের রিপোর্ট</p>
        </div>

        <a href="{{ route('owner.expenses.create') }}"
           class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm">
            + নতুন ব্যয়
        </a>
    </div>

    <form method="GET" class="bg-white border rounded-xl p-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            <input type="date" name="from_date" value="{{ $fromDate }}"
                   class="border rounded-lg px-3 py-2">

            <input type="date" name="to_date" value="{{ $toDate }}"
                   class="border rounded-lg px-3 py-2">

            <button class="bg-blue-600 text-white rounded-lg px-4 py-2">
                Filter
            </button>
        </div>
    </form>

    <div class="bg-white border rounded-xl p-4">
        <p class="text-sm text-gray-500">মোট পরিচালন ব্যয়</p>
        <h3 class="text-2xl font-bold text-red-600">
            ৳{{ number_format($totalExpense, 2) }}
        </h3>
    </div>

    <div class="bg-white border rounded-xl overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-3 text-left">তারিখ</th>
                        <th class="p-3 text-left">বিবরণ</th>
                        <th class="p-3 text-left">ক্যাটাগরি</th>
                        <th class="p-3 text-left">মাধ্যম</th>
                        <th class="p-3 text-right">পরিমাণ</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse($expenses as $item)
                        <tr>
                            <td class="p-3">
                                {{ $item->expense_date->format('d M Y') }}
                            </td>

                            <td class="p-3">{{ $item->title }}</td>

                            <td class="p-3">
                                {{ $item->category->name ?? '-' }}
                            </td>

                            <td class="p-3">
                                {{ ucfirst($item->payment_method) }}
                            </td>

                            <td class="p-3 text-right text-red-600 font-medium">
                                ৳{{ number_format($item->amount, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-5 text-center text-gray-500">
                                কোনো ব্যয়ের তথ্য পাওয়া যায়নি।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4">
            {{ $expenses->links() }}
        </div>

    </div>

</div>

@endsection
