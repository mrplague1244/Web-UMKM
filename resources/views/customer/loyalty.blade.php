<!DOCTYPE html>
<html lang="id" class="h-full bg-gray-50 dark:bg-gray-950">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Loyalitas — {{ $customer->name }}</title>
    @include('partials.tailadmin-head')
</head>
<body class="relative min-h-full flex flex-col justify-center items-center p-4 py-10 font-sans antialiased bg-gray-50 text-gray-800 dark:bg-gray-950 dark:text-gray-100 selection:bg-brand-500/20">
    <div aria-hidden="true" class="milktime-swirl-bg pointer-events-none fixed inset-0 z-0 no-print"></div>
    <div class="fixed top-4 right-4 z-20">
        @include('partials.theme-toggle')
    </div>

    <div class="relative z-10 max-w-md w-full space-y-5">
        <!-- Notifikasi Sukses Klaim -->
        @if(session('success'))
            <div class="bg-success-50 dark:bg-success-500/10 border border-success-200 dark:border-success-500/30 text-success-800 dark:text-success-300 px-4 py-3 rounded-xl text-xs font-medium text-center">
                {{ session('success') }}
            </div>
        @endif

        <!-- KARTU MEMBER DIGITAL VIRTUAL (STAMP CARD) -->
        <div class="rounded-2xl p-6 text-white border relative overflow-hidden
            @if($customer->tier === 'VIP') bg-gray-900 border-gray-800 dark:bg-gray-900
            @elseif($customer->tier === 'Gold') bg-gray-900 border-warning-500/40
            @elseif($customer->tier === 'Silver') bg-gray-800 border-gray-700
            @else bg-gray-900 border-gray-800
            @endif">

            <div class="flex justify-between items-start mb-6">
                <div>
                    <span class="text-[11px] font-medium uppercase tracking-wider text-gray-400 block">
                        {{ $store['name'] ?? 'MilkTime' }}
                    </span>
                    <h2 class="text-xl font-semibold text-white mt-0.5">{{ $customer->name }}</h2>
                    <p class="text-xs text-gray-400 font-mono tabular-nums mt-0.5">{{ $customer->phone_local }}</p>
                </div>
                <span class="px-3 py-1 rounded-full text-[11px] font-semibold uppercase tracking-wider
                    @if($customer->tier === 'VIP') bg-brand-500/20 text-brand-300 border border-brand-500/40
                    @elseif($customer->tier === 'Gold') bg-warning-500/20 text-warning-300 border border-warning-500/40
                    @elseif($customer->tier === 'Silver') bg-gray-700 text-gray-200 border border-gray-600
                    @else bg-white/10 text-gray-200 border border-white/15
                    @endif">
                    {{ $customer->tier }}
                </span>
            </div>

            <!-- GRID 10 STAMP LOYALITAS MINUMAN -->
            <div class="bg-white/5 p-4 rounded-xl border border-white/10 space-y-3">
                <div class="flex justify-between items-center text-xs">
                    <span class="font-medium text-gray-200">Kartu Stamp Kedai</span>
                    <span class="font-semibold text-gray-300 tabular-nums">{{ $currentStamps }}/{{ $stampTarget }} Stamp</span>
                </div>

                <!-- 10 Lingkaran Stamp (2 baris x 5 kolom) -->
                <div class="grid grid-cols-5 gap-2.5 py-1">
                    @for($i = 1; $i <= $stampTarget; $i++)
                        @php $isCollected = $i <= $currentStamps; @endphp
                        <div class="aspect-square rounded-xl flex items-center justify-center transition-colors
                            {{ $isCollected
                                ? 'bg-brand-500 text-white border border-brand-400'
                                : 'bg-white/5 border border-dashed border-white/20 text-gray-500 font-medium text-xs' }}">
                            @if($isCollected)
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            @else
                                <span class="text-[11px] tabular-nums">{{ $i }}</span>
                            @endif
                        </div>
                    @endfor
                </div>

                <p class="text-[11px] text-center text-gray-300 pt-1">
                    @if($currentStamps === 0 && $customer->total_points > 0)
                        Target stamp tercapai. Tunjukkan ke kasir untuk menukar 1 minuman gratis.
                    @else
                        Kumpulkan <strong class="text-white">{{ $stampTarget - $currentStamps }} stamp lagi</strong> untuk 1 minuman gratis.
                    @endif
                </p>
            </div>

            <!-- Footer Kartu -->
            <div class="mt-4 flex justify-between items-center text-xs text-gray-300 border-t border-white/10 pt-3">
                <div>
                    <span class="text-[11px] text-gray-400 block">Minuman Gratis Didapat</span>
                    <strong class="text-white text-sm tabular-nums">{{ $freeDrinksEarned }} Cup</strong>
                </div>
                <div class="text-right">
                    <span class="text-[11px] text-gray-400 block">Akumulasi Seluruh Poin</span>
                    <strong class="text-white text-sm tabular-nums">{{ $customer->total_points }} Poin</strong>
                </div>
            </div>
        </div>

        <!-- Tombol Klaim Struk Lain & Riwayat Transaksi -->
        <div class="space-y-4">
            <a href="{{ route('customer.claim') }}"
               class="block w-full py-2.5 bg-brand-500 hover:bg-brand-600 text-white rounded-xl text-center text-xs font-semibold transition-colors shadow-theme-xs">
                + Klaim Struk Lainnya
            </a>

            <!-- Riwayat Transaksi Member -->
            <div class="bg-white dark:bg-gray-900 rounded-2xl p-5 border border-gray-200 dark:border-gray-800 shadow-theme-xs space-y-3">
                <h3 class="font-semibold text-gray-900 dark:text-white text-sm border-b border-gray-200 dark:border-gray-800 pb-2.5">
                    Riwayat Kunjungan &amp; Belanja
                </h3>
                <div class="space-y-2 max-h-60 overflow-y-auto custom-scrollbar pr-1 text-xs">
                    @forelse($customer->transactions as $trx)
                        <div class="p-3 bg-gray-50 dark:bg-gray-800/60 border border-gray-200 dark:border-gray-700 rounded-xl space-y-1">
                            <div class="flex justify-between font-semibold">
                                <span class="font-mono text-gray-900 dark:text-white">{{ $trx->invoice_code }}</span>
                                <span class="text-brand-600 dark:text-brand-400 tabular-nums">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</span>
                            </div>
                            <p class="text-[11px] text-gray-500 dark:text-gray-400">{{ $trx->created_at->format('d/m/Y H:i') }} &middot; {{ strtoupper($trx->payment_method) }}</p>
                        </div>
                    @empty
                        <p class="text-gray-400 dark:text-gray-500 text-center py-6 text-xs">Belum ada transaksi tercatat.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center text-[11px] text-gray-400 dark:text-gray-500">
            <p>{{ $store['name'] ?? 'Kedai Minuman UMKM' }} &middot; Program Loyalitas</p>
        </div>
    </div>
</body>
</html>
