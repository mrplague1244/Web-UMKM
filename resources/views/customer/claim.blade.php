<!DOCTYPE html>
<html lang="id" class="h-full bg-gray-50 dark:bg-gray-950">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klaim Poin Loyalitas — {{ $store['name'] ?? 'Kedai Minuman' }}</title>
    @include('partials.tailadmin-head')
</head>
<body class="relative min-h-full flex flex-col justify-center items-center p-4 font-sans antialiased bg-gray-50 text-gray-800 dark:bg-gray-950 dark:text-gray-100 selection:bg-brand-500/20">
    <div aria-hidden="true" class="milktime-swirl-bg pointer-events-none fixed inset-0 z-0 no-print"></div>
    <div class="fixed top-4 right-4 z-20">
        @include('partials.theme-toggle')
    </div>

    <div class="relative z-10 max-w-md w-full space-y-6 my-8">
        <!-- Header Kedai -->
        <div class="text-center space-y-2">
            <div class="w-12 h-12 rounded-xl bg-brand-500 mx-auto flex items-center justify-center text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/>
                </svg>
            </div>
            <h1 class="text-xl font-semibold text-gray-900 dark:text-white tracking-tight">
                {{ $store['name'] ?? 'MilkTime' }}
            </h1>
            <p class="text-xs text-gray-500 dark:text-gray-400">
                Portal Mandiri Klaim Stamp Loyalitas Pelanggan
            </p>
        </div>

        <!-- Kartu Formulir Klaim -->
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 sm:p-8 shadow-theme-xs border border-gray-200 dark:border-gray-800 space-y-5">
            <!-- Flash Alerts -->
            @if(session('error'))
                <div class="bg-error-50 dark:bg-error-500/10 border border-error-200 dark:border-error-500/30 text-error-800 dark:text-error-300 px-4 py-3 rounded-xl text-xs font-medium flex items-center gap-2">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <div class="text-center pb-4 border-b border-gray-200 dark:border-gray-800 space-y-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-brand-50 text-brand-700 dark:bg-brand-500/15 dark:text-brand-300">
                    Kumpulkan 10 Stamp = 1 Minuman Gratis
                </span>
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    Masukkan 6 karakter kode klaim yang tertera pada bagian bawah struk kasir Anda.
                </p>
            </div>

            <form action="{{ route('customer.claim.process') }}" method="POST" class="space-y-4 text-xs">
                @csrf

                <!-- Input Kode Struk -->
                <div>
                    <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1.5 uppercase tracking-wider text-[11px]">
                        Kode Struk Kasir *
                    </label>
                    <input type="text" name="claim_token" required value="{{ old('claim_token', $tokenFromUrl) }}"
                           placeholder="CONTOH: 9X4K2P" maxlength="12"
                           class="w-full px-4 py-3 text-center text-lg font-mono font-bold uppercase tracking-widest text-gray-900 dark:text-white bg-gray-50 dark:bg-gray-950 border-2 border-dashed border-brand-300 dark:border-brand-500/50 rounded-xl focus:outline-none focus:bg-white dark:focus:bg-gray-950 focus:border-brand-500 transition-colors">
                </div>

                <!-- Input No HP / WhatsApp -->
                <div>
                    <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                        Nomor WhatsApp Member *
                    </label>
                    <input type="text" name="phone" required value="{{ old('phone') }}"
                           placeholder="08xxxxxxxxxx"
                           class="w-full px-3.5 py-2.5 text-xs text-gray-900 dark:text-white bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-lg focus:outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-500/15">
                    <span class="text-[11px] text-gray-400 dark:text-gray-500 mt-1 block">Digunakan untuk menyimpan poin stamp Anda.</span>
                </div>

                <!-- Input Nama Pelanggan -->
                <div>
                    <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                        Nama Anda *
                    </label>
                    <input type="text" name="name" required value="{{ old('name') }}"
                           placeholder="Nama Panggilan / Lengkap"
                           class="w-full px-3.5 py-2.5 text-xs text-gray-900 dark:text-white bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-lg focus:outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-500/15">
                </div>

                <!-- Tombol Submit -->
                <button type="submit"
                        class="w-full py-2.5 bg-brand-500 hover:bg-brand-600 text-white font-semibold text-sm rounded-lg shadow-theme-xs transition-colors flex items-center justify-center gap-2">
                    <span>Klaim Poin Minuman Saya</span>
                    <span>&rarr;</span>
                </button>
            </form>
        </div>

        <!-- Info Reward -->
        <div class="text-center text-gray-500 dark:text-gray-400 text-xs space-y-1">
            <p>Setiap kelipatan Rp 10.000 belanja = 1 Poin Stamp.</p>
            <p>Punya struk lain? Anda bisa mengklaim beberapa struk sekaligus.</p>
        </div>
    </div>
</body>
</html>
