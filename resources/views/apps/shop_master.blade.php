
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#059669">

    <title>@yield('title', 'OS Shop Management')</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
:root {
    --theme-color: {{ $themeColorHex }};
}

[x-cloak] {
    display: none !important;
}

/* Theme color */
.theme-bg {
    background-color: var(--theme-color) !important;
}

.theme-text {
    color: var(--theme-color) !important;
}

.theme-border {
    border-color: var(--theme-color) !important;
}

/* Existing Tailwind accent colors */
.bg-emerald-600,
.bg-blue-600 {
    background-color: var(--theme-color) !important;
}

.text-emerald-600,
.text-emerald-700,
.text-blue-600,
.text-blue-700 {
    color: var(--theme-color) !important;
}

.border-emerald-600,
.border-blue-600 {
    border-color: var(--theme-color) !important;
}

/* Dark mode */
html.dark body {
    background-color: #111827 !important;
    color: #e5e7eb !important;
}

html.dark header,
html.dark aside,
html.dark footer,
html.dark .bg-white {
    background-color: #1f2937 !important;
    color: #e5e7eb !important;
}

html.dark .bg-gray-50,
html.dark .bg-gray-100 {
    background-color: #111827 !important;
}

html.dark .border-gray-100,
html.dark .border-gray-200,
html.dark .border-gray-300 {
    border-color: #374151 !important;
}

html.dark .text-gray-800,
html.dark .text-gray-700,
html.dark .text-gray-600 {
    color: #e5e7eb !important;
}

html.dark .text-gray-500,
html.dark .text-gray-400 {
    color: #9ca3af !important;
}

html.dark input,
html.dark select,
html.dark textarea {
    background-color: #374151 !important;
    color: #f9fafb !important;
    border-color: #4b5563 !important;
}

html.dark input::placeholder,
html.dark textarea::placeholder {
    color: #9ca3af !important;
}

/* Sidebar collapsed - Desktop */
@media (min-width: 1024px) {

    .sidebar-collapsed aside {
        width: 5rem !important;
    }

    .sidebar-collapsed .main-area {
        margin-left: 5rem !important;
    }

    .sidebar-collapsed aside > div:first-child a > div:last-child {
        display: none;
    }

    .sidebar-collapsed aside > div.flex-1 > p {
        display: none;
    }

    .sidebar-collapsed aside > div.flex-1 > a > span:last-child {
        display: none;
    }

    .sidebar-collapsed aside > div.flex-1 > a {
        justify-content: center;
        padding-left: 0.5rem;
        padding-right: 0.5rem;
    }

    .sidebar-collapsed aside .ml-4,
    .sidebar-collapsed aside .ml-8 {
        display: none !important;
    }

    .sidebar-collapsed aside > div:last-child {
        display: none;
    }
}

    </style>

    @stack('styles')
</head>

<body class="min-h-screen bg-gray-50 text-gray-800 antialiased">

<div
    x-data="{
        sidebarOpen: false,
        profileOpen: false,
        sidebarCollapsed: @js(($shopSettings['sidebar_style'] ?? 'expanded') === 'collapsed')
    }"
    :class="sidebarCollapsed ? 'sidebar-collapsed' : ''"
    class="min-h-screen">

    {{-- Mobile Sidebar Overlay --}}
    <div x-show="sidebarOpen"
         x-cloak
         @click="sidebarOpen = false"
         class="fixed inset-0 bg-black/40 z-40 lg:hidden"
         style="display:none">
    </div>

    {{-- Sidebar --}}
