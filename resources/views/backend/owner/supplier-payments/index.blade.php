
@extends('apps.shop_master')

@section('content')
<div class="p-4 md:p-6 space-y-5">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Supplier Due List</h1>
            <p class="text-sm text-gray-500">Supplier অনুযায়ী বকেয়া হিসাব</p>
        </div>

        <a href="{{ route('owner.supplier-payments.history') }}"
           class="px-4 py-2 rounded-lg bg-gray-800 text-white text-sm text-center">
            Payment History
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" class="flex flex-col sm:flex-row gap-2">
        <input type="text" name="search"
               value="{{ request('search') }}"
               placeholder="Supplier নাম বা ফোন দিয়ে খুঁজুন"
               class="w-full sm:max-w-sm border rounded-lg px-3 py-2">

        <button class="px-5 py-2 rounded-lg bg-blue-600 text-white">
            Search
        </button>

        @if(request('search'))
            <a href="{{ route('owner.supplier-payments.index') }}"
               class="px-4 py-2 rounded-lg bg-gray-100 text-gray-700 text-center">
                Clear
            </a>
        @endif
    </form>

    <div class="bg-white rounded-xl border overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm whitespace-nowrap">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="text-left p-3">Supplier</th>
                        <th class="text-right p-3">Total Purchase</th>
                        <th class="text-right p-3">Total Paid</th>
                        <th class="text-right p-3">Current Due</th>
                        <th class="text-center p-3">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse($suppliers as $supplier)
                        <tr>
                            <td class="p-3">
                                <div class="font-semibold text-gray-800">
                                    {{ $supplier->name }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    {{ $supplier->phone ?: 'Phone নেই' }}
                                </div>
                            </td>

                            <td class="p-3 text-right">
                                ৳{{ number_format((float) $supplier->total_purchase, 2) }}
                            </td>

                            <td class="p-3 text-right text-green-700">
                                ৳{{ number_format((float) $supplier->total_paid, 2) }}
                            </td>

                            <td class="p-3 text-right font-bold text-red-600">
                                ৳{{ number_format((float) $supplier->total_due, 2) }}
                            </td>

                            <td class="p-3">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('owner.supplier-payments.create', $supplier->id) }}"
                                       class="px-3 py-1.5 bg-blue-600 text-white rounded-lg text-xs">
                                        Pay Due
                                    </a>

                                    <a href="{{ route('owner.supplier-payments.ledger', $supplier->id) }}"
                                       class="px-3 py-1.5 bg-gray-100 text-gray-700 rounded-lg text-xs">
                                        Ledger
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-gray-500">
                                কোনো Supplier Due পাওয়া যায়নি।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3 border-t">
            {{ $suppliers->links() }}
        </div>
    </div>

</div>
@endsection
