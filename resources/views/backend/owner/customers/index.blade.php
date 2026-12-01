@extends('apps.shop_master')

@section('title', 'কাস্টমার - OS Shop')
@section('page_heading', 'কাস্টমার')

@section('content')
<div class="max-w-6xl mx-auto space-y-5">

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">কাস্টমার</h1>
            <p class="text-sm text-gray-500 mt-1">
                আপনার দোকানের কাস্টমার পরিচালনা করুন।
            </p>
        </div>

        <a href="{{ route('owner.customers.create') }}"
           class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-3 rounded-xl font-semibold">
            + নতুন কাস্টমার
        </a>
    </div>

    {{-- Success --}}
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    {{-- Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

        <div class="bg-white border rounded-2xl p-5">
            <p class="text-sm text-gray-500">মোট কাস্টমার</p>
            <p class="text-2xl font-bold text-gray-800 mt-2">
                {{ $totalCustomers }}
            </p>
        </div>

        <div class="bg-white border rounded-2xl p-5">
            <p class="text-sm text-gray-500">Active কাস্টমার</p>
            <p class="text-2xl font-bold text-emerald-600 mt-2">
                {{ $activeCustomers }}
            </p>
        </div>

    </div>

    {{-- Search --}}
    <div class="bg-white border rounded-2xl p-4">

        <form method="GET" action="{{ route('owner.customers.index') }}"
              class="grid grid-cols-1 sm:grid-cols-3 gap-3">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="নাম, ফোন অথবা Email দিয়ে খুঁজুন"
                   class="border rounded-xl px-4 py-3 w-full">

            <select name="status" class="border rounded-xl px-4 py-3 w-full">
                <option value="">সব Status</option>
                <option value="1" @selected(request('status') === '1')>Active</option>
                <option value="0" @selected(request('status') === '0')>Inactive</option>
            </select>

            <div class="flex gap-2">
                <button type="submit"
                        class="bg-gray-800 text-white px-5 py-3 rounded-xl flex-1">
                    সার্চ
                </button>

                <a href="{{ route('owner.customers.index') }}"
                   class="bg-gray-100 text-gray-700 px-5 py-3 rounded-xl">
                    Reset
                </a>
            </div>

        </form>

    </div>

    {{-- Customer Table --}}
    <div class="bg-white border rounded-2xl overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-gray-50 text-gray-500">
                    <tr>
                        <th class="px-4 py-3 text-left">নাম</th>
                        <th class="px-4 py-3 text-left">ফোন</th>
                        <th class="px-4 py-3 text-left">Email</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @forelse($customers as $customer)

                        <tr>

                            <td class="px-4 py-3 font-semibold text-gray-800">
                                {{ $customer->name }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $customer->phone ?: '—' }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $customer->email ?: '—' }}
                            </td>

                            <td class="px-4 py-3">
                                @if($customer->status)
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">
                                        Active
                                    </span>
                                @else
                                    <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-xs">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td class="px-4 py-3">
                                <div class="flex flex-wrap gap-2">

                                    <a href="{{ route('owner.customers.edit', $customer) }}"
                                       class="bg-blue-50 text-blue-700 px-3 py-2 rounded-lg">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('owner.customers.status', $customer) }}">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="bg-amber-50 text-amber-700 px-3 py-2 rounded-lg">
                                            {{ $customer->status ? 'Inactive' : 'Active' }}
                                        </button>
                                    </form>

                                    <form method="POST"
                                          action="{{ route('owner.customers.destroy', $customer) }}"
                                          onsubmit="return confirm('এই কাস্টমার মুছে ফেলতে চান?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="bg-red-50 text-red-700 px-3 py-2 rounded-lg">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center py-12 text-gray-400">
                                কোনো কাস্টমার পাওয়া যায়নি।
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="p-4">
            {{ $customers->links() }}
        </div>

    </div>

</div>
@endsection