<!DOCTYPE html>
<html lang="id" class="h-full bg-gray-50 dark:bg-gray-950">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — {{ config('beverage.store.name', 'Sistem UMKM Minuman') }}</title>
    @include('partials.tailadmin-head')
</head>
<body class="relative min-h-full flex flex-col justify-center items-center p-4 font-sans bg-gray-50 text-gray-800 dark:bg-gray-950 dark:text-gray-100 antialiased selection:bg-brand-500/20">
    <div aria-hidden="true" class="milktime-swirl-bg pointer-events-none fixed inset-0 z-0 no-print"></div>
    <div class="fixed top-4 right-4 z-20">
        @include('partials.theme-toggle')
    </div>

    <div class="relative z-10 max-w-md w-full space-y-6 my-8">
        <!-- Logo & Header -->
        <div class="text-center space-y-2">
            <div class="w-12 h-12 mx-auto rounded-xl bg-brand-500 flex items-center justify-center text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 8h1a4 4 0 110 8h-1M3 8h14v9a4 4 0 01-4 4H7a4 4 0 01-4-4V8z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 2v3M10 2v3M14 2v3"/>
                </svg>
            </div>
            <h1 class="text-xl font-semibold text-gray-900 dark:text-white tracking-tight">
                {{ config('beverage.store.name', 'MilkTime') }}
            </h1>
            <p class="text-xs text-gray-500 dark:text-gray-400">
                Masuk ke sistem operasional kasir POS, SCM bahan, dan keuangan kedai.
            </p>
        </div>

        <!-- Flash Alert -->
        @if(session('success'))
            <div class="bg-success-50 dark:bg-success-500/10 border border-success-200 dark:border-success-500/30 text-success-800 dark:text-success-300 px-4 py-3 rounded-xl text-xs flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="font-semibold hover:opacity-75">✕</button>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-error-50 dark:bg-error-500/10 border border-error-200 dark:border-error-500/30 text-error-800 dark:text-error-300 px-4 py-3 rounded-xl text-xs space-y-1">
                @foreach($errors->all() as $err)
                    <p>{{ $err }}</p>
                @endforeach
            </div>
        @endif

        <!-- Card Form Login -->
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-theme-xs p-6 sm:p-8 space-y-5">
            <form action="{{ route('login') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label for="email" class="block font-medium text-gray-700 dark:text-gray-300 mb-1.5">Alamat Email *</label>
                    <input type="email" name="email" id="email" required autofocus
                           value="{{ old('email') }}"
                           placeholder="nama@umkm.com"
                           autocomplete="username" autocapitalize="none" autocorrect="off" spellcheck="false" inputmode="email"
                           class="w-full px-3.5 py-2.5 bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-lg text-gray-900 dark:text-white placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-500/15 transition-colors text-xs font-medium">
                </div>

                <div>
                    <label for="password" class="block font-medium text-gray-700 dark:text-gray-300 mb-1.5">Kata Sandi *</label>
                    <div class="relative">
                        <input type="password" name="password" id="password" required
                               placeholder="••••••••"
                               autocomplete="current-password" autocapitalize="none" autocorrect="off" spellcheck="false"
                               class="w-full px-3.5 py-2.5 bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-lg text-gray-900 dark:text-white placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-500/15 transition-colors text-xs font-medium pr-14">
                        <button type="button" onclick="togglePassword()" id="eyeBtn" class="absolute inset-y-0 right-0 px-3 flex items-center text-[11px] font-medium text-gray-500 hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-200">
                            Lihat
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded text-brand-500 focus:ring-brand-500 border-gray-300 dark:border-gray-700 dark:bg-gray-950">
                        <span class="text-xs text-gray-600 dark:text-gray-400 select-none">Ingat saya</span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full py-2.5 bg-brand-500 hover:bg-brand-600 active:scale-[0.99] text-white font-semibold rounded-lg transition-all text-sm shadow-theme-xs">
                    Masuk ke Dashboard &rarr;
                </button>
            </form>

            <!-- Demo Credentials (hanya tampil di lingkungan lokal/pengujian) -->
            @if (app()->environment(['local', 'testing']))
                <div class="pt-4 border-t border-gray-200 dark:border-gray-800 space-y-2.5">
                    <span class="text-[11px] font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider block text-center">
                        Akun Demo (Klik untuk Isi Otomatis)
                    </span>
                    <div class="grid grid-cols-2 gap-2.5">
                        <button type="button" onclick="fillDemo('owner@umkm.com', 'password')"
                                class="p-2.5 bg-gray-50 hover:bg-brand-50/70 dark:bg-gray-800/60 dark:hover:bg-brand-500/10 border border-gray-200 dark:border-gray-700 hover:border-brand-300 dark:hover:border-brand-500/40 rounded-lg text-left transition-colors">
                            <span class="font-semibold text-xs text-gray-900 dark:text-white block">Owner / Pemilik</span>
                            <span class="text-[11px] text-gray-500 dark:text-gray-400 block">owner@umkm.com</span>
                        </button>
                        <button type="button" onclick="fillDemo('cashier@umkm.com', 'password')"
                                class="p-2.5 bg-gray-50 hover:bg-gray-100 dark:bg-gray-800/60 dark:hover:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg text-left transition-colors">
                            <span class="font-semibold text-xs text-gray-900 dark:text-white block">Kasir Toko</span>
                            <span class="text-[11px] text-gray-500 dark:text-gray-400 block">cashier@umkm.com</span>
                        </button>
                    </div>
                </div>
            @endif
        </div>

        <!-- Footer Links -->
        <div class="text-center space-y-1.5 text-xs text-gray-500 dark:text-gray-400">
            <p>
                Akun pengelola hanya dapat dibuat oleh pemilik
                ({{ 'php artisan user:create' }}).
            </p>
            <p>
                Pelanggan kedai ingin klaim poin?
                <a href="{{ route('customer.claim') }}" target="_blank" class="font-medium text-brand-600 dark:text-brand-400 hover:underline">
                    Buka Portal Pelanggan &rarr;
                </a>
            </p>
        </div>
    </div>

    <script>
        function togglePassword() {
            const pwd = document.getElementById('password');
            const btn = document.getElementById('eyeBtn');
            if (pwd.type === 'password') {
                pwd.type = 'text';
                btn.innerText = 'Tutup';
            } else {
                pwd.type = 'password';
                btn.innerText = 'Lihat';
            }
        }

        function fillDemo(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
        }
    </script>
</body>
</html>
