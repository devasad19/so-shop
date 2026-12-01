@extends('apps.shop_master')

@section('title', 'Unit - supplier')
@section('page_heading', 'সরবরাহকারী আপডেট')

@section('content')

<div class="flex min-h-screen bg-gray-50">
    

    <div class="w-full p-4 md:p-6">

        <div class="max-w-4xl mx-auto">

            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">
                    সরবরাহকারী সম্পাদনা
                </h1>

                <p class="text-gray-500 mt-1">
                    {{ $supplier->name }}
                </p>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-5 md:p-8">

                {{-- Validation Errors --}}
                @if($errors->any())
                    <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
                        <ul class="list-disc pl-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.suppliers.update', $supplier) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    @include('backend..owner.suppliers._form')

                    <div class="flex flex-wrap gap-3 mt-8">

                        <button type="submit"
                                class="bg-blue-600 text-white px-6 py-3 rounded-lg
                                       hover:bg-blue-700">

                            Update Supplier

                        </button>

                        <a href="{{ route('admin.suppliers.index') }}"
                           class="bg-gray-200 px-6 py-3 rounded-lg">

                            Cancel

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>
</div>

@endsection