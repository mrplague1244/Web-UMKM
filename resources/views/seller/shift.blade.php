@extends('layouts.seller')

@section('title', 'Kas & Tutup Kas')

@section('content')
@php
    $rp = fn ($value) => 'Rp '.number_format((float) $value, 0, ',', '.');
    $differenceTextClass = fn ($value) => abs((float) $value) < 0.01
        ? 'text-success-600 dark:text-success-400'
        : ((float) $value > 0 ? 'text-blue-light-600 dark:text-blue-light-400' : 'text-error-600 dark:text-error-400');
@endphp

<div class="space-y-5">
    <!-- Judul Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
            <h1 class="text-lg sm:text-xl font-semibold text-gray-900 dark:text-white tracking-tight">Kas &amp; Tutup Kas</h1>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                Buka kas di awal shift, catat kas keluar, lalu tutup kas dengan mencocokkan uang fisik di laci.
            </p>
        </div>
        <div class="inline-flex items-center gap-2 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-lg px-3 py-1.5 text-xs text-gray-600 dark:text-gray-300">
            <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span class="tabular-nums">{{ now()->format('d/m/Y') }}</span>
            <span class="text-gray-300 dark:text-gray-700">&middot;</span>
            <span class="font-medium text-gray-900 dark:text-white">{{ auth()->user()->name }}</span>
        </div>
    </div>

    @if($activeShift)
        <!-- SHIFT AKTIF -->
        <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl overflow-hidden">
            <div class="px-5 py-3.5 border-b border-gray-200 dark:border-gray-800 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-400">
                        Shift Aktif
                    </span>
                    <span class="text-xs text-gray-500 dark:text-gray-400 truncate">
                        Dibuka {{ $activeShift->opened_at->format('d/m/Y H:i') }} &middot; {{ $activeShift->cashier_name }}
                    </span>
                </div>
                <a href="{{ route('seller.shift.print', $activeShift) }}" target="_blank"
                   class="text-xs font-medium text-brand-600 dark:text-brand-400 hover:underline flex-shrink-0">
                    Pratinjau laporan
                </a>
            </div>

            <!-- Ringkasan Angka -->
            <div class="grid grid-cols-2 lg:grid-cols-4 divide-x divide-y lg:divide-y-0 divide-gray-200 dark:divide-gray-800">
                <div class="p-4 sm:p-5">
                    <p class="text-[11px] font-medium uppercase tracking-wider text-gray-400 dark:text-gray-500">Kas Awal</p>
                    <p class="mt-1.5 text-base sm:text-lg font-semibold text-gray-900 dark:text-white tabular-nums">{{ $rp($activeShift->opening_cash) }}</p>
                </div>
                <div class="p-4 sm:p-5">
                    <p class="text-[11px] font-medium uppercase tracking-wider text-gray-400 dark:text-gray-500">Penjualan Tunai</p>
                    <p class="mt-1.5 text-base sm:text-lg font-semibold text-gray-900 dark:text-white tabular-nums">{{ $rp($activeSummary['cash_sales']) }}</p>
                </div>
                <div class="p-4 sm:p-5">
                    <p class="text-[11px] font-medium uppercase tracking-wider text-gray-400 dark:text-gray-500">Kas Keluar</p>
                    <p class="mt-1.5 text-base sm:text-lg font-semibold text-error-600 dark:text-error-400 tabular-nums">- {{ $rp($activeSummary['cash_out']) }}</p>
                </div>
                <div class="p-4 sm:p-5 bg-brand-50/60 dark:bg-brand-500/10">
                    <p class="text-[11px] font-medium uppercase tracking-wider text-brand-600 dark:text-brand-400">Kas Seharusnya</p>
                    <p class="mt-1.5 text-base sm:text-lg font-semibold text-gray-900 dark:text-white tabular-nums">{{ $rp($activeSummary['expected_cash']) }}</p>
                </div>
            </div>

            <div class="px-5 py-3 border-t border-gray-200 dark:border-gray-800 flex flex-wrap items-center gap-x-5 gap-y-1 text-xs text-gray-500 dark:text-gray-400">
                <span>QRIS: <span class="font-semibold text-gray-800 dark:text-gray-200 tabular-nums">{{ $rp($activeSummary['qris_sales']) }}</span></span>
                <span>Transfer: <span class="font-semibold text-gray-800 dark:text-gray-200 tabular-nums">{{ $rp($activeSummary['transfer_sales']) }}</span></span>
                <span>Total penjualan: <span class="font-semibold text-gray-800 dark:text-gray-200 tabular-nums">{{ $rp($activeSummary['total_sales']) }}</span></span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 items-start">
            <!-- Form Tutup Kas -->
            <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-5">
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-lg bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-semibold text-gray-900 dark:text-white">Tutup Kas</h2>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Hitung uang tunai di laci, lalu masukkan jumlah fisiknya.</p>
                    </div>
                </div>

                <form action="{{ route('seller.shift.close', $activeShift) }}" method="POST" class="mt-4 space-y-3">
                    @csrf

                    <div class="bg-gray-50 dark:bg-gray-800/60 border border-gray-200 dark:border-gray-700 rounded-lg px-3.5 py-2.5 flex items-center justify-between text-xs">
                        <span class="text-gray-500 dark:text-gray-400">Kas seharusnya</span>
                        <span class="font-semibold text-gray-900 dark:text-white tabular-nums">{{ $rp($activeSummary['expected_cash']) }}</span>
                    </div>

                    <div>
                        <label for="countedCashInput" class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Kas Fisik di Laci (Rp) *</label>
                        <input type="number" id="countedCashInput" name="counted_cash" min="0" step="100"
                               value="{{ old('counted_cash') }}" required autocomplete="off"
                               placeholder="0"
                               class="w-full px-3 py-2 bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-lg text-sm font-semibold text-gray-900 dark:text-white tabular-nums focus:outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-500/15">
                    </div>

                    <div class="flex items-center justify-between bg-gray-50 dark:bg-gray-800/60 border border-gray-200 dark:border-gray-700 rounded-lg px-3.5 py-2.5">
                        <span class="text-xs text-gray-500 dark:text-gray-400">Selisih</span>
                        <span id="differencePreview" class="text-sm font-semibold tabular-nums text-gray-400">—</span>
                    </div>

                    <div id="differenceHint" class="hidden bg-warning-50 dark:bg-warning-500/10 border border-warning-200 dark:border-warning-500/30 text-warning-800 dark:text-warning-300 rounded-lg px-3.5 py-2 text-xs">
                        Ada selisih kas. Wajib isi catatan penyebabnya di bawah.
                    </div>

                    <div>
                        <label for="closingNotes" class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Catatan (wajib jika ada selisih)</label>
                        <textarea id="closingNotes" name="closing_notes" rows="2" maxlength="500"
                                  placeholder="Contoh: uang kembalian kurang, beli es batu, dll."
                                  class="w-full px-3 py-2 bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-lg text-xs text-gray-900 dark:text-white focus:outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-500/15">{{ old('closing_notes') }}</textarea>
                    </div>

                    <button type="submit"
                            onclick="return confirm('Tutup kas sekarang? Transaksi baru tidak bisa dibuat sampai kas dibuka lagi.')"
                            class="w-full py-2.5 bg-brand-500 hover:bg-brand-600 text-white text-xs font-semibold rounded-lg transition-colors">
                        Tutup Kas &amp; Cetak Laporan
                    </button>
                </form>
            </div>

            <!-- Kas Keluar -->
            <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-5">
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-lg bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-400 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4m8-8v16"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-semibold text-gray-900 dark:text-white">Catat Kas Keluar</h2>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Uang laci yang dipakai untuk kebutuhan mendadak (es batu, gas, dll).</p>
                    </div>
                </div>

                <form action="{{ route('seller.shift.cash-out', $activeShift) }}" method="POST" class="mt-4 space-y-3">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                        <div class="sm:col-span-1">
                            <label for="cashOutAmount" class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Jumlah (Rp) *</label>
                            <input type="number" id="cashOutAmount" name="amount" min="1" step="100" required
                                   class="w-full px-3 py-2 bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-lg text-xs font-semibold text-gray-900 dark:text-white tabular-nums focus:outline-none focus:border-brand-500">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="cashOutDescription" class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Keterangan *</label>
                            <input type="text" id="cashOutDescription" name="description" maxlength="255" required
                                   placeholder="Contoh: beli 2 balok es batu"
                                   class="w-full px-3 py-2 bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-lg text-xs text-gray-900 dark:text-white focus:outline-none focus:border-brand-500">
                        </div>
                    </div>
                    <button type="submit" class="w-full py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 text-gray-800 dark:text-gray-200 border border-gray-200 dark:border-gray-700 text-xs font-semibold rounded-lg transition-colors">
                        Simpan Kas Keluar
                    </button>
                </form>

                @if($shiftCashFlows->isNotEmpty())
                    <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-800">
                        <p class="text-[11px] font-medium uppercase tracking-wider text-gray-400 dark:text-gray-500 mb-2">Kas keluar terakhir</p>
                        <ul class="space-y-1.5">
                            @foreach($shiftCashFlows as $flow)
                                <li class="flex items-center justify-between gap-3 text-xs">
                                    <span class="text-gray-600 dark:text-gray-300 truncate">{{ $flow->description }}</span>
                                    <span class="font-semibold text-error-600 dark:text-error-400 tabular-nums flex-shrink-0">- {{ $rp($flow->amount) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>

        <!-- Transaksi Selama Shift -->
        <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl overflow-hidden">
            <div class="px-5 py-3.5 border-b border-gray-200 dark:border-gray-800 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-gray-900 dark:text-white">Transaksi Terakhir di Shift Ini</h2>
                <span class="text-xs text-gray-400 dark:text-gray-500">{{ $shiftTransactions->count() }} terakhir</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-gray-50 dark:bg-gray-800/60 text-[11px] uppercase tracking-wider text-gray-500 dark:text-gray-400">
                        <tr>
                            <th class="py-2.5 px-5 font-medium">Waktu</th>
                            <th class="py-2.5 px-4 font-medium">Invoice</th>
                            <th class="py-2.5 px-4 font-medium">Metode</th>
                            <th class="py-2.5 px-4 font-medium">Status</th>
                            <th class="py-2.5 px-5 font-medium text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                        @forelse($shiftTransactions as $transaction)
                            <tr class="hover:bg-gray-50/70 dark:hover:bg-white/[0.02]">
                                <td class="py-3 px-5 text-gray-500 dark:text-gray-400 tabular-nums whitespace-nowrap">{{ $transaction->created_at->format('H:i') }}</td>
                                <td class="py-3 px-4 font-medium text-gray-900 dark:text-white whitespace-nowrap">{{ $transaction->invoice_code }}</td>
                                <td class="py-3 px-4 uppercase text-gray-600 dark:text-gray-300">{{ $transaction->payment_method }}</td>
                                <td class="py-3 px-4">
                                    @if($transaction->payment_status === 'paid')
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-medium bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-400">Lunas</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-medium bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-400">Pending</span>
                                    @endif
                                </td>
                                <td class="py-3 px-5 text-right font-semibold text-gray-900 dark:text-white tabular-nums whitespace-nowrap">{{ $rp($transaction->total_amount) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 px-4 text-center text-gray-400 dark:text-gray-500">Belum ada transaksi pada shift ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <!-- BUKA KAS -->
        <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-5 sm:p-6">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-sm font-semibold text-gray-900 dark:text-white">Buka Kas</h2>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                        Belum ada shift aktif untuk <span class="font-medium text-gray-800 dark:text-gray-200">{{ auth()->user()->name }}</span>.
                        Masukkan jumlah uang tunai yang ada di laci saat ini.
                    </p>
                </div>
            </div>

            <form action="{{ route('seller.shift.open') }}" method="POST" class="mt-5 flex flex-col sm:flex-row sm:items-end gap-3">
                @csrf
                <div class="w-full sm:max-w-xs">
                    <label for="openingCash" class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Kas Awal / Modal Laci (Rp) *</label>
                    <input type="number" id="openingCash" name="opening_cash" min="0" step="100" required
                           value="{{ old('opening_cash', 0) }}"
                           class="w-full px-3 py-2.5 bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-lg text-sm font-semibold text-gray-900 dark:text-white tabular-nums focus:outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-500/15">
                </div>
                <button type="submit" class="px-5 py-2.5 bg-brand-500 hover:bg-brand-600 text-white text-xs font-semibold rounded-lg transition-colors">
                    Buka Kas
                </button>
            </form>

            <p class="mt-3 text-xs text-gray-400 dark:text-gray-500">
                Setelah kas dibuka, seluruh transaksi POS akan otomatis masuk ke rekap shift ini.
            </p>
        </div>
    @endif

    @if($isOwner)
        <!-- REKAP HARIAN OWNER -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
            <div class="lg:col-span-1 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-5">
                <p class="text-[11px] font-medium uppercase tracking-wider text-gray-400 dark:text-gray-500">Rekap Harian</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ now()->format('d/m/Y') }} &middot; semua kasir</p>

                <p class="mt-4 text-2xl font-semibold text-gray-900 dark:text-white tracking-tight tabular-nums">{{ $rp($dailySummary['total_sales']) }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400">Total penjualan lunas hari ini</p>

                <dl class="mt-4 space-y-2 text-xs">
                    <div class="flex justify-between">
                        <dt class="text-gray-500 dark:text-gray-400">Tunai</dt>
                        <dd class="font-medium text-gray-900 dark:text-white tabular-nums">{{ $rp($dailySummary['cash_sales']) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500 dark:text-gray-400">QRIS</dt>
                        <dd class="font-medium text-gray-900 dark:text-white tabular-nums">{{ $rp($dailySummary['qris_sales']) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500 dark:text-gray-400">Transfer</dt>
                        <dd class="font-medium text-gray-900 dark:text-white tabular-nums">{{ $rp($dailySummary['transfer_sales']) }}</dd>
                    </div>
                    <div class="flex justify-between pt-2 border-t border-gray-200 dark:border-gray-800">
                        <dt class="text-gray-500 dark:text-gray-400">Shift hari ini</dt>
                        <dd class="font-medium text-gray-900 dark:text-white">{{ $dailySummary['shift_total'] }} ({{ $dailySummary['shift_open'] }} aktif)</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500 dark:text-gray-400">Selisih kas</dt>
                        <dd class="font-semibold tabular-nums {{ abs((float) $dailySummary['difference']) < 0.01 ? 'text-success-600 dark:text-success-400' : 'text-warning-600 dark:text-warning-400' }}">
                            {{ $rp($dailySummary['difference']) }}
                        </dd>
                    </div>
                </dl>
            </div>

            <div class="lg:col-span-2 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl overflow-hidden">
                <div class="px-5 py-3.5 border-b border-gray-200 dark:border-gray-800 flex items-center justify-between">
                    <h2 class="text-sm font-semibold text-gray-900 dark:text-white">Shift Sedang Terbuka</h2>
                    <span class="text-xs text-gray-400 dark:text-gray-500">{{ $openShifts->count() }} shift</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-gray-50 dark:bg-gray-800/60 text-[11px] uppercase tracking-wider text-gray-500 dark:text-gray-400">
                            <tr>
                                <th class="py-2.5 px-5 font-medium">Kasir</th>
                                <th class="py-2.5 px-4 font-medium">Dibuka</th>
                                <th class="py-2.5 px-4 font-medium text-right">Kas Awal</th>
                                <th class="py-2.5 px-4 font-medium text-right">Kas Seharusnya</th>
                                <th class="py-2.5 px-5 font-medium"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                            @forelse($openShifts as $openShift)
                                @php $openSummary = $openShift->liveSummary(); @endphp
                                <tr class="hover:bg-gray-50/70 dark:hover:bg-white/[0.02]">
                                    <td class="py-3 px-5 font-medium text-gray-900 dark:text-white whitespace-nowrap">{{ $openShift->cashier_name }}</td>
                                    <td class="py-3 px-4 text-gray-500 dark:text-gray-400 tabular-nums whitespace-nowrap">{{ $openShift->opened_at->format('d/m H:i') }}</td>
                                    <td class="py-3 px-4 text-right text-gray-700 dark:text-gray-300 tabular-nums whitespace-nowrap">{{ $rp($openShift->opening_cash) }}</td>
                                    <td class="py-3 px-4 text-right font-semibold text-gray-900 dark:text-white tabular-nums whitespace-nowrap">{{ $rp($openSummary['expected_cash']) }}</td>
                                    <td class="py-3 px-5 text-right whitespace-nowrap">
                                        <a href="{{ route('seller.shift.print', $openShift) }}" target="_blank"
                                           class="font-medium text-brand-600 dark:text-brand-400 hover:underline">Lihat</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-6 px-4 text-center text-gray-400 dark:text-gray-500">Tidak ada shift yang sedang terbuka.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <!-- RIWAYAT TUTUP KAS -->
    <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-800 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-sm font-semibold text-gray-900 dark:text-white">Riwayat Tutup Kas</h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Laporan shift yang sudah ditutup dan selisih kasnya.</p>
            </div>

            <form action="{{ route('seller.shift') }}" method="GET" class="flex flex-wrap items-end gap-2">
                <div>
                    <label for="filterDate" class="block text-[10px] font-medium uppercase tracking-wider text-gray-400 dark:text-gray-500 mb-1">Tanggal tutup</label>
                    <input type="date" id="filterDate" name="date" value="{{ request('date') }}"
                           class="px-2.5 py-1.5 bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-lg text-xs text-gray-700 dark:text-gray-200 focus:outline-none focus:border-brand-500">
                </div>
                @if($isOwner)
                    <div>
                        <label for="filterCashier" class="block text-[10px] font-medium uppercase tracking-wider text-gray-400 dark:text-gray-500 mb-1">Kasir</label>
                        <select id="filterCashier" name="cashier"
                                class="px-2.5 py-1.5 bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-lg text-xs text-gray-700 dark:text-gray-200 focus:outline-none focus:border-brand-500">
                            <option value="">Semua kasir</option>
                            @foreach($cashiers as $cashier)
                                <option value="{{ $cashier->id }}" @selected((string) request('cashier') === (string) $cashier->id)>
                                    {{ $cashier->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <button type="submit" class="px-3.5 py-1.5 bg-brand-500 hover:bg-brand-600 text-white text-xs font-medium rounded-lg transition-colors">
                    Filter
                </button>
                @if(request()->filled('date') || request()->filled('cashier'))
                    <a href="{{ route('seller.shift') }}" class="px-2.5 py-1.5 text-xs font-medium text-gray-500 dark:text-gray-400 hover:text-gray-800 dark:hover:text-white">Reset</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 dark:bg-gray-800/60 text-[11px] uppercase tracking-wider text-gray-500 dark:text-gray-400">
                    <tr>
                        <th class="py-2.5 px-5 font-medium">Ditutup</th>
                        <th class="py-2.5 px-4 font-medium">Kasir</th>
                        <th class="py-2.5 px-4 font-medium text-right">Kas Awal</th>
                        <th class="py-2.5 px-4 font-medium text-right">Tunai</th>
                        <th class="py-2.5 px-4 font-medium text-right">Seharusnya</th>
                        <th class="py-2.5 px-4 font-medium text-right">Fisik</th>
                        <th class="py-2.5 px-4 font-medium text-right">Selisih</th>
                        <th class="py-2.5 px-5 font-medium"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse($shifts as $shift)
                        <tr class="hover:bg-gray-50/70 dark:hover:bg-white/[0.02]">
                            <td class="py-3 px-5 text-gray-500 dark:text-gray-400 tabular-nums whitespace-nowrap">
                                {{ $shift->closed_at?->format('d/m/Y H:i') ?? '-' }}
                            </td>
                            <td class="py-3 px-4 font-medium text-gray-900 dark:text-white whitespace-nowrap">{{ $shift->cashier_name }}</td>
                            <td class="py-3 px-4 text-right text-gray-700 dark:text-gray-300 tabular-nums whitespace-nowrap">{{ $rp($shift->opening_cash) }}</td>
                            <td class="py-3 px-4 text-right text-gray-700 dark:text-gray-300 tabular-nums whitespace-nowrap">{{ $rp($shift->total_cash_sales) }}</td>
                            <td class="py-3 px-4 text-right text-gray-700 dark:text-gray-300 tabular-nums whitespace-nowrap">{{ $rp($shift->expected_cash) }}</td>
                            <td class="py-3 px-4 text-right text-gray-700 dark:text-gray-300 tabular-nums whitespace-nowrap">{{ $rp($shift->counted_cash) }}</td>
                            <td class="py-3 px-4 text-right font-semibold tabular-nums whitespace-nowrap {{ $differenceTextClass($shift->difference) }}">
                                {{ $shift->differenceLabel() }}
                            </td>
                            <td class="py-3 px-5 text-right whitespace-nowrap">
                                <a href="{{ route('seller.shift.print', $shift) }}" target="_blank"
                                   class="font-medium text-brand-600 dark:text-brand-400 hover:underline">Cetak</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 px-4 text-center text-gray-400 dark:text-gray-500">
                                Belum ada shift yang ditutup{{ request()->filled('date') || request()->filled('cashier') ? ' pada filter ini' : '' }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($shifts->hasPages())
            <div class="px-5 py-3 border-t border-gray-200 dark:border-gray-800">
                {{ $shifts->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
@if($activeShift)
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const expected = {{ (float) $activeSummary['expected_cash'] }};
        const input = document.getElementById('countedCashInput');
        const preview = document.getElementById('differencePreview');
        const hint = document.getElementById('differenceHint');
        if (!input || !preview) return;

        const rupiah = (value) => 'Rp ' + Math.round(Math.abs(value)).toLocaleString('id-ID');

        const update = () => {
            if (input.value === '') {
                preview.textContent = '—';
                preview.className = 'text-sm font-semibold tabular-nums text-gray-400';
                if (hint) hint.classList.add('hidden');
                return;
            }

            const diff = Math.round(Number(input.value)) - Math.round(expected);
            preview.textContent = diff === 0 ? 'Pas' : (diff > 0 ? '+ ' : '- ') + rupiah(diff);
            preview.className = 'text-sm font-semibold tabular-nums ' + (diff === 0 ? 'text-success-600 dark:text-success-400' : (diff > 0 ? 'text-blue-light-600 dark:text-blue-light-400' : 'text-error-600 dark:text-error-400'));
            if (hint) hint.classList.toggle('hidden', diff === 0);
        };

        input.addEventListener('input', update);
        update();
    });
</script>
@endif
@endpush
