
@extends('apps.shop_master')

@section('content')

<div class="p-4 md:p-6">

    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-6">

        <div>
            <h1 class="text-2xl font-bold">Customer Due Collection</h1>
            <p class="text-gray-500 mt-1">
                Manage outstanding customer payments
            </p>
        </div>

        <div class="bg-red-50 border border-red-100 rounded-xl p-4">
            <div class="text-sm text-red-500">Total Customer Due</div>
            <div class="text-2xl font-bold text-red-600">
                ৳{{ number_format($totalDue, 2) }}
            </div>
        </div>

    </div>

    @if(session('success'))
        <div class="bg-green-50 text-green-700 border border-green-200 rounded-lg p-3 mb-5">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl border shadow-sm p-4 mb-5">

        <form method="GET" action="{{ route('owner.customer-due.index') }}">

            <div class="flex flex-col md:flex-row gap-3">

                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search customer name or phone..."
                       class="border rounded-lg px-4 py-2 flex-1">

                <button type="submit"
                        class="bg-blue-600 text-white px-5 py-2 rounded-lg">
                    Search
                </button>

                <a href="{{ route('owner.customer-due.index') }}"
                   class="bg-gray-100 px-5 py-2 rounded-lg text-center">
                    Reset
                </a>

            </div>

        </form>

    </div>

    <div class="bg-white rounded-xl border shadow-sm overflow-x-auto">

        <table class="min-w-full divide-y">

            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left">Customer</th>
                    <th class="px-4 py-3 text-left">Phone</th>
                    <th class="px-4 py-3 text-right">Total Sale</th>
                    <th class="px-4 py-3 text-right">Paid</th>
                    <th class="px-4 py-3 text-right">Due</th>
                    <th class="px-4 py-3 text-center">Action</th>
                </tr>
            </thead>

            <tbody class="divide-y">

                @forelse($customers as $customer)

                    <tr>

                        <td class="px-4 py-3 font-medium">
                            {{ $customer->name }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $customer->phone ?? '—' }}
                        </td>

                        <td class="px-4 py-3 text-right">
                            ৳{{ number_format($customer->total_sale ?? 0, 2) }}
                        </td>

                        <td class="px-4 py-3 text-right text-green-600">
                            ৳{{ number_format($customer->total_paid ?? 0, 2) }}
                        </td>

                        <td class="px-4 py-3 text-right font-bold text-red-600">
                            ৳{{ number_format($customer->total_due ?? 0, 2) }}
                        </td>

                        <td class="px-4 py-3 text-center">

                            <a href="{{ route('owner.customer-due.create', $customer) }}"
                               class="inline-block bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded-lg text-sm">
                                Collect Due
                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-gray-500">
                            No customer due found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-5">
        {{ $customers->links() }}
    </div>

</div>

@endsection
