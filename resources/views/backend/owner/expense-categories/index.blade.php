
@extends('apps.shop_master')

@section('content')
<div class="p-4 space-y-5">

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Expense Categories
            </h2>
            <p class="text-sm text-gray-500">
                Manage your business expense categories
            </p>
        </div>
    </div>

    {{-- Messages --}}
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

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="bg-red-50 text-red-700 p-3 rounded-lg text-sm">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Add / Edit Category --}}
    <div class="bg-white border rounded-xl p-4">

        <h3 class="font-semibold text-gray-800 mb-4">
            {{ isset($category) ? 'Edit Expense Category' : 'Add New Category' }}
        </h3>

        <form
            method="POST"
            action="{{ isset($category)
                ? route('owner.expenses.categories.update', $category->id)
                : route('owner.expenses.categories.store') }}"
        >
            @csrf

            @if(isset($category))
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block text-sm font-medium mb-1">
                        Category Name *
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $category->name ?? '') }}"
                        placeholder="e.g. Shop Rent"
                        required
                        class="w-full border rounded-lg px-3 py-2 text-sm"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">
                        Description
                    </label>

                    <input
                        type="text"
                        name="description"
                        value="{{ old('description', $category->description ?? '') }}"
                        placeholder="Optional description"
                        class="w-full border rounded-lg px-3 py-2 text-sm"
                    >
                </div>

                @if(isset($category))
                    <div>
                        <label class="block text-sm font-medium mb-1">
                            Status
                        </label>

                        <select
                            name="status"
                            class="w-full border rounded-lg px-3 py-2 text-sm"
                        >
                            <option value="1"
                                {{ old('status', $category->status) == 1 ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0"
                                {{ old('status', $category->status) == 0 ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </div>
                @endif

            </div>

            <div class="flex gap-2 mt-4">

                <button
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg text-sm"
                >
                    {{ isset($category) ? 'Update Category' : 'Save Category' }}
                </button>

                @if(isset($category))
                    <a
                        href="{{ route('owner.expenses.categories.index') }}"
                        class="border px-5 py-2 rounded-lg text-sm text-gray-600"
                    >
                        Cancel
                    </a>
                @endif

            </div>
        </form>
    </div>

    {{-- Search --}}
    <div class="bg-white border rounded-xl p-4">

        <form method="GET" action="{{ route('owner.expenses.categories.index') }}"
              class="flex flex-wrap gap-2">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search category..."
                class="border rounded-lg px-3 py-2 text-sm flex-1 min-w-[180px]"
            >

            <button
                type="submit"
                class="bg-gray-800 text-white px-5 py-2 rounded-lg text-sm"
            >
                Search
            </button>

            @if(request('search'))
                <a
                    href="{{ route('owner.expenses.categories.index') }}"
                    class="border px-4 py-2 rounded-lg text-sm"
                >
                    Clear
                </a>
            @endif

        </form>
    </div>

    {{-- Category List --}}
    <div class="bg-white border rounded-xl overflow-hidden">

        <div class="p-4 border-b">
            <h3 class="font-semibold text-gray-800">
                Category List
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="text-left p-3">#</th>
                        <th class="text-left p-3">Category Name</th>
                        <th class="text-left p-3">Description</th>
                        <th class="text-center p-3">Expenses</th>
                        <th class="text-center p-3">Status</th>
                        <th class="text-right p-3">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @forelse($categories as $key => $item)

                        <tr>
                            <td class="p-3">
                                {{ $categories->firstItem() + $key }}
                            </td>

                            <td class="p-3 font-medium text-gray-800">
                                {{ $item->name }}
                            </td>

                            <td class="p-3 text-gray-500">
                                {{ $item->description ?: '-' }}
                            </td>

                            <td class="p-3 text-center">
                                {{ $item->expenses_count }}
                            </td>

                            <td class="p-3 text-center">
                                @if($item->status)
                                    <span class="bg-green-50 text-green-700 px-2 py-1 rounded-full text-xs">
                                        Active
                                    </span>
                                @else
                                    <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded-full text-xs">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td class="p-3">
                                <div class="flex justify-end gap-2">

                                    <a
                                        href="{{ route('owner.expenses.categories.edit', $item->id) }}"
                                        class="text-blue-600 hover:underline"
                                    >
                                        Edit
                                    </a>

                                    @if($item->expenses_count == 0)
                                        <form
                                            method="POST"
                                            action="{{ route('owner.expenses.categories.destroy', $item->id) }}"
                                            onsubmit="return confirm('Are you sure you want to delete this category?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="text-red-600 hover:underline"
                                            >
                                                Delete
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="p-8 text-center text-gray-500">
                                No expense categories found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="p-4">
            {{ $categories->withQueryString()->links() }}
        </div>

    </div>

</div>
@endsection
