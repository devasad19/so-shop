
@extends('apps.shop_master')

@section('content')
<div class="p-4 max-w-4xl mx-auto">

    <div class="mb-5">
        <h2 class="text-xl font-semibold">Edit Expense</h2>
        <p class="text-sm text-gray-500">
            Update expense information
        </p>
    </div>

    @if($errors->any())
        <div class="bg-red-50 text-red-700 p-3 rounded-lg mb-4 text-sm">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('owner.expenses.update', $expense->id) }}"
          class="bg-white border rounded-xl p-5 space-y-4">

        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <div>
                <label class="block text-sm font-medium mb-1">
                    Expense Category *
                </label>

                <select name="expense_category_id" required
                        class="w-full border rounded-lg px-3 py-2 text-sm">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('expense_category_id', $expense->expense_category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                            {{ !$category->status ? '(Inactive)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">
                    Expense Title *
                </label>

                <input type="text" name="title"
                       value="{{ old('title', $expense->title) }}"
                       required
                       class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">
                    Amount (৳) *
                </label>

                <input type="number" name="amount"
                       value="{{ old('amount', $expense->amount) }}"
                       min="0.01" step="0.01" required
                       class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">
                    Expense Date *
                </label>

                <input type="date" name="expense_date"
                       value="{{ old('expense_date', $expense->expense_date->format('Y-m-d')) }}"
                       required
                       class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">
                    Payment Method *
                </label>

                <select name="payment_method" required
                        class="w-full border rounded-lg px-3 py-2 text-sm">
                    @foreach(['cash' => 'Cash', 'bkash' => 'bKash', 'nagad' => 'Nagad', 'bank' => 'Bank', 'other' => 'Other'] as $key => $label)
                        <option value="{{ $key }}"
                            {{ old('payment_method', $expense->payment_method) == $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">
                    Reference
                </label>

                <input type="text" name="reference"
                       value="{{ old('reference', $expense->reference) }}"
                       class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>

        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Note</label>

            <textarea name="note" rows="3"
                      class="w-full border rounded-lg px-3 py-2 text-sm">{{ old('note', $expense->note) }}</textarea>
        </div>

        <div class="flex gap-2">
            <button type="submit"
                    class="bg-blue-600 text-white px-5 py-2 rounded-lg text-sm">
                Update Expense
            </button>

            <a href="{{ route('owner.expenses.show', $expense->id) }}"
               class="border px-5 py-2 rounded-lg text-sm">
                Cancel
            </a>
        </div>

    </form>
</div>
@endsection
