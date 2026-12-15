@extends('layouts.seller')

@section('title', 'Kas & Tutup Kas')

@section('content')
@php
    $rp = fn ($value) => 'Rp '.number_format((float) $value, 0, ',', '.');
    $differenceTextClass = fn ($value) => abs((float) $value) < 0.01
        ? 'text-emerald-700'
        : ((float) $value > 0 ? 'text-sky-700' : 'text-rose-700');
@endphp

<div class="space-y-5">
    <!-- Judul Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
            <h1 class="text-lg sm:text-xl font-black text-stone-900 tracking-tight">Kas &amp; Tutup Kas</h1>
            <p class="text-xs text-stone-500 mt-0.5">
                Buka kas di awal shift, catat kas keluar, lalu tutup kas dengan mencocokkan uang fisik di laci.
            </p>
        </div>
        <div class="inline-flex items-center space-x-2 bg-white border border-stone-200 rounded-lg px-3 py-1.5 text-xs text-stone-600">
            <svg class="w-3.5 h-3.5 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span>{{ now()->format('d/m/Y') }}</span>
            <span class="text-stone-300">·</span>
            <span class="font-semibold text-stone-800">{{ auth()->user()->name }}</span>
        </div>
    </div>

    @if($activeShift)
        <!-- ============================= -->
        <!-- SHIFT AKTIF -->
        <!-- ============================= -->
        <div class="bg-white border border-stone-200 rounded-xl overflow-hidden">
            <div class="px-4 sm:px-5 py-3.5 border-b border-stone-100 flex items-center justify-between gap-3">
                <div class="flex items-center space-x-2.5 min-w-0">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800">
                        Shift Aktif
                    </span>
                    <span class="text-xs text-stone-500 truncate">
                        Dibuka {{ $activeShift->opened_at->format('d/m/Y H:i') }} · {{ $activeShift->cashier_name }}
                    </span>
                </div>
                <a href="{{ route('seller.shift.print', $activeShift) }}" target="_blank"
                   class="text-xs font-semibold text-stone-600 hover:text-stone-900 flex-shrink-0">
                    Pratinjau laporan
                </a>
            </div>

            <!-- Ringkasan Angka -->
            <div class="grid grid-cols-2 lg:grid-cols-4 divide-x divide-y lg:divide-y-0 divide-stone-100">
                <div class="p-4">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-stone-400">Kas Awal</p>
                    <p class="mt-1 text-sm sm:text-base font-black text-stone-900 tabular-nums">{{ $rp($activeShift->opening_cash) }}</p>
                </div>
                <div class="p-4">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-stone-400">Penjualan Tunai</p>
                    <p class="mt-1 text-sm sm:text-base font-black text-stone-900 tabular-nums">{{ $rp($activeSummary['cash_sales']) }}</p>
                </div>
                <div class="p-4">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-stone-400">Kas Keluar</p>
                    <p class="mt-1 text-sm sm:text-base font-black text-rose-700 tabular-nums">- {{ $rp($activeSummary['cash_out']) }}</p>
                </div>
                <div class="p-4 bg-amber-50/60">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-amber-700">Kas Seharusnya</p>
                    <p class="mt-1 text-sm sm:text-base font-black text-amber-900 tabular-nums">{{ $rp($activeSummary['expected_cash']) }}</p>
                </div>
            </div>

            <div class="px-4 sm:px-5 py-2.5 border-t border-stone-100 flex flex-wrap items-center gap-x-5 gap-y-1 text-[11px] text-stone-500">
                <span>QRIS: <span class="font-semibold text-stone-800 tabular-nums">{{ $rp($activeSummary['qris_sales']) }}</span></span>
                <span>Transfer: <span class="font-semibold text-stone-800 tabular-nums">{{ $rp($activeSummary['transfer_sales']) }}</span></span>
                <span>Total penjualan: <span class="font-semibold text-stone-800 tabular-nums">{{ $rp($activeSummary['total_sales']) }}</span></span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 items-start">
            <!-- Form Tutup Kas -->
            <div class="bg-white border border-stone-200 rounded-xl p-4 sm:p-5">
                <div class="flex items-start space-x-2.5">
                    <div class="w-8 h-8 rounded-lg bg-stone-900 text-amber-400 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-stone-900">Tutup Kas</h2>
                        <p class="text-[11px] text-stone-500 mt-0.5">Hitung uang tunai di laci, lalu masukkan jumlah fisiknya.</p>
                    </div>
                </div>

                <form action="{{ route('seller.shift.close', $activeShift) }}" method="POST" class="mt-4 space-y-3">
                    @csrf

                    <div class="bg-stone-50 border border-stone-200 rounded-lg px-3.5 py-2.5 flex items-center justify-between text-xs">
                        <span class="text-stone-500">Kas seharusnya</span>
                        <span class="font-black text-stone-900 tabular-nums">{{ $rp($activeSummary['expected_cash']) }}</span>
                    </div>

                    <div>
                        <label for="countedCashInput" class="block text-xs font-semibold text-stone-700 mb-1">Kas Fisik di Laci (Rp) *</label>
                        <input type="number" id="countedCashInput" name="counted_cash" min="0" step="100"
                               value="{{ old('counted_cash') }}" required autocomplete="off"
                               placeholder="0"
                               class="w-full px-3 py-2 bg-white border border-stone-300 rounded-lg text-sm font-semibold text-stone-900 tabular-nums focus:outline-none focus:border-amber-700 focus:ring-1 focus:ring-amber-700">
                    </div>

                    <div class="flex items-center justify-between bg-stone-50 border border-stone-200 rounded-lg px-3.5 py-2.5">
                        <span class="text-xs text-stone-500">Selisih</span>
                        <span id="differencePreview" class="text-sm font-black tabular-nums text-stone-400">—</span>
                    </div>

                    <div id="differenceHint" class="hidden bg-amber-50 border border-amber-200 text-amber-900 rounded-lg px-3.5 py-2 text-[11px]">
                        Ada selisih kas. Wajib isi catatan penyebabnya di bawah.
                    </div>

                    <div>
                        <label for="closingNotes" class="block text-xs font-semibold text-stone-700 mb-1">Catatan (wajib jika ada selisih)</label>
                        <textarea id="closingNotes" name="closing_notes" rows="2" maxlength="500"
                                  placeholder="Contoh: uang kembalian kurang, beli es batu, dll."
                                  class="w-full px-3 py-2 bg-white border border-stone-300 rounded-lg text-xs text-stone-900 focus:outline-none focus:border-amber-700 focus:ring-1 focus:ring-amber-700">{{ old('closing_notes') }}</textarea>
                    </div>

                    <button type="submit"
                            onclick="return confirm('Tutup kas sekarang? Transaksi baru tidak bisa dibuat sampai kas dibuka lagi.')"
                            class="w-full py-2.5 bg-stone-900 hover:bg-amber-800 text-white text-xs font-bold rounded-lg transition-colors">
                        Tutup Kas &amp; Cetak Laporan
                    </button>
                </form>
            </div>

            <!-- Kas Keluar -->
            <div class="bg-white border border-stone-200 rounded-xl p-4 sm:p-5">
                <div class="flex items-start space-x-2.5">
                    <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-700 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4m8-8v16"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-stone-900">Catat Kas Keluar</h2>
                        <p class="text-[11px] text-stone-500 mt-0.5">Uang laci yang dipakai untuk kebutuhan mendadak (es batu, gas, dll).</p>
                    </div>
                </div>

                <form action="{{ route('seller.shift.cash-out', $activeShift) }}" method="POST" class="mt-4 space-y-3">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                        <div class="sm:col-span-1">
                            <label for="cashOutAmount" class="block text-xs font-semibold text-stone-700 mb-1">Jumlah (Rp) *</label>
                            <input type="number" id="cashOutAmount" name="amount" min="1" step="100" required
                                   class="w-full px-3 py-2 bg-white border border-stone-300 rounded-lg text-xs font-semibold text-stone-900 tabular-nums focus:outline-none focus:border-amber-700 focus:ring-1 focus:ring-amber-700">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="cashOutDescription" class="block text-xs font-semibold text-stone-700 mb-1">Keterangan *</label>
                            <input type="text" id="cashOutDescription" name="description" maxlength="255" required
                                   placeholder="Contoh: beli 2 balok es batu"
                                   class="w-full px-3 py-2 bg-white border border-stone-300 rounded-lg text-xs text-stone-900 focus:outline-none focus:border-amber-700 focus:ring-1 focus:ring-amber-700">
                        </div>
                    </div>
                    <button type="submit" class="w-full py-2 bg-stone-100 hover:bg-stone-200 text-stone-800 border border-stone-200 text-xs font-bold rounded-lg transition-colors">
                        Simpan Kas Keluar
                    </button>
                </form>

                @if($shiftCashFlows->isNotEmpty())
                    <div class="mt-4 pt-4 border-t border-stone-100">
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-stone-400 mb-2">Kas keluar terakhir</p>
                        <ul class="space-y-1.5">
                            @foreach($shiftCashFlows as $flow)
                                <li class="flex items-center justify-between gap-3 text-[11px]">
                                    <span class="text-stone-600 truncate">{{ $flow->description }}</span>
                                    <span class="font-semibold text-rose-700 tabular-nums flex-shrink-0">- {{ $rp($flow->amount) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>

        <!-- Transaksi Selama Shift -->
        <div class="bg-white border border-stone-200 rounded-xl overflow-hidden">
            <div class="px-4 sm:px-5 py-3 border-b border-stone-100 flex items-center justify-between">
                <h2 class="text-sm font-bold text-stone-900">Transaksi Terakhir di Shift Ini</h2>
                <span class="text-[11px] text-stone-400">{{ $shiftTransactions->count() }} terakhir</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-stone-50 text-[10px] uppercase tracking-wider text-stone-500">
                        <tr>
                            <th class="py-2.5 px-4 font-semibold">Waktu</th>
                            <th class="py-2.5 px-4 font-semibold">Invoice</th>
                            <th class="py-2.5 px-4 font-semibold">Metode</th>
                            <th class="py-2.5 px-4 font-semibold">Status</th>
                            <th class="py-2.5 px-4 font-semibold text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse($shiftTransactions as $transaction)
                            <tr>
                                <td class="py-2.5 px-4 text-stone-500 tabular-nums whitespace-nowrap">{{ $transaction->created_at->format('H:i') }}</td>
                                <td class="py-2.5 px-4 font-semibold text-stone-800 whitespace-nowrap">{{ $transaction->invoice_code }}</td>
                                <td class="py-2.5 px-4 uppercase text-stone-600">{{ $transaction->payment_method }}</td>
                                <td class="py-2.5 px-4">
                                    @if($transaction->payment_status === 'paid')
                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">Lunas</span>
                                    @else
                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">Pending</span>
                                    @endif
                                </td>
                                <td class="py-2.5 px-4 text-right font-semibold text-stone-900 tabular-nums whitespace-nowrap">{{ $rp($transaction->total_amount) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 px-4 text-center text-stone-400">Belum ada transaksi pada shift ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <!-- ============================= -->
        <!-- BUKA KAS -->
        <!-- ============================= -->
        <div class="bg-white border border-stone-200 rounded-xl p-5 sm:p-6">
            <div class="flex items-start space-x-3">
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-stone-900">Buka Kas</h2>
                    <p class="text-xs text-stone-500 mt-0.5">
                        Belum ada shift aktif untuk <span class="font-semibold text-stone-700">{{ auth()->user()->name }}</span>.
                        Masukkan jumlah uang tunai yang ada di laci saat ini.
                    </p>
                </div>
            </div>

            <form action="{{ route('seller.shift.open') }}" method="POST" class="mt-5 flex flex-col sm:flex-row sm:items-end gap-3">
                @csrf
                <div class="w-full sm:max-w-xs">
                    <label for="openingCash" class="block text-xs font-semibold text-stone-700 mb-1">Kas Awal / Modal Laci (Rp) *</label>
                    <input type="number" id="openingCash" name="opening_cash" min="0" step="100" required
                           value="{{ old('opening_cash', 0) }}"
                           class="w-full px-3 py-2.5 bg-white border border-stone-300 rounded-lg text-sm font-semibold text-stone-900 tabular-nums focus:outline-none focus:border-amber-700 focus:ring-1 focus:ring-amber-700">
                </div>
                <button type="submit" class="px-5 py-2.5 bg-stone-900 hover:bg-amber-800 text-white text-xs font-bold rounded-lg transition-colors">
                    Buka Kas
                </button>
            </form>

            <p class="mt-3 text-[11px] text-stone-400">
                Setelah kas dibuka, seluruh transaksi POS akan otomatis masuk ke rekap shift ini.
            </p>
        </div>
    @endif

    @if($isOwner)
        <!-- ============================= -->
        <!-- REKAP HARIAN OWNER -->
        <!-- ============================= -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
            <div class="lg:col-span-1 bg-stone-900 text-white rounded-xl p-5">
                <p class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Rekap Harian</p>
                <p class="text-xs text-stone-400 mt-0.5">{{ now()->format('d/m/Y') }} · semua kasir</p>

                <p class="mt-4 text-2xl font-black tracking-tight tabular-nums">{{ $rp($dailySummary['total_sales']) }}</p>
                <p class="text-[11px] text-stone-400">Total penjualan lunas hari ini</p>

                <dl class="mt-4 space-y-2 text-xs">
                    <div class="flex justify-between">
                        <dt class="text-stone-400">Tunai</dt>
                        <dd class="font-semibold tabular-nums">{{ $rp($dailySummary['cash_sales']) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-stone-400">QRIS</dt>
                        <dd class="font-semibold tabular-nums">{{ $rp($dailySummary['qris_sales']) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-stone-400">Transfer</dt>
                        <dd class="font-semibold tabular-nums">{{ $rp($dailySummary['transfer_sales']) }}</dd>
                    </div>
                    <div class="flex justify-between pt-2 border-t border-stone-700">
                        <dt class="text-stone-400">Shift hari ini</dt>
                        <dd class="font-semibold">{{ $dailySummary['shift_total'] }} ({{ $dailySummary['shift_open'] }} aktif)</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-stone-400">Selisih kas</dt>
                        <dd class="font-semibold tabular-nums {{ abs((float) $dailySummary['difference']) < 0.01 ? 'text-emerald-400' : 'text-amber-300' }}">
                            {{ $rp($dailySummary['difference']) }}
                        </dd>
                    </div>
                </dl>
            </div>

            <div class="lg:col-span-2 bg-white border border-stone-200 rounded-xl overflow-hidden">
                <div class="px-4 sm:px-5 py-3 border-b border-stone-100 flex items-center justify-between">
                    <h2 class="text-sm font-bold text-stone-900">Shift Sedang Terbuka</h2>
                    <span class="text-[11px] text-stone-400">{{ $openShifts->count() }} shift</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-stone-50 text-[10px] uppercase tracking-wider text-stone-500">
                            <tr>
                                <th class="py-2.5 px-4 font-semibold">Kasir</th>
                                <th class="py-2.5 px-4 font-semibold">Dibuka</th>
                                <th class="py-2.5 px-4 font-semibold text-right">Kas Awal</th>
                                <th class="py-2.5 px-4 font-semibold text-right">Kas Seharusnya</th>
                                <th class="py-2.5 px-4 font-semibold"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            @forelse($openShifts as $openShift)
                                @php $openSummary = $openShift->liveSummary(); @endphp
                                <tr>
                                    <td class="py-2.5 px-4 font-semibold text-stone-800 whitespace-nowrap">{{ $openShift->cashier_name }}</td>
                                    <td class="py-2.5 px-4 text-stone-500 tabular-nums whitespace-nowrap">{{ $openShift->opened_at->format('d/m H:i') }}</td>
                                    <td class="py-2.5 px-4 text-right text-stone-700 tabular-nums whitespace-nowrap">{{ $rp($openShift->opening_cash) }}</td>
                                    <td class="py-2.5 px-4 text-right font-semibold text-stone-900 tabular-nums whitespace-nowrap">{{ $rp($openSummary['expected_cash']) }}</td>
                                    <td class="py-2.5 px-4 text-right whitespace-nowrap">
                                        <a href="{{ route('seller.shift.print', $openShift) }}" target="_blank"
                                           class="font-semibold text-amber-800 hover:underline">Lihat</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-6 px-4 text-center text-stone-400">Tidak ada shift yang sedang terbuka.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <!-- ============================= -->
    <!-- RIWAYAT TUTUP KAS -->
    <!-- ============================= -->
    <div class="bg-white border border-stone-200 rounded-xl overflow-hidden">
        <div class="px-4 sm:px-5 py-3 border-b border-stone-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-sm font-bold text-stone-900">Riwayat Tutup Kas</h2>
                <p class="text-[11px] text-stone-500 mt-0.5">Laporan shift yang sudah ditutup dan selisih kasnya.</p>
            </div>

            <form action="{{ route('seller.shift') }}" method="GET" class="flex flex-wrap items-end gap-2">
                <div>
                    <label for="filterDate" class="block text-[10px] font-semibold uppercase tracking-wider text-stone-400 mb-1">Tanggal tutup</label>
                    <input type="date" id="filterDate" name="date" value="{{ request('date') }}"
                           class="px-2.5 py-1.5 bg-white border border-stone-300 rounded-lg text-xs text-stone-700 focus:outline-none focus:border-amber-700">
                </div>
                @if($isOwner)
                    <div>
                        <label for="filterCashier" class="block text-[10px] font-semibold uppercase tracking-wider text-stone-400 mb-1">Kasir</label>
                        <select id="filterCashier" name="cashier"
                                class="px-2.5 py-1.5 bg-white border border-stone-300 rounded-lg text-xs text-stone-700 focus:outline-none focus:border-amber-700">
                            <option value="">Semua kasir</option>
                            @foreach($cashiers as $cashier)
                                <option value="{{ $cashier->id }}" @selected((string) request('cashier') === (string) $cashier->id)>
                                    {{ $cashier->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <button type="submit" class="px-3 py-1.5 bg-stone-900 hover:bg-amber-800 text-white text-xs font-semibold rounded-lg transition-colors">
                    Filter
                </button>
                @if(request()->filled('date') || request()->filled('cashier'))
                    <a href="{{ route('seller.shift') }}" class="px-2.5 py-1.5 text-xs font-semibold text-stone-500 hover:text-stone-800">Reset</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-stone-50 text-[10px] uppercase tracking-wider text-stone-500">
                    <tr>
                        <th class="py-2.5 px-4 font-semibold">Ditutup</th>
                        <th class="py-2.5 px-4 font-semibold">Kasir</th>
                        <th class="py-2.5 px-4 font-semibold text-right">Kas Awal</th>
                        <th class="py-2.5 px-4 font-semibold text-right">Tunai</th>
                        <th class="py-2.5 px-4 font-semibold text-right">Seharusnya</th>
                        <th class="py-2.5 px-4 font-semibold text-right">Fisik</th>
                        <th class="py-2.5 px-4 font-semibold text-right">Selisih</th>
                        <th class="py-2.5 px-4 font-semibold"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($shifts as $shift)
                        <tr class="hover:bg-stone-50/60">
                            <td class="py-2.5 px-4 text-stone-500 tabular-nums whitespace-nowrap">
                                {{ $shift->closed_at?->format('d/m/Y H:i') ?? '-' }}
                            </td>
                            <td class="py-2.5 px-4 font-semibold text-stone-800 whitespace-nowrap">{{ $shift->cashier_name }}</td>
                            <td class="py-2.5 px-4 text-right text-stone-700 tabular-nums whitespace-nowrap">{{ $rp($shift->opening_cash) }}</td>
                            <td class="py-2.5 px-4 text-right text-stone-700 tabular-nums whitespace-nowrap">{{ $rp($shift->total_cash_sales) }}</td>
                            <td class="py-2.5 px-4 text-right text-stone-700 tabular-nums whitespace-nowrap">{{ $rp($shift->expected_cash) }}</td>
                            <td class="py-2.5 px-4 text-right text-stone-700 tabular-nums whitespace-nowrap">{{ $rp($shift->counted_cash) }}</td>
                            <td class="py-2.5 px-4 text-right font-bold tabular-nums whitespace-nowrap {{ $differenceTextClass($shift->difference) }}">
                                {{ $shift->differenceLabel() }}
                            </td>
                            <td class="py-2.5 px-4 text-right whitespace-nowrap">
                                <a href="{{ route('seller.shift.print', $shift) }}" target="_blank"
                                   class="font-semibold text-amber-800 hover:underline">Cetak</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 px-4 text-center text-stone-400">
                                Belum ada shift yang ditutup{{ request()->filled('date') || request()->filled('cashier') ? ' pada filter ini' : '' }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($shifts->hasPages())
            <div class="px-4 sm:px-5 py-3 border-t border-stone-100">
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
                preview.className = 'text-sm font-black tabular-nums text-stone-400';
                if (hint) hint.classList.add('hidden');
                return;
            }

            const diff = Math.round(Number(input.value)) - Math.round(expected);
            preview.textContent = diff === 0 ? 'Pas' : (diff > 0 ? '+ ' : '- ') + rupiah(diff);
            preview.className = 'text-sm font-black tabular-nums ' + (diff === 0 ? 'text-emerald-700' : (diff > 0 ? 'text-sky-700' : 'text-rose-700'));
            if (hint) hint.classList.toggle('hidden', diff === 0);
        };

        input.addEventListener('input', update);
        update();
    });
</script>
@endif
@endpush
