@extends('layouts.student')

@section('title', 'Keranjang Belanja')
@section('page-heading', 'Keranjang Belanja')

@section('content')

    @php
        $total = 0;
        $totalUnits = 0;
        $cartHasUnavailableItems = false;
        $validItemCount = 0;
        $preparedItems = [];

        $typeLabels = [
            'goods' => 'Barang',
            'service' => 'Jasa',
            'bundle' => 'Bundle',
        ];

        $typeDots = [
            'goods' => 'bg-[#08BDB5]',
            'service' => 'bg-sky-500',
            'bundle' => 'bg-[#087F83]',
        ];

        foreach ($cart->items as $item) {
            $product = $item->product;

            if (!$product) {
                $cartHasUnavailableItems = true;
                $preparedItems[] = [
                    'item' => $item,
                    'product' => null,
                ];
                continue;
            }

            $subtotal = $product->price * $item->quantity;
            $total += $subtotal;
            $totalUnits += $item->quantity;
            $validItemCount++;

            $primaryImage =
                $product->images->firstWhere('is_primary', true)
                ?? $product->images->first();

            $availableStock = $product->available_stock;

            $storeIsActive = $product->store && $product->store->status === 'active';
            $productIsPublished = $product->status === 'published';
            $stockIsSufficient = $product->type === 'service'
                || ($availableStock !== null && $availableStock >= $item->quantity);

            $isAvailable = $storeIsActive && $productIsPublished && $stockIsSufficient;

            if (!$isAvailable) {
                $cartHasUnavailableItems = true;
            }

            $preparedItems[] = [
                'item' => $item,
                'product' => $product,
                'subtotal' => $subtotal,
                'primaryImage' => $primaryImage,
                'availableStock' => $availableStock,
                'storeIsActive' => $storeIsActive,
                'productIsPublished' => $productIsPublished,
                'isAvailable' => $isAvailable,
            ];
        }
    @endphp

    <style>
        /* Sembunyikan spinner bawaan input number di stepper kuantitas */
        .gradexia-qty-input::-webkit-outer-spin-button,
        .gradexia-qty-input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        .gradexia-qty-input {
            -moz-appearance: textfield;
        }
    </style>

    <div class="space-y-6">

        {{-- Header Keranjang --}}
        <div
            class="relative overflow-hidden rounded-3xl border border-[#E7ECEC] bg-white px-6 py-6 sm:px-8 sm:py-7">

            {{-- Dekorasi latar halus --}}
            <div
                class="pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full bg-[#08BDB5]/10 blur-3xl">
            </div>
            <div
                class="pointer-events-none absolute -bottom-20 right-1/4 h-40 w-40 rounded-full bg-[#087F83]/[0.06] blur-3xl">
            </div>
            <div class="pointer-events-none absolute inset-y-0 right-0 hidden w-56 opacity-[0.35] sm:block"
                style="background-image: radial-gradient(circle at 1px 1px, #08BDB5 1px, transparent 0); background-size: 20px 20px; -webkit-mask-image: linear-gradient(to left, rgba(0,0,0,0.9), transparent); mask-image: linear-gradient(to left, rgba(0,0,0,0.9), transparent);">
            </div>

            <div class="relative z-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div class="min-w-0">
                    <div
                        class="mb-2.5 inline-flex items-center gap-2 rounded-full border border-[#C6EAE4] bg-[#E8F8F6] px-3 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-[#087F83]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#08BDB5]"></span>
                        Gradexia Marketplace
                    </div>

                    <h1 class="font-heading text-2xl font-extrabold tracking-tight text-[#182B30] sm:text-3xl">
                        Keranjang Belanja<span class="text-[#08BDB5]">.</span>
                    </h1>

                    <span class="mt-1.5 block max-w-xl text-sm leading-relaxed text-[#6B7D82]">
                        Periksa kembali produk, layanan, dan jumlah pembelian sebelum melanjutkan ke checkout.
                    </span>
                </div>

                @if ($validItemCount > 0)
                    <div
                        class="inline-flex w-fit shrink-0 items-center gap-2 rounded-full border border-[#E7ECEC] bg-[#F8FAFA] px-4 py-2 text-xs font-bold text-[#52666A]">
                        <svg class="h-4 w-4 text-[#087F83]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="8" cy="21" r="1" />
                            <circle cx="19" cy="21" r="1" />
                            <path
                                d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                        </svg>
                        <span>{{ $validItemCount }} produk &bull; {{ $totalUnits }} item</span>
                    </div>
                @endif
            </div>
        </div>

        {{-- Alert Sukses --}}
        @if (session('success'))
            <div
                class="flex items-center gap-3 rounded-2xl border border-[#C6EAE4] bg-[#E8F8F6] px-4 py-3.5 text-sm font-medium text-[#087F83]">
                <div
                    class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#08BDB5]/15 text-[#087F83]">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 6 9 17l-5-5" />
                    </svg>
                </div>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- Alert Error Session --}}
        @if (session('error'))
            <div
                class="flex items-center gap-3 rounded-2xl border border-red-200 bg-red-50/90 px-4 py-3.5 text-sm font-medium text-red-700">
                <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" x2="12" y1="8" y2="12" />
                        <line x1="12" x2="12.01" y1="16" y2="16" />
                    </svg>
                </div>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{-- Alert Error Validasi --}}
        @if ($errors->any())
            <div class="rounded-2xl border border-red-200 bg-red-50/90 p-4 text-sm text-red-700">
                <div class="flex items-start gap-3">
                    <div
                        class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" x2="12" y1="8" y2="12" />
                            <line x1="12" x2="12.01" y1="16" y2="16" />
                        </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <span class="block font-bold leading-snug text-red-800">
                            Ada data yang perlu diperbaiki:
                        </span>
                        <ul class="mt-1.5 list-inside list-disc space-y-1 text-xs leading-relaxed text-red-700 sm:text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        @if ($cart->items->isEmpty())

            {{-- Keranjang Kosong --}}
            <div
                class="flex flex-col items-center justify-center rounded-3xl border border-[#E7ECEC] bg-white px-6 py-16 text-center sm:py-20">
                <div
                    class="mb-5 flex h-20 w-20 items-center justify-center rounded-3xl border border-[#C6EAE4] bg-[#E8F8F6] text-[#087F83]">
                    <svg class="h-9 w-9" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="8" cy="21" r="1" />
                        <circle cx="19" cy="21" r="1" />
                        <path
                            d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                    </svg>
                </div>

                <h2 class="font-heading text-xl font-extrabold tracking-tight text-[#182B30] sm:text-2xl">
                    Keranjang Masih Kosong<span class="text-[#08BDB5]">.</span>
                </h2>

                <span class="mt-2 block max-w-sm text-sm leading-relaxed text-[#6B7D82]">
                    Yuk, temukan produk, jasa, atau paket bundle yang kamu butuhkan dari mahasiswa Gradexia.
                </span>

                <a href="{{ route('marketplace.index') }}"
                    class="mt-7 inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#08BDB5] to-[#087F83] px-7 py-3 text-sm font-bold text-white shadow-lg shadow-[#08BDB5]/25 transition-all hover:-translate-y-0.5 hover:from-[#087F83] hover:to-[#044B4E] hover:shadow-[#087F83]/30">
                    <span>Jelajahi Marketplace</span>
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14" />
                        <path d="m12 5 7 7-7 7" />
                    </svg>
                </a>
            </div>

        @else

            <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-12">

                {{-- Daftar Produk --}}
                <div class="min-w-0 space-y-4 {{ $validItemCount > 0 ? 'xl:col-span-8' : 'xl:col-span-12' }}">

                    @foreach ($preparedItems as $entry)
                        @php
                            $item = $entry['item'];
                            $product = $entry['product'];
                        @endphp

                        @if (!$product)
                            {{-- Item tidak lagi tersedia (produk terhapus) --}}
                            <div
                                class="flex flex-col justify-between gap-4 rounded-3xl border border-red-200 bg-white p-5 sm:flex-row sm:items-center">
                                <div class="flex items-center gap-4">
                                    <div
                                        class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl border border-red-100 bg-red-50 text-red-500">
                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="10" />
                                            <line x1="12" x2="12" y1="8" y2="12" />
                                            <line x1="12" x2="12.01" y1="16" y2="16" />
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <span class="block text-sm font-bold text-[#182B30]">
                                            Produk Tidak Lagi Tersedia
                                        </span>
                                        <span class="mt-0.5 block text-xs text-red-600">
                                            Item ini sudah dihapus dari marketplace. Hapus dari keranjang untuk
                                            melanjutkan checkout.
                                        </span>
                                    </div>
                                </div>

                                <form method="POST" action="{{ route('account.cart.destroy', $item) }}"
                                    onsubmit="return confirm('Hapus produk dari keranjang?')" class="shrink-0">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-red-200 bg-red-50 px-4 py-2 text-xs font-bold text-red-600 transition hover:bg-red-100">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M3 6h18" />
                                            <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                            <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                        </svg>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </div>
                            @continue
                        @endif

                        @php
                            $subtotal = $entry['subtotal'];
                            $primaryImage = $entry['primaryImage'];
                            $availableStock = $entry['availableStock'];
                            $storeIsActive = $entry['storeIsActive'];
                            $productIsPublished = $entry['productIsPublished'];
                            $isAvailable = $entry['isAvailable'];
                            $canOpenProduct = $storeIsActive && $productIsPublished && filled($product->slug);
                        @endphp

                        <article
                            class="rounded-3xl border bg-white p-4 transition-all sm:p-5 {{ $isAvailable ? 'border-[#E7ECEC] hover:border-[#C6EAE4] hover:shadow-lg hover:shadow-[#087F83]/[0.05]' : 'border-red-200 bg-red-50/[0.15]' }}">

                            <div class="flex flex-col gap-5 sm:flex-row">

                                {{-- Gambar Produk --}}
                                @if ($canOpenProduct)
                                    <a href="{{ route('marketplace.show', $product->slug) }}"
                                        class="group relative h-44 w-full shrink-0 overflow-hidden rounded-2xl bg-[#F4F7F7] sm:h-32 sm:w-32">
                                @else
                                    <div
                                        class="relative h-44 w-full shrink-0 overflow-hidden rounded-2xl bg-[#F4F7F7] sm:h-32 sm:w-32">
                                @endif

                                    @if ($primaryImage)
                                        <img src="{{ asset('storage/' . $primaryImage->image_path) }}"
                                            alt="{{ $product->name }}"
                                            class="h-full w-full object-cover transition duration-300 {{ $canOpenProduct ? 'group-hover:scale-105' : 'opacity-75 grayscale-[20%]' }}"
                                            onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">
                                        <div
                                            class="hidden h-full w-full flex-col items-center justify-center gap-1 text-[#9AA8AB]">
                                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                                                <circle cx="9" cy="9" r="2" />
                                                <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                            </svg>
                                            <span class="text-[11px] font-medium">Tanpa Gambar</span>
                                        </div>
                                    @else
                                        <div
                                            class="flex h-full w-full flex-col items-center justify-center gap-1 text-[#9AA8AB]">
                                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                                                <circle cx="9" cy="9" r="2" />
                                                <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                            </svg>
                                            <span class="text-[11px] font-medium">Tanpa Gambar</span>
                                        </div>
                                    @endif

                                    @if (isset($typeLabels[$product->type]))
                                        <span
                                            class="absolute left-2 top-2 inline-flex items-center gap-1.5 rounded-full bg-white/95 px-2.5 py-0.5 text-[10px] font-bold text-[#182B30] shadow-sm backdrop-blur-sm">
                                            <span
                                                class="h-1.5 w-1.5 rounded-full {{ $typeDots[$product->type] ?? 'bg-[#9AA8AB]' }}"></span>
                                            {{ $typeLabels[$product->type] }}
                                        </span>
                                    @endif

                                @if ($canOpenProduct)
                                    </a>
                                @else
                                    </div>
                                @endif

                                {{-- Informasi & Kontrol Produk --}}
                                <div class="flex min-w-0 flex-1 flex-col">

                                    {{-- Baris Atas: Info + Tombol Hapus --}}
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="min-w-0 flex-1">
                                            <span
                                                class="block truncate text-[11px] font-bold uppercase tracking-[0.06em] text-[#087F83]">
                                                {{ $product->category->name ?? 'Tanpa kategori' }}
                                            </span>

                                            @if ($canOpenProduct)
                                                <a href="{{ route('marketplace.show', $product->slug) }}"
                                                    class="mt-1 block line-clamp-2 font-heading text-base font-bold leading-snug text-[#182B30] transition hover:text-[#087F83]">
                                                    {{ $product->name }}
                                                </a>
                                            @else
                                                <h3
                                                    class="mt-1 line-clamp-2 font-heading text-base font-bold leading-snug text-[#182B30]">
                                                    {{ $product->name }}
                                                </h3>
                                            @endif

                                            <div class="mt-1.5 flex items-center gap-1.5 text-xs text-[#89999C]">
                                                <svg class="h-3.5 w-3.5 shrink-0 text-[#9AA8AB]"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="1.9" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path
                                                        d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7" />
                                                    <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8" />
                                                    <path d="M2 7h20" />
                                                </svg>
                                                <span class="truncate font-medium">
                                                    {{ $product->store->store_name ?? 'Toko tidak tersedia' }}
                                                </span>
                                            </div>
                                        </div>

                                        {{-- Hapus Produk --}}
                                        <form method="POST" action="{{ route('account.cart.destroy', $item) }}"
                                            onsubmit="return confirm('Hapus produk dari keranjang?')"
                                            class="shrink-0">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" aria-label="Hapus {{ $product->name }}"
                                                title="Hapus dari keranjang"
                                                class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border border-[#E7ECEC] bg-[#F8FAFA] text-[#89999C] transition hover:border-red-200 hover:bg-red-50 hover:text-red-500">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M3 6h18" />
                                                    <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>

                                    {{-- Harga Satuan & Status Stok --}}
                                    <div class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-1.5">
                                        <span class="text-sm font-extrabold text-[#087F83]">
                                            Rp{{ number_format($product->price, 0, ',', '.') }}
                                            <span class="text-[11px] font-medium text-[#89999C]">/
                                                {{ $product->type === 'bundle' ? 'paket' : ($product->type === 'service' ? 'layanan' : 'unit') }}</span>
                                        </span>

                                        <span class="h-3 w-px bg-[#E2EAEA]"></span>

                                        @if (!$storeIsActive)
                                            <span
                                                class="inline-flex items-center gap-1.5 text-xs font-semibold text-red-600">
                                                <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                                Toko sedang tidak aktif.
                                            </span>
                                        @elseif (!$productIsPublished)
                                            <span
                                                class="inline-flex items-center gap-1.5 text-xs font-semibold text-red-600">
                                                <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                                Produk tidak lagi tersedia di marketplace.
                                            </span>
                                        @elseif ($product->type === 'service')
                                            <span
                                                class="inline-flex items-center gap-1.5 text-xs font-semibold text-sky-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-sky-500"></span>
                                                Layanan tidak menggunakan stok barang.
                                            </span>
                                        @elseif ($availableStock === null || $availableStock <= 0)
                                            <span
                                                class="inline-flex items-center gap-1.5 text-xs font-semibold text-red-600">
                                                <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                                Stok habis.
                                            </span>
                                        @elseif ($item->quantity > $availableStock)
                                            <span
                                                class="inline-flex items-center gap-1.5 text-xs font-semibold text-red-600">
                                                <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                                Jumlah melebihi stok (tersedia {{ $availableStock }}
                                                {{ $product->type === 'bundle' ? 'paket' : 'unit' }}).
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#087F83]">
                                                <span class="h-1.5 w-1.5 rounded-full bg-[#08BDB5]"></span>
                                                Tersedia {{ $availableStock }}
                                                {{ $product->type === 'bundle' ? 'paket' : 'unit' }}
                                            </span>
                                        @endif
                                    </div>

                                    {{-- Komponen Bundle --}}
                                    @if ($product->type === 'bundle')
                                        <div class="mt-3.5 rounded-2xl border border-[#E7ECEC] bg-[#F8FAFA] p-3.5">
                                            <div
                                                class="mb-2 flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-[0.12em] text-[#52666A]">
                                                <svg class="h-3.5 w-3.5 text-[#087F83]" viewBox="0 0 24 24"
                                                    fill="none" stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="m7.5 4.27 9 5.15" />
                                                    <path
                                                        d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                                    <path d="m3.3 7 8.7 5 8.7-5" />
                                                    <path d="M12 22V12" />
                                                </svg>
                                                <span>Isi Paket Bundle</span>
                                            </div>

                                            <div class="space-y-1.5">
                                                @forelse ($product->bundleItems as $bundleItem)
                                                    <div class="flex items-center justify-between gap-3 text-xs">
                                                        <span class="min-w-0 truncate font-medium text-[#52666A]">
                                                            {{ $bundleItem->component?->name ?? 'Produk tidak tersedia' }}
                                                            <strong class="font-bold text-[#182B30]">×
                                                                {{ $bundleItem->quantity }}</strong>
                                                        </span>
                                                        <span
                                                            class="shrink-0 rounded-full bg-white px-2 py-0.5 text-[11px] font-semibold text-[#89999C] border border-[#E7ECEC]">
                                                            Stok: {{ $bundleItem->component?->stock ?? 0 }}
                                                        </span>
                                                    </div>
                                                @empty
                                                    <span class="block text-xs font-medium text-red-500">
                                                        Komponen bundle tidak tersedia.
                                                    </span>
                                                @endforelse
                                            </div>
                                        </div>
                                    @endif

                                    {{-- Peringatan Item Tidak Tersedia --}}
                                    @if (!$isAvailable)
                                        <div
                                            class="mt-3.5 flex items-start gap-2 rounded-2xl border border-red-200 bg-red-50/80 px-3.5 py-2.5 text-xs leading-relaxed text-red-700">
                                            <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-red-500"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2.2" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <circle cx="12" cy="12" r="10" />
                                                <line x1="12" x2="12" y1="8" y2="12" />
                                                <line x1="12" x2="12.01" y1="16" y2="16" />
                                            </svg>
                                            <span>Produk ini perlu diperbarui sebelum checkout. Silakan ubah jumlah
                                                atau hapus produk dari keranjang.</span>
                                        </div>
                                    @endif

                                    {{-- Baris Bawah: Stepper Kuantitas & Subtotal --}}
                                    <div
                                        class="mt-4 flex flex-col justify-between gap-3 border-t border-[#F0F4F4] pt-4 sm:flex-row sm:items-center">

                                        {{-- Form Ubah Jumlah --}}
                                        <form method="POST" action="{{ route('account.cart.update', $item) }}"
                                            data-qty-form class="flex flex-wrap items-center gap-2.5">
                                            @csrf
                                            @method('PATCH')

                                            <div
                                                class="inline-flex items-center rounded-full border border-[#E2EAEA] bg-[#F8FAFA] p-1">
                                                <button type="button" data-qty-dec aria-label="Kurangi jumlah"
                                                    class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full text-[#52666A] transition hover:bg-white hover:text-[#087F83] hover:shadow-sm disabled:cursor-not-allowed disabled:opacity-40 disabled:hover:bg-transparent disabled:hover:shadow-none">
                                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2.5"
                                                        stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M5 12h14" />
                                                    </svg>
                                                </button>

                                                <input type="number" name="quantity" min="1" max="999"
                                                    value="{{ $item->quantity }}" required data-qty-input
                                                    data-initial-qty="{{ $item->quantity }}"
                                                    aria-label="Jumlah {{ $product->name }}"
                                                    class="gradexia-qty-input w-12 bg-transparent text-center text-sm font-bold text-[#182B30] outline-none">

                                                <button type="button" data-qty-inc aria-label="Tambah jumlah"
                                                    class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full text-[#52666A] transition hover:bg-white hover:text-[#087F83] hover:shadow-sm disabled:cursor-not-allowed disabled:opacity-40 disabled:hover:bg-transparent disabled:hover:shadow-none">
                                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2.5"
                                                        stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M5 12h14" />
                                                        <path d="M12 5v14" />
                                                    </svg>
                                                </button>
                                            </div>

                                            <button type="submit" data-qty-submit
                                                class="inline-flex cursor-pointer items-center justify-center rounded-full border border-[#C6EAE4] bg-[#E8F8F6]/70 px-4 py-2 text-xs font-bold text-[#087F83] transition hover:border-[#08BDB5] hover:bg-[#E8F8F6] disabled:cursor-not-allowed disabled:opacity-60">
                                                Ubah
                                            </button>
                                        </form>

                                        {{-- Subtotal --}}
                                        <div class="flex items-baseline justify-between gap-2 sm:block sm:text-right">
                                            <span
                                                class="block text-[11px] font-semibold uppercase tracking-[0.08em] text-[#89999C]">
                                                Subtotal
                                            </span>
                                            <span class="block text-base font-extrabold text-[#182B30]">
                                                Rp{{ number_format($subtotal, 0, ',', '.') }}
                                            </span>
                                        </div>

                                    </div>

                                </div>

                            </div>

                        </article>
                    @endforeach

                </div>

                {{-- Ringkasan Belanja (Sticky Sidebar) --}}
                @if ($validItemCount > 0)
                    <aside class="min-w-0 space-y-4 xl:sticky xl:top-24 xl:col-span-4">

                        <div class="rounded-3xl border border-[#E7ECEC] bg-white p-6">

                            <div class="mb-5 flex items-center justify-between gap-2 border-b border-[#F0F4F4] pb-4">
                                <h2 class="font-heading text-lg font-extrabold tracking-tight text-[#182B30]">
                                    Ringkasan Belanja<span class="text-[#08BDB5]">.</span>
                                </h2>
                                <span
                                    class="inline-flex items-center rounded-full border border-[#C6EAE4] bg-[#E8F8F6] px-2.5 py-0.5 text-[11px] font-bold text-[#087F83]">
                                    {{ $validItemCount }} produk
                                </span>
                            </div>

                            <div class="space-y-3 text-sm">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-[#6B7D82]">Total Kuantitas</span>
                                    <span class="font-bold text-[#182B30]">{{ $totalUnits }} item</span>
                                </div>

                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-[#6B7D82]">Subtotal Produk</span>
                                    <span class="font-bold text-[#182B30]">
                                        Rp{{ number_format($total, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>

                            <div class="my-5 border-t border-dashed border-[#DCE5E5]"></div>

                            <div class="flex items-center justify-between gap-3">
                                <span class="text-sm font-bold text-[#182B30]">
                                    Total Keranjang
                                </span>
                                <span class="text-2xl font-extrabold tracking-tight text-[#087F83]">
                                    Rp{{ number_format($total, 0, ',', '.') }}
                                </span>
                            </div>

                            <span class="mt-2 block text-xs leading-relaxed text-[#89999C]">
                                Total ini belum termasuk biaya lain jika nantinya diterapkan.
                            </span>

                            {{-- Peringatan Ketersediaan --}}
                            @if ($cartHasUnavailableItems)
                                <div class="mt-5 rounded-2xl border border-amber-200 bg-amber-50/90 p-3.5">
                                    <div class="flex items-start gap-2.5">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-amber-600" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2.2"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path
                                                d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z" />
                                            <path d="M12 9v4" />
                                            <path d="M12 17h.01" />
                                        </svg>
                                        <div class="min-w-0">
                                            <span class="block text-xs font-bold text-amber-800">
                                                Periksa kembali keranjangmu.
                                            </span>
                                            <span class="mt-1 block text-xs leading-relaxed text-amber-700">
                                                Ada produk yang sudah tidak tersedia atau jumlahnya melebihi stok.
                                                Perbarui keranjang sebelum melanjutkan checkout.
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- Tombol Checkout --}}
                            <div class="mt-6 space-y-2.5">
                                @if ($cartHasUnavailableItems)
                                    <button type="button" disabled
                                        class="flex w-full cursor-not-allowed items-center justify-center gap-2 rounded-full bg-[#E7ECEC] px-6 py-3.5 text-sm font-bold text-[#89999C]">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                                            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                        </svg>
                                        <span>Checkout Tidak Tersedia</span>
                                    </button>
                                @else
                                    <a href="{{ route('account.checkout.index') }}"
                                        class="flex w-full items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#08BDB5] to-[#087F83] px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-[#08BDB5]/25 transition-all hover:-translate-y-0.5 hover:from-[#087F83] hover:to-[#044B4E] hover:shadow-[#087F83]/30">
                                        <span>Lanjut ke Checkout</span>
                                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M5 12h14" />
                                            <path d="m12 5 7 7-7 7" />
                                        </svg>
                                    </a>
                                @endif

                                <a href="{{ route('marketplace.index') }}"
                                    class="flex w-full items-center justify-center rounded-full border border-[#E2EAEA] bg-white px-6 py-3 text-sm font-semibold text-[#52666A] transition hover:border-[#08BDB5]/50 hover:bg-[#F8FAFA] hover:text-[#087F83]">
                                    Lanjut Belanja
                                </a>
                            </div>

                        </div>

                        {{-- Info Transaksi Kampus --}}
                        <div class="relative overflow-hidden rounded-3xl border border-[#E7ECEC] bg-white p-5">
                            <div
                                class="pointer-events-none absolute -right-10 -top-10 h-24 w-24 rounded-full bg-[#08BDB5]/10 blur-2xl">
                            </div>
                            <div class="relative z-10 flex items-start gap-3">
                                <div
                                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl border border-[#C6EAE4] bg-[#E8F8F6] text-[#087F83]">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
                                        <path d="m9 12 2 2 4-4" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <span class="block text-sm font-bold text-[#182B30]">
                                        Transaksi Sesama Kampus
                                    </span>
                                    <span class="mt-0.5 block text-xs leading-relaxed text-[#6B7D82]">
                                        Pastikan ketersediaan dan catatan pesanan sudah sesuai sebelum mengonfirmasi
                                        checkout.
                                    </span>
                                </div>
                            </div>
                        </div>

                    </aside>
                @endif

            </div>

        @endif

    </div>

    {{-- Stepper Kuantitas Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const forms = document.querySelectorAll('[data-qty-form]');

            forms.forEach(function(form) {
                const input = form.querySelector('[data-qty-input]');
                const decBtn = form.querySelector('[data-qty-dec]');
                const incBtn = form.querySelector('[data-qty-inc]');
                const submitBtn = form.querySelector('[data-qty-submit]');

                if (!input) return;

                const min = parseInt(input.min, 10) || 1;
                const max = parseInt(input.max, 10) || 999;
                const initialQty = parseInt(input.dataset.initialQty, 10) || 1;

                const activeSubmitClasses = [
                    'bg-[#08BDB5]', 'border-[#08BDB5]', 'text-white',
                    'shadow-sm', 'shadow-[#08BDB5]/25', 'hover:bg-[#087F83]', 'hover:border-[#087F83]'
                ];
                const idleSubmitClasses = [
                    'border-[#C6EAE4]', 'bg-[#E8F8F6]/70', 'text-[#087F83]',
                    'hover:border-[#08BDB5]', 'hover:bg-[#E8F8F6]'
                ];

                function syncState() {
                    let val = parseInt(input.value, 10);
                    if (isNaN(val)) val = initialQty;
                    const clamped = Math.min(Math.max(val, min), max);

                    if (decBtn) decBtn.disabled = clamped <= min;
                    if (incBtn) incBtn.disabled = clamped >= max;

                    const isDirty = clamped !== initialQty;
                    if (submitBtn) {
                        if (isDirty) {
                            submitBtn.classList.remove(...idleSubmitClasses);
                            submitBtn.classList.add(...activeSubmitClasses);
                        } else {
                            submitBtn.classList.remove(...activeSubmitClasses);
                            submitBtn.classList.add(...idleSubmitClasses);
                        }
                    }
                }

                decBtn?.addEventListener('click', function() {
                    const current = parseInt(input.value, 10) || min;
                    if (current > min) {
                        input.value = current - 1;
                        syncState();
                    }
                });

                incBtn?.addEventListener('click', function() {
                    const current = parseInt(input.value, 10) || min;
                    if (current < max) {
                        input.value = current + 1;
                        syncState();
                    }
                });

                input.addEventListener('input', syncState);

                input.addEventListener('blur', function() {
                    let val = parseInt(input.value, 10);
                    if (isNaN(val) || val < min) val = min;
                    if (val > max) val = max;
                    input.value = val;
                    syncState();
                });

                form.addEventListener('submit', function() {
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.textContent = 'Menyimpan...';
                    }
                });

                syncState();
            });
        });
    </script>

@endsection