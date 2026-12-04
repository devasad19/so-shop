
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="{{ $themeColorHex ?? '#059669' }}">

    <title>@yield('title', 'OS Shop Management')</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --theme-color: {{ $themeColorHex ?? '#059669' }};
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Hind Siliguri', 'Inter', sans-serif;
        }

        [x-cloak] {
            display: none !important;
        }

        html {
            scroll-behavior: smooth;
        }

        .theme-bg {
            background-color: var(--theme-color) !important;
        }

        .theme-text {
            color: var(--theme-color) !important;
        }

        .theme-border {
            border-color: var(--theme-color) !important;
        }

        .theme-hover:hover {
            color: var(--theme-color) !important;
        }

        .theme-button {
            background-color: var(--theme-color);
            color: white;
        }

        .theme-button:hover {
            filter: brightness(.92);
        }

        /* Dark Mode */
        html.dark body {
            background-color: #111827;
            color: #e5e7eb;
        }

        html.dark header,
        html.dark footer,
        html.dark .portal-surface {
            background-color: #1f2937 !important;
            color: #e5e7eb !important;
            border-color: #374151 !important;
        }

        html.dark .portal-muted {
            color: #9ca3af !important;
        }

        html.dark .portal-text {
            color: #f3f4f6 !important;
        }

        html.dark .portal-border {
            border-color: #374151 !important;
        }

        html.dark .portal-dropdown {
            background-color: #1f2937 !important;
            border-color: #374151 !important;
        }

        html.dark .portal-dropdown a:hover {
            background-color: #374151 !important;
        }

        html.dark input,
        html.dark select,
        html.dark textarea {
            background-color: #374151 !important;
            color: #f9fafb !important;
            border-color: #4b5563 !important;
        }

        @media (max-width: 767px) {
            .portal-mobile-menu {
                max-height: calc(100vh - 75px);
                overflow-y: auto;
            }
        }
    </style>

    @stack('styles')
</head>

<body class="min-h-screen bg-gray-50 text-gray-800 antialiased">

<div
    x-data="{
        mobileMenu: false,
        profileOpen: false
    }"
    @keydown.escape.window="mobileMenu = false; profileOpen = false"
    class="min-h-screen flex flex-col"
>

    {{-- Header / Navbar --}}
    <header class="sticky top-0 z-50 bg-white border-b border-gray-200 shadow-sm">

        <nav class="w-full">

            <div class="w-full px-4 sm:px-6 lg:px-10">

                <div class="flex items-center justify-between h-16 md:h-20">

                    {{-- Logo --}}
                
{{-- Logo --}}
<a href="{{ route('portal.home') }}"
   class="flex items-center gap-3 shrink-0">

    @if($shopLogoUrl)
        <img
            src="{{ $shopLogoUrl }}"
            alt="{{ $shopSettings['shop_name'] }}"
            class="w-11 h-11 rounded-xl object-contain bg-white border border-gray-100 p-1"
        >
    @else
        <div class="w-11 h-11 theme-bg rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-sm">
            OS
        </div>
    @endif

    <div>
        <h1 class="text-xl font-bold text-gray-900 portal-text leading-tight">
            {{ $shopSettings['shop_name'] ?: 'OS Shop' }}
        </h1>

        <p class="text-[11px] text-gray-500 portal-muted tracking-wider">
            SHOP MANAGEMENT
        </p>
    </div>

</a>

                    {{-- Desktop Navigation --}}
                    <div class="hidden md:flex items-center gap-7 lg:gap-9">

                        <a href="{{ route('portal.home') }}"
                           class="text-gray-600 portal-muted theme-hover font-medium transition">
                            হোম
                        </a>

                        <a href="{{ route('portal.home') }}#features"
                           class="text-gray-600 portal-muted theme-hover font-medium transition">
                            ফিচার
                        </a>

                        <a href="{{ route('portal.home') }}#about"
                           class="text-gray-600 portal-muted theme-hover font-medium transition">
                            আমাদের সম্পর্কে
                        </a>

                        <a href="{{ route('portal.home') }}#contact"
                           class="text-gray-600 portal-muted theme-hover font-medium transition">
                            যোগাযোগ
                        </a>

                    </div>


                    {{-- Right Side --}}
                    <div class="hidden md:flex items-center gap-3">

                        @auth

                            {{-- Dashboard --}}
                            <a href="{{ route('owner.dashboard') }}"
                               class="theme-button px-4 py-2.5 rounded-xl font-semibold transition shadow-sm">
                                ড্যাশবোর্ড
                            </a>


                            {{-- Profile Dropdown --}}
                            <div class="relative" @click.outside="profileOpen = false">

                                <button
                                    type="button"
                                    @click="profileOpen = !profileOpen"
                                    class="flex items-center gap-2 border border-gray-200 portal-border rounded-xl px-3 py-2 hover:bg-gray-50 transition"
                                >

                                    <div class="w-9 h-9 rounded-full theme-bg text-white flex items-center justify-center font-bold">
                                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                                    </div>

                                    <div class="text-left">
                                        <p class="text-sm font-semibold text-gray-800 portal-text">
                                            {{ auth()->user()->name }}
                                        </p>

                                        <p class="text-xs text-gray-500 portal-muted">
                                            Account
                                        </p>
                                    </div>

                                    <svg class="w-4 h-4 text-gray-400 transition"
                                         :class="profileOpen ? 'rotate-180' : ''"
                                         fill="none"
                                         stroke="currentColor"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="2"
                                              d="M19 9l-7 7-7-7"/>
                                    </svg>

                                </button>


                                {{-- Dropdown Menu --}}
                                <div
                                    x-show="profileOpen"
                                    x-cloak
                                    x-transition
                                    class="portal-dropdown absolute right-0 mt-2 w-64 bg-white border border-gray-200 rounded-2xl shadow-xl overflow-hidden"
                                >

                                    <div class="p-4 border-b border-gray-100 portal-border">

                                        <p class="font-semibold text-gray-800 portal-text">
                                            {{ auth()->user()->name }}
                                        </p>

                                        <p class="text-sm text-gray-500 portal-muted mt-1">
                                            {{ auth()->user()->email }}
                                        </p>

                                    </div>


                                    <div class="p-2">

                                        <a href="{{ route('owner.dashboard') }}"
                                           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-gray-700 portal-text hover:bg-gray-50 transition">

                                            <span>🏠</span>
                                            <span>ড্যাশবোর্ড</span>

                                        </a>

                                        <a href="{{ route('owner.settings.index') }}"
                                           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-gray-700 portal-text hover:bg-gray-50 transition">

                                            <span>⚙️</span>
                                            <span>Settings</span>

                                        </a>

                                        <div class="border-t border-gray-100 portal-border my-2"></div>

                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf

                                            <button type="submit"
                                                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-red-600 hover:bg-red-50 transition">

                                                <span>🚪</span>
                                                <span>Logout</span>

                                            </button>

                                        </form>

                                    </div>

                                </div>

                            </div>

                        @else

                            {{-- Guest Buttons --}}
                            <a href="{{ route('login') }}"
                               class="px-4 py-2.5 font-semibold text-gray-700 portal-text hover:theme-text transition">
                                লগইন
                            </a>

                            <a href="{{ route('register') }}"
                               class="theme-button px-5 py-2.5 rounded-xl font-semibold transition shadow-sm">
                                শুরু করুন
                            </a>

                        @endauth

                    </div>


                    {{-- Mobile Menu Button --}}
                    <button
                        type="button"
                        @click="mobileMenu = !mobileMenu"
                        class="md:hidden w-10 h-10 flex items-center justify-center rounded-xl border border-gray-200 portal-border text-gray-700 portal-text"
                    >

                        <span x-show="!mobileMenu" class="text-xl">☰</span>
                        <span x-show="mobileMenu" x-cloak class="text-xl">✕</span>

                    </button>

                </div>

            </div>


            {{-- Mobile Navigation --}}
            <div
                x-show="mobileMenu"
                x-cloak
                x-transition
                class="md:hidden portal-mobile-menu bg-white border-t border-gray-100 portal-border"
            >

                <div class="px-4 py-4 space-y-2">

                    <a href="{{ route('portal.home') }}"
                       @click="mobileMenu = false"
                       class="block px-4 py-3 rounded-xl text-gray-700 portal-text hover:bg-gray-50">
                        হোম
                    </a>

                    <a href="{{ route('portal.home') }}#features"
                       @click="mobileMenu = false"
                       class="block px-4 py-3 rounded-xl text-gray-700 portal-text hover:bg-gray-50">
                        ফিচারসমূহ
                    </a>

                    <a href="{{ route('portal.home') }}#about"
                       @click="mobileMenu = false"
                       class="block px-4 py-3 rounded-xl text-gray-700 portal-text hover:bg-gray-50">
                        আমাদের সম্পর্কে
                    </a>

                    <a href="{{ route('portal.home') }}#contact"
                       @click="mobileMenu = false"
                       class="block px-4 py-3 rounded-xl text-gray-700 portal-text hover:bg-gray-50">
                        যোগাযোগ
                    </a>


                    @auth

                        <div class="border-t border-gray-100 portal-border pt-3 mt-3">

                            <div class="flex items-center gap-3 px-3 py-3">

                                <div class="w-10 h-10 rounded-full theme-bg text-white flex items-center justify-center font-bold">
                                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                                </div>

                                <div class="min-w-0">
                                    <p class="font-semibold text-gray-800 portal-text">
                                        {{ auth()->user()->name }}
                                    </p>

                                    <p class="text-xs text-gray-500 portal-muted truncate">
                                        {{ auth()->user()->email }}
                                    </p>
                                </div>

                            </div>

                            <a href="{{ route('owner.dashboard') }}"
                               class="block theme-bg text-white text-center rounded-xl p-3 font-semibold mt-2">
                                ড্যাশবোর্ড
                            </a>

                            <a href="{{ route('owner.settings.index') }}"
                               class="block px-4 py-3 rounded-xl text-gray-700 portal-text hover:bg-gray-50 mt-2">
                                ⚙️ Settings
                            </a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <button type="submit"
                                        class="w-full text-left px-4 py-3 rounded-xl text-red-600 hover:bg-red-50">
                                    🚪 Logout
                                </button>
                            </form>

                        </div>

                    @else

                        <div class="grid grid-cols-2 gap-3 border-t border-gray-100 portal-border pt-4 mt-3">

                            <a href="{{ route('login') }}"
                               class="text-center border border-gray-200 portal-border rounded-xl p-3 font-semibold text-gray-700 portal-text">
                                লগইন
                            </a>

                            <a href="{{ route('register') }}"
                               class="text-center theme-bg text-white rounded-xl p-3 font-semibold">
                                শুরু করুন
                            </a>

                        </div>

                    @endauth

                </div>

            </div>

        </nav>

    </header>


    {{-- Main Content --}}
    <main class="flex-1 w-full">

        <div class="w-full px-4 sm:px-6 lg:px-10 py-6 md:py-8">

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

        </div>

    </main>


    {{-- Footer --}}
    <footer class="w-full bg-white border-t border-gray-200">

        <div class="w-full px-4 sm:px-6 lg:px-10 py-5">

            <div class="flex flex-col sm:flex-row justify-between items-center gap-3 text-sm text-gray-500 portal-muted">

<p>
    &copy; {{ date('Y') }}
    {{ $shopSettings['shop_name'] ?: 'OS Shop Management' }}.
    সর্বস্বত্ব সংরক্ষিত।
</p>

            </div>

        </div>

    </footer>

</div>


{{-- Theme Mode --}}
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

@stack('scripts')
@yield('scripts')

</body>
</html>
