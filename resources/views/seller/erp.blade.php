@extends('layouts.seller')

@section('title', 'ERP & Laporan Keuangan Kedai')

@section('content')
<div class="space-y-5">
    <!-- Header ERP -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-lg sm:text-xl font-semibold text-gray-900 dark:text-white tracking-tight">Keuangan &amp; Arus Kas (ERP)</h1>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Ringkasan arus kas, omzet penjualan, biaya operasional, dan laba rugi.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 self-start sm:self-auto">
            <a href="{{ route('seller.analytics') }}" class="px-3 py-2 bg-white dark:bg-gray-900 hover:bg-gray-50 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-200 border border-gray-200 dark:border-gray-800 text-xs font-medium rounded-lg transition-colors flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                <span>Grafik Analisis</span>
            </a>
            @if($tab === 'ringkasan')
                <a href="{{ route('seller.erp.export', request()->query()) }}" class="px-3 py-2 bg-white dark:bg-gray-900 hover:bg-gray-50 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-200 border border-gray-200 dark:border-gray-800 text-xs font-medium rounded-lg transition-colors flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    <span>Export CSV</span>
                </a>
                <a href="{{ route('seller.erp.print', request()->query()) }}" target="_blank" class="px-3 py-2 bg-white dark:bg-gray-900 hover:bg-gray-50 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-200 border border-gray-200 dark:border-gray-800 text-xs font-medium rounded-lg transition-colors flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    <span>Cetak / PDF</span>
                </a>
            @endif
            <button onclick="openModal('modalCashFlow')" class="px-3.5 py-2 bg-brand-500 hover:bg-brand-600 text-white text-xs font-semibold rounded-lg transition-colors">
                + Catat Biaya Ops
            </button>
        </div>
    </div>

    <!-- Tab Navigasi ERP: Ringkasan & Riwayat Transaksi -->
    <div class="flex items-center gap-2 border-b border-gray-200 dark:border-gray-800 overflow-x-auto no-scrollbar">
        <a href="{{ route('seller.erp') }}"
           class="inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs font-medium border-b-2 -mb-px transition-colors whitespace-nowrap {{ $tab === 'ringkasan' ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200' }}">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
            </svg>
            <span>Ringkasan &amp; Arus Kas</span>
        </a>
        <a href="{{ route('seller.erp', ['tab' => 'transaksi']) }}"
           class="inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs font-medium border-b-2 -mb-px transition-colors whitespace-nowrap {{ $tab === 'transaksi' ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200' }}">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
            </svg>
            <span>Riwayat Transaksi</span>
        </a>
    </div>

    @if($tab === 'ringkasan')
    <!-- Filter Rentang Tanggal & Tipe Kas -->
    <div class="bg-white dark:bg-gray-900 rounded-2xl p-4 sm:p-5 border border-gray-200 dark:border-gray-800 space-y-3">
        <form id="filterForm" action="{{ route('seller.erp') }}" method="GET" class="space-y-3">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-3">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 flex-1">
                    <div>
                        <label class="block text-[11px] font-medium text-gray-600 dark:text-gray-400 mb-1">Dari Tanggal</label>
                        <input type="date" id="inputStartDate" name="start_date" value="{{ $startDate ?? '' }}"
                               class="w-full px-3 py-1.5 text-xs bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-lg focus:outline-none focus:border-brand-500 font-medium text-gray-700 dark:text-gray-200">
                    </div>
                    <div>
                        <label class="block text-[11px] font-medium text-gray-600 dark:text-gray-400 mb-1">Sampai Tanggal</label>
                        <input type="date" id="inputEndDate" name="end_date" value="{{ $endDate ?? '' }}"
                               class="w-full px-3 py-1.5 text-xs bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-lg focus:outline-none focus:border-brand-500 font-medium text-gray-700 dark:text-gray-200">
                    </div>
                    <div>
                        <label class="block text-[11px] font-medium text-gray-600 dark:text-gray-400 mb-1">Tipe Arus Kas</label>
                        <select name="type" class="w-full px-3 py-1.5 text-xs border border-gray-300 dark:border-gray-700 rounded-lg focus:outline-none focus:border-brand-500 font-medium text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-950">
                            <option value="">Semua Arus Kas</option>
                            <option value="in" {{ ($type ?? '') === 'in' ? 'selected' : '' }}>+ Kas Masuk (Pemasukan)</option>
                            <option value="out" {{ ($type ?? '') === 'out' ? 'selected' : '' }}>- Kas Keluar (Pengeluaran)</option>
                        </select>
                    </div>
                </div>

                <div class="flex items-center gap-2 self-end sm:self-auto">
                    <button type="submit" class="px-4 py-1.5 bg-brand-500 hover:bg-brand-600 text-white text-xs font-semibold rounded-lg transition-colors">
                        Terapkan
                    </button>
                    @if($isFiltered)
                        <a href="{{ route('seller.erp') }}" class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-300 text-xs font-medium rounded-lg transition-colors">
                            Reset
                        </a>
                    @endif
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-1.5 pt-2.5 text-[11px] border-t border-gray-100 dark:border-gray-800">
                <span class="text-gray-400 dark:text-gray-500 font-medium mr-1">Periode Cepat:</span>
                <button type="button" onclick="setPreset('today')" class="px-2.5 py-1 bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-md transition-colors font-medium">Hari Ini</button>
                <button type="button" onclick="setPreset('last7')" class="px-2.5 py-1 bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-md transition-colors font-medium">7 Hari Terakhir</button>
                <button type="button" onclick="setPreset('thisMonth')" class="px-2.5 py-1 bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-md transition-colors font-medium">Bulan Ini</button>
                <button type="button" onclick="setPreset('lastMonth')" class="px-2.5 py-1 bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-md transition-colors font-medium">Bulan Lalu</button>
                <button type="button" onclick="setPreset('all')" class="px-2.5 py-1 bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-md transition-colors font-medium">Semua Waktu</button>
            </div>
        </form>

        @if($isFiltered)
            <div class="mt-3 p-3.5 bg-brand-50/70 dark:bg-brand-500/10 border border-brand-200 dark:border-brand-500/30 rounded-xl text-xs space-y-2.5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 text-brand-900 dark:text-brand-200 font-medium">
                    <span>
                        Periode Aktif:
                        <strong class="font-semibold">
                            {{ $startDate ? \Carbon\Carbon::parse($startDate)->format('d/m/Y') : 'Awal' }}
                            s/d
                            {{ $endDate ? \Carbon\Carbon::parse($endDate)->format('d/m/Y') : 'Sekarang' }}
                        </strong>
                        @if($type)
                            ({{ $type === 'in' ? 'Hanya Kas Masuk' : 'Hanya Kas Keluar' }})
                        @endif
                    </span>
                    <span class="text-[11px] text-brand-700 dark:text-brand-300">
                        Ditemukan: <strong>{{ $cashFlows->count() }}</strong> catatan arus kas
                    </span>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 pt-2 border-t border-brand-200/60 dark:border-brand-500/20 text-[11px]">
                    <div class="bg-white dark:bg-gray-900 p-2.5 rounded-lg border border-gray-200 dark:border-gray-800">
                        <span class="text-gray-500 dark:text-gray-400 block text-[10px]">Total Kas Masuk</span>
                        <strong class="text-success-600 dark:text-success-400 text-xs tabular-nums">Rp {{ number_format($periodCashIn, 0, ',', '.') }}</strong>
                    </div>
                    <div class="bg-white dark:bg-gray-900 p-2.5 rounded-lg border border-gray-200 dark:border-gray-800">
                        <span class="text-gray-500 dark:text-gray-400 block text-[10px]">Total Kas Keluar</span>
                        <strong class="text-error-600 dark:text-error-400 text-xs tabular-nums">Rp {{ number_format($periodCashOut, 0, ',', '.') }}</strong>
                    </div>
                    <div class="bg-white dark:bg-gray-900 p-2.5 rounded-lg border border-gray-200 dark:border-gray-800">
                        <span class="text-gray-500 dark:text-gray-400 block text-[10px]">Omzet Penjualan</span>
                        <strong class="text-gray-900 dark:text-white text-xs tabular-nums">Rp {{ number_format($periodSales, 0, ',', '.') }}</strong>
                    </div>
                    <div class="bg-white dark:bg-gray-900 p-2.5 rounded-lg border border-gray-200 dark:border-gray-800">
                        <span class="text-gray-500 dark:text-gray-400 block text-[10px]">Laba Bersih Periode</span>
                        <strong class="{{ $periodNetProfit >= 0 ? 'text-success-600 dark:text-success-400' : 'text-error-600 dark:text-error-400' }} text-xs tabular-nums">
                            Rp {{ number_format($periodNetProfit, 0, ',', '.') }}
                        </strong>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Kartu Metrik Keuangan -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4">
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-4 sm:p-5 border border-gray-200 dark:border-gray-800 flex flex-col justify-between">
            <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Saldo Kas Riil</span>
            <span class="text-lg sm:text-2xl font-semibold text-gray-900 dark:text-white block mt-1.5 tabular-nums">
                Rp {{ number_format($activeCashBalance, 0, ',', '.') }}
            </span>
            <div class="mt-3 flex items-center justify-between text-[11px] text-gray-500 dark:text-gray-400 border-t border-gray-100 dark:border-gray-800 pt-2.5 tabular-nums">
                <span>Masuk: {{ number_format($totalCashIn / 1000, 0) }}k</span>
                <span>Keluar: {{ number_format($totalCashOut / 1000, 0) }}k</span>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-900 rounded-2xl p-4 sm:p-5 border border-gray-200 dark:border-gray-800 flex flex-col justify-between">
            <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Omzet Bulan Ini</span>
            <span class="text-lg sm:text-2xl font-semibold text-gray-900 dark:text-white block mt-1.5 tabular-nums">
                Rp {{ number_format($monthlySales, 0, ',', '.') }}
            </span>
            <div class="mt-3 text-[11px] text-gray-500 dark:text-gray-400 border-t border-gray-100 dark:border-gray-800 pt-2.5 flex justify-between tabular-nums">
                <span>Hari ini</span>
                <span class="font-semibold text-gray-800 dark:text-gray-200">Rp {{ number_format($todaySales, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-900 rounded-2xl p-4 sm:p-5 border border-gray-200 dark:border-gray-800 flex flex-col justify-between">
            <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Total Beban</span>
            <span class="text-lg sm:text-2xl font-semibold text-error-600 dark:text-error-400 block mt-1.5 tabular-nums">
                Rp {{ number_format($monthlyRestock + $monthlyOperational, 0, ',', '.') }}
            </span>
            <div class="mt-3 text-[11px] text-gray-500 dark:text-gray-400 border-t border-gray-100 dark:border-gray-800 pt-2.5 flex justify-between tabular-nums">
                <span>Kulakan: {{ number_format($monthlyRestock / 1000, 0) }}k</span>
                <span>Ops: {{ number_format($monthlyOperational / 1000, 0) }}k</span>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-900 rounded-2xl p-4 sm:p-5 border border-brand-200 dark:border-brand-500/40 bg-brand-50/40 dark:bg-brand-500/10 flex flex-col justify-between">
            <span class="text-xs font-medium text-brand-700 dark:text-brand-300">Laba Bersih</span>
            <span class="text-lg sm:text-2xl font-semibold text-gray-900 dark:text-white block mt-1.5 tabular-nums">
                Rp {{ number_format($estimatedNetProfit, 0, ',', '.') }}
            </span>
            <div class="mt-3 text-[11px] text-gray-600 dark:text-gray-300 border-t border-brand-200/60 dark:border-brand-500/20 pt-2.5 flex justify-between tabular-nums">
                <span>Margin</span>
                <span class="font-semibold text-brand-600 dark:text-brand-400">
                    {{ $monthlySales > 0 ? round(($estimatedNetProfit / $monthlySales) * 100, 1) : 0 }}%
                </span>
            </div>
        </div>
    </div>

    <!-- Dua Kolom: Buku Kas & Penjualan Terbaru -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <!-- Buku Kas -->
        <div class="lg:col-span-8 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-800 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white text-sm">Buku Kas (Arus Kas Masuk &amp; Keluar)</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Tercatat otomatis dari kasir POS, kulakan SCM, dan biaya operasional.</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-gray-600 dark:text-gray-300 whitespace-nowrap">
                    <thead class="bg-gray-50 dark:bg-gray-800/60 text-gray-500 dark:text-gray-400 font-medium uppercase text-[11px] tracking-wider border-b border-gray-200 dark:border-gray-800">
                        <tr>
                            <th class="py-3 px-4">Tanggal</th>
                            <th class="py-3 px-4">Tipe</th>
                            <th class="py-3 px-4">Kategori</th>
                            <th class="py-3 px-4">Keterangan</th>
                            <th class="py-3 px-4 text-right">Nominal</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                        @forelse($cashFlows as $cf)
                            <tr class="hover:bg-gray-50/70 dark:hover:bg-white/[0.02] transition-colors">
                                <td class="py-3 px-4 font-mono text-gray-500 dark:text-gray-400 text-[11px]">{{ $cf->transaction_date->format('d/m/Y') }}</td>
                                <td class="py-3 px-4">
                                    @if($cf->type === 'in')
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-400">
                                            Masuk
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-error-50 text-error-700 dark:bg-error-500/15 dark:text-error-400">
                                            Keluar
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 font-medium text-gray-700 dark:text-gray-300 capitalize text-xs">{{ $cf->category }}</td>
                                <td class="py-3 px-4 text-gray-800 dark:text-gray-200 text-xs truncate max-w-xs">{{ $cf->description }}</td>
                                <td class="py-3 px-4 text-right font-semibold text-xs tabular-nums {{ $cf->type === 'in' ? 'text-success-600 dark:text-success-400' : 'text-error-600 dark:text-error-400' }}">
                                    {{ $cf->type === 'in' ? '+' : '-' }} Rp {{ number_format($cf->amount, 0, ',', '.') }}
                                </td>
                                <td class="py-3 px-4 text-center space-x-1">
                                    @if($cf->isSystemGenerated())
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-gray-100 dark:bg-gray-800 text-[10px] font-medium text-gray-500 dark:text-gray-400" title="Catatan otomatis: koreksi lewat pembatalan transaksi atau tutup shift">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                            </svg>
                                            Otomatis
                                        </span>
                                    @else
                                        <button type="button" onclick="openEditCashFlowModal({{ json_encode($cf) }})" class="p-1.5 text-gray-400 hover:text-brand-600 dark:hover:text-brand-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded transition-colors inline-flex" title="Edit Catatan">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </button>
                                        <form action="{{ route('seller.erp.cashflow.destroy', $cf->id) }}" method="POST" onsubmit="return confirm('Hapus catatan arus kas ini?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-gray-400 hover:text-error-600 dark:hover:text-error-400 hover:bg-error-50 dark:hover:bg-error-500/10 rounded transition-colors inline-flex" title="Hapus Catatan">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-gray-400 dark:text-gray-500">Belum ada catatan arus kas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Transaksi Kasir Terakhir -->
        <div class="lg:col-span-4 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-4 sm:p-5 space-y-3">
            <div class="flex items-center justify-between gap-2 border-b border-gray-200 dark:border-gray-800 pb-3">
                <h3 class="font-semibold text-gray-900 dark:text-white text-sm">
                    Transaksi Kasir Terakhir
                </h3>
                <a href="{{ route('seller.erp', ['tab' => 'transaksi']) }}" class="text-xs font-medium text-brand-600 dark:text-brand-400 hover:underline whitespace-nowrap">
                    Lihat semua
                </a>
            </div>
            <div class="space-y-2.5">
                @forelse($recentTransactions as $rt)
                    <div class="p-3 bg-gray-50 dark:bg-gray-800/60 border border-gray-200 dark:border-gray-700 rounded-xl space-y-1.5 text-xs">
                        <div class="flex justify-between items-center">
                            <span class="font-mono font-semibold text-gray-800 dark:text-gray-200 text-[11px]">{{ $rt->invoice_code }}</span>
                            <span class="font-semibold text-gray-900 dark:text-white tabular-nums">Rp {{ number_format($rt->total_amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-[11px] text-gray-500 dark:text-gray-400">
                            <span>{{ $rt->created_at->format('d/m H:i') }} &middot; {{ strtoupper($rt->payment_method) }}</span>
                            <span class="{{ $rt->claim_status === 'claimed' ? 'text-success-600 dark:text-success-400 font-medium' : 'text-gray-400 dark:text-gray-500' }}">
                                {{ $rt->claim_status === 'claimed' ? 'Poin diklaim' : 'Belum diklaim' }}
                            </span>
                        </div>
                        <div class="text-[11px] text-gray-600 dark:text-gray-300 pt-1.5 border-t border-gray-200/80 dark:border-gray-700 flex justify-between">
                            <span>Laba Kotor</span>
                            <span class="font-semibold text-gray-900 dark:text-white tabular-nums">Rp {{ number_format($rt->gross_profit, 0, ',', '.') }}</span>
                        </div>
                        <div class="pt-1.5 border-t border-gray-200/60 dark:border-gray-700/60 flex justify-between items-center text-[11px]">
                            <span class="text-gray-400 dark:text-gray-500">Kasir: {{ $rt->cashier_name ?: 'Toko' }}</span>
                            <form action="{{ route('seller.erp.transaction.destroy', $rt->id) }}" method="POST" onsubmit="return confirm('Batalkan transaksi {{ $rt->invoice_code }}? Stok bahan dan kas penjualan akan disesuaikan.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-error-600 dark:text-error-400 hover:underline font-medium px-2 py-0.5 rounded transition-colors">
                                    Batalkan
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-gray-400 dark:text-gray-500 text-center py-6">Belum ada transaksi penjualan.</p>
                @endforelse
            </div>
            <a href="{{ route('seller.erp', ['tab' => 'transaksi']) }}"
               class="block text-center px-3 py-2 bg-gray-50 dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200 border border-gray-200 dark:border-gray-700 text-xs font-medium rounded-lg transition-colors">
                Tampilkan Semua Riwayat Transaksi &rarr;
            </a>
        </div>
    </div>
    @endif

    @if($tab === 'transaksi')
    <!-- Ringkasan Hasil Riwayat Transaksi -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 sm:gap-4">
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-4 sm:p-5 border border-gray-200 dark:border-gray-800 flex flex-col justify-between">
            <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Jumlah Transaksi</span>
            <span class="text-lg sm:text-2xl font-semibold text-gray-900 dark:text-white block mt-1.5 tabular-nums">
                {{ number_format($transactionSummary['count'], 0, ',', '.') }}
                <span class="text-xs font-normal text-gray-400 dark:text-gray-500">transaksi</span>
            </span>
            <div class="mt-3 text-[11px] text-gray-500 dark:text-gray-400 border-t border-gray-100 dark:border-gray-800 pt-2.5">
                Sesuai pencarian &amp; filter aktif
            </div>
        </div>
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-4 sm:p-5 border border-gray-200 dark:border-gray-800 flex flex-col justify-between">
            <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Total Omzet</span>
            <span class="text-lg sm:text-2xl font-semibold text-gray-900 dark:text-white block mt-1.5 tabular-nums">
                Rp {{ number_format($transactionSummary['revenue'], 0, ',', '.') }}
            </span>
            <div class="mt-3 text-[11px] text-gray-500 dark:text-gray-400 border-t border-gray-100 dark:border-gray-800 pt-2.5">
                Akumulasi nilai transaksi
            </div>
        </div>
        <div class="bg-brand-50/40 dark:bg-brand-500/10 rounded-2xl p-4 sm:p-5 border border-brand-200 dark:border-brand-500/40 flex flex-col justify-between">
            <span class="text-xs font-medium text-brand-700 dark:text-brand-300">Total Laba Kotor</span>
            <span class="text-lg sm:text-2xl font-semibold text-gray-900 dark:text-white block mt-1.5 tabular-nums">
                Rp {{ number_format($transactionSummary['profit'], 0, ',', '.') }}
            </span>
            <div class="mt-3 text-[11px] text-gray-600 dark:text-gray-300 border-t border-brand-200/60 dark:border-brand-500/20 pt-2.5 flex justify-between tabular-nums">
                <span>Margin</span>
                <span class="font-semibold text-brand-600 dark:text-brand-400">
                    {{ $transactionSummary['revenue'] > 0 ? round(($transactionSummary['profit'] / $transactionSummary['revenue']) * 100, 1) : 0 }}%
                </span>
            </div>
        </div>
    </div>

    <!-- Pencarian & Filter Riwayat Transaksi -->
    <div class="bg-white dark:bg-gray-900 rounded-2xl p-4 sm:p-5 border border-gray-200 dark:border-gray-800 space-y-3">
        <form id="trxFilterForm" action="{{ route('seller.erp') }}" method="GET" class="space-y-3">
            <input type="hidden" name="tab" value="transaksi">
            <div class="flex flex-col lg:flex-row lg:items-end gap-3">
                <div class="flex-1 min-w-0">
                    <label for="trxKeywordInput" class="block text-[11px] font-medium text-gray-600 dark:text-gray-400 mb-1">Cari Transaksi</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 pointer-events-none">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                            </svg>
                        </span>
                        <input type="text" id="trxKeywordInput" name="trx_q" value="{{ $trxFilters['keyword'] }}" maxlength="100"
                               placeholder="Invoice, nama pelanggan, no. HP, kasir, atau nama menu..."
                               class="w-full pl-8 pr-3 py-2 text-xs bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-lg focus:outline-none focus:border-brand-500 font-medium text-gray-800 dark:text-gray-200">
                    </div>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                    <div>
                        <label class="block text-[11px] font-medium text-gray-600 dark:text-gray-400 mb-1">Dari Tanggal</label>
                        <input type="date" id="trxStartInput" name="trx_start" value="{{ $trxFilters['start'] ?? '' }}"
                               class="w-full px-2.5 py-1.5 text-xs bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-lg focus:outline-none focus:border-brand-500 font-medium text-gray-700 dark:text-gray-200">
                    </div>
                    <div>
                        <label class="block text-[11px] font-medium text-gray-600 dark:text-gray-400 mb-1">Sampai Tanggal</label>
                        <input type="date" id="trxEndInput" name="trx_end" value="{{ $trxFilters['end'] ?? '' }}"
                               class="w-full px-2.5 py-1.5 text-xs bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-lg focus:outline-none focus:border-brand-500 font-medium text-gray-700 dark:text-gray-200">
                    </div>
                    <div>
                        <label class="block text-[11px] font-medium text-gray-600 dark:text-gray-400 mb-1">Metode Bayar</label>
                        <select name="trx_method" class="w-full px-2.5 py-1.5 text-xs border border-gray-300 dark:border-gray-700 rounded-lg focus:outline-none focus:border-brand-500 font-medium text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-950">
                            <option value="">Semua Metode</option>
                            <option value="cash" {{ ($trxFilters['method'] ?? '') === 'cash' ? 'selected' : '' }}>Tunai (Cash)</option>
                            <option value="qris" {{ ($trxFilters['method'] ?? '') === 'qris' ? 'selected' : '' }}>QRIS</option>
                            <option value="transfer" {{ ($trxFilters['method'] ?? '') === 'transfer' ? 'selected' : '' }}>Transfer</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-medium text-gray-600 dark:text-gray-400 mb-1">Status Bayar</label>
                        <select name="trx_status" class="w-full px-2.5 py-1.5 text-xs border border-gray-300 dark:border-gray-700 rounded-lg focus:outline-none focus:border-brand-500 font-medium text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-950">
                            <option value="">Semua Status</option>
                            <option value="paid" {{ ($trxFilters['status'] ?? '') === 'paid' ? 'selected' : '' }}>Lunas</option>
                            <option value="pending" {{ ($trxFilters['status'] ?? '') === 'pending' ? 'selected' : '' }}>Pending</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pt-2.5 border-t border-gray-100 dark:border-gray-800">
                <div class="flex flex-wrap items-center gap-1.5 text-[11px]">
                    <span class="text-gray-400 dark:text-gray-500 font-medium mr-1">Periode Cepat:</span>
                    <button type="button" onclick="setTrxPreset('today')" class="px-2.5 py-1 bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-md transition-colors font-medium">Hari Ini</button>
                    <button type="button" onclick="setTrxPreset('last7')" class="px-2.5 py-1 bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-md transition-colors font-medium">7 Hari Terakhir</button>
                    <button type="button" onclick="setTrxPreset('thisMonth')" class="px-2.5 py-1 bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-md transition-colors font-medium">Bulan Ini</button>
                    <button type="button" onclick="setTrxPreset('all')" class="px-2.5 py-1 bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-md transition-colors font-medium">Semua Waktu</button>
                </div>
                <div class="flex items-center gap-2 self-end sm:self-auto">
                    @if($hasTransactionFilter)
                        <a href="{{ route('seller.erp', ['tab' => 'transaksi']) }}" class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-300 text-xs font-medium rounded-lg transition-colors">
                            Reset
                        </a>
                    @endif
                    <button type="submit" class="px-4 py-1.5 bg-brand-500 hover:bg-brand-600 text-white text-xs font-semibold rounded-lg transition-colors">
                        Cari Transaksi
                    </button>
                </div>
            </div>
        </form>

        @if($hasTransactionFilter)
            <div class="flex flex-wrap items-center gap-1.5 text-[11px] text-brand-900 dark:text-brand-200 bg-brand-50/70 dark:bg-brand-500/10 border border-brand-200 dark:border-brand-500/30 rounded-lg px-3 py-2">
                <span class="font-semibold">Filter aktif:</span>
                @if($trxFilters['keyword'] !== '')
                    <span class="px-2 py-0.5 rounded-md bg-white dark:bg-gray-900 border border-brand-100 dark:border-brand-500/30">Kata kunci: &ldquo;{{ $trxFilters['keyword'] }}&rdquo;</span>
                @endif
                @if($trxFilters['start'] || $trxFilters['end'])
                    <span class="px-2 py-0.5 rounded-md bg-white dark:bg-gray-900 border border-brand-100 dark:border-brand-500/30">
                        Tanggal: {{ $trxFilters['start'] ? \Carbon\Carbon::parse($trxFilters['start'])->format('d/m/Y') : 'Awal' }} s/d {{ $trxFilters['end'] ? \Carbon\Carbon::parse($trxFilters['end'])->format('d/m/Y') : 'Sekarang' }}
                    </span>
                @endif
                @if($trxFilters['method'])
                    <span class="px-2 py-0.5 rounded-md bg-white dark:bg-gray-900 border border-brand-100 dark:border-brand-500/30">Metode: {{ ['cash' => 'Tunai', 'qris' => 'QRIS', 'transfer' => 'Transfer'][$trxFilters['method']] }}</span>
                @endif
                @if($trxFilters['status'])
                    <span class="px-2 py-0.5 rounded-md bg-white dark:bg-gray-900 border border-brand-100 dark:border-brand-500/30">Status: {{ $trxFilters['status'] === 'paid' ? 'Lunas' : 'Pending' }}</span>
                @endif
                <span class="text-brand-700 dark:text-brand-300 sm:ml-auto">Ditemukan <strong>{{ number_format($transactionSummary['count'], 0, ',', '.') }}</strong> transaksi</span>
            </div>
        @endif
    </div>

    <!-- Tabel Semua Riwayat Transaksi -->
    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-800 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h3 class="font-semibold text-gray-900 dark:text-white text-sm">Semua Riwayat Transaksi</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400">Menampilkan seluruh transaksi kasir, diurutkan dari yang terbaru.</p>
            </div>
            <span class="text-xs text-gray-500 dark:text-gray-400 tabular-nums self-start sm:self-auto bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 px-2.5 py-1 rounded-lg">
                @if($transactions->total() > 0)
                    Menampilkan {{ $transactions->firstItem() }}&ndash;{{ $transactions->lastItem() }} dari {{ number_format($transactions->total(), 0, ',', '.') }} transaksi
                @else
                    0 transaksi
                @endif
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-gray-600 dark:text-gray-300 whitespace-nowrap">
                <thead class="bg-gray-50 dark:bg-gray-800/60 text-gray-500 dark:text-gray-400 font-medium uppercase text-[11px] tracking-wider border-b border-gray-200 dark:border-gray-800">
                    <tr>
                        <th class="py-3 px-4">Waktu (WIB)</th>
                        <th class="py-3 px-4">Invoice</th>
                        <th class="py-3 px-4">Pelanggan</th>
                        <th class="py-3 px-4 hidden lg:table-cell">Kasir</th>
                        <th class="py-3 px-4">Metode</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Total</th>
                        <th class="py-3 px-4 text-right hidden xl:table-cell">Laba Kotor</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse($transactions as $tx)
                        @php
                            $methodLabel = ['cash' => 'Tunai', 'qris' => 'QRIS', 'transfer' => 'Transfer'][$tx->payment_method] ?? strtoupper($tx->payment_method);
                            $methodClass = ['cash' => 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-400', 'qris' => 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-400', 'transfer' => 'bg-blue-light-50 text-blue-light-700 dark:bg-blue-light-500/15 dark:text-blue-light-400'][$tx->payment_method] ?? 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300';
                            $detail = [
                                'invoice' => $tx->invoice_code,
                                'created_at' => $tx->created_at->format('d/m/Y H:i'),
                                'cashier' => $tx->cashier_name ?: 'Toko',
                                'customer' => $tx->customer?->name ?? 'Pelanggan Umum',
                                'phone' => $tx->customer?->phone_local,
                                'method' => $methodLabel,
                                'status' => $tx->payment_status === 'paid' ? 'Lunas' : ucfirst($tx->payment_status),
                                'claim' => $tx->claim_status === 'claimed' ? 'Poin sudah diklaim' : 'Belum diklaim',
                                'points' => (int) $tx->potential_points,
                                'total' => (float) $tx->total_amount,
                                'cost' => (float) $tx->total_cost,
                                'profit' => (float) $tx->gross_profit,
                                'shift' => $tx->cashShift ? '#'.$tx->cashShift->id.($tx->cashShift->closed_at ? ' · ditutup '.$tx->cashShift->closed_at->format('d/m H:i') : ' · aktif') : '-',
                                'receipt_url' => route('seller.pos.receipt', $tx->id),
                                'items' => $tx->items->map(fn ($item) => [
                                    'name' => $item->product_name,
                                    'qty' => (int) $item->quantity,
                                    'price' => (float) $item->unit_price,
                                    'subtotal' => (float) $item->subtotal,
                                    'variant' => collect([$item->ice_level, $item->sugar_level, $item->topping ? 'Topping '.$item->topping : null])->filter()->implode(' · '),
                                    'notes' => $item->notes,
                                ])->values()->all(),
                            ];
                        @endphp
                        <tr class="hover:bg-gray-50/70 dark:hover:bg-white/[0.02] transition-colors">
                            <td class="py-3 px-4 text-gray-500 dark:text-gray-400 tabular-nums">{{ $tx->created_at->format('d/m/Y H:i') }}</td>
                            <td class="py-3 px-4">
                                <span class="block font-mono font-semibold text-gray-800 dark:text-gray-200 text-[11px]">{{ $tx->invoice_code }}</span>
                                <span class="block text-[10px] text-gray-400 dark:text-gray-500">{{ $tx->items->count() }} item</span>
                            </td>
                            <td class="py-3 px-4">
                                @if($tx->customer)
                                    <span class="block font-medium text-gray-900 dark:text-white">{{ $tx->customer->name }}</span>
                                    <span class="block text-[10px] text-gray-400 dark:text-gray-500 tabular-nums">{{ $tx->customer->phone_local }}</span>
                                @else
                                    <span class="text-gray-400 dark:text-gray-500">Pelanggan Umum</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-gray-700 dark:text-gray-300 hidden lg:table-cell">{{ $tx->cashier_name ?: 'Toko' }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $methodClass }}">{{ $methodLabel }}</span>
                            </td>
                            <td class="py-3 px-4">
                                @if($tx->payment_status === 'paid')
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-400">Lunas</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-400">{{ ucfirst($tx->payment_status) }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right font-semibold text-gray-900 dark:text-white tabular-nums">Rp {{ number_format($tx->total_amount, 0, ',', '.') }}</td>
                            <td class="py-3 px-4 text-right font-semibold text-success-600 dark:text-success-400 tabular-nums hidden xl:table-cell">Rp {{ number_format($tx->gross_profit, 0, ',', '.') }}</td>
                            <td class="py-3 px-4 text-center">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" data-transaction="{{ json_encode($detail) }}" onclick="openTransactionDetail(this)"
                                            class="px-2.5 py-1 text-[11px] font-medium text-gray-700 dark:text-gray-200 bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 rounded-md transition-colors">
                                        Detail
                                    </button>
                                    <a href="{{ route('seller.pos.receipt', $tx->id) }}" target="_blank"
                                       class="px-2.5 py-1 text-[11px] font-medium text-brand-700 dark:text-brand-300 bg-brand-50 dark:bg-brand-500/15 hover:bg-brand-100 dark:hover:bg-brand-500/25 rounded-md transition-colors">
                                        Struk
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-10 text-center text-gray-400 dark:text-gray-500">
                                <p class="text-xs">{{ $hasTransactionFilter ? 'Tidak ada transaksi yang cocok dengan pencarian atau filter.' : 'Belum ada transaksi penjualan.' }}</p>
                                @if($hasTransactionFilter)
                                    <a href="{{ route('seller.erp', ['tab' => 'transaksi']) }}" class="inline-block mt-2 text-xs font-medium text-brand-600 dark:text-brand-400 hover:underline">Reset filter</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($transactions->hasPages())
            <div class="px-5 py-3 border-t border-gray-200 dark:border-gray-800">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
    @endif
</div>

<!-- Modal Detail Transaksi -->
<div id="modalTransactionDetail" class="fixed inset-0 bg-gray-950/60 backdrop-blur-xs z-50 hidden flex items-end sm:items-center justify-center p-0 sm:p-4">
    <div class="bg-white dark:bg-gray-900 rounded-t-2xl sm:rounded-2xl max-w-2xl w-full p-5 sm:p-6 shadow-xl border border-gray-200 dark:border-gray-800 space-y-4 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-start gap-3 border-b border-gray-200 dark:border-gray-800 pb-3">
            <div>
                <p class="text-[11px] font-medium uppercase tracking-wider text-gray-400 dark:text-gray-500">Detail Transaksi</p>
                <h3 id="trxDetailInvoice" class="text-sm font-semibold text-gray-900 dark:text-white font-mono mt-0.5">-</h3>
                <p id="trxDetailDate" class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">-</p>
            </div>
            <button onclick="closeModal('modalTransactionDetail')" class="text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 font-bold p-1">✕</button>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-xs">
            <div class="bg-gray-50 dark:bg-gray-800/60 border border-gray-200 dark:border-gray-700 rounded-xl p-2.5">
                <span class="block text-[10px] font-medium uppercase tracking-wider text-gray-400 dark:text-gray-500">Pelanggan</span>
                <strong id="trxDetailCustomer" class="block mt-0.5 text-gray-900 dark:text-white text-xs">-</strong>
                <span id="trxDetailPhone" class="block text-[10px] text-gray-500 dark:text-gray-400 tabular-nums"></span>
            </div>
            <div class="bg-gray-50 dark:bg-gray-800/60 border border-gray-200 dark:border-gray-700 rounded-xl p-2.5">
                <span class="block text-[10px] font-medium uppercase tracking-wider text-gray-400 dark:text-gray-500">Kasir</span>
                <strong id="trxDetailCashier" class="block mt-0.5 text-gray-900 dark:text-white text-xs">-</strong>
            </div>
            <div class="bg-gray-50 dark:bg-gray-800/60 border border-gray-200 dark:border-gray-700 rounded-xl p-2.5">
                <span class="block text-[10px] font-medium uppercase tracking-wider text-gray-400 dark:text-gray-500">Metode</span>
                <strong id="trxDetailMethod" class="block mt-0.5 text-gray-900 dark:text-white text-xs">-</strong>
            </div>
            <div class="bg-gray-50 dark:bg-gray-800/60 border border-gray-200 dark:border-gray-700 rounded-xl p-2.5">
                <span class="block text-[10px] font-medium uppercase tracking-wider text-gray-400 dark:text-gray-500">Status</span>
                <strong id="trxDetailStatus" class="block mt-0.5 text-xs">-</strong>
            </div>
        </div>

        <div class="text-xs text-gray-500 dark:text-gray-400 flex flex-wrap gap-x-4 gap-y-1">
            <span>Shift: <strong id="trxDetailShift" class="text-gray-800 dark:text-gray-200">-</strong></span>
            <span>Poin: <strong id="trxDetailPoints" class="text-gray-800 dark:text-gray-200">0</strong></span>
            <span>Klaim: <strong id="trxDetailClaim" class="text-gray-800 dark:text-gray-200">-</strong></span>
        </div>

        <div class="border border-gray-200 dark:border-gray-800 rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs whitespace-nowrap">
                    <thead class="bg-gray-50 dark:bg-gray-800/60 text-gray-500 dark:text-gray-400 font-medium uppercase text-[10px] tracking-wider border-b border-gray-200 dark:border-gray-800">
                        <tr>
                            <th class="py-2 px-3">Menu</th>
                            <th class="py-2 px-3">Varian / Catatan</th>
                            <th class="py-2 px-3 text-center">Qty</th>
                            <th class="py-2 px-3 text-right">Harga</th>
                            <th class="py-2 px-3 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody id="trxDetailItems" class="divide-y divide-gray-200 dark:divide-gray-800"></tbody>
                </table>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-2.5 text-xs">
            <div class="bg-gray-50 dark:bg-gray-800/60 border border-gray-200 dark:border-gray-700 rounded-xl p-2.5">
                <span class="block text-[10px] font-medium uppercase tracking-wider text-gray-400 dark:text-gray-500">Total</span>
                <strong id="trxDetailTotal" class="block mt-0.5 text-gray-900 dark:text-white tabular-nums">Rp 0</strong>
            </div>
            <div class="bg-gray-50 dark:bg-gray-800/60 border border-gray-200 dark:border-gray-700 rounded-xl p-2.5">
                <span class="block text-[10px] font-medium uppercase tracking-wider text-gray-400 dark:text-gray-500">HPP</span>
                <strong id="trxDetailCost" class="block mt-0.5 text-gray-700 dark:text-gray-300 tabular-nums">Rp 0</strong>
            </div>
            <div class="bg-success-50 dark:bg-success-500/10 border border-success-200 dark:border-success-500/30 rounded-xl p-2.5">
                <span class="block text-[10px] font-medium uppercase tracking-wider text-success-600 dark:text-success-400">Laba Kotor</span>
                <strong id="trxDetailProfit" class="block mt-0.5 text-success-700 dark:text-success-300 tabular-nums">Rp 0</strong>
            </div>
        </div>

        <div class="flex gap-2 pt-1">
            <a id="trxDetailReceipt" href="#" target="_blank" class="flex-1 text-center py-2.5 bg-brand-500 hover:bg-brand-600 text-white text-xs font-semibold rounded-lg transition-colors">Cetak Struk</a>
            <button type="button" onclick="closeModal('modalTransactionDetail')" class="flex-1 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-medium rounded-lg transition-colors">Tutup</button>
        </div>
    </div>
</div>

<!-- Modal Catat Arus Kas -->
<div id="modalCashFlow" class="fixed inset-0 bg-gray-950/60 backdrop-blur-xs z-50 hidden flex items-end sm:items-center justify-center p-0 sm:p-4">
    <div class="bg-white dark:bg-gray-900 rounded-t-2xl sm:rounded-2xl max-w-md w-full p-5 sm:p-6 shadow-xl border border-gray-200 dark:border-gray-800 space-y-3.5 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center border-b border-gray-200 dark:border-gray-800 pb-3">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Catat Pengeluaran / Kas Masuk</h3>
            <button onclick="closeModal('modalCashFlow')" class="text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 font-bold p-1">✕</button>
        </div>
        <form action="{{ route('seller.erp.cashflow') }}" method="POST" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Jenis Arus Kas *</label>
                <div class="grid grid-cols-2 gap-2">
                    <label class="cursor-pointer">
                        <input type="radio" name="type" value="out" checked class="peer sr-only">
                        <div class="p-2 text-center rounded-lg border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 peer-checked:border-error-500 peer-checked:bg-error-50 dark:peer-checked:bg-error-500/15 peer-checked:text-error-700 dark:peer-checked:text-error-400 font-medium">
                            Kas Keluar (Beban)
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="type" value="in" class="peer sr-only">
                        <div class="p-2 text-center rounded-lg border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 peer-checked:border-success-500 peer-checked:bg-success-50 dark:peer-checked:bg-success-500/15 peer-checked:text-success-700 dark:peer-checked:text-success-400 font-medium">
                            Kas Masuk (Lainnya)
                        </div>
                    </label>
                </div>
            </div>

            <div>
                <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Kategori Pengeluaran *</label>
                <select name="category" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-lg focus:outline-none focus:border-brand-500 bg-white dark:bg-gray-950 text-gray-900 dark:text-white">
                    <option value="operational">Operasional Harian (Es Batu, Galon, Plastik)</option>
                    <option value="electricity">Listrik &amp; Gas</option>
                    <option value="rent">Sewa Tempat / Gerobak</option>
                    <option value="salary">Gaji Karyawan / Uang Makan</option>
                    <option value="other">Lain-lain</option>
                </select>
            </div>

            <div>
                <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Nominal (Rp) *</label>
                <input type="number" name="amount" required placeholder="Contoh: 35000"
                       class="w-full px-3 py-2 bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-lg text-gray-900 dark:text-white focus:outline-none focus:border-brand-500 font-semibold">
            </div>

            <div>
                <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Keterangan Pengeluaran *</label>
                <input type="text" name="description" required placeholder="Contoh: Beli 2 balok es batu kristal"
                       class="w-full px-3 py-2 bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-lg text-gray-900 dark:text-white focus:outline-none focus:border-brand-500">
            </div>

            <div>
                <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Tanggal Transaksi *</label>
                <input type="date" name="transaction_date" value="{{ date('Y-m-d') }}" required
                       class="w-full px-3 py-2 bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-lg text-gray-900 dark:text-white focus:outline-none focus:border-brand-500">
            </div>

            <div class="pt-2 flex gap-2">
                <button type="button" onclick="closeModal('modalCashFlow')" class="flex-1 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium rounded-lg">Batal</button>
                <button type="submit" class="flex-1 py-2.5 bg-brand-500 hover:bg-brand-600 text-white font-semibold rounded-lg">Simpan Catatan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Arus Kas -->
<div id="modalEditCashFlow" class="fixed inset-0 bg-gray-950/60 backdrop-blur-xs z-50 hidden flex items-end sm:items-center justify-center p-0 sm:p-4">
    <div class="bg-white dark:bg-gray-900 rounded-t-2xl sm:rounded-2xl max-w-md w-full p-5 sm:p-6 shadow-xl border border-gray-200 dark:border-gray-800 space-y-3.5 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center border-b border-gray-200 dark:border-gray-800 pb-3">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Edit Catatan Arus Kas</h3>
            <button onclick="closeModal('modalEditCashFlow')" class="text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 font-bold p-1">✕</button>
        </div>
        <form id="formEditCashFlow" action="" method="POST" class="space-y-3 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Jenis Arus Kas *</label>
                <div class="grid grid-cols-2 gap-2">
                    <label class="cursor-pointer">
                        <input type="radio" name="type" value="out" id="editCashFlowTypeOut" class="peer sr-only">
                        <div class="p-2 text-center rounded-lg border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 peer-checked:border-error-500 peer-checked:bg-error-50 dark:peer-checked:bg-error-500/15 peer-checked:text-error-700 dark:peer-checked:text-error-400 font-medium">
                            Kas Keluar (Beban)
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="type" value="in" id="editCashFlowTypeIn" class="peer sr-only">
                        <div class="p-2 text-center rounded-lg border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 peer-checked:border-success-500 peer-checked:bg-success-50 dark:peer-checked:bg-success-500/15 peer-checked:text-success-700 dark:peer-checked:text-success-400 font-medium">
                            Kas Masuk
                        </div>
                    </label>
                </div>
            </div>

            <div>
                <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Kategori *</label>
                <select name="category" id="editCashFlowCategory" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-lg focus:outline-none focus:border-brand-500 bg-white dark:bg-gray-950 text-gray-900 dark:text-white">
                    <option value="operational">Operasional Harian (Es Batu, Galon, Plastik)</option>
                    <option value="electricity">Listrik &amp; Gas</option>
                    <option value="rent">Sewa Tempat / Gerobak</option>
                    <option value="salary">Gaji Karyawan / Uang Makan</option>
                    <option value="restock">Kulakan / Bahan</option>
                    <option value="sales">Penjualan</option>
                    <option value="other">Lain-lain</option>
                </select>
            </div>

            <div>
                <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Nominal (Rp) *</label>
                <input type="number" name="amount" id="editCashFlowAmount" required
                       class="w-full px-3 py-2 bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-lg text-gray-900 dark:text-white focus:outline-none focus:border-brand-500 font-semibold">
            </div>

            <div>
                <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Keterangan *</label>
                <input type="text" name="description" id="editCashFlowDescription" required
                       class="w-full px-3 py-2 bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-lg text-gray-900 dark:text-white focus:outline-none focus:border-brand-500">
            </div>

            <div>
                <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Tanggal Transaksi *</label>
                <input type="date" name="transaction_date" id="editCashFlowDate" required
                       class="w-full px-3 py-2 bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-lg text-gray-900 dark:text-white focus:outline-none focus:border-brand-500">
            </div>

            <div class="pt-2 flex gap-2">
                <button type="button" onclick="closeModal('modalEditCashFlow')" class="flex-1 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium rounded-lg">Batal</button>
                <button type="submit" class="flex-1 py-2.5 bg-brand-500 hover:bg-brand-600 text-white font-semibold rounded-lg">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }
    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }
    function openEditCashFlowModal(data) {
        document.getElementById('formEditCashFlow').action = '/seller/erp/cashflow/' + data.id;
        if (data.type === 'in') {
            document.getElementById('editCashFlowTypeIn').checked = true;
        } else {
            document.getElementById('editCashFlowTypeOut').checked = true;
        }
        document.getElementById('editCashFlowCategory').value = data.category;
        document.getElementById('editCashFlowAmount').value = data.amount;
        document.getElementById('editCashFlowDescription').value = data.description;
        document.getElementById('editCashFlowDate').value = data.transaction_date ? data.transaction_date.substring(0, 10) : '';
        openModal('modalEditCashFlow');
    }

    function setPreset(preset) {
        const today = new Date();
        const formatDate = (date) => {
            const y = date.getFullYear();
            const m = String(date.getMonth() + 1).padStart(2, '0');
            const d = String(date.getDate()).padStart(2, '0');
            return `${y}-${m}-${d}`;
        };

        const startInput = document.getElementById('inputStartDate');
        const endInput = document.getElementById('inputEndDate');

        if (preset === 'today') {
            const todayStr = formatDate(today);
            startInput.value = todayStr;
            endInput.value = todayStr;
        } else if (preset === 'last7') {
            const past7 = new Date();
            past7.setDate(today.getDate() - 6);
            startInput.value = formatDate(past7);
            endInput.value = formatDate(today);
        } else if (preset === 'thisMonth') {
            const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
            startInput.value = formatDate(firstDay);
            endInput.value = formatDate(today);
        } else if (preset === 'lastMonth') {
            const firstDay = new Date(today.getFullYear(), today.getMonth() - 1, 1);
            const lastDay = new Date(today.getFullYear(), today.getMonth(), 0);
            startInput.value = formatDate(firstDay);
            endInput.value = formatDate(lastDay);
        } else if (preset === 'all') {
            startInput.value = '';
            endInput.value = '';
        }

        document.getElementById('filterForm').submit();
    }

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function formatRupiah(value) {
        const number = Number(value) || 0;
        return 'Rp ' + Math.round(number).toLocaleString('id-ID');
    }

    function openTransactionDetail(button) {
        let data;
        try {
            data = JSON.parse(button.getAttribute('data-transaction') || '{}');
        } catch (error) {
            return;
        }

        document.getElementById('trxDetailInvoice').textContent = data.invoice || '-';
        document.getElementById('trxDetailDate').textContent = data.created_at || '-';
        document.getElementById('trxDetailCustomer').textContent = data.customer || 'Pelanggan Umum';
        document.getElementById('trxDetailPhone').textContent = data.phone || '';
        document.getElementById('trxDetailCashier').textContent = data.cashier || 'Toko';
        document.getElementById('trxDetailMethod').textContent = data.method || '-';

        const statusEl = document.getElementById('trxDetailStatus');
        statusEl.textContent = data.status || '-';
        statusEl.className = 'block mt-0.5 text-xs ' + (data.status === 'Lunas' ? 'text-success-600 dark:text-success-400' : 'text-warning-600 dark:text-warning-400');

        document.getElementById('trxDetailShift').textContent = data.shift || '-';
        document.getElementById('trxDetailPoints').textContent = String(Number(data.points) || 0);
        document.getElementById('trxDetailClaim').textContent = data.claim || '-';
        document.getElementById('trxDetailTotal').textContent = formatRupiah(data.total);
        document.getElementById('trxDetailCost').textContent = formatRupiah(data.cost);
        document.getElementById('trxDetailProfit').textContent = formatRupiah(data.profit);
        document.getElementById('trxDetailReceipt').href = data.receipt_url || '#';

        const tbody = document.getElementById('trxDetailItems');
        const items = Array.isArray(data.items) ? data.items : [];
        if (items.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" class="py-4 px-3 text-center text-gray-400 dark:text-gray-500">Tidak ada item.</td></tr>';
        } else {
            tbody.innerHTML = items.map((item) => {
                const variantParts = [];
                if (item.variant) variantParts.push(item.variant);
                if (item.notes) variantParts.push('Catatan: ' + item.notes);
                const variant = variantParts.length ? variantParts.join(' · ') : '-';
                return `
                    <tr>
                        <td class="py-2 px-3 font-medium text-gray-900 dark:text-white">${escapeHtml(item.name || '-')}</td>
                        <td class="py-2 px-3 text-gray-500 dark:text-gray-400 text-[11px] whitespace-normal">${escapeHtml(variant)}</td>
                        <td class="py-2 px-3 text-center text-gray-700 dark:text-gray-300 tabular-nums">${Number(item.qty) || 0}</td>
                        <td class="py-2 px-3 text-right text-gray-700 dark:text-gray-300 tabular-nums">${escapeHtml(formatRupiah(item.price))}</td>
                        <td class="py-2 px-3 text-right font-semibold text-gray-900 dark:text-white tabular-nums">${escapeHtml(formatRupiah(item.subtotal))}</td>
                    </tr>
                `;
            }).join('');
        }

        openModal('modalTransactionDetail');
    }

    function setTrxPreset(preset) {
        const today = new Date();
        const formatDate = (date) => {
            const y = date.getFullYear();
            const m = String(date.getMonth() + 1).padStart(2, '0');
            const d = String(date.getDate()).padStart(2, '0');
            return `${y}-${m}-${d}`;
        };

        const startInput = document.getElementById('trxStartInput');
        const endInput = document.getElementById('trxEndInput');

        if (preset === 'today') {
            const todayStr = formatDate(today);
            startInput.value = todayStr;
            endInput.value = todayStr;
        } else if (preset === 'last7') {
            const past7 = new Date();
            past7.setDate(today.getDate() - 6);
            startInput.value = formatDate(past7);
            endInput.value = formatDate(today);
        } else if (preset === 'thisMonth') {
            const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
            startInput.value = formatDate(firstDay);
            endInput.value = formatDate(today);
        } else if (preset === 'all') {
            startInput.value = '';
            endInput.value = '';
        }

        document.getElementById('trxFilterForm').submit();
    }
</script>
@endpush
@endsection
