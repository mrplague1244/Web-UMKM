<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Tutup Kas {{ $shift->cashier_name }} - {{ $store['name'] ?? 'Kedai Minuman UMKM' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; color: black !important; padding: 0 !important; }
            .print-container {
                max-width: 100% !important;
                border: none !important;
                box-shadow: none !important;
                border-radius: 0 !important;
                padding: 0 !important;
            }
            @page { margin: 12mm; }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 text-sm font-sans min-h-screen p-4 sm:p-8">

    @php
        $rp = fn ($value) => 'Rp '.number_format((float) $value, 0, ',', '.');
        $isOpen = $shift->isOpen();
        $difference = (float) $shift->difference;
    @endphp

    <!-- Tombol Aksi (tidak ikut tercetak) -->
    <div class="no-print max-w-3xl mx-auto mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white p-4 rounded-2xl shadow-sm border border-slate-200">
        <div>
            <h2 class="text-sm font-bold text-slate-900">Pratinjau Laporan Tutup Kas</h2>
            <p class="text-[11px] text-slate-500">Klik cetak untuk mencetak fisik atau memilih "Save as PDF".</p>
        </div>
        <div class="flex items-center space-x-2">
            <button onclick="window.print()" class="px-4 py-2 bg-stone-900 hover:bg-amber-800 text-white text-xs font-bold rounded-xl transition-all active:scale-95">
                Cetak / Simpan PDF
            </button>
            <a href="{{ route('seller.shift') }}" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition-all">
                Kembali ke Kas
            </a>
        </div>
    </div>

    <!-- Laporan -->
    <div class="print-container max-w-3xl mx-auto bg-white p-8 sm:p-10 rounded-2xl shadow-sm border border-slate-200 space-y-6">

        <!-- Kop -->
        <div class="border-b-2 border-slate-800 pb-4 flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
            <div>
                <h1 class="text-xl font-black text-slate-900 tracking-tight">{{ $store['name'] ?? 'Kedai Minuman UMKM' }}</h1>
                <p class="text-xs text-slate-500 font-medium">{{ $store['tagline'] ?? 'Racikan Kopi & Teh Autentik' }}</p>
                <p class="text-[11px] text-slate-500">{{ $store['address'] ?? 'Alamat Toko' }} · Telp: {{ $store['phone'] ?? '-' }}</p>
            </div>
            <div class="sm:text-right">
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Laporan Tutup Kas</p>
                <p class="text-sm font-bold text-slate-900">Shift #{{ $shift->id }}</p>
                @if($isOpen)
                    <span class="inline-block mt-1 px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">BELUM DITUTUP</span>
                @else
                    <span class="inline-block mt-1 px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">SUDAH DITUTUP</span>
                @endif
            </div>
        </div>

        <!-- Info Shift -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
            <div>
                <p class="text-[10px] uppercase tracking-wider text-slate-400 font-semibold">Kasir</p>
                <p class="font-semibold text-slate-900 mt-0.5">{{ $shift->cashier_name }}</p>
            </div>
            <div>
                <p class="text-[10px] uppercase tracking-wider text-slate-400 font-semibold">Dibuka</p>
                <p class="font-semibold text-slate-900 mt-0.5 tabular-nums">{{ $shift->opened_at->format('d/m/Y H:i') }}</p>
            </div>
            <div>
                <p class="text-[10px] uppercase tracking-wider text-slate-400 font-semibold">Ditutup</p>
                <p class="font-semibold text-slate-900 mt-0.5 tabular-nums">{{ $shift->closed_at?->format('d/m/Y H:i') ?? '-' }}</p>
            </div>
            <div>
                <p class="text-[10px] uppercase tracking-wider text-slate-400 font-semibold">Tanggal Cetak</p>
                <p class="font-semibold text-slate-900 mt-0.5 tabular-nums">{{ now()->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        <!-- Ringkasan Kas -->
        <div class="border border-slate-200 rounded-xl overflow-hidden">
            <table class="w-full text-xs">
                <tbody class="divide-y divide-slate-100">
                    <tr>
                        <td class="py-2.5 px-4 text-slate-600">Kas awal (modal laci)</td>
                        <td class="py-2.5 px-4 text-right font-semibold text-slate-900 tabular-nums">{{ $rp($shift->opening_cash) }}</td>
                    </tr>
                    <tr>
                        <td class="py-2.5 px-4 text-slate-600">Penjualan tunai (lunas)</td>
                        <td class="py-2.5 px-4 text-right font-semibold text-slate-900 tabular-nums">{{ $rp($summary['cash_sales']) }}</td>
                    </tr>
                    <tr>
                        <td class="py-2.5 px-4 text-slate-600">Kas keluar</td>
                        <td class="py-2.5 px-4 text-right font-semibold text-rose-700 tabular-nums">- {{ $rp($summary['cash_out']) }}</td>
                    </tr>
                    <tr class="bg-slate-50">
                        <td class="py-2.5 px-4 font-bold text-slate-900">Kas seharusnya</td>
                        <td class="py-2.5 px-4 text-right font-black text-slate-900 tabular-nums">{{ $rp($summary['expected_cash']) }}</td>
                    </tr>
                    @if(! $isOpen)
                        <tr>
                            <td class="py-2.5 px-4 text-slate-600">Kas fisik di laci</td>
                            <td class="py-2.5 px-4 text-right font-semibold text-slate-900 tabular-nums">{{ $rp($shift->counted_cash) }}</td>
                        </tr>
                        <tr>
                            <td class="py-2.5 px-4 font-bold text-slate-900">Selisih</td>
                            <td class="py-2.5 px-4 text-right font-black tabular-nums {{ abs($difference) < 0.01 ? 'text-emerald-700' : ($difference > 0 ? 'text-sky-700' : 'text-rose-700') }}">
                                {{ $shift->differenceLabel() }}
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Penjualan Non-Tunai -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
            <div class="border border-slate-200 rounded-xl p-3.5">
                <p class="text-[10px] uppercase tracking-wider text-slate-400 font-semibold">QRIS</p>
                <p class="mt-1 font-bold text-slate-900 tabular-nums">{{ $rp($summary['qris_sales']) }}</p>
            </div>
            <div class="border border-slate-200 rounded-xl p-3.5">
                <p class="text-[10px] uppercase tracking-wider text-slate-400 font-semibold">Transfer</p>
                <p class="mt-1 font-bold text-slate-900 tabular-nums">{{ $rp($summary['transfer_sales']) }}</p>
            </div>
            <div class="border border-slate-200 rounded-xl p-3.5 bg-slate-50">
                <p class="text-[10px] uppercase tracking-wider text-slate-400 font-semibold">Total Penjualan</p>
                <p class="mt-1 font-black text-slate-900 tabular-nums">{{ $rp($summary['total_sales']) }}</p>
            </div>
        </div>

        @if($shift->closing_notes)
            <div class="text-xs">
                <p class="text-[10px] uppercase tracking-wider text-slate-400 font-semibold">Catatan Tutup Kas</p>
                <p class="mt-1 text-slate-700 whitespace-pre-line">{{ $shift->closing_notes }}</p>
            </div>
        @endif

        <!-- Daftar Transaksi -->
        <div>
            <h3 class="text-xs font-bold text-slate-900 mb-2">Transaksi Shift ({{ $shift->transactions->count() }})</h3>
            <table class="w-full text-[11px] border border-slate-200 rounded-lg overflow-hidden">
                <thead class="bg-slate-50 text-[10px] uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="py-2 px-3 text-left font-semibold">Waktu</th>
                        <th class="py-2 px-3 text-left font-semibold">Invoice</th>
                        <th class="py-2 px-3 text-left font-semibold">Metode</th>
                        <th class="py-2 px-3 text-left font-semibold">Status</th>
                        <th class="py-2 px-3 text-right font-semibold">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($shift->transactions as $transaction)
                        <tr>
                            <td class="py-1.5 px-3 text-slate-500 tabular-nums">{{ $transaction->created_at->format('d/m H:i') }}</td>
                            <td class="py-1.5 px-3 font-medium text-slate-800">{{ $transaction->invoice_code }}</td>
                            <td class="py-1.5 px-3 uppercase text-slate-600">{{ $transaction->payment_method }}</td>
                            <td class="py-1.5 px-3 text-slate-600">{{ $transaction->payment_status === 'paid' ? 'Lunas' : 'Pending' }}</td>
                            <td class="py-1.5 px-3 text-right font-semibold text-slate-900 tabular-nums">{{ $rp($transaction->total_amount) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-4 px-3 text-center text-slate-400">Tidak ada transaksi pada shift ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Kas Keluar -->
        @if($shift->cashFlows->isNotEmpty())
            <div>
                <h3 class="text-xs font-bold text-slate-900 mb-2">Kas Keluar ({{ $shift->cashFlows->count() }})</h3>
                <table class="w-full text-[11px] border border-slate-200 rounded-lg overflow-hidden">
                    <thead class="bg-slate-50 text-[10px] uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="py-2 px-3 text-left font-semibold">Keterangan</th>
                            <th class="py-2 px-3 text-right font-semibold">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($shift->cashFlows as $flow)
                            <tr>
                                <td class="py-1.5 px-3 text-slate-700">{{ $flow->description }}</td>
                                <td class="py-1.5 px-3 text-right font-semibold text-rose-700 tabular-nums">- {{ $rp($flow->amount) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <!-- Tanda Tangan -->
        <div class="grid grid-cols-2 gap-6 pt-8 text-xs">
            <div class="text-center">
                <p class="text-slate-500">Kasir</p>
                <div class="h-14"></div>
                <p class="font-semibold text-slate-900 border-t border-slate-300 pt-1.5 inline-block min-w-[140px]">{{ $shift->cashier_name }}</p>
            </div>
            <div class="text-center">
                <p class="text-slate-500">Pemilik</p>
                <div class="h-14"></div>
                <p class="font-semibold text-slate-900 border-t border-slate-300 pt-1.5 inline-block min-w-[140px]">&nbsp;</p>
            </div>
        </div>

        <p class="text-[10px] text-slate-400 text-center border-t border-slate-100 pt-3">
            Dicetak dari {{ config('beverage.store.name') }} · {{ now()->format('d/m/Y H:i') }}
        </p>
    </div>
</body>
</html>
