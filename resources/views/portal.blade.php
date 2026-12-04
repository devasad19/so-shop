
@extends('apps.portal_master')

@section('title', 'OS Shop Management - সহজ দোকান ব্যবস্থাপনা')

@section('content')

<div x-data="{ mobileMenu: false }" class="overflow-hidden">

  
    {{-- Hero --}}
    <section class="bg-gradient-to-br from-emerald-50 via-white to-teal-50">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 md:py-24 lg:py-28">

            <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">

                {{-- Hero text --}}
                <div>

                    <div class="inline-flex items-center gap-2 bg-emerald-100 text-emerald-700 px-4 py-2 rounded-full text-sm font-medium">
                        <span>✦</span>
                        <span>স্মার্ট দোকান ব্যবস্থাপনা</span>
                    </div>

                    <h2 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-gray-900 leading-tight mt-6">
                        দোকানের সব হিসাব

                        <span class="text-emerald-600 block mt-2">
                            এখন এক জায়গায়
                        </span>
                    </h2>

                    <p class="text-gray-600 text-base md:text-lg leading-8 mt-6 max-w-xl">
                        বিক্রি, পণ্য, স্টক, ক্রয়, বাকি, আয় ও ব্যয়।
                        আপনার দোকানের দৈনিক হিসাব রাখুন সহজে,
                        সুন্দরভাবে ও নির্ভুলভাবে।
                    </p>

                    <div class="flex flex-col sm:flex-row gap-3 mt-8">

                        <a href="{{ route('register') }}"
                           class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-7 py-3.5 rounded-xl font-semibold transition shadow-sm cursor-pointer">
                            বিনামূল্যে শুরু করুন
                            <span>→</span>
                        </a>

                        <a href="#features"
                           class="inline-flex items-center justify-center border border-gray-200 bg-white hover:bg-gray-50 px-7 py-3.5 rounded-xl font-semibold transition cursor-pointer">
                            ফিচার দেখুন
                        </a>

                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mt-9 text-sm text-gray-600">

                        <div class="flex items-center gap-2">
                            <span class="text-emerald-600">✓</span>
                            <span>সহজ ব্যবহার</span>
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="text-emerald-600">✓</span>
                            <span>দৈনিক হিসাব</span>
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="text-emerald-600">✓</span>
                            <span>মোবাইল উপযোগী</span>
                        </div>

                    </div>

                </div>


                {{-- Dashboard preview --}}
                <div class="relative">

                    <div class="absolute -top-8 -right-8 w-40 h-40 bg-emerald-200/40 rounded-full blur-3xl"></div>

                    <div class="relative bg-white rounded-3xl shadow-xl border border-gray-100 p-4 sm:p-6">

                        {{-- Preview header --}}
                        <div class="flex items-center justify-between gap-3 mb-6">

                            <div>
                                <h3 class="text-xl font-bold text-gray-900">
                                    ড্যাশবোর্ড
                                </h3>
                                <p class="text-sm text-gray-500 mt-1">
                                    দোকানের সংক্ষিপ্ত হিসাব
                                </p>
                            </div>

                            <div class="w-12 h-12 bg-emerald-100 rounded-2xl flex items-center justify-center text-2xl">
                                📊
                            </div>

                        </div>

                        {{-- Stats --}}
                        <div class="grid grid-cols-2 gap-3 sm:gap-4">

                            <div class="bg-blue-50 rounded-2xl p-4 sm:p-5">
                                <p class="text-sm text-blue-700">আজকের বিক্রি</p>
                                <p class="text-xl sm:text-2xl font-bold text-gray-900 mt-2">
                                    ৳ ১২,৫০০
                                </p>
                                <p class="text-xs text-gray-400 mt-2">নমুনা হিসাব</p>
                            </div>

                            <div class="bg-emerald-50 rounded-2xl p-4 sm:p-5">
                                <p class="text-sm text-emerald-700">আজকের আয়</p>
                                <p class="text-xl sm:text-2xl font-bold text-gray-900 mt-2">
                                    ৳ ১,৫০০
                                </p>
                                <p class="text-xs text-gray-400 mt-2">নমুনা হিসাব</p>
                            </div>

                            <div class="bg-orange-50 rounded-2xl p-4 sm:p-5">
                                <p class="text-sm text-orange-700">আজকের ব্যয়</p>
                                <p class="text-xl sm:text-2xl font-bold text-gray-900 mt-2">
                                    ৳ ৮০০
                                </p>
                                <p class="text-xs text-gray-400 mt-2">নমুনা হিসাব</p>
                            </div>

                            <div class="bg-purple-50 rounded-2xl p-4 sm:p-5">
                                <p class="text-sm text-purple-700">কাস্টমার বাকি</p>
                                <p class="text-xl sm:text-2xl font-bold text-gray-900 mt-2">
                                    ৳ ৩,২০০
                                </p>
                                <p class="text-xs text-gray-400 mt-2">নমুনা হিসাব</p>
                            </div>

                        </div>

                        {{-- Product summary --}}
                        <div class="bg-gray-50 rounded-2xl p-4 sm:p-5 mt-4">

                            <div class="flex items-center justify-between">

                                <div>
                                    <p class="text-gray-500 text-sm">পণ্য ব্যবস্থাপনা</p>
                                    <p class="font-semibold text-gray-900 mt-1">
                                        স্টক রাখুন নিয়ন্ত্রণে
                                    </p>
                                </div>

                                <div class="text-3xl">📦</div>

                            </div>

                        </div>

                        <p class="text-center text-xs text-gray-400 mt-5">
                            ড্যাশবোর্ডের নমুনা প্রদর্শনী
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- Features --}}
{{-- Features --}}
<section id="features" class="py-12 md:py-16 bg-white">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="max-w-2xl mx-auto text-center">

            <span class="text-emerald-600 font-semibold text-sm">
                প্রয়োজনীয় সব সুবিধা
            </span>

            <h2 class="text-2xl md:text-4xl font-bold text-gray-900 mt-3">
                দোকানের সব কাজ এক জায়গায়
            </h2>

            <p class="text-gray-500 leading-7 mt-3 text-sm md:text-base">
                বিক্রি থেকে শুরু করে পণ্য, বাকি ও দৈনিক হিসাব—
                সবকিছু সহজেই পরিচালনা করুন।
            </p>

        </div>

        @php
            $features = [
                ['icon' => '🛒', 'title' => 'বিক্রি ও বিল', 'desc' => 'সহজে পণ্য বিক্রি করুন এবং ক্রেতাকে বিল দিন।'],
                ['icon' => '📦', 'title' => 'পণ্য ও স্টক', 'desc' => 'কোন পণ্য কত আছে, সহজেই জানতে পারবেন।'],
                ['icon' => '🧾', 'title' => 'পণ্য ক্রয়', 'desc' => 'কোথা থেকে কত টাকার পণ্য কিনেছেন, হিসাব রাখুন।'],
                ['icon' => '👥', 'title' => 'ক্রেতার হিসাব', 'desc' => 'ক্রেতার তথ্য, বাকি ও বাকি আদায়ের হিসাব রাখুন।'],
                ['icon' => '🏭', 'title' => 'সরবরাহকারীর হিসাব', 'desc' => 'পণ্য সরবরাহকারীর দেনা ও টাকা পরিশোধের হিসাব রাখুন।'],
                ['icon' => '💰', 'title' => 'আয় ও ব্যয়', 'desc' => 'দোকানের অন্যান্য আয় ও দৈনন্দিন খরচ লিখে রাখুন।'],
                ['icon' => '📊', 'title' => 'লাভ-ক্ষতির হিসাব', 'desc' => 'বিক্রি, পণ্যের খরচ ও ব্যয়ের হিসাব দেখুন।'],
                ['icon' => '📒', 'title' => 'বিভিন্ন রিপোর্ট', 'desc' => 'দৈনিক, মাসিক ও বার্ষিক হিসাব দেখুন।'],
                ['icon' => '↩️', 'title' => 'পণ্য ফেরত', 'desc' => 'বিক্রির পণ্য ফেরত ও ক্রয়ের পণ্য ফেরতের হিসাব রাখুন।'],
                ['icon' => '🕒', 'title' => 'দৈনিক হিসাব', 'desc' => 'প্রতিদিনের দোকানের লেনদেনের হিসাব রাখুন।'],
                ['icon' => '👨‍💼', 'title' => 'কর্মচারী ব্যবস্থাপনা', 'desc' => 'কর্মচারী ও তাদের কাজের অনুমতি পরিচালনা করুন।'],
                ['icon' => '📱', 'title' => 'মোবাইল ও কম্পিউটার', 'desc' => 'মোবাইল, ট্যাবলেট ও কম্পিউটার থেকে ব্যবহার করুন।'],
            ];
        @endphp

        <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 md:gap-4 mt-8 md:mt-10">

            @foreach($features as $feature)

                <div class="group border border-gray-100 hover:border-emerald-200 bg-white hover:bg-emerald-50/30 rounded-xl p-4 md:p-5 transition duration-200">

                    <div class="w-10 h-10 md:w-11 md:h-11 bg-emerald-50 group-hover:bg-emerald-100 rounded-xl flex items-center justify-center text-xl md:text-2xl transition">
                        {{ $feature['icon'] }}
                    </div>

                    <h3 class="font-bold text-gray-900 mt-3 text-sm md:text-base">
                        {{ $feature['title'] }}
                    </h3>

                    <p class="text-gray-500 text-xs md:text-sm leading-6 mt-1.5">
                        {{ $feature['desc'] }}
                    </p>

                </div>

            @endforeach

        </div>

    </div>

