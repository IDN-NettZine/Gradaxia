@extends('layouts.student')

@section('title', 'Produk Saya')
@section('page-heading', 'Produk Saya')

@section('content')

    @php
        $totalProducts = method_exists($products, 'total')
            ? $products->total()
            : $products->count();

        $pageItems = method_exists($products, 'getCollection')
            ? $products->getCollection()
            : collect($products);

        $pageItemsCount = $pageItems->count();
        $hasPages = method_exists($products, 'hasPages') && $products->hasPages();
        $firstItem = method_exists($products, 'firstItem') ? $products->firstItem() : null;
        $lastItem = method_exists($products, 'lastItem') ? $products->lastItem() : null;

        $defaultRangeText = ($firstItem && $lastItem)
            ? "Menampilkan {$firstItem}\u{2013}{$lastItem} dari {$totalProducts}"
            : "{$totalProducts} produk";

        $statusCountsOnPage = [
            'published' => $pageItems->where('status', 'published')->count(),
            'pending' => $pageItems->where('status', 'pending')->count(),
            'rejected' => $pageItems->where('status', 'rejected')->count(),
            'draft' => $pageItems->where('status', 'draft')->count(),
            'archived' => $pageItems->where('status', 'archived')->count(),
        ];

        $typeLabels = [
            'goods' => 'Barang',
            'service' => 'Jasa',
            'bundle' => 'Bundle',
        ];

        $typeBadgeClasses = [
            'goods' => 'border-[#CFDCDC] bg-[#EFF5F5] text-[#2E4348]',
            'service' => 'border-[#C3E6E2] bg-[#E8F8F6] text-[#087F83]',
            'bundle' => 'border-[#DED2F2] bg-[#F4F0FA] text-[#5F3F99]',
        ];

        $statusBadgeClasses = [
            'draft' => 'border-[#DCE5E5] bg-[#F5F8F8] text-[#52666A]',
            'pending' => 'border-[#F0D9AC] bg-[#FEF8EC] text-[#9A6A16]',
            'published' => 'border-[#C3E6E2] bg-[#E8F8F6] text-[#087F83]',
            'rejected' => 'border-[#F3C6C6] bg-[#FDF1F1] text-[#B83B3B]',
            'archived' => 'border-[#CFDCDC] bg-[#EDF1F1] text-[#64787C]',
        ];

        $statusDotClasses = [
            'draft' => 'bg-[#839599]',
            'pending' => 'bg-[#D6921A]',
            'published' => 'bg-[#08BDB5]',
            'rejected' => 'bg-[#DC5555]',
            'archived' => 'bg-[#9FB0B3]',
        ];

        $filterOptions = [
            'all' => ['label' => 'Semua', 'count' => 0],
            'published' => ['label' => 'Published', 'count' => $statusCountsOnPage['published']],
            'pending' => ['label' => 'Pending', 'count' => $statusCountsOnPage['pending']],
            'rejected' => ['label' => 'Rejected', 'count' => $statusCountsOnPage['rejected']],
            'draft' => ['label' => 'Draft', 'count' => $statusCountsOnPage['draft']],
            'archived' => ['label' => 'Archived', 'count' => $statusCountsOnPage['archived']],
        ];
    @endphp

    <style>
        /* ============================================================== */
        /* SCOPED SELLER PRODUCTS INDEX STYLES & SMOOTH ANIMATIONS        */
        /* ============================================================== */
        #gx-products-index-root {
            --gx-pi-ease: cubic-bezier(0.22, 1, 0.36, 1);
            --gx-pi-spring: cubic-bezier(0.16, 1, 0.3, 1);
            overflow-x: clip;
        }

        /* Ambient drift halus pada orb header */
        @keyframes gxPiDriftA {

            0%,
            100% {
                transform: translate3d(0, 0, 0) scale(1);
            }

            50% {
                transform: translate3d(-12px, 10px, 0) scale(1.06);
            }
        }

        @keyframes gxPiDriftB {

            0%,
            100% {
                transform: translate3d(0, 0, 0) scale(1);
            }

            50% {
                transform: translate3d(14px, -8px, 0) scale(1.08);
            }
        }

        /* Dot status hidup halus */
        @keyframes gxPiPulseDot {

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

        /* Ikon kosong mengambang & ring denyut halus */
        @keyframes gxPiFloat {

            0%,
            100% {
                transform: translate3d(0, 0, 0);
            }

            50% {
                transform: translate3d(0, -8px, 0);
            }
        }

        @keyframes gxPiRing {
            0% {
                transform: scale(0.92);
                opacity: 0.55;
            }

            100% {
                transform: scale(1.32);
                opacity: 0;
            }
        }

        /* Entrance mikro-stagger isi header */
        @keyframes gxPiItemIn {
            from {
                opacity: 0;
                transform: translate3d(0, 10px, 0);
            }

            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        @keyframes gxPiSpin {
            to {
                transform: rotate(360deg);
            }
        }

        .gx-pi-orb-a {
            animation: gxPiDriftA 13s ease-in-out infinite;
        }

        .gx-pi-orb-b {
            animation: gxPiDriftB 16s ease-in-out infinite;
        }

        .gx-pi-dot-pulse {
            animation: gxPiPulseDot 2.6s ease-in-out infinite;
        }

        .gx-pi-float {
            animation: gxPiFloat 3.6s ease-in-out infinite;
        }

        .gx-pi-empty-ring {
            animation: gxPiRing 2.8s var(--gx-pi-ease) infinite;
        }

        .gx-pi-spinner {
            animation: gxPiSpin 0.7s linear infinite;
        }

        @media (prefers-reduced-motion: no-preference) {
            #gx-pi-header .gx-pi-hitem {
                animation: gxPiItemIn 0.50s var(--gx-pi-ease) backwards;
            }

            #gx-pi-header .gx-pi-hitem[data-h-i="1"] {
                animation-delay: 0.05s;
            }

            #gx-pi-header .gx-pi-hitem[data-h-i="2"] {
                animation-delay: 0.11s;
            }

            #gx-pi-header .gx-pi-hitem[data-h-i="3"] {
                animation-delay: 0.16s;
            }

            #gx-pi-header .gx-pi-hitem[data-h-i="4"] {
                animation-delay: 0.21s;
            }
        }

        /* One-shot slide-in reveal (aktif hanya setelah JS siap -> fallback 100% aman) */
        #gx-products-index-root.gx-pi-anim-ready .gx-pi-reveal:not(.gx-pi-settled) {
            opacity: 0;
            transform: translate3d(0, 22px, 0) scale(0.99);
            will-change: opacity, transform;
            transition-property: opacity, transform !important;
            transition-duration: 0.60s, 0.72s !important;
            transition-timing-function: var(--gx-pi-ease), var(--gx-pi-spring) !important;
        }

        #gx-products-index-root.gx-pi-anim-ready .gx-pi-reveal[data-pi-reveal="down"]:not(.gx-pi-settled) {
            transform: translate3d(0, -16px, 0) scale(0.99);
        }

        #gx-products-index-root.gx-pi-anim-ready .gx-pi-reveal[data-pi-reveal="scale"]:not(.gx-pi-settled) {
            transform: translate3d(0, 18px, 0) scale(0.965);
        }

        #gx-products-index-root.gx-pi-anim-ready .gx-pi-reveal.gx-pi-in:not(.gx-pi-settled) {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        /* Shimmer sweep halus pada tombol utama */
        .gx-pi-btn-sheen {
            position: relative;
            overflow: hidden;
        }

        .gx-pi-btn-sheen::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(110deg,
                    transparent 25%,
                    rgba(255, 255, 255, 0.20) 50%,
                    transparent 75%);
            transform: translate3d(-120%, 0, 0);
            transition: transform 0.65s var(--gx-pi-ease);
            pointer-events: none;
        }

        .gx-pi-btn-sheen:hover:not(:disabled)::after {
            transform: translate3d(120%, 0, 0);
        }

        /* Dismiss alert halus */
        .gx-pi-alert-dismissing {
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
                transform 0.24s var(--gx-pi-ease),
                max-height 0.28s var(--gx-pi-ease),
                padding 0.28s var(--gx-pi-ease),
                margin 0.28s var(--gx-pi-ease) !important;
        }

        /* Modal transitions halus */
        .gx-pi-modal {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.22s ease, visibility 0.22s;
        }

        .gx-pi-modal.is-open {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }

        .gx-pi-modal-panel {
            opacity: 0;
            transform: translate3d(0, 14px, 0) scale(0.97);
            transition: opacity 0.24s ease, transform 0.30s var(--gx-pi-spring);
        }

        .gx-pi-modal.is-open .gx-pi-modal-panel {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        /* Scrollbar tipis untuk tabel desktop & textarea */
        .gx-pi-scroll {
            scrollbar-width: thin;
            scrollbar-color: #CBD7D7 transparent;
        }

        .gx-pi-scroll::-webkit-scrollbar {
            height: 6px;
            width: 6px;
        }

        .gx-pi-scroll::-webkit-scrollbar-thumb {
            background-color: #CBD7D7;
            border-radius: 9999px;
        }

        .gx-pi-scroll::-webkit-scrollbar-thumb:hover {
            background-color: #AEBFBF;
        }

        .gx-pi-scroll::-webkit-scrollbar-track {
            background-color: transparent;
        }

        /* Styling selaras untuk pagination bawaan Laravel */
        #gx-pi-pagination p {
            color: #64787C !important;
            font-size: 0.75rem !important;
        }

        #gx-pi-pagination p span {
            color: #043F42 !important;
            font-weight: 700 !important;
            font-variant-numeric: tabular-nums;
        }

        #gx-pi-pagination a,
        #gx-pi-pagination span[aria-current="page"]>span,
        #gx-pi-pagination span[aria-disabled="true"]>span {
            border-color: #DCE5E5 !important;
            border-radius: 0.625rem !important;
            font-size: 0.8125rem !important;
            font-variant-numeric: tabular-nums;
            transition:
                background-color 0.2s var(--gx-pi-ease),
                border-color 0.2s var(--gx-pi-ease),
                color 0.2s var(--gx-pi-ease);
        }

        #gx-pi-pagination a {
            background-color: #FFFFFF !important;
            color: #2E4348 !important;
        }

        #gx-pi-pagination a:hover {
            background-color: #E8F8F6 !important;
            border-color: #C3E6E2 !important;
            color: #043F42 !important;
        }

        #gx-pi-pagination span[aria-current="page"]>span {
            background-color: #043F42 !important;
            border-color: #043F42 !important;
            color: #FFFFFF !important;
            font-weight: 700 !important;
        }

        #gx-pi-pagination span[aria-disabled="true"]>span {
            background-color: #F5F8F8 !important;
            color: #9FB0B3 !important;
        }

        @media (prefers-reduced-motion: reduce) {
            #gx-products-index-root.gx-pi-anim-ready .gx-pi-reveal:not(.gx-pi-settled) {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
                will-change: auto !important;
            }

            .gx-pi-orb-a,
            .gx-pi-orb-b,
            .gx-pi-dot-pulse,
            .gx-pi-float,
            .gx-pi-empty-ring,
            .gx-pi-spinner,
            #gx-pi-header .gx-pi-hitem {
                animation: none !important;
            }

            .gx-pi-modal,
            .gx-pi-modal-panel {
                transition: none !important;
            }

            .gx-pi-btn-sheen::after {
                display: none !important;
            }
        }
    </style>

    <div id="gx-products-index-root" data-no-reveal class="min-w-0 w-full space-y-5 sm:space-y-6">

        {{-- ============================================================ --}}
        {{-- HEADER PRODUK SAYA (serasi dengan seluruh panel Gradexia) --}}
        {{-- ============================================================ --}}
        <header id="gx-pi-header" data-pi-reveal="down"
            class="gx-pi-reveal relative overflow-hidden rounded-2xl border border-[#DCE8E8] bg-[#EFF5F5] px-5 py-5 sm:px-7 sm:py-6">

            {{-- Dekorasi latar halus --}}
            <div aria-hidden="true"
                class="gx-pi-orb-a pointer-events-none absolute -right-14 -top-14 h-48 w-48 rounded-full bg-[#08BDB5]/[0.13] blur-2xl">
            </div>
            <div aria-hidden="true"
                class="gx-pi-orb-b pointer-events-none absolute -bottom-16 left-1/3 h-36 w-36 rounded-full bg-[#087F83]/[0.07] blur-2xl">
            </div>
            <div aria-hidden="true"
                class="pointer-events-none absolute inset-y-0 right-0 hidden w-56 opacity-[0.26] sm:block"
                style="background-image: radial-gradient(circle at 1px 1px, #087F83 1px, transparent 0); background-size: 18px 18px; -webkit-mask-image: linear-gradient(to left, rgba(0,0,0,0.85), transparent); mask-image: linear-gradient(to left, rgba(0,0,0,0.85), transparent);">
            </div>

            <div class="relative z-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div class="min-w-0">
                    <div data-h-i="1" class="gx-pi-hitem mb-2.5 flex flex-wrap items-center gap-2">
                        <span
                            class="inline-flex items-center gap-2 rounded-full border border-[#C3E6E2] bg-white/85 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.16em] text-[#087F83] backdrop-blur-sm">
                            <span class="gx-pi-dot-pulse h-1.5 w-1.5 rounded-full bg-[#08BDB5]" aria-hidden="true"></span>
                            Seller Center
                        </span>
                        @if ($totalProducts > 0)
                            <span
                                class="inline-flex items-center gap-1.5 rounded-full border border-[#CFDCDC] bg-white/80 px-2.5 py-1 text-[10px] font-bold tabular-nums text-[#2E4348]">
                                <strong class="text-[#043F42]">{{ $totalProducts }}</strong> produk
                            </span>
                        @endif
                    </div>

                    <h1 data-h-i="2"
                        class="gx-pi-hitem font-heading text-2xl font-extrabold tracking-tight text-[#182B30] sm:text-3xl">
                        Produk Saya<span class="text-[#08BDB5]">.</span>
                    </h1>

                    <p data-h-i="3" class="gx-pi-hitem mt-1.5 max-w-xl text-sm leading-relaxed text-[#52666A]">
                        Kelola produk, harga, dan persediaan tokomu di Gradexia.
                    </p>
                </div>

                <a href="{{ route('account.products.create') }}" data-h-i="4"
                    class="gx-pi-hitem gx-pi-btn-sheen group inline-flex h-11 w-fit shrink-0 items-center justify-center gap-2 rounded-full bg-[#043F42] px-6 text-sm font-semibold text-white shadow-sm outline-none transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#087F83] hover:shadow-md hover:shadow-[#043F42]/20 active:scale-[0.98] focus-visible:ring-2 focus-visible:ring-[#087F83]/40">
                    <svg class="h-4 w-4 shrink-0 transition-transform duration-200 group-hover:rotate-90" aria-hidden="true"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M12 5v14" />
                        <path d="M5 12h14" />
                    </svg>
                    <span>Tambah Produk</span>
                </a>
            </div>
        </header>

        {{-- ============================================================ --}}
        {{-- ALERTS / FLASH MESSAGES --}}
        {{-- ============================================================ --}}
        @if (session('success'))
            <div data-gx-alert role="status" data-pi-reveal="down"
                class="gx-pi-reveal flex items-start justify-between gap-3 rounded-xl border border-[#C3E6E2] bg-[#EDF8F6] px-4 py-3.5 text-sm font-medium text-[#043F42] sm:px-5">
                <div class="flex min-w-0 items-start gap-3">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#087F83]" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <path d="m9 11 3 3L22 4" />
                    </svg>
                    <span class="min-w-0 leading-relaxed">{{ session('success') }}</span>
                </div>
                <button type="button" data-gx-dismiss aria-label="Tutup pemberitahuan"
                    class="shrink-0 cursor-pointer rounded-md p-0.5 text-[#087F83] opacity-75 transition hover:bg-[#D5F0EC] hover:opacity-100">&times;</button>
            </div>
        @endif

        @if (session('error'))
            <div data-gx-alert role="alert" data-pi-reveal="down"
                class="gx-pi-reveal flex items-start justify-between gap-3 rounded-xl border border-[#F3C6C6] bg-[#FDF1F1] px-4 py-3.5 text-sm font-medium text-[#B83B3B] sm:px-5">
                <div class="flex min-w-0 items-start gap-3">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#DC5555]" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 8v4" />
                        <path d="M12 16h.01" />
                    </svg>
                    <span class="min-w-0 leading-relaxed">{{ session('error') }}</span>
                </div>
                <button type="button" data-gx-dismiss aria-label="Tutup pemberitahuan"
                    class="shrink-0 cursor-pointer rounded-md p-0.5 text-[#B83B3B] opacity-75 transition hover:bg-[#F9DADA] hover:opacity-100">&times;</button>
            </div>
        @endif

        @if ($errors->any())
            <div data-gx-alert role="alert" data-pi-reveal="down"
                class="gx-pi-reveal flex items-start justify-between gap-3 rounded-xl border border-[#F3C6C6] bg-[#FDF1F1] px-4 py-3.5 text-sm text-[#B83B3B] sm:px-5">
                <div class="flex min-w-0 items-start gap-3">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#DC5555]" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 8v4" />
                        <path d="M12 16h.01" />
                    </svg>
                    <div class="min-w-0">
                        <p class="font-bold text-[#9C2F2F]">Terjadi kesalahan:</p>
                        <ul class="mt-1.5 list-inside list-disc space-y-1 text-xs leading-relaxed text-[#8C2D2D] sm:text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <button type="button" data-gx-dismiss aria-label="Tutup pemberitahuan"
                    class="shrink-0 cursor-pointer rounded-md p-0.5 text-[#B83B3B] opacity-75 transition hover:bg-[#F9DADA] hover:opacity-100">&times;</button>
            </div>
        @endif

        {{-- ============================================================ --}}
        {{-- DAFTAR PRODUK --}}
        {{-- ============================================================ --}}
        @if ($products->isEmpty())

            {{-- State Kosong --}}
            <section data-pi-reveal="scale"
                class="gx-pi-reveal flex flex-col items-center justify-center rounded-2xl border border-[#DCE5E5] bg-white px-6 py-16 text-center shadow-sm shadow-[#043F42]/[0.03] sm:py-20">

                <div class="relative mb-6 flex h-20 w-20 items-center justify-center">
                    <span aria-hidden="true"
                        class="gx-pi-empty-ring absolute inset-0 rounded-2xl border border-[#08BDB5]/40"></span>
                    <div
                        class="gx-pi-float relative flex h-20 w-20 items-center justify-center rounded-2xl border border-[#C3E6E2] bg-[#E8F8F6] text-[#087F83]">
                        <svg class="h-9 w-9" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m7.5 4.27 9 5.15" />
                            <path
                                d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                            <path d="m3.3 7 8.7 5 8.7-5" />
                            <path d="M12 22V12" />
                        </svg>
                    </div>
                </div>

                <h2 class="font-heading text-xl font-extrabold tracking-tight text-[#182B30] sm:text-2xl">
                    Belum Ada Produk<span class="text-[#08BDB5]">.</span>
                </h2>

                <p class="mt-2 max-w-sm text-sm leading-relaxed text-[#64787C]">
                    Belum ada produk di tokomu. Mulai tambahkan barang, jasa, atau bundle pertamamu di Gradexia.
                </p>

                <a href="{{ route('account.products.create') }}"
                    class="gx-pi-btn-sheen group mt-7 inline-flex h-11 items-center gap-2 rounded-full bg-[#043F42] px-7 text-sm font-semibold text-white shadow-sm outline-none transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#087F83] hover:shadow-md hover:shadow-[#043F42]/20 focus-visible:ring-2 focus-visible:ring-[#087F83]/40">
                    <svg class="h-4 w-4 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 5v14" />
                        <path d="M5 12h14" />
                    </svg>
                    <span>Tambah Produk Pertama</span>
                </a>
            </section>

        @else

                <section data-pi-reveal="up"
                    class="gx-pi-reveal overflow-hidden rounded-2xl border border-[#DCE5E5] bg-white shadow-sm shadow-[#043F42]/[0.03]">

                    {{-- Bar Info Daftar --}}
                    <div
                        class="flex flex-wrap items-center justify-between gap-3 border-b border-[#EDF1F1] bg-[#F5F8F8] px-5 py-3.5 sm:px-6">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold uppercase tracking-[0.12em] text-[#52666A]">
                                Daftar Produk
                            </span>
                            <span
                                class="inline-flex items-center rounded-full border border-[#DCE5E5] bg-white px-2.5 py-0.5 text-[11px] font-bold tabular-nums text-[#043F42]">
                                {{ $totalProducts }}
                            </span>
                        </div>

                        <span id="products-visible-info" aria-live="polite" data-default-text="{{ $defaultRangeText }}"
                            data-page-count="{{ $pageItemsCount }}" data-paginated="{{ $hasPages ? '1' : '0' }}"
                            class="text-xs font-medium tabular-nums text-[#7D9195]">
                            {{ $defaultRangeText }}
                        </span>
                    </div>

                    {{-- Toolbar Pencarian & Filter (Client-Side pada Halaman Aktif) --}}
                    <div class="flex flex-col gap-3 border-b border-[#EDF1F1] bg-white px-4 py-3.5 sm:px-6">

                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            {{-- Search Input --}}
                            <div
                                class="group relative flex flex-1 items-center rounded-full border border-[#DCE5E5] bg-[#F5F8F8] px-4 py-2 transition-all duration-200 focus-within:border-[#087F83] focus-within:bg-white focus-within:ring-2 focus-within:ring-[#087F83]/15 sm:max-w-md">
                                <svg class="h-4 w-4 shrink-0 text-[#839599] transition-colors duration-200 group-focus-within:text-[#087F83]"
                                    aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="8" />
                                    <path d="m21 21-4.3-4.3" />
                                </svg>

                                <input id="products-search-input" type="text" aria-label="Cari nama produk atau slug"
                                    placeholder="Cari nama produk, slug, atau jenis..."
                                    class="ml-2.5 w-full bg-transparent text-xs font-medium text-[#182B30] placeholder:font-normal placeholder:text-[#839599] outline-none sm:text-sm">

                                <button id="products-search-clear" type="button" aria-label="Hapus pencarian"
                                    class="ml-2 hidden h-5 w-5 shrink-0 cursor-pointer items-center justify-center rounded-full text-[#7D9195] outline-none transition-colors duration-200 hover:bg-[#DCE5E5] hover:text-[#182B30] focus-visible:ring-2 focus-visible:ring-[#087F83]/30">
                                    <svg class="h-3 w-3" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M18 6 6 18" />
                                        <path d="m6 6 12 12" />
                                    </svg>
                                </button>
                            </div>

                            {{-- Filter Jenis --}}
                            <div class="relative w-full shrink-0 sm:w-44">
                                <select id="products-type-filter" aria-label="Filter berdasarkan jenis produk"
                                    class="w-full cursor-pointer appearance-none rounded-full border border-[#DCE5E5] bg-[#F5F8F8] py-2 pl-4 pr-9 text-xs font-semibold text-[#2E4348] outline-none transition-all duration-200 hover:border-[#BFD4D4] focus:border-[#087F83] focus:bg-white focus:ring-2 focus:ring-[#087F83]/15">
                                    <option value="all">Semua Jenis</option>
                                    <option value="goods">Barang</option>
                                    <option value="service">Jasa</option>
                                    <option value="bundle">Bundle</option>
                                </select>
                                <svg class="pointer-events-none absolute right-3.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#7D9195]"
                                    aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </div>
                        </div>

                        {{-- Filter Pills Status --}}
                        <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter status produk">
                            @foreach ($filterOptions as $statusKey => $opt)
                                @php $isDefault = $statusKey === 'all'; @endphp
                                <button type="button" data-status-filter="{{ $statusKey }}"
                                    aria-pressed="{{ $isDefault ? 'true' : 'false' }}"
                                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border px-3 py-1.5 text-xs font-semibold outline-none transition-all duration-200 focus-visible:ring-2 focus-visible:ring-[#087F83]/35 {{ $isDefault ? 'border-[#043F42] bg-[#043F42] text-white shadow-sm' : 'border-[#DCE5E5] bg-white text-[#52666A] hover:border-[#C3E6E2] hover:bg-[#E8F8F6] hover:text-[#043F42]' }}">
                                    <span>{{ $opt['label'] }}</span>
                                    @if ($statusKey !== 'all' && $opt['count'] > 0)
                                        <span data-status-badge
                                            class="inline-flex min-w-[18px] items-center justify-center rounded-full bg-[#EFF5F5] px-1.5 py-0.5 text-[10px] font-bold leading-none tabular-nums text-[#52666A] transition-colors duration-200">
                                            {{ $opt['count'] }}
                                        </span>
                                    @endif
                                </button>
                            @endforeach
                        </div>

                    </div>

                    {{-- ==================================================== --}}
                    {{-- TABEL DESKTOP (md+) --}}
                    {{-- ==================================================== --}}
                    <div id="products-table-wrap" class="gx-pi-scroll hidden overflow-x-auto md:block">
                        <table class="w-full text-left text-sm">
                            <thead
                                class="border-b border-[#EDF1F1] bg-[#F8FAFA] text-[11px] font-bold uppercase tracking-[0.10em] text-[#64787C]">
                                <tr>
                                    <th class="px-6 py-3.5">Produk</th>
                                    <th class="px-4 py-3.5">Jenis</th>
                                    <th class="px-4 py-3.5">Harga</th>
                                    <th class="px-4 py-3.5">Stok</th>
                                    <th class="px-4 py-3.5">Status</th>
                                    <th class="px-6 py-3.5 text-right">Aksi</th>
                                </tr>
                            </thead>

                            <tbody id="products-table-body">
                                @foreach ($products as $product)
                                    @php
                                        $firstImage = $product->images?->first();
                                        $productInitial = mb_strtoupper(mb_substr(trim((string) $product->name) ?: 'P', 0, 1));
                                        $typeLabel = $typeLabels[$product->type] ?? ucfirst((string) $product->type);
                                        $typeClass = $typeBadgeClasses[$product->type] ?? 'border-[#DCE5E5] bg-[#F5F8F8] text-[#52666A]';
                                        $statusClass = $statusBadgeClasses[$product->status] ?? 'border-[#DCE5E5] bg-[#F5F8F8] text-[#52666A]';
                                        $dotClass = $statusDotClasses[$product->status] ?? 'bg-[#839599]';
                                        $stockVal = (int) ($product->stock ?? 0);
                                        $searchIndex = mb_strtolower(trim($product->name . ' ' . $product->slug . ' ' . $typeLabel . ' ' . $product->status));
                                    @endphp

                                    <tr data-product-row data-type="{{ $product->type }}" data-status="{{ $product->status }}"
                                        data-search="{{ $searchIndex }}"
                                        class="border-b border-[#EDF1F1] transition-colors duration-150 hover:bg-[#F5F8F8]/80 {{ $loop->last ? 'border-b-0' : '' }}">

                                        {{-- Produk --}}
                                        <td class="px-6 py-4">
                                            <div class="flex min-w-0 items-center gap-3.5">
                                                <div
                                                    class="h-12 w-12 shrink-0 overflow-hidden rounded-xl border border-[#DCE5E5] bg-[#EFF5F5]">
                                                    @if ($firstImage)
                                                        <img src="{{ asset('storage/' . $firstImage->image_path) }}"
                                                            alt="{{ $product->name }}" class="h-full w-full object-cover"
                                                            onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">
                                                        <div
                                                            class="hidden h-full w-full items-center justify-center bg-[#E8F8F6] font-heading text-base font-extrabold text-[#087F83]">
                                                            {{ $productInitial }}
                                                        </div>
                                                    @else
                                                        <div
                                                            class="flex h-full w-full items-center justify-center bg-[#E8F8F6] font-heading text-base font-extrabold text-[#087F83]">
                                                            {{ $productInitial }}
                                                        </div>
                                                    @endif
                                                </div>

                                                <div class="min-w-0">
                                                    <p class="max-w-[260px] truncate font-heading text-sm font-bold text-[#182B30]">
                                                        {{ $product->name }}
                                                    </p>
                                                    <p class="mt-0.5 max-w-[260px] truncate text-xs text-[#839599]">
                                                        {{ $product->slug }}
                                                    </p>
                                                </div>
                                            </div>
                                        </td>

                                        {{-- Jenis --}}
                                        <td class="px-4 py-4">
                                            <span
                                                class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-[11px] font-bold leading-tight {{ $typeClass }}">
                                                {{ $typeLabel }}
                                            </span>
                                        </td>

                                        {{-- Harga --}}
                                        <td class="whitespace-nowrap px-4 py-4 font-semibold tabular-nums text-[#182B30]">
                                            Rp{{ number_format((float) $product->price, 0, ',', '.') }}
                                        </td>

                                        {{-- Stok --}}
                                        <td class="whitespace-nowrap px-4 py-4">
                                            @if ($product->type === 'goods')
                                                <div class="flex items-center gap-1.5">
                                                    <span
                                                        class="font-bold tabular-nums {{ $stockVal <= 0 ? 'text-[#C94545]' : 'text-[#182B30]' }}">
                                                        {{ $stockVal }}
                                                    </span>
                                                    <span class="text-xs text-[#839599]">unit</span>
                                                    @if ($stockVal <= 0)
                                                        <span
                                                            class="inline-flex items-center rounded-full border border-[#F3C6C6] bg-[#FDF1F1] px-2 py-0.5 text-[10px] font-bold leading-none text-[#B83B3B]">
                                                            Habis
                                                        </span>
                                                    @endif
                                                </div>
                                            @elseif ($product->type === 'bundle')
                                                <span
                                                    class="inline-flex items-center rounded-full border border-[#DED2F2] bg-[#F4F0FA] px-2.5 py-0.5 text-[11px] font-semibold text-[#5F3F99]">
                                                    Stok otomatis
                                                </span>
                                            @else
                                                <span class="text-[#9FB0B3]">—</span>
                                            @endif
                                        </td>

                                        {{-- Status --}}
                                        <td class="px-4 py-4">
                                            <span
                                                class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-[11px] font-bold leading-none {{ $statusClass }}">
                                                <span class="h-1.5 w-1.5 rounded-full {{ $dotClass }}" aria-hidden="true"></span>
                                                {{ ucfirst($product->status) }}
                                            </span>

                                            @if ($product->status === 'rejected' && $product->rejection_reason)
                                                <p
                                                    class="mt-2 max-w-[190px] rounded-lg border border-[#F3C6C6] bg-[#FDF1F1] px-2.5 py-1.5 text-[11px] leading-snug text-[#9C2F2F]">
                                                    {{ $product->rejection_reason }}
                                                </p>
                                            @endif
                                        </td>

                                        {{-- Aksi --}}
                                        <td class="px-6 py-4">
                                            <div class="flex flex-wrap items-center justify-end gap-2">
                                                @if ($product->type === 'goods' && $product->status !== 'archived')
                                                    <button type="button" data-stock-open data-product-id="{{ $product->id }}"
                                                        data-product-name="{{ $product->name }}" data-product-stock="{{ $stockVal }}"
                                                        class="inline-flex h-8 cursor-pointer items-center gap-1.5 rounded-full border border-[#C3E6E2] bg-[#E8F8F6] px-3 text-xs font-semibold text-[#087F83] outline-none transition-colors duration-200 hover:border-[#087F83] hover:text-[#043F42] focus-visible:ring-2 focus-visible:ring-[#087F83]/30">
                                                        <svg class="h-3.5 w-3.5 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M12 3v18" />
                                                            <path d="M5 12h14" />
                                                        </svg>
                                                        <span>Stok</span>
                                                    </button>
                                                @endif

                                                <a href="{{ route('account.products.edit', $product) }}"
                                                    class="inline-flex h-8 items-center gap-1.5 rounded-full border border-[#CFDCDC] bg-white px-3 text-xs font-semibold text-[#2E4348] outline-none transition-colors duration-200 hover:border-[#087F83] hover:bg-[#EFF5F5] hover:text-[#043F42] focus-visible:ring-2 focus-visible:ring-[#087F83]/30">
                                                    <svg class="h-3.5 w-3.5 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round">
                                                        <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
                                                    </svg>
                                                    <span>Edit</span>
                                                </a>

                                                @if ($product->status !== 'archived')
                                                    <form action="{{ route('account.products.archive', $product) }}" method="POST"
                                                        data-archive-form data-product-name="{{ $product->name }}">
                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="submit"
                                                            class="inline-flex h-8 cursor-pointer items-center gap-1.5 rounded-full border border-[#F3C6C6] bg-[#FDF1F1] px-3 text-xs font-semibold text-[#C94545] outline-none transition-colors duration-200 hover:border-[#DC5555] hover:bg-[#FCE4E4] focus-visible:ring-2 focus-visible:ring-[#DC5555]/30">
                                                            <svg class="h-3.5 w-3.5 shrink-0" aria-hidden="true" viewBox="0 0 24 24"
                                                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                                stroke-linejoin="round">
                                                                <rect width="20" height="5" x="2" y="3" rx="1" />
                                                                <path d="M4 8v11a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8" />
                                                                <path d="M10 12h4" />
                                                            </svg>
                                                            <span>Arsipkan</span>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- ==================================================== --}}
                    {{-- KARTU PRODUK MOBILE (< md) --}} {{--====================================================--}} <div
                        id="products-mobile-list" class="divide-y divide-[#EDF1F1] md:hidden">
                        @foreach ($products as $product)
                            @php
                                $firstImage = $product->images?->first();
                                $productInitial = mb_strtoupper(mb_substr(trim((string) $product->name) ?: 'P', 0, 1));
                                $typeLabel = $typeLabels[$product->type] ?? ucfirst((string) $product->type);
                                $typeClass = $typeBadgeClasses[$product->type] ?? 'border-[#DCE5E5] bg-[#F5F8F8] text-[#52666A]';
                                $statusClass = $statusBadgeClasses[$product->status] ?? 'border-[#DCE5E5] bg-[#F5F8F8] text-[#52666A]';
                                $dotClass = $statusDotClasses[$product->status] ?? 'bg-[#839599]';
                                $stockVal = (int) ($product->stock ?? 0);
                                $searchIndex = mb_strtolower(trim($product->name . ' ' . $product->slug . ' ' . $typeLabel . ' ' . $product->status));
                            @endphp

                            <article data-product-card data-type="{{ $product->type }}" data-status="{{ $product->status }}"
                                data-search="{{ $searchIndex }}" class="space-y-3.5 p-4">

                                <div class="flex items-start gap-3">
                                    <div class="h-14 w-14 shrink-0 overflow-hidden rounded-xl border border-[#DCE5E5] bg-[#EFF5F5]">
                                        @if ($firstImage)
                                            <img src="{{ asset('storage/' . $firstImage->image_path) }}" alt="{{ $product->name }}"
                                                class="h-full w-full object-cover"
                                                onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">
                                            <div
                                                class="hidden h-full w-full items-center justify-center bg-[#E8F8F6] font-heading text-lg font-extrabold text-[#087F83]">
                                                {{ $productInitial }}
                                            </div>
                                        @else
                                            <div
                                                class="flex h-full w-full items-center justify-center bg-[#E8F8F6] font-heading text-lg font-extrabold text-[#087F83]">
                                                {{ $productInitial }}
                                            </div>
                                        @endif
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-start justify-between gap-2">
                                            <h3 class="truncate font-heading text-sm font-bold text-[#182B30]">
                                                {{ $product->name }}
                                            </h3>
                                            <span
                                                class="inline-flex shrink-0 items-center gap-1 rounded-full border px-2 py-0.5 text-[10px] font-bold leading-tight {{ $statusClass }}">
                                                <span class="h-1.5 w-1.5 rounded-full {{ $dotClass }}" aria-hidden="true"></span>
                                                {{ ucfirst($product->status) }}
                                            </span>
                                        </div>

                                        <p class="mt-0.5 truncate text-xs text-[#839599]">
                                            {{ $product->slug }}
                                        </p>

                                        <div class="mt-2 flex flex-wrap items-center gap-2">
                                            <span class="font-heading text-sm font-extrabold tabular-nums text-[#043F42]">
                                                Rp{{ number_format((float) $product->price, 0, ',', '.') }}
                                            </span>
                                            <span
                                                class="inline-flex items-center rounded-full border px-2 py-0.5 text-[10px] font-bold leading-tight {{ $typeClass }}">
                                                {{ $typeLabel }}
                                            </span>
                                            @if ($product->type === 'goods')
                                                <span
                                                    class="text-xs font-semibold tabular-nums {{ $stockVal <= 0 ? 'text-[#C94545]' : 'text-[#52666A]' }}">
                                                    Stok: {{ $stockVal }}
                                                </span>
                                            @elseif ($product->type === 'bundle')
                                                <span class="text-[11px] font-semibold text-[#5F3F99]">
                                                    Stok otomatis
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                @if ($product->status === 'rejected' && $product->rejection_reason)
                                    <div
                                        class="rounded-xl border border-[#F3C6C6] bg-[#FDF1F1] px-3 py-2 text-xs leading-relaxed text-[#9C2F2F]">
                                        <span class="font-bold">Alasan ditolak:</span> {{ $product->rejection_reason }}
                                    </div>
                                @endif

                                <div class="flex flex-wrap items-center gap-2 pt-0.5">
                                    @if ($product->type === 'goods' && $product->status !== 'archived')
                                        <button type="button" data-stock-open data-product-id="{{ $product->id }}"
                                            data-product-name="{{ $product->name }}" data-product-stock="{{ $stockVal }}"
                                            class="inline-flex h-9 flex-1 cursor-pointer items-center justify-center gap-1.5 rounded-full border border-[#C3E6E2] bg-[#E8F8F6] px-3 text-xs font-semibold text-[#087F83] outline-none transition-colors duration-200 hover:border-[#087F83] hover:text-[#043F42]">
                                            <svg class="h-3.5 w-3.5 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M12 3v18" />
                                                <path d="M5 12h14" />
                                            </svg>
                                            <span>Atur Stok</span>
                                        </button>
                                    @endif

                                    <a href="{{ route('account.products.edit', $product) }}"
                                        class="inline-flex h-9 flex-1 items-center justify-center gap-1.5 rounded-full border border-[#CFDCDC] bg-white px-3 text-xs font-semibold text-[#2E4348] outline-none transition-colors duration-200 hover:border-[#087F83] hover:bg-[#EFF5F5] hover:text-[#043F42]">
                                        <svg class="h-3.5 w-3.5 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
                                        </svg>
                                        <span>Edit</span>
                                    </a>

                                    @if ($product->status !== 'archived')
                                        <form action="{{ route('account.products.archive', $product) }}" method="POST" class="flex-1"
                                            data-archive-form data-product-name="{{ $product->name }}">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="inline-flex h-9 w-full cursor-pointer items-center justify-center gap-1.5 rounded-full border border-[#F3C6C6] bg-[#FDF1F1] px-3 text-xs font-semibold text-[#C94545] outline-none transition-colors duration-200 hover:border-[#DC5555] hover:bg-[#FCE4E4]">
                                                <svg class="h-3.5 w-3.5 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <rect width="20" height="5" x="2" y="3" rx="1" />
                                                    <path d="M4 8v11a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8" />
                                                    <path d="M10 12h4" />
                                                </svg>
                                                <span>Arsipkan</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>

                            </article>
                        @endforeach
            </div>

            {{-- Empty State Hasil Filter --}}
            <div id="products-filter-empty" class="hidden flex-col items-center justify-center px-6 py-14 text-center">
                <div
                    class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl border border-[#C3E6E2] bg-[#E8F8F6] text-[#087F83]">
                    <svg class="h-6 w-6" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                </div>
                <h3 class="font-heading text-base font-extrabold tracking-tight text-[#182B30]">
                    Tidak Ada Produk yang Cocok
                </h3>
                <p class="mt-1.5 max-w-xs text-xs leading-relaxed text-[#64787C]">
                    Coba ubah kata kunci pencarian, jenis produk, atau filter status di halaman ini.
                </p>
                <button id="products-filter-reset" type="button"
                    class="mt-5 inline-flex h-9 cursor-pointer items-center gap-1.5 rounded-full border border-[#C3E6E2] bg-[#E8F8F6] px-4 text-xs font-semibold text-[#087F83] outline-none transition-colors duration-200 hover:border-[#087F83] hover:text-[#043F42] focus-visible:ring-2 focus-visible:ring-[#087F83]/30">
                    Reset Filter
                </button>
            </div>

            </section>

            {{-- Pagination (terpisah, selaras dengan halaman Notifikasi & Pesan) --}}
            @if ($hasPages)
                <div id="gx-pi-pagination" data-pi-reveal="up"
                    class="gx-pi-reveal rounded-2xl border border-[#DCE5E5] bg-white px-4 py-3.5 shadow-sm shadow-[#043F42]/[0.03] sm:px-5">
                    {{ $products->links() }}
                </div>
            @endif

        @endif

    </div>

    {{-- ================================================================ --}}
    {{-- MODAL ATUR STOK --}}
    {{-- ================================================================ --}}
    <div id="stockModal" role="dialog" aria-modal="true" aria-labelledby="stockModalTitle" aria-hidden="true"
        class="gx-pi-modal fixed inset-0 z-50 flex items-center justify-center bg-[#043F42]/35 p-4 backdrop-blur-[2px]">

        <div
            class="gx-pi-modal-panel w-full max-w-md overflow-hidden rounded-2xl border border-[#DCE5E5] bg-white shadow-2xl shadow-[#043F42]/20">

            {{-- Header Modal --}}
            <div class="flex items-start justify-between gap-3 border-b border-[#E2ECEC] bg-[#EFF5F5] px-5 py-4 sm:px-6">
                <div class="min-w-0">
                    <h2 id="stockModalTitle" class="font-heading text-lg font-extrabold tracking-tight text-[#182B30]">
                        Atur Stok
                    </h2>
                    <p id="stockProductName" class="mt-0.5 truncate text-xs font-medium text-[#52666A]"></p>
                </div>

                <button type="button" data-stock-close aria-label="Tutup modal atur stok"
                    class="flex h-8 w-8 shrink-0 cursor-pointer items-center justify-center rounded-full border border-[#CFDCDC] bg-white text-[#52666A] outline-none transition-colors duration-200 hover:border-[#087F83] hover:text-[#043F42] focus-visible:ring-2 focus-visible:ring-[#087F83]/30">
                    <svg class="h-4 w-4" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </button>
            </div>

            {{-- Isi Modal --}}
            <div class="p-5 sm:p-6">

                <div
                    class="mb-5 flex items-center justify-between gap-3 rounded-xl border border-[#C3E6E2] bg-[#EDF8F6] px-4 py-3.5">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.10em] text-[#52666A]">
                            Stok Saat Ini
                        </p>
                        <p class="mt-0.5 font-heading text-2xl font-extrabold tabular-nums text-[#043F42]">
                            <span id="currentStock">0</span>
                            <span class="text-sm font-semibold text-[#087F83]">unit</span>
                        </p>
                    </div>

                    <div id="stockPreviewBox" class="hidden text-right">
                        <p class="text-[10px] font-bold uppercase tracking-[0.10em] text-[#64787C]">
                            Estimasi Akhir
                        </p>
                        <p id="stockPreviewValue"
                            class="mt-0.5 font-heading text-lg font-extrabold tabular-nums text-[#087F83]">
                            0 unit
                        </p>
                    </div>
                </div>

                <form id="stockForm" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="stockDirection" class="mb-1.5 block text-sm font-semibold text-[#182B30]">
                            Jenis Penyesuaian
                        </label>
                        <div class="relative">
                            <select name="direction" id="stockDirection" required
                                class="w-full appearance-none rounded-xl border border-[#DCE5E5] bg-[#F5F8F8] py-2.5 pl-4 pr-10 text-sm font-medium text-[#182B30] outline-none transition-all duration-200 focus:border-[#087F83] focus:bg-white focus:ring-2 focus:ring-[#087F83]/15">
                                <option value="add">Tambah Stok (+)</option>
                                <option value="remove">Kurangi Stok (-)</option>
                            </select>
                            <svg class="pointer-events-none absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#7D9195]"
                                aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </div>
                    </div>

                    <div>
                        <label for="stockQuantity" class="mb-1.5 block text-sm font-semibold text-[#182B30]">
                            Jumlah
                        </label>
                        <input id="stockQuantity" type="number" name="quantity" min="1" max="999999" required
                            placeholder="Masukkan jumlah stok"
                            class="w-full rounded-xl border border-[#DCE5E5] bg-[#F5F8F8] px-4 py-2.5 text-sm tabular-nums text-[#182B30] placeholder:text-[#839599] outline-none transition-all duration-200 focus:border-[#087F83] focus:bg-white focus:ring-2 focus:ring-[#087F83]/15">
                        <p id="stockWarningText" class="mt-1.5 hidden text-xs font-medium text-[#C94545]">
                            Jumlah pengurangan melebihi stok saat ini.
                        </p>
                    </div>

                    <div>
                        <label for="stockNote" class="mb-1.5 block text-sm font-semibold text-[#182B30]">
                            Catatan <span class="font-normal text-[#839599]">(opsional)</span>
                        </label>
                        <textarea id="stockNote" name="note" rows="3" maxlength="500"
                            placeholder="Contoh: Restock barang dari supplier"
                            class="gx-pi-scroll w-full resize-none rounded-xl border border-[#DCE5E5] bg-[#F5F8F8] px-4 py-2.5 text-sm leading-relaxed text-[#182B30] placeholder:text-[#839599] outline-none transition-all duration-200 focus:border-[#087F83] focus:bg-white focus:ring-2 focus:ring-[#087F83]/15"></textarea>
                    </div>

                    <div class="flex items-center gap-2.5 pt-2">
                        <button type="button" data-stock-close
                            class="inline-flex h-11 flex-1 cursor-pointer items-center justify-center rounded-full border border-[#CFDCDC] bg-white px-5 text-sm font-semibold text-[#2E4348] outline-none transition-colors duration-200 hover:border-[#087F83] hover:bg-[#E8F8F6] hover:text-[#043F42] focus-visible:ring-2 focus-visible:ring-[#087F83]/30">
                            Batal
                        </button>

                        <button type="submit" id="stockSubmitBtn"
                            class="gx-pi-btn-sheen inline-flex h-11 flex-1 cursor-pointer items-center justify-center gap-2 rounded-full bg-[#043F42] px-5 text-sm font-semibold text-white shadow-sm outline-none transition-all duration-200 hover:bg-[#087F83] active:scale-[0.98] focus-visible:ring-2 focus-visible:ring-[#087F83]/40 disabled:cursor-not-allowed disabled:opacity-70">
                            <span>Simpan Stok</span>
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    {{-- ================================================================ --}}
    {{-- MODAL KONFIRMASI ARSIPKAN --}}
    {{-- ================================================================ --}}
    <div id="archiveModal" role="dialog" aria-modal="true" aria-labelledby="archiveModalTitle" aria-hidden="true"
        class="gx-pi-modal fixed inset-0 z-50 flex items-center justify-center bg-[#043F42]/35 p-4 backdrop-blur-[2px]">

        <div
            class="gx-pi-modal-panel w-full max-w-sm overflow-hidden rounded-2xl border border-[#DCE5E5] bg-white shadow-2xl shadow-[#043F42]/20">
            <div class="p-6 text-center">
                <div
                    class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-2xl border border-[#F3C6C6] bg-[#FDF1F1] text-[#DC5555]">
                    <svg class="h-6 w-6" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="20" height="5" x="2" y="3" rx="1" />
                        <path d="M4 8v11a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8" />
                        <path d="M10 12h4" />
                    </svg>
                </div>

                <h2 id="archiveModalTitle" class="font-heading text-lg font-extrabold tracking-tight text-[#182B30]">
                    Arsipkan Produk?
                </h2>
                <p class="mt-2 text-xs leading-relaxed text-[#64787C] sm:text-sm">
                    Produk <strong id="archiveProductName" class="text-[#182B30]"></strong> akan dipindahkan ke
                    arsip dan tidak tampil aktif di marketplace.
                </p>

                <div class="mt-6 flex items-center gap-2.5">
                    <button type="button" data-archive-cancel
                        class="inline-flex h-10 flex-1 cursor-pointer items-center justify-center rounded-full border border-[#CFDCDC] bg-white px-4 text-sm font-semibold text-[#2E4348] outline-none transition-colors duration-200 hover:border-[#087F83] hover:bg-[#E8F8F6] hover:text-[#043F42] focus-visible:ring-2 focus-visible:ring-[#087F83]/30">
                        Batal
                    </button>
                    <button type="button" id="archiveConfirmBtn"
                        class="inline-flex h-10 flex-1 cursor-pointer items-center justify-center gap-2 rounded-full bg-[#C94545] px-4 text-sm font-semibold text-white outline-none transition-colors duration-200 hover:bg-[#B03535] active:scale-[0.98] focus-visible:ring-2 focus-visible:ring-[#DC5555]/40 disabled:cursor-not-allowed disabled:opacity-70">
                        <span>Arsipkan</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ================================================================ --}}
    {{-- SCOPED SCRIPT: ANIMATION, FILTER, STOCK & ARCHIVE MODALS --}}
    {{-- ================================================================ --}}
    <script>
        (function () {
            const root = document.getElementById('gx-products-index-root');
            if (!root) return;

            const prefersReduced = window.matchMedia &&
                window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            const numberFmt = new Intl.NumberFormat('id-ID');

            // --------------------------------------------------------------
            // 1. One-Shot Smooth Scroll Reveal
            // --------------------------------------------------------------
            if (!prefersReduced && typeof IntersectionObserver !== 'undefined') {
                const targets = Array.from(root.querySelectorAll('.gx-pi-reveal'));

                function settle(el) {
                    clearTimeout(el._gxPiTimer);
                    el.classList.add('gx-pi-settled');
                    el.style.transitionDelay = '';
                }

                function reveal(el, delayMs) {
                    if (el.classList.contains('gx-pi-in') || el.classList.contains('gx-pi-settled')) return;
                    if (delayMs > 0) el.style.transitionDelay = delayMs + 'ms';
                    el.classList.add('gx-pi-in');
                    clearTimeout(el._gxPiTimer);
                    el._gxPiTimer = setTimeout(() => settle(el), delayMs + 850);
                }

                targets.forEach(function (el) {
                    el.addEventListener('transitionend', function (e) {
                        if (e.target !== el || e.propertyName !== 'transform') return;
                        if (el.classList.contains('gx-pi-in')) settle(el);
                    });
                });

                root.classList.add('gx-pi-anim-ready');

                const io = new IntersectionObserver(function (entries) {
                    const entering = entries
                        .filter((entry) => entry.isIntersecting)
                        .sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top);

                    entering.forEach(function (entry, idx) {
                        io.unobserve(entry.target);
                        reveal(entry.target, Math.min(idx * 60, 280));
                    });
                }, {
                    root: null,
                    rootMargin: '0px 0px -20px 0px',
                    threshold: 0.01
                });

                const vh = window.innerHeight || 800;
                const initial = [];

                targets.forEach(function (el) {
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
                    requestAnimationFrame(function () {
                        requestAnimationFrame(function () {
                            initial.forEach(function (el, idx) {
                                reveal(el, Math.min(idx * 60, 300));
                            });
                        });
                    });
                }

                let scrollRaf = null;
                window.addEventListener('scroll', function () {
                    if (scrollRaf) return;
                    scrollRaf = requestAnimationFrame(function () {
                        const height = window.innerHeight || 800;
                        const nearBottom =
                            (window.scrollY + height) >= (document.documentElement.scrollHeight - 90);
                        root.querySelectorAll('.gx-pi-reveal:not(.gx-pi-in):not(.gx-pi-settled)').forEach(
                            function (el, idx) {
                                const rect = el.getBoundingClientRect();
                                if (nearBottom || rect.bottom < height) {
                                    reveal(el, Math.min(idx * 45, 200));
                                }
                            }
                        );
                        scrollRaf = null;
                    });
                }, {
                    passive: true
                });
            }

            // --------------------------------------------------------------
            // 2. Dismiss Alert Flash Messages
            // --------------------------------------------------------------
            root.querySelectorAll('[data-gx-dismiss]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const alertEl = btn.closest('[data-gx-alert]');
                    if (!alertEl) return;
                    alertEl.style.maxHeight = alertEl.offsetHeight + 'px';
                    void alertEl.offsetHeight;
                    alertEl.classList.add('gx-pi-alert-dismissing');
                    setTimeout(() => alertEl.remove(), 300);
                });
            });

            // --------------------------------------------------------------
            // 3. Pencarian & Filter Produk (Client-Side pada Halaman Aktif)
            // --------------------------------------------------------------
            const tableRows = Array.from(root.querySelectorAll('[data-product-row]'));
            const mobileCards = Array.from(root.querySelectorAll('[data-product-card]'));
            const tableWrap = document.getElementById('products-table-wrap');
            const mobileList = document.getElementById('products-mobile-list');
            const emptyFilterState = document.getElementById('products-filter-empty');
            const visibleInfo = document.getElementById('products-visible-info');

            const searchInput = document.getElementById('products-search-input');
            const clearBtn = document.getElementById('products-search-clear');
            const typeFilter = document.getElementById('products-type-filter');
            const statusBtns = Array.from(root.querySelectorAll('[data-status-filter]'));
            const resetBtn = document.getElementById('products-filter-reset');

            const defaultInfoText = visibleInfo?.dataset.defaultText || '';
            const pageCount = Number(visibleInfo?.dataset.pageCount) || tableRows.length;
            const isPaginated = visibleInfo?.dataset.paginated === '1';

            const activeBtnClasses = ['border-[#043F42]', 'bg-[#043F42]', 'text-white', 'shadow-sm'];
            const inactiveBtnClasses = [
                'border-[#DCE5E5]', 'bg-white', 'text-[#52666A]',
                'hover:border-[#C3E6E2]', 'hover:bg-[#E8F8F6]', 'hover:text-[#043F42]'
            ];

            const activeBadgeClasses = ['bg-[#08BDB5]', 'text-[#043F42]'];
            const inactiveBadgeClasses = ['bg-[#EFF5F5]', 'text-[#52666A]'];

            let activeStatus = 'all';

            function matches(el, query, selectedType) {
                const status = el.dataset.status || '';
                const type = el.dataset.type || '';
                const haystack = el.dataset.search || '';

                const matchStatus = activeStatus === 'all' || status === activeStatus;
                const matchType = selectedType === 'all' || type === selectedType;
                const matchQuery = query === '' || haystack.includes(query);

                return matchStatus && matchType && matchQuery;
            }

            function applyFilter() {
                if (!tableRows.length && !mobileCards.length) return;

                const query = (searchInput?.value || '').trim().toLowerCase();
                const selectedType = typeFilter?.value || 'all';
                const isFiltering = query !== '' || selectedType !== 'all' || activeStatus !== 'all';

                if (clearBtn) {
                    clearBtn.classList.toggle('hidden', query.length === 0);
                    clearBtn.classList.toggle('flex', query.length > 0);
                }

                let visibleCount = 0;
                let lastVisibleRow = null;

                tableRows.forEach(function (row) {
                    const isVisible = matches(row, query, selectedType);
                    row.classList.toggle('hidden', !isVisible);
                    row.classList.remove('border-b-0');
                    if (isVisible) {
                        visibleCount++;
                        lastVisibleRow = row;
                    }
                });

                if (lastVisibleRow) {
                    lastVisibleRow.classList.add('border-b-0');
                }

                mobileCards.forEach(function (card) {
                    const isVisible = matches(card, query, selectedType);
                    card.classList.toggle('hidden', !isVisible);
                });

                if (!tableRows.length && mobileCards.length) {
                    visibleCount = mobileCards.filter((card) => !card.classList.contains('hidden')).length;
                }

                const hasResults = visibleCount > 0;

                tableWrap?.classList.toggle('md:hidden', !hasResults);
                mobileList?.classList.toggle('hidden', !hasResults);

                if (emptyFilterState) {
                    emptyFilterState.classList.toggle('hidden', hasResults);
                    emptyFilterState.classList.toggle('flex', !hasResults);
                }

                if (visibleInfo) {
                    if (isFiltering) {
                        visibleInfo.textContent = isPaginated
                            ? `Menampilkan ${visibleCount} dari ${pageCount} di halaman ini`
                            : `Menampilkan ${visibleCount} dari ${pageCount} produk`;
                    } else {
                        visibleInfo.textContent = defaultInfoText;
                    }
                }
            }

            function setStatusFilter(nextStatus) {
                activeStatus = nextStatus;

                statusBtns.forEach(function (btn) {
                    const isActive = btn.dataset.statusFilter === nextStatus;
                    btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');

                    if (isActive) {
                        btn.classList.remove(...inactiveBtnClasses);
                        btn.classList.add(...activeBtnClasses);
                    } else {
                        btn.classList.remove(...activeBtnClasses);
                        btn.classList.add(...inactiveBtnClasses);
                    }

                    const badge = btn.querySelector('[data-status-badge]');
                    if (badge) {
                        if (isActive) {
                            badge.classList.remove(...inactiveBadgeClasses);
                            badge.classList.add(...activeBadgeClasses);
                        } else {
                            badge.classList.remove(...activeBadgeClasses);
                            badge.classList.add(...inactiveBadgeClasses);
                        }
                    }
                });

                applyFilter();
            }

            statusBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    setStatusFilter(btn.dataset.statusFilter || 'all');
                });
            });

            searchInput?.addEventListener('input', applyFilter);
            searchInput?.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && searchInput.value !== '') {
                    searchInput.value = '';
                    applyFilter();
                }
            });

            clearBtn?.addEventListener('click', function () {
                if (searchInput) {
                    searchInput.value = '';
                    searchInput.focus();
                }
                applyFilter();
            });

            typeFilter?.addEventListener('change', applyFilter);

            resetBtn?.addEventListener('click', function () {
                if (searchInput) searchInput.value = '';
                if (typeFilter) typeFilter.value = 'all';
                setStatusFilter('all');
            });

            // --------------------------------------------------------------
            // 4. Utilitas Body Scroll Lock & Modal
            // --------------------------------------------------------------
            const stockModal = document.getElementById('stockModal');
            const archiveModal = document.getElementById('archiveModal');

            let previousBodyOverflow = '';
            let lastFocusedEl = null;

            function syncBodyLock() {
                const anyOpen =
                    stockModal?.classList.contains('is-open') ||
                    archiveModal?.classList.contains('is-open');

                if (anyOpen) {
                    if (document.body.style.overflow !== 'hidden') {
                        previousBodyOverflow = document.body.style.overflow;
                    }
                    document.body.style.overflow = 'hidden';
                } else {
                    document.body.style.overflow = previousBodyOverflow;
                }
            }

            function restoreFocus() {
                if (lastFocusedEl && document.body.contains(lastFocusedEl)) {
                    try {
                        lastFocusedEl.focus();
                    } catch (e) {
                        // ignore
                    }
                }
                lastFocusedEl = null;
            }

            // --------------------------------------------------------------
            // 5. Modal Atur Stok
            // --------------------------------------------------------------
            const stockForm = document.getElementById('stockForm');
            const stockProductName = document.getElementById('stockProductName');
            const currentStockEl = document.getElementById('currentStock');
            const stockDirection = document.getElementById('stockDirection');
            const stockQuantity = document.getElementById('stockQuantity');
            const stockNote = document.getElementById('stockNote');
            const stockPreviewBox = document.getElementById('stockPreviewBox');
            const stockPreviewValue = document.getElementById('stockPreviewValue');
            const stockWarningText = document.getElementById('stockWarningText');
            const stockSubmitBtn = document.getElementById('stockSubmitBtn');
            const defaultStockSubmitHtml = stockSubmitBtn ? stockSubmitBtn.innerHTML : '';

            let activeStockValue = 0;

            function updateStockEstimate() {
                if (!stockPreviewBox || !stockPreviewValue || !stockQuantity || !stockDirection) return;

                const qty = Number(stockQuantity.value);
                if (!stockQuantity.value.trim() || !Number.isFinite(qty) || qty <= 0) {
                    stockPreviewBox.classList.add('hidden');
                    stockWarningText?.classList.add('hidden');
                    return;
                }

                const dir = stockDirection.value;
                const nextVal = dir === 'remove' ? activeStockValue - qty : activeStockValue + qty;

                stockPreviewBox.classList.remove('hidden');
                stockPreviewValue.textContent = `${numberFmt.format(nextVal)} unit`;

                const isNegative = nextVal < 0;
                stockPreviewValue.classList.toggle('text-[#C94545]', isNegative);
                stockPreviewValue.classList.toggle('text-[#087F83]', !isNegative);
                stockWarningText?.classList.toggle('hidden', !isNegative);
            }

            function openStockModal(productId, productName, stock) {
                if (!stockModal || !stockForm) return;

                lastFocusedEl = document.activeElement;
                activeStockValue = Number(stock) || 0;

                stockForm.action = `/account/products/${productId}/stock`;
                stockForm.dataset.submitting = '';

                if (stockProductName) stockProductName.textContent = productName || '';
                if (currentStockEl) currentStockEl.textContent = numberFmt.format(activeStockValue);

                if (stockDirection) stockDirection.value = 'add';
                if (stockQuantity) stockQuantity.value = '';
                if (stockNote) stockNote.value = '';
                if (stockSubmitBtn) {
                    stockSubmitBtn.disabled = false;
                    stockSubmitBtn.innerHTML = defaultStockSubmitHtml;
                }

                updateStockEstimate();

                stockModal.classList.add('is-open');
                stockModal.setAttribute('aria-hidden', 'false');
                syncBodyLock();

                setTimeout(function () {
                    stockQuantity?.focus();
                }, 60);
            }

            function closeStockModal() {
                if (!stockModal) return;
                stockModal.classList.remove('is-open');
                stockModal.setAttribute('aria-hidden', 'true');
                syncBodyLock();
                restoreFocus();
            }

            // Ekspos global agar tetap kompatibel jika dipanggil dari luar
            window.openStockModal = openStockModal;
            window.closeStockModal = closeStockModal;

            root.querySelectorAll('[data-stock-open]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    openStockModal(
                        btn.dataset.productId,
                        btn.dataset.productName,
                        btn.dataset.productStock
                    );
                });
            });

            stockModal?.querySelectorAll('[data-stock-close]').forEach(function (btn) {
                btn.addEventListener('click', closeStockModal);
            });

            stockModal?.addEventListener('click', function (event) {
                if (event.target === stockModal) {
                    closeStockModal();
                }
            });

            stockDirection?.addEventListener('change', updateStockEstimate);
            stockQuantity?.addEventListener('input', updateStockEstimate);

            stockForm?.addEventListener('submit', function (e) {
                if (stockForm.dataset.submitting === '1') {
                    e.preventDefault();
                    return;
                }
                stockForm.dataset.submitting = '1';

                if (stockSubmitBtn) {
                    stockSubmitBtn.disabled = true;
                    stockSubmitBtn.innerHTML =
                        '<svg class="gx-pi-spinner h-4 w-4 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none">' +
                        '<circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" class="opacity-25"></circle>' +
                        '<path d="M22 12a10 10 0 0 0-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round"></path>' +
                        '</svg><span>Menyimpan...</span>';
                }
            });

            // --------------------------------------------------------------
            // 6. Modal Konfirmasi Arsipkan
            // --------------------------------------------------------------
            const archiveProductName = document.getElementById('archiveProductName');
            const archiveConfirmBtn = document.getElementById('archiveConfirmBtn');
            const defaultArchiveBtnHtml = archiveConfirmBtn ? archiveConfirmBtn.innerHTML : '';
            let pendingArchiveForm = null;

            function openArchiveModal(form) {
                if (!archiveModal) return;
                lastFocusedEl = document.activeElement;
                pendingArchiveForm = form;

                if (archiveProductName) {
                    archiveProductName.textContent = form.dataset.productName || 'ini';
                }
                if (archiveConfirmBtn) {
                    archiveConfirmBtn.disabled = false;
                    archiveConfirmBtn.innerHTML = defaultArchiveBtnHtml;
                }

                archiveModal.classList.add('is-open');
                archiveModal.setAttribute('aria-hidden', 'false');
                syncBodyLock();

                setTimeout(function () {
                    archiveConfirmBtn?.focus();
                }, 60);
            }

            function closeArchiveModal() {
                if (!archiveModal) return;
                archiveModal.classList.remove('is-open');
                archiveModal.setAttribute('aria-hidden', 'true');
                pendingArchiveForm = null;
                syncBodyLock();
                restoreFocus();
            }

            root.querySelectorAll('[data-archive-form]').forEach(function (form) {
                form.addEventListener('submit', function (e) {
                    if (form.dataset.archiveConfirmed === '1') return;
                    e.preventDefault();
                    openArchiveModal(form);
                });
            });

            archiveModal?.querySelectorAll('[data-archive-cancel]').forEach(function (btn) {
                btn.addEventListener('click', closeArchiveModal);
            });

            archiveModal?.addEventListener('click', function (event) {
                if (event.target === archiveModal) {
                    closeArchiveModal();
                }
            });

            archiveConfirmBtn?.addEventListener('click', function () {
                if (!pendingArchiveForm) return;
                const formToSubmit = pendingArchiveForm;
                formToSubmit.dataset.archiveConfirmed = '1';

                archiveConfirmBtn.disabled = true;
                archiveConfirmBtn.innerHTML =
                    '<svg class="gx-pi-spinner h-4 w-4 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none">' +
                    '<circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" class="opacity-25"></circle>' +
                    '<path d="M22 12a10 10 0 0 0-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round"></path>' +
                    '</svg><span>Mengarsipkan...</span>';

                formToSubmit.submit();
            });

            // Tutup modal yang sedang terbuka dengan tombol Escape
            document.addEventListener('keydown', function (event) {
                if (event.key !== 'Escape') return;
                if (stockModal?.classList.contains('is-open')) {
                    closeStockModal();
                } else if (archiveModal?.classList.contains('is-open')) {
                    closeArchiveModal();
                }
            });

            // Reset state tombol jika kembali lewat bfcache browser
            window.addEventListener('pageshow', function (e) {
                if (!e.persisted) return;
                if (stockForm && stockSubmitBtn) {
                    stockForm.dataset.submitting = '';
                    stockSubmitBtn.disabled = false;
                    stockSubmitBtn.innerHTML = defaultStockSubmitHtml;
                }
                if (archiveConfirmBtn) {
                    archiveConfirmBtn.disabled = false;
                    archiveConfirmBtn.innerHTML = defaultArchiveBtnHtml;
                }
                root.querySelectorAll('[data-archive-form]').forEach(function (form) {
                    form.dataset.archiveConfirmed = '';
                });
            });
        })();
    </script>

@endsection