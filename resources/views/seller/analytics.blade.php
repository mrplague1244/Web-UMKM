@extends('layouts.seller')

@section('title', 'Analisis Bisnis & Grafik Penjualan')

@section('content')
<div class="space-y-5">
    <!-- Header Analisis Bisnis -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-lg sm:text-xl font-semibold text-gray-900 dark:text-white tracking-tight">
                Analisis Bisnis &amp; Visualisasi Data
            </h1>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                Wawasan performa omzet, tren harian, jam sibuk kedai, menu favorit, dan efisiensi bahan baku.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 self-start sm:self-auto">
            <div class="bg-white dark:bg-gray-900 p-1 rounded-lg border border-gray-200 dark:border-gray-800 flex items-center gap-1 text-xs">
                <a href="{{ route('seller.analytics', ['range' => '7d']) }}"
                   class="px-2.5 py-1 rounded-md font-medium transition-colors {{ $range === '7d' ? 'bg-brand-500 text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                    7 Hari
                </a>
                <a href="{{ route('seller.analytics', ['range' => '30d']) }}"
                   class="px-2.5 py-1 rounded-md font-medium transition-colors {{ $range === '30d' ? 'bg-brand-500 text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                    30 Hari
                </a>
                <a href="{{ route('seller.analytics', ['range' => 'this_month']) }}"
                   class="px-2.5 py-1 rounded-md font-medium transition-colors {{ $range === 'this_month' ? 'bg-brand-500 text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                    Bulan Ini
                </a>
            </div>

            <button onclick="openModal('modalWaste')" class="px-3 py-2 bg-white dark:bg-gray-900 hover:bg-error-50 dark:hover:bg-error-500/10 text-error-600 dark:text-error-400 border border-error-200 dark:border-error-500/30 text-xs font-medium rounded-lg transition-colors">
                + Catat Bahan Rusak
            </button>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4">
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-4 sm:p-5 border border-gray-200 dark:border-gray-800 flex flex-col justify-between">
            <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Omzet Penjualan</span>
            <span class="text-lg sm:text-2xl font-semibold text-gray-900 dark:text-white block mt-1.5 tabular-nums">
                Rp {{ number_format($totalSales, 0, ',', '.') }}
            </span>
            <div class="mt-3 text-[11px] text-gray-500 dark:text-gray-400 border-t border-gray-100 dark:border-gray-800 pt-2.5 flex justify-between tabular-nums">
                <span>Laba Kotor</span>
                <span class="font-semibold text-success-600 dark:text-success-400">Rp {{ number_format($totalGrossProfit, 0, ',', '.') }} ({{ $profitMargin }}%)</span>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-900 rounded-2xl p-4 sm:p-5 border border-gray-200 dark:border-gray-800 flex flex-col justify-between">
            <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Volume Penjualan</span>
            <span class="text-lg sm:text-2xl font-semibold text-gray-900 dark:text-white block mt-1.5 tabular-nums">
                {{ number_format($totalCupsSold, 0, ',', '.') }} <span class="text-xs font-normal text-gray-400 dark:text-gray-500">Cup</span>
            </span>
            <div class="mt-3 text-[11px] text-gray-500 dark:text-gray-400 border-t border-gray-100 dark:border-gray-800 pt-2.5 flex justify-between tabular-nums">
                <span>Total Transaksi</span>
                <span class="font-semibold text-gray-800 dark:text-gray-200">{{ $totalTransactions }} Pesanan</span>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-900 rounded-2xl p-4 sm:p-5 border border-gray-200 dark:border-gray-800 flex flex-col justify-between">
            <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Rata-rata Order (AOV)</span>
            <span class="text-lg sm:text-2xl font-semibold text-gray-900 dark:text-white block mt-1.5 tabular-nums">
                Rp {{ number_format($averageOrderValue, 0, ',', '.') }}
            </span>
            <div class="mt-3 text-[11px] text-gray-500 dark:text-gray-400 border-t border-gray-100 dark:border-gray-800 pt-2.5 flex justify-between tabular-nums">
                <span>Nilai per Struk</span>
                <span class="font-semibold text-gray-700 dark:text-gray-300">~{{ $totalTransactions > 0 ? round($totalCupsSold / $totalTransactions, 1) : 0 }} cup / order</span>
            </div>
        </div>

        <div class="bg-brand-50/40 dark:bg-brand-500/10 rounded-2xl p-4 sm:p-5 border border-brand-200 dark:border-brand-500/40 flex flex-col justify-between">
            <span class="text-xs font-medium text-brand-700 dark:text-brand-300">Jam Tersibuk Kedai</span>
            <span class="text-lg sm:text-xl font-semibold text-gray-900 dark:text-white block mt-1.5 tabular-nums">
                {{ $busiestHour ?: 'Belum Terdeteksi' }}
            </span>
            <div class="mt-3 text-[11px] text-gray-600 dark:text-gray-300 border-t border-brand-200/60 dark:border-brand-500/20 pt-2.5 flex justify-between tabular-nums">
                <span>Puncak Transaksi</span>
                <span class="font-semibold text-brand-600 dark:text-brand-400">{{ $maxHourlyTx }} Pesanan</span>
            </div>
        </div>
    </div>

    <!-- Baris 1 Grafik -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-7 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-5 space-y-3">
            <div class="flex items-center justify-between border-b border-gray-200 dark:border-gray-800 pb-3">
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white text-sm">Tren Omzet &amp; Beban Harian</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Perbandingan pemasukan penjualan kasir vs pengeluaran kulakan/operasional.</p>
                </div>
                <span class="text-[11px] font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-800 px-2.5 py-1 rounded-lg border border-gray-200 dark:border-gray-700">
                    {{ $rangeLabel }}
                </span>
            </div>
            <div class="relative h-64 sm:h-72 w-full">
                <canvas id="chartDailyTrend"></canvas>
            </div>
        </div>

        <div class="lg:col-span-5 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-5 space-y-3 flex flex-col justify-between">
            <div class="border-b border-gray-200 dark:border-gray-800 pb-3">
                <h3 class="font-semibold text-gray-900 dark:text-white text-sm">Analisis Jam Ramai (Peak Hours)</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400">Distribusi jumlah transaksi per jam operasional (08:00 - 22:00).</p>
            </div>
            <div class="relative h-56 sm:h-64 w-full">
                <canvas id="chartHourlySales"></canvas>
            </div>
            <div class="p-3 bg-gray-50 dark:bg-gray-800/60 rounded-xl border border-gray-200 dark:border-gray-700 text-xs text-gray-600 dark:text-gray-300">
                <strong class="block font-semibold text-gray-900 dark:text-white mb-0.5">Rekomendasi Barista</strong>
                @if($busiestHour)
                    Kedai paling padat pada <strong class="text-gray-900 dark:text-white">{{ $busiestHour }}</strong>. Pastikan persediaan es batu kristal, susu, dan bahan cup sudah siap sebelum jam ini.
                @else
                    Belum cukup data transaksi untuk merekomendasikan jam puncak.
                @endif
            </div>
        </div>
    </div>

    <!-- Baris 2 Grafik -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-7 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-5 space-y-3.5">
            <div class="flex items-center justify-between border-b border-gray-200 dark:border-gray-800 pb-3">
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white text-sm">5 Menu Paling Laris (Best Sellers)</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Menu minuman dengan kontribusi kuantitas cup dan omzet tertinggi.</p>
                </div>
                <span class="text-[11px] font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Peringkat</span>
            </div>

            <div class="space-y-2.5">
                @forelse($topProducts as $index => $item)
                    @php
                        $percentage = $totalSales > 0 ? round(($item->total_revenue / $totalSales) * 100, 1) : 0;
                    @endphp
                    <div class="p-3 bg-gray-50 dark:bg-gray-800/60 hover:bg-gray-100/80 dark:hover:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 transition-colors">
                        <div class="flex items-center justify-between text-xs">
                            <div class="flex items-center gap-2.5">
                                <span class="w-5 h-5 rounded-full {{ $index === 0 ? 'bg-brand-500 text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200' }} text-[10px] font-semibold flex items-center justify-center">
                                    {{ $index + 1 }}
                                </span>
                                <span class="font-medium text-gray-900 dark:text-white">{{ $item->product_name }}</span>
                            </div>
                            <div class="text-right tabular-nums">
                                <span class="font-semibold text-gray-900 dark:text-white">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</span>
                                <span class="text-[11px] text-gray-500 dark:text-gray-400 ml-1">({{ $item->total_qty }} cup)</span>
                            </div>
                        </div>
                        <div class="mt-2 flex items-center gap-2 text-[10px] text-gray-400">
                            <div class="flex-1 bg-gray-200 dark:bg-gray-700 rounded-full h-1.5 overflow-hidden">
                                <div class="bg-brand-500 h-1.5 rounded-full" style="width: {{ min(100, $percentage * 2) }}%"></div>
                            </div>
                            <span class="w-10 text-right font-medium text-gray-600 dark:text-gray-300 tabular-nums">{{ $percentage }}%</span>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-gray-400 dark:text-gray-500 text-center py-6">Belum ada transaksi minuman dalam periode ini.</p>
                @endforelse
            </div>

            @if(count($unsoldProducts) > 0)
                <div class="p-3.5 bg-error-50/70 dark:bg-error-500/10 border border-error-200 dark:border-error-500/30 rounded-xl text-xs text-error-800 dark:text-error-300 space-y-1">
                    <span class="font-semibold block">Menu Belum Terjual</span>
                    <p class="text-gray-700 dark:text-gray-300">
                        {{ implode(', ', array_slice($unsoldProducts, 0, 4)) }}
                        @if(count($unsoldProducts) > 4) (+{{ count($unsoldProducts) - 4 }} menu lainnya) @endif
                    </p>
                    <p class="text-[11px] text-error-600 dark:text-error-400">
                        Saran: Buat paket hemat bundling dengan menu terlaris atau berikan promo khusus.
                    </p>
                </div>
            @endif
        </div>

        <div class="lg:col-span-5 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-5 space-y-3.5 flex flex-col justify-between">
            <div class="border-b border-gray-200 dark:border-gray-800 pb-3">
                <h3 class="font-semibold text-gray-900 dark:text-white text-sm">Metode Pembayaran</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400">Proporsi transaksi Tunai (Cash) vs Nontunai (QRIS &amp; Transfer).</p>
            </div>

            <div class="relative h-48 sm:h-52 w-full flex items-center justify-center">
                <canvas id="chartPaymentMethods"></canvas>
            </div>

            <div class="space-y-2 pt-2.5 border-t border-gray-200 dark:border-gray-800 text-xs">
                <div class="flex justify-between items-center text-gray-600 dark:text-gray-300">
                    <span class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-success-500"></span>
                        <span>Tunai (Cash)</span>
                    </span>
                    <span class="font-semibold text-gray-900 dark:text-white tabular-nums">
                        {{ $paymentMethods['cash']['count'] }} tx (Rp {{ number_format($paymentMethods['cash']['amount'], 0, ',', '.') }})
                    </span>
                </div>
                <div class="flex justify-between items-center text-gray-600 dark:text-gray-300">
                    <span class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-brand-500"></span>
                        <span>QRIS Nontunai</span>
                    </span>
                    <span class="font-semibold text-gray-900 dark:text-white tabular-nums">
                        {{ $paymentMethods['qris']['count'] }} tx (Rp {{ number_format($paymentMethods['qris']['amount'], 0, ',', '.') }})
                    </span>
                </div>
                <div class="flex justify-between items-center text-gray-600 dark:text-gray-300">
                    <span class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-gray-500"></span>
                        <span>Transfer Bank</span>
                    </span>
                    <span class="font-semibold text-gray-900 dark:text-white tabular-nums">
                        {{ $paymentMethods['transfer']['count'] }} tx (Rp {{ number_format($paymentMethods['transfer']['amount'], 0, ',', '.') }})
                    </span>
                </div>
                <div class="p-2.5 bg-gray-50 dark:bg-gray-800/60 border border-gray-200 dark:border-gray-700 rounded-xl text-center font-medium text-gray-700 dark:text-gray-300 text-xs">
                    Adopsi Nontunai: <span class="font-semibold text-brand-600 dark:text-brand-400">{{ $cashlessPercentage }}%</span> Pelanggan
                </div>
            </div>
        </div>
    </div>

    <!-- Pencatatan Bahan Rusak / Terbuang -->
    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-800 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h3 class="font-semibold text-gray-900 dark:text-white text-sm">Pencatatan Bahan Rusak / Terbuang (Waste &amp; Spoilage)</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    Audit bahan baku yang tumpah, basi, atau rusak agar stok fisik dan nilai buku kas selalu akurat.
                </p>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-xs text-error-700 dark:text-error-400 font-semibold bg-error-50 dark:bg-error-500/15 px-3 py-1.5 rounded-lg border border-error-200 dark:border-error-500/30 tabular-nums">
                    Total Kerugian: Rp {{ number_format($totalWasteCost, 0, ',', '.') }}
                </span>
                <button onclick="openModal('modalWaste')" class="px-3.5 py-1.5 bg-brand-500 hover:bg-brand-600 text-white text-xs font-semibold rounded-lg transition-colors">
                    + Catat Kerusakan
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-gray-600 dark:text-gray-300 whitespace-nowrap">
                <thead class="bg-gray-50 dark:bg-gray-800/60 text-gray-500 dark:text-gray-400 font-medium uppercase text-[11px] tracking-wider border-b border-gray-200 dark:border-gray-800">
                    <tr>
                        <th class="py-3 px-5">Tanggal &amp; Waktu</th>
                        <th class="py-3 px-4">Nama Bahan</th>
                        <th class="py-3 px-4 text-center">Jumlah Rusak</th>
                        <th class="py-3 px-4">Alasan &amp; Catatan</th>
                        <th class="py-3 px-4 text-right">Estimasi Kerugian (Rp)</th>
                        <th class="py-3 px-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800 text-xs">
                    @forelse($wasteLogs as $waste)
                        <tr class="hover:bg-gray-50/70 dark:hover:bg-white/[0.02]">
                            <td class="py-3 px-5 font-mono text-gray-500 dark:text-gray-400 text-[11px]">{{ $waste->created_at->format('d/m/Y H:i') }}</td>
                            <td class="py-3 px-4 font-medium text-gray-900 dark:text-white">{{ $waste->material ? $waste->material->name : 'Bahan Dihapus' }}</td>
                            <td class="py-3 px-4 text-center font-mono font-semibold text-error-600 dark:text-error-400">
                                -{{ $waste->quantity }} {{ $waste->material ? $waste->material->unit : '' }}
                            </td>
                            <td class="py-3 px-4 text-gray-700 dark:text-gray-300 max-w-xs truncate">{{ $waste->notes }}</td>
                            <td class="py-3 px-4 text-right font-mono font-semibold text-error-600 dark:text-error-400 tabular-nums">
                                Rp {{ number_format($waste->quantity * $waste->unit_cost, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-5 text-center">
                                <form action="{{ route('seller.analytics.waste.destroy', $waste->id) }}" method="POST" onsubmit="return confirm('Batalkan catatan ini dan kembalikan stok bahan?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-gray-400 hover:text-error-600 dark:hover:text-error-400 hover:bg-error-50 dark:hover:bg-error-500/10 rounded transition-colors inline-flex" title="Batalkan &amp; Kembalikan Stok">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-gray-400 dark:text-gray-500">Tidak ada catatan bahan rusak pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Catat Bahan Rusak -->
<div id="modalWaste" class="fixed inset-0 bg-gray-950/60 backdrop-blur-xs z-50 hidden flex items-end sm:items-center justify-center p-0 sm:p-4">
    <div class="bg-white dark:bg-gray-900 rounded-t-2xl sm:rounded-2xl max-w-md w-full p-5 sm:p-6 shadow-xl border border-gray-200 dark:border-gray-800 space-y-3.5 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center border-b border-gray-200 dark:border-gray-800 pb-3">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Catat Bahan Rusak / Terbuang</h3>
            <button onclick="closeModal('modalWaste')" class="text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 font-bold p-1">✕</button>
        </div>
        <form action="{{ route('seller.analytics.waste') }}" method="POST" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Pilih Bahan Baku *</label>
                <select name="material_id" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-lg focus:outline-none focus:border-brand-500 font-medium bg-white dark:bg-gray-950 text-gray-900 dark:text-white">
                    <option value="">-- Pilih Bahan Baku --</option>
                    @foreach($materials as $mat)
                        <option value="{{ $mat->id }}">
                            {{ $mat->name }} (Sisa Stok: {{ $mat->stock }} {{ $mat->unit }} &middot; HPP: Rp {{ number_format($mat->cost_per_unit, 0) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Jumlah Rusak / Terbuang *</label>
                <input type="number" step="0.01" name="quantity" required placeholder="Contoh: 250 (gram) atau 2 (cup)"
                       class="w-full px-3 py-2 bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-lg text-gray-900 dark:text-white focus:outline-none focus:border-brand-500 font-semibold">
            </div>

            <div>
                <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Penyebab Kerusakan *</label>
                <select name="reason" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-lg focus:outline-none focus:border-brand-500 font-medium bg-white dark:bg-gray-950 text-gray-900 dark:text-white">
                    <option value="Basi / Kedaluwarsa">Susu / Sirup Basi atau Kedaluwarsa</option>
                    <option value="Tumpah / Tercecer">Tumpah atau Tercecer saat Meracik</option>
                    <option value="Kemasan Pecah / Bocor">Kemasan Pecah / Bocor / Rusak saat Pengiriman</option>
                    <option value="Salah Racik / Gagal">Salah Takaran / Pesanan Batal oleh Kasir</option>
                    <option value="Lainnya">Lain-lain</option>
                </select>
            </div>

            <div>
                <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Keterangan Tambahan</label>
                <input type="text" name="notes" placeholder="Contoh: Susu UHT lupa dimasukkan kulkas semalaman"
                       class="w-full px-3 py-2 bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-lg text-gray-900 dark:text-white focus:outline-none focus:border-brand-500">
            </div>

            <div class="pt-2 flex gap-2">
                <button type="button" onclick="closeModal('modalWaste')" class="flex-1 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium rounded-lg">Batal</button>
                <button type="submit" class="flex-1 py-2.5 bg-error-600 hover:bg-error-700 text-white font-semibold rounded-lg">Simpan Kerusakan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }
    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }

    const formatRp = (val) => 'Rp ' + new Intl.NumberFormat('id-ID').format(val);
    const getChartTheme = () => {
        const isDark = document.documentElement.classList.contains('dark');
        return {
            gridColor: isDark ? '#1d2939' : '#f2f4f7',
            tickColor: isDark ? '#98a2b3' : '#667085',
            legendColor: isDark ? '#d0d5dd' : '#344054',
            doughnutBorder: isDark ? '#101828' : '#ffffff',
            barMuted: isDark ? '#344054' : '#e4e7ec',
        };
    };

    const initialTheme = getChartTheme();

    // 1. Grafik Tren Penjualan & Pengeluaran Harian
    const ctxTrend = document.getElementById('chartDailyTrend').getContext('2d');
    const trendChart = new Chart(ctxTrend, {
        type: 'line',
        data: {
            labels: {!! json_encode($dailyLabels) !!},
            datasets: [
                {
                    label: 'Omzet Penjualan',
                    data: {!! json_encode($dailySales) !!},
                    borderColor: '#465fff',
                    backgroundColor: 'rgba(70, 95, 255, 0.08)',
                    fill: true,
                    tension: 0.35,
                    borderWidth: 2,
                    pointBackgroundColor: '#465fff',
                    pointRadius: 3.5,
                },
                {
                    label: 'Pengeluaran Beban',
                    data: {!! json_encode($dailyExpenses) !!},
                    borderColor: '#f04438',
                    backgroundColor: 'rgba(240, 68, 56, 0.04)',
                    fill: false,
                    tension: 0.35,
                    borderWidth: 2,
                    pointBackgroundColor: '#f04438',
                    pointRadius: 3,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: { color: initialTheme.legendColor, font: { size: 11, family: 'Outfit, sans-serif', weight: '500' }, boxWidth: 10 }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ' + formatRp(context.raw);
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        color: initialTheme.tickColor,
                        callback: function(value) {
                            return (value / 1000) + 'k';
                        },
                        font: { size: 10, family: 'Outfit, sans-serif' }
                    },
                    grid: { color: initialTheme.gridColor }
                },
                x: {
                    ticks: { color: initialTheme.tickColor, font: { size: 10, family: 'Outfit, sans-serif' } },
                    grid: { display: false }
                }
            }
        }
    });

    // 2. Grafik Jam Ramai (Peak Hours Bar Chart)
    const ctxHourly = document.getElementById('chartHourlySales').getContext('2d');
    const hourlyCounts = {!! json_encode($hourlyTransactionCounts) !!};
    const maxVal = Math.max(...hourlyCounts);
    const buildHourlyColors = (mutedColor) => hourlyCounts.map(val => val === maxVal && val > 0 ? '#465fff' : mutedColor);

    const hourlyChart = new Chart(ctxHourly, {
        type: 'bar',
        data: {
            labels: {!! json_encode($hourlyLabels) !!},
            datasets: [{
                label: 'Pesanan',
                data: hourlyCounts,
                backgroundColor: buildHourlyColors(initialTheme.barMuted),
                borderRadius: 4,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.raw + ' Pesanan Transaksi';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1, color: initialTheme.tickColor, font: { size: 10, family: 'Outfit, sans-serif' } },
                    grid: { color: initialTheme.gridColor }
                },
                x: {
                    ticks: { color: initialTheme.tickColor, font: { size: 9, family: 'Outfit, sans-serif' } },
                    grid: { display: false }
                }
            }
        }
    });

    // 3. Grafik Donut Metode Pembayaran
    const ctxPayment = document.getElementById('chartPaymentMethods').getContext('2d');
    const paymentChart = new Chart(ctxPayment, {
        type: 'doughnut',
        data: {
            labels: ['Tunai', 'QRIS', 'Transfer'],
            datasets: [{
                data: [
                    {{ $paymentMethods['cash']['count'] }},
                    {{ $paymentMethods['qris']['count'] }},
                    {{ $paymentMethods['transfer']['count'] }}
                ],
                backgroundColor: ['#12b76a', '#465fff', '#667085'],
                borderColor: initialTheme.doughnutBorder,
                borderWidth: 2,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { color: initialTheme.legendColor, font: { size: 11, family: 'Outfit, sans-serif', weight: '500' }, boxWidth: 10 }
                }
            },
            cutout: '70%'
        }
    });

    window.addEventListener('theme-changed', function () {
        const t = getChartTheme();
        trendChart.options.plugins.legend.labels.color = t.legendColor;
        trendChart.options.scales.y.ticks.color = t.tickColor;
        trendChart.options.scales.y.grid.color = t.gridColor;
        trendChart.options.scales.x.ticks.color = t.tickColor;
        trendChart.update();

        hourlyChart.data.datasets[0].backgroundColor = buildHourlyColors(t.barMuted);
        hourlyChart.options.scales.y.ticks.color = t.tickColor;
        hourlyChart.options.scales.y.grid.color = t.gridColor;
        hourlyChart.options.scales.x.ticks.color = t.tickColor;
        hourlyChart.update();

        paymentChart.data.datasets[0].borderColor = t.doughnutBorder;
        paymentChart.options.plugins.legend.labels.color = t.legendColor;
        paymentChart.update();
    });
</script>
@endpush
@endsection
