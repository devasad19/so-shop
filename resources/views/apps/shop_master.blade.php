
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

<script src="https://unpkg.com/lucide@latest"></script>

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


/* Sidebar Navigation */

.sidebar-navigation {
    scrollbar-width: thin;
    scrollbar-color: #d1d5db transparent;
}

.menu-link,
.menu-group-button {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 11px 13px;
    margin-bottom: 4px;
    border-radius: 10px;
    color: #4b5563;
    font-size: 14px;
    font-weight: 500;
    text-align: left;
    transition: all .2s ease;
}

.menu-link {
    justify-content: flex-start;
    text-decoration: none;
}

.menu-link:hover,
.menu-group-button:hover {
    background: #f3f4f6;
    color: var(--theme-color);
}

.menu-icon {
    width: 19px;
    height: 19px;
    flex-shrink: 0;
    stroke-width: 1.8;
}

.menu-arrow {
    width: 16px;
    height: 16px;
    flex-shrink: 0;
    transition: transform .2s ease;
}

.menu-active {
    background: color-mix(in srgb, var(--theme-color) 10%, white);
    color: var(--theme-color);
    font-weight: 700;
}

.menu-group-active {
    color: var(--theme-color);
    font-weight: 600;
}

.menu-submenu {
    margin: 3px 0 8px 24px;
    padding-left: 13px;
    border-left: 1px solid #e5e7eb;
}

.submenu-link {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 9px 10px;
    margin-bottom: 2px;
    border-radius: 8px;
    font-size: 13px;
    color: #6b7280;
    transition: all .2s ease;
    text-decoration: none;
}

.submenu-link:hover {
    background: #f3f4f6;
    color: var(--theme-color);
}

.submenu-link svg {
    width: 16px;
    height: 16px;
    flex-shrink: 0;
    stroke-width: 1.8;
}

.submenu-active {
    background: color-mix(in srgb, var(--theme-color) 10%, white);
    color: var(--theme-color);
    font-weight: 600;
}

.submenu-divider {
    border-top: 1px solid #e5e7eb;
    margin: 7px 8px;
}

.menu-soon {
    margin-left: auto;
    font-size: 9px;
    color: #9ca3af;
    background: #f3f4f6;
    padding: 2px 5px;
    border-radius: 5px;
}

.menu-disabled {
    opacity: .65;
    cursor: not-allowed;
}

/* Sidebar Collapsed */

@media (min-width: 1024px) {

    .sidebar-collapsed .sidebar {
        width: 80px !important;
    }

    .sidebar-collapsed .main-area {
        margin-left: 80px !important;
    }

    .sidebar-collapsed .sidebar-brand-text,
    .sidebar-collapsed .sidebar-label,
    .sidebar-collapsed .sidebar-section-title,
    .sidebar-collapsed .sidebar-arrow,
    .sidebar-collapsed .sidebar-bottom,
    .sidebar-collapsed .menu-submenu {
        display: none !important;
    }

    .sidebar-collapsed .sidebar > div:first-child {
        padding-left: 19px;
        padding-right: 19px;
    }

    .sidebar-collapsed .menu-link,
    .sidebar-collapsed .menu-group-button {
        justify-content: center;
        padding: 13px 10px;
    }

    .sidebar-collapsed .menu-group-button > span {
        justify-content: center;
    }

    .sidebar-collapsed .menu-icon {
        width: 21px;
        height: 21px;
    }
}

/* Dark Mode */

html.dark .menu-link,
html.dark .menu-group-button {
    color: #d1d5db;
}

html.dark .menu-link:hover,
html.dark .menu-group-button:hover,
html.dark .submenu-link:hover {
    background: #374151;
}

html.dark .menu-active,
html.dark .submenu-active {
    background: color-mix(in srgb, var(--theme-color) 22%, #1f2937);
    color: #a7f3d0;
}

html.dark .menu-submenu {
    border-color: #374151;
}

html.dark .submenu-link {
    color: #9ca3af;
}

html.dark .submenu-divider {
    border-color: #374151;
}

html.dark .menu-soon {
    background: #374151;
    color: #9ca3af;
}

@media (min-width: 1024px) {

    .main-area {
        margin-left: 18rem;
        width: calc(100% - 18rem);
        min-width: 0;
    }

    .sidebar-collapsed aside {
        width: 5rem !important;
    }

    .sidebar-collapsed .main-area {
        margin-left: 5rem !important;
        width: calc(100% - 5rem) !important;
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

        sidebarCollapsed: @js(($shopSettings['sidebar_style'] ?? 'expanded') === 'collapsed'),

        openGroups: {
            sales: @js(request()->routeIs('owner.sales.*')),
            inventory: @js(request()->routeIs('owner.shop-products.*', 'owner.categories.*', 'owner.units.*', 'owner.purchases.*')),
            people: @js(request()->routeIs('owner.customers.*', 'owner.customer-due.*', 'admin.suppliers.*')),
            supplier: @js(request()->routeIs('owner.supplier-payments.*')),
            accounts: @js(request()->routeIs('owner.income-expense.*', 'owner.other-incomes.*', 'owner.expenses.*'))
        }
    }"
    :class="sidebarCollapsed ? 'sidebar-collapsed' : ''"
    class="min-h-screen w-full overflow-x-hidden">

    {{-- Mobile Sidebar Overlay --}}
    <div x-show="sidebarOpen"
         x-cloak
         @click="sidebarOpen = false"
         class="fixed inset-0 bg-black/40 z-40 lg:hidden"
         style="display:none">
    </div>

 
    @include('backend.owner.partials.aside')


    {{-- Main Area --}}
<div class="main-area w-full min-w-0 min-h-screen lg:ml-72 flex flex-col">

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
      <main class="flex-1 w-full min-w-0 p-4 md:p-6 lg:p-8">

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


<script>
    document.addEventListener('DOMContentLoaded', function () {

        if (window.lucide) {
            lucide.createIcons();
        }

    });
</script>

@yield('scripts')

</body>
</html>
