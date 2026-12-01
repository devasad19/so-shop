@extends('apps.shop_master')

@section('title', 'Unit - supplier')
@section('page_heading', 'সরবরাহকারী ব্যবস্থাপনা')

@section('content')

<div class="flex min-h-screen bg-gray-50">
   

    <div class="w-full p-4 md:p-6">

        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:justify-between
                    md:items-center gap-4 mb-6">

            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    সরবরাহকারী ম্যানেজমেন্ট
                </h1>

                <p class="text-gray-500 mt-1">
                    সকল সরবরাহকারীর তথ্য পরিচালনা করুন
                </p>
            </div>

            <a href="{{ route('admin.suppliers.create') }}"
               class="bg-green-600 text-white px-5 py-3 rounded-lg
                      hover:bg-green-700 text-center">

                + নতুন সরবরাহকারী

            </a>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-5">
                {{ session('success') }}
            </div>
        @endif

        {{-- Search --}}
        <div class="bg-white rounded-xl shadow-sm p-4 mb-6">

            <form action="{{ route('admin.suppliers.index') }}"
                  method="GET"
                  class="flex flex-col md:flex-row gap-3">

                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="নাম, প্রতিষ্ঠান বা মোবাইল দিয়ে খুঁজুন"
                       class="w-full border rounded-lg p-3">

                <button type="submit"
                        class="bg-gray-800 text-white px-6 py-3 rounded-lg">

                    Search

                </button>

                @if(request('search'))
                    <a href="{{ route('admin.suppliers.index') }}"
                       class="bg-gray-200 px-6 py-3 rounded-lg text-center">

                        Reset

                    </a>
                @endif

            </form>

        </div>

        {{-- Supplier Table --}}
        <div class="bg-white rounded-xl shadow-sm overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-4 text-left">#</th>
                        <th class="p-4 text-left">নাম</th>
                        <th class="p-4 text-left">প্রতিষ্ঠান</th>
                        <th class="p-4 text-left">মোবাইল</th>
                        <th class="p-4 text-left">ঠিকানা</th>
                        <th class="p-4 text-left">Status</th>
                        <th class="p-4 text-center">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($suppliers as $supplier)

                        <tr class="border-t hover:bg-gray-50">

                            <td class="p-4">
                                {{ $suppliers->firstItem() + $loop->index }}
                            </td>

                            <td class="p-4 font-medium">
                                {{ $supplier->name }}
                            </td>

                            <td class="p-4">
                                {{ $supplier->company ?? '-' }}
                            </td>

                            <td class="p-4">
                                {{ $supplier->phone ?? '-' }}
                            </td>

                            <td class="p-4">
                                {{ $supplier->address ?? '-' }}
                            </td>

                            <td class="p-4">

                                @if($supplier->status)
                                    <span class="bg-green-100 text-green-700
                                                 px-3 py-1 rounded-full">
                                        Active
                                    </span>
                                @else
                                    <span class="bg-red-100 text-red-700
                                                 px-3 py-1 rounded-full">
                                        Inactive
                                    </span>
                                @endif

                            </td>

                            <td class="p-4">

                                <div class="flex justify-center gap-2">

                                    {{-- Edit --}}
                                    <a href="{{ route('admin.suppliers.edit', $supplier) }}"
                                       class="bg-blue-100 text-blue-700 px-3 py-2 rounded-lg">

                                        Edit

                                    </a>

                                    {{-- Delete --}}
                                    <form action="{{ route('admin.suppliers.destroy', $supplier) }}"
                                          method="POST"
                                          onsubmit="return confirm('আপনি কি এই সরবরাহকারী মুছে ফেলতে চান?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="bg-red-100 text-red-700 px-3 py-2 rounded-lg">

                                            Delete

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7"
                                class="p-8 text-center text-gray-500">

                                কোনো সরবরাহকারী পাওয়া যায়নি।

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        <div class="mt-6">
            {{ $suppliers->links() }}
        </div>

    </div>
</div>

@endsection