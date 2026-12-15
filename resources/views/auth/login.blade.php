<!DOCTYPE html>
<html lang="id" class="h-full bg-stone-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — {{ config('beverage.store.name', 'Sistem UMKM Minuman') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="h-full flex items-center justify-center p-4 font-sans text-stone-800 antialiased selection:bg-amber-200/70">
    <div class="max-w-md w-full space-y-6">
        <!-- Logo & Header -->
        <div class="text-center space-y-2">
            <div class="w-12 h-12 mx-auto rounded-xl bg-stone-900 flex items-center justify-center text-amber-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 8h1a4 4 0 110 8h-1M3 8h14v9a4 4 0 01-4 4H7a4 4 0 01-4-4V8z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 2v3M10 2v3M14 2v3"/>
                </svg>
            </div>
            <h1 class="text-xl font-bold text-stone-900 tracking-tight">
                {{ config('beverage.store.name', 'Kedai Kopi & Teh Nusantara') }}
            </h1>
            <p class="text-xs text-stone-500">
                Masuk ke sistem operasional kasir POS, SCM bahan, dan keuangan kedai.
            </p>
        </div>

        <!-- Flash Alert -->
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-900 px-4 py-3 rounded-xl text-xs flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="font-semibold text-emerald-700">✕</button>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-900 px-4 py-3 rounded-xl text-xs space-y-1">
                @foreach($errors->all() as $err)
                    <p>{{ $err }}</p>
                @endforeach
            </div>
        @endif

        <!-- Card Form Login -->
        <div class="bg-white rounded-2xl border border-stone-200 shadow-sm p-6 sm:p-8 space-y-5">
            <form action="{{ route('login') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label for="email" class="block font-semibold text-stone-700 mb-1">Alamat Email *</label>
                    <input type="email" name="email" id="email" required autofocus
                           value="{{ old('email') }}"
                           placeholder="nama@umkm.com"
                           autocomplete="username" autocapitalize="none" autocorrect="off" spellcheck="false" inputmode="email"
                           class="w-full px-3.5 py-2.5 border border-stone-200 rounded-lg focus:outline-none focus:border-amber-700 transition-colors text-xs font-medium">
                </div>

                <div>
                    <label for="password" class="block font-semibold text-stone-700 mb-1">Kata Sandi *</label>
                    <div class="relative">
                        <input type="password" name="password" id="password" required
                               placeholder="••••••••"
                               autocomplete="current-password" autocapitalize="none" autocorrect="off" spellcheck="false"
                               class="w-full px-3.5 py-2.5 border border-stone-200 rounded-lg focus:outline-none focus:border-amber-700 transition-colors text-xs font-medium pr-14">
                        <button type="button" onclick="togglePassword()" id="eyeBtn" class="absolute inset-y-0 right-0 px-3 flex items-center text-[11px] font-semibold text-stone-400 hover:text-stone-700">
                            Lihat
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded text-amber-700 focus:ring-amber-700 border-stone-300">
                        <span class="text-xs text-stone-600 select-none">Ingat saya</span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full py-2.5 bg-amber-700 hover:bg-amber-800 active:scale-[0.99] text-white font-bold rounded-lg transition-all text-sm">
                    Masuk ke Dashboard &rarr;
                </button>
            </form>

            <!-- Demo Credentials (hanya tampil di lingkungan lokal/pengujian) -->
            @if (app()->environment(['local', 'testing']))
                <div class="pt-4 border-t border-stone-100 space-y-2">
                    <span class="text-[10px] font-semibold text-stone-400 uppercase tracking-wider block text-center">
                        Akun Demo (Klik untuk Isi Otomatis)
                    </span>
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button" onclick="fillDemo('owner@umkm.com', 'password')"
                                class="p-2.5 bg-stone-50 hover:bg-amber-50/70 border border-stone-200 hover:border-amber-300 rounded-lg text-left transition-colors">
                            <span class="font-semibold text-[11px] text-stone-900 block">Owner / Pemilik</span>
                            <span class="text-[10px] text-stone-500 block">owner@umkm.com</span>
                        </button>
                        <button type="button" onclick="fillDemo('cashier@umkm.com', 'password')"
                                class="p-2.5 bg-stone-50 hover:bg-stone-100 border border-stone-200 rounded-lg text-left transition-colors">
                            <span class="font-semibold text-[11px] text-stone-900 block">Kasir Toko</span>
                            <span class="text-[10px] text-stone-500 block">cashier@umkm.com</span>
                        </button>
                    </div>
                </div>
            @endif
        </div>

        <!-- Footer Links -->
        <div class="text-center space-y-1.5 text-xs text-stone-500">
            <p>
                Akun pengelola hanya dapat dibuat oleh pemilik
                ({{ 'php artisan user:create' }}).
            </p>
            <p>
                Pelanggan kedai ingin klaim poin?
                <a href="{{ route('customer.claim') }}" target="_blank" class="font-semibold text-stone-700 hover:underline">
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
