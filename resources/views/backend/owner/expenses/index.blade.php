
@extends('apps.shop_master')

@section('content')
<div class="p-4 space-y-5">

    <div class="flex flex-wrap justify-between items-center gap-3">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">Expenses</h2>
            <p class="text-sm text-gray-500">Manage business expenses</p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('owner.expenses.categories.index') }}"
               class="border px-3 py-2 rounded-lg text-sm">
                Categories
            </a>

            <a href="{{ route('owner.expenses.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">
                + Add Expense
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 text-green-700 p-3 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 text-red-700 p-3 rounded-lg text-sm">
            {{ session('error') }}
        </div>
    @endif

    {{-- Total --}}
    <div class="bg-white border rounded-xl p-4">
        <p class="text-sm text-gray-500">Filtered Expense Total</p>
        <h3 class="text-2xl font-bold text-red-600">
            ৳{{ number_format($totalAmount, 2) }}
        </h3>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('owner.expenses.index') }}"
          class="bg-white border rounded-xl p-4">

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">

            <input type="text" name="search"
                   value="{{ request('search') }}"
                   placeholder="Search expense title / reference"
                   class="border rounded-lg px-3 py-2 text-sm">

            <select name="category_id"
                    class="border rounded-lg px-3 py-2 text-sm">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <select name="payment_method"
                    class="border rounded-lg px-3 py-2 text-sm">
                <option value="">All Payment Methods</option>
                @foreach(['cash' => 'Cash', 'bkash' => 'bKash', 'nagad' => 'Nagad', 'bank' => 'Bank', 'other' => 'Other'] as $key => $label)
                    <option value="{{ $key }}"
                        {{ request('payment_method') == $key ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            <div>
                <label class="text-xs text-gray-500">From Date</label>
                <input type="date" name="from_date"
                       value="{{ request('from_date') }}"
                       class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>

            <div>
                <label class="text-xs text-gray-500">To Date</label>
                <input type="date" name="to_date"
                       value="{{ request('to_date') }}"
                       class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>

        </div>

        <div class="flex gap-2 mt-3">
            <button type="submit"
                    class="bg-gray-800 text-white px-5 py-2 rounded-lg text-sm">
                Filter
            </button>

            <a href="{{ route('owner.expenses.index') }}"
               class="border px-5 py-2 rounded-lg text-sm">
                Reset
            </a>
        </div>
    </form>

    {{-- Expense Table --}}
    <div class="bg-white border rounded-xl overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full text-sm">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="text-left p-3">Date</th>
                        <th class="text-left p-3">Title</th>
                        <th class="text-left p-3">Category</th>
                        <th class="text-left p-3">Payment</th>
                        <th class="text-right p-3">Amount</th>
                        <th class="text-right p-3">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @forelse($expenses as $expense)
                        <tr>
                            <td class="p-3 whitespace-nowrap">
                                {{ $expense->expense_date->format('d M Y') }}
                            </td>

                            <td class="p-3">
                                <div class="font-medium text-gray-800">
                                    {{ $expense->title }}
                                </div>

                                @if($expense->reference)
                                    <div class="text-xs text-gray-500">
                                        Ref: {{ $expense->reference }}
                                    </div>
                                @endif
                            </td>

                            <td class="p-3">
                                {{ $expense->category->name ?? '-' }}
                            </td>

                            <td class="p-3 capitalize">
                                {{ $expense->payment_method }}
                            </td>

                            <td class="p-3 text-right font-semibold text-red-600 whitespace-nowrap">
                                ৳{{ number_format($expense->amount, 2) }}
                            </td>

                            <td class="p-3">
                                <div class="flex justify-end gap-3 whitespace-nowrap">

                                    <a href="{{ route('owner.expenses.show', $expense->id) }}"
                                       class="text-gray-700 hover:underline">
                                        View
                                    </a>

                                    <a href="{{ route('owner.expenses.edit', $expense->id) }}"
                                       class="text-blue-600 hover:underline">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('owner.expenses.destroy', $expense->id) }}"
                                          onsubmit="return confirm('Delete this expense?')">
                                        @csrf
                                        @method('DELETE')

                                        <button class="text-red-600 hover:underline">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-gray-500">
                                No expenses found.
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
