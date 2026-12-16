<!DOCTYPE html>
<html lang="id" class="h-full bg-gray-50 dark:bg-gray-950">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>@yield('title', 'Sistem UMKM Minuman') — {{ config('beverage.store.name', 'Kedai Kopi & Teh') }}</title>

    @include('partials.tailadmin-head')

    <style>
        @media (min-width: 1024px) {
            #desktopSidebar[data-collapsed="true"] {
                width: 5.25rem;
            }
            #desktopSidebar[data-collapsed="true"] .sidebar-section-title,
            #desktopSidebar[data-collapsed="true"] .sidebar-external-icon,
            #desktopSidebar[data-collapsed="true"] .sidebar-brand-link,
            #desktopSidebar[data-collapsed="true"] .sidebar-user-card .sidebar-label {
                display: none;
            }
            #desktopSidebar[data-collapsed="true"] .sidebar-header {
                justify-content: center;
                padding-left: 0.75rem;
                padding-right: 0.75rem;
            }
            #desktopSidebar[data-collapsed="true"] .sidebar-nav-scroll {
                padding-left: 0.5rem;
                padding-right: 0.5rem;
            }
            #desktopSidebar[data-collapsed="true"] .sidebar-nav-item {
                justify-content: center;
                padding: 0.5rem 0.25rem;
            }
            #desktopSidebar[data-collapsed="true"] .sidebar-nav-content {
                flex-direction: column;
                align-items: center;
                gap: 0.25rem;
                width: 100%;
            }
            #desktopSidebar[data-collapsed="true"] .sidebar-nav-item .sidebar-label {
                display: block;
                font-size: 10.5px;
                line-height: 1.2;
                font-weight: 500;
                text-align: center;
                white-space: normal;
                overflow: visible;
                text-overflow: clip;
                max-width: 100%;
            }
            #desktopSidebar[data-collapsed="true"] .sidebar-badge {
                position: absolute;
                top: 0.3rem;
                right: 0.4rem;
                margin-left: 0;
                padding: 0.05rem 0.35rem;
                font-size: 9.5px;
                line-height: 1.2;
            }
            #desktopSidebar[data-collapsed="true"] .sidebar-user-card {
                flex-direction: column;
                gap: 0.5rem;
                padding-left: 0.5rem;
                padding-right: 0.5rem;
            }
            #desktopSidebar[data-collapsed="true"] .sidebar-collapse-icon {
                transform: rotate(180deg);
            }
        }
    </style>
</head>
@php
    $userRole = auth()->user()?->role ?? 'cashier';

    // Peringatan stok ditampilkan ke semua peran. Tautan restock hanya untuk
    // owner karena hanya owner yang bisa membuka halaman SCM.
    $lowStockAlerts = \App\Models\Material::where('is_active', true)->whereRaw('stock <= min_stock')->get();

    $navItems = [
        [
            'route' => 'seller.pos',
            'match' => 'seller.pos*',
            'label' => 'Kasir POS',
            'mobileLabel' => 'Kasir',
            'icon' => 'M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z',
            'roles' => ['owner', 'cashier'],
            'badge' => 0,
        ],
        [
            'route' => 'seller.shift',
            'match' => 'seller.shift*',
            'label' => 'Kas & Shift',
            'mobileLabel' => 'Kas',
            'icon' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z',
            'roles' => ['owner', 'cashier'],
            'badge' => 0,
        ],
        [
            'route' => 'seller.scm',
            'match' => 'seller.scm*',
            'label' => 'SCM & Bahan',
            'mobileLabel' => 'SCM',
            'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
            'roles' => ['owner'],
            'badge' => $lowStockAlerts->count(),
        ],
        [
            'route' => 'seller.erp',
            'match' => 'seller.erp*',
            'label' => 'ERP Keuangan',
            'mobileLabel' => 'ERP',
            'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z',
            'roles' => ['owner'],
            'badge' => 0,
        ],
        [
            'route' => 'seller.analytics',
            'match' => 'seller.analytics*',
            'label' => 'Analisis',
            'mobileLabel' => 'Analisis',
            'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
            'roles' => ['owner'],
            'badge' => 0,
        ],
        [
            'route' => 'seller.crm',
            'match' => 'seller.crm*',
            'label' => 'CRM',
            'mobileLabel' => 'CRM',
            'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
            'roles' => ['owner'],
            'badge' => 0,
        ],
    ];

    $navItems = array_values(array_filter(
        $navItems,
        fn (array $item) => in_array($userRole, $item['roles'], true)
    ));

    $compactNav = count($navItems) > 3;
@endphp
<body class="min-h-full flex flex-col lg:flex-row font-sans bg-gray-50 text-gray-800 dark:bg-gray-950 dark:text-gray-100 antialiased selection:bg-brand-500/20 selection:text-brand-600 dark:selection:text-brand-300">
    <!-- Desktop Side Menu Bar (lg and above) -->
    <aside id="desktopSidebar"
           data-collapsed="false"
           class="hidden lg:flex lg:flex-col lg:sticky lg:top-0 lg:h-screen lg:shrink-0 relative overflow-hidden w-[264px] bg-white dark:bg-gray-900 border-r border-gray-200 dark:border-gray-800 transition-all duration-200 z-30 no-print">
        <div aria-hidden="true" class="milktime-swirl-sidebar pointer-events-none absolute inset-0 z-0 no-print"></div>
        <script>
            try {
                if (localStorage.getItem('seller_sidebar_collapsed') === '1') {
                    document.getElementById('desktopSidebar').dataset.collapsed = 'true';
                }
            } catch (e) {}
        </script>

        <!-- Sidebar Brand & Toggle -->
        <div class="sidebar-header relative z-10 h-16 px-5 border-b border-gray-200 dark:border-gray-800 flex items-center justify-between gap-2 shrink-0">
            <a href="{{ route('seller.pos') }}" class="sidebar-brand-link flex items-center gap-3 min-w-0 group">
                <div class="w-9 h-9 rounded-lg bg-brand-500 flex items-center justify-center text-white flex-shrink-0 group-hover:bg-brand-600 transition-colors">
                    @include('partials.brand-logo-icon', ['class' => 'w-5 h-5'])
                </div>
                <div class="min-w-0">
                    <span class="block text-sm font-semibold text-gray-900 dark:text-white leading-tight truncate tracking-tight">
                        {{ config('beverage.store.name', 'MilkTime') }}
                    </span>
                    <span class="block text-[11px] text-gray-500 dark:text-gray-400 font-normal truncate">
                        {{ config('beverage.store.tagline', 'ERP · SCM · CRM Kedai Minuman') }}
                    </span>
                </div>
            </a>

            <button type="button"
                    id="sidebarToggleBtn"
                    onclick="toggleDesktopSidebar()"
                    class="w-8 h-8 rounded-lg border border-gray-200 dark:border-gray-800 flex items-center justify-center text-gray-500 hover:text-gray-800 hover:bg-gray-100 dark:text-gray-400 dark:hover:text-white dark:hover:bg-gray-800 transition-colors flex-shrink-0"
                    title="Ciutkan / Perluas Sidebar"
                    aria-label="Toggle Sidebar">
                <svg class="sidebar-collapse-icon w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                </svg>
            </button>
        </div>

        <!-- Sidebar Navigation -->
        <div class="sidebar-nav-scroll relative z-10 flex-1 overflow-y-auto custom-scrollbar px-3.5 py-5 space-y-6">
            <div>
                <p class="sidebar-section-title px-3 mb-2.5 text-[11px] font-medium uppercase tracking-wider text-gray-400 dark:text-gray-500">
                    Menu Utama
                </p>
                <nav class="space-y-1" aria-label="Menu Utama Desktop">
                    @foreach($navItems as $item)
                        @php $isActive = request()->routeIs($item['match']); @endphp
                        <a href="{{ route($item['route']) }}"
                           title="{{ $item['label'] }}"
                           class="sidebar-nav-item relative flex items-center justify-between px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ $isActive ? 'bg-brand-50 text-brand-600 dark:bg-brand-500/[0.12] dark:text-brand-400' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-white/5 dark:hover:text-white' }}">
                            <span class="sidebar-nav-content flex items-center gap-3 min-w-0">
                                <svg class="w-[18px] h-[18px] flex-shrink-0 {{ $isActive ? 'text-brand-500 dark:text-brand-400' : 'text-gray-500 dark:text-gray-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                                </svg>
                                <span class="sidebar-label truncate">{{ $item['label'] }}</span>
                            </span>
                            @if($item['badge'] > 0)
                                <span class="sidebar-badge ml-2 px-2 py-0.5 text-[11px] font-medium rounded-full {{ $isActive ? 'bg-brand-500 text-white' : 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-400' }}">
                                    {{ $item['badge'] }}
                                </span>
                            @endif
                        </a>
                    @endforeach
                </nav>
            </div>

            <div>
                <p class="sidebar-section-title px-3 mb-2.5 text-[11px] font-medium uppercase tracking-wider text-gray-400 dark:text-gray-500">
                    Pintasan
                </p>
                <a href="{{ route('customer.claim') }}"
                   target="_blank"
                   title="Portal Pelanggan"
                   class="sidebar-nav-item relative flex items-center justify-between px-3 py-2.5 rounded-lg text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-100 dark:text-gray-300 dark:hover:text-white dark:hover:bg-white/5 border border-gray-200 dark:border-gray-800 transition-colors">
                    <span class="sidebar-nav-content flex items-center gap-3 min-w-0">
                        <svg class="w-[18px] h-[18px] flex-shrink-0 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/>
                        </svg>
                        <span class="sidebar-label truncate">Portal Pelanggan</span>
                    </span>
                    <svg class="sidebar-external-icon w-3.5 h-3.5 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Sidebar User Profile & Logout -->
        @auth
            <div class="relative z-10 p-3.5 border-t border-gray-200 dark:border-gray-800 bg-gray-50/60 dark:bg-gray-900/90 shrink-0">
                <div class="sidebar-user-card flex items-center justify-between gap-2 px-2 py-1.5 rounded-lg">
                    <div class="flex items-center gap-2.5 min-w-0" title="{{ auth()->user()->name }} ({{ auth()->user()->role ?? 'Staff' }})">
                        <div class="w-8 h-8 rounded-full bg-brand-50 text-brand-600 border border-brand-200 dark:bg-brand-500/15 dark:text-brand-400 dark:border-brand-500/30 flex items-center justify-center text-xs font-semibold flex-shrink-0 uppercase">
                            {{ mb_substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div class="sidebar-label min-w-0">
                            <span class="block text-xs font-medium text-gray-900 dark:text-white leading-tight truncate">{{ auth()->user()->name }}</span>
                            <span class="block text-[11px] text-gray-500 dark:text-gray-400 uppercase tracking-wider truncate">{{ auth()->user()->role ?? 'Staff' }}</span>
                        </div>
                    </div>

                    <form action="{{ route('logout') }}" method="POST" class="inline flex-shrink-0">
                        @csrf
                        <button type="submit" class="p-1.5 rounded-lg text-gray-500 hover:text-error-600 hover:bg-error-50 dark:text-gray-400 dark:hover:text-error-400 dark:hover:bg-error-500/10 border border-transparent transition-colors" title="Keluar / Logout">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        @endauth
    </aside>

    <!-- Right Content Wrapper -->
    <div class="flex-1 min-w-0 flex flex-col relative">
        <div aria-hidden="true" class="milktime-swirl-bg pointer-events-none fixed inset-0 z-0 no-print"></div>
        <!-- Desktop Top Utility Bar -->
        <header class="hidden lg:flex h-16 sticky top-0 z-20 bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800 px-6 items-center justify-between no-print">
            <div class="flex items-center gap-3 min-w-0">
                <h1 class="text-sm font-semibold text-gray-800 dark:text-white/90 truncate">
                    @yield('title', 'Dashboard')
                </h1>
                <span class="text-gray-300 dark:text-gray-700">/</span>
                <span class="text-xs text-gray-500 dark:text-gray-400 truncate">
                    {{ config('beverage.store.name', 'MilkTime') }}
                </span>
            </div>

            <div class="flex items-center gap-3">
                @include('partials.theme-toggle')

                <a href="{{ route('customer.claim') }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 dark:text-gray-300 dark:bg-gray-900 dark:border-gray-800 dark:hover:bg-gray-800 transition-colors">
                    <span>Portal Pelanggan</span>
                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>

                @auth
                    <div class="flex items-center gap-2.5 pl-3 border-l border-gray-200 dark:border-gray-800">
                        <div class="w-8 h-8 rounded-full bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400 flex items-center justify-center text-xs font-semibold uppercase">
                            {{ mb_substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div class="leading-tight">
                            <span class="block text-xs font-medium text-gray-800 dark:text-white/90">{{ auth()->user()->name }}</span>
                            <span class="block text-[11px] text-gray-500 dark:text-gray-400 uppercase">{{ auth()->user()->role ?? 'Staff' }}</span>
                        </div>
                    </div>
                @endauth
            </div>
        </header>

        <!-- Mobile & Tablet Top Header Navigation (hidden on desktop) -->
        <header class="lg:hidden bg-white/95 dark:bg-gray-900/95 backdrop-blur border-b border-gray-200 dark:border-gray-800 sticky top-0 z-30 no-print">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 flex items-center justify-between h-14 sm:h-16">
                <!-- Brand & Store Name -->
                <a href="{{ route('seller.pos') }}" class="flex items-center gap-2.5 group min-w-0">
                    <div class="w-9 h-9 rounded-lg bg-brand-500 flex items-center justify-center text-white flex-shrink-0 group-hover:bg-brand-600 transition-colors">
                        @include('partials.brand-logo-icon', ['class' => 'w-5 h-5'])
                    </div>
                    <div class="min-w-0">
                        <h1 class="text-sm font-semibold text-gray-900 dark:text-white leading-tight truncate max-w-[165px] sm:max-w-none tracking-tight">
                            {{ config('beverage.store.name', 'MilkTime') }}
                        </h1>
                        <p class="text-[11px] text-gray-500 dark:text-gray-400 font-normal hidden sm:block">
                            {{ config('beverage.store.tagline', 'ERP · SCM · CRM Kedai Minuman') }}
                        </p>
                    </div>
                </a>

                <!-- Tablet Navigation Links (sm to md) -->
                <nav class="hidden sm:flex items-center gap-1 min-w-0">
                    @foreach($navItems as $item)
                        @php $isActive = request()->routeIs($item['match']); @endphp
                        <a href="{{ route($item['route']) }}"
                           title="{{ $item['label'] }}"
                           aria-label="{{ $item['label'] }}"
                           class="px-3 py-1.5 rounded-lg text-[13px] font-medium transition-colors flex items-center gap-1.5 flex-shrink-0 {{ $isActive ? 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-white/5 dark:hover:text-white' }}">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                            </svg>
                            @unless($compactNav)
                                <span class="whitespace-nowrap">{{ $item['label'] }}</span>
                            @endunless
                        </a>
                    @endforeach

                    <div class="h-5 w-px bg-gray-200 dark:bg-gray-800 mx-1 flex-shrink-0"></div>

                    @include('partials.theme-toggle')

                    <a href="{{ route('customer.claim') }}" target="_blank"
                       class="inline-flex px-2.5 py-1.5 rounded-lg text-xs font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-100 dark:text-gray-300 dark:hover:text-white dark:hover:bg-gray-800 items-center gap-1 transition-colors border border-gray-200 dark:border-gray-800 flex-shrink-0 whitespace-nowrap">
                        <span class="hidden md:inline">Portal Pelanggan</span>
                        <svg class="w-3.5 h-3.5 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                    </a>

                    @auth
                        <div class="flex items-center gap-2 pl-2 ml-1 border-l border-gray-200 dark:border-gray-800">
                            <div class="text-right hidden md:block max-w-[150px]">
                                <span class="block text-xs font-medium text-gray-800 dark:text-white leading-tight truncate">{{ auth()->user()->name }}</span>
                                <span class="block text-[10px] text-gray-500 dark:text-gray-400 uppercase tracking-wider truncate">{{ auth()->user()->role ?? 'Staff' }}</span>
                            </div>
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="p-1.5 rounded-lg text-gray-500 hover:text-error-600 hover:bg-error-50 dark:text-gray-400 dark:hover:text-error-400 dark:hover:bg-error-500/10 transition-colors" title="Keluar / Logout">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    @endauth
                </nav>

                <!-- Mobile Top Right Actions -->
                <div class="sm:hidden flex items-center gap-2">
                    @include('partials.theme-toggle')
                    <a href="{{ route('customer.claim') }}" target="_blank"
                       class="px-2.5 py-1.5 rounded-lg text-[11px] font-medium bg-gray-100 text-gray-700 border border-gray-200 dark:bg-gray-800 dark:text-gray-200 dark:border-gray-700 flex items-center gap-1">
                        <span>Klaim Poin</span>
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                    </a>
                    @auth
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="p-1.5 rounded-lg text-gray-500 hover:text-error-600 bg-gray-100 border border-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700" title="Keluar">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                            </button>
                        </form>
                    @endauth
                </div>
            </div>
        </header>

        <!-- Low Stock Alert Banner -->
        @if($lowStockAlerts->isNotEmpty())
            <div class="relative z-10 bg-warning-50 dark:bg-warning-500/10 border-b border-warning-200/80 dark:border-warning-500/20 px-4 py-2 sm:px-6 lg:px-8 no-print">
                <div class="max-w-7xl mx-auto flex items-center justify-between text-xs text-warning-800 dark:text-warning-300">
                    <div class="flex items-center gap-2 truncate pr-2">
                        <svg class="w-4 h-4 text-warning-600 dark:text-warning-400 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <span class="font-semibold flex-shrink-0">Stok menipis:</span>
                        <span class="truncate">{{ $lowStockAlerts->pluck('name')->implode(', ') }}</span>
                    </div>
                    @if($userRole === 'owner')
                        <a href="{{ route('seller.scm') }}#tab-restock" class="font-semibold text-warning-700 dark:text-warning-300 hover:underline flex-shrink-0">
                            Restock &rarr;
                        </a>
                    @else
                        <span class="font-medium text-warning-700/80 dark:text-warning-400/80 flex-shrink-0">
                            Laporkan ke owner
                        </span>
                    @endif
                </div>
            </div>
        @endif

        <!-- Flash Notifications -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full mt-3 sm:mt-4 no-print">
            @if(session('success'))
                <div class="bg-success-50 dark:bg-success-500/10 border border-success-200 dark:border-success-500/30 text-success-800 dark:text-success-300 px-4 py-3 rounded-xl flex items-center justify-between text-xs sm:text-sm">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-success-600 dark:text-success-400 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-success-600 dark:text-success-400 hover:opacity-75 font-semibold ml-3">✕</button>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-error-50 dark:bg-error-500/10 border border-error-200 dark:border-error-500/30 text-error-800 dark:text-error-300 px-4 py-3 rounded-xl flex items-center justify-between text-xs sm:text-sm">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-error-600 dark:text-error-400 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        <span class="font-medium">{{ session('error') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-error-600 dark:text-error-400 hover:opacity-75 font-semibold ml-3">✕</button>
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-error-50 dark:bg-error-500/10 border border-error-200 dark:border-error-500/30 text-error-800 dark:text-error-300 px-4 py-3 rounded-xl">
                    <p class="font-semibold text-xs sm:text-sm mb-1">Terdapat kesalahan:</p>
                    <ul class="list-disc list-inside text-xs space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <!-- Main Content Area -->
        <main class="relative z-10 flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 sm:py-6 pb-24 sm:pb-8">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="relative z-10 bg-white dark:bg-gray-900 border-t border-gray-200 dark:border-gray-800 py-3.5 mt-auto no-print text-xs text-gray-500 dark:text-gray-400 hidden sm:block">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
                <p>&copy; {{ date('Y') }} {{ config('beverage.store.name') }}</p>
                <p class="text-gray-400 dark:text-gray-500">POS · SCM · ERP · CRM</p>
            </div>
        </footer>
    </div>

    <!-- Mobile Bottom Navigation Bar -->
    <nav class="sm:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 dark:bg-gray-900/95 backdrop-blur border-t border-gray-200 dark:border-gray-800 py-1.5 px-2 flex justify-around items-center no-print">
        @foreach($navItems as $item)
            @php $isActive = request()->routeIs($item['match']); @endphp
            <a href="{{ route($item['route']) }}"
               class="flex flex-col items-center py-1 px-2.5 rounded-lg text-center transition-colors {{ $isActive ? 'text-brand-600 dark:text-brand-400 font-semibold' : 'text-gray-400 hover:text-gray-700 dark:text-gray-500 dark:hover:text-gray-300 font-medium' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                </svg>
                <span class="text-[10px] mt-0.5">{{ $item['mobileLabel'] }}</span>
            </a>
        @endforeach
    </nav>

    <script>
        function toggleDesktopSidebar() {
            const sidebar = document.getElementById('desktopSidebar');
            if (!sidebar) return;
            const nextCollapsed = sidebar.dataset.collapsed !== 'true';
            sidebar.dataset.collapsed = nextCollapsed ? 'true' : 'false';
            try {
                localStorage.setItem('seller_sidebar_collapsed', nextCollapsed ? '1' : '0');
            } catch (e) {}
        }
    </script>

    @stack('scripts')
</body>
</html>