<aside
    class="fixed inset-y-0 left-0 z-50 w-72 bg-white border-r border-gray-200 flex flex-col transform transition-all duration-300 lg:translate-x-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">

        {{-- Logo --}}
        <div class="h-20 flex items-center justify-between px-6 border-b border-gray-100">

            <a href="{{ route('owner.dashboard') }}"
               class="flex items-center gap-3 cursor-pointer">

                <div class="w-11 h-11 bg-emerald-600 rounded-2xl flex items-center justify-center text-white text-xl font-bold shadow-sm">
                    OS
                </div>

                <div>
                    <h1 class="font-bold text-lg text-gray-800 leading-tight">
                        OS Shop
                    </h1>

                    <p class="text-xs text-gray-400">
                        Shop Management
                    </p>
                </div>

            </a>

            <button type="button"
                    @click="sidebarOpen = false"
                    class="lg:hidden text-gray-500 hover:bg-gray-100 p-2 rounded-lg cursor-pointer">
                ✕
            </button>

        </div>

        {{-- Sidebar Menu --}}
        <div class="flex-1 overflow-y-auto px-4 py-5">

            {{-- Dashboard --}}
            <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">
                Dashboard
            </p>

            <a href="{{ route('owner.dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl mb-2 transition cursor-pointer
               {{ request()->routeIs('owner.dashboard') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">

                <span>🏠</span>
                <span>ড্যাশবোর্ড</span>

            </a>


            {{-- Management --}}
            <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mt-7 mb-3">
                ব্যবস্থাপনা
            </p>


{{-- Sales --}}
<a href="{{ route('owner.sales.create') }}"
   class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-emerald-50 hover:text-emerald-700 transition">

    <svg xmlns="http://www.w3.org/2000/svg"
         width="20" height="20" viewBox="0 0 24 24"
         fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="9" cy="21" r="1"></circle>
        <circle cx="20" cy="21" r="1"></circle>
        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
    </svg>

    <span>নতুন বিক্রি</span>
</a>

<a href="{{ route('owner.sales.index') }}"
   class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-emerald-50 hover:text-emerald-700 transition">

    <svg xmlns="http://www.w3.org/2000/svg"
         width="20" height="20" viewBox="0 0 24 24"
         fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M3 3v18h18"></path>
        <path d="M8 16V8"></path>
        <path d="M13 16V5"></path>
        <path d="M18 16v-3"></path>
    </svg>

    <span>বিক্রির ইতিহাস</span>
</a>


            {{-- Products --}}
            <a href="{{ route('owner.shop-products.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl mb-1 transition cursor-pointer
               {{ request()->routeIs('owner.shop-products.index', 'owner.shop-products.show', 'owner.shop-products.purchase', 'owner.shop-products.purchase.store') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">

                <span>📦</span>
                <span>পণ্য</span>

            </a>

            {{-- Product Catalog --}}
            <a href="{{ route('owner.shop-products.catalog') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl mb-1 transition cursor-pointer
               {{ request()->routeIs('owner.shop-products.catalog') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">

                <span>➕</span>
                <span>পণ্য যোগ করুন</span>

            </a>

            {{-- Categories --}}
            <a href="{{ route('owner.categories.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl mb-1 transition cursor-pointer
               {{ request()->routeIs('owner.categories.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">

                <span>🏷️</span>
                <span>ক্যাটাগরি</span>

            </a>

            {{-- Units --}}
            <a href="{{ route('owner.units.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl mb-1 transition cursor-pointer
               {{ request()->routeIs('owner.units.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">

                <span>📏</span>
                <span>Unit</span>

            </a>

            {{-- Purchase --}}
<a href="{{ route('owner.purchases.index') }}"
   class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-emerald-50">
    <span>🛒</span>
    <span>ক্রয় / Purchase</span>
</a>

            {{-- Customers --}}
           
            <a href="{{ route('owner.customers.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl mb-1 transition cursor-pointer
               {{ request()->routeIs('owner.units.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
                <span>👥</span>
                <span>কাস্টমার</span>

            </a>
           
            <a href="{{ route('owner.customer-due.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl mb-1 transition cursor-pointer
               {{ request()->routeIs('owner.units.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
                <span>👥</span>
                <span>কাস্টমার বাকি</span>

            </a>


            
            {{-- Suppliers --}}
            <a href="{{ route('admin.suppliers.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl mb-1 transition cursor-pointer
               {{ request()->routeIs('owner.units.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">

                <span>🏭</span>
                <span>সরবরাহকারী</span>

            </a>


            
{{-- Supplier Payment --}}
<div x-data="{ open: request()->routeIs('owner.supplier-payments.*') }">

    <button
        @click="open = !open"
        class="w-full flex items-center justify-between px-4 py-3 rounded-lg
        hover:bg-gray-100 text-gray-700">

        <span class="flex items-center gap-3">
            <i class="fas fa-money-bill-wave"></i>
            <span>Supplier Payment</span>
        </span>

        <i class="fas fa-chevron-down text-xs transition-transform"
           :class="open ? 'rotate-180' : ''"></i>
    </button>

    <div x-show="open" x-collapse class="pl-10 mt-1 space-y-1">

{{-- Supplier Due List --}}
<a href="{{ route('owner.supplier-payments.index') }}"
   class="block px-3 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-100">
    Supplier Due List
</a>

{{-- Supplier Ledger --}}
<a href="{{ route('owner.supplier-payments.ledger-index') }}"
   class="block px-3 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-100">
    Supplier Ledger
</a>

{{-- Payment History --}}
<a href="{{ route('owner.supplier-payments.history') }}"
   class="block px-3 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-100">
    Payment History
</a>
    </div>
</div>
 

{{-- Expense Menu --}}
<div x-data="{ expenseOpen: {{ request()->routeIs('owner.expenses.*') ? 'true' : 'false' }} }">

    <button
        type="button"
        @click="expenseOpen = !expenseOpen"
        class="w-full flex items-center justify-between px-3 py-2 rounded-lg text-sm text-gray-700 hover:bg-gray-100"
    >
        <span class="flex items-center gap-2">
            <i class="fas fa-money-bill-wave"></i>
           <h4> 📒 Expense</h4>
        </span>

        <i class="fas fa-chevron-down text-xs"></i>
    </button>

    <div x-show="expenseOpen" x-cloak class="ml-4 mt-1 space-y-1">

        {{-- Expense List --}}
        <a href="{{ route('owner.expenses.index') }}"
           class="block px-3 py-2 rounded-lg text-sm
           {{ request()->routeIs('owner.expenses.index') || request()->routeIs('owner.expenses.show') || request()->routeIs('owner.expenses.edit') || request()->routeIs('owner.expenses.create') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
            Expense List
        </a>

        {{-- Add Expense --}}
        <a href="{{ route('owner.expenses.create') }}"
           class="block px-3 py-2 rounded-lg text-sm
           {{ request()->routeIs('owner.expenses.create') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
            Add Expense
        </a>

        {{-- Expense Categories --}}
        <a href="{{ route('owner.expenses.categories.index') }}"
           class="block px-3 py-2 rounded-lg text-sm
           {{ request()->routeIs('owner.expenses.categories.*') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
            Expense Categories
        </a>

    </div>
</div>




            {{-- Returns --}}
            <a href="#"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-500 hover:bg-gray-50 transition cursor-pointer opacity-70 mb-1">

                <span>↩️</span>
                <span>ফেরত</span>
                <span class="ml-auto text-[10px] text-gray-400">Soon</span>

            </a>


            {{-- Accounts --}}
            <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mt-7 mb-3">
                হিসাব
            </p>

 <div x-data="{ incomeExpenseOpen: {{ request()->routeIs('owner.income-expense.*', 'owner.other-incomes.*', 'owner.expenses.*') ? 'true' : 'false' }} }">

    <button type="button"
            @click="incomeExpenseOpen = !incomeExpenseOpen"
            class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-gray-100">

        <span class="flex items-center gap-3">
            <i class="fas fa-chart-line w-5"></i>
            <span>💰 আয়-ব্যয়</span>
        </span>

        <i class="fas fa-chevron-down text-xs"
           :class="{ 'rotate-180': incomeExpenseOpen }"></i>
    </button>

    <div x-show="incomeExpenseOpen" x-cloak x-transition
         class="ml-8 mt-1 space-y-1">

        <a href="{{ route('owner.income-expense.index') }}"
           class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('owner.income-expense.index') ? 'bg-blue-50 text-blue-600' : 'hover:bg-gray-100' }}">
            📊 আয়-ব্যয়ের সারসংক্ষেপ
        </a>

        <a href="{{ route('owner.income-expense.income') }}"
           class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('owner.income-expense.income') || request()->routeIs('owner.other-incomes.*') ? 'bg-blue-50 text-blue-600' : 'hover:bg-gray-100' }}">
            📈 আয়ের হিসাব
        </a>

        <a href="{{ route('owner.income-expense.expense') }}"
           class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('owner.income-expense.expense') || request()->routeIs('owner.expenses.*') ? 'bg-blue-50 text-blue-600' : 'hover:bg-gray-100' }}">
            📉 ব্যয়ের হিসাব
        </a>

        <a href="{{ route('owner.income-expense.report') }}"
           class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('owner.income-expense.report') ? 'bg-blue-50 text-blue-600' : 'hover:bg-gray-100' }}">
            📅 মাসিক ও বার্ষিক রিপোর্ট
        </a>

    </div>
</div>




            <!-- @php
                $accountItems = [
                    ['icon' => '💰', 'name' => 'আয় ও ব্যয়'],
                    ['icon' => '📒', 'name' => 'হিসাবের খাতা'],
                    ['icon' => '🕒', 'name' => 'দৈনিক হিসাব'],
                    ['icon' => '📊', 'name' => 'রিপোর্ট'],
                ];
            @endphp

            @foreach($accountItems as $item)

                <a href="#"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-500 hover:bg-gray-50 transition cursor-pointer opacity-70 mb-1">

                    <span>{{ $item['icon'] }}</span>
                    <span>{{ $item['name'] }}</span>
                    <span class="ml-auto text-[10px] text-gray-400">Soon</span>

                </a>

            @endforeach -->


            {{-- Settings --}}
            <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mt-7 mb-3">
                অন্যান্য
            </p>

      


            <a href="{{ route('owner.settings.index') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-lg
            {{ request()->routeIs('owner.settings.*') ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">

                
                <span>⚙️ Settings</span>

            </a>


        </div>


        {{-- Sidebar Bottom --}}
        <div class="p-4 border-t border-gray-100">

            <div class="bg-emerald-50 rounded-2xl p-4">

                <p class="text-sm font-semibold text-emerald-800">
                    OS Shop Management
                </p>

                <p class="text-xs text-emerald-600 mt-1">
                    আপনার দোকানের ব্যবস্থাপনা সহজ করুন।
                </p>

            </div>

        </div>

    </aside>


    {{-- Main Area --}}
<div class="main-area min-h-screen lg:ml-72 flex flex-col">

        {{-- Header --}}
        <header class="sticky top-0 z-30 bg-white border-b border-gray-200">

            <div class="h-16 px-4 md:px-6 flex items-center justify-between">

                {{-- Left --}}
                <div class="flex items-center gap-3">

                    <button type="button"
                            @click="sidebarOpen = true"
                            class="lg:hidden p-2 rounded-xl hover:bg-gray-100 text-gray-600 cursor-pointer">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-6 h-6"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M4 6h16M4 12h16M4 18h16"/>

                        </svg>

                    </button>

                    <div>
                        <p class="text-xs text-gray-400">
                            OS Shop Management
                        </p>

                        <h2 class="font-semibold text-gray-800">
                            @yield('page_heading', 'Dashboard')
                        </h2>
                    </div>

                </div>


                {{-- Right --}}
                <div class="flex items-center gap-3">

                    {{-- Profile Dropdown --}}
                    <div class="relative" @click.outside="profileOpen = false">

                        <button type="button"
                                @click="profileOpen = !profileOpen"
                                class="flex items-center gap-2 p-2 rounded-xl hover:bg-gray-50 cursor-pointer">

                            <div class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold">

                                {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}

                            </div>

                            <div class="hidden sm:block text-left">

                                <p class="text-sm font-semibold text-gray-700">
                                    {{ auth()->user()->name ?? 'User' }}
                                </p>

                                <p class="text-xs text-gray-400">
                                    Account
                                </p>

                            </div>

                            <span class="text-gray-400 text-xs">
                                ▼
                            </span>

                        </button>


                        {{-- Dropdown --}}
                        <div x-show="profileOpen"
                             x-cloak
                             x-transition
                             style="display:none"
                             class="absolute right-0 mt-2 w-56 bg-white border border-gray-200 rounded-2xl shadow-xl overflow-hidden">

                            <div class="p-4 border-b">

                                <p class="font-semibold text-gray-800">
                                    {{ auth()->user()->name ?? 'User' }}
                                </p>

                                <p class="text-xs text-gray-400 mt-1">
                                    {{ auth()->user()->email ?? '' }}
                                </p>

                            </div>

                            <div class="p-2">

                                <a href="{{ route('owner.dashboard') }}"
                                   class="block px-3 py-2 rounded-lg hover:bg-gray-50 text-sm cursor-pointer">
                                    Dashboard
                                </a>

                                <form method="POST"
                                      action="{{ route('logout') }}">

                                    @csrf

                                    <button type="submit"
                                            class="w-full text-left px-3 py-2 rounded-lg hover:bg-red-50 text-red-600 text-sm cursor-pointer">

                                        Logout

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </header>


        {{-- Content --}}
        <main class="flex-1 p-4 md:p-6 lg:p-8">

            @if(session('success'))
                <div class="mb-5 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </main>


        {{-- Footer --}}
        <footer class="bg-white border-t border-gray-200 px-4 md:px-6 py-4">

            <div class="flex flex-col sm:flex-row justify-between items-center gap-2 text-xs text-gray-400">

                <p>
                    &copy; {{ date('Y') }} OS Shop Management
                </p>

                <p>
                    Shop Management System
                </p>

            </div>

        </footer>

    </div>

</div>


<script>
    (function () {
        const mode = @json($shopSettings['theme_mode'] ?? 'light');

        function applyTheme() {
            let isDark = false;

            if (mode === 'dark') {
                isDark = true;
            } else if (mode === 'system') {
                isDark = window.matchMedia(
                    '(prefers-color-scheme: dark)'
                ).matches;
            }

            document.documentElement.classList.toggle('dark', isDark);
        }

        applyTheme();

        if (mode === 'system') {
            window.matchMedia(
                '(prefers-color-scheme: dark)'
            ).addEventListener('change', applyTheme);
        }
    })();
</script>

@yield('scripts')

</body>
</html>
