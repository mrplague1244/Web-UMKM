@extends('layouts.seller')

@section('title', 'Kasir POS Minuman')

@section('content')
@if($activeShift)
    <div class="mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-xl px-4 py-2.5 text-xs">
        <div class="flex items-center space-x-2 min-w-0">
            <span class="w-2 h-2 rounded-full bg-emerald-500 flex-shrink-0"></span>
            <span class="font-semibold flex-shrink-0">Kas terbuka</span>
            <span class="text-emerald-700 truncate">
                sejak {{ $activeShift->opened_at->format('H:i') }} · kas awal
                Rp {{ number_format($activeShift->opening_cash, 0, ',', '.') }}
            </span>
        </div>
        <a href="{{ route('seller.shift') }}" class="font-semibold text-emerald-900 hover:underline flex-shrink-0">
            Tutup Kas &rarr;
        </a>
    </div>
@else
    <div class="mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 bg-amber-50 border border-amber-200 text-amber-900 rounded-xl px-4 py-2.5 text-xs">
        <div class="flex items-center space-x-2 min-w-0">
            <svg class="w-4 h-4 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <span class="font-semibold">Kas belum dibuka.</span>
            <span class="text-amber-800">Buka kas dulu sebelum memproses transaksi.</span>
        </div>
        <a href="{{ route('seller.shift') }}" class="font-semibold text-amber-900 hover:underline flex-shrink-0">
            Buka Kas &rarr;
        </a>
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
    <!-- Kolom Kiri: Katalog Menu Minuman -->
    <div class="lg:col-span-7 xl:col-span-8 space-y-4">
        <!-- Search Bar & Filter Kategori -->
        <div class="space-y-3">
            <!-- Instant Search Input -->
            <div class="relative">
                <svg class="w-4 h-4 text-stone-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text"
                       id="posSearchInput"
                       placeholder="Cari menu minuman... (tekan /)"
                       autocomplete="off"
                       oninput="filterPosProducts()"
                       class="w-full pl-10 pr-9 py-2.5 bg-white border border-stone-200 rounded-xl text-xs sm:text-sm text-stone-900 placeholder-stone-400 focus:outline-none focus:border-amber-700 focus:ring-1 focus:ring-amber-700 transition-colors">
                <button type="button"
                        id="posSearchClear"
                        onclick="clearPosSearch()"
                        class="hidden absolute right-3 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-700 text-xs font-bold p-1"
                        title="Hapus pencarian">
                    ✕
                </button>
            </div>

            <!-- Kategori Filter Tabs -->
            <div class="flex items-center space-x-1.5 overflow-x-auto pb-1 no-scrollbar">
                <a href="{{ route('seller.pos', ['category' => 'all']) }}"
                   class="px-3 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap transition-colors {{ $selectedCategory === 'all' ? 'bg-stone-900 text-white' : 'bg-white text-stone-600 hover:bg-stone-100 border border-stone-200' }}">
                    Semua Menu
                </a>
                @foreach($categories as $catKey => $catLabel)
                    <a href="{{ route('seller.pos', ['category' => $catKey]) }}"
                       class="px-3 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap transition-colors {{ $selectedCategory === $catKey ? 'bg-stone-900 text-white' : 'bg-white text-stone-600 hover:bg-stone-100 border border-stone-200' }}">
                        {{ $catKey }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Grid Menu Minuman -->
        <div id="posProductGrid" class="grid grid-cols-2 sm:grid-cols-2 xl:grid-cols-3 gap-3">
            @forelse($products as $product)
                <div class="pos-product-card bg-white rounded-xl p-3.5 border border-stone-200 hover:border-amber-700/60 transition-colors flex flex-col justify-between group"
                     data-name="{{ strtolower($product->name . ' ' . $product->category . ' ' . ($product->description ?? '')) }}">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <span class="text-[11px] font-medium text-stone-500 truncate">
                                {{ $product->category }}
                            </span>
                            @if($product->recipes->isNotEmpty())
                                <span class="text-[10px] text-stone-400 hidden sm:inline" title="Stok bahan terhubung otomatis">
                                    Resep
                                </span>
                            @endif
                        </div>

                        <h3 class="font-bold text-stone-900 text-xs sm:text-sm group-hover:text-amber-800 transition-colors line-clamp-2 leading-snug">
                            {{ $product->name }}
                        </h3>
                        @if($product->description)
                            <p class="text-[11px] text-stone-500 mt-1 line-clamp-1 hidden sm:block">
                                {{ $product->description }}
                            </p>
                        @endif
                    </div>

                    <!-- Harga & Tombol Tambah -->
                    <div class="mt-3 pt-2.5 border-t border-stone-100 flex items-center justify-between gap-2">
                        <span class="text-xs sm:text-sm font-bold text-stone-900 tabular-nums">
                            Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                        </span>
                        <button type="button"
                                onclick="openVariantModal({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->selling_price }})"
                                class="px-2.5 py-1.5 bg-amber-700 hover:bg-amber-800 active:scale-95 text-white font-semibold text-[11px] sm:text-xs rounded-lg transition-all">
                            + Tambah
                        </button>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-xl p-8 text-center border border-stone-200">
                    <p class="text-stone-500 text-xs sm:text-sm">Belum ada menu minuman pada kategori ini.</p>
                </div>
            @endforelse

            <!-- Empty state for instant search -->
            <div id="posSearchEmpty" class="hidden col-span-full bg-white rounded-xl p-8 text-center border border-stone-200">
                <p class="text-stone-500 text-xs sm:text-sm">Tidak ada menu yang cocok dengan pencarian Anda.</p>
                <button type="button" onclick="clearPosSearch()" class="mt-2 text-xs font-semibold text-amber-800 hover:underline">
                    Tampilkan semua menu
                </button>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Keranjang Pesanan Kasir (Desktop & Tablet) -->
    <div class="hidden lg:block lg:col-span-5 xl:col-span-4 bg-white rounded-xl p-5 border border-stone-200 sticky top-6">
        <div class="flex items-center justify-between border-b border-stone-100 pb-3 mb-4">
            <div class="flex items-center space-x-2">
                <svg class="w-4 h-4 text-stone-700" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <h2 class="text-sm font-bold text-stone-900">Pesanan Aktif</h2>
            </div>
            <button type="button" onclick="clearCart()" class="text-xs text-stone-400 hover:text-rose-600 font-semibold transition-colors">
                Reset
            </button>
        </div>

        <form action="{{ route('seller.pos.checkout') }}" method="POST" id="checkoutFormDesktop" onsubmit="return validateCheckout('Desktop')">
            @csrf

            <!-- Container Item Keranjang Desktop -->
            <div id="cartItemsContainerDesktop" class="space-y-2.5 max-h-[290px] overflow-y-auto pr-1">
                <div id="emptyCartMessageDesktop" class="py-10 text-center text-stone-400 text-xs">
                    <svg class="w-8 h-8 mx-auto mb-2 text-stone-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    Belum ada item di keranjang.<br>Pilih menu di sebelah kiri.
                </div>
            </div>

            <!-- Kalkulasi Biaya -->
            <div class="mt-4 pt-3 border-t border-stone-100 space-y-1.5 text-xs">
                <div class="flex justify-between text-stone-500">
                    <span>Jumlah Cup</span>
                    <span id="totalCupsTextDesktop" class="font-semibold text-stone-800 tabular-nums">0 cup</span>
                </div>
                <div class="flex justify-between text-stone-500">
                    <span>Potensi Poin Member</span>
                    <span id="potentialPointsTextDesktop" class="font-semibold text-emerald-700 tabular-nums">+0 Poin</span>
                </div>
                <div class="flex justify-between text-sm font-bold text-stone-900 pt-2 border-t border-stone-200">
                    <span>Total Tagihan</span>
                    <span id="totalAmountTextDesktop" class="tabular-nums">Rp 0</span>
                </div>
            </div>

            <!-- Metode Pembayaran -->
            <div class="mt-4 pt-3 border-t border-stone-100">
                <label class="block text-xs font-semibold text-stone-700 mb-2">Metode Pembayaran</label>
                <div class="grid grid-cols-3 gap-2">
                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="cash" checked class="peer sr-only">
                        <div class="py-2 px-2 text-center rounded-lg border border-stone-200 peer-checked:border-amber-700 peer-checked:bg-amber-50 peer-checked:text-amber-900 text-xs font-semibold transition-colors">
                            Tunai
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="qris" class="peer sr-only">
                        <div class="py-2 px-2 text-center rounded-lg border border-stone-200 peer-checked:border-amber-700 peer-checked:bg-amber-50 peer-checked:text-amber-900 text-xs font-semibold transition-colors">
                            QRIS
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="transfer" class="peer sr-only">
                        <div class="py-2 px-2 text-center rounded-lg border border-stone-200 peer-checked:border-amber-700 peer-checked:bg-amber-50 peer-checked:text-amber-900 text-xs font-semibold transition-colors">
                            Transfer
                        </div>
                    </label>
                </div>
            </div>

            <!-- Kalkulator Uang Tunai & Kembalian -->
            <div class="mt-3 bg-stone-50 p-3 rounded-lg border border-stone-200">
                <div class="flex items-center justify-between text-xs mb-2">
                    <label class="font-semibold text-stone-700">Uang Diterima</label>
                    <input type="number" id="cashReceivedInputDesktop" placeholder="0"
                           class="w-28 px-2.5 py-1 text-right font-semibold text-stone-900 bg-white border border-stone-300 rounded-md text-xs tabular-nums focus:outline-none focus:border-amber-700"
                           oninput="calculateChange('Desktop')">
                </div>
                <div class="grid grid-cols-4 gap-1">
                    <button type="button" onclick="setCashExact('Desktop')" class="py-1 bg-white border border-stone-200 hover:bg-stone-100 text-[11px] font-semibold text-stone-700 rounded">
                        Pas
                    </button>
                    <button type="button" onclick="setCash(20000, 'Desktop')" class="py-1 bg-white border border-stone-200 hover:bg-stone-100 text-[11px] font-semibold text-stone-700 rounded">
                        20rb
                    </button>
                    <button type="button" onclick="setCash(50000, 'Desktop')" class="py-1 bg-white border border-stone-200 hover:bg-stone-100 text-[11px] font-semibold text-stone-700 rounded">
                        50rb
                    </button>
                    <button type="button" onclick="setCash(100000, 'Desktop')" class="py-1 bg-white border border-stone-200 hover:bg-stone-100 text-[11px] font-semibold text-stone-700 rounded">
                        100rb
                    </button>
                </div>
                <div class="flex justify-between items-center text-xs mt-2.5 pt-2 border-t border-stone-200">
                    <span class="text-stone-500 font-medium">Kembalian</span>
                    <span id="cashChangeTextDesktop" class="font-bold text-emerald-700 tabular-nums">Rp 0</span>
                </div>
            </div>

            <!-- Opsional: Nomor HP Pelanggan -->
            <div class="mt-3">
                <label class="block text-[11px] font-medium text-stone-600 mb-1">
                    No. WhatsApp Member (Opsional)
                </label>
                <input type="text" name="customer_phone" placeholder="08xxxxxxxxxx"
                       class="w-full px-3 py-1.5 border border-stone-200 rounded-lg text-xs placeholder-stone-400 focus:outline-none focus:border-amber-700">
            </div>

            <!-- Tombol Selesaikan Transaksi -->
            <button type="submit" id="btnCheckoutDesktop" disabled
                    class="w-full mt-4 py-2.5 bg-amber-700 hover:bg-amber-800 disabled:opacity-45 disabled:cursor-not-allowed active:scale-[0.99] text-white font-bold text-xs sm:text-sm rounded-lg transition-all flex items-center justify-center space-x-2">
                <span>Bayar &amp; Cetak Struk</span>
                <span>&rarr;</span>
            </button>
        </form>
    </div>
</div>

<!-- Floating Cart Bar (Smartphone) -->
<div id="mobileFloatingCartBar"
     class="lg:hidden fixed bottom-16 inset-x-3 z-30 hidden bg-stone-900 text-white rounded-xl p-3 shadow-lg border border-stone-700 flex items-center justify-between">
    <div>
        <span id="floatingCartSummary" class="text-[11px] font-medium text-stone-300 block">0 Cup</span>
        <span id="floatingCartTotal" class="text-sm font-bold text-white tabular-nums">Rp 0</span>
    </div>
    <button type="button" onclick="openMobileCartDrawer()"
            class="px-3.5 py-2 bg-amber-600 hover:bg-amber-500 text-white font-bold text-xs rounded-lg active:scale-95 transition-all">
        Lihat Pesanan &rarr;
    </button>
</div>

<!-- Mobile Cart Drawer -->
<div id="mobileCartDrawer" class="lg:hidden fixed inset-0 bg-stone-900/50 backdrop-blur-xs z-50 hidden flex flex-col justify-end">
    <div class="bg-white rounded-t-2xl max-h-[85vh] flex flex-col p-5 shadow-xl border-t border-stone-200">
        <div class="flex items-center justify-between pb-3 border-b border-stone-100">
            <h3 class="font-bold text-stone-900 text-sm">Pesanan Kasir</h3>
            <button type="button" onclick="closeMobileCartDrawer()" class="text-stone-400 hover:text-stone-700 font-bold text-base p-1">✕</button>
        </div>

        <form action="{{ route('seller.pos.checkout') }}" method="POST" id="checkoutFormMobile" onsubmit="return validateCheckout('Mobile')" class="flex flex-col flex-1 overflow-y-auto pt-3">
            @csrf

            <div id="cartItemsContainerMobile" class="space-y-2.5 max-h-[30vh] overflow-y-auto pr-1"></div>

            <div class="mt-3 pt-2.5 border-t border-stone-100 space-y-1 text-xs">
                <div class="flex justify-between text-stone-500">
                    <span>Jumlah Cup</span>
                    <span id="totalCupsTextMobile" class="font-semibold text-stone-800">0 cup</span>
                </div>
                <div class="flex justify-between text-stone-500">
                    <span>Potensi Poin Member</span>
                    <span id="potentialPointsTextMobile" class="font-semibold text-emerald-700">+0 Poin</span>
                </div>
                <div class="flex justify-between text-sm font-bold text-stone-900 pt-1.5 border-t border-stone-200">
                    <span>Total Tagihan</span>
                    <span id="totalAmountTextMobile">Rp 0</span>
                </div>
            </div>

            <div class="mt-3">
                <label class="block text-[11px] font-semibold text-stone-700 mb-1.5">Metode Pembayaran</label>
                <div class="grid grid-cols-3 gap-2">
                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="cash" checked class="peer sr-only">
                        <div class="p-2 text-center rounded-lg border border-stone-200 peer-checked:border-amber-700 peer-checked:bg-amber-50 peer-checked:text-amber-900 text-[11px] font-semibold">
                            Tunai
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="qris" class="peer sr-only">
                        <div class="p-2 text-center rounded-lg border border-stone-200 peer-checked:border-amber-700 peer-checked:bg-amber-50 peer-checked:text-amber-900 text-[11px] font-semibold">
                            QRIS
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="transfer" class="peer sr-only">
                        <div class="p-2 text-center rounded-lg border border-stone-200 peer-checked:border-amber-700 peer-checked:bg-amber-50 peer-checked:text-amber-900 text-[11px] font-semibold">
                            Transfer
                        </div>
                    </label>
                </div>
            </div>

            <div class="mt-2.5 bg-stone-50 p-2.5 rounded-lg border border-stone-200">
                <div class="flex items-center justify-between text-xs mb-1.5">
                    <label class="font-semibold text-stone-700 text-[11px]">Uang Tunai Diterima</label>
                    <input type="number" id="cashReceivedInputMobile" placeholder="0"
                           class="w-24 px-2 py-1 text-right font-semibold text-stone-900 bg-white border border-stone-300 rounded text-xs"
                           oninput="calculateChange('Mobile')">
                </div>
                <div class="flex space-x-1">
                    <button type="button" onclick="setCashExact('Mobile')" class="flex-1 py-1 bg-white border border-stone-200 text-[10px] font-semibold rounded">Pas</button>
                    <button type="button" onclick="setCash(20000, 'Mobile')" class="flex-1 py-1 bg-white border border-stone-200 text-[10px] font-semibold rounded">20rb</button>
                    <button type="button" onclick="setCash(50000, 'Mobile')" class="flex-1 py-1 bg-white border border-stone-200 text-[10px] font-semibold rounded">50rb</button>
                    <button type="button" onclick="setCash(100000, 'Mobile')" class="flex-1 py-1 bg-white border border-stone-200 text-[10px] font-semibold rounded">100rb</button>
                </div>
                <div class="flex justify-between items-center text-xs mt-1.5 pt-1.5 border-t border-stone-200">
                    <span class="text-stone-500 font-medium text-[11px]">Kembalian</span>
                    <span id="cashChangeTextMobile" class="font-bold text-emerald-700 text-xs">Rp 0</span>
                </div>
            </div>

            <div class="mt-2">
                <input type="text" name="customer_phone" placeholder="No. WhatsApp Member (Opsional)"
                       class="w-full px-3 py-1.5 border border-stone-200 rounded-lg text-xs">
            </div>

            <button type="submit" id="btnCheckoutMobile"
                    class="w-full mt-3 py-2.5 bg-amber-700 hover:bg-amber-800 active:scale-95 text-white font-bold text-xs rounded-lg">
                Bayar &amp; Cetak Struk &rarr;
            </button>
        </form>
    </div>
</div>

<!-- Modal Pilih Varian Minuman -->
<div id="variantModal" class="fixed inset-0 bg-stone-900/50 backdrop-blur-xs z-50 hidden flex items-end sm:items-center justify-center p-0 sm:p-4">
    <div class="bg-white rounded-t-2xl sm:rounded-xl max-w-md w-full p-5 sm:p-6 shadow-xl border border-stone-200 space-y-4 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center border-b border-stone-100 pb-3">
            <div>
                <h3 id="modalProductName" class="text-sm sm:text-base font-bold text-stone-900">Nama Minuman</h3>
                <p id="modalProductPrice" class="text-xs font-semibold text-amber-800">Rp 0</p>
            </div>
            <button type="button" onclick="closeVariantModal()" class="text-stone-400 hover:text-stone-700 font-bold text-base p-1">✕</button>
        </div>

        <input type="hidden" id="modalProductId">
        <input type="hidden" id="modalBasePrice">

        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1.5">Tingkat Manis (Sugar Level)</label>
            <div class="grid grid-cols-3 gap-1.5">
                @foreach($variants['sugar_levels'] ?? [] as $sKey => $sLabel)
                    <label class="cursor-pointer">
                        <input type="radio" name="modal_sugar" value="{{ $sKey }}" {{ $loop->first ? 'checked' : '' }} class="peer sr-only">
                        <div class="p-2 text-center rounded-lg border border-stone-200 peer-checked:border-amber-700 peer-checked:bg-amber-50 peer-checked:text-amber-900 text-[11px] font-semibold transition-colors">
                            {{ $sKey }}
                        </div>
                    </label>
                @endforeach
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1.5">Tingkat Dingin (Ice Level)</label>
            <div class="grid grid-cols-3 gap-1.5">
                @foreach($variants['ice_levels'] ?? [] as $iKey => $iLabel)
                    <label class="cursor-pointer">
                        <input type="radio" name="modal_ice" value="{{ $iKey }}" {{ $loop->first ? 'checked' : '' }} class="peer sr-only">
                        <div class="p-2 text-center rounded-lg border border-stone-200 peer-checked:border-amber-700 peer-checked:bg-amber-50 peer-checked:text-amber-900 text-[11px] font-semibold transition-colors">
                            {{ $iKey }}
                        </div>
                    </label>
                @endforeach
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1.5">Ekstra Topping (Opsional)</label>
            <div class="grid grid-cols-2 gap-1.5">
                <label class="cursor-pointer">
                    <input type="radio" name="modal_topping" value="" checked class="peer sr-only">
                    <div class="p-2 text-center rounded-lg border border-stone-200 peer-checked:border-amber-700 peer-checked:bg-amber-50 peer-checked:text-amber-900 text-[11px] font-medium">
                        Tanpa Topping
                    </div>
                </label>
                @foreach($variants['toppings'] ?? [] as $tName => $tPrice)
                    <label class="cursor-pointer">
                        <input type="radio" name="modal_topping" value="{{ $tName }}" data-price="{{ $tPrice }}" class="peer sr-only">
                        <div class="p-2 text-center rounded-lg border border-stone-200 peer-checked:border-amber-700 peer-checked:bg-amber-50 peer-checked:text-amber-900 text-[11px] font-medium">
                            {{ $tName }} (+{{ number_format($tPrice, 0, ',', '.') }})
                        </div>
                    </label>
                @endforeach
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1">Catatan Khusus</label>
            <input type="text" id="modalNotes" placeholder="Contoh: Pisah es, jangan terlalu manis"
                   class="w-full px-3 py-2 border border-stone-200 rounded-lg text-xs focus:outline-none focus:border-amber-700">
        </div>

        <div class="pt-2 flex space-x-2">
            <button type="button" onclick="closeVariantModal()" class="flex-1 py-2.5 bg-stone-100 hover:bg-stone-200 text-stone-700 font-semibold text-xs rounded-lg">
                Batal
            </button>
            <button type="button" onclick="confirmAddToCart()" class="flex-1 py-2.5 bg-amber-700 hover:bg-amber-800 text-white font-bold text-xs rounded-lg">
                + Tambah ke Pesanan
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let cart = [];
    let currentModalProduct = null;

    // Instant Search POS
    function filterPosProducts() {
        const input = document.getElementById('posSearchInput');
        const clearBtn = document.getElementById('posSearchClear');
        const emptyState = document.getElementById('posSearchEmpty');
        const cards = document.querySelectorAll('.pos-product-card');
        if (!input) return;

        const keyword = input.value.trim().toLowerCase();
        if (clearBtn) clearBtn.classList.toggle('hidden', keyword.length === 0);

        let visibleCount = 0;
        cards.forEach(card => {
            const haystack = card.dataset.name || '';
            const match = keyword === '' || haystack.includes(keyword);
            card.classList.toggle('hidden', !match);
            if (match) visibleCount++;
        });

        if (emptyState && cards.length > 0) {
            emptyState.classList.toggle('hidden', visibleCount > 0);
        }
    }

    function clearPosSearch() {
        const input = document.getElementById('posSearchInput');
        if (input) {
            input.value = '';
            filterPosProducts();
            input.focus();
        }
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === '/' && document.activeElement.tagName !== 'INPUT' && document.activeElement.tagName !== 'TEXTAREA') {
            const input = document.getElementById('posSearchInput');
            if (input) {
                e.preventDefault();
                input.focus();
            }
        }
    });

    function openVariantModal(productId, productName, productPrice) {
        currentModalProduct = { id: productId, name: productName, price: productPrice };
        document.getElementById('modalProductId').value = productId;
        document.getElementById('modalBasePrice').value = productPrice;
        document.getElementById('modalProductName').innerText = productName;
        document.getElementById('modalProductPrice').innerText = 'Rp ' + Number(productPrice).toLocaleString('id-ID');
        document.getElementById('modalNotes').value = '';

        document.querySelector('input[name="modal_sugar"]:first-of-type').checked = true;
        document.querySelector('input[name="modal_ice"]:first-of-type').checked = true;
        document.querySelector('input[name="modal_topping"][value=""]').checked = true;

        document.getElementById('variantModal').classList.remove('hidden');
    }

    function closeVariantModal() {
        document.getElementById('variantModal').classList.add('hidden');
    }

    function openMobileCartDrawer() {
        document.getElementById('mobileCartDrawer').classList.remove('hidden');
    }

    function closeMobileCartDrawer() {
        document.getElementById('mobileCartDrawer').classList.add('hidden');
    }

    function confirmAddToCart() {
        const productId = document.getElementById('modalProductId').value;
        const productName = document.getElementById('modalProductName').innerText;
        const basePrice = Number(document.getElementById('modalBasePrice').value);

        const sugar = document.querySelector('input[name="modal_sugar"]:checked')?.value || 'Normal (100%)';
        const ice = document.querySelector('input[name="modal_ice"]:checked')?.value || 'Normal Ice';
        const toppingRadio = document.querySelector('input[name="modal_topping"]:checked');
        const topping = toppingRadio?.value || '';
        const toppingPrice = Number(toppingRadio?.dataset?.price || 0);
        const notes = document.getElementById('modalNotes').value.trim();

        const unitPrice = basePrice + toppingPrice;

        const existingIndex = cart.findIndex(item =>
            item.productId == productId &&
            item.sugar === sugar &&
            item.ice === ice &&
            item.topping === topping &&
            item.notes === notes
        );

        if (existingIndex > -1) {
            cart[existingIndex].quantity += 1;
        } else {
            cart.push({
                productId: productId,
                name: productName,
                unitPrice: unitPrice,
                quantity: 1,
                sugar: sugar,
                ice: ice,
                topping: topping,
                notes: notes
            });
        }

        closeVariantModal();
        renderCart();
    }

    function changeQty(index, delta) {
        if (!cart[index]) return;
        cart[index].quantity += delta;
        if (cart[index].quantity <= 0) {
            cart.splice(index, 1);
        }
        renderCart();
    }

    function clearCart() {
        cart = [];
        renderCart();
        closeMobileCartDrawer();
    }

    function renderCart() {
        renderCartTarget('Desktop');
        renderCartTarget('Mobile');

        const floatingBar = document.getElementById('mobileFloatingCartBar');
        if (cart.length > 0) {
            floatingBar.classList.remove('hidden');
            let totalCups = cart.reduce((acc, it) => acc + it.quantity, 0);
            let totalAmount = cart.reduce((acc, it) => acc + (it.unitPrice * it.quantity), 0);

            document.getElementById('floatingCartSummary').innerText = `${totalCups} Cup Minuman`;
            document.getElementById('floatingCartTotal').innerText = 'Rp ' + Number(totalAmount).toLocaleString('id-ID');
        } else {
            floatingBar.classList.add('hidden');
            closeMobileCartDrawer();
        }
    }

    function renderCartTarget(target) {
        const container = document.getElementById('cartItemsContainer' + target);
        const emptyMsg = document.getElementById('emptyCartMessage' + target);
        const btnCheckout = document.getElementById('btnCheckout' + target);

        if (!container) return;

        container.innerHTML = '';

        if (cart.length === 0) {
            if (emptyMsg) {
                container.appendChild(emptyMsg);
                emptyMsg.classList.remove('hidden');
            }
            if (btnCheckout) btnCheckout.disabled = true;
            document.getElementById('totalCupsText' + target).innerText = '0 cup';
            document.getElementById('totalAmountText' + target).innerText = 'Rp 0';
            document.getElementById('potentialPointsText' + target).innerText = '+0 Poin';
            calculateChange(target);
            return;
        }

        let totalAmount = 0;
        let totalCups = 0;

        cart.forEach((item, index) => {
            const subtotal = item.unitPrice * item.quantity;
            totalAmount += subtotal;
            totalCups += item.quantity;

            const div = document.createElement('div');
            div.className = 'p-2.5 bg-stone-50 border border-stone-200 rounded-lg text-xs space-y-1.5';
            div.innerHTML = `
                <div class="flex justify-between items-start gap-2">
                    <div>
                        <strong class="text-stone-900 font-semibold block">${item.name}</strong>
                        <span class="text-[11px] text-stone-500 tabular-nums">Rp ${Number(item.unitPrice).toLocaleString('id-ID')}</span>
                    </div>
                    <span class="font-bold text-stone-900 tabular-nums">Rp ${Number(subtotal).toLocaleString('id-ID')}</span>
                </div>
                <div class="text-[10px] text-stone-500 flex flex-wrap gap-1">
                    <span class="bg-white border border-stone-200 text-stone-600 px-1.5 py-0.5 rounded">${item.ice}</span>
                    <span class="bg-white border border-stone-200 text-stone-600 px-1.5 py-0.5 rounded">${item.sugar}</span>
                    ${item.topping ? `<span class="bg-amber-50 border border-amber-200 text-amber-800 px-1.5 py-0.5 rounded">+${item.topping}</span>` : ''}
                    ${item.notes ? `<span class="italic text-stone-400">"${item.notes}"</span>` : ''}
                </div>
                <div class="flex justify-between items-center pt-1 border-t border-stone-200/80">
                    <div class="flex items-center space-x-1.5">
                        <button type="button" onclick="changeQty(${index}, -1)" class="w-6 h-6 bg-white border border-stone-300 rounded font-bold hover:bg-stone-100 flex items-center justify-center">-</button>
                        <span class="font-semibold text-xs px-1 tabular-nums">${item.quantity}</span>
                        <button type="button" onclick="changeQty(${index}, 1)" class="w-6 h-6 bg-white border border-stone-300 rounded font-bold hover:bg-stone-100 flex items-center justify-center">+</button>
                    </div>
                    <button type="button" onclick="changeQty(${index}, -999)" class="text-stone-400 hover:text-rose-600 text-[11px] font-medium">Hapus</button>
                </div>

                <input type="hidden" name="items[${index}][product_id]" value="${item.productId}">
                <input type="hidden" name="items[${index}][quantity]" value="${item.quantity}">
                <input type="hidden" name="items[${index}][ice_level]" value="${item.ice}">
                <input type="hidden" name="items[${index}][sugar_level]" value="${item.sugar}">
                <input type="hidden" name="items[${index}][topping]" value="${item.topping}">
                <input type="hidden" name="items[${index}][notes]" value="${item.notes}">
            `;
            container.appendChild(div);
        });

        document.getElementById('totalCupsText' + target).innerText = totalCups + ' cup';
        document.getElementById('totalAmountText' + target).innerText = 'Rp ' + Number(totalAmount).toLocaleString('id-ID');

        const points = Math.floor(totalAmount / 10000);
        document.getElementById('potentialPointsText' + target).innerText = '+' + points + ' Poin';

        if (btnCheckout) btnCheckout.disabled = false;
        calculateChange(target);
    }

    function calculateChange(target) {
        const totalText = document.getElementById('totalAmountText' + target).innerText.replace(/[^0-9]/g, '');
        const total = Number(totalText) || 0;
        const cashInput = document.getElementById('cashReceivedInput' + target);
        const cashReceived = Number(cashInput?.value || 0);
        const change = cashReceived - total;

        const changeEl = document.getElementById('cashChangeText' + target);
        if (!changeEl) return;

        if (change >= 0) {
            changeEl.innerText = 'Rp ' + Number(change).toLocaleString('id-ID');
            changeEl.className = 'font-bold text-emerald-700 text-xs tabular-nums';
        } else {
            changeEl.innerText = 'Kurang Rp ' + Number(Math.abs(change)).toLocaleString('id-ID');
            changeEl.className = 'font-bold text-rose-600 text-xs tabular-nums';
        }
    }

    function setCash(amount, target) {
        const input = document.getElementById('cashReceivedInput' + target);
        if (input) input.value = amount;
        calculateChange(target);
    }

    function setCashExact(target) {
        const totalText = document.getElementById('totalAmountText' + target).innerText.replace(/[^0-9]/g, '');
        const input = document.getElementById('cashReceivedInput' + target);
        if (input) input.value = Number(totalText) || 0;
        calculateChange(target);
    }

    function validateCheckout(target) {
        if (!{{ $activeShift ? 'true' : 'false' }}) {
            alert('Kas belum dibuka. Buka kas terlebih dahulu sebelum memproses transaksi.');
            return false;
        }
        if (cart.length === 0) {
            alert('Silakan pilih minimal 1 menu minuman terlebih dahulu!');
            return false;
        }
        return true;
    }
</script>
@endpush
@endsection
