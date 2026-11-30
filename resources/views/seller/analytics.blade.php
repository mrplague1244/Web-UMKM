@extends('layouts.seller')

@section('title', 'Analisis Bisnis & Grafik Penjualan')

@section('content')
<div class="space-y-5">
    <!-- Header Analisis Bisnis -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-lg sm:text-xl font-bold text-stone-900 tracking-tight">
                Analisis Bisnis &amp; Visualisasi Data
            </h1>
            <p class="text-xs text-stone-500 mt-0.5">
                Wawasan performa omzet, tren harian, jam sibuk kedai, menu favorit, dan efisiensi bahan baku.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 self-start sm:self-auto">
            <div class="bg-white p-1 rounded-lg border border-stone-200 flex items-center space-x-1 text-xs">
                <a href="{{ route('seller.analytics', ['range' => '7d']) }}"
                   class="px-2.5 py-1 rounded-md font-semibold transition-colors {{ $range === '7d' ? 'bg-stone-900 text-white' : 'text-stone-600 hover:bg-stone-100' }}">
                    7 Hari
                </a>
                <a href="{{ route('seller.analytics', ['range' => '30d']) }}"
                   class="px-2.5 py-1 rounded-md font-semibold transition-colors {{ $range === '30d' ? 'bg-stone-900 text-white' : 'text-stone-600 hover:bg-stone-100' }}">
                    30 Hari
                </a>
                <a href="{{ route('seller.analytics', ['range' => 'this_month']) }}"
                   class="px-2.5 py-1 rounded-md font-semibold transition-colors {{ $range === 'this_month' ? 'bg-stone-900 text-white' : 'text-stone-600 hover:bg-stone-100' }}">
                    Bulan Ini
                </a>
            </div>

            <button onclick="openModal('modalWaste')" class="px-3 py-1.5 bg-white hover:bg-rose-50 text-rose-700 border border-rose-200 text-xs font-semibold rounded-lg transition-colors">
                + Catat Bahan Rusak
            </button>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="bg-white rounded-xl p-4 border border-stone-200 flex flex-col justify-between">
            <span class="text-[11px] font-semibold text-stone-500">Omzet Penjualan</span>
            <span class="text-lg sm:text-2xl font-bold text-stone-900 block mt-1 tabular-nums">
                Rp {{ number_format($totalSales, 0, ',', '.') }}
            </span>
            <div class="mt-2.5 text-[11px] text-stone-500 border-t border-stone-100 pt-2 flex justify-between tabular-nums">
                <span>Laba Kotor</span>
                <span class="font-semibold text-emerald-700">Rp {{ number_format($totalGrossProfit, 0, ',', '.') }} ({{ $profitMargin }}%)</span>
            </div>
        </div>

        <div class="bg-white rounded-xl p-4 border border-stone-200 flex flex-col justify-between">
            <span class="text-[11px] font-semibold text-stone-500">Volume Penjualan</span>
            <span class="text-lg sm:text-2xl font-bold text-stone-900 block mt-1 tabular-nums">
                {{ number_format($totalCupsSold, 0, ',', '.') }} <span class="text-xs font-medium text-stone-400">Cup</span>
            </span>
            <div class="mt-2.5 text-[11px] text-stone-500 border-t border-stone-100 pt-2 flex justify-between tabular-nums">
                <span>Total Transaksi</span>
                <span class="font-semibold text-stone-800">{{ $totalTransactions }} Pesanan</span>
            </div>
        </div>

        <div class="bg-white rounded-xl p-4 border border-stone-200 flex flex-col justify-between">
            <span class="text-[11px] font-semibold text-stone-500">Rata-rata Order (AOV)</span>
            <span class="text-lg sm:text-2xl font-bold text-stone-900 block mt-1 tabular-nums">
                Rp {{ number_format($averageOrderValue, 0, ',', '.') }}
            </span>
            <div class="mt-2.5 text-[11px] text-stone-500 border-t border-stone-100 pt-2 flex justify-between tabular-nums">
                <span>Nilai per Struk</span>
                <span class="font-semibold text-stone-700">~{{ $totalTransactions > 0 ? round($totalCupsSold / $totalTransactions, 1) : 0 }} cup / order</span>
            </div>
        </div>

        <div class="bg-stone-900 text-white rounded-xl p-4 flex flex-col justify-between">
            <span class="text-[11px] font-semibold text-stone-300">Jam Tersibuk Kedai</span>
            <span class="text-lg sm:text-xl font-bold text-white block mt-1 tabular-nums">
                {{ $busiestHour ?: 'Belum Terdeteksi' }}
            </span>
            <div class="mt-2.5 text-[11px] text-stone-300 border-t border-stone-700/80 pt-2 flex justify-between tabular-nums">
                <span>Puncak Transaksi</span>
                <span class="font-semibold text-amber-400">{{ $maxHourlyTx }} Pesanan</span>
            </div>
        </div>
    </div>

    <!-- Baris 1 Grafik -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-7 bg-white rounded-xl border border-stone-200 p-4 sm:p-5 space-y-3">
            <div class="flex items-center justify-between border-b border-stone-100 pb-2.5">
                <div>
                    <h3 class="font-bold text-stone-900 text-sm">Tren Omzet &amp; Beban Harian</h3>
                    <p class="text-[11px] text-stone-500">Perbandingan pemasukan penjualan kasir vs pengeluaran kulakan/operasional.</p>
                </div>
                <span class="text-[11px] font-semibold text-stone-700 bg-stone-100 px-2.5 py-0.5 rounded-md border border-stone-200">
                    {{ $rangeLabel }}
                </span>
            </div>
            <div class="relative h-64 sm:h-72 w-full">
                <canvas id="chartDailyTrend"></canvas>
            </div>
        </div>

        <div class="lg:col-span-5 bg-white rounded-xl border border-stone-200 p-4 sm:p-5 space-y-3 flex flex-col justify-between">
            <div class="border-b border-stone-100 pb-2.5">
                <h3 class="font-bold text-stone-900 text-sm">Analisis Jam Ramai (Peak Hours)</h3>
                <p class="text-[11px] text-stone-500">Distribusi jumlah transaksi per jam operasional (08:00 - 22:00).</p>
            </div>
            <div class="relative h-56 sm:h-64 w-full">
                <canvas id="chartHourlySales"></canvas>
            </div>
            <div class="p-3 bg-stone-50 rounded-lg border border-stone-200 text-[11px] text-stone-700">
                <strong class="block font-semibold text-stone-900 mb-0.5">Rekomendasi Barista</strong>
                @if($busiestHour)
                    Kedai paling padat pada <strong>{{ $busiestHour }}</strong>. Pastikan persediaan es batu kristal, susu, dan bahan cup sudah siap sebelum jam ini.
                @else
                    Belum cukup data transaksi untuk merekomendasikan jam puncak.
                @endif
            </div>
        </div>
    </div>

    <!-- Baris 2 Grafik -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-7 bg-white rounded-xl border border-stone-200 p-4 sm:p-5 space-y-3.5">
            <div class="flex items-center justify-between border-b border-stone-100 pb-2.5">
                <div>
                    <h3 class="font-bold text-stone-900 text-sm">5 Menu Paling Laris (Best Sellers)</h3>
                    <p class="text-[11px] text-stone-500">Menu minuman dengan kontribusi kuantitas cup dan omzet tertinggi.</p>
                </div>
                <span class="text-[10px] font-semibold text-stone-400 uppercase tracking-wider">Peringkat</span>
            </div>

            <div class="space-y-2.5">
                @forelse($topProducts as $index => $item)
                    @php
                        $percentage = $totalSales > 0 ? round(($item->total_revenue / $totalSales) * 100, 1) : 0;
                    @endphp
                    <div class="p-2.5 bg-stone-50 hover:bg-stone-100/80 rounded-lg border border-stone-200/70 transition-colors">
                        <div class="flex items-center justify-between text-xs">
                            <div class="flex items-center space-x-2.5">
                                <span class="w-5 h-5 rounded-full {{ $index === 0 ? 'bg-amber-700 text-white' : 'bg-stone-200 text-stone-700' }} text-[10px] font-bold flex items-center justify-center">
                                    {{ $index + 1 }}
                                </span>
                                <span class="font-semibold text-stone-900">{{ $item->product_name }}</span>
                            </div>
                            <div class="text-right tabular-nums">
                                <span class="font-bold text-stone-900">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</span>
                                <span class="text-[11px] text-stone-500 ml-1">({{ $item->total_qty }} cup)</span>
                            </div>
                        </div>
                        <div class="mt-2 flex items-center space-x-2 text-[10px] text-stone-400">
                            <div class="flex-1 bg-stone-200 rounded-full h-1.5 overflow-hidden">
                                <div class="bg-amber-700 h-1.5 rounded-full" style="width: {{ min(100, $percentage * 2) }}%"></div>
                            </div>
                            <span class="w-10 text-right font-medium text-stone-600 tabular-nums">{{ $percentage }}%</span>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-stone-400 text-center py-6">Belum ada transaksi minuman dalam periode ini.</p>
                @endforelse
            </div>

            @if(count($unsoldProducts) > 0)
                <div class="p-3 bg-rose-50/60 border border-rose-200 rounded-lg text-[11px] text-rose-900 space-y-1">
                    <span class="font-semibold block text-rose-800">Menu Belum Terjual</span>
                    <p class="text-stone-700">
                        {{ implode(', ', array_slice($unsoldProducts, 0, 4)) }}
                        @if(count($unsoldProducts) > 4) (+{{ count($unsoldProducts) - 4 }} menu lainnya) @endif
                    </p>
                    <p class="text-[10px] text-rose-700">
                        Saran: Buat paket hemat bundling dengan menu terlaris atau berikan promo khusus.
                    </p>
                </div>
            @endif
        </div>

        <div class="lg:col-span-5 bg-white rounded-xl border border-stone-200 p-4 sm:p-5 space-y-3.5 flex flex-col justify-between">
            <div class="border-b border-stone-100 pb-2.5">
                <h3 class="font-bold text-stone-900 text-sm">Metode Pembayaran</h3>
                <p class="text-[11px] text-stone-500">Proporsi transaksi Tunai (Cash) vs Nontunai (QRIS &amp; Transfer).</p>
            </div>

            <div class="relative h-48 sm:h-52 w-full flex items-center justify-center">
                <canvas id="chartPaymentMethods"></canvas>
            </div>

            <div class="space-y-2 pt-2 border-t border-stone-100 text-xs">
                <div class="flex justify-between items-center text-stone-600">
                    <span class="flex items-center space-x-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                        <span>Tunai (Cash)</span>
                    </span>
                    <span class="font-semibold text-stone-800 tabular-nums">
                        {{ $paymentMethods['cash']['count'] }} tx (Rp {{ number_format($paymentMethods['cash']['amount'], 0, ',', '.') }})
                    </span>
                </div>
                <div class="flex justify-between items-center text-stone-600">
                    <span class="flex items-center space-x-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-600"></span>
                        <span>QRIS Nontunai</span>
                    </span>
                    <span class="font-semibold text-stone-800 tabular-nums">
                        {{ $paymentMethods['qris']['count'] }} tx (Rp {{ number_format($paymentMethods['qris']['amount'], 0, ',', '.') }})
                    </span>
                </div>
                <div class="flex justify-between items-center text-stone-600">
                    <span class="flex items-center space-x-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-stone-600"></span>
                        <span>Transfer Bank</span>
                    </span>
                    <span class="font-semibold text-stone-800 tabular-nums">
                        {{ $paymentMethods['transfer']['count'] }} tx (Rp {{ number_format($paymentMethods['transfer']['amount'], 0, ',', '.') }})
                    </span>
                </div>
                <div class="p-2 bg-stone-50 border border-stone-200/70 rounded-lg text-center font-semibold text-stone-700 text-[11px]">
                    Adopsi Nontunai: <span class="text-amber-800">{{ $cashlessPercentage }}%</span> Pelanggan
                </div>
            </div>
        </div>
    </div>

    <!-- Pencatatan Bahan Rusak / Terbuang -->
    <div class="bg-white rounded-xl border border-stone-200 overflow-hidden">
        <div class="p-4 border-b border-stone-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h3 class="font-bold text-stone-900 text-sm">Pencatatan Bahan Rusak / Terbuang (Waste &amp; Spoilage)</h3>
                <p class="text-[11px] text-stone-500">
                    Audit bahan baku yang tumpah, basi, atau rusak agar stok fisik dan nilai buku kas selalu akurat.
                </p>
            </div>
            <div class="flex items-center space-x-2">
                <span class="text-xs text-rose-700 font-semibold bg-rose-50 px-2.5 py-1 rounded-lg border border-rose-200 tabular-nums">
                    Total Kerugian: Rp {{ number_format($totalWasteCost, 0, ',', '.') }}
                </span>
                <button onclick="openModal('modalWaste')" class="px-3 py-1.5 bg-stone-900 hover:bg-stone-800 text-white text-xs font-semibold rounded-lg transition-colors">
                    + Catat Kerusakan
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-stone-600 whitespace-nowrap">
                <thead class="bg-stone-50 text-stone-500 font-semibold uppercase text-[10px] tracking-wider border-b border-stone-200">
                    <tr>
                        <th class="py-2.5 px-4">Tanggal &amp; Waktu</th>
                        <th class="py-2.5 px-4">Nama Bahan</th>
                        <th class="py-2.5 px-4 text-center">Jumlah Rusak</th>
                        <th class="py-2.5 px-4">Alasan &amp; Catatan</th>
                        <th class="py-2.5 px-4 text-right">Estimasi Kerugian (Rp)</th>
                        <th class="py-2.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 text-xs">
                    @forelse($wasteLogs as $waste)
                        <tr class="hover:bg-stone-50/70">
                            <td class="py-2.5 px-4 font-mono text-stone-500 text-[11px]">{{ $waste->created_at->format('d/m/Y H:i') }}</td>
                            <td class="py-2.5 px-4 font-semibold text-stone-800">{{ $waste->material ? $waste->material->name : 'Bahan Dihapus' }}</td>
                            <td class="py-2.5 px-4 text-center font-mono font-semibold text-rose-600">
                                -{{ $waste->quantity }} {{ $waste->material ? $waste->material->unit : '' }}
                            </td>
                            <td class="py-2.5 px-4 text-stone-700 max-w-xs truncate">{{ $waste->notes }}</td>
                            <td class="py-2.5 px-4 text-right font-mono font-semibold text-rose-700 tabular-nums">
                                Rp {{ number_format($waste->quantity * $waste->unit_cost, 0, ',', '.') }}
                            </td>
                            <td class="py-2.5 px-4 text-center">
                                <form action="{{ route('seller.analytics.waste.destroy', $waste->id) }}" method="POST" onsubmit="return confirm('Batalkan catatan ini dan kembalikan stok bahan?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-stone-400 hover:text-rose-600 hover:bg-rose-50 rounded transition-colors inline-flex" title="Batalkan &amp; Kembalikan Stok">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-stone-400">Tidak ada catatan bahan rusak pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Catat Bahan Rusak -->
