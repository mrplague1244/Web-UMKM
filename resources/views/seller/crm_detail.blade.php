@extends('layouts.seller')

@section('title', 'Profil Member - ' . $customer->name)

@section('content')
<div class="space-y-6 max-w-5xl mx-auto">
    <!-- Tombol Kembali & Aksi Member -->
    <div class="flex flex-wrap items-center justify-between gap-2">
        <a href="{{ route('seller.crm') }}" class="px-3 py-1.5 bg-white border border-stone-200 text-stone-700 text-xs font-semibold rounded-lg hover:bg-stone-50 transition-colors">
            &larr; Kembali ke Daftar Member
        </a>
        <div class="flex flex-wrap items-center gap-2">
            <button onclick="openEditCustomerModal({{ json_encode($customer) }})" class="px-3 py-1.5 bg-white hover:bg-stone-50 border border-stone-200 text-stone-700 text-xs font-semibold rounded-lg transition-colors">
                Edit Profil
            </button>
            <button onclick="openModal('modalAdjustPoints')" class="px-3 py-1.5 bg-amber-700 hover:bg-amber-800 text-white text-xs font-semibold rounded-lg transition-colors">
                Sesuaikan Poin / Hadiah
            </button>
            <a href="{{ route('customer.loyalty', $customer->phone) }}" target="_blank"
               class="px-3 py-1.5 bg-white hover:bg-stone-50 border border-stone-200 text-stone-700 text-xs font-semibold rounded-lg transition-colors">
                Kartu Loyalitas &rarr;
            </a>
            <form action="{{ route('seller.crm.customer.destroy', $customer->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus member {{ $customer->name }} secara permanen?')" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3 py-1.5 bg-white hover:bg-rose-50 text-rose-700 border border-rose-200 text-xs font-semibold rounded-lg transition-colors">
                    Hapus Member
                </button>
            </form>
        </div>
    </div>

    <!-- Kartu Profil Member -->
    <div class="bg-stone-900 rounded-2xl p-6 text-white flex flex-col sm:flex-row items-center justify-between gap-6">
        <div class="flex items-center space-x-4">
            <div class="w-14 h-14 rounded-xl bg-stone-800 border border-stone-700 flex items-center justify-center text-amber-400">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <div>
                <div class="flex items-center space-x-2">
                    <h2 class="text-xl font-bold">{{ $customer->name }}</h2>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-amber-400 text-stone-900">
                        {{ $customer->tier }} Member
                    </span>
                </div>
                <p class="text-xs text-stone-300 mt-1">{{ $customer->phone_local }} · Bergabung sejak {{ $customer->created_at->format('d M Y') }}</p>
            </div>
        </div>

        <div class="bg-stone-800/90 px-6 py-4 rounded-xl border border-stone-700 text-center">
            <span class="text-[11px] font-semibold text-stone-300 uppercase tracking-wider block">Saldo Poin Stamp</span>
            <span class="text-3xl font-bold text-amber-400 block mt-0.5 tabular-nums">{{ $customer->total_points }}</span>
            <span class="text-[10px] text-stone-400 block mt-1">Target 10 Stamp = 1 Free Cup</span>
        </div>
    </div>

    <!-- Riwayat Transaksi & Riwayat Poin -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl border border-stone-200 p-5 space-y-3">
            <h3 class="font-bold text-stone-900 text-sm border-b border-stone-100 pb-2.5">
                Riwayat Kunjungan / Belanja ({{ $customer->transactions->count() }})
            </h3>
            <div class="space-y-3 max-h-[400px] overflow-y-auto pr-1">
                @forelse($customer->transactions as $trx)
                    <div class="p-3 bg-stone-50 border border-stone-200/80 rounded-lg text-xs space-y-1">
                        <div class="flex justify-between items-center font-semibold">
                            <span class="font-mono text-stone-900">{{ $trx->invoice_code }}</span>
                            <span class="text-stone-900 tabular-nums">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</span>
                        </div>
                        <p class="text-[11px] text-stone-500">{{ $trx->created_at->format('d/m/Y H:i') }} · {{ strtoupper($trx->payment_method) }}</p>
                        <div class="text-[10px] text-stone-600 pt-1.5 border-t border-stone-200/70">
                            @foreach($trx->items as $it)
                                <span class="inline-block bg-white px-1.5 py-0.5 rounded border border-stone-200 mr-1 mb-1">
                                    {{ $it->quantity }}x {{ $it->product_name }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-stone-400 text-center py-6">Belum ada riwayat transaksi.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-xl border border-stone-200 p-5 space-y-3">
            <h3 class="font-bold text-stone-900 text-sm border-b border-stone-100 pb-2.5">
                Log Mutasi Poin Loyalitas
            </h3>
            <div class="space-y-2 max-h-[400px] overflow-y-auto pr-1">
                @forelse($customer->loyaltyLogs as $log)
                    <div class="p-2.5 bg-stone-50 border border-stone-200/80 rounded-lg text-xs flex justify-between items-center">
                        <div>
                            <span class="font-semibold text-stone-800 block">{{ $log->description }}</span>
                            <span class="text-[10px] text-stone-400">{{ $log->created_at->format('d M Y H:i') }}</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="font-bold px-2 py-0.5 rounded text-xs tabular-nums {{ $log->points > 0 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                {{ $log->points > 0 ? '+' : '' }}{{ $log->points }} Poin
                            </span>
                            <form action="{{ route('seller.crm.loyalty.destroy', $log->id) }}" method="POST" onsubmit="return confirm('Hapus riwayat poin ini? Saldo poin member akan disesuaikan.')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1 text-stone-400 hover:text-rose-600 rounded text-xs" title="Hapus Riwayat Poin">✕</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-stone-400 text-center py-6">Belum ada catatan mutasi poin.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Modal Sesuaikan Poin -->
<div id="modalAdjustPoints" class="fixed inset-0 bg-stone-900/50 backdrop-blur-xs z-50 hidden flex items-end sm:items-center justify-center p-0 sm:p-4">
    <div class="bg-white rounded-t-2xl sm:rounded-xl max-w-md w-full p-5 sm:p-6 shadow-xl border border-stone-200 space-y-3.5 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center border-b border-stone-100 pb-2.5">
            <h3 class="text-sm font-bold text-stone-900">Sesuaikan Poin Member</h3>
            <button onclick="closeModal('modalAdjustPoints')" class="text-stone-400 hover:text-stone-700 font-bold p-1">✕</button>
        </div>
        <form action="{{ route('seller.crm.customer.points', $customer->id) }}" method="POST" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block font-semibold text-stone-700 mb-1">Aksi Penyesuaian *</label>
                <div class="grid grid-cols-2 gap-2">
                    <label class="cursor-pointer">
                        <input type="radio" name="type" value="earn" checked class="peer sr-only">
                        <div class="p-2 text-center rounded-lg border border-stone-200 peer-checked:border-emerald-600 peer-checked:bg-emerald-50 peer-checked:text-emerald-800 font-semibold">
                            + Tambah Poin
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="type" value="redeem" class="peer sr-only">
                        <div class="p-2 text-center rounded-lg border border-stone-200 peer-checked:border-amber-700 peer-checked:bg-amber-50 peer-checked:text-amber-900 font-semibold">
                            - Tukar Reward
                        </div>
                    </label>
                </div>
            </div>
            <div>
                <label class="block font-semibold text-stone-700 mb-1">Jumlah Poin / Stamp *</label>
                <input type="number" name="points" min="1" value="1" required placeholder="Contoh: 10"
                       class="w-full px-3 py-2 border border-stone-200 rounded-lg focus:outline-none focus:border-amber-700 font-semibold">
            </div>
            <div>
                <label class="block font-semibold text-stone-700 mb-1">Keterangan / Alasan *</label>
                <input type="text" name="description" required placeholder="Contoh: Penukaran 1 Free Cup Kopi Susu"
                       class="w-full px-3 py-2 border border-stone-200 rounded-lg focus:outline-none focus:border-amber-700">
            </div>
            <div class="pt-2 flex space-x-2">
                <button type="button" onclick="closeModal('modalAdjustPoints')" class="flex-1 py-2.5 bg-stone-100 hover:bg-stone-200 text-stone-700 font-semibold rounded-lg">Batal</button>
                <button type="submit" class="flex-1 py-2.5 bg-amber-700 hover:bg-amber-800 text-white font-semibold rounded-lg">Simpan Perubahan Poin</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Pelanggan -->
<div id="modalEditCustomer" class="fixed inset-0 bg-stone-900/50 backdrop-blur-xs z-50 hidden flex items-end sm:items-center justify-center p-0 sm:p-4">
    <div class="bg-white rounded-t-2xl sm:rounded-xl max-w-md w-full p-5 sm:p-6 shadow-xl border border-stone-200 space-y-3.5 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center border-b border-stone-100 pb-2.5">
            <h3 class="text-sm font-bold text-stone-900">Edit Data Profil Member</h3>
            <button onclick="closeModal('modalEditCustomer')" class="text-stone-400 hover:text-stone-700 font-bold p-1">✕</button>
        </div>
        <form id="formEditCustomer" action="" method="POST" class="space-y-3 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="block font-semibold text-stone-700 mb-1">Nama Lengkap Pelanggan *</label>
                <input type="text" name="name" id="editCustomerName" required
                       class="w-full px-3 py-2 border border-stone-200 rounded-lg focus:outline-none focus:border-amber-700">
            </div>
            <div>
                <label class="block font-semibold text-stone-700 mb-1">Nomor WhatsApp *</label>
                <input type="text" name="phone" id="editCustomerPhone" required
                       class="w-full px-3 py-2 border border-stone-200 rounded-lg focus:outline-none focus:border-amber-700">
            </div>
            <div>
                <label class="block font-semibold text-stone-700 mb-1">Email (Opsional)</label>
                <input type="email" name="email" id="editCustomerEmail"
                       class="w-full px-3 py-2 border border-stone-200 rounded-lg focus:outline-none focus:border-amber-700">
            </div>
            <div class="pt-2 flex space-x-2">
                <button type="button" onclick="closeModal('modalEditCustomer')" class="flex-1 py-2.5 bg-stone-100 hover:bg-stone-200 text-stone-700 font-semibold rounded-lg">Batal</button>
                <button type="submit" class="flex-1 py-2.5 bg-amber-700 hover:bg-amber-800 text-white font-semibold rounded-lg">Simpan Perubahan</button>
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
