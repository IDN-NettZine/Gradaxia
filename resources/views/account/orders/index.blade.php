@extends('layouts.student')

@section('title', 'Pesanan Saya')
@section('page-heading', 'Pesanan Saya')

@section('content')
    @php
        $statusStyles = [
            'pending' => 'border-[#F0D9AC] bg-[#FEF8EC] text-[#9A6A16]',
            'confirmed' => 'border-[#C7DFEE] bg-[#F0F7FC] text-[#1D5E82]',
            'ready_for_meetup' => 'border-[#DED2F2] bg-[#F4F0FA] text-[#5F3F99]',
            'completed' => 'border-[#C3E6E2] bg-[#E8F8F6] text-[#087F83]',
            'cancelled' => 'border-[#F3C6C6] bg-[#FDF1F1] text-[#B83B3B]',
        ];

        $statusDots = [
            'pending' => 'bg-[#D6921A]',
            'confirmed' => 'bg-[#2B82B2]',
            'ready_for_meetup' => 'bg-[#7E57C2]',
            'completed' => 'bg-[#08BDB5]',
            'cancelled' => 'bg-[#DC5555]',
        ];

        $statusLabels = [
            'pending' => 'Menunggu Konfirmasi',
            'confirmed' => 'Pesanan Dikonfirmasi',
            'ready_for_meetup' => 'Siap untuk Meetup',
            'completed' => 'Pesanan Selesai',
            'cancelled' => 'Pesanan Dibatalkan',
        ];

        $paymentStatusStyles = [
            'pending' => 'border-[#F0D9AC] bg-[#FEF8EC] text-[#9A6A16]',
            'paid' => 'border-[#C3E6E2] bg-[#E8F8F6] text-[#087F83]',
            'cancelled' => 'border-[#F3C6C6] bg-[#FDF1F1] text-[#B83B3B]',
        ];

        $paymentStatusDots = [
            'pending' => 'bg-[#D6921A]',
            'paid' => 'bg-[#08BDB5]',
            'cancelled' => 'bg-[#DC5555]',
        ];

        $paymentStatusLabels = [
            'pending' => 'Belum Dibayar',
            'paid' => 'Sudah Dibayar',
            'cancelled' => 'Dibatalkan',
        ];

        $pageItems = method_exists($orders, 'getCollection')
            ? $orders->getCollection()
            : collect($orders);

        $pageItemsCount = $pageItems->count();
        $totalOrders = method_exists($orders, 'total') ? (int) $orders->total() : $pageItemsCount;
        $hasPages = method_exists($orders, 'hasPages') && $orders->hasPages();
        $firstItem = method_exists($orders, 'firstItem') ? $orders->firstItem() : null;
        $lastItem = method_exists($orders, 'lastItem') ? $orders->lastItem() : null;

        $defaultRangeText = ($firstItem && $lastItem)
            ? "Menampilkan {$firstItem}\u{2013}{$lastItem} dari {$totalOrders}"
            : "{$totalOrders} pesanan";

        $statusCounts = [
            'pending' => $pageItems->where('status', 'pending')->count(),
            'confirmed' => $pageItems->where('status', 'confirmed')->count(),
            'ready_for_meetup' => $pageItems->where('status', 'ready_for_meetup')->count(),
            'completed' => $pageItems->where('status', 'completed')->count(),
            'cancelled' => $pageItems->where('status', 'cancelled')->count(),
        ];

        $filterOptions = [
            ['key' => 'all', 'label' => 'Semua', 'count' => null],
            ['key' => 'pending', 'label' => 'Menunggu', 'count' => $statusCounts['pending']],
            ['key' => 'confirmed', 'label' => 'Dikonfirmasi', 'count' => $statusCounts['confirmed']],
            ['key' => 'ready_for_meetup', 'label' => 'Siap Meetup', 'count' => $statusCounts['ready_for_meetup']],
            ['key' => 'completed', 'label' => 'Selesai', 'count' => $statusCounts['completed']],
            ['key' => 'cancelled', 'label' => 'Dibatalkan', 'count' => $statusCounts['cancelled']],
        ];
    @endphp

        <style>
            /* ============================================================== */
            /* SCOPED MY ORDERS STYLES & SMOOTH ANIMATIONS                    */
            /* ============================================================== */
            #gx-orders-my-root {
                --gx-om-ease: cubic-bezier(0.22, 1, 0.36, 1);
                --gx-om-spring: cubic-bezier(0.16, 1, 0.3, 1);
                overflow-x: clip;
            }

            /* Ambient drift halus pada orb header */
            @keyframes gxOmDriftA {
                0%, 100% {
                    transform: translate3d(0, 0, 0) scale(1);
                }
                50% {
                    transform: translate3d(-12px, 10px, 0) scale(1.06);
                }
            }

            @keyframes gxOmDriftB {
                0%, 100% {
                    transform: translate3d(0, 0, 0) scale(1);
                }
                50% {
                    transform: translate3d(14px, -8px, 0) scale(1.08);
                }
            }

            /* Dot status hidup halus */
            @keyframes gxOmPulseDot {
                0%, 100% {
                    transform: scale(1);
                    opacity: 1;
                }
                50% {
                    transform: scale(1.38);
                    opacity: 0.55;
                }
            }

            /* Ikon kosong mengambang & ring denyut halus */
            @keyframes gxOmFloat {
                0%, 100% {
                    transform: translate3d(0, 0, 0);
                }
                50% {
                    transform: translate3d(0, -8px, 0);
                }
            }

            @keyframes gxOmRing {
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
            @keyframes gxOmItemIn {
                from {
                    opacity: 0;
                    transform: translate3d(0, 10px, 0);
                }
                to {
                    opacity: 1;
                    transform: translate3d(0, 0, 0);
                }
            }

            .gx-om-orb-a {
                animation: gxOmDriftA 13s ease-in-out infinite;
            }

            .gx-om-orb-b {
                animation: gxOmDriftB 16s ease-in-out infinite;
            }

            .gx-om-dot-pulse {
                animation: gxOmPulseDot 2.6s ease-in-out infinite;
            }

            .gx-om-float {
                animation: gxOmFloat 3.6s ease-in-out infinite;
            }

            .gx-om-empty-ring {
                animation: gxOmRing 2.8s var(--gx-om-ease) infinite;
            }

            @media (prefers-reduced-motion: no-preference) {
                #gx-om-header .gx-om-hitem {
                    animation: gxOmItemIn 0.50s var(--gx-om-ease) backwards;
                }
                #gx-om-header .gx-om-hitem[data-h-i="1"] { animation-delay: 0.05s; }
                #gx-om-header .gx-om-hitem[data-h-i="2"] { animation-delay: 0.11s; }
                #gx-om-header .gx-om-hitem[data-h-i="3"] { animation-delay: 0.16s; }
                #gx-om-header .gx-om-hitem[data-h-i="4"] { animation-delay: 0.21s; }
            }

            /* One-shot slide-in reveal (aktif hanya setelah JS siap -> fallback 100% aman) */
            #gx-orders-my-root.gx-om-anim-ready .gx-om-reveal:not(.gx-om-settled) {
                opacity: 0;
                transform: translate3d(0, 22px, 0) scale(0.99);
                will-change: opacity, transform;
                transition-property: opacity, transform !important;
                transition-duration: 0.60s, 0.72s !important;
                transition-timing-function: var(--gx-om-ease), var(--gx-om-spring) !important;
            }

            #gx-orders-my-root.gx-om-anim-ready .gx-om-reveal[data-om-reveal="down"]:not(.gx-om-settled) {
                transform: translate3d(0, -16px, 0) scale(0.99);
            }

            #gx-orders-my-root.gx-om-anim-ready .gx-om-reveal[data-om-reveal="scale"]:not(.gx-om-settled) {
                transform: translate3d(0, 18px, 0) scale(0.965);
            }

            #gx-orders-my-root.gx-om-anim-ready .gx-om-reveal.gx-om-in:not(.gx-om-settled) {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }

            /* Shimmer sweep halus pada tombol utama */
            .gx-om-btn-sheen {
                position: relative;
                overflow: hidden;
            }

            .gx-om-btn-sheen::after {
                content: '';
                position: absolute;
                inset: 0;
                background: linear-gradient(
                    110deg,
                    transparent 25%,
                    rgba(255, 255, 255, 0.20) 50%,
                    transparent 75%
                );
                transform: translate3d(-120%, 0, 0);
                transition: transform 0.65s var(--gx-om-ease);
                pointer-events: none;
            }

            .gx-om-btn-sheen:hover:not(:disabled)::after {
                transform: translate3d(120%, 0, 0);
            }

            /* Dismiss alert halus */
            .gx-om-alert-dismissing {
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
                    transform 0.24s var(--gx-om-ease),
                    max-height 0.28s var(--gx-om-ease),
                    padding 0.28s var(--gx-om-ease),
                    margin 0.28s var(--gx-om-ease) !important;
            }

            /* Styling selaras untuk pagination bawaan Laravel */
            #gx-om-pagination p {
                color: #64787C !important;
                font-size: 0.75rem !important;
            }

            #gx-om-pagination p span {
                color: #043F42 !important;
                font-weight: 700 !important;
                font-variant-numeric: tabular-nums;
            }

            #gx-om-pagination a,
            #gx-om-pagination span[aria-current="page"] > span,
            #gx-om-pagination span[aria-disabled="true"] > span {
                border-color: #DCE5E5 !important;
                border-radius: 0.625rem !important;
                font-size: 0.8125rem !important;
                font-variant-numeric: tabular-nums;
                transition:
                    background-color 0.2s var(--gx-om-ease),
                    border-color 0.2s var(--gx-om-ease),
                    color 0.2s var(--gx-om-ease);
            }

            #gx-om-pagination a {
                background-color: #FFFFFF !important;
                color: #2E4348 !important;
            }

            #gx-om-pagination a:hover {
                background-color: #E8F8F6 !important;
                border-color: #C3E6E2 !important;
                color: #043F42 !important;
            }

            #gx-om-pagination span[aria-current="page"] > span {
                background-color: #043F42 !important;
                border-color: #043F42 !important;
                color: #FFFFFF !important;
                font-weight: 700 !important;
            }

            #gx-om-pagination span[aria-disabled="true"] > span {
                background-color: #F5F8F8 !important;
                color: #9FB0B3 !important;
            }

            @media (prefers-reduced-motion: reduce) {
                #gx-orders-my-root.gx-om-anim-ready .gx-om-reveal:not(.gx-om-settled) {
                    opacity: 1 !important;
                    transform: none !important;
                    transition: none !important;
                    will-change: auto !important;
                }

                .gx-om-orb-a,
                .gx-om-orb-b,
                .gx-om-dot-pulse,
                .gx-om-float,
                .gx-om-empty-ring,
                #gx-om-header .gx-om-hitem {
                    animation: none !important;
                }

                .gx-om-btn-sheen::after {
                    display: none !important;
                }
            }
        </style>

        <div id="gx-orders-my-root" data-no-reveal class="min-w-0 w-full space-y-5 sm:space-y-6">

            {{-- ============================================================ --}}
            {{-- HEADER PESANAN SAYA (serasi dengan seluruh panel Gradexia)   --}}
            {{-- ============================================================ --}}
            <header id="gx-om-header" data-om-reveal="down"
                class="gx-om-reveal relative overflow-hidden rounded-2xl border border-[#DCE8E8] bg-[#EFF5F5] px-5 py-5 sm:px-7 sm:py-6">

                {{-- Dekorasi latar halus --}}
                <div aria-hidden="true"
                    class="gx-om-orb-a pointer-events-none absolute -right-14 -top-14 h-48 w-48 rounded-full bg-[#08BDB5]/[0.13] blur-2xl">
                </div>
                <div aria-hidden="true"
                    class="gx-om-orb-b pointer-events-none absolute -bottom-16 left-1/3 h-36 w-36 rounded-full bg-[#087F83]/[0.07] blur-2xl">
                </div>
                <div aria-hidden="true"
                    class="pointer-events-none absolute inset-y-0 right-0 hidden w-56 opacity-[0.26] sm:block"
                    style="background-image: radial-gradient(circle at 1px 1px, #087F83 1px, transparent 0); background-size: 18px 18px; -webkit-mask-image: linear-gradient(to left, rgba(0,0,0,0.85), transparent); mask-image: linear-gradient(to left, rgba(0,0,0,0.85), transparent);">
                </div>

                <div class="relative z-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div class="min-w-0">
                        <div data-h-i="1"
                            class="gx-om-hitem mb-2.5 inline-flex items-center gap-2 rounded-full border border-[#C3E6E2] bg-white/85 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.16em] text-[#087F83] backdrop-blur-sm">
                            <span class="gx-om-dot-pulse h-1.5 w-1.5 rounded-full bg-[#08BDB5]" aria-hidden="true"></span>
                            Aktivitas Belanja
                        </div>

                        <h1 data-h-i="2"
                            class="gx-om-hitem font-heading text-2xl font-extrabold tracking-tight text-[#182B30] sm:text-3xl">
                            Pesanan Saya<span class="text-[#08BDB5]">.</span>
                        </h1>

                        <p data-h-i="3" class="gx-om-hitem mt-1.5 max-w-xl text-sm leading-relaxed text-[#52666A]">
                            Pantau status, jadwal pertemuan, dan riwayat pesanan kamu di Gradexia.
                        </p>
                    </div>

                    {{-- Ringkasan Angka --}}
                    <div data-h-i="4" class="gx-om-hitem flex shrink-0 flex-wrap items-center gap-2.5 sm:gap-3">
                        @if ($statusCounts['ready_for_meetup'] > 0)
                            <div
                                title="{{ $hasPages ? 'Jumlah pesanan siap meetup pada halaman ini' : 'Jumlah pesanan siap meetup' }}"
                                class="inline-flex items-center gap-2.5 rounded-xl border border-[#DED2F2] bg-[#F4F0FA]/95 px-4 py-2.5 backdrop-blur-sm">
                                <span class="gx-om-dot-pulse h-2 w-2 shrink-0 rounded-full bg-[#7E57C2]"
                                    aria-hidden="true"></span>
                                <div>
                                    <span
                                        class="block text-[10px] font-bold uppercase tracking-[0.12em] text-[#5F3F99]/85">
                                        Siap Meetup{{ $hasPages ? ' (hal. ini)' : '' }}
                                    </span>
                                    <span
                                        class="block font-heading text-lg font-extrabold leading-tight tabular-nums text-[#4F3282]">
                                        {{ number_format($statusCounts['ready_for_meetup'], 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        @endif

                        <div
                            class="rounded-xl border border-[#CFDCDC] bg-white/90 px-4 py-2.5 shadow-sm shadow-[#043F42]/[0.03] backdrop-blur-sm sm:px-5">
                            <span class="block text-[10px] font-bold uppercase tracking-[0.12em] text-[#7D9195]">
                                Total Pesanan
                            </span>
                            <span
                                class="mt-0.5 block font-heading text-xl font-extrabold leading-tight tabular-nums text-[#182B30] sm:text-2xl">
                                {{ number_format($totalOrders, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>
            </header>

            {{-- ============================================================ --}}
            {{-- FLASH MESSAGES                                               --}}
            {{-- ============================================================ --}}
            @if (session('success'))
                <div data-gx-alert role="status" data-om-reveal="down"
                    class="gx-om-reveal flex items-start justify-between gap-3 rounded-xl border border-[#C3E6E2] bg-[#EDF8F6] px-4 py-3.5 text-sm font-medium text-[#043F42] sm:px-5">
                    <div class="flex min-w-0 items-start gap-3">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#087F83]" aria-hidden="true" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round"
                            stroke-linejoin="round">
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
                <div data-gx-alert role="alert" data-om-reveal="down"
                    class="gx-om-reveal flex items-start justify-between gap-3 rounded-xl border border-[#F3C6C6] bg-[#FDF1F1] px-4 py-3.5 text-sm font-medium text-[#B83B3B] sm:px-5">
                    <div class="flex min-w-0 items-start gap-3">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#DC5555]" aria-hidden="true" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                            stroke-linejoin="round">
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

            {{-- ============================================================ --}}
            {{-- DAFTAR PESANAN                                               --}}
            {{-- ============================================================ --}}
            @if ($orders->isEmpty())

                {{-- State Kosong --}}
                <section data-om-reveal="scale"
                    class="gx-om-reveal flex flex-col items-center justify-center rounded-2xl border border-[#DCE5E5] bg-white px-6 py-16 text-center shadow-sm shadow-[#043F42]/[0.03] sm:py-20">

                    <div class="relative mb-6 flex h-20 w-20 items-center justify-center">
                        <span aria-hidden="true"
                            class="gx-om-empty-ring absolute inset-0 rounded-2xl border border-[#08BDB5]/40"></span>
                        <div
                            class="gx-om-float relative flex h-20 w-20 items-center justify-center rounded-2xl border border-[#C3E6E2] bg-[#E8F8F6] text-[#087F83]">
                            <svg class="h-9 w-9" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                stroke-linejoin="round">
                                <circle cx="8" cy="21" r="1" />
                                <circle cx="19" cy="21" r="1" />
                                <path
                                    d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                            </svg>
                        </div>
                    </div>

                    <h2 class="font-heading text-xl font-extrabold tracking-tight text-[#182B30] sm:text-2xl">
                        Belum Ada Pesanan<span class="text-[#08BDB5]">.</span>
                    </h2>

                    <p class="mt-2 max-w-sm text-sm leading-relaxed text-[#64787C]">
                        Pesanan yang kamu buat akan muncul di sini. Yuk, temukan produk atau jasa yang kamu butuhkan.
                    </p>

                    <a href="{{ route('marketplace.index') }}"
                        class="gx-om-btn-sheen group mt-7 inline-flex h-11 items-center gap-2 rounded-full bg-[#043F42] px-7 text-sm font-semibold text-white shadow-sm outline-none transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#087F83] hover:shadow-md hover:shadow-[#043F42]/20 active:scale-[0.98] focus-visible:ring-2 focus-visible:ring-[#087F83]/40">
                        <span>Jelajahi Marketplace</span>
                        <svg class="h-4 w-4 shrink-0 transition-transform duration-200 group-hover:translate-x-0.5"
                            aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />
                        </svg>
                    </a>

                </section>

            @else

                {{-- TOOLBAR PENCARIAN & FILTER (Client-Side pada Halaman Aktif) --}}
                <section data-om-reveal="up"
                    class="gx-om-reveal overflow-hidden rounded-2xl border border-[#DCE5E5] bg-white shadow-sm shadow-[#043F42]/[0.03]">

                    {{-- Info Bar --}}
                    <div
                        class="flex flex-wrap items-center justify-between gap-2 border-b border-[#EDF1F1] bg-[#F5F8F8] px-5 py-3 sm:px-6">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold uppercase tracking-[0.12em] text-[#52666A]">
                                Daftar Pesanan
                            </span>
                            <span
                                class="inline-flex items-center rounded-full border border-[#DCE5E5] bg-white px-2.5 py-0.5 text-[11px] font-bold tabular-nums text-[#043F42]">
                                {{ $totalOrders }}
                            </span>
                        </div>

                        <span id="orders-visible-info" aria-live="polite"
                            data-default-text="{{ $defaultRangeText }}"
                            data-page-count="{{ $pageItemsCount }}"
                            data-paginated="{{ $hasPages ? '1' : '0' }}"
                            class="text-xs font-medium tabular-nums text-[#7D9195]">
                            {{ $defaultRangeText }}
                        </span>
                    </div>

                    <div class="flex flex-col gap-3 px-4 py-3.5 sm:px-6 lg:flex-row lg:items-center lg:justify-between">

                        {{-- Search Input --}}
                        <div
                            class="group relative flex flex-1 items-center rounded-full border border-[#DCE5E5] bg-[#F5F8F8] px-4 py-2 transition-all duration-200 focus-within:border-[#087F83] focus-within:bg-white focus-within:ring-2 focus-within:ring-[#087F83]/15 lg:max-w-sm">
                            <svg class="h-4 w-4 shrink-0 text-[#839599] transition-colors duration-200 group-focus-within:text-[#087F83]"
                                aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8" />
                                <path d="m21 21-4.3-4.3" />
                            </svg>

                            <input id="order-search-input" type="text"
                                aria-label="Cari nomor pesanan, toko, atau produk"
                                placeholder="Cari nomor, toko, atau produk..."
                                class="ml-2.5 w-full bg-transparent text-xs font-medium text-[#182B30] placeholder:font-normal placeholder:text-[#839599] outline-none sm:text-sm">

                            <button id="order-search-clear" type="button" aria-label="Hapus pencarian"
                                class="ml-2 hidden h-5 w-5 shrink-0 cursor-pointer items-center justify-center rounded-full text-[#7D9195] outline-none transition-colors duration-200 hover:bg-[#DCE5E5] hover:text-[#182B30] focus-visible:ring-2 focus-visible:ring-[#087F83]/30">
                                <svg class="h-3 w-3" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M18 6 6 18" />
                                    <path d="m6 6 12 12" />
                                </svg>
                            </button>
                        </div>

                        {{-- Filter Pills Status --}}
                        <div class="flex flex-wrap items-center gap-1.5" role="group" aria-label="Filter status pesanan">
                            @foreach ($filterOptions as $opt)
                                @php $isAll = $opt['key'] === 'all'; @endphp
                                <button type="button" data-order-filter="{{ $opt['key'] }}"
                                    aria-pressed="{{ $isAll ? 'true' : 'false' }}"
                                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border px-3 py-1.5 text-xs font-semibold outline-none transition-all duration-200 focus-visible:ring-2 focus-visible:ring-[#087F83]/35 {{ $isAll ? 'border-[#043F42] bg-[#043F42] text-white shadow-sm' : 'border-[#DCE5E5] bg-white text-[#52666A] hover:border-[#C3E6E2] hover:bg-[#E8F8F6] hover:text-[#043F42]' }}">
                                    <span>{{ $opt['label'] }}</span>
                                    @if ($opt['count'] !== null && $opt['count'] > 0)
                                        <span data-status-badge
                                            data-badge-ready="{{ $opt['key'] === 'ready_for_meetup' ? '1' : '0' }}"
                                            class="inline-flex min-w-[18px] items-center justify-center rounded-full px-1.5 py-0.5 text-[10px] font-bold leading-none tabular-nums transition-colors duration-200 {{ $opt['key'] === 'ready_for_meetup' ? 'bg-[#7E57C2] text-white' : 'bg-[#EFF5F5] text-[#52666A]' }}">
                                            {{ $opt['count'] }}
                                        </span>
                                    @endif
                                </button>
                            @endforeach
                        </div>

                    </div>
                </section>

                {{-- DAFTAR KARTU PESANAN --}}
                <div class="space-y-4">

                    @foreach ($orders as $order)
                        @php
                            $status = $order->status;
                            $paymentStatus = $order->payment?->status;
                            $statusLabel = $statusLabels[$status] ?? ucfirst(str_replace('_', ' ', (string) $status));
                            $paymentLabel = $paymentStatusLabels[$paymentStatus] ?? 'Informasi pembayaran tidak tersedia';
                            $storeName = $order->store?->store_name ?? 'Toko tidak tersedia';
                            $itemCount = $order->items->sum('quantity');
                            $isReadyMeetup = $status === 'ready_for_meetup';

                            $productNamesJoined = $order->items->pluck('product_name')->filter()->implode(' ');
                            $searchIndex = mb_strtolower(
                                trim(
                                    $order->order_number . ' ' .
                                    $storeName . ' ' .
                                    $productNamesJoined . ' ' .
                                    ($order->meetup_location ?? '')
                                )
                            );
                        @endphp

                        <article data-order-card data-status="{{ $status }}" data-search="{{ $searchIndex }}"
                            data-om-reveal="up"
                            class="gx-om-reveal relative overflow-hidden rounded-2xl border bg-white shadow-sm shadow-[#043F42]/[0.03] transition-all duration-200 hover:shadow-md hover:shadow-[#043F42]/[0.07] {{ $isReadyMeetup ? 'border-[#DED2F2] hover:border-[#C7B3E9]' : 'border-[#DCE5E5] hover:border-[#C3E6E2]' }}">

                            {{-- Garis indikator kiri saat pesanan siap meetup --}}
                            @if ($isReadyMeetup)
                                <span aria-hidden="true"
                                    class="pointer-events-none absolute inset-y-5 left-0 z-10 w-1 rounded-r-full bg-[#7E57C2]"></span>
                            @endif

                            {{-- HEADER KARTU PESANAN --}}
                            <div
                                class="flex flex-col justify-between gap-3 border-b border-[#EDF1F1] bg-[#F5F8F8] px-5 py-4 sm:flex-row sm:items-center sm:px-6">

                                <div class="flex min-w-0 items-center gap-3.5">
                                    <div
                                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-[#C3E6E2] bg-white text-[#087F83]">
                                        <svg class="h-5 w-5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.85" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z" />
                                            <path d="M8 7h8" />
                                            <path d="M8 11h8" />
                                            <path d="M8 15h5" />
                                        </svg>
                                    </div>

                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span
                                                class="break-all font-mono text-sm font-extrabold tabular-nums text-[#182B30] sm:text-base">
                                                {{ $order->order_number }}
                                            </span>

                                            <button type="button" data-copy-order="{{ $order->order_number }}"
                                                title="Salin nomor pesanan"
                                                aria-label="Salin nomor pesanan {{ $order->order_number }}"
                                                class="inline-flex h-6 w-6 shrink-0 cursor-pointer items-center justify-center rounded-lg border border-[#CFDCDC] bg-white text-[#7D9195] outline-none transition-colors duration-200 hover:border-[#087F83] hover:text-[#087F83] focus-visible:ring-2 focus-visible:ring-[#087F83]/30">
                                                <svg data-icon-copy class="h-3.5 w-3.5" aria-hidden="true"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <rect width="14" height="14" x="8" y="8" rx="2" ry="2" />
                                                    <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2" />
                                                </svg>
                                                <svg data-icon-check class="hidden h-3.5 w-3.5 text-[#087F83]"
                                                    aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M20 6 9 17l-5-5" />
                                                </svg>
                                            </button>
                                        </div>

                                        <div class="mt-0.5 flex items-center gap-1.5 text-xs font-medium text-[#7D9195]">
                                            <svg class="h-3.5 w-3.5 shrink-0 text-[#839599]" aria-hidden="true"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="12" cy="12" r="10" />
                                                <polyline points="12 6 12 12 16 14" />
                                            </svg>
                                            <span>{{ $order->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}</span>
                                        </div>
                                    </div>
                                </div>

                                <span
                                    class="inline-flex w-fit shrink-0 items-center gap-1.5 rounded-full border px-3 py-1.5 text-xs font-bold leading-none {{ $statusStyles[$status] ?? 'border-[#DCE5E5] bg-white text-[#52666A]' }}">
                                    <span
                                        class="h-1.5 w-1.5 rounded-full {{ $statusDots[$status] ?? 'bg-[#839599]' }} {{ $isReadyMeetup ? 'gx-om-dot-pulse' : '' }}"
                                        aria-hidden="true"></span>
                                    {{ $statusLabel }}
                                </span>

                            </div>

                            {{-- BODY KARTU PESANAN: 2 Kolom di Desktop --}}
                            <div class="grid grid-cols-1 gap-5 p-5 sm:p-6 lg:grid-cols-12">

                                {{-- Kolom Kiri: Toko & Produk --}}
                                <div class="min-w-0 space-y-5 lg:col-span-7">

                                    {{-- Informasi Toko --}}
                                    <div>
                                        <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#7D9195]">
                                            Toko
                                        </p>

                                        <div class="mt-2.5 flex items-center gap-3">
                                            <div
                                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-[#C3E6E2] bg-[#E8F8F6] text-[#087F83]">
                                                <svg class="h-5 w-5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="1.85" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7" />
                                                    <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8" />
                                                    <path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4" />
                                                    <path d="M2 7h20" />
                                                    <path
                                                        d="M22 7v3a2 2 0 0 1-2 2 2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 16 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 12 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 8 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 4 12a2 2 0 0 1-2-2V7" />
                                                </svg>
                                            </div>

                                            <div class="min-w-0">
                                                <p class="truncate text-sm font-bold text-[#182B30]">
                                                    {{ $storeName }}
                                                </p>
                                                <p class="text-xs font-medium text-[#7D9195]">
                                                    Penjual Gradexia
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Daftar Produk --}}
                                    <div class="border-t border-[#EDF1F1] pt-4">
                                        <div class="mb-3 flex items-center justify-between gap-2">
                                            <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#7D9195]">
                                                Produk Dipesan
                                            </p>
                                            <span
                                                class="inline-flex items-center rounded-full border border-[#DCE5E5] bg-[#F5F8F8] px-2.5 py-0.5 text-[11px] font-bold tabular-nums text-[#52666A]">
                                                {{ $itemCount }} unit
                                            </span>
                                        </div>

                                        <div class="space-y-3">
                                            @forelse ($order->items->take(2) as $item)
                                                <div class="flex items-center gap-3">

                                                    {{-- Thumbnail Produk --}}
                                                    <div
                                                        class="h-14 w-14 shrink-0 overflow-hidden rounded-xl border border-[#DCE5E5] bg-[#EFF5F5]">
                                                        @if ($item->product_image)
                                                            <img src="{{ \Illuminate\Support\Facades\Storage::url($item->product_image) }}"
                                                                alt="{{ $item->product_name }}"
                                                                class="h-full w-full object-cover" loading="lazy"
                                                                onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">
                                                            <div
                                                                class="hidden h-full w-full items-center justify-center text-[#9FB0B3]">
                                                                <svg class="h-5 w-5" aria-hidden="true"
                                                                    viewBox="0 0 24 24" fill="none"
                                                                    stroke="currentColor" stroke-width="1.6"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <rect width="18" height="18" x="3" y="3" rx="2"
                                                                        ry="2" />
                                                                    <circle cx="9" cy="9" r="2" />
                                                                    <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                                                </svg>
                                                            </div>
                                                        @else
                                                            <div
                                                                class="flex h-full w-full items-center justify-center text-[#9FB0B3]">
                                                                <svg class="h-5 w-5" aria-hidden="true"
                                                                    viewBox="0 0 24 24" fill="none"
                                                                    stroke="currentColor" stroke-width="1.6"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <rect width="18" height="18" x="3" y="3" rx="2"
                                                                        ry="2" />
                                                                    <circle cx="9" cy="9" r="2" />
                                                                    <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                                                </svg>
                                                            </div>
                                                        @endif
                                                    </div>

                                                    {{-- Detail Produk --}}
                                                    <div class="min-w-0 flex-1">
                                                        <p class="truncate text-sm font-bold text-[#182B30]">
                                                            {{ $item->product_name }}
                                                        </p>
                                                        <p class="mt-0.5 text-xs font-medium tabular-nums text-[#7D9195]">
                                                            {{ $item->quantity }} unit
                                                        </p>
                                                    </div>

                                                    {{-- Subtotal --}}
                                                    <span
                                                        class="shrink-0 whitespace-nowrap text-sm font-extrabold tabular-nums text-[#182B30]">
                                                        Rp{{ number_format((float) $item->subtotal, 0, ',', '.') }}
                                                    </span>

                                                </div>
                                            @empty
                                                <p class="text-sm italic text-[#839599]">
                                                    Tidak ada rincian produk.
                                                </p>
                                            @endforelse
                                        </div>

                                        @if ($order->items->count() > 2)
                                            <span
                                                class="mt-3 inline-flex items-center gap-1 rounded-full border border-[#C3E6E2] bg-[#E8F8F6] px-2.5 py-1 text-[11px] font-bold tabular-nums text-[#087F83]">
                                                + {{ $order->items->count() - 2 }} produk lainnya
                                            </span>
                                        @endif
                                    </div>

                                </div>

                                {{-- Kolom Kanan: Informasi Pertemuan --}}
                                <div class="min-w-0 lg:col-span-5">
                                    <div class="h-full rounded-xl border border-[#DCE5E5] bg-[#F5F8F8] p-4 sm:p-5">

                                        <div class="mb-4 flex items-center gap-2.5 border-b border-[#E2ECEC] pb-3">
                                            <div
                                                class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg border border-[#C3E6E2] bg-white text-[#087F83]">
                                                <svg class="h-4 w-4" aria-hidden="true" viewBox="0 0 24 24"
                                                    fill="none" stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                                    <circle cx="12" cy="10" r="3" />
                                                </svg>
                                            </div>

                                            <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#52666A]">
                                                Informasi Pertemuan
                                            </p>
                                        </div>

                                        <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2 lg:grid-cols-1">
                                            <div>
                                                <p class="text-[10px] font-bold uppercase tracking-[0.10em] text-[#7D9195]">
                                                    Lokasi Pertemuan
                                                </p>
                                                <p
                                                    class="mt-0.5 text-sm font-semibold leading-snug {{ $order->meetup_location ? 'text-[#182B30]' : 'italic text-[#839599]' }}">
                                                    {{ $order->meetup_location ?: 'Belum ditentukan' }}
                                                </p>
                                            </div>

                                            <div>
                                                <p class="text-[10px] font-bold uppercase tracking-[0.10em] text-[#7D9195]">
                                                    Jadwal Pertemuan
                                                </p>
                                                <p
                                                    class="mt-0.5 text-sm font-semibold leading-snug {{ $order->meetup_at ? 'text-[#182B30]' : 'italic text-[#839599]' }}">
                                                    {{ $order->meetup_at?->translatedFormat('d F Y, H:i') ?? 'Belum ditentukan' }}
                                                </p>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                            </div>

                            {{-- FOOTER KARTU PESANAN --}}
                            <div
                                class="flex flex-col gap-4 border-t border-[#EDF1F1] bg-[#F5F8F8]/80 px-5 py-4 sm:px-6 lg:flex-row lg:items-center lg:justify-between">

                                <div class="flex flex-wrap items-center justify-between gap-x-8 gap-y-3 lg:justify-start">
                                    {{-- Pembayaran --}}
                                    <div>
                                        <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7D9195]">
                                            Pembayaran
                                        </p>

                                        <div class="mt-1.5 flex flex-wrap items-center gap-2">
                                            <span class="text-sm font-extrabold text-[#182B30]">
                                                COD
                                            </span>

                                            <span
                                                class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-[11px] font-bold leading-tight {{ $paymentStatusStyles[$paymentStatus] ?? 'border-[#DCE5E5] bg-white text-[#52666A]' }}">
                                                <span
                                                    class="h-1.5 w-1.5 rounded-full {{ $paymentStatusDots[$paymentStatus] ?? 'bg-[#839599]' }}"
                                                    aria-hidden="true"></span>
                                                {{ $paymentLabel }}
                                            </span>
                                        </div>
                                    </div>

                                    {{-- Total --}}
                                    <div class="text-right lg:border-l lg:border-[#DCE5E5] lg:pl-8 lg:text-left">
                                        <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7D9195]">
                                            Total Pesanan &bull; <span class="tabular-nums">{{ $itemCount }}</span> unit
                                        </p>

                                        <p
                                            class="mt-0.5 font-heading text-xl font-extrabold tracking-tight tabular-nums text-[#087F83]">
                                            Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>

                                {{-- Tombol Detail --}}
                                <a href="{{ route('account.orders.show', $order) }}"
                                    class="gx-om-btn-sheen group inline-flex h-11 w-full shrink-0 items-center justify-center gap-2 rounded-full bg-[#043F42] px-6 text-sm font-semibold text-white shadow-sm outline-none transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#087F83] hover:shadow-md hover:shadow-[#043F42]/20 active:scale-[0.98] focus-visible:ring-2 focus-visible:ring-[#087F83]/40 lg:w-fit">
                                    <span>Detail Pesanan</span>
                                    <svg class="h-4 w-4 shrink-0 transition-transform duration-200 group-hover:translate-x-0.5"
                                        aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M5 12h14" />
                                        <path d="m12 5 7 7-7 7" />
                                    </svg>
                                </a>

                            </div>

                        </article>
                    @endforeach

                </div>

                {{-- Empty State Hasil Filter --}}
                <div id="order-filter-empty"
                    class="hidden flex-col items-center justify-center rounded-2xl border border-[#DCE5E5] bg-white px-6 py-14 text-center shadow-sm shadow-[#043F42]/[0.03]">
                    <div
                        class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl border border-[#C3E6E2] bg-[#E8F8F6] text-[#087F83]">
                        <svg class="h-6 w-6" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                    </div>
                    <h3 class="font-heading text-base font-extrabold tracking-tight text-[#182B30]">
                        Tidak Ada Pesanan yang Cocok
                    </h3>
                    <p class="mt-1.5 max-w-xs text-xs leading-relaxed text-[#64787C]">
                        Coba ubah kata kunci atau filter status untuk melihat pesanan lainnya di halaman ini.
                    </p>
                    <button id="order-filter-reset" type="button"
                        class="mt-5 inline-flex h-9 cursor-pointer items-center gap-1.5 rounded-full border border-[#C3E6E2] bg-[#E8F8F6] px-4 text-xs font-semibold text-[#087F83] outline-none transition-colors duration-200 hover:border-[#087F83] hover:text-[#043F42] focus-visible:ring-2 focus-visible:ring-[#087F83]/30">
                        Reset Filter
                    </button>
                </div>

                {{-- PAGINATION --}}
                @if ($hasPages)
                    <div id="gx-om-pagination" data-om-reveal="up"
                        class="gx-om-reveal rounded-2xl border border-[#DCE5E5] bg-white px-4 py-3.5 shadow-sm shadow-[#043F42]/[0.03] sm:px-5">
                        {{ $orders->links() }}
                    </div>
                @endif

            @endif

        </div>

        {{-- ================================================================ --}}
        {{-- SCOPED SCRIPT: ANIMATION, COPY ORDER, SEARCH & FILTER            --}}
        {{-- ================================================================ --}}
        <script>
            (function() {
                const root = document.getElementById('gx-orders-my-root');
                if (!root) return;

                const prefersReduced = window.matchMedia &&
                    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

                // --------------------------------------------------------------
                // 1. One-Shot Smooth Scroll Reveal
                // --------------------------------------------------------------
                if (!prefersReduced && typeof IntersectionObserver !== 'undefined') {
                    const targets = Array.from(root.querySelectorAll('.gx-om-reveal'));

                    function settle(el) {
                        clearTimeout(el._gxOmTimer);
                        el.classList.add('gx-om-settled');
                        el.style.transitionDelay = '';
                    }

                    function reveal(el, delayMs) {
                        if (el.classList.contains('gx-om-in') || el.classList.contains('gx-om-settled')) return;
                        if (delayMs > 0) el.style.transitionDelay = delayMs + 'ms';
                        el.classList.add('gx-om-in');
                        clearTimeout(el._gxOmTimer);
                        el._gxOmTimer = setTimeout(() => settle(el), delayMs + 850);
                    }

                    targets.forEach(function(el) {
                        el.addEventListener('transitionend', function(e) {
                            if (e.target !== el || e.propertyName !== 'transform') return;
                            if (el.classList.contains('gx-om-in')) settle(el);
                        });
                    });

                    root.classList.add('gx-om-anim-ready');

                    const io = new IntersectionObserver(function(entries) {
                        const entering = entries
                            .filter((entry) => entry.isIntersecting)
                            .sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top);

                        entering.forEach(function(entry, idx) {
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
                                    reveal(el, Math.min(idx * 60, 300));
                                });
                            });
                        });
                    }

                    let scrollRaf = null;
                    window.addEventListener('scroll', function() {
                        if (scrollRaf) return;
                        scrollRaf = requestAnimationFrame(function() {
                            const height = window.innerHeight || 800;
                            const nearBottom =
                                (window.scrollY + height) >= (document.documentElement.scrollHeight - 90);
                            root.querySelectorAll('.gx-om-reveal:not(.gx-om-in):not(.gx-om-settled)').forEach(
                                function(el, idx) {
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
                root.querySelectorAll('[data-gx-dismiss]').forEach(function(btn) {
                    btn.addEventListener('click', function() {
                        const alertEl = btn.closest('[data-gx-alert]');
                        if (!alertEl) return;
                        alertEl.style.maxHeight = alertEl.offsetHeight + 'px';
                        void alertEl.offsetHeight;
                        alertEl.classList.add('gx-om-alert-dismissing');
                        setTimeout(() => alertEl.remove(), 300);
                    });
                });

                // --------------------------------------------------------------
                // 3. Salin Nomor Pesanan
                // --------------------------------------------------------------
                root.querySelectorAll('[data-copy-order]').forEach(function(btn) {
                    btn.addEventListener('click', async function() {
                        const value = btn.dataset.copyOrder || '';
                        if (!value) return;

                        let copied = false;

                        if (navigator.clipboard && window.isSecureContext) {
                            try {
                                await navigator.clipboard.writeText(value);
                                copied = true;
                            } catch (_) {}
                        }

                        if (!copied) {
                            const textarea = document.createElement('textarea');
                            textarea.value = value;
                            textarea.setAttribute('readonly', '');
                            textarea.style.position = 'fixed';
                            textarea.style.opacity = '0';
                            document.body.appendChild(textarea);
                            textarea.select();
                            try {
                                copied = document.execCommand('copy');
                            } catch (_) {}
                            document.body.removeChild(textarea);
                        }

                        if (!copied) return;

                        const copyIcon = btn.querySelector('[data-icon-copy]');
                        const checkIcon = btn.querySelector('[data-icon-check]');

                        copyIcon?.classList.add('hidden');
                        checkIcon?.classList.remove('hidden');
                        btn.classList.add('border-[#087F83]', 'bg-[#E8F8F6]');
                        btn.setAttribute('title', 'Nomor pesanan disalin');

                        clearTimeout(btn._gxCopyTimer);
                        btn._gxCopyTimer = setTimeout(function() {
                            copyIcon?.classList.remove('hidden');
                            checkIcon?.classList.add('hidden');
                            btn.classList.remove('border-[#087F83]', 'bg-[#E8F8F6]');
                            btn.setAttribute('title', 'Salin nomor pesanan');
                        }, 1500);
                    });
                });

                // --------------------------------------------------------------
                // 4. Filter & Pencarian Cepat (Client-Side pada Halaman Aktif)
                // --------------------------------------------------------------
                const cards = Array.from(root.querySelectorAll('[data-order-card]'));
                if (!cards.length) return;

                const searchInput = document.getElementById('order-search-input');
                const clearBtn = document.getElementById('order-search-clear');
                const filterBtns = Array.from(root.querySelectorAll('[data-order-filter]'));
                const emptyState = document.getElementById('order-filter-empty');
                const resetBtn = document.getElementById('order-filter-reset');
                const visibleInfo = document.getElementById('orders-visible-info');

                const defaultInfoText = visibleInfo?.dataset.defaultText || '';
                const pageCount = Number(visibleInfo?.dataset.pageCount) || cards.length;
                const isPaginated = visibleInfo?.dataset.paginated === '1';

                const activeBtnClasses = ['border-[#043F42]', 'bg-[#043F42]', 'text-white', 'shadow-sm'];
                const inactiveBtnClasses = [
                    'border-[#DCE5E5]', 'bg-white', 'text-[#52666A]',
                    'hover:border-[#C3E6E2]', 'hover:bg-[#E8F8F6]', 'hover:text-[#043F42]'
                ];

                const activeBadgeClasses = ['bg-[#08BDB5]', 'text-[#043F42]'];
                const inactiveBadgeDefault = ['bg-[#EFF5F5]', 'text-[#52666A]'];
                const inactiveBadgeReady = ['bg-[#7E57C2]', 'text-white'];

                let activeFilter = 'all';

                function applyFilter() {
                    const query = (searchInput?.value || '').trim().toLowerCase();
                    const isFiltering = query !== '' || activeFilter !== 'all';
                    let visibleCount = 0;

                    if (clearBtn) {
                        clearBtn.classList.toggle('hidden', query.length === 0);
                        clearBtn.classList.toggle('flex', query.length > 0);
                    }

                    cards.forEach(function(card) {
                        const status = card.dataset.status || '';
                        const haystack = card.dataset.search || '';

                        const matchFilter = activeFilter === 'all' || status === activeFilter;
                        const matchQuery = query === '' || haystack.includes(query);
                        const isVisible = matchFilter && matchQuery;

                        card.classList.toggle('hidden', !isVisible);
                        if (isVisible) {
                            visibleCount++;
                            if (isFiltering && !card.classList.contains('gx-om-settled')) {
                                card.classList.add('gx-om-settled');
                                card.style.transitionDelay = '';
                            }
                        }
                    });

                    if (emptyState) {
                        emptyState.classList.toggle('hidden', visibleCount > 0);
                        emptyState.classList.toggle('flex', visibleCount === 0);
                    }

                    if (visibleInfo) {
                        if (isFiltering) {
                            visibleInfo.textContent = isPaginated
                                ? `Menampilkan ${visibleCount} dari ${pageCount} di halaman ini`
                                : `Menampilkan ${visibleCount} dari ${pageCount} pesanan`;
                        } else {
                            visibleInfo.textContent = defaultInfoText;
                        }
                    }
                }

                function setFilter(nextFilter) {
                    activeFilter = nextFilter;

                    filterBtns.forEach(function(btn) {
                        const isActive = btn.dataset.orderFilter === nextFilter;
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
                            const isReadyBadge = badge.dataset.badgeReady === '1';
                            const inactiveSet = isReadyBadge ? inactiveBadgeReady : inactiveBadgeDefault;
                            if (isActive) {
                                badge.classList.remove(...inactiveBadgeDefault, ...inactiveBadgeReady);
                                badge.classList.add(...activeBadgeClasses);
                            } else {
                                badge.classList.remove(...activeBadgeClasses, ...inactiveBadgeDefault, ...inactiveBadgeReady);
                                badge.classList.add(...inactiveSet);
                            }
                        }
                    });

                    applyFilter();
                }

                filterBtns.forEach(function(btn) {
                    btn.addEventListener('click', function() {
                        setFilter(btn.dataset.orderFilter || 'all');
                    });
                });

                searchInput?.addEventListener('input', applyFilter);
                searchInput?.addEventListener('keydown', function(event) {
                    if (event.key === 'Escape' && searchInput.value !== '') {
                        searchInput.value = '';
                        applyFilter();
                    }
                });

                clearBtn?.addEventListener('click', function() {
                    if (searchInput) {
                        searchInput.value = '';
                        searchInput.focus();
                    }
                    applyFilter();
                });

                resetBtn?.addEventListener('click', function() {
                    if (searchInput) searchInput.value = '';
                    setFilter('all');
                });
            })();
        </script>

@endsection