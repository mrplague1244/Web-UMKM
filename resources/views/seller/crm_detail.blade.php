@extends('layouts.seller')

@section('title', 'Profil Member — ' . $customer->name)

@section('content')
<div class="space-y-6 max-w-5xl mx-auto">
    <!-- Tombol Kembali & Aksi Member -->
    <div class="flex flex-wrap items-center justify-between gap-2">
        <a href="{{ route('seller.crm') }}" class="px-3 py-2 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 text-gray-700 dark:text-gray-200 text-xs font-medium rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
            &larr; Kembali ke Daftar Member
        </a>
        <div class="flex flex-wrap items-center gap-2">
            <button onclick="openEditCustomerModal({{ json_encode($customer) }})" class="px-3 py-2 bg-white dark:bg-gray-900 hover:bg-gray-50 dark:hover:bg-gray-800 border border-gray-200 dark:border-gray-800 text-gray-700 dark:text-gray-200 text-xs font-medium rounded-lg transition-colors">
                Edit Profil
            </button>
            <button onclick="openModal('modalAdjustPoints')" class="px-3.5 py-2 bg-brand-500 hover:bg-brand-600 text-white text-xs font-semibold rounded-lg transition-colors">
                Sesuaikan Poin / Hadiah
            </button>
            <a href="{{ route('customer.loyalty', $customer->phone) }}" target="_blank"
               class="px-3 py-2 bg-white dark:bg-gray-900 hover:bg-gray-50 dark:hover:bg-gray-800 border border-gray-200 dark:border-gray-800 text-gray-700 dark:text-gray-200 text-xs font-medium rounded-lg transition-colors">
                Kartu Loyalitas &rarr;
            </a>
            <form action="{{ route('seller.crm.customer.destroy', $customer->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus member {{ $customer->name }} secara permanen?')" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3 py-2 bg-white dark:bg-gray-900 hover:bg-error-50 dark:hover:bg-error-500/10 text-error-600 dark:text-error-400 border border-error-200 dark:border-error-500/30 text-xs font-medium rounded-lg transition-colors">
                    Hapus Member
                </button>
            </form>
        </div>
    </div>

    <!-- Kartu Profil Member -->
    <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-6 flex flex-col sm:flex-row items-center justify-between gap-6">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-xl bg-brand-50 dark:bg-brand-500/15 border border-brand-200 dark:border-brand-500/30 flex items-center justify-center text-brand-600 dark:text-brand-400">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white">{{ $customer->name }}</h2>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold uppercase tracking-wider bg-brand-50 text-brand-700 dark:bg-brand-500/15 dark:text-brand-300">
                        {{ $customer->tier }} Member
                    </span>
                </div>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $customer->phone_local }} &middot; Bergabung sejak {{ $customer->created_at->format('d M Y') }}</p>
            </div>
        </div>

        <div class="bg-gray-50 dark:bg-gray-800/60 px-6 py-4 rounded-xl border border-gray-200 dark:border-gray-700 text-center">
            <span class="text-[11px] font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider block">Saldo Poin Stamp</span>
            <span class="text-3xl font-semibold text-brand-600 dark:text-brand-400 block mt-0.5 tabular-nums">{{ $customer->total_points }}</span>
            <span class="text-[11px] text-gray-400 dark:text-gray-500 block mt-1">Target 10 Stamp = 1 Free Cup</span>
        </div>
    </div>

    <!-- Riwayat Transaksi & Riwayat Poin -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-5 space-y-3">
            <h3 class="font-semibold text-gray-900 dark:text-white text-sm border-b border-gray-200 dark:border-gray-800 pb-2.5">
                Riwayat Kunjungan / Belanja ({{ $customer->transactions->count() }})
            </h3>
            <div class="space-y-3 max-h-[400px] overflow-y-auto custom-scrollbar pr-1">
                @forelse($customer->transactions as $trx)
                    <div class="p-3 bg-gray-50 dark:bg-gray-800/60 border border-gray-200 dark:border-gray-700 rounded-xl text-xs space-y-1">
                        <div class="flex justify-between items-center font-semibold">
                            <span class="font-mono text-gray-900 dark:text-white">{{ $trx->invoice_code }}</span>
                            <span class="text-gray-900 dark:text-white tabular-nums">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</span>
                        </div>
                        <p class="text-[11px] text-gray-500 dark:text-gray-400">{{ $trx->created_at->format('d/m/Y H:i') }} &middot; {{ strtoupper($trx->payment_method) }}</p>
                        <div class="text-[11px] text-gray-600 dark:text-gray-300 pt-1.5 border-t border-gray-200/70 dark:border-gray-700">
                            @foreach($trx->items as $it)
                                <span class="inline-block bg-white dark:bg-gray-900 px-1.5 py-0.5 rounded border border-gray-200 dark:border-gray-700 mr-1 mb-1">
                                    {{ $it->quantity }}x {{ $it->product_name }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-gray-400 dark:text-gray-500 text-center py-6">Belum ada riwayat transaksi.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-5 space-y-3">
            <h3 class="font-semibold text-gray-900 dark:text-white text-sm border-b border-gray-200 dark:border-gray-800 pb-2.5">
                Log Mutasi Poin Loyalitas
            </h3>
            <div class="space-y-2 max-h-[400px] overflow-y-auto custom-scrollbar pr-1">
                @forelse($customer->loyaltyLogs as $log)
                    <div class="p-3 bg-gray-50 dark:bg-gray-800/60 border border-gray-200 dark:border-gray-700 rounded-xl text-xs flex justify-between items-center">
                        <div>
                            <span class="font-medium text-gray-900 dark:text-white block">{{ $log->description }}</span>
                            <span class="text-[11px] text-gray-400 dark:text-gray-500">{{ $log->created_at->format('d M Y H:i') }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="font-semibold px-2.5 py-0.5 rounded-full text-xs tabular-nums {{ $log->points > 0 ? 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-400' : 'bg-error-50 text-error-700 dark:bg-error-500/15 dark:text-error-400' }}">
                                {{ $log->points > 0 ? '+' : '' }}{{ $log->points }} Poin
                            </span>
                            <form action="{{ route('seller.crm.loyalty.destroy', $log->id) }}" method="POST" onsubmit="return confirm('Hapus riwayat poin ini? Saldo poin member akan disesuaikan.')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1 text-gray-400 hover:text-error-600 dark:hover:text-error-400 rounded text-xs" title="Hapus Riwayat Poin">✕</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-gray-400 dark:text-gray-500 text-center py-6">Belum ada catatan mutasi poin.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Modal Sesuaikan Poin -->
<div id="modalAdjustPoints" class="fixed inset-0 bg-gray-950/60 backdrop-blur-xs z-50 hidden flex items-end sm:items-center justify-center p-0 sm:p-4">
    <div class="bg-white dark:bg-gray-900 rounded-t-2xl sm:rounded-2xl max-w-md w-full p-5 sm:p-6 shadow-xl border border-gray-200 dark:border-gray-800 space-y-3.5 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center border-b border-gray-200 dark:border-gray-800 pb-3">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Sesuaikan Poin Member</h3>
            <button onclick="closeModal('modalAdjustPoints')" class="text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 font-bold p-1">✕</button>
        </div>
        <form action="{{ route('seller.crm.customer.points', $customer->id) }}" method="POST" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Aksi Penyesuaian *</label>
                <div class="grid grid-cols-2 gap-2">
                    <label class="cursor-pointer">
                        <input type="radio" name="type" value="earn" checked class="peer sr-only">
                        <div class="p-2 text-center rounded-lg border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 peer-checked:border-success-500 peer-checked:bg-success-50 dark:peer-checked:bg-success-500/15 peer-checked:text-success-700 dark:peer-checked:text-success-400 font-medium">
                            + Tambah Poin
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="type" value="redeem" class="peer sr-only">
                        <div class="p-2 text-center rounded-lg border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 peer-checked:border-brand-500 peer-checked:bg-brand-50 dark:peer-checked:bg-brand-500/15 peer-checked:text-brand-700 dark:peer-checked:text-brand-300 font-medium">
                            - Tukar Reward
                        </div>
                    </label>
                </div>
            </div>
            <div>
                <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Jumlah Poin / Stamp *</label>
                <input type="number" name="points" min="1" value="1" required placeholder="Contoh: 10"
                       class="w-full px-3 py-2 bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-lg text-gray-900 dark:text-white focus:outline-none focus:border-brand-500 font-semibold">
            </div>
            <div>
                <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Keterangan / Alasan *</label>
                <input type="text" name="description" required placeholder="Contoh: Penukaran 1 Free Cup Kopi Susu"
                       class="w-full px-3 py-2 bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-lg text-gray-900 dark:text-white focus:outline-none focus:border-brand-500">
            </div>
            <div class="pt-2 flex gap-2">
                <button type="button" onclick="closeModal('modalAdjustPoints')" class="flex-1 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium rounded-lg">Batal</button>
                <button type="submit" class="flex-1 py-2.5 bg-brand-500 hover:bg-brand-600 text-white font-semibold rounded-lg">Simpan Perubahan Poin</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Pelanggan -->
<div id="modalEditCustomer" class="fixed inset-0 bg-gray-950/60 backdrop-blur-xs z-50 hidden flex items-end sm:items-center justify-center p-0 sm:p-4">
    <div class="bg-white dark:bg-gray-900 rounded-t-2xl sm:rounded-2xl max-w-md w-full p-5 sm:p-6 shadow-xl border border-gray-200 dark:border-gray-800 space-y-3.5 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center border-b border-gray-200 dark:border-gray-800 pb-3">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Edit Data Profil Member</h3>
            <button onclick="closeModal('modalEditCustomer')" class="text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 font-bold p-1">✕</button>
        </div>
        <form id="formEditCustomer" action="" method="POST" class="space-y-3 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Lengkap Pelanggan *</label>
                <input type="text" name="name" id="editCustomerName" required
                       class="w-full px-3 py-2 bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-lg text-gray-900 dark:text-white focus:outline-none focus:border-brand-500">
            </div>
            <div>
                <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Nomor WhatsApp *</label>
                <input type="text" name="phone" id="editCustomerPhone" required
                       class="w-full px-3 py-2 bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-lg text-gray-900 dark:text-white focus:outline-none focus:border-brand-500">
            </div>
            <div>
                <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Email (Opsional)</label>
                <input type="email" name="email" id="editCustomerEmail"
                       class="w-full px-3 py-2 bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-lg text-gray-900 dark:text-white focus:outline-none focus:border-brand-500">
            </div>
            <div class="pt-2 flex gap-2">
                <button type="button" onclick="closeModal('modalEditCustomer')" class="flex-1 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium rounded-lg">Batal</button>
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
    function openEditCustomerModal(customer) {
        document.getElementById('formEditCustomer').action = '/seller/crm/customer/' + customer.id;
        document.getElementById('editCustomerName').value = customer.name;
        document.getElementById('editCustomerPhone').value = customer.phone_local || customer.phone;
        document.getElementById('editCustomerEmail').value = customer.email || '';
        openModal('modalEditCustomer');
    }
</script>
@endpush
@endsection