</section>
 

{{-- Data Protection --}}
<section class="py-12 md:py-16 bg-emerald-50/60">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="bg-white border border-emerald-100 rounded-2xl p-5 md:p-9">

            <div class="grid md:grid-cols-2 gap-7 md:gap-10 items-center">

                {{-- LEFT SIDE: Three Protection Points --}}
              {{-- LEFT SIDE: Protection Cards --}}
<div class="grid grid-cols-2 gap-4">

    <div class="group bg-gradient-to-br from-emerald-50 to-white
                border border-emerald-100 rounded-2xl p-5
                hover:shadow-lg hover:-translate-y-1 transition duration-300">

        <div class="w-12 h-12 flex items-center justify-center
                    bg-emerald-100 rounded-xl text-2xl">
            🗄️
        </div>

        <h3 class="font-bold text-gray-800 mt-4">
            তথ্য সংরক্ষণ
        </h3>

        <p class="text-sm text-gray-500 mt-2 leading-6">
            আপনার দোকানের প্রয়োজনীয় সকল তথ্য সুশৃঙ্খলভাবে সংরক্ষিত থাকবে।
        </p>
    </div>


    <div class="group bg-gradient-to-br from-blue-50 to-white
                border border-blue-100 rounded-2xl p-5
                hover:shadow-lg hover:-translate-y-1 transition duration-300">

        <div class="w-12 h-12 flex items-center justify-center
                    bg-blue-100 rounded-xl text-2xl">
            🔄
        </div>

        <h3 class="font-bold text-gray-800 mt-4">
            ব্যাকআপ সুবিধা
        </h3>

        <p class="text-sm text-gray-500 mt-2 leading-6">
            তথ্য হারানোর ঝুঁকি কমাতে ব্যাকআপ ও পুনরুদ্ধারের ব্যবস্থা।
        </p>
    </div>


    <div class="group bg-gradient-to-br from-violet-50 to-white
                border border-violet-100 rounded-2xl p-5
                hover:shadow-lg hover:-translate-y-1 transition duration-300">

        <div class="w-12 h-12 flex items-center justify-center
                    bg-violet-100 rounded-xl text-2xl">
            🔐
        </div>

        <h3 class="font-bold text-gray-800 mt-4">
            ব্যক্তিগত হিসাব
        </h3>

        <p class="text-sm text-gray-500 mt-2 leading-6">
            প্রতিটি দোকানের হিসাব ও তথ্য আলাদাভাবে পরিচালিত হয়।
        </p>
    </div>


    <div class="group bg-gradient-to-br from-orange-50 to-white
                border border-orange-100 rounded-2xl p-5
                hover:shadow-lg hover:-translate-y-1 transition duration-300">

        <div class="w-12 h-12 flex items-center justify-center
                    bg-orange-100 rounded-xl text-2xl">
            🛡️
        </div>

        <h3 class="font-bold text-gray-800 mt-4">
            তথ্যের গোপনীয়তা
        </h3>

        <p class="text-sm text-gray-500 mt-2 leading-6">
            অন্য কোনো দোকান আপনার ব্যবসার হিসাব দেখতে পারবে না।
        </p>
    </div>

</div>

                {{-- RIGHT SIDE: Main Content --}}
                <div>

                    <div class="w-14 h-14 bg-emerald-100 rounded-2xl flex items-center justify-center">
                        <svg class="w-8 h-8 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                    </div>

                    <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mt-4">
                        আপনার দোকানের তথ্য আমাদের কাছে গুরুত্বপূর্ণ
                    </h2>

                    <p class="text-gray-600 leading-7 text-sm md:text-base mt-3">
                        আপনার দোকানের বিক্রি, পণ্য, ক্রেতা ও আর্থিক হিসাব
                        যেন সঠিকভাবে সংরক্ষিত থাকে, সে বিষয়ে আমরা গুরুত্ব দিই।
                        তথ্যের গোপনীয়তা ও নিরাপত্তা নিশ্চিত করাকে আমরা
                        বিশেষ গুরুত্ব দিয়ে থাকি।
                    </p>

                    {{-- PRIVACY HIGHLIGHT --}}
                    <div class="mt-6 bg-emerald-50 border-2 border-emerald-200 rounded-2xl p-5">

                        <div class="flex items-center gap-2 text-emerald-700 font-bold text-sm mb-3">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="10" width="18" height="11" rx="2"/>
                                <path d="M7 10V7a5 5 0 0 1 10 0v3"/>
                            </svg>
                            আপনার ব্যবসার তথ্য সম্পূর্ণ ব্যক্তিগত
                        </div>

                        <p class="text-gray-800 text-base md:text-lg font-bold leading-8">
                            আপনার দোকানের কোনো তথ্য বা হিসাব অন্য কোনো দোকান দেখতে পারবে না।
                        </p>

                        <div class="mt-3 pt-3 border-t border-emerald-200">
                            <p class="text-emerald-800 text-sm md:text-base font-semibold leading-7">
                                এমনকি আমাদের OS Shop Management কর্তৃপক্ষও আপনার অনুমতি ছাড়া আপনার দোকানের ব্যক্তিগত হিসাব দেখতে পারবে না।
                            </p>
                        </div>

                    </div>

                </div>

            </div>

            <p class="text-xs text-gray-400 border-t border-gray-100 mt-6 pt-4 leading-5">
                তথ্যের নিরাপত্তা ও ব্যাকআপের কার্যকারিতা বাস্তবায়িত প্রযুক্তিগত ব্যবস্থা,
                অ্যাক্সেস নিয়ন্ত্রণ এবং ব্যাকআপ নীতির ওপর নির্ভরশীল।
            </p>

        </div>

    </div>

