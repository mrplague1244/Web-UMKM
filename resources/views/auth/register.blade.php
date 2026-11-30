<!DOCTYPE html>
<html lang="id" class="h-full bg-stone-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Baru — {{ config('beverage.store.name', 'Sistem UMKM Minuman') }}</title>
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
        <div class="text-center space-y-2">
            <div class="w-12 h-12 mx-auto rounded-xl bg-stone-900 flex items-center justify-center text-amber-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 8h1a4 4 0 110 8h-1M3 8h14v9a4 4 0 01-4 4H7a4 4 0 01-4-4V8z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 2v3M10 2v3M14 2v3"/>
                </svg>
            </div>
            <h1 class="text-xl font-bold text-stone-900 tracking-tight">
                Pendaftaran Akun Pengelola
            </h1>
            <p class="text-xs text-stone-500">
                Buat akun baru untuk mengelola sistem operasional kedai minuman Anda.
            </p>
        </div>

        @if($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-900 px-4 py-3 rounded-xl text-xs space-y-1">
                @foreach($errors->all() as $err)
                    <p>{{ $err }}</p>
                @endforeach
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-stone-200 shadow-sm p-6 sm:p-8 space-y-5">
            <form action="{{ route('register') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label for="name" class="block font-semibold text-stone-700 mb-1">Nama Lengkap *</label>
                    <input type="text" name="name" id="name" required autofocus
                           value="{{ old('name') }}"
                           placeholder="Contoh: Budi Pratama"
                           class="w-full px-3.5 py-2.5 border border-stone-200 rounded-lg focus:outline-none focus:border-amber-700 transition-colors text-xs font-medium">
                </div>

                <div>
                    <label for="email" class="block font-semibold text-stone-700 mb-1">Alamat Email *</label>
                    <input type="email" name="email" id="email" required
                           value="{{ old('email') }}"
                           placeholder="nama@umkm.com"
                           class="w-full px-3.5 py-2.5 border border-stone-200 rounded-lg focus:outline-none focus:border-amber-700 transition-colors text-xs font-medium">
                </div>

                <div>
                    <label for="role" class="block font-semibold text-stone-700 mb-1">Peran / Jabatan *</label>
                    <select name="role" id="role" class="w-full px-3.5 py-2.5 border border-stone-200 rounded-lg focus:outline-none focus:border-amber-700 transition-colors text-xs font-medium bg-white">
                        <option value="owner">Pemilik Kedai (Owner - Akses Penuh)</option>
                        <option value="cashier">Kasir / Barista Toko</option>
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="password" class="block font-semibold text-stone-700 mb-1">Kata Sandi *</label>
                        <input type="password" name="password" id="password" required
                               placeholder="Min. 6 karakter"
                               class="w-full px-3.5 py-2.5 border border-stone-200 rounded-lg focus:outline-none focus:border-amber-700 transition-colors text-xs font-medium">
                    </div>
                    <div>
                        <label for="password_confirmation" class="block font-semibold text-stone-700 mb-1">Ulangi Sandi *</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" required
                               placeholder="Ketik ulang"
                               class="w-full px-3.5 py-2.5 border border-stone-200 rounded-lg focus:outline-none focus:border-amber-700 transition-colors text-xs font-medium">
                    </div>
                </div>

                <button type="submit"
                        class="w-full py-2.5 bg-amber-700 hover:bg-amber-800 active:scale-[0.99] text-white font-bold rounded-lg transition-all text-sm">
                    Daftarkan Akun &amp; Mulai &rarr;
                </button>
            </form>
        </div>

        <div class="text-center text-xs text-stone-500">
            Sudah memiliki akun?
            <a href="{{ route('login') }}" class="font-semibold text-amber-800 hover:underline">
                Masuk di Sini
            </a>
        </div>
    </div>
</body>
</html>
