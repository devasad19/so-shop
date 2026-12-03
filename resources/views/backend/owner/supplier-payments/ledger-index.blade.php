@extends('apps.shop_master')

@section('content')
<div class="p-4">

    <div class="mb-4">
        <h2 class="text-xl font-semibold">Supplier Ledger</h2>
        <p class="text-sm text-gray-500">
            যে Supplier-এর হিসাব দেখতে চান, তাকে নির্বাচন করুন।
        </p>
    </div>

    <form method="GET" class="mb-4">
        <div class="flex gap-2">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Supplier name বা phone দিয়ে খুঁজুন"
                class="border rounded-lg px-3 py-2 w-full"
            >

            <button type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg">
                Search
            </button>
        </div>
    </form>

    <div class="bg-white rounded-lg border overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left p-3">Supplier</th>
                    <th class="text-left p-3">Phone</th>
                    <th class="text-right p-3">Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($suppliers as $supplier)
                    <tr class="border-t">
                        <td class="p-3 font-medium">
                            {{ $supplier->name }}
                        </td>

                        <td class="p-3">
                            {{ $supplier->phone ?? '-' }}
                        </td>

                        <td class="p-3 text-right">
                            <a href="{{ route('owner.supplier-payments.ledger', $supplier->id) }}"
                               class="inline-block bg-blue-50 text-blue-700 px-3 py-2 rounded-lg">
                                View Ledger
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="p-5 text-center text-gray-500">
                            কোনো Supplier পাওয়া যায়নি।
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $suppliers->links() }}
    </div>

</div>
@endsection