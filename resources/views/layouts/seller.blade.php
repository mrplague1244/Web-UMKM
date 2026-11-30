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
    </style>
</head>
<body class="h-full flex flex-col font-sans text-stone-800 antialiased selection:bg-amber-200/70">
    <!-- Top Header Navigation -->
    <header class="bg-white/95 backdrop-blur border-b border-stone-200 sticky top-0 z-30 no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between h-14 sm:h-16">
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

            <!-- Desktop & Tablet Navigation Links -->
            <nav class="hidden sm:flex items-center space-x-1">
                <a href="{{ route('seller.pos') }}"
                   class="px-3 py-1.5 rounded-lg text-[13px] font-semibold transition-colors flex items-center space-x-1.5 {{ request()->routeIs('seller.pos*') ? 'bg-stone-900 text-white' : 'text-stone-600 hover:bg-stone-100 hover:text-stone-900' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    <span>Kasir POS</span>
                </a>

                <a href="{{ route('seller.scm') }}"
                   class="px-3 py-1.5 rounded-lg text-[13px] font-semibold transition-colors flex items-center space-x-1.5 {{ request()->routeIs('seller.scm*') ? 'bg-stone-900 text-white' : 'text-stone-600 hover:bg-stone-100 hover:text-stone-900' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <span>SCM & Bahan</span>
                </a>

                <a href="{{ route('seller.erp') }}"
                   class="px-3 py-1.5 rounded-lg text-[13px] font-semibold transition-colors flex items-center space-x-1.5 {{ request()->routeIs('seller.erp*') ? 'bg-stone-900 text-white' : 'text-stone-600 hover:bg-stone-100 hover:text-stone-900' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                    <span>ERP Keuangan</span>
                </a>

                <a href="{{ route('seller.analytics') }}"
                   class="px-3 py-1.5 rounded-lg text-[13px] font-semibold transition-colors flex items-center space-x-1.5 {{ request()->routeIs('seller.analytics*') ? 'bg-stone-900 text-white' : 'text-stone-600 hover:bg-stone-100 hover:text-stone-900' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <span>Analisis</span>
                </a>

                <a href="{{ route('seller.crm') }}"
                   class="px-3 py-1.5 rounded-lg text-[13px] font-semibold transition-colors flex items-center space-x-1.5 {{ request()->routeIs('seller.crm*') ? 'bg-stone-900 text-white' : 'text-stone-600 hover:bg-stone-100 hover:text-stone-900' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>CRM</span>
                </a>

                <div class="h-5 w-px bg-stone-200 mx-1"></div>

                <a href="{{ route('customer.claim') }}" target="_blank"
                   class="inline-flex px-2.5 py-1.5 rounded-lg text-xs font-semibold text-stone-600 hover:text-stone-900 hover:bg-stone-100 items-center space-x-1 transition-colors border border-stone-200">
                    <span>Portal Pelanggan</span>
                    <svg class="w-3.5 h-3.5 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>

                @auth
                    <div class="flex items-center space-x-2.5 pl-2 ml-1 border-l border-stone-200">
                        <div class="text-right hidden md:block">
                            <span class="block text-xs font-semibold text-stone-800 leading-tight">{{ auth()->user()->name }}</span>
                            <span class="block text-[10px] text-stone-500 font-medium uppercase tracking-wider">{{ auth()->user()->role ?? 'Staff' }}</span>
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

        <!-- Low Stock Alert Banner -->
        @php
            $lowStockAlerts = \App\Models\Material::where('is_active', true)->whereRaw('stock <= min_stock')->get();
        @endphp
        @if($lowStockAlerts->isNotEmpty())
            <div class="bg-amber-50 border-t border-amber-200/80 px-3 py-1.5 sm:px-4">
                <div class="max-w-7xl mx-auto flex items-center justify-between text-xs text-amber-900">
                    <div class="flex items-center space-x-2 truncate pr-2">
                        <svg class="w-3.5 h-3.5 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <span class="font-semibold flex-shrink-0">Stok menipis:</span>
                        <span class="truncate text-amber-800">{{ $lowStockAlerts->pluck('name')->implode(', ') }}</span>
                    </div>
                    <a href="{{ route('seller.scm') }}#tab-restock" class="font-semibold text-amber-900 hover:underline flex-shrink-0">
                        Restock &rarr;
                    </a>
                </div>
            </div>
        @endif
    </header>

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

    <!-- Mobile Bottom Navigation Bar -->
    <nav class="sm:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur border-t border-stone-200 py-1.5 px-2 flex justify-around items-center no-print">
        <a href="{{ route('seller.pos') }}"
           class="flex flex-col items-center py-1 px-2.5 rounded-lg text-center transition-colors {{ request()->routeIs('seller.pos*') ? 'text-stone-900 font-bold' : 'text-stone-400 hover:text-stone-700 font-medium' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
            </svg>
            <span class="text-[10px] mt-0.5">Kasir</span>
        </a>

        <a href="{{ route('seller.scm') }}"
           class="flex flex-col items-center py-1 px-2.5 rounded-lg text-center transition-colors {{ request()->routeIs('seller.scm*') ? 'text-stone-900 font-bold' : 'text-stone-400 hover:text-stone-700 font-medium' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
            <span class="text-[10px] mt-0.5">SCM</span>
        </a>

        <a href="{{ route('seller.erp') }}"
           class="flex flex-col items-center py-1 px-2.5 rounded-lg text-center transition-colors {{ request()->routeIs('seller.erp*') ? 'text-stone-900 font-bold' : 'text-stone-400 hover:text-stone-700 font-medium' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
            </svg>
            <span class="text-[10px] mt-0.5">ERP</span>
        </a>

        <a href="{{ route('seller.analytics') }}"
           class="flex flex-col items-center py-1 px-2.5 rounded-lg text-center transition-colors {{ request()->routeIs('seller.analytics*') ? 'text-stone-900 font-bold' : 'text-stone-400 hover:text-stone-700 font-medium' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            <span class="text-[10px] mt-0.5">Analisis</span>
        </a>

        <a href="{{ route('seller.crm') }}"
           class="flex flex-col items-center py-1 px-2.5 rounded-lg text-center transition-colors {{ request()->routeIs('seller.crm*') ? 'text-stone-900 font-bold' : 'text-stone-400 hover:text-stone-700 font-medium' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span class="text-[10px] mt-0.5">CRM</span>
        </a>
    </nav>

    @stack('scripts')
</body>
</html>
