@extends('apps.shop_master')

@section('title', 'নতুন কাস্টমার')
@section('page_heading', 'নতুন কাস্টমার')

@section('content')

<div class="max-w-3xl mx-auto space-y-5">

    <a href="{{ route('owner.customers.index') }}"
       class="text-emerald-600 hover:text-emerald-700">
        ← কাস্টমার তালিকা
    </a>

    <div class="bg-white border rounded-2xl p-5 sm:p-6">

        <h1 class="text-xl font-bold text-gray-800 mb-5">
            নতুন কাস্টমার যোগ করুন
        </h1>

        @include('backend.owner.customers.form', [
            'customer' => null,
            'action' => route('owner.customers.store'),
            'method' => 'POST'
        ])

    </div>

</div>

@endsection