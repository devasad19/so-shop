
{{-- Sidebar --}}
<aside
    class="sidebar fixed inset-y-0 left-0 z-50 w-72 bg-white border-r border-gray-200 flex flex-col transition-all duration-300"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">

    {{-- Sidebar Logo --}}
    <div class="h-20 flex items-center justify-between px-5 border-b border-gray-100 shrink-0">

        <a href="{{ route('owner.dashboard') }}"
           class="flex items-center gap-3 min-w-0">

            <div class="w-11 h-11 shrink-0 theme-bg rounded-xl flex items-center justify-center text-white text-xl font-bold shadow-sm">
                OS
            </div>

            <div class="sidebar-brand-text min-w-0">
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
                class="lg:hidden p-2 rounded-lg text-gray-500 hover:bg-gray-100">

            <i data-lucide="x" class="w-5 h-5"></i>

        </button>

    </div>


    {{-- Sidebar Navigation --}}
    <div class="flex-1 overflow-y-auto px-3 py-5 sidebar-navigation">

        {{-- Dashboard --}}
        <div class="sidebar-section-title px-3 mb-2">
            <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400">
                Overview
            </p>
        </div>

        <a href="{{ route('owner.dashboard') }}"
           @click="sidebarOpen = false"
           class="menu-link {{ request()->routeIs('owner.dashboard') ? 'menu-active' : '' }}">

            <i data-lucide="layout-dashboard" class="menu-icon"></i>

            <span class="sidebar-label">ড্যাশবোর্ড</span>

        </a>


        {{-- Sales Management --}}
        <div class="sidebar-section-title mt-7 mb-2 px-3">
            <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400">
                Business Management
            </p>
        </div>

        <div class="menu-group">

            <button type="button"
                    @click="openGroups.sales = !openGroups.sales"
                    class="menu-group-button"
                    :class="openGroups.sales ? 'menu-group-active' : ''">

                <span class="flex items-center gap-3">
                    <i data-lucide="shopping-cart" class="menu-icon"></i>
                    <span class="sidebar-label">বিক্রয় ব্যবস্থাপনা</span>
                </span>

                <i data-lucide="chevron-down"
                   class="menu-arrow sidebar-arrow"
                   :class="openGroups.sales ? 'rotate-180' : ''"></i>

            </button>

            <div x-show="openGroups.sales"
                 x-cloak
                 x-transition
                 class="menu-submenu">

                <a href="{{ route('owner.sales.create') }}"
                   @click="sidebarOpen = false"
                   class="submenu-link {{ request()->routeIs('owner.sales.create') ? 'submenu-active' : '' }}">

                    <i data-lucide="plus-circle"></i>
                    <span>নতুন বিক্রি</span>

                </a>

                <a href="{{ route('owner.sales.index') }}"
                   @click="sidebarOpen = false"
                   class="submenu-link {{ request()->routeIs('owner.sales.index', 'owner.sales.show', 'owner.sales.invoice') ? 'submenu-active' : '' }}">

                    <i data-lucide="receipt"></i>
                    <span>বিক্রির ইতিহাস</span>

                </a>

                <a href="#"
                   class="submenu-link menu-disabled"
                   title="Coming Soon">

                    <i data-lucide="undo-2"></i>
                    <span>বিক্রয় ফেরত</span>
                    <span class="menu-soon">Soon</span>

                </a>

            </div>

        </div>


        {{-- Inventory --}}
        <div class="menu-group">

            <button type="button"
                    @click="openGroups.inventory = !openGroups.inventory"
                    class="menu-group-button"
                    :class="openGroups.inventory ? 'menu-group-active' : ''">

                <span class="flex items-center gap-3">
                    <i data-lucide="boxes" class="menu-icon"></i>
                    <span class="sidebar-label">পণ্য ও স্টক</span>
                </span>

                <i data-lucide="chevron-down"
                   class="menu-arrow sidebar-arrow"
                   :class="openGroups.inventory ? 'rotate-180' : ''"></i>

            </button>

            <div x-show="openGroups.inventory"
                 x-cloak
                 x-transition
                 class="menu-submenu">

                <a href="{{ route('owner.shop-products.index') }}"
                   @click="sidebarOpen = false"
                   class="submenu-link {{ request()->routeIs('owner.shop-products.index', 'owner.shop-products.show') ? 'submenu-active' : '' }}">

                    <i data-lucide="package"></i>
                    <span>পণ্য তালিকা</span>

                </a>

                <a href="{{ route('owner.shop-products.catalog') }}"
                   @click="sidebarOpen = false"
                   class="submenu-link {{ request()->routeIs('owner.shop-products.catalog') ? 'submenu-active' : '' }}">

                    <i data-lucide="package-plus"></i>
                    <span>পণ্য যোগ করুন</span>

                </a>

                <a href="{{ route('owner.categories.index') }}"
                   @click="sidebarOpen = false"
                   class="submenu-link {{ request()->routeIs('owner.categories.*') ? 'submenu-active' : '' }}">

                    <i data-lucide="tags"></i>
                    <span>পণ্য ক্যাটাগরি</span>

                </a>

                <a href="{{ route('owner.units.index') }}"
                   @click="sidebarOpen = false"
                   class="submenu-link {{ request()->routeIs('owner.units.*') ? 'submenu-active' : '' }}">

                    <i data-lucide="ruler"></i>
                    <span>Unit Management</span>

                </a>

                <a href="{{ route('owner.purchases.index') }}"
                   @click="sidebarOpen = false"
                   class="submenu-link {{ request()->routeIs('owner.purchases.*') ? 'submenu-active' : '' }}">

                    <i data-lucide="truck"></i>
                    <span>পণ্য ক্রয় / Purchase</span>

                </a>

            </div>

        </div>


        {{-- Customer & Supplier --}}
        <div class="menu-group">

            <button type="button"
                    @click="openGroups.people = !openGroups.people"
                    class="menu-group-button"
                    :class="openGroups.people ? 'menu-group-active' : ''">

                <span class="flex items-center gap-3">
                    <i data-lucide="users" class="menu-icon"></i>
                    <span class="sidebar-label">কাস্টমার ও সরবরাহকারী</span>
                </span>

                <i data-lucide="chevron-down"
                   class="menu-arrow sidebar-arrow"
                   :class="openGroups.people ? 'rotate-180' : ''"></i>

            </button>

            <div x-show="openGroups.people"
                 x-cloak
                 x-transition
                 class="menu-submenu">

                <a href="{{ route('owner.customers.index') }}"
                   @click="sidebarOpen = false"
                   class="submenu-link {{ request()->routeIs('owner.customers.*') ? 'submenu-active' : '' }}">

                    <i data-lucide="user-round"></i>
                    <span>কাস্টমার তালিকা</span>

                </a>

                <a href="{{ route('owner.customer-due.index') }}"
                   @click="sidebarOpen = false"
                   class="submenu-link {{ request()->routeIs('owner.customer-due.*') ? 'submenu-active' : '' }}">

                    <i data-lucide="wallet"></i>
                    <span>কাস্টমার বাকি</span>

                </a>

                <a href="{{ route('admin.suppliers.index') }}"
                   @click="sidebarOpen = false"
                   class="submenu-link {{ request()->routeIs('admin.suppliers.*') ? 'submenu-active' : '' }}">

                    <i data-lucide="factory"></i>
                    <span>সরবরাহকারী তালিকা</span>

                </a>

            </div>

        </div>


        {{-- Supplier Accounts --}}
        <div class="menu-group">

            <button type="button"
                    @click="openGroups.supplier = !openGroups.supplier"
                    class="menu-group-button"
                    :class="openGroups.supplier ? 'menu-group-active' : ''">

                <span class="flex items-center gap-3">
                    <i data-lucide="landmark" class="menu-icon"></i>
                    <span class="sidebar-label">Supplier Accounts</span>
                </span>

                <i data-lucide="chevron-down"
                   class="menu-arrow sidebar-arrow"
                   :class="openGroups.supplier ? 'rotate-180' : ''"></i>

            </button>

            <div x-show="openGroups.supplier"
                 x-cloak
                 x-transition
                 class="menu-submenu">

                <a href="{{ route('owner.supplier-payments.index') }}"
                   @click="sidebarOpen = false"
                   class="submenu-link {{ request()->routeIs('owner.supplier-payments.index') ? 'submenu-active' : '' }}">

                    <i data-lucide="file-text"></i>
                    <span>Supplier Due List</span>

                </a>

                <a href="{{ route('owner.supplier-payments.ledger-index') }}"
                   @click="sidebarOpen = false"
                   class="submenu-link {{ request()->routeIs('owner.supplier-payments.ledger-index') ? 'submenu-active' : '' }}">

                    <i data-lucide="book-open"></i>
                    <span>Supplier Ledger</span>

                </a>

                <a href="{{ route('owner.supplier-payments.history') }}"
                   @click="sidebarOpen = false"
                   class="submenu-link {{ request()->routeIs('owner.supplier-payments.history') ? 'submenu-active' : '' }}">

                    <i data-lucide="history"></i>
                    <span>Payment History</span>

                </a>

            </div>

        </div>


        {{-- Accounts --}}
        <div class="sidebar-section-title mt-7 mb-2 px-3">
            <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400">
                Accounts & Finance
            </p>
        </div>


        <div class="menu-group">

            <button type="button"
                    @click="openGroups.accounts = !openGroups.accounts"
                    class="menu-group-button"
                    :class="openGroups.accounts ? 'menu-group-active' : ''">

                <span class="flex items-center gap-3">
                    <i data-lucide="chart-no-axes-combined" class="menu-icon"></i>
                    <span class="sidebar-label">আয়-ব্যয় ও হিসাব</span>
                </span>

                <i data-lucide="chevron-down"
                   class="menu-arrow sidebar-arrow"
                   :class="openGroups.accounts ? 'rotate-180' : ''"></i>

            </button>

            <div x-show="openGroups.accounts"
                 x-cloak
                 x-transition
                 class="menu-submenu">

                <a href="{{ route('owner.income-expense.index') }}"
                   @click="sidebarOpen = false"
                   class="submenu-link {{ request()->routeIs('owner.income-expense.index') ? 'submenu-active' : '' }}">

                    <i data-lucide="chart-pie"></i>
                    <span>আয়-ব্যয়ের সারসংক্ষেপ</span>

                </a>

                <a href="{{ route('owner.income-expense.income') }}"
                   @click="sidebarOpen = false"
                   class="submenu-link {{ request()->routeIs('owner.income-expense.income', 'owner.other-incomes.*') ? 'submenu-active' : '' }}">

                    <i data-lucide="trending-up"></i>
                    <span>আয়ের হিসাব</span>

                </a>

                <a href="{{ route('owner.income-expense.expense') }}"
                   @click="sidebarOpen = false"
                   class="submenu-link {{ request()->routeIs('owner.income-expense.expense') ? 'submenu-active' : '' }}">

                    <i data-lucide="trending-down"></i>
                    <span>ব্যয়ের হিসাব</span>

                </a>

                <a href="{{ route('owner.income-expense.report') }}"
                   @click="sidebarOpen = false"
                   class="submenu-link {{ request()->routeIs('owner.income-expense.report') ? 'submenu-active' : '' }}">

                    <i data-lucide="calendar-range"></i>
                    <span>মাসিক ও বার্ষিক রিপোর্ট</span>

                </a>

                <div class="submenu-divider"></div>

                <a href="{{ route('owner.expenses.index') }}"
                   @click="sidebarOpen = false"
                   class="submenu-link {{ request()->routeIs('owner.expenses.index', 'owner.expenses.show', 'owner.expenses.edit') ? 'submenu-active' : '' }}">

                    <i data-lucide="receipt-text"></i>
                    <span>Expense List</span>

                </a>

                <a href="{{ route('owner.expenses.create') }}"
                   @click="sidebarOpen = false"
                   class="submenu-link {{ request()->routeIs('owner.expenses.create') ? 'submenu-active' : '' }}">

                    <i data-lucide="circle-plus"></i>
                    <span>Add Expense</span>

                </a>

                <a href="{{ route('owner.expenses.categories.index') }}"
                   @click="sidebarOpen = false"
                   class="submenu-link {{ request()->routeIs('owner.expenses.categories.*') ? 'submenu-active' : '' }}">

                    <i data-lucide="folder-tree"></i>
                    <span>Expense Categories</span>

                </a>

            </div>

        </div>


        {{-- Settings --}}
        <div class="sidebar-section-title mt-7 mb-2 px-3">
            <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400">
                System
            </p>
        </div>

        <a href="{{ route('owner.settings.index') }}"
           @click="sidebarOpen = false"
           class="menu-link {{ request()->routeIs('owner.settings.*') ? 'menu-active' : '' }}">

            <i data-lucide="settings" class="menu-icon"></i>
            <span class="sidebar-label">Settings</span>

        </a>

    </div>


    {{-- Sidebar Bottom --}}
    <div class="sidebar-bottom p-4 border-t border-gray-100 shrink-0">

        <div class="bg-emerald-50 rounded-xl p-3">

            <div class="flex items-center gap-2 text-emerald-700">

                <i data-lucide="store" class="w-5 h-5 shrink-0"></i>

                <p class="text-sm font-semibold">
                    OS Shop Management
                </p>

            </div>

            <p class="text-xs text-emerald-600 mt-2">
                আপনার দোকানের ব্যবস্থাপনা সহজ করুন।
            </p>

        </div>

    </div>

</aside>
