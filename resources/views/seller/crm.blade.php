@extends('layouts.seller')

@section('title', 'CRM & Program Loyalitas Pelanggan')

@section('content')
<div class="space-y-5">
    <!-- Header CRM -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-lg sm:text-xl font-bold text-stone-900 tracking-tight">Customer Relationship Management (CRM)</h1>
            <p class="text-xs text-stone-500 mt-0.5">Database member, program kartu stamp loyalitas, dan pemasaran langsung via WhatsApp.</p>
        </div>
        <button onclick="openModal('modalCustomer')" class="px-3.5 py-1.5 bg-amber-700 hover:bg-amber-800 text-white text-xs font-semibold rounded-lg transition-colors self-start sm:self-auto">
            + Tambah Member Baru
        </button>
    </div>

    <!-- Kartu Metrik Member & Loyalitas -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="bg-white rounded-xl p-4 border border-stone-200 flex flex-col justify-between">
            <span class="text-[11px] font-semibold text-stone-500">Total Pelanggan</span>
            <span class="text-lg sm:text-2xl font-bold text-stone-900 block mt-1 tabular-nums">{{ $totalCustomers }} Orang</span>
            <span class="text-[11px] text-stone-500 mt-2 block border-t border-stone-100 pt-2">Member terdaftar</span>
        </div>

        <div class="bg-white rounded-xl p-4 border border-stone-200 flex flex-col justify-between">
            <span class="text-[11px] font-semibold text-stone-500">Poin / Stamp Beredar</span>
            <span class="text-lg sm:text-2xl font-bold text-stone-900 block mt-1 tabular-nums">{{ number_format($totalPointsIssued, 0, ',', '.') }}</span>
            <span class="text-[11px] text-stone-500 mt-2 block border-t border-stone-100 pt-2">Potensi reward gratis</span>
        </div>

        <div class="bg-white rounded-xl p-4 border border-stone-200 flex flex-col justify-between">
            <span class="text-[11px] font-semibold text-stone-500">VIP &amp; Gold</span>
            <span class="text-lg sm:text-2xl font-bold text-stone-900 block mt-1 tabular-nums">{{ $vipCount + $goldCount }} Member</span>
            <span class="text-[11px] text-stone-500 mt-2 block border-t border-stone-100 pt-2">Pelanggan setia</span>
        </div>

        <div class="bg-stone-900 rounded-xl p-4 text-white flex flex-col justify-between">
            <span class="text-[11px] font-semibold text-stone-300">Target Hadiah</span>
            <span class="text-base sm:text-xl font-bold text-white block mt-1">10 Stamp = Free 1 Cup</span>
            <span class="text-[11px] text-stone-300 mt-2 block border-t border-stone-700/80 pt-2">Rp 10.000 = 1 Poin</span>
        </div>
    </div>

    <!-- Mobile Card View -->
    <div class="block sm:hidden space-y-3">
        <h3 class="font-bold text-stone-900 text-xs px-1">Daftar Member</h3>
        @forelse($customers as $c)
            @php
                $cleanPhone = preg_replace('/[^0-9]/', '', $c->phone);
                if (str_starts_with($cleanPhone, '0')) {
                    $cleanPhone = '62' . substr($cleanPhone, 1);
                }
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
            <div class="bg-white p-4 rounded-xl border border-stone-200 space-y-2.5">
                <div class="flex justify-between items-start">
                    <div>
                        <a href="{{ route('seller.crm.detail', $c->id) }}" class="font-bold text-stone-900 text-sm hover:text-amber-800 block">
                            {{ $c->name }}
                        </a>
                        <span class="text-xs font-mono text-stone-500">{{ $c->phone }}</span>
                    </div>
                    <div>
                        @if($c->tier === 'VIP')
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-stone-900 text-amber-400">VIP</span>
                        @elseif($c->tier === 'Gold')
                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">Gold</span>
                        @elseif($c->tier === 'Silver')
                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-stone-100 text-stone-700 border border-stone-200">Silver</span>
                        @else
                            <span class="px-2 py-0.5 rounded text-[10px] font-medium bg-stone-50 text-stone-600 border border-stone-200">Bronze</span>
                        @endif
                    </div>
                </div>

                <div class="flex justify-between items-center text-xs py-1.5 border-y border-stone-100 text-stone-600 tabular-nums">
                    <span>Total Belanja: <strong>{{ $c->transactions_count }}x</strong></span>
                    <span>Stamp: <strong class="text-stone-900">{{ $c->total_points }} Poin</strong></span>
                </div>

                <div class="grid grid-cols-3 gap-1.5 pt-1">
                    <a href="https://wa.me/{{ $cleanPhone }}?text={{ $msgThankYou }}" target="_blank"
                       class="py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 rounded-lg text-[11px] font-semibold text-center transition-colors">
                        WA Sapa
                    </a>
                    <a href="https://wa.me/{{ $cleanPhone }}?text={{ $msgPromo }}" target="_blank"
                       class="py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-900 border border-amber-200 rounded-lg text-[11px] font-semibold text-center transition-colors">
                        WA Promo
                    </a>
                    <a href="{{ route('seller.crm.detail', $c->id) }}"
                       class="py-1.5 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-lg text-[11px] font-semibold text-center transition-colors">
                        Rincian &rarr;
                    </a>
                </div>
                <div class="flex justify-end items-center space-x-3 pt-1">
                    <button type="button" onclick="openEditCustomerModal({{ json_encode($c) }})" class="text-stone-500 hover:text-amber-800 text-[11px] font-semibold">
                        Edit
                    </button>
                    <form action="{{ route('seller.crm.customer.destroy', $c->id) }}" method="POST" onsubmit="return confirm('Hapus member {{ $c->name }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-rose-600 hover:text-rose-800 text-[11px] font-semibold">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-white p-6 rounded-xl border border-stone-200 text-center text-xs text-stone-400">
                Belum ada member terdaftar.
            </div>
        @endforelse
    </div>

    <!-- Desktop Table -->
    <div class="hidden sm:block bg-white rounded-xl border border-stone-200 overflow-hidden">
        <div class="p-4 border-b border-stone-100 flex items-center justify-between">
            <h3 class="font-bold text-stone-900 text-sm">Daftar Member &amp; Loyalitas Kedai</h3>
            <span class="text-xs text-stone-500">Urut berdasarkan akumulasi poin tertinggi</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-stone-600">
                <thead class="bg-stone-50 text-stone-500 font-semibold uppercase text-[10px] tracking-wider border-b border-stone-200">
                    <tr>
                        <th class="py-3 px-4">Nama Pelanggan</th>
                        <th class="py-3 px-4">No. WhatsApp</th>
                        <th class="py-3 px-4 text-center">Tingkatan (Tier)</th>
                        <th class="py-3 px-4 text-center">Total Belanja</th>
                        <th class="py-3 px-4 text-center">Total Poin / Stamp</th>
                        <th class="py-3 px-4 text-right">Aksi &amp; Pemasaran WA</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($customers as $c)
                        @php
                            $cleanPhone = preg_replace('/[^0-9]/', '', $c->phone);
                            if (str_starts_with($cleanPhone, '0')) {
                                $cleanPhone = '62' . substr($cleanPhone, 1);
                            }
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
                        <tr class="hover:bg-stone-50/70 transition-colors">
                            <td class="py-3 px-4 font-semibold text-stone-900">
                                <a href="{{ route('seller.crm.detail', $c->id) }}" class="hover:text-amber-800 hover:underline">
                                    {{ $c->name }}
                                </a>
                            </td>
                            <td class="py-3 px-4 font-mono text-stone-600">{{ $c->phone }}</td>
                            <td class="py-3 px-4 text-center">
                                @if($c->tier === 'VIP')
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-stone-900 text-amber-400">VIP</span>
                                @elseif($c->tier === 'Gold')
                                    <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">Gold</span>
                                @elseif($c->tier === 'Silver')
                                    <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-stone-100 text-stone-700 border border-stone-200">Silver</span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-[10px] font-medium bg-stone-50 text-stone-600 border border-stone-200">Bronze</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center font-semibold text-stone-800 tabular-nums">
                                {{ $c->transactions_count }}x Kunjungan
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2.5 py-0.5 bg-stone-100 text-stone-900 font-semibold rounded border border-stone-200 tabular-nums">
                                    {{ $c->total_points }} Stamp
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right space-x-1">
                                <a href="https://wa.me/{{ $cleanPhone }}?text={{ $msgThankYou }}" target="_blank"
                                   class="inline-flex px-2 py-1 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 rounded text-[11px] font-semibold transition-colors">
                                    WA Sapa
                                </a>
                                <a href="https://wa.me/{{ $cleanPhone }}?text={{ $msgPromo }}" target="_blank"
                                   class="inline-flex px-2 py-1 bg-amber-50 hover:bg-amber-100 text-amber-900 border border-amber-200 rounded text-[11px] font-semibold transition-colors">
                                    Promo
                                </a>
                                <a href="{{ route('seller.crm.detail', $c->id) }}"
                                   class="inline-flex px-2 py-1 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded text-[11px] font-semibold transition-colors">
                                    Rincian &rarr;
                                </a>
                                <button type="button" onclick="openEditCustomerModal({{ json_encode($c) }})" class="p-1 text-stone-400 hover:text-amber-800 hover:bg-stone-100 rounded transition-colors inline-flex align-middle" title="Edit Member">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <form action="{{ route('seller.crm.customer.destroy', $c->id) }}" method="POST" onsubmit="return confirm('Hapus member {{ $c->name }}?')" class="inline-block align-middle">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1 text-stone-400 hover:text-rose-600 hover:bg-rose-50 rounded transition-colors inline-flex" title="Hapus Member">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-stone-400">Belum ada pelanggan yang terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Pelanggan -->
