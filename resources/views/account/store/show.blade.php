@extends('layouts.student')

@section('title', 'Toko Saya')
@section('page-heading', 'Toko Saya')

@section('content')

    @php
        $totalProducts = $store->products()->count();
        $publishedProducts = $store->products()->where('status', 'published')->count();
        $pendingProducts = $store->products()->where('status', 'pending')->count();

        $storeNameTrimmed = trim((string) $store->store_name);
        $storeInitial = $storeNameTrimmed !== ''
            ? mb_strtoupper(mb_substr($storeNameTrimmed, 0, 1))
            : '';

        $statusKey = strtolower((string) ($store->status ?? 'active'));

        $statusBadgeClass = match ($statusKey) {
            'active', 'approved', 'published' => 'border-[#C3E6E2] bg-[#EDF8F6] text-[#087F83]',
            'pending' => 'border-[#F0D9AC] bg-[#FEF8EC] text-[#9A6A16]',
            'suspended', 'rejected', 'inactive' => 'border-[#F3C6C6] bg-[#FDF1F1] text-[#B83B3B]',
            default => 'border-[#CFDCDC] bg-white/90 text-[#2E4348]',
        };

        $statusDotClass = match ($statusKey) {
            'active', 'approved', 'published' => 'bg-[#08BDB5]',
            'pending' => 'bg-[#D6921A]',
            'suspended', 'rejected', 'inactive' => 'bg-[#DC5555]',
            default => 'bg-[#839599]',
        };

        $shouldPulseStatus = in_array($statusKey, ['active', 'approved', 'published', 'pending'], true);
        $hasProductsIndexRoute = \Illuminate\Support\Facades\Route::has('account.products.index');
    @endphp

    <style>
        /* ============================================================== */
        /* SCOPED STORE PROFILE STYLES & SMOOTH ANIMATIONS                */
        /* ============================================================== */
        #gx-store-show-root {
            --gx-ss-ease: cubic-bezier(0.22, 1, 0.36, 1);
            --gx-ss-spring: cubic-bezier(0.16, 1, 0.3, 1);
            overflow-x: clip;
        }

        /* Ambient drift halus pada orb header & banner */
        @keyframes gxSsDriftA {

            0%,
            100% {
                transform: translate3d(0, 0, 0) scale(1);
            }

            50% {
                transform: translate3d(-12px, 10px, 0) scale(1.06);
            }
        }

        @keyframes gxSsDriftB {

            0%,
            100% {
                transform: translate3d(0, 0, 0) scale(1);
            }

            50% {
                transform: translate3d(14px, -8px, 0) scale(1.08);
            }
        }

        /* Dot status hidup halus */
        @keyframes gxSsPulseDot {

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
        @keyframes gxSsFloat {

            0%,
            100% {
                transform: translate3d(0, 0, 0);
            }

            50% {
                transform: translate3d(0, -8px, 0);
            }
        }

        @keyframes gxSsRing {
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
        @keyframes gxSsItemIn {
            from {
                opacity: 0;
                transform: translate3d(0, 10px, 0);
            }

            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        .gx-ss-orb-a {
            animation: gxSsDriftA 13s ease-in-out infinite;
        }

        .gx-ss-orb-b {
            animation: gxSsDriftB 16s ease-in-out infinite;
        }

        .gx-ss-dot-pulse {
            animation: gxSsPulseDot 2.6s ease-in-out infinite;
        }

        .gx-ss-float {
            animation: gxSsFloat 3.6s ease-in-out infinite;
        }

        .gx-ss-empty-ring {
            animation: gxSsRing 2.8s var(--gx-ss-ease) infinite;
        }

        @media (prefers-reduced-motion: no-preference) {
            #gx-ss-header .gx-ss-hitem {
                animation: gxSsItemIn 0.50s var(--gx-ss-ease) backwards;
            }

            #gx-ss-header .gx-ss-hitem[data-h-i="1"] {
                animation-delay: 0.05s;
            }

            #gx-ss-header .gx-ss-hitem[data-h-i="2"] {
                animation-delay: 0.11s;
            }

            #gx-ss-header .gx-ss-hitem[data-h-i="3"] {
                animation-delay: 0.16s;
            }

            #gx-ss-header .gx-ss-hitem[data-h-i="4"] {
                animation-delay: 0.21s;
            }
        }

        /* One-shot slide-in reveal (aktif hanya setelah JS siap -> fallback 100% aman) */
        #gx-store-show-root.gx-ss-anim-ready .gx-ss-reveal:not(.gx-ss-settled) {
            opacity: 0;
            transform: translate3d(0, 22px, 0) scale(0.99);
            will-change: opacity, transform;
            transition-property: opacity, transform !important;
            transition-duration: 0.60s, 0.72s !important;
            transition-timing-function: var(--gx-ss-ease), var(--gx-ss-spring) !important;
        }

        #gx-store-show-root.gx-ss-anim-ready .gx-ss-reveal[data-ss-reveal="down"]:not(.gx-ss-settled) {
            transform: translate3d(0, -16px, 0) scale(0.99);
        }

        #gx-store-show-root.gx-ss-anim-ready .gx-ss-reveal[data-ss-reveal="scale"]:not(.gx-ss-settled) {
            transform: translate3d(0, 18px, 0) scale(0.965);
        }

        #gx-store-show-root.gx-ss-anim-ready .gx-ss-reveal.gx-ss-in:not(.gx-ss-settled) {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        /* Shimmer sweep halus pada tombol aktif */
        .gx-ss-btn-sheen {
            position: relative;
            overflow: hidden;
        }

        .gx-ss-btn-sheen::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(110deg,
                    transparent 25%,
                    rgba(255, 255, 255, 0.20) 50%,
                    transparent 75%);
            transform: translate3d(-120%, 0, 0);
            transition: transform 0.65s var(--gx-ss-ease);
            pointer-events: none;
        }

        .gx-ss-btn-sheen:hover:not(:disabled)::after {
            transform: translate3d(120%, 0, 0);
        }

        @media (prefers-reduced-motion: reduce) {
            #gx-store-show-root.gx-ss-anim-ready .gx-ss-reveal:not(.gx-ss-settled) {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
                will-change: auto !important;
            }

            .gx-ss-orb-a,
            .gx-ss-orb-b,
            .gx-ss-dot-pulse,
            .gx-ss-float,
            .gx-ss-empty-ring,
            #gx-ss-header .gx-ss-hitem {
                animation: none !important;
            }

            .gx-ss-btn-sheen::after {
                display: none !important;
            }
        }
    </style>

    <div id="gx-store-show-root" data-no-reveal class="mx-auto w-full max-w-6xl space-y-5 sm:space-y-6">

        {{-- ============================================================ --}}
        {{-- HEADER TOKO SAYA (serasi dengan seluruh panel Gradexia) --}}
        {{-- ============================================================ --}}
        <header id="gx-ss-header" data-ss-reveal="down"
            class="gx-ss-reveal relative overflow-hidden rounded-2xl border border-[#DCE8E8] bg-[#EFF5F5] px-5 py-5 sm:px-7 sm:py-6">

            {{-- Dekorasi latar halus --}}
            <div aria-hidden="true"
                class="gx-ss-orb-a pointer-events-none absolute -right-14 -top-14 h-48 w-48 rounded-full bg-[#08BDB5]/[0.13] blur-2xl">
            </div>
            <div aria-hidden="true"
                class="gx-ss-orb-b pointer-events-none absolute -bottom-16 left-1/3 h-36 w-36 rounded-full bg-[#087F83]/[0.07] blur-2xl">
            </div>
            <div aria-hidden="true"
                class="pointer-events-none absolute inset-y-0 right-0 hidden w-56 opacity-[0.26] sm:block"
                style="background-image: radial-gradient(circle at 1px 1px, #087F83 1px, transparent 0); background-size: 18px 18px; -webkit-mask-image: linear-gradient(to left, rgba(0,0,0,0.85), transparent); mask-image: linear-gradient(to left, rgba(0,0,0,0.85), transparent);">
            </div>

            <div class="relative z-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div class="min-w-0">
                    <div data-h-i="1"
                        class="gx-ss-hitem mb-2.5 inline-flex items-center gap-2 rounded-full border border-[#C3E6E2] bg-white/85 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.16em] text-[#087F83] backdrop-blur-sm">
                        <span class="gx-ss-dot-pulse h-1.5 w-1.5 rounded-full bg-[#08BDB5]" aria-hidden="true"></span>
                        Seller Center
                    </div>

                    <h1 data-h-i="2"
                        class="gx-ss-hitem font-heading text-2xl font-extrabold tracking-tight text-[#182B30] sm:text-3xl">
                        Toko Saya<span class="text-[#08BDB5]">.</span>
                    </h1>

                    <p data-h-i="3" class="gx-ss-hitem mt-1.5 max-w-xl text-sm leading-relaxed text-[#52666A]">
                        Kelola toko dan produk yang kamu jual di Gradexia.
                    </p>
                </div>

                <span data-h-i="4"
                    class="gx-ss-hitem inline-flex h-9 w-fit shrink-0 items-center gap-2 rounded-full border px-4 text-xs font-bold backdrop-blur-sm {{ $statusBadgeClass }}">
                    <span
                        class="h-2 w-2 rounded-full {{ $statusDotClass }} {{ $shouldPulseStatus ? 'gx-ss-dot-pulse' : '' }}"
                        aria-hidden="true"></span>
                    <span>{{ ucfirst((string) $store->status) }}</span>
                </span>
            </div>
        </header>

        {{-- ============================================================ --}}
        {{-- PROFIL TOKO --}}
        {{-- ============================================================ --}}
        <section data-ss-reveal="up"
            class="gx-ss-reveal overflow-hidden rounded-2xl border border-[#DCE5E5] bg-white shadow-sm shadow-[#043F42]/[0.03]">

            {{-- Banner Profil Toko --}}
            <div class="relative h-28 overflow-hidden bg-[#043F42] sm:h-32">
                <div aria-hidden="true"
                    class="gx-ss-orb-a pointer-events-none absolute -right-12 -top-12 h-48 w-48 rounded-full bg-[#08BDB5]/30 blur-2xl">
                </div>
                <div aria-hidden="true"
                    class="gx-ss-orb-b pointer-events-none absolute -bottom-16 left-1/4 h-44 w-44 rounded-full bg-[#087F83]/45 blur-2xl">
                </div>
                <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.14]"
                    style="background-image: radial-gradient(circle at 1px 1px, #E8F8F6 1px, transparent 0); background-size: 20px 20px;">
                </div>
                <div aria-hidden="true"
                    class="pointer-events-none absolute inset-x-0 bottom-0 h-14 bg-gradient-to-t from-[#043F42]/55 to-transparent">
                </div>
            </div>

            <div class="px-5 pb-6 sm:px-7 sm:pb-7">

                {{-- Bar Avatar & Tombol Aksi --}}
                <div class="-mt-10 flex flex-col gap-4 sm:-mt-11 sm:flex-row sm:items-end sm:justify-between">
                    <div
                        class="relative z-10 flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl border-4 border-white bg-[#E8F8F6] font-heading text-3xl font-extrabold text-[#043F42] shadow-md shadow-[#043F42]/[0.10] ring-1 ring-[#C3E6E2]/70 sm:h-[88px] sm:w-[88px]">
                        @if ($storeInitial !== '')
                            <span>{{ $storeInitial }}</span>
                        @else
                            <svg class="h-9 w-9 text-[#087F83]" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7" />
                                <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8" />
                                <path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4" />
                                <path d="M2 7h20" />
                                <path
                                    d="M22 7v3a2 2 0 0 1-2 2 2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 16 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 12 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 8 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 4 12a2 2 0 0 1-2-2V7" />
                            </svg>
                        @endif
                    </div>

                </div>

                {{-- Detail Identitas Toko --}}
                <div class="mt-5">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h2 class="font-heading text-xl font-extrabold tracking-tight text-[#182B30] sm:text-2xl">
                            {{ $store->store_name }}
                        </h2>
                        <span
                            class="inline-flex items-center rounded-full border border-[#C3E6E2] bg-[#E8F8F6] px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-[0.08em] text-[#087F83]">
                            Toko Mahasiswa
                        </span>
                    </div>

                    <p
                        class="mt-2 max-w-2xl text-sm leading-relaxed {{ $store->description ? 'text-[#52666A]' : 'italic text-[#839599]' }}">
                        {{ $store->description ?: 'Belum ada deskripsi toko.' }}
                    </p>

                    <div
                        class="mt-5 flex flex-wrap items-center gap-4 border-t border-[#EDF1F1] pt-4 text-xs text-[#64787C]">
                        @if ($store->created_at)
                            <span class="inline-flex items-center gap-1.5 font-medium">
                                <svg class="h-3.5 w-3.5 shrink-0 text-[#087F83]" aria-hidden="true" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <rect width="18" height="18" x="3" y="4" rx="2" ry="2" />
                                    <line x1="16" x2="16" y1="2" y2="6" />
                                    <line x1="8" x2="8" y1="2" y2="6" />
                                    <line x1="3" x2="21" y1="10" y2="10" />
                                </svg>
                                <span>Bergabung sejak <strong
                                        class="font-semibold text-[#2E4348]">{{ $store->created_at->format('d M Y') }}</strong></span>
                            </span>
                        @endif

                        <span class="inline-flex items-center gap-1.5 font-medium">
                            <svg class="h-3.5 w-3.5 shrink-0 text-[#087F83]" aria-hidden="true" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="m7.5 4.27 9 5.15" />
                                <path
                                    d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                <path d="m3.3 7 8.7 5 8.7-5" />
                                <path d="M12 22V12" />
                            </svg>
                            <span><strong class="font-semibold tabular-nums text-[#2E4348]">{{ $totalProducts }}</strong>
                                produk terdaftar</span>
                        </span>
                    </div>
                </div>

            </div>
        </section>

        {{-- ============================================================ --}}
        {{-- STATISTIK TOKO --}}
        {{-- ============================================================ --}}
        <section class="grid grid-cols-1 gap-4 sm:grid-cols-3" aria-label="Statistik toko">

            {{-- Total Produk --}}
            <div data-ss-reveal="up"
                class="gx-ss-reveal rounded-2xl border border-[#DCE5E5] bg-white p-5 shadow-sm shadow-[#043F42]/[0.03] transition-all duration-200 hover:-translate-y-0.5 hover:border-[#BFD4D4] hover:shadow-md hover:shadow-[#043F42]/[0.06]">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-xs font-bold uppercase tracking-[0.10em] text-[#64787C]">
                        Total Produk
                    </p>
                    <span
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-[#CFDCDC] bg-[#EFF5F5] text-[#2E4348]">
                        <svg class="h-4 w-4" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m7.5 4.27 9 5.15" />
                            <path
                                d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                            <path d="m3.3 7 8.7 5 8.7-5" />
                            <path d="M12 22V12" />
                        </svg>
                    </span>
                </div>
                <p class="mt-3 font-heading text-3xl font-extrabold tracking-tight tabular-nums text-[#182B30]">
                    {{ $totalProducts }}
                </p>
                <p class="mt-1 text-xs text-[#839599]">
                    Seluruh listing di tokomu
                </p>
            </div>

            {{-- Produk Dipublikasikan --}}
            <div data-ss-reveal="up"
                class="gx-ss-reveal rounded-2xl border border-[#DCE5E5] bg-white p-5 shadow-sm shadow-[#043F42]/[0.03] transition-all duration-200 hover:-translate-y-0.5 hover:border-[#C3E6E2] hover:shadow-md hover:shadow-[#043F42]/[0.06]">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-xs font-bold uppercase tracking-[0.10em] text-[#64787C]">
                        Produk Dipublikasikan
                    </p>
                    <span
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-[#C3E6E2] bg-[#E8F8F6] text-[#087F83]">
                        <svg class="h-4 w-4" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                            <path d="m9 11 3 3L22 4" />
                        </svg>
                    </span>
                </div>
                <p class="mt-3 font-heading text-3xl font-extrabold tracking-tight tabular-nums text-[#087F83]">
                    {{ $publishedProducts }}
                </p>
                <p class="mt-1 text-xs text-[#839599]">
                    Tampil aktif di marketplace
                </p>
            </div>

            {{-- Produk Menunggu Moderasi --}}
            <div data-ss-reveal="up"
                class="gx-ss-reveal rounded-2xl border border-[#DCE5E5] bg-white p-5 shadow-sm shadow-[#043F42]/[0.03] transition-all duration-200 hover:-translate-y-0.5 hover:border-[#F0D9AC] hover:shadow-md hover:shadow-[#043F42]/[0.06]">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-xs font-bold uppercase tracking-[0.10em] text-[#64787C]">
                        Menunggu Moderasi
                    </p>
                    <span
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-[#F0D9AC] bg-[#FEF8EC] text-[#B87D14]">
                        <svg class="h-4 w-4" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <polyline points="12 6 12 12 16 14" />
                        </svg>
                    </span>
                </div>
                <p class="mt-3 font-heading text-3xl font-extrabold tracking-tight tabular-nums text-[#9A6A16]">
                    {{ $pendingProducts }}
                </p>
                <p class="mt-1 text-xs text-[#839599]">
                    Sedang ditinjau oleh admin
                </p>
            </div>

        </section>

        {{-- ============================================================ --}}
        {{-- PRODUK TOKO --}}
        {{-- ============================================================ --}}
        <section data-ss-reveal="scale"
            class="gx-ss-reveal overflow-hidden rounded-2xl border border-[#DCE5E5] bg-white shadow-sm shadow-[#043F42]/[0.03]">

            {{-- Header Kartu --}}
            <div
                class="flex flex-wrap items-center justify-between gap-3 border-b border-[#EDF1F1] bg-[#F5F8F8] px-5 py-4 sm:px-6">
                <div class="flex items-center gap-3">
                    <span
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl border border-[#C3E6E2] bg-[#E8F8F6] text-[#087F83]">
                        <svg class="h-4 w-4" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.95" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m7.5 4.27 9 5.15" />
                            <path
                                d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                            <path d="m3.3 7 8.7 5 8.7-5" />
                            <path d="M12 22V12" />
                        </svg>
                    </span>
                    <div class="min-w-0">
                        <h2 class="font-heading text-base font-extrabold tracking-tight text-[#182B30]">
                            Produk Toko
                        </h2>
                        <p class="text-xs text-[#64787C]">
                            Daftar produk yang kamu kelola.
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <span
                        class="inline-flex items-center rounded-full border border-[#DCE5E5] bg-white px-3 py-1 text-[11px] font-bold tabular-nums text-[#52666A]">
                        {{ $totalProducts }} produk
                    </span>

                    @if ($totalProducts > 0 && $hasProductsIndexRoute)
                        <a href="{{ route('account.products.index') }}"
                            class="group inline-flex h-8 items-center gap-1.5 rounded-full border border-[#C3E6E2] bg-[#E8F8F6] px-3.5 text-xs font-semibold text-[#087F83] outline-none transition-colors duration-200 hover:border-[#087F83] hover:text-[#043F42] focus-visible:ring-2 focus-visible:ring-[#087F83]/30">
                            <span>Kelola</span>
                            <svg class="h-3.5 w-3.5 shrink-0 transition-transform duration-200 group-hover:translate-x-0.5"
                                aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14" />
                                <path d="m12 5 7 7-7 7" />
                            </svg>
                        </a>
                    @endif
                </div>
            </div>

            {{-- Isi Kartu --}}
            @if ($totalProducts === 0)
                <div class="flex flex-col items-center justify-center px-6 py-16 text-center sm:py-20">
                    <div class="relative mb-6 flex h-20 w-20 items-center justify-center">
                        <span aria-hidden="true"
                            class="gx-ss-empty-ring absolute inset-0 rounded-2xl border border-[#08BDB5]/40"></span>
                        <div
                            class="gx-ss-float relative flex h-20 w-20 items-center justify-center rounded-2xl border border-[#C3E6E2] bg-[#E8F8F6] text-[#087F83]">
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

                    <h3 class="font-heading text-lg font-extrabold tracking-tight text-[#182B30] sm:text-xl">
                        Belum Ada Produk<span class="text-[#08BDB5]">.</span>
                    </h3>

                    <p class="mt-2 max-w-sm text-sm leading-relaxed text-[#64787C]">
                        Toko kamu sudah siap. Nantinya, produk yang kamu tambahkan akan tampil di bagian ini.
                    </p>
                </div>
            @else
                <div class="flex flex-col items-center justify-center px-6 py-14 text-center sm:py-16">
                    <div
                        class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl border border-[#C3E6E2] bg-[#E8F8F6] text-[#087F83]">
                        <svg class="h-6 w-6" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m7.5 4.27 9 5.15" />
                            <path
                                d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                            <path d="m3.3 7 8.7 5 8.7-5" />
                            <path d="M12 22V12" />
                        </svg>
                    </div>

                    <h3 class="font-heading text-lg font-extrabold tracking-tight text-[#182B30]">
                        <span class="tabular-nums">{{ $totalProducts }}</span> Produk Terdaftar
                    </h3>

                    <p class="mt-1.5 max-w-md text-sm leading-relaxed text-[#64787C]">
                        Saat ini ada <strong class="font-semibold tabular-nums text-[#087F83]">{{ $publishedProducts }}</strong>
                        produk dipublikasikan dan
                        <strong class="font-semibold tabular-nums text-[#9A6A16]">{{ $pendingProducts }}</strong>
                        menunggu moderasi admin.
                    </p>

                    @if ($hasProductsIndexRoute)
                        <a href="{{ route('account.products.index') }}"
                            class="gx-ss-btn-sheen group mt-6 inline-flex h-11 items-center gap-2 rounded-full bg-[#043F42] px-6 text-sm font-semibold text-white shadow-sm outline-none transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#087F83] hover:shadow-md hover:shadow-[#043F42]/20 active:scale-[0.98] focus-visible:ring-2 focus-visible:ring-[#087F83]/40">
                            <span>Lihat Produk Saya</span>
                            <svg class="h-4 w-4 shrink-0 transition-transform duration-200 group-hover:translate-x-0.5"
                                aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14" />
                                <path d="m12 5 7 7-7 7" />
                            </svg>
                        </a>
                    @endif
                </div>
            @endif

        </section>

    </div>

    {{-- ================================================================ --}}
    {{-- SCOPED SCRIPT: ONE-SHOT SMOOTH SCROLL REVEAL --}}
    {{-- ================================================================ --}}
    <script>
        (function () {
            const root = document.getElementById('gx-store-show-root');
            if (!root) return;

            const prefersReduced = window.matchMedia &&
                window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            if (prefersReduced || typeof IntersectionObserver === 'undefined') return;

            const targets = Array.from(root.querySelectorAll('.gx-ss-reveal'));

            function settle(el) {
                clearTimeout(el._gxSsTimer);
                el.classList.add('gx-ss-settled');
                el.style.transitionDelay = '';
            }

            function reveal(el, delayMs) {
                if (el.classList.contains('gx-ss-in') || el.classList.contains('gx-ss-settled')) return;
                if (delayMs > 0) el.style.transitionDelay = delayMs + 'ms';
                el.classList.add('gx-ss-in');
                clearTimeout(el._gxSsTimer);
                el._gxSsTimer = setTimeout(() => settle(el), delayMs + 850);
            }

            targets.forEach(function (el) {
                el.addEventListener('transitionend', function (e) {
                    if (e.target !== el || e.propertyName !== 'transform') return;
                    if (el.classList.contains('gx-ss-in')) settle(el);
                });
            });

            root.classList.add('gx-ss-anim-ready');

            const io = new IntersectionObserver(function (entries) {
                const entering = entries
                    .filter((entry) => entry.isIntersecting)
                    .sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top);

                entering.forEach(function (entry, idx) {
                    io.unobserve(entry.target);
                    reveal(entry.target, Math.min(idx * 65, 280));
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
                            reveal(el, Math.min(idx * 65, 300));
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
                    root.querySelectorAll('.gx-ss-reveal:not(.gx-ss-in):not(.gx-ss-settled)').forEach(
                        function (el, idx) {
                            const rect = el.getBoundingClientRect();
                            if (nearBottom || rect.bottom < height) {
                                reveal(el, Math.min(idx * 50, 220));
                            }
                        }
                    );
                    scrollRaf = null;
                });
            }, {
                passive: true
            });
        })();
    </script>

@endsection