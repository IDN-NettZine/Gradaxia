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
            'bundle' => 'bg-[#043F42]',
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

            $primaryImage = $product->images->firstWhere('is_primary', true) ?? $product->images->first();

            $availableStock = $product->available_stock;

            $storeIsActive = $product->store && $product->store->status === 'active';
            $productIsPublished = $product->status === 'published';
            $stockIsSufficient =
                $product->type === 'service' || ($availableStock !== null && $availableStock >= $item->quantity);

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
        /* ============================================================== */
        /* SCOPED CART STYLES & SMOOTH ANIMATIONS                         */
        /* ============================================================== */
        #gx-cart-root {
            --gx-c-ease: cubic-bezier(0.22, 1, 0.36, 1);
            --gx-c-spring: cubic-bezier(0.16, 1, 0.3, 1);
        }

        /* Sembunyikan spinner bawaan input number */
        #gx-cart-root .gradexia-qty-input::-webkit-outer-spin-button,
        #gx-cart-root .gradexia-qty-input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        #gx-cart-root .gradexia-qty-input {
            -moz-appearance: textfield;
        }

        /* Slide-in reveal (aktif hanya setelah JS siap -> fallback 100% aman) */
        #gx-cart-root.gx-c-anim-ready .gx-c-reveal:not(.gx-c-settled) {
            opacity: 0;
            transform: translate3d(0, 28px, 0) scale(0.988);
            will-change: opacity, transform;
            transition-property: opacity, transform !important;
            transition-duration: 0.68s, 0.80s !important;
            transition-timing-function: var(--gx-c-ease), var(--gx-c-spring) !important;
        }

        #gx-cart-root.gx-c-anim-ready .gx-c-reveal[data-reveal="down"]:not(.gx-c-settled) {
            transform: translate3d(0, -18px, 0) scale(0.99);
        }

        #gx-cart-root.gx-c-anim-ready .gx-c-reveal[data-reveal="right"]:not(.gx-c-settled) {
            transform: translate3d(0, 26px, 0) scale(0.988);
        }

        @media (min-width: 1280px) {
            #gx-cart-root.gx-c-anim-ready .gx-c-reveal[data-reveal="right"]:not(.gx-c-settled) {
                transform: translate3d(32px, 0, 0) scale(0.99);
            }
        }

        #gx-cart-root.gx-c-anim-ready .gx-c-reveal[data-reveal="scale"]:not(.gx-c-settled) {
            transform: translate3d(0, 18px, 0) scale(0.96);
        }

        #gx-cart-root.gx-c-anim-ready .gx-c-reveal.gx-c-in:not(.gx-c-settled) {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        /* Dot status hidup halus */
        @keyframes gxCartPulseDot {

            0%,
            100% {
                transform: scale(1);
                opacity: 1;
            }

            50% {
                transform: scale(1.38);
                opacity: 0.55;
            }
        }

        .gx-c-dot-pulse {
            animation: gxCartPulseDot 2.6s ease-in-out infinite;
        }

        /* Animasi mengambang halus untuk ikon keranjang kosong */
        @keyframes gxCartFloat {

            0%,
            100% {
                transform: translate3d(0, 0, 0);
            }

            50% {
                transform: translate3d(0, -8px, 0);
            }
        }

        .gx-c-float {
            animation: gxCartFloat 3.6s ease-in-out infinite;
        }

        /* Pop halus saat angka kuantitas diubah */
        @keyframes gxQtyPop {
            0% {
                transform: scale(1);
            }

            40% {
                transform: scale(1.24);
                color: #087F83;
            }

            100% {
                transform: scale(1);
            }
        }

        .gx-qty-pop {
            animation: gxQtyPop 0.28s var(--gx-c-ease);
        }

        /* Shimmer sweep halus di tombol CTA utama saat hover */
        .gx-btn-sheen {
            position: relative;
            overflow: hidden;
        }

        .gx-btn-sheen::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(110deg,
                    transparent 25%,
                    rgba(255, 255, 255, 0.20) 50%,
                    transparent 75%);
            transform: translate3d(-120%, 0, 0);
            transition: transform 0.65s var(--gx-c-ease);
            pointer-events: none;
        }

        .gx-btn-sheen:hover::after {
            transform: translate3d(120%, 0, 0);
        }

        /* Animasi kartu saat dihapus */
        .gx-card-removing {
            opacity: 0 !important;
            transform: translate3d(-18px, 0, 0) scale(0.97) !important;
            pointer-events: none;
            transition: opacity 0.28s ease, transform 0.30s var(--gx-c-ease) !important;
        }

        /* Preview estimasi subtotal saat dirty */
        .gx-preview-note {
            max-height: 0;
            opacity: 0;
            overflow: hidden;
            transform: translate3d(0, -4px, 0);
            transition: max-height 0.28s var(--gx-c-ease), opacity 0.22s ease, transform 0.24s var(--gx-c-ease);
        }

        .gx-preview-note.is-visible {
            max-height: 2.5rem;
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }

        /* Spinner tombol simpan */
        @keyframes gxSpin {
            to {
                transform: rotate(360deg);
            }
        }

        .gx-spinner {
            animation: gxSpin 0.7s linear infinite;
        }

        /* Dismiss alert halus */
        .gx-alert-dismissing {
            opacity: 0 !important;
            transform: translate3d(0, -6px, 0) !important;
            max-height: 0 !important;
            padding-top: 0 !important;
            padding-bottom: 0 !important;
            margin-top: 0 !important;
            margin-bottom: 0 !important;
            border-width: 0 !important;
            overflow: hidden;
            transition:
                opacity 0.2s ease,
                transform 0.24s var(--gx-c-ease),
                max-height 0.28s var(--gx-c-ease),
                padding 0.28s var(--gx-c-ease),
                margin 0.28s var(--gx-c-ease) !important;
        }

        @media (prefers-reduced-motion: reduce) {
            #gx-cart-root.gx-c-anim-ready .gx-c-reveal:not(.gx-c-settled) {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
                will-change: auto !important;
            }

            .gx-c-dot-pulse,
            .gx-c-float,
            .gx-qty-pop,
            .gx-spinner {
                animation: none !important;
            }

            .gx-btn-sheen::after {
                display: none !important;
            }
        }
    </style>

    <div id="gx-cart-root" data-no-reveal class="space-y-5 sm:space-y-6">

        {{-- ============================================================ --}}
        {{-- HEADER KERANJANG (serasi dengan CTA Strip & warna layout)    --}}
        {{-- ============================================================ --}}
        <header data-reveal="down"
            class="gx-c-reveal relative overflow-hidden rounded-2xl border border-[#DCE8E8] bg-[#EFF5F5] px-5 py-5 sm:px-7 sm:py-6">

            {{-- Dekorasi halus senada dengan CTA strip layout utama --}}
            <div aria-hidden="true"
                class="pointer-events-none absolute -right-14 -top-14 h-48 w-48 rounded-full bg-[#08BDB5]/[0.12] blur-2xl">
            </div>
            <div aria-hidden="true"
                class="pointer-events-none absolute -bottom-16 left-1/3 h-36 w-36 rounded-full bg-[#087F83]/[0.07] blur-2xl">
            </div>
            <div aria-hidden="true"
                class="pointer-events-none absolute inset-y-0 right-0 hidden w-56 opacity-[0.28] sm:block"
                style="background-image: radial-gradient(circle at 1px 1px, #087F83 1px, transparent 0); background-size: 18px 18px; -webkit-mask-image: linear-gradient(to left, rgba(0,0,0,0.85), transparent); mask-image: linear-gradient(to left, rgba(0,0,0,0.85), transparent);">
            </div>

            <div class="relative z-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div class="min-w-0">
                    <div
                        class="mb-2.5 inline-flex items-center gap-2 rounded-full border border-[#C3E6E2] bg-white/85 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.16em] text-[#087F83] backdrop-blur-sm">
                        <span class="gx-c-dot-pulse h-1.5 w-1.5 rounded-full bg-[#08BDB5]"></span>
                        Gradexia Marketplace
                    </div>

                    <h1 class="font-heading text-2xl font-extrabold tracking-tight text-[#182B30] sm:text-3xl">
                        Keranjang Belanja<span class="text-[#08BDB5]">.</span>
                    </h1>

                    <p class="mt-1.5 max-w-xl text-sm leading-relaxed text-[#52666A]">
                        Periksa kembali produk, layanan, dan jumlah pembelian sebelum melanjutkan ke checkout.
                    </p>
                </div>

                @if ($validItemCount > 0)
                    <div
                        class="inline-flex w-fit shrink-0 items-center gap-2.5 rounded-full border border-[#CFDCDC] bg-white px-4 py-2 text-xs font-semibold tabular-nums text-[#2E4348] shadow-sm shadow-[#043F42]/[0.04]">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#E8F8F6] text-[#087F83]">
                            <svg class="h-3.5 w-3.5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="8" cy="21" r="1" />
                                <circle cx="19" cy="21" r="1" />
                                <path
                                    d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                            </svg>
                        </span>
                        <span><strong class="text-[#043F42]">{{ $validItemCount }}</strong> produk &middot;
                            <strong class="text-[#043F42]">{{ $totalUnits }}</strong> item</span>
                    </div>
                @endif
            </div>
        </header>

        {{-- ============================================================ --}}
        {{-- ALERTS (warna & radius selaras dengan flash alert layout)    --}}
        {{-- ============================================================ --}}
        @if (session('success'))
            <div data-gx-alert role="status" data-reveal="down"
                class="gx-c-reveal flex items-start justify-between gap-3 rounded-xl border border-[#C3E6E2] bg-[#EDF8F6] px-4 py-3 text-sm font-medium text-[#06686C]">
                <div class="flex min-w-0 items-start gap-2.5">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#087F83]" aria-hidden="true" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <path d="m9 12 2 2 4-4" />
                    </svg>
                    <span class="break-words">{{ session('success') }}</span>
                </div>
                <button type="button" data-gx-dismiss aria-label="Tutup pemberitahuan"
                    class="shrink-0 cursor-pointer rounded-md p-0.5 text-[#087F83] opacity-70 transition hover:bg-[#D7F0EC] hover:opacity-100">&times;</button>
            </div>
        @endif

        @if (session('error'))
            <div data-gx-alert role="alert" data-reveal="down"
                class="gx-c-reveal flex items-start justify-between gap-3 rounded-xl border border-[#F3C6C6] bg-[#FDF1F1] px-4 py-3 text-sm font-medium text-[#B83B3B]">
                <div class="flex min-w-0 items-start gap-2.5">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#DC5555]" aria-hidden="true" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 8v4" />
                        <path d="M12 16h.01" />
                    </svg>
                    <span class="break-words">{{ session('error') }}</span>
                </div>
                <button type="button" data-gx-dismiss aria-label="Tutup pemberitahuan"
                    class="shrink-0 cursor-pointer rounded-md p-0.5 text-[#B83B3B] opacity-70 transition hover:bg-[#F9DADA] hover:opacity-100">&times;</button>
            </div>
        @endif

        @if ($errors->any())
            <div data-gx-alert role="alert" data-reveal="down"
                class="gx-c-reveal flex items-start justify-between gap-3 rounded-xl border border-[#F3C6C6] bg-[#FDF1F1] p-4 text-sm text-[#B83B3B]">
                <div class="flex min-w-0 flex-1 items-start gap-2.5">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#DC5555]" aria-hidden="true" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 8v4" />
                        <path d="M12 16h.01" />
                    </svg>
                    <div class="min-w-0 flex-1">
                        <span class="block font-bold leading-snug text-[#A03030]">
                            Ada data yang perlu diperbaiki:
                        </span>
                        <ul class="mt-1.5 list-inside list-disc space-y-1 text-xs leading-relaxed sm:text-[13px]">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <button type="button" data-gx-dismiss aria-label="Tutup pemberitahuan"
                    class="shrink-0 cursor-pointer rounded-md p-0.5 text-[#B83B3B] opacity-70 transition hover:bg-[#F9DADA] hover:opacity-100">&times;</button>
            </div>
        @endif

        @if ($cart->items->isEmpty())

            {{-- ======================================================== --}}
            {{-- KERANJANG KOSONG                                         --}}
            {{-- ======================================================== --}}
            <section data-reveal="scale"
                class="gx-c-reveal flex flex-col items-center justify-center rounded-2xl border border-[#DCE5E5] bg-white px-6 py-16 text-center shadow-sm shadow-[#043F42]/[0.03] sm:py-20">
                <div
                    class="gx-c-float mb-5 flex h-20 w-20 items-center justify-center rounded-2xl border border-[#C3E6E2] bg-[#E8F8F6] text-[#087F83]">
                    <svg class="h-9 w-9" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="8" cy="21" r="1" />
                        <circle cx="19" cy="21" r="1" />
                        <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                    </svg>
                </div>

                <h2 class="font-heading text-xl font-extrabold tracking-tight text-[#182B30] sm:text-2xl">
                    Keranjang Masih Kosong<span class="text-[#08BDB5]">.</span>
                </h2>

                <p class="mt-2 max-w-sm text-sm leading-relaxed text-[#64787C]">
                    Yuk, temukan produk, jasa, atau paket bundle yang kamu butuhkan dari mahasiswa Gradexia.
                </p>

                <a href="{{ route('marketplace.index') }}"
                    class="gx-btn-sheen group mt-7 inline-flex h-11 items-center gap-2 rounded-full bg-[#043F42] px-7 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#087F83] hover:shadow-md hover:shadow-[#043F42]/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#087F83]/40">
                    <span>Jelajahi Marketplace</span>
                    <svg class="h-4 w-4 shrink-0 transition-transform duration-200 group-hover:translate-x-1"
                        aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14" />
                        <path d="m12 5 7 7-7 7" />
                    </svg>
                </a>
            </section>
        @else
            <div class="grid grid-cols-1 items-start gap-5 xl:grid-cols-12 xl:gap-6">

                {{-- ==================================================== --}}
                {{-- DAFTAR PRODUK                                        --}}
                {{-- ==================================================== --}}
                <div class="min-w-0 space-y-4 {{ $validItemCount > 0 ? 'xl:col-span-8' : 'xl:col-span-12' }}">

                    @foreach ($preparedItems as $entry)
                        @php
                            $item = $entry['item'];
                            $product = $entry['product'];
                        @endphp

                        @if (!$product)
                            {{-- Item tidak lagi tersedia (produk terhapus) --}}
                            <article data-gx-item-card data-reveal="up"
                                class="gx-c-reveal flex flex-col justify-between gap-4 rounded-2xl border border-[#F3C6C6] bg-[#FDF1F1]/55 p-5 sm:flex-row sm:items-center">
                                <div class="flex items-center gap-4">
                                    <div
                                        class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl border border-[#F3C6C6] bg-[#FDF1F1] text-[#DC5555]">
                                        <svg class="h-6 w-6" aria-hidden="true" viewBox="0 0 24 24" fill="none"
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
                                        <span class="mt-0.5 block text-xs leading-relaxed text-[#B83B3B]">
                                            Item ini sudah dihapus dari marketplace. Hapus dari keranjang untuk
                                            melanjutkan checkout.
                                        </span>
                                    </div>
                                </div>

                                <form method="POST" action="{{ route('account.cart.destroy', $item) }}"
                                    data-gx-delete-form data-confirm-msg="Hapus produk dari keranjang?" class="shrink-0">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" data-gx-delete-btn
                                        class="inline-flex h-9 cursor-pointer items-center gap-1.5 rounded-full border border-[#F3C6C6] bg-white px-4 text-xs font-semibold text-[#C94545] transition duration-200 hover:bg-[#FDF1F1] active:scale-95">
                                        <svg class="h-3.5 w-3.5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M3 6h18" />
                                            <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                            <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                        </svg>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </article>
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

                        <article data-gx-item-card data-reveal="up"
                            class="gx-c-reveal rounded-2xl border bg-white p-4 transition-all duration-200 sm:p-5 {{ $isAvailable ? 'border-[#DCE5E5] shadow-sm shadow-[#043F42]/[0.03] hover:-translate-y-0.5 hover:border-[#BFD4D4] hover:shadow-md hover:shadow-[#043F42]/[0.07]' : 'border-[#F3C6C6] bg-[#FDF1F1]/35' }}">

                            <div class="flex flex-col gap-4 sm:flex-row sm:gap-5">

                                {{-- Gambar Produk --}}
                                @if ($canOpenProduct)
                                    <a href="{{ route('marketplace.show', $product->slug) }}"
                                        class="group relative h-44 w-full shrink-0 overflow-hidden rounded-xl border border-[#E7EFEF] bg-[#F4F7F7] sm:h-32 sm:w-32">
                                    @else
                                        <div
                                            class="relative h-44 w-full shrink-0 overflow-hidden rounded-xl border border-[#E7EFEF] bg-[#F4F7F7] sm:h-32 sm:w-32">
                                @endif

                                @if ($primaryImage)
                                    <img src="{{ asset('storage/' . $primaryImage->image_path) }}"
                                        alt="{{ $product->name }}"
                                        class="h-full w-full object-cover transition-transform duration-500 ease-out {{ $canOpenProduct ? 'group-hover:scale-105' : 'opacity-75 grayscale-[25%]' }}"
                                        onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">
                                    <div
                                        class="hidden h-full w-full flex-col items-center justify-center gap-1 text-[#839599]">
                                        <svg class="h-7 w-7" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <rect width="18" height="18" x="3" y="3" rx="2"
                                                ry="2" />
                                            <circle cx="9" cy="9" r="2" />
                                            <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                        </svg>
                                        <span class="text-[11px] font-medium">Tanpa Gambar</span>
                                    </div>
                                @else
                                    <div
                                        class="flex h-full w-full flex-col items-center justify-center gap-1 text-[#839599]">
                                        <svg class="h-7 w-7" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <rect width="18" height="18" x="3" y="3" rx="2"
                                                ry="2" />
                                            <circle cx="9" cy="9" r="2" />
                                            <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                        </svg>
                                        <span class="text-[11px] font-medium">Tanpa Gambar</span>
                                    </div>
                                @endif

                                @if (isset($typeLabels[$product->type]))
                                    <span
                                        class="absolute left-2 top-2 inline-flex items-center gap-1.5 rounded-full border border-white/70 bg-white/95 px-2.5 py-0.5 text-[10px] font-bold text-[#182B30] shadow-sm backdrop-blur-sm">
                                        <span
                                            class="h-1.5 w-1.5 rounded-full {{ $typeDots[$product->type] ?? 'bg-[#839599]' }}"></span>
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
                                    class="block truncate text-[10.5px] font-bold uppercase tracking-[0.10em] text-[#087F83]">
                                    {{ $product->category->name ?? 'Tanpa kategori' }}
                                </span>

                                @if ($canOpenProduct)
                                    <a href="{{ route('marketplace.show', $product->slug) }}"
                                        class="mt-1 block line-clamp-2 font-heading text-base font-bold leading-snug text-[#182B30] transition-colors duration-200 hover:text-[#087F83]">
                                        {{ $product->name }}
                                    </a>
                                @else
                                    <h3
                                        class="mt-1 line-clamp-2 font-heading text-base font-bold leading-snug text-[#182B30]">
                                        {{ $product->name }}
                                    </h3>
                                @endif

                                <div class="mt-1.5 flex items-center gap-1.5 text-xs text-[#7D9195]">
                                    <svg class="h-3.5 w-3.5 shrink-0 text-[#839599]" aria-hidden="true"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7" />
                                        <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8" />
                                        <path d="M2 7h20" />
                                    </svg>
                                    <span class="truncate font-medium">
                                        {{ $product->store->store_name ?? 'Toko tidak tersedia' }}
                                    </span>
                                </div>
                            </div>

                            {{-- Hapus Produk --}}
                            <form method="POST" action="{{ route('account.cart.destroy', $item) }}" data-gx-delete-form
                                data-confirm-msg="Hapus produk dari keranjang?" class="shrink-0">
                                @csrf
                                @method('DELETE')

                                <button type="submit" data-gx-delete-btn aria-label="Hapus {{ $product->name }}"
                                    title="Hapus dari keranjang"
                                    class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border border-[#E2EAEA] bg-[#F4F7F7] text-[#839599] transition-all duration-200 hover:border-[#F3C6C6] hover:bg-[#FDF1F1] hover:text-[#C94545] active:scale-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC5555]/30">
                                    <svg class="h-4 w-4" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M3 6h18" />
                                        <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                    </svg>
                                </button>
                            </form>
                        </div>

                        {{-- Harga Satuan & Status Stok --}}
                        <div class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-1.5">
                            <span class="text-sm font-extrabold tabular-nums text-[#043F42]">
                                Rp{{ number_format($product->price, 0, ',', '.') }}
                                <span class="text-[11px] font-medium text-[#7D9195]">/
                                    {{ $product->type === 'bundle' ? 'paket' : ($product->type === 'service' ? 'layanan' : 'unit') }}</span>
                            </span>

                            <span class="h-3 w-px bg-[#DCE5E5]" aria-hidden="true"></span>

                            @if (!$storeIsActive)
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#C94545]">
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#DC5555]"></span>
                                    Toko sedang tidak aktif.
                                </span>
                            @elseif (!$productIsPublished)
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#C94545]">
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#DC5555]"></span>
                                    Produk tidak lagi tersedia di marketplace.
                                </span>
                            @elseif ($product->type === 'service')
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-sky-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-sky-500"></span>
                                    Layanan tidak menggunakan stok barang.
                                </span>
                            @elseif ($availableStock === null || $availableStock <= 0)
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#C94545]">
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#DC5555]"></span>
                                    Stok habis.
                                </span>
                            @elseif ($item->quantity > $availableStock)
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#C94545]">
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#DC5555]"></span>
                                    Jumlah melebihi stok (tersedia {{ $availableStock }}
                                    {{ $product->type === 'bundle' ? 'paket' : 'unit' }}).
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#087F83]">
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#08BDB5]"></span>
                                    Tersedia {{ $availableStock }}
                                    {{ $product->type === 'bundle' ? 'paket' : 'unit' }}
                                </span>
                            @endif
                        </div>

                        {{-- Komponen Bundle --}}
                        @if ($product->type === 'bundle')
                            <div class="mt-3.5 rounded-xl border border-[#E2EAEA] bg-[#F4F7F7] p-3.5">
                                <div
                                    class="mb-2 flex items-center gap-1.5 text-[10.5px] font-bold uppercase tracking-[0.12em] text-[#52666A]">
                                    <svg class="h-3.5 w-3.5 text-[#087F83]" aria-hidden="true" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
                                        stroke-linejoin="round">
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
                                                <strong class="font-bold text-[#182B30]">&times;
                                                    {{ $bundleItem->quantity }}</strong>
                                            </span>
                                            <span
                                                class="shrink-0 rounded-full border border-[#E2EAEA] bg-white px-2.5 py-0.5 text-[10.5px] font-semibold tabular-nums text-[#64787C]">
                                                Stok: {{ $bundleItem->component?->stock ?? 0 }}
                                            </span>
                                        </div>
                                    @empty
                                        <span class="block text-xs font-medium text-[#C94545]">
                                            Komponen bundle tidak tersedia.
                                        </span>
                                    @endforelse
                                </div>
                            </div>
                        @endif

                        {{-- Peringatan Item Tidak Tersedia --}}
                        @if (!$isAvailable)
                            <div
                                class="mt-3.5 flex items-start gap-2 rounded-xl border border-[#F3C6C6] bg-[#FDF1F1] px-3.5 py-2.5 text-xs leading-relaxed text-[#B83B3B]">
                                <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-[#DC5555]" aria-hidden="true"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"
                                    stroke-linecap="round" stroke-linejoin="round">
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
                            class="mt-4 flex flex-col justify-between gap-3 border-t border-[#EDF1F1] pt-4 sm:flex-row sm:items-center">

                            {{-- Form Ubah Jumlah --}}
                            <form method="POST" action="{{ route('account.cart.update', $item) }}" data-qty-form
                                data-unit-price="{{ (float) $product->price }}"
                                class="flex flex-wrap items-center gap-2.5">
                                @csrf
                                @method('PATCH')

                                <div
                                    class="inline-flex items-center rounded-full border border-[#DCE5E5] bg-[#F4F7F7] p-1 transition-colors focus-within:border-[#087F83] focus-within:bg-white focus-within:ring-2 focus-within:ring-[#087F83]/[0.12]">
                                    <button type="button" data-qty-dec aria-label="Kurangi jumlah"
                                        class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-full text-[#344A4F] transition-all duration-150 hover:bg-white hover:text-[#043F42] hover:shadow-sm active:scale-90 disabled:cursor-not-allowed disabled:opacity-40 disabled:hover:bg-transparent disabled:hover:shadow-none">
                                        <svg class="h-3.5 w-3.5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M5 12h14" />
                                        </svg>
                                    </button>

                                    <input type="number" name="quantity" min="1" max="999"
                                        value="{{ $item->quantity }}" required data-qty-input
                                        data-initial-qty="{{ $item->quantity }}"
                                        aria-label="Jumlah {{ $product->name }}"
                                        class="gradexia-qty-input w-11 bg-transparent text-center text-sm font-bold tabular-nums text-[#182B30] outline-none">

                                    <button type="button" data-qty-inc aria-label="Tambah jumlah"
                                        class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-full text-[#344A4F] transition-all duration-150 hover:bg-white hover:text-[#043F42] hover:shadow-sm active:scale-90 disabled:cursor-not-allowed disabled:opacity-40 disabled:hover:bg-transparent disabled:hover:shadow-none">
                                        <svg class="h-3.5 w-3.5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M5 12h14" />
                                            <path d="M12 5v14" />
                                        </svg>
                                    </button>
                                </div>

                                <button type="submit" data-qty-submit
                                    class="inline-flex h-9 cursor-pointer items-center justify-center gap-1.5 rounded-full border border-[#C3E6E2] bg-[#E8F8F6] px-4 text-xs font-semibold text-[#087F83] transition-all duration-200 hover:border-[#087F83] hover:bg-[#D7F0EC] active:scale-95 disabled:cursor-not-allowed disabled:opacity-70">
                                    Ubah
                                </button>
                            </form>

                            {{-- Subtotal --}}
                            <div class="flex flex-col items-start sm:items-end">
                                <div class="flex w-full items-baseline justify-between gap-2 sm:block sm:text-right">
                                    <span
                                        class="block text-[10.5px] font-semibold uppercase tracking-[0.10em] text-[#839599]">
                                        Subtotal
                                    </span>
                                    <span class="block text-base font-extrabold tabular-nums text-[#182B30]">
                                        Rp{{ number_format($subtotal, 0, ',', '.') }}
                                    </span>
                                </div>
                                <span data-qty-preview
                                    class="gx-preview-note mt-0.5 text-[11px] font-semibold tabular-nums text-[#087F83]">
                                </span>
                            </div>

                        </div>

                    </div>

                </div>

                </article>
        @endforeach

    </div>

    {{-- ==================================================== --}}
    {{-- RINGKASAN BELANJA (Sticky Sidebar)                   --}}
    {{-- ==================================================== --}}
    @if ($validItemCount > 0)
        <aside class="min-w-0 space-y-4 xl:sticky xl:top-24 xl:col-span-4">

            <div data-reveal="right" data-gx-once
                class="gx-c-reveal rounded-2xl border border-[#DCE5E5] bg-white p-5 shadow-sm shadow-[#043F42]/[0.04] sm:p-6">

                <div class="mb-5 flex items-center justify-between gap-2 border-b border-[#EDF1F1] pb-4">
                    <h2 class="font-heading text-lg font-extrabold tracking-tight text-[#182B30]">
                        Ringkasan Belanja<span class="text-[#08BDB5]">.</span>
                    </h2>
                    <span
                        class="inline-flex items-center rounded-full border border-[#C3E6E2] bg-[#E8F8F6] px-2.5 py-0.5 text-[11px] font-bold tabular-nums text-[#087F83]">
                        {{ $validItemCount }} produk
                    </span>
                </div>

                <div class="space-y-3 text-sm">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-[#64787C]">Total Kuantitas</span>
                        <span class="font-bold tabular-nums text-[#182B30]">{{ $totalUnits }} item</span>
                    </div>

                    <div class="flex items-center justify-between gap-3">
                        <span class="text-[#64787C]">Subtotal Produk</span>
                        <span class="font-bold tabular-nums text-[#182B30]">
                            Rp{{ number_format($total, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <div class="my-5 border-t border-dashed border-[#DCE5E5]"></div>

                <div class="flex items-baseline justify-between gap-3">
                    <span class="text-sm font-bold text-[#182B30]">
                        Total Keranjang
                    </span>
                    <span data-gx-countup="{{ (float) $total }}"
                        class="text-2xl font-extrabold tracking-tight tabular-nums text-[#043F42]">
                        Rp{{ number_format($total, 0, ',', '.') }}
                    </span>
                </div>

                <p class="mt-2 text-xs leading-relaxed text-[#7D9195]">
                    Total ini belum termasuk biaya lain jika nantinya diterapkan.
                </p>

                {{-- Peringatan Ketersediaan (senada alert warning layout) --}}
                @if ($cartHasUnavailableItems)
                    <div class="mt-5 rounded-xl border border-[#F0D9AC] bg-[#FEF8EC] p-3.5">
                        <div class="flex items-start gap-2.5">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#C8881E]" aria-hidden="true" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z" />
                                <path d="M12 9v4" />
                                <path d="M12 17h.01" />
                            </svg>
                            <div class="min-w-0">
                                <span class="block text-xs font-bold text-[#9A6A16]">
                                    Periksa kembali keranjangmu.
                                </span>
                                <span class="mt-1 block text-xs leading-relaxed text-[#9A6A16]/90">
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
                            class="flex h-11 w-full cursor-not-allowed items-center justify-center gap-2 rounded-full bg-[#E7EFEF] px-6 text-sm font-semibold text-[#839599]">
                            <svg class="h-4 w-4" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                            <span>Checkout Tidak Tersedia</span>
                        </button>
                    @else
                        <a href="{{ route('account.checkout.index') }}"
                            class="gx-btn-sheen group flex h-11 w-full items-center justify-center gap-2 rounded-full bg-[#043F42] px-6 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#087F83] hover:shadow-md hover:shadow-[#043F42]/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#087F83]/40">
                            <span>Lanjut ke Checkout</span>
                            <svg class="h-4 w-4 shrink-0 transition-transform duration-200 group-hover:translate-x-1"
                                aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14" />
                                <path d="m12 5 7 7-7 7" />
                            </svg>
                        </a>
                    @endif

                    <a href="{{ route('marketplace.index') }}"
                        class="flex h-10 w-full items-center justify-center rounded-full border border-[#CFDCDC] bg-white px-6 text-sm font-semibold text-[#2E4348] transition-all duration-200 hover:border-[#087F83] hover:bg-[#F5F8F8] hover:text-[#087F83]">
                        Lanjut Belanja
                    </a>
                </div>

            </div>

            {{-- Info Transaksi Kampus (selaras Trust Bar layout utama) --}}
            <div data-reveal="right" data-gx-once
                class="gx-c-reveal relative overflow-hidden rounded-2xl border border-[#E7EFEF] bg-[#F5F8F8] p-5">
                <div aria-hidden="true"
                    class="pointer-events-none absolute -right-10 -top-10 h-28 w-28 rounded-full bg-[#08BDB5]/[0.10] blur-2xl">
                </div>
                <div class="relative z-10 flex items-start gap-3">
                    <div
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#E8F8F6] text-[#087F83]">
                        <svg class="h-5 w-5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <span class="block text-[13px] font-bold text-[#182B30]">
                            Transaksi Sesama Kampus
                        </span>
                        <span class="mt-0.5 block text-xs leading-relaxed text-[#64787C]">
                            Pastikan ketersediaan dan catatan pesanan sudah sesuai sebelum mengonfirmasi
                            checkout.
                        </span>
                    </div>
                </div>

                <div
                    class="relative z-10 mt-4 grid grid-cols-2 gap-2 border-t border-[#E4EDED] pt-3.5 text-[11px] font-medium text-[#52666A]">
                    <span class="flex items-center gap-1.5">
                        <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-[#08BDB5]"></span>
                        COD area PCR
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-[#087F83]"></span>
                        Akun terverifikasi
                    </span>
                </div>
            </div>

        </aside>
    @endif

    </div>

    @endif

    </div>

    {{-- ================================================================ --}}
    {{-- INTERACTION & SMOOTH ANIMATION SCRIPT (SELF-CONTAINED)           --}}
    {{-- ================================================================ --}}
    <script>
        (function() {
            const root = document.getElementById('gx-cart-root');
            if (!root) return;

            const prefersReduced = window.matchMedia &&
                window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const idrFormatter = new Intl.NumberFormat('id-ID', {
                maximumFractionDigits: 0
            });

            function formatRp(num) {
                return 'Rp' + idrFormatter.format(Math.round(num));
            }

            // --------------------------------------------------------------
            // 1. Scroll / Entrance Slide-In Reveal
            // --------------------------------------------------------------
            if (!prefersReduced && typeof IntersectionObserver !== 'undefined') {
                const targets = Array.from(root.querySelectorAll('.gx-c-reveal'));

                function settle(el) {
                    clearTimeout(el._gxCartTimer);
                    el.classList.add('gx-c-settled');
                    el.style.transitionDelay = '';
                }

                function reveal(el, delayMs) {
                    if (el.classList.contains('gx-c-in') || el.classList.contains('gx-c-settled')) return;
                    if (delayMs > 0) el.style.transitionDelay = delayMs + 'ms';
                    el.classList.add('gx-c-in');
                    clearTimeout(el._gxCartTimer);
                    el._gxCartTimer = setTimeout(() => settle(el), delayMs + 900);
                }

                targets.forEach(function(el) {
                    el.addEventListener('transitionend', function(e) {
                        if (e.target !== el || e.propertyName !== 'transform') return;
                        if (el.classList.contains('gx-c-in')) settle(el);
                    });
                });

                root.classList.add('gx-c-anim-ready');

                const io = new IntersectionObserver(function(entries) {
                    const entering = entries
                        .filter((entry) => entry.isIntersecting)
                        .sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top);

                    entering.forEach(function(entry, idx) {
                        io.unobserve(entry.target);
                        reveal(entry.target, Math.min(idx * 65, 320));
                    });
                }, {
                    root: null,
                    rootMargin: '0px 0px -24px 0px',
                    threshold: 0.01
                });

                const vh = window.innerHeight || 800;
                const initial = [];

                targets.forEach(function(el) {
                    const rect = el.getBoundingClientRect();
                    if (rect.bottom <= 0) {
                        settle(el);
                    } else if (rect.top < vh * 0.96) {
                        initial.push(el);
                    } else {
                        io.observe(el);
                    }
                });

                if (initial.length) {
                    requestAnimationFrame(function() {
                        requestAnimationFrame(function() {
                            initial.forEach(function(el, idx) {
                                reveal(el, Math.min(idx * 60, 320));
                            });
                        });
                    });
                }
            }

            // --------------------------------------------------------------
            // 2. Smooth Count-Up Total Keranjang
            // --------------------------------------------------------------
            const totalEl = root.querySelector('[data-gx-countup]');
            if (totalEl && !prefersReduced) {
                const targetTotal = parseFloat(totalEl.dataset.gxCountup) || 0;
                if (targetTotal > 0) {
                    const startTotal = targetTotal * 0.65;
                    const duration = 520;
                    const startTime = performance.now();

                    function tick(now) {
                        const progress = Math.min((now - startTime) / duration, 1);
                        const eased = 1 - Math.pow(1 - progress, 3);
                        totalEl.textContent = formatRp(startTotal + (targetTotal - startTotal) * eased);
                        if (progress < 1) {
                            requestAnimationFrame(tick);
                        } else {
                            totalEl.textContent = formatRp(targetTotal);
                        }
                    }

                    setTimeout(() => requestAnimationFrame(tick), 160);
                }
            }

            // --------------------------------------------------------------
            // 3. Dismiss Alert Halus
            // --------------------------------------------------------------
            root.querySelectorAll('[data-gx-dismiss]').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const alertEl = btn.closest('[data-gx-alert]');
                    if (!alertEl) return;
                    alertEl.style.maxHeight = alertEl.offsetHeight + 'px';
                    void alertEl.offsetHeight;
                    alertEl.classList.add('gx-alert-dismissing');
                    setTimeout(() => alertEl.remove(), 300);
                });
            });

            // --------------------------------------------------------------
            // 4. Hapus Item (Confirm tunggal + animasi fade-out saat lanjut)
            // --------------------------------------------------------------
            root.querySelectorAll('[data-gx-delete-form]').forEach(function(form) {
                form.addEventListener('submit', function(e) {
                    const msg = form.dataset.confirmMsg || 'Hapus produk dari keranjang?';
                    if (!confirm(msg)) {
                        e.preventDefault();
                        return;
                    }
                    const btn = form.querySelector('[data-gx-delete-btn]');
                    if (btn) btn.disabled = true;
                    const card = form.closest('[data-gx-item-card]');
                    if (card) card.classList.add('gx-card-removing');
                });
            });

            // --------------------------------------------------------------
            // 5. Stepper Kuantitas + Live Estimasi + Animasi Pop
            // --------------------------------------------------------------
            const activeSubmitClasses = [
                'bg-[#043F42]', 'border-[#043F42]', 'text-white',
                'shadow-sm', 'shadow-[#043F42]/20', 'hover:bg-[#087F83]', 'hover:border-[#087F83]'
            ];
            const idleSubmitClasses = [
                'border-[#C3E6E2]', 'bg-[#E8F8F6]', 'text-[#087F83]',
                'hover:border-[#087F83]', 'hover:bg-[#D7F0EC]'
            ];

            root.querySelectorAll('[data-qty-form]').forEach(function(form) {
                const input = form.querySelector('[data-qty-input]');
                const decBtn = form.querySelector('[data-qty-dec]');
                const incBtn = form.querySelector('[data-qty-inc]');
                const submitBtn = form.querySelector('[data-qty-submit]');
                const card = form.closest('[data-gx-item-card]');
                const previewEl = card ? card.querySelector('[data-qty-preview]') : null;

                if (!input) return;

                const min = parseInt(input.min, 10) || 1;
                const max = parseInt(input.max, 10) || 999;
                const initialQty = parseInt(input.dataset.initialQty, 10) || 1;
                const unitPrice = parseFloat(form.dataset.unitPrice) || 0;

                function popNumber() {
                    if (prefersReduced) return;
                    input.classList.remove('gx-qty-pop');
                    void input.offsetWidth;
                    input.classList.add('gx-qty-pop');
                }

                function syncState(shouldPop = false) {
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

                    if (previewEl) {
                        if (isDirty) {
                            previewEl.textContent = 'Belum disimpan \u2192 ' + formatRp(unitPrice * clamped);
                            previewEl.classList.add('is-visible');
                        } else {
                            previewEl.classList.remove('is-visible');
                        }
                    }

                    if (shouldPop) popNumber();
                }

                decBtn?.addEventListener('click', function() {
                    const current = parseInt(input.value, 10) || min;
                    if (current > min) {
                        input.value = current - 1;
                        syncState(true);
                    }
                });

                incBtn?.addEventListener('click', function() {
                    const current = parseInt(input.value, 10) || min;
                    if (current < max) {
                        input.value = current + 1;
                        syncState(true);
                    }
                });

                input.addEventListener('input', () => syncState(false));

                input.addEventListener('blur', function() {
                    let val = parseInt(input.value, 10);
                    if (isNaN(val) || val < min) val = min;
                    if (val > max) val = max;
                    input.value = val;
                    syncState(false);
                });

                form.addEventListener('submit', function(e) {
                    if (form.dataset.submitting === '1') {
                        e.preventDefault();
                        return;
                    }
                    form.dataset.submitting = '1';

                    if (decBtn) decBtn.disabled = true;
                    if (incBtn) incBtn.disabled = true;
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.innerHTML =
                            '<svg class="gx-spinner h-3.5 w-3.5" aria-hidden="true" viewBox="0 0 24 24" fill="none">' +
                            '<circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" class="opacity-25"></circle>' +
                            '<path d="M22 12a10 10 0 0 0-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round"></path>' +
                            '</svg><span>Menyimpan...</span>';
                    }
                });

                syncState(false);
            });
        })();
    </script>

@endsection