<div id="modalCustomer" class="fixed inset-0 bg-stone-900/50 backdrop-blur-xs z-50 hidden flex items-end sm:items-center justify-center p-0 sm:p-4">
    <div class="bg-white rounded-t-2xl sm:rounded-xl max-w-md w-full p-5 sm:p-6 shadow-xl border border-stone-200 space-y-3.5 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center border-b border-stone-100 pb-2.5">
            <h3 class="text-sm font-bold text-stone-900">Tambah Member Baru Kedai</h3>
            <button onclick="closeModal('modalCustomer')" class="text-stone-400 hover:text-stone-700 font-bold p-1">✕</button>
        </div>
        <form action="{{ route('seller.crm.customer') }}" method="POST" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block font-semibold text-stone-700 mb-1">Nama Lengkap Pelanggan *</label>
                <input type="text" name="name" required placeholder="Contoh: Rina Amelia"
                       class="w-full px-3 py-2 border border-stone-200 rounded-lg focus:outline-none focus:border-amber-700">
            </div>
            <div>
                <label class="block font-semibold text-stone-700 mb-1">Nomor WhatsApp *</label>
                <input type="text" name="phone" required placeholder="08xxxxxxxxxx"
                       class="w-full px-3 py-2 border border-stone-200 rounded-lg focus:outline-none focus:border-amber-700">
            </div>
            <div>
                <label class="block font-semibold text-stone-700 mb-1">Email (Opsional)</label>
                <input type="email" name="email" placeholder="nama@gmail.com"
                       class="w-full px-3 py-2 border border-stone-200 rounded-lg focus:outline-none focus:border-amber-700">
            </div>
            <div class="pt-2 flex space-x-2">
                <button type="button" onclick="closeModal('modalCustomer')" class="flex-1 py-2.5 bg-stone-100 hover:bg-stone-200 text-stone-700 font-semibold rounded-lg">Batal</button>
                <button type="submit" class="flex-1 py-2.5 bg-amber-700 hover:bg-amber-800 text-white font-semibold rounded-lg">Simpan Member</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Pelanggan -->
<div id="modalEditCustomer" class="fixed inset-0 bg-stone-900/50 backdrop-blur-xs z-50 hidden flex items-end sm:items-center justify-center p-0 sm:p-4">
    <div class="bg-white rounded-t-2xl sm:rounded-xl max-w-md w-full p-5 sm:p-6 shadow-xl border border-stone-200 space-y-3.5 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center border-b border-stone-100 pb-2.5">
            <h3 class="text-sm font-bold text-stone-900">Edit Data Member Kedai</h3>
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
        document.getElementById('editCustomerPhone').value = customer.phone;
        document.getElementById('editCustomerEmail').value = customer.email || '';
        openModal('modalEditCustomer');
    }
</script>
@endpush
@endsection
