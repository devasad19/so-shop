
@extends('apps.shop_master')

@section('content')
<div class="p-4 max-w-4xl mx-auto">

    <div class="mb-5">
        <h2 class="text-xl font-semibold text-gray-800">Add Expense</h2>
        <p class="text-sm text-gray-500">Record a business expense</p>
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

    @if($categories->isEmpty())
        <div class="bg-yellow-50 text-yellow-800 p-4 rounded-lg mb-4">
            কোনো Active Expense Category নেই।
            আগে Expense Categories থেকে একটি Category তৈরি করুন।
            <a href="{{ route('owner.expenses.categories.index') }}"
               class="underline font-semibold">
                Create Category
            </a>
        </div>
    @endif

    <form method="POST" action="{{ route('owner.expenses.store') }}"
          class="bg-white border rounded-xl p-5 space-y-4">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <div>
                <label class="block text-sm font-medium mb-1">
                    Expense Category *
                </label>

                <select name="expense_category_id" required
                        class="w-full border rounded-lg px-3 py-2 text-sm">
                    <option value="">Select Category</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('expense_category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">
                    Expense Title *
                </label>

                <input type="text" name="title"
                       value="{{ old('title') }}"
                       placeholder="e.g. Shop rent for December"
                       required
                       class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">
                    Amount (৳) *
                </label>

                <input type="number" name="amount"
                       value="{{ old('amount') }}"
                       min="0.01" step="0.01" required
                       placeholder="0.00"
                       class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">
                    Expense Date *
                </label>

                <input type="date" name="expense_date"
                       value="{{ old('expense_date', date('Y-m-d')) }}"
                       required
                       class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">
                    Payment Method *
                </label>

                <select name="payment_method" required
                        class="w-full border rounded-lg px-3 py-2 text-sm">
                    <option value="cash" {{ old('payment_method', 'cash') == 'cash' ? 'selected' : '' }}>Cash</option>
                    <option value="bkash" {{ old('payment_method') == 'bkash' ? 'selected' : '' }}>bKash</option>
                    <option value="nagad" {{ old('payment_method') == 'nagad' ? 'selected' : '' }}>Nagad</option>
                    <option value="bank" {{ old('payment_method') == 'bank' ? 'selected' : '' }}>Bank</option>
                    <option value="other" {{ old('payment_method') == 'other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">
                    Reference
                </label>

                <input type="text" name="reference"
                       value="{{ old('reference') }}"
                       placeholder="Transaction ID / Reference"
                       class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>

        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Note</label>

            <textarea name="note" rows="3"
                      placeholder="Additional details..."
                      class="w-full border rounded-lg px-3 py-2 text-sm">{{ old('note') }}</textarea>
        </div>

        <div class="flex flex-wrap gap-2 pt-2">
            <button type="submit"
                    @if($categories->isEmpty()) disabled @endif
                    class="bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white px-5 py-2 rounded-lg text-sm">
                Save Expense
            </button>

            <a href="{{ route('owner.expenses.index') }}"
               class="border px-5 py-2 rounded-lg text-sm">
                Cancel
            </a>
        </div>

    </form>
</div>
@endsection
