@extends('layouts.seller')

@section('title', 'CRM & Program Loyalitas Pelanggan')

@section('content')
<div class="space-y-5">
    <!-- Header CRM -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-lg sm:text-xl font-semibold text-gray-900 dark:text-white tracking-tight">Customer Relationship Management (CRM)</h1>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Database member, program kartu stamp loyalitas, dan pemasaran langsung via WhatsApp.</p>
        </div>
        <button onclick="openModal('modalCustomer')" class="px-3.5 py-2 bg-brand-500 hover:bg-brand-600 text-white text-xs font-semibold rounded-lg transition-colors self-start sm:self-auto">
            + Tambah Member Baru
        </button>
    </div>

    <!-- Kartu Metrik Member & Loyalitas -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4">
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-4 sm:p-5 border border-gray-200 dark:border-gray-800 flex flex-col justify-between">
            <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Total Pelanggan</span>
            <span class="text-lg sm:text-2xl font-semibold text-gray-900 dark:text-white block mt-1.5 tabular-nums">{{ $totalCustomers }} Orang</span>
            <span class="text-[11px] text-gray-500 dark:text-gray-400 mt-3 block border-t border-gray-100 dark:border-gray-800 pt-2.5">Member terdaftar</span>
        </div>

        <div class="bg-white dark:bg-gray-900 rounded-2xl p-4 sm:p-5 border border-gray-200 dark:border-gray-800 flex flex-col justify-between">
            <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Poin / Stamp Beredar</span>
            <span class="text-lg sm:text-2xl font-semibold text-gray-900 dark:text-white block mt-1.5 tabular-nums">{{ number_format($totalPointsIssued, 0, ',', '.') }}</span>
            <span class="text-[11px] text-gray-500 dark:text-gray-400 mt-3 block border-t border-gray-100 dark:border-gray-800 pt-2.5">Potensi reward gratis</span>
        </div>

        <div class="bg-white dark:bg-gray-900 rounded-2xl p-4 sm:p-5 border border-gray-200 dark:border-gray-800 flex flex-col justify-between">
            <span class="text-xs font-medium text-gray-500 dark:text-gray-400">VIP &amp; Gold</span>
            <span class="text-lg sm:text-2xl font-semibold text-gray-900 dark:text-white block mt-1.5 tabular-nums">{{ $vipCount + $goldCount }} Member</span>
            <span class="text-[11px] text-gray-500 dark:text-gray-400 mt-3 block border-t border-gray-100 dark:border-gray-800 pt-2.5">Pelanggan setia</span>
        </div>

        <div class="bg-brand-50/40 dark:bg-brand-500/10 rounded-2xl p-4 sm:p-5 border border-brand-200 dark:border-brand-500/40 flex flex-col justify-between">
            <span class="text-xs font-medium text-brand-700 dark:text-brand-300">Target Hadiah</span>
            <span class="text-base sm:text-xl font-semibold text-gray-900 dark:text-white block mt-1.5">10 Stamp = Free 1 Cup</span>
            <span class="text-[11px] text-gray-600 dark:text-gray-300 mt-3 block border-t border-brand-200/60 dark:border-brand-500/20 pt-2.5">Rp 10.000 = 1 Poin</span>
        </div>
    </div>

    <!-- Mobile Card View -->
    <div class="block sm:hidden space-y-3">
        <h3 class="font-semibold text-gray-900 dark:text-white text-xs px-1">Daftar Member</h3>
        @forelse($customers as $c)
            @php
                $msgThankYou = rawurlencode(str_replace(
                    ['{name}', '{store}', '{points}'],
                    [$c->name, config('beverage.store.name'), $c->total_points],
                    $waTemplates['thank_you'] ?? 'Terima kasih telah berbelanja!'
                ));
                $msgPromo = rawurlencode(str_replace(
                    ['{name}', '{store}'],
                    [$c->name, config('beverage.store.name')],
                    $waTemplates['promo_friday'] ?? 'Ada promo menarik untuk Anda!'
                ));
            @endphp
            <div class="bg-white dark:bg-gray-900 p-4 rounded-2xl border border-gray-200 dark:border-gray-800 space-y-2.5">
                <div class="flex justify-between items-start">
                    <div>
                        <a href="{{ route('seller.crm.detail', $c->id) }}" class="font-semibold text-gray-900 dark:text-white text-sm hover:text-brand-600 dark:hover:text-brand-400 block">
                            {{ $c->name }}
                        </a>
                        <span class="text-xs font-mono text-gray-500 dark:text-gray-400">{{ $c->phone_local }}</span>
                    </div>
                    <div>
                        @if($c->tier === 'VIP')
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-brand-50 text-brand-700 dark:bg-brand-500/15 dark:text-brand-300">VIP</span>
                        @elseif($c->tier === 'Gold')
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-400">Gold</span>
                        @elseif($c->tier === 'Silver')
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300">Silver</span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400">Bronze</span>
                        @endif
                    </div>
                </div>

                <div class="flex justify-between items-center text-xs py-2 border-y border-gray-100 dark:border-gray-800 text-gray-600 dark:text-gray-400 tabular-nums">
                    <span>Total Belanja: <strong class="text-gray-900 dark:text-white">{{ $c->transactions_count }}x</strong></span>
                    <span>Stamp: <strong class="text-gray-900 dark:text-white">{{ $c->total_points }} Poin</strong></span>
                </div>

                <div class="grid grid-cols-3 gap-1.5 pt-1">
                    <a href="https://wa.me/{{ $c->phone }}?text={{ $msgThankYou }}" target="_blank"
                       class="py-1.5 bg-success-50 hover:bg-success-100 dark:bg-success-500/15 dark:hover:bg-success-500/25 text-success-700 dark:text-success-400 rounded-lg text-[11px] font-medium text-center transition-colors">
                        WA Sapa
                    </a>
                    <a href="https://wa.me/{{ $c->phone }}?text={{ $msgPromo }}" target="_blank"
                       class="py-1.5 bg-brand-50 hover:bg-brand-100 dark:bg-brand-500/15 dark:hover:bg-brand-500/25 text-brand-700 dark:text-brand-300 rounded-lg text-[11px] font-medium text-center transition-colors">
                        WA Promo
                    </a>
                    <a href="{{ route('seller.crm.detail', $c->id) }}"
                       class="py-1.5 bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-lg text-[11px] font-medium text-center transition-colors">
                        Rincian &rarr;
                    </a>
                </div>
                <div class="flex justify-end items-center gap-3 pt-1">
                    <button type="button" onclick="openEditCustomerModal({{ json_encode($c) }})" class="text-gray-500 hover:text-brand-600 dark:text-gray-400 dark:hover:text-brand-400 text-[11px] font-medium">
                        Edit
                    </button>
                    <form action="{{ route('seller.crm.customer.destroy', $c->id) }}" method="POST" onsubmit="return confirm('Hapus member {{ $c->name }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-error-600 hover:text-error-700 dark:text-error-400 text-[11px] font-medium">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-white dark:bg-gray-900 p-6 rounded-2xl border border-gray-200 dark:border-gray-800 text-center text-xs text-gray-400 dark:text-gray-500">
                Belum ada member terdaftar.
            </div>
        @endforelse
    </div>

    <!-- Desktop Table -->
    <div class="hidden sm:block bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-800 flex items-center justify-between">
            <h3 class="font-semibold text-gray-900 dark:text-white text-sm">Daftar Member &amp; Loyalitas Kedai</h3>
            <span class="text-xs text-gray-500 dark:text-gray-400">Urut berdasarkan akumulasi poin tertinggi</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-gray-600 dark:text-gray-300">
                <thead class="bg-gray-50 dark:bg-gray-800/60 text-gray-500 dark:text-gray-400 font-medium uppercase text-[11px] tracking-wider border-b border-gray-200 dark:border-gray-800">
                    <tr>
                        <th class="py-3 px-5">Nama Pelanggan</th>
                        <th class="py-3 px-4">No. WhatsApp</th>
                        <th class="py-3 px-4 text-center">Tingkatan (Tier)</th>
                        <th class="py-3 px-4 text-center">Total Belanja</th>
                        <th class="py-3 px-4 text-center">Total Poin / Stamp</th>
                        <th class="py-3 px-5 text-right">Aksi &amp; Pemasaran WA</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse($customers as $c)
                        @php
                            $msgThankYou = rawurlencode(str_replace(
                                ['{name}', '{store}', '{points}'],
                                [$c->name, config('beverage.store.name'), $c->total_points],
                                $waTemplates['thank_you'] ?? 'Terima kasih telah berbelanja!'
                            ));
                            $msgPromo = rawurlencode(str_replace(
                                ['{name}', '{store}'],
                                [$c->name, config('beverage.store.name')],
                                $waTemplates['promo_friday'] ?? 'Ada promo menarik untuk Anda!'
                            ));
                        @endphp
                        <tr class="hover:bg-gray-50/70 dark:hover:bg-white/[0.02] transition-colors">
                            <td class="py-3 px-5 font-medium text-gray-900 dark:text-white">
                                <a href="{{ route('seller.crm.detail', $c->id) }}" class="hover:text-brand-600 dark:hover:text-brand-400 hover:underline">
                                    {{ $c->name }}
                                </a>
                            </td>
                            <td class="py-3 px-4 font-mono text-gray-600 dark:text-gray-300">{{ $c->phone_local }}</td>
                            <td class="py-3 px-4 text-center">
                                @if($c->tier === 'VIP')
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-brand-50 text-brand-700 dark:bg-brand-500/15 dark:text-brand-300">VIP</span>
                                @elseif($c->tier === 'Gold')
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-400">Gold</span>
                                @elseif($c->tier === 'Silver')
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300">Silver</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400">Bronze</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center font-medium text-gray-800 dark:text-gray-200 tabular-nums">
                                {{ $c->transactions_count }}x Kunjungan
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2.5 py-0.5 bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-white font-semibold rounded-md border border-gray-200 dark:border-gray-700 tabular-nums">
                                    {{ $c->total_points }} Stamp
                                </span>
                            </td>
                            <td class="py-3 px-5 text-right space-x-1">
                                <a href="https://wa.me/{{ $c->phone }}?text={{ $msgThankYou }}" target="_blank"
                                   class="inline-flex px-2.5 py-1 bg-success-50 hover:bg-success-100 dark:bg-success-500/15 dark:hover:bg-success-500/25 text-success-700 dark:text-success-400 rounded-md text-[11px] font-medium transition-colors">
                                    WA Sapa
                                </a>
                                <a href="https://wa.me/{{ $c->phone }}?text={{ $msgPromo }}" target="_blank"
                                   class="inline-flex px-2.5 py-1 bg-brand-50 hover:bg-brand-100 dark:bg-brand-500/15 dark:hover:bg-brand-500/25 text-brand-700 dark:text-brand-300 rounded-md text-[11px] font-medium transition-colors">
                                    Promo
                                </a>
                                <a href="{{ route('seller.crm.detail', $c->id) }}"
                                   class="inline-flex px-2.5 py-1 bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-md text-[11px] font-medium transition-colors">
                                    Rincian &rarr;
                                </a>
                                <button type="button" onclick="openEditCustomerModal({{ json_encode($c) }})" class="p-1.5 text-gray-400 hover:text-brand-600 dark:hover:text-brand-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded transition-colors inline-flex align-middle" title="Edit Member">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <form action="{{ route('seller.crm.customer.destroy', $c->id) }}" method="POST" onsubmit="return confirm('Hapus member {{ $c->name }}?')" class="inline-block align-middle">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-gray-400 hover:text-error-600 dark:hover:text-error-400 hover:bg-error-50 dark:hover:bg-error-500/10 rounded transition-colors inline-flex" title="Hapus Member">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-gray-400 dark:text-gray-500">Belum ada pelanggan yang terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Pelanggan -->