<div id="modalWaste" class="fixed inset-0 bg-stone-900/50 backdrop-blur-xs z-50 hidden flex items-end sm:items-center justify-center p-0 sm:p-4">
    <div class="bg-white rounded-t-2xl sm:rounded-xl max-w-md w-full p-5 sm:p-6 shadow-xl border border-stone-200 space-y-3.5 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center border-b border-stone-100 pb-2.5">
            <h3 class="text-sm font-bold text-stone-900">Catat Bahan Rusak / Terbuang</h3>
            <button onclick="closeModal('modalWaste')" class="text-stone-400 hover:text-stone-700 font-bold p-1">✕</button>
        </div>
        <form action="{{ route('seller.analytics.waste') }}" method="POST" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block font-semibold text-stone-700 mb-1">Pilih Bahan Baku *</label>
                <select name="material_id" required class="w-full px-3 py-2 border border-stone-200 rounded-lg focus:outline-none focus:border-amber-700 font-medium bg-white">
                    <option value="">-- Pilih Bahan Baku --</option>
                    @foreach($materials as $mat)
                        <option value="{{ $mat->id }}">
                            {{ $mat->name }} (Sisa Stok: {{ $mat->stock }} {{ $mat->unit }} · HPP: Rp {{ number_format($mat->cost_per_unit, 0) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-semibold text-stone-700 mb-1">Jumlah Rusak / Terbuang *</label>
                <input type="number" step="0.01" name="quantity" required placeholder="Contoh: 250 (gram) atau 2 (cup)"
                       class="w-full px-3 py-2 border border-stone-200 rounded-lg focus:outline-none focus:border-amber-700 font-semibold">
            </div>

            <div>
                <label class="block font-semibold text-stone-700 mb-1">Penyebab Kerusakan *</label>
                <select name="reason" required class="w-full px-3 py-2 border border-stone-200 rounded-lg focus:outline-none focus:border-amber-700 font-medium bg-white">
                    <option value="Basi / Kedaluwarsa">Susu / Sirup Basi atau Kedaluwarsa</option>
                    <option value="Tumpah / Tercecer">Tumpah atau Tercecer saat Meracik</option>
                    <option value="Kemasan Pecah / Bocor">Kemasan Pecah / Bocor / Rusak saat Pengiriman</option>
                    <option value="Salah Racik / Gagal">Salah Takaran / Pesanan Batal oleh Kasir</option>
                    <option value="Lainnya">Lain-lain</option>
                </select>
            </div>

            <div>
                <label class="block font-semibold text-stone-700 mb-1">Keterangan Tambahan</label>
                <input type="text" name="notes" placeholder="Contoh: Susu UHT lupa dimasukkan kulkas semalaman"
                       class="w-full px-3 py-2 border border-stone-200 rounded-lg focus:outline-none focus:border-amber-700">
            </div>

            <div class="pt-2 flex space-x-2">
                <button type="button" onclick="closeModal('modalWaste')" class="flex-1 py-2.5 bg-stone-100 hover:bg-stone-200 text-stone-700 font-semibold rounded-lg">Batal</button>
                <button type="submit" class="flex-1 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-semibold rounded-lg">Simpan Kerusakan</button>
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

    // 1. Grafik Tren Penjualan & Pengeluaran Harian
    const ctxTrend = document.getElementById('chartDailyTrend').getContext('2d');
    new Chart(ctxTrend, {
        type: 'line',
        data: {
            labels: {!! json_encode($dailyLabels) !!},
            datasets: [
                {
                    label: 'Omzet Penjualan',
                    data: {!! json_encode($dailySales) !!},
                    borderColor: '#b45309',
                    backgroundColor: 'rgba(180, 83, 9, 0.08)',
                    fill: true,
                    tension: 0.35,
                    borderWidth: 2,
                    pointBackgroundColor: '#b45309',
                    pointRadius: 3.5,
                },
                {
                    label: 'Pengeluaran Beban',
                    data: {!! json_encode($dailyExpenses) !!},
                    borderColor: '#e11d48',
                    backgroundColor: 'rgba(225, 29, 72, 0.04)',
                    fill: false,
                    tension: 0.35,
                    borderWidth: 2,
                    pointBackgroundColor: '#e11d48',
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
                    labels: { font: { size: 11, family: 'Plus Jakarta Sans, sans-serif', weight: '600' }, boxWidth: 10 }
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
                        callback: function(value) {
                            return (value / 1000) + 'k';
                        },
                        font: { size: 10 }
                    },
                    grid: { color: '#f5f5f4' }
                },
                x: {
                    ticks: { font: { size: 10 } },
                    grid: { display: false }
                }
            }
        }
    });

    // 2. Grafik Jam Ramai (Peak Hours Bar Chart)
    const ctxHourly = document.getElementById('chartHourlySales').getContext('2d');
    const hourlyCounts = {!! json_encode($hourlyTransactionCounts) !!};
    const maxVal = Math.max(...hourlyCounts);
    const barColors = hourlyCounts.map(val => val === maxVal && val > 0 ? '#92400e' : '#d6d3d1');

    new Chart(ctxHourly, {
        type: 'bar',
        data: {
            labels: {!! json_encode($hourlyLabels) !!},
            datasets: [{
                label: 'Pesanan',
                data: hourlyCounts,
                backgroundColor: barColors,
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
                    ticks: { stepSize: 1, font: { size: 10 } },
                    grid: { color: '#f5f5f4' }
                },
                x: {
                    ticks: { font: { size: 9 } },
                    grid: { display: false }
                }
            }
        }
    });

    // 3. Grafik Donut Metode Pembayaran
    const ctxPayment = document.getElementById('chartPaymentMethods').getContext('2d');
    new Chart(ctxPayment, {
        type: 'doughnut',
        data: {
            labels: ['Tunai', 'QRIS', 'Transfer'],
            datasets: [{
                data: [
                    {{ $paymentMethods['cash']['count'] }},
                    {{ $paymentMethods['qris']['count'] }},
                    {{ $paymentMethods['transfer']['count'] }}
                ],
                backgroundColor: ['#059669', '#d97706', '#57534e'],
                borderWidth: 2,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { font: { size: 11, weight: '600' }, boxWidth: 10 }
                }
            },
            cutout: '70%'
        }
    });
</script>
@endpush
@endsection
