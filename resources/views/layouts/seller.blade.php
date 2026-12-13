<!DOCTYPE html>
<html lang="id" class="h-full bg-stone-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>@yield('title', 'Sistem UMKM Minuman') — {{ config('beverage.store.name', 'Kedai Kopi & Teh') }}</title>

    <!-- Typography: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#fdf8f6',
                            100: '#f2e8e5',
                            200: '#eaddd7',
                            500: '#8b5e3c',
                            600: '#6f4528',
                            700: '#54331c',
                            800: '#432814',
                            900: '#2b180a',
                        },
                        tea: {
                            500: '#2d6a4f',
                            600: '#1b4332',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        @media (min-width: 1024px) {
            #desktopSidebar[data-collapsed="true"] {
                width: 4.75rem;
            }
            #desktopSidebar[data-collapsed="true"] .sidebar-label,
            #desktopSidebar[data-collapsed="true"] .sidebar-section-title,
            #desktopSidebar[data-collapsed="true"] .sidebar-badge,
            #desktopSidebar[data-collapsed="true"] .sidebar-external-icon,
            #desktopSidebar[data-collapsed="true"] .sidebar-brand-link {
                display: none;
            }
            #desktopSidebar[data-collapsed="true"] .sidebar-header {
                justify-content: center;
                padding-left: 0.75rem;
                padding-right: 0.75rem;
            }
            #desktopSidebar[data-collapsed="true"] .sidebar-nav-item {
                justify-content: center;
                padding-left: 0.5rem;
                padding-right: 0.5rem;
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

    // Sembunyikan menu yang bukan hak akses peran pengguna saat ini.
    $navItems = array_values(array_filter(
        $navItems,
        fn (array $item) => in_array($userRole, $item['roles'], true)
    ));

    // Di header tablet, hanya ikon yang ditampilkan bila menu cukup banyak
    // agar label tidak terlipat menjadi dua baris.
    $compactNav = count($navItems) > 3;
@endphp
<body class="min-h-full flex flex-col lg:flex-row font-sans text-stone-800 antialiased selection:bg-amber-200/70">
    <!-- Desktop Side Menu Bar (lg and above) -->
    <aside id="desktopSidebar"
           data-collapsed="false"
           class="hidden lg:flex lg:flex-col lg:sticky lg:top-0 lg:h-screen lg:shrink-0 w-64 bg-white border-r border-stone-200 transition-all duration-200 z-30 no-print">
        <script>
            try {
                if (localStorage.getItem('seller_sidebar_collapsed') === '1') {
                    document.getElementById('desktopSidebar').dataset.collapsed = 'true';
                }
            } catch (e) {}
        </script>

        <!-- Sidebar Brand & Toggle -->
        <div class="sidebar-header h-16 px-4 border-b border-stone-200 flex items-center justify-between gap-2 shrink-0">
            <a href="{{ route('seller.pos') }}" class="sidebar-brand-link flex items-center space-x-3 min-w-0 group">
                <div class="w-9 h-9 rounded-lg bg-stone-900 flex items-center justify-center text-amber-400 flex-shrink-0 group-hover:bg-amber-800 group-hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 8h1a4 4 0 110 8h-1M3 8h14v9a4 4 0 01-4 4H7a4 4 0 01-4-4V8z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 2v3M10 2v3M14 2v3"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <span class="block text-sm font-bold text-stone-900 leading-tight truncate tracking-tight">
                        {{ config('beverage.store.name', 'Kopi & Teh Nusantara') }}
                    </span>
                    <span class="block text-[11px] text-stone-500 font-medium truncate">
                        {{ config('beverage.store.tagline', 'ERP · SCM · CRM Kedai Minuman') }}
                    </span>
                </div>
            </a>

            <button type="button"
                    id="sidebarToggleBtn"
                    onclick="toggleDesktopSidebar()"
                    class="p-1.5 rounded-lg text-stone-400 hover:text-stone-800 hover:bg-stone-100 transition-colors flex-shrink-0"
                    title="Ciutkan / Perluas Sidebar"
                    aria-label="Toggle Sidebar">
                <svg class="sidebar-collapse-icon w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                </svg>
            </button>
        </div>

        <!-- Sidebar Navigation -->
        <div class="flex-1 overflow-y-auto px-3 py-4 space-y-6">
            <div>
                <p class="sidebar-section-title px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-stone-400">
                    Menu Utama
                </p>
                <nav class="space-y-1" aria-label="Menu Utama Desktop">
                    @foreach($navItems as $item)
                        @php $isActive = request()->routeIs($item['match']); @endphp
                        <a href="{{ route($item['route']) }}"
                           title="{{ $item['label'] }}"
                           class="sidebar-nav-item relative flex items-center justify-between px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-colors {{ $isActive ? 'bg-stone-900 text-white shadow-sm' : 'text-stone-600 hover:bg-stone-100 hover:text-stone-900' }}">
                            <span class="flex items-center space-x-3 min-w-0">
                                <svg class="w-[18px] h-[18px] flex-shrink-0 {{ $isActive ? 'text-amber-400' : 'text-stone-400' }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                                </svg>
                                <span class="sidebar-label truncate">{{ $item['label'] }}</span>
                            </span>
                            @if($item['badge'] > 0)
                                <span class="sidebar-badge ml-2 px-1.5 py-0.5 text-[10px] font-bold rounded-full {{ $isActive ? 'bg-amber-500 text-stone-950' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $item['badge'] }}
                                </span>
                            @endif
                        </a>
                    @endforeach
                </nav>
            </div>

            <div>
                <p class="sidebar-section-title px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-stone-400">
                    Pintasan
                </p>
                <a href="{{ route('customer.claim') }}"
                   target="_blank"
                   title="Portal Pelanggan"
                   class="sidebar-nav-item flex items-center justify-between px-3 py-2.5 rounded-xl text-[13px] font-semibold text-stone-600 hover:text-stone-900 hover:bg-stone-100 border border-stone-200/80 transition-colors">
                    <span class="flex items-center space-x-3 min-w-0">
                        <svg class="w-[18px] h-[18px] flex-shrink-0 text-stone-400" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/>
                        </svg>
                        <span class="sidebar-label truncate">Portal Pelanggan</span>
                    </span>
                    <svg class="sidebar-external-icon w-3.5 h-3.5 text-stone-400 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Sidebar User Profile & Logout -->
        @auth
            <div class="p-3 border-t border-stone-200 bg-stone-50/70 shrink-0">
                <div class="sidebar-user-card flex items-center justify-between gap-2 px-2 py-1.5 rounded-xl">
                    <div class="flex items-center space-x-2.5 min-w-0" title="{{ auth()->user()->name }} ({{ auth()->user()->role ?? 'Staff' }})">
                        <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-900 border border-amber-200 flex items-center justify-center text-xs font-bold flex-shrink-0 uppercase">
                            {{ mb_substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div class="sidebar-label min-w-0">
                            <span class="block text-xs font-semibold text-stone-800 leading-tight truncate">{{ auth()->user()->name }}</span>
                            <span class="block text-[10px] text-stone-500 font-medium uppercase tracking-wider truncate">{{ auth()->user()->role ?? 'Staff' }}</span>
                        </div>
                    </div>

                    <form action="{{ route('logout') }}" method="POST" class="inline flex-shrink-0">
                        @csrf
                        <button type="submit" class="p-1.5 rounded-lg text-stone-500 hover:text-rose-700 hover:bg-rose-50 border border-transparent hover:border-rose-200 transition-colors" title="Keluar / Logout">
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
    <div class="flex-1 min-w-0 flex flex-col">
        <!-- Mobile & Tablet Top Header Navigation (hidden on desktop) -->
        <header class="lg:hidden bg-white/95 backdrop-blur border-b border-stone-200 sticky top-0 z-30 no-print">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 flex items-center justify-between h-14 sm:h-16">
                <!-- Brand & Store Name -->
                <a href="{{ route('seller.pos') }}" class="flex items-center space-x-3 group">
                    <div class="w-9 h-9 rounded-lg bg-stone-900 flex items-center justify-center text-amber-400 flex-shrink-0 group-hover:bg-amber-800 group-hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 8h1a4 4 0 110 8h-1M3 8h14v9a4 4 0 01-4 4H7a4 4 0 01-4-4V8z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 2v3M10 2v3M14 2v3"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-sm font-bold text-stone-900 leading-tight truncate max-w-[185px] sm:max-w-none tracking-tight">
                            {{ config('beverage.store.name', 'Kopi & Teh Nusantara') }}
                        </h1>
                        <p class="text-[11px] text-stone-500 font-medium hidden sm:block">
                            {{ config('beverage.store.tagline', 'ERP · SCM · CRM Kedai Minuman') }}
                        </p>
                    </div>
                </a>

                <!-- Tablet Navigation Links (sm to md) -->
                <nav class="hidden sm:flex items-center space-x-1 min-w-0">
                    @foreach($navItems as $item)
                        @php $isActive = request()->routeIs($item['match']); @endphp
                        <a href="{{ route($item['route']) }}"
                           title="{{ $item['label'] }}"
                           aria-label="{{ $item['label'] }}"
                           class="px-3 py-1.5 rounded-lg text-[13px] font-semibold transition-colors flex items-center space-x-1.5 flex-shrink-0 {{ $isActive ? 'bg-stone-900 text-white' : 'text-stone-600 hover:bg-stone-100 hover:text-stone-900' }}">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                            </svg>
                            @unless($compactNav)
                                <span class="whitespace-nowrap">{{ $item['label'] }}</span>
                            @endunless
                        </a>
                    @endforeach

                    <div class="h-5 w-px bg-stone-200 mx-1 flex-shrink-0"></div>

                    <a href="{{ route('customer.claim') }}" target="_blank"
                       class="inline-flex px-2.5 py-1.5 rounded-lg text-xs font-semibold text-stone-600 hover:text-stone-900 hover:bg-stone-100 items-center space-x-1 transition-colors border border-stone-200 flex-shrink-0 whitespace-nowrap">
                        <span class="hidden md:inline">Portal Pelanggan</span>
                        <svg class="w-3.5 h-3.5 text-stone-400 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                    </a>

                    @auth
                        <div class="flex items-center space-x-2.5 pl-2 ml-1 border-l border-stone-200">
                            <div class="text-right hidden md:block max-w-[150px]">
                                <span class="block text-xs font-semibold text-stone-800 leading-tight truncate">{{ auth()->user()->name }}</span>
                                <span class="block text-[10px] text-stone-500 font-medium uppercase tracking-wider truncate">{{ auth()->user()->role ?? 'Staff' }}</span>
                            </div>
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="p-1.5 rounded-lg text-stone-500 hover:text-rose-700 hover:bg-rose-50 border border-transparent hover:border-rose-200 transition-colors" title="Keluar / Logout">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    @endauth
                </nav>

                <!-- Mobile Top Right Actions -->
                <div class="sm:hidden flex items-center space-x-2">
                    <a href="{{ route('customer.claim') }}" target="_blank"
                       class="px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-stone-100 text-stone-700 border border-stone-200 flex items-center space-x-1">
                        <span>Klaim Poin</span>
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                    </a>
                    @auth
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="p-1.5 rounded-lg text-stone-500 hover:text-rose-700 bg-stone-100 border border-stone-200" title="Keluar">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                            </button>
                        </form>
                    @endauth
                </div>
            </div>
        </header>

        <!-- Low Stock Alert Banner (Visible on Mobile, Tablet & Desktop) -->
        @if($lowStockAlerts->isNotEmpty())
            <div class="bg-amber-50 border-b border-amber-200/80 px-3 py-1.5 sm:px-6 lg:px-8 no-print">
                <div class="max-w-7xl mx-auto flex items-center justify-between text-xs text-amber-900">
                    <div class="flex items-center space-x-2 truncate pr-2">
                        <svg class="w-3.5 h-3.5 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <span class="font-semibold flex-shrink-0">Stok menipis:</span>
                        <span class="truncate text-amber-800">{{ $lowStockAlerts->pluck('name')->implode(', ') }}</span>
                    </div>
                    @if($userRole === 'owner')
                        <a href="{{ route('seller.scm') }}#tab-restock" class="font-semibold text-amber-900 hover:underline flex-shrink-0">
                            Restock &rarr;
                        </a>
                    @else
                        <span class="font-medium text-amber-800/80 flex-shrink-0">
                            Laporkan ke owner
                        </span>
                    @endif
                </div>
            </div>
        @endif

        <!-- Flash Notifications -->
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 w-full mt-3 sm:mt-4 no-print">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-900 px-4 py-2.5 rounded-xl flex items-center justify-between text-xs sm:text-sm">
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 font-semibold ml-3">✕</button>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-900 px-4 py-2.5 rounded-xl flex items-center justify-between text-xs sm:text-sm">
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        <span class="font-medium">{{ session('error') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-900 font-semibold ml-3">✕</button>
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-900 px-4 py-3 rounded-xl">
                    <p class="font-semibold text-xs sm:text-sm mb-1">Terdapat kesalahan:</p>
                    <ul class="list-disc list-inside text-xs space-y-0.5 text-rose-800">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <!-- Main Content Area -->
        <main class="flex-1 w-full max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-4 sm:py-6 pb-24 sm:pb-8">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-stone-200 py-3.5 mt-auto no-print text-xs text-stone-500 hidden sm:block">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
                <p>&copy; {{ date('Y') }} {{ config('beverage.store.name') }}</p>
                <p class="text-stone-400">POS · SCM · ERP · CRM</p>
            </div>
        </footer>
    </div>

    <!-- Mobile Bottom Navigation Bar -->
    <nav class="sm:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur border-t border-stone-200 py-1.5 px-2 flex justify-around items-center no-print">
        @foreach($navItems as $item)
            @php $isActive = request()->routeIs($item['match']); @endphp
            <a href="{{ route($item['route']) }}"
               class="flex flex-col items-center py-1 px-2.5 rounded-lg text-center transition-colors {{ $isActive ? 'text-stone-900 font-bold' : 'text-stone-400 hover:text-stone-700 font-medium' }}">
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