<div id="modalCustomer" class="fixed inset-0 bg-gray-950/60 backdrop-blur-xs z-50 hidden flex items-end sm:items-center justify-center p-0 sm:p-4">
    <div class="bg-white dark:bg-gray-900 rounded-t-2xl sm:rounded-2xl max-w-md w-full p-5 sm:p-6 shadow-xl border border-gray-200 dark:border-gray-800 space-y-3.5 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center border-b border-gray-200 dark:border-gray-800 pb-3">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Tambah Member Baru Kedai</h3>
            <button onclick="closeModal('modalCustomer')" class="text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 font-bold p-1">✕</button>
        </div>
        <form action="{{ route('seller.crm.customer') }}" method="POST" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Lengkap Pelanggan *</label>
                <input type="text" name="name" required placeholder="Contoh: Rina Amelia"
                       class="w-full px-3 py-2 bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-lg text-gray-900 dark:text-white focus:outline-none focus:border-brand-500">
            </div>
            <div>
                <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Nomor WhatsApp *</label>
                <input type="text" name="phone" required placeholder="08xxxxxxxxxx"
                       class="w-full px-3 py-2 bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-lg text-gray-900 dark:text-white focus:outline-none focus:border-brand-500">
            </div>
            <div>
                <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Email (Opsional)</label>
                <input type="email" name="email" placeholder="nama@gmail.com"
                       class="w-full px-3 py-2 bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-lg text-gray-900 dark:text-white focus:outline-none focus:border-brand-500">
            </div>
            <div class="pt-2 flex gap-2">
                <button type="button" onclick="closeModal('modalCustomer')" class="flex-1 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium rounded-lg">Batal</button>
                <button type="submit" class="flex-1 py-2.5 bg-brand-500 hover:bg-brand-600 text-white font-semibold rounded-lg">Simpan Member</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Pelanggan -->
<div id="modalEditCustomer" class="fixed inset-0 bg-gray-950/60 backdrop-blur-xs z-50 hidden flex items-end sm:items-center justify-center p-0 sm:p-4">
    <div class="bg-white dark:bg-gray-900 rounded-t-2xl sm:rounded-2xl max-w-md w-full p-5 sm:p-6 shadow-xl border border-gray-200 dark:border-gray-800 space-y-3.5 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center border-b border-gray-200 dark:border-gray-800 pb-3">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Edit Data Member Kedai</h3>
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