</section>




    {{-- About --}}
    <section id="about" class="bg-gray-50 py-16 md:py-24">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid lg:grid-cols-2 gap-12 items-center">

                <div>

                    <span class="text-emerald-600 font-semibold">
                        OS Shop Management
                    </span>

                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 leading-tight mt-4">
                        দোকানের হিসাব রাখার জন্য
                        সহজ ও আধুনিক সমাধান
                    </h2>

                    <p class="text-gray-600 leading-8 mt-6">
                        ছোট ও মাঝারি দোকানের দৈনিক কার্যক্রম
                        সহজভাবে পরিচালনা করার উদ্দেশ্যে OS Shop Management
                        তৈরি করা হচ্ছে। দোকানের বিক্রি, ক্রয়, পণ্য, বাকি,
                        আয় ও ব্যয়ের হিসাব একটি জায়গায় পরিচালনা করা যাবে।
                    </p>

                    <a href="{{ route('register') }}"
                       class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-xl font-semibold mt-8 cursor-pointer">
                        অ্যাকাউন্ট তৈরি করুন →
                    </a>

                </div>


                <div class="grid grid-cols-2 gap-4">

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <div class="text-3xl">⚡</div>
                        <h3 class="font-bold text-gray-900 mt-4">দ্রুত পরিচালনা</h3>
                        <p class="text-sm text-gray-500 leading-7 mt-3">
                            দৈনন্দিন কাজ দ্রুত সম্পন্ন করুন।
                        </p>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <div class="text-3xl">📱</div>
                        <h3 class="font-bold text-gray-900 mt-4">মোবাইল উপযোগী</h3>
                        <p class="text-sm text-gray-500 leading-7 mt-3">
                            মোবাইল ও কম্পিউটার থেকে ব্যবহার করুন।
                        </p>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <div class="text-3xl">📋</div>
                        <h3 class="font-bold text-gray-900 mt-4">গোছানো হিসাব</h3>
                        <p class="text-sm text-gray-500 leading-7 mt-3">
                            সব হিসাব একটি জায়গায় রাখুন।
                        </p>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <div class="text-3xl">🔐</div>
                        <h3 class="font-bold text-gray-900 mt-4">নিজস্ব অ্যাকাউন্ট</h3>
                        <p class="text-sm text-gray-500 leading-7 mt-3">
                            নিজস্ব দোকানের হিসাব আলাদাভাবে পরিচালনা করুন।
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </section>


 
<!-- Pricing Section -->
<section id="pricing" class="py-14 sm:py-20 bg-gradient-to-b from-green-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-10">
            <span class="inline-block bg-green-100 text-green-700 text-xs sm:text-sm font-semibold px-4 py-2 rounded-full mb-4">
                OUR PRICING
            </span>

            <h2 class="text-2xl sm:text-4xl font-extrabold text-gray-900">
                সহজ মূল্য, <span class="text-green-600">সম্পূর্ণ সমাধান</span>
            </h2>

            <p class="text-gray-500 mt-3 text-sm sm:text-base">
                দোকান পরিচালনার সব প্রয়োজনীয় সুবিধা এখন একটি প্যাকেজেই।
            </p>
        </div>

        <div class="max-w-lg mx-auto">
            <div class="bg-white rounded-3xl shadow-2xl border border-gray-100 overflow-hidden">

                <!-- Header -->
                <div class="bg-gradient-to-r from-green-700 to-emerald-500 px-6 py-7 text-center text-white">

                    <div class="w-14 h-14 mx-auto rounded-2xl bg-white/20 flex items-center justify-center mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-8 h-8"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="M3 21h18"/>
                            <path d="M5 21V7l8-4v18"/>
                            <path d="M19 21V11l-6-4"/>
                            <path d="M9 9v.01M9 12v.01M9 15v.01M9 18v.01"/>
                            <path d="M16 13v.01M16 16v.01M16 19v.01"/>
                        </svg>
                    </div>

                    <h3 class="text-2xl font-extrabold">OS Shop Complete</h3>
                    <p class="text-green-50 text-sm mt-1">
                        আপনার দোকানের পূর্ণাঙ্গ ডিজিটাল ব্যবস্থাপনা
                    </p>
                </div>

                <div class="p-5 sm:p-7">

                    <!-- Pricing -->
                    <div class="grid grid-cols-2 gap-3 mb-7">

                        <div class="rounded-2xl border border-gray-200 bg-gray-50 p-4 text-center">
                            <p class="text-sm font-medium text-gray-500">মাসিক প্যাকেজ</p>
                            <h4 class="text-3xl font-extrabold text-gray-900 mt-2">
                                ৳৪০০
                            </h4>
                            <p class="text-xs text-gray-500 mt-1">প্রতি মাসে</p>
                        </div>

                        <div class="relative rounded-2xl border-2 border-green-500 bg-green-50 p-4 text-center">
                            <span class="absolute -top-3 left-1/2 -translate-x-1/2 bg-green-600 text-white text-[10px] font-bold px-3 py-1 rounded-full whitespace-nowrap">
                                BEST VALUE
                            </span>
                            <p class="text-sm font-semibold text-green-700">বাৎসরিক প্যাকেজ</p>
                            <h4 class="text-3xl font-extrabold text-green-700 mt-2">
                                ৳৪,৫০০
                            </h4>
                            <p class="text-xs text-green-700 mt-1">প্রতি বছর</p>
                        </div>

                    </div>

                    <!-- Benefits -->
                    <div class="mb-6">

                        <div class="flex items-center justify-between mb-4">
                            <h4 class="text-lg font-bold text-gray-900">
                                প্যাকেজের বিশেষ সুবিধাসমূহ
                            </h4>
                            <span class="text-xs font-semibold text-green-700 bg-green-50 px-2.5 py-1 rounded-full">
                                ৬টি সুবিধা
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                            <!-- 1. Complete Features -->
                            <div class="flex items-center gap-3 p-3 rounded-xl bg-blue-50 border border-blue-100">
                                <div class="w-10 h-10 shrink-0 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="3" width="7" height="7" rx="1"/>
                                        <rect x="14" y="3" width="7" height="7" rx="1"/>
                                        <rect x="3" y="14" width="7" height="7" rx="1"/>
                                        <rect x="14" y="14" width="7" height="7" rx="1"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-800">সম্পূর্ণ ফিচার</p>
                                    <p class="text-xs text-gray-500">সব সুবিধা এক প্যাকেজে</p>
                                </div>
                            </div>

                            <!-- 2. Technical Support -->
                            <div class="flex items-center gap-3 p-3 rounded-xl bg-emerald-50 border border-emerald-100">
                                <div class="w-10 h-10 shrink-0 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M4 12a8 8 0 0 1 16 0"/>
                                        <path d="M4 12v4a2 2 0 0 0 2 2h2v-6H6a2 2 0 0 0-2 2"/>
                                        <path d="M20 12v4a2 2 0 0 1-2 2h-2v-6h2a2 2 0 0 1 2 2"/>
                                        <path d="M12 20h2"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-800">ফ্রি টেকনিক্যাল সাপোর্ট</p>
                                    <p class="text-xs text-gray-500">কারিগরি ত্রুটির সমাধান</p>
                                </div>
                            </div>

                            <!-- 3. Data Security -->
                            <div class="flex items-center gap-3 p-3 rounded-xl bg-violet-50 border border-violet-100">
                                <div class="w-10 h-10 shrink-0 rounded-xl bg-violet-100 text-violet-600 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                                        <path d="m9 12 2 2 4-4"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-800">তথ্যের নিরাপত্তা</p>
                                    <p class="text-xs text-gray-500">ডেটা সংরক্ষণ ও ব্যাকআপ</p>
                                </div>
                            </div>

                            <!-- 4. Free Setup -->
                            <div class="flex items-center gap-3 p-3 rounded-xl bg-orange-50 border border-orange-100">
                                <div class="w-10 h-10 shrink-0 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m14.7 6.3 3 3"/>
                                        <path d="M4 20l4.5-1 11-11a2.12 2.12 0 0 0-3-3l-11 11L4 20z"/>
                                        <path d="M12 5 9 2"/>
                                        <path d="m2 9 3 3"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-800">ফ্রি সেটআপ</p>
                                    <p class="text-xs text-gray-500">আমাদের প্রতিনিধি গিয়ে সেটআপ করবেন</p>
                                </div>
                            </div>

                            <!-- 5. Branding -->
                            <div class="flex items-center gap-3 p-3 rounded-xl bg-pink-50 border border-pink-100">
                                <div class="w-10 h-10 shrink-0 rounded-xl bg-pink-100 text-pink-600 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="4" width="18" height="16" rx="2"/>
                                        <circle cx="9" cy="10" r="2"/>
                                        <path d="M21 15l-5-5L5 20"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-800">নিজস্ব ব্র্যান্ডিং</p>
                                    <p class="text-xs text-gray-500">দোকানের নাম ও লোগো</p>
                                </div>
                            </div>

                            <!-- 6. Any Device -->
                            <div class="flex items-center gap-3 p-3 rounded-xl bg-cyan-50 border border-cyan-100">
                                <div class="w-10 h-10 shrink-0 rounded-xl bg-cyan-100 text-cyan-600 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="2" y="3" width="15" height="12" rx="2"/>
                                        <path d="M7 21h5M9.5 15v6"/>
                                        <rect x="16" y="8" width="6" height="13" rx="1.5"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-800">যেকোনো ডিভাইসে</p>
                                    <p class="text-xs text-gray-500">মোবাইল ও কম্পিউটারে ব্যবহার</p>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- CTA -->
                    <a href="#contact"
                       class="flex items-center justify-center gap-2 w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-green-100 transition">

                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.96.36 1.9.7 2.8a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.34 1.84.58 2.8.7A2 2 0 0 1 22 16.92z"/>
                        </svg>

                        প্যাকেজটি নিতে যোগাযোগ করুন
                    </a>

                    <p class="text-center text-xs text-gray-400 mt-4">
                        কোনো ফিচারের জন্য আলাদা চার্জ নেই।
                    </p>

                </div>
            </div>
        </div>
    </div>
