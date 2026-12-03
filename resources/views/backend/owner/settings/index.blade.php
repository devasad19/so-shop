
@extends('apps.shop_master')

@section('title', 'Settings')

@section('content')

@php
    $themeColors = [
        'blue'   => '#2563EB',
        'green'  => '#16A34A',
        'purple' => '#7C3AED',
        'orange' => '#EA580C',
        'teal'   => '#0D9488',
        'red'    => '#DC2626',
        'indigo' => '#4F46E5',
        'rose'   => '#E11D48',
    ];

    $inputClass = 'w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-800 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100';

    $labelClass = 'block text-sm font-semibold text-gray-700 mb-2';
@endphp

<div class="max-w-6xl mx-auto space-y-5">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Settings</h1>
            <p class="text-sm text-gray-500 mt-1">
                আপনার দোকানের সকল সেটিংস পরিচালনা করুন।
            </p>
        </div>

        <div class="text-sm text-gray-500 flex items-center gap-2">
            <i class="fas fa-cog"></i>
            Business Configuration
        </div>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="flex items-center gap-3 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            <i class="fas fa-check-circle text-lg"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <div class="font-semibold mb-2">
                <i class="fas fa-exclamation-circle mr-1"></i>
                কিছু তথ্য সঠিক নয়:
            </div>

            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div
        x-data="{ activeTab: 'business' }"
        class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden"
    >

        {{-- Tabs --}}
        <div class="bg-gray-50 border-b border-gray-200">

            <div class="flex overflow-x-auto">

                @php
                    $tabs = [
                        ['id'=>'business', 'icon'=>'fa-store', 'label'=>'দোকানের তথ্য'],
                        ['id'=>'sales', 'icon'=>'fa-receipt', 'label'=>'বিক্রয় ও ইনভয়েস'],
                        ['id'=>'inventory', 'icon'=>'fa-boxes', 'label'=>'স্টক ও হিসাব'],
                        ['id'=>'theme', 'icon'=>'fa-palette', 'label'=>'থিম ও ডিজাইন'],
                        ['id'=>'security', 'icon'=>'fa-shield-alt', 'label'=>'নিরাপত্তা'],
                    ];
                @endphp

                @foreach($tabs as $tab)
                    <button
                        type="button"
                        @click="activeTab = '{{ $tab['id'] }}'"
                        :class="activeTab === '{{ $tab['id'] }}'
                            ? 'border-blue-600 text-blue-600 bg-white'
                            : 'border-transparent text-gray-500 hover:text-gray-800 hover:bg-gray-100'"
                        class="flex items-center gap-2 px-5 py-4 text-sm font-semibold border-b-2 whitespace-nowrap transition"
                    >
                        <i class="fas {{ $tab['icon'] }}"></i>
                        {{ $tab['label'] }}
                    </button>
                @endforeach

            </div>
        </div>

        {{-- Form --}}
        <form action="{{ route('owner.settings.update') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="p-5 md:p-7">

                {{-- BUSINESS INFORMATION --}}
                <div x-show="activeTab === 'business'" x-cloak class="space-y-6">

                    <div class="border-b border-gray-100 pb-4">
                        <h2 class="text-lg font-bold text-gray-800">
                            <i class="fas fa-store text-blue-600 mr-2"></i>
                            দোকানের তথ্য
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">
                            আপনার ব্যবসার পরিচিতিমূলক তথ্য।
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label class="{{ $labelClass }}">দোকানের নাম</label>
                            <input type="text" name="shop_name"
                                value="{{ old('shop_name', $settings['shop_name'] ?? '') }}"
                                class="{{ $inputClass }}"
                                placeholder="দোকানের নাম">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">মোবাইল নম্বর</label>
                            <input type="text" name="shop_phone"
                                value="{{ old('shop_phone', $settings['shop_phone'] ?? '') }}"
                                class="{{ $inputClass }}"
                                placeholder="01XXXXXXXXX">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">ইমেইল</label>
                            <input type="email" name="shop_email"
                                value="{{ old('shop_email', $settings['shop_email'] ?? '') }}"
                                class="{{ $inputClass }}"
                                placeholder="example@email.com">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">ওয়েবসাইট</label>
                            <input type="text" name="shop_website"
                                value="{{ old('shop_website', $settings['shop_website'] ?? '') }}"
                                class="{{ $inputClass }}"
                                placeholder="https://example.com">
                        </div>

                        <div class="md:col-span-2">
                            <label class="{{ $labelClass }}">দোকানের ঠিকানা</label>
                            <textarea name="shop_address" rows="3"
                                class="{{ $inputClass }} resize-y"
                                placeholder="দোকানের সম্পূর্ণ ঠিকানা">{{ old('shop_address', $settings['shop_address'] ?? '') }}</textarea>
                        </div>

                        <div class="md:col-span-2">
                            <label class="{{ $labelClass }}">দোকানের লোগো</label>

                            <div class="border border-dashed border-gray-300 rounded-lg p-4 bg-gray-50">

                                @if(!empty($settings['shop_logo']))
                                    <div class="mb-4 flex items-center gap-4">
                                        <img
                                            src="{{ asset('storage/' . $settings['shop_logo']) }}"
                                            alt="Shop Logo"
                                            class="h-20 w-20 object-contain bg-white border border-gray-200 rounded-lg p-2"
                                        >
                                        <div>
                                            <p class="text-sm font-semibold text-gray-700">বর্তমান লোগো</p>
                                            <p class="text-xs text-gray-500 mt-1">নতুন লোগো আপলোড করলে এটি পরিবর্তিত হবে।</p>
                                        </div>
                                    </div>
                                @endif

                                <input type="file" name="shop_logo" accept="image/*"
                                    class="block w-full text-sm text-gray-600
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-lg file:border-0
                                    file:bg-blue-50 file:text-blue-700
                                    hover:file:bg-blue-100">

                                <p class="text-xs text-gray-500 mt-2">
                                    JPG, PNG অথবা WEBP। সর্বোচ্চ 2MB।
                                </p>
                            </div>
                        </div>

                    </div>
                </div>


                {{-- SALES & INVOICE --}}
                <div x-show="activeTab === 'sales'" x-cloak class="space-y-6">

                    <div class="border-b border-gray-100 pb-4">
                        <h2 class="text-lg font-bold text-gray-800">
                            <i class="fas fa-receipt text-blue-600 mr-2"></i>
                            বিক্রয় ও ইনভয়েস
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">
                            বিক্রয় ও ইনভয়েসের সাধারণ নিয়ম নির্ধারণ করুন।
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label class="{{ $labelClass }}">ইনভয়েস Prefix</label>
                            <input type="text" name="invoice_prefix"
                                value="{{ old('invoice_prefix', $settings['invoice_prefix'] ?? 'INV') }}"
                                class="{{ $inputClass }}"
                                placeholder="INV">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">ইনভয়েস প্রিন্ট সাইজ</label>
                            <select name="invoice_print_size" class="{{ $inputClass }}">
                                <option value="80mm" @selected(old('invoice_print_size', $settings['invoice_print_size'] ?? '80mm') == '80mm')>80mm Thermal</option>
                                <option value="58mm" @selected(old('invoice_print_size', $settings['invoice_print_size'] ?? '') == '58mm')>58mm Thermal</option>
                                <option value="A4" @selected(old('invoice_print_size', $settings['invoice_print_size'] ?? '') == 'A4')>A4</option>
                            </select>
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">ডিফল্ট পেমেন্ট পদ্ধতি</label>
                            <select name="default_payment_method" class="{{ $inputClass }}">
                                @foreach(['cash'=>'Cash','bkash'=>'bKash','nagad'=>'Nagad','bank'=>'Bank'] as $key => $label)
                                    <option value="{{ $key }}"
                                        @selected(old('default_payment_method', $settings['default_payment_method'] ?? 'cash') == $key)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    </div>

                    <div class="border-t border-gray-100 pt-5 space-y-4">

                        <label class="flex items-center justify-between gap-4 p-4 rounded-lg border border-gray-200 hover:border-blue-300 hover:bg-blue-50/30 cursor-pointer transition">
                            <div>
                                <p class="text-sm font-semibold text-gray-800">বাকি বিক্রির অনুমতি</p>
                                <p class="text-xs text-gray-500 mt-1">কাস্টমারের কাছে বাকি রাখা যাবে।</p>
                            </div>

                            <input type="hidden" name="allow_sale_due" value="0">
                            <input type="checkbox" name="allow_sale_due" value="1"
                                @checked(old('allow_sale_due', $settings['allow_sale_due'] ?? '1') == '1')
                                class="h-5 w-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        </label>

                        <label class="flex items-center justify-between gap-4 p-4 rounded-lg border border-gray-200 hover:border-blue-300 hover:bg-blue-50/30 cursor-pointer transition">
                            <div>
                                <p class="text-sm font-semibold text-gray-800">ডিসকাউন্ট দেওয়ার অনুমতি</p>
                                <p class="text-xs text-gray-500 mt-1">বিক্রয়ের সময় ছাড় দেওয়া যাবে।</p>
                            </div>

                            <input type="hidden" name="allow_discount" value="0">
                            <input type="checkbox" name="allow_discount" value="1"
                                @checked(old('allow_discount', $settings['allow_discount'] ?? '1') == '1')
                                class="h-5 w-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        </label>

                    </div>
                </div>


                {{-- INVENTORY & FINANCIAL --}}
                <div x-show="activeTab === 'inventory'" x-cloak class="space-y-6">

                    <div class="border-b border-gray-100 pb-4">
                        <h2 class="text-lg font-bold text-gray-800">
                            <i class="fas fa-boxes text-blue-600 mr-2"></i>
                            স্টক ও হিসাব
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">
                            স্টক সতর্কতা এবং আর্থিক সেটিংস।
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label class="{{ $labelClass }}">কম স্টক সতর্কতার পরিমাণ</label>
                            <input type="number" min="0" name="low_stock_quantity"
                                value="{{ old('low_stock_quantity', $settings['low_stock_quantity'] ?? 5) }}"
                                class="{{ $inputClass }}">
                            <p class="text-xs text-gray-500 mt-2">
                                স্টক এই পরিমাণ বা তার নিচে গেলে সতর্কতা দেখাবে।
                            </p>
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">মুদ্রা</label>
                            <select name="currency" class="{{ $inputClass }}">
                                <option value="BDT" @selected(old('currency', $settings['currency'] ?? 'BDT') == 'BDT')>
                                    BDT - বাংলাদেশি টাকা (৳)
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">আর্থিক বছর শুরু</label>
                            <select name="financial_year_start" class="{{ $inputClass }}">
                                <option value="01-01" @selected(old('financial_year_start', $settings['financial_year_start'] ?? '01-01') == '01-01')>১ জানুয়ারি</option>
                                <option value="04-01" @selected(old('financial_year_start', $settings['financial_year_start'] ?? '') == '04-01')>১ এপ্রিল</option>
                                <option value="07-01" @selected(old('financial_year_start', $settings['financial_year_start'] ?? '') == '07-01')>১ জুলাই</option>
                            </select>
                        </div>

                    </div>

                    <div class="border-t border-gray-100 pt-5">

                        <label class="flex items-center justify-between gap-4 p-4 rounded-lg border border-gray-200 hover:border-blue-300 hover:bg-blue-50/30 cursor-pointer transition">
                            <div>
                                <p class="text-sm font-semibold text-gray-800">নেগেটিভ স্টকে বিক্রির অনুমতি</p>
                                <p class="text-xs text-gray-500 mt-1">স্টক শূন্য হলেও পণ্য বিক্রি করা যাবে।</p>
                            </div>

                            <input type="hidden" name="allow_negative_stock" value="0">
                            <input type="checkbox" name="allow_negative_stock" value="1"
                                @checked(old('allow_negative_stock', $settings['allow_negative_stock'] ?? '0') == '1')
                                class="h-5 w-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        </label>

                    </div>
                </div>


                {{-- THEME --}}
                <div x-show="activeTab === 'theme'" x-cloak class="space-y-6">

                    <div class="border-b border-gray-100 pb-4">
                        <h2 class="text-lg font-bold text-gray-800">
                            <i class="fas fa-palette text-blue-600 mr-2"></i>
                            থিম ও ডিজাইন
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">
                            ড্যাশবোর্ড নিজের পছন্দ অনুযায়ী সাজিয়ে নিন।
                        </p>
                    </div>

                    {{-- Primary Color --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-800 mb-3">
                            Primary Color
                        </label>

                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">

                            @foreach($themeColors as $name => $color)
                                <label class="cursor-pointer">
                                    <input type="radio" name="theme_color"
                                        value="{{ $name }}"
                                        @checked(old('theme_color', $settings['theme_color'] ?? 'blue') == $name)
                                        class="peer sr-only">

                                    <div class="flex items-center gap-3 p-3 rounded-lg border-2 border-gray-200 peer-checked:border-blue-600 peer-checked:bg-blue-50 hover:border-gray-400 transition">
                                        <span class="w-8 h-8 rounded-full border border-black/10"
                                            style="background: {{ $color }}"></span>

                                        <span class="text-sm font-semibold text-gray-700 capitalize">
                                            {{ $name }}
                                        </span>

                                        <i class="fas fa-check-circle text-blue-600 ml-auto hidden peer-checked:block"></i>
                                    </div>
                                </label>
                            @endforeach

                        </div>
                    </div>

                    {{-- Display Mode --}}
                    <div class="border-t border-gray-100 pt-5">
                        <label class="block text-sm font-semibold text-gray-800 mb-3">
                            Display Mode
                        </label>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">

                            @foreach(['light'=>'Light Mode','dark'=>'Dark Mode','system'=>'System Default'] as $key => $label)
                                <label class="cursor-pointer">
                                    <input type="radio" name="theme_mode"
                                        value="{{ $key }}"
                                        @checked(old('theme_mode', $settings['theme_mode'] ?? 'light') == $key)
                                        class="peer sr-only">

                                    <div class="flex items-center gap-3 p-4 rounded-lg border border-gray-200 peer-checked:border-blue-600 peer-checked:bg-blue-50 hover:border-gray-400 transition">
                                        <i class="fas {{ $key === 'light' ? 'fa-sun' : ($key === 'dark' ? 'fa-moon' : 'fa-desktop') }} text-lg text-gray-500"></i>
                                        <span class="text-sm font-medium text-gray-700">{{ $label }}</span>
                                    </div>
                                </label>
                            @endforeach

                        </div>
                    </div>

                    {{-- Sidebar --}}
                    <div class="border-t border-gray-100 pt-5">
                        <label class="block text-sm font-semibold text-gray-800 mb-3">
                            Sidebar Style
                        </label>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                            @foreach(['expanded'=>'Expanded Sidebar','collapsed'=>'Collapsed Sidebar'] as $key => $label)
                                <label class="cursor-pointer">
                                    <input type="radio" name="sidebar_style"
                                        value="{{ $key }}"
                                        @checked(old('sidebar_style', $settings['sidebar_style'] ?? 'expanded') == $key)
                                        class="peer sr-only">

                                    <div class="flex items-center gap-3 p-4 rounded-lg border border-gray-200 peer-checked:border-blue-600 peer-checked:bg-blue-50 hover:border-gray-400 transition">
                                        <i class="fas fa-columns text-gray-500"></i>
                                        <span class="text-sm font-medium text-gray-700">{{ $label }}</span>
                                    </div>
                                </label>
                            @endforeach

                        </div>
                    </div>

                </div>


                {{-- SECURITY --}}
                <div x-show="activeTab === 'security'" x-cloak class="space-y-6">

                    <div class="border-b border-gray-100 pb-4">
                        <h2 class="text-lg font-bold text-gray-800">
                            <i class="fas fa-shield-alt text-blue-600 mr-2"></i>
                            অ্যাকাউন্ট ও নিরাপত্তা
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">
                            অ্যাকাউন্টের নিরাপত্তা ও ইউজার পরিচালনা।
                        </p>
                    </div>

                    <div class="rounded-lg border border-blue-200 bg-blue-50 p-5">
                        <div class="flex gap-3">
                            <i class="fas fa-info-circle text-blue-600 text-xl mt-1"></i>

                            <div>
                                <h3 class="font-semibold text-blue-800">
                                    অ্যাকাউন্ট নিরাপত্তা
                                </h3>

                                <p class="text-sm text-blue-700 mt-1">
                                    আপনার অ্যাকাউন্টের পাসওয়ার্ড নিয়মিত পরিবর্তন করুন।
                                    অন্য ব্যবহারকারীদের অনুমতি প্রয়োজন অনুযায়ী নিয়ন্ত্রণ করুন।
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <div class="border border-gray-200 rounded-lg p-5">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                                    <i class="fas fa-key"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-800">পাসওয়ার্ড</h3>
                                    <p class="text-xs text-gray-500">অ্যাকাউন্টের পাসওয়ার্ড পরিবর্তন</p>
                                </div>
                            </div>

                            <p class="text-sm text-gray-500">
                                নিরাপদ পাসওয়ার্ড ব্যবহার করুন।
                            </p>
                        </div>

                        <div class="border border-gray-200 rounded-lg p-5">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-10 h-10 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center">
                                    <i class="fas fa-users-cog"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-800">ইউজার ও অনুমতি</h3>
                                    <p class="text-xs text-gray-500">ব্যবহারকারীদের প্রবেশাধিকার</p>
                                </div>
                            </div>

                            <p class="text-sm text-gray-500">
                                কর্মচারীদের কাজ অনুযায়ী অনুমতি নির্ধারণ করুন।
                            </p>
                        </div>

                    </div>

                </div>

            </div>

            {{-- Save Footer --}}
            <div class="sticky bottom-0 z-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-5 md:px-7 py-4 bg-gray-50 border-t border-gray-200">

                <p class="text-xs text-gray-500">
                    <i class="fas fa-info-circle mr-1"></i>
                    পরিবর্তনগুলো সংরক্ষণ করতে Save Settings চাপুন।
                </p>

                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 px-7 py-3 rounded-lg bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-sm font-semibold shadow-sm transition">
                    <i class="fas fa-save"></i>
                    Save Settings
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