</section>




    
    {{-- CTA --}}
    <section class="py-16 md:py-24">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-emerald-600 rounded-3xl px-6 py-14 md:px-16 md:py-16 text-center text-white">

                <h2 class="text-3xl md:text-4xl font-bold leading-tight">
                    আপনার দোকানের হিসাব শুরু করুন আজই
                </h2>

                <p class="text-emerald-100 leading-8 max-w-2xl mx-auto mt-5">
                    দৈনিক দোকান পরিচালনা ও হিসাবকে আরও সহজ,
                    সুন্দর এবং গোছানো করতে OS Shop ব্যবহার করুন।
                </p>

                <a href="{{ route('register') }}"
                   class="inline-flex items-center gap-2 bg-white text-emerald-700 hover:bg-emerald-50 px-7 py-3.5 rounded-xl font-bold mt-8 transition cursor-pointer">
                    অ্যাকাউন্ট তৈরি করুন
                    <span>→</span>
                </a>

            </div>

        </div>

    </section>


    {{-- Footer --}}
    <footer id="contact" class="border-t border-gray-100 bg-white">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

            <div class="grid sm:grid-cols-2 gap-8">

                <div>

                    <div class="flex items-center gap-3">

                        <div class="w-10 h-10 bg-emerald-600 rounded-xl flex items-center justify-center text-white font-bold">
                            OS
                        </div>

                        <h3 class="text-xl font-bold text-gray-900">
                            OS Shop Management
                        </h3>

                    </div>

                    <p class="text-gray-500 leading-7 mt-4 max-w-md">
                        দোকানের বিক্রি, ক্রয়, স্টক, আয়, ব্যয়
                        ও দৈনিক হিসাব পরিচালনার সহজ সমাধান।
                    </p>

                </div>


                <div class="sm:text-right">

                    <h4 class="font-bold text-gray-900">
                        অ্যাকাউন্ট
                    </h4>

                    <div class="flex flex-col sm:items-end gap-3 mt-4 text-gray-500">

                        <a href="{{ route('login') }}"
                           class="hover:text-emerald-600 cursor-pointer">
                            লগইন
                        </a>

                        <a href="{{ route('register') }}"
                           class="hover:text-emerald-600 cursor-pointer">
                            রেজিস্ট্রেশন
                        </a>

                    </div>

                </div>

            </div>


            <div class="border-t border-gray-100 mt-8 pt-6 text-center text-sm text-gray-400">

                © {{ date('Y') }} OS Shop Management.
                All rights reserved.

            </div>

        </div>

    </footer>

</div>

@endsection
