<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Center') - Gradexia</title>
    <link rel="icon" type="image/png" href="{{ asset('img/Logo_aja.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --gx-ease: cubic-bezier(0.22, 1, 0.36, 1);
            --gx-spring: cubic-bezier(0.16, 1, 0.3, 1);
            --gx-drawer-ease: cubic-bezier(0.32, 0.72, 0, 1);
        }

        /* overflow-x: clip cegah scrollbar horizontal saat slide-in tanpa merusak position: sticky */
        html,
        body {
            overflow-x: clip;
        }

        /* Scrollbar tipis serasi dengan marketplace */
        .gx-scroll {
            scrollbar-width: thin;
            scrollbar-color: #CBD7D7 transparent;
        }

        .gx-scroll::-webkit-scrollbar {
            width: 5px;
        }

        .gx-scroll::-webkit-scrollbar-thumb {
            background-color: #CBD7D7;
            border-radius: 9999px;
        }

        .gx-scroll::-webkit-scrollbar-track {
            background-color: transparent;
        }

        /* Animasi masuk halus (animation-fill-mode: backwards -> lepas transform otomatis saat selesai) */
        @keyframes gxSidebarSlideIn {
            from {
                opacity: 0;
                transform: translate3d(-20px, 0, 0);
            }

            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        @keyframes gxNavItemSlideIn {
            from {
                opacity: 0;
                transform: translate3d(-12px, 0, 0);
            }

            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        @keyframes gxTopbarSlideDown {
            from {
                opacity: 0;
                transform: translate3d(0, -14px, 0);
            }

            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        @keyframes gxIndicatorPop {
            from {
                opacity: 0;
                transform: translate3d(0, -50%, 0) scaleY(0.3);
            }

            to {
                opacity: 1;
                transform: translate3d(0, -50%, 0) scaleY(1);
            }
        }

        @keyframes gxPulseDot {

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

        @keyframes gxSpin {
            to {
                transform: rotate(360deg);
            }
        }

        .gx-dot-pulse {
            animation: gxPulseDot 2.6s ease-in-out infinite;
        }

        .gx-spinner {
            animation: gxSpin 0.7s linear infinite;
        }

        .gx-nav-indicator {
            animation: gxIndicatorPop 0.36s var(--gx-ease) both;
        }

        /* Backdrop & Drawer Mobile (fade + slide smooth, bukan hidden/block mendadak) */
        #admin-sidebar-backdrop {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition:
                opacity 0.28s ease,
                visibility 0.28s;
        }

        #admin-sidebar-backdrop.is-open {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }

        @media (max-width: 1023.98px) {
            #admin-sidebar {
                transform: translate3d(-100%, 0, 0);
                box-shadow: 0 24px 48px -12px rgba(4, 63, 66, 0.24);
                transition: transform 0.38s var(--gx-ease);
            }

            #admin-sidebar.is-open {
                transform: translate3d(0, 0, 0);
            }
        }

        @media (min-width: 1024px) and (prefers-reduced-motion: no-preference) {
            #admin-sidebar {
                animation: gxSidebarSlideIn 0.60s var(--gx-spring) backwards;
            }

            #admin-sidebar .gx-nav-link {
                animation: gxNavItemSlideIn 0.46s var(--gx-ease) backwards;
            }

            #admin-sidebar .gx-nav-link[data-nav-i="1"] {
                animation-delay: 0.08s;
            }

            #admin-sidebar .gx-nav-link[data-nav-i="2"] {
                animation-delay: 0.13s;
            }

            #admin-sidebar .gx-nav-link[data-nav-i="3"] {
                animation-delay: 0.18s;
            }

            #admin-sidebar .gx-nav-link[data-nav-i="4"] {
                animation-delay: 0.23s;
            }

            #admin-sidebar .gx-nav-link[data-nav-i="5"] {
                animation-delay: 0.28s;
            }
        }

        /* Sticky Topbar dengan shadow layer terpisah (opacity only, ringan & mulus) */
        @media (prefers-reduced-motion: no-preference) {
            #admin-topbar {
                animation: gxTopbarSlideDown 0.54s var(--gx-spring) backwards;
            }
        }

        #admin-topbar-shadow {
            box-shadow:
                0 12px 28px -12px rgba(4, 63, 66, 0.18),
                0 4px 10px -4px rgba(4, 63, 66, 0.06);
            opacity: 0;
            transition: opacity 0.36s ease;
        }

        #admin-topbar.is-scrolled #admin-topbar-shadow {
            opacity: 1;
        }

        #admin-topbar.is-scrolled .gx-topbar-surface {
            background-color: rgba(255, 255, 255, 0.96);
            border-color: #CBDADA;
        }

        /* Garis progres scroll halus di tepi bawah topbar */
        #admin-scroll-progress {
            position: absolute;
            inset-inline: 0;
            bottom: 0;
            height: 2px;
            background: linear-gradient(90deg, #08BDB5 0%, #087F83 60%, #043F42 100%);
            transform-origin: left center;
            transform: scaleX(0);
            opacity: 0;
            transition: opacity 0.25s ease;
            pointer-events: none;
        }

        #admin-topbar.is-scrolled #admin-scroll-progress {
            opacity: 0.85;
        }

        /* ============================================================== */
        /* UNIVERSAL SCROLL SLIDE-IN REVEAL (untuk isi halaman admin)     */
        /* ============================================================== */
        .gx-r:not(.gx-settled) {
            opacity: 0;
            transform: translate3d(0, 34px, 0) scale(0.988);
            will-change: opacity, transform;
            transition-property: opacity, transform !important;
            transition-duration: 0.72s, 0.84s !important;
            transition-timing-function: var(--gx-ease), var(--gx-spring) !important;
        }

        .gx-r.gx-r-left:not(.gx-settled) {
            transform: translate3d(-36px, 0, 0);
        }

        .gx-r.gx-r-right:not(.gx-settled) {
            transform: translate3d(36px, 0, 0);
        }

        .gx-r.gx-r-scale:not(.gx-settled) {
            transform: translate3d(0, 22px, 0) scale(0.96);
        }

        /* Diletakkan setelah modifier arah supaya menang saat .gx-in aktif */
        .gx-r.gx-in:not(.gx-settled) {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        .gx-r.gx-reset:not(.gx-settled) {
            transition: none !important;
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto !important;
            }

            #admin-sidebar,
            #admin-sidebar-backdrop,
            #admin-topbar,
            #admin-topbar-shadow,
            #admin-scroll-progress,
            .gx-nav-indicator,
            .gx-dot-pulse,
            .gx-spinner {
                animation: none !important;
                transition: none !important;
            }

            .gx-r:not(.gx-settled) {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
                will-change: auto !important;
            }
        }
    </style>

    @stack('styles')
</head>

@php
    $admin = auth()->user();
    $rawName = trim((string) ($admin?->name ?? ''));
    $adminName = $rawName !== '' ? $rawName : 'Administrator';
    $adminInitial = mb_strtoupper(mb_substr($adminName, 0, 1));

    $isDashboard = request()->routeIs('admin.dashboard');
    $isVerification = request()->routeIs('admin.verifications.*');
    $isProducts = request()->routeIs('admin.products.*');
    $isReports = request()->routeIs('admin.reports.*');

    $pageTitle = trim($__env->yieldContent('title'));
    $defaultHeading = match (true) {
        $isDashboard => 'Dashboard',
        $isVerification => 'Verifikasi Mahasiswa',
        $isProducts => 'Moderasi Produk',
        $isReports => 'Moderasi Laporan',
        default => $pageTitle !== '' ? $pageTitle : 'Admin Center',
    };

    $navBase =
        'gx-nav-link group relative flex items-center gap-3 rounded-xl pl-4 pr-3.5 py-2.5 text-[13.5px] outline-none transition-colors duration-200 focus-visible:ring-2 focus-visible:ring-[#087F83]/30';
    $navActive = 'bg-[#E8F8F6] font-semibold text-[#043F42]';
    $navIdle = 'font-medium text-[#52666A] hover:bg-[#F4F7F7] hover:text-[#043F42]';
@endphp

<body id="top"
    class="min-h-screen bg-[#F4F7F7] font-sans text-[#182B30] antialiased selection:bg-[#E0F5F3] selection:text-[#043F42]">

    {{-- Skip to Content Link (Aksesibilitas Keyboard) --}}
    <a href="#admin-main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded-lg focus:bg-[#043F42] focus:px-4 focus:py-2 focus:text-xs focus:font-bold focus:text-white focus:shadow-lg focus:outline-none">
        Lewati ke konten utama
    </a>

    {{-- MOBILE SIDEBAR BACKDROP --}}
    <div id="admin-sidebar-backdrop" aria-hidden="true"
        class="fixed inset-0 z-40 bg-[#043F42]/35 backdrop-blur-[2px] lg:hidden"></div>

    <div class="flex min-h-screen">

        {{-- ============================================================ --}}
        {{-- SIDEBAR                                                      --}}
        {{-- ============================================================ --}}
        <aside id="admin-sidebar" aria-label="Navigasi Admin Center"
            class="fixed inset-y-0 left-0 z-50 flex w-64 max-w-[85vw] flex-col border-r border-[#DCE5E5] bg-white lg:sticky lg:top-4 lg:m-4 lg:mr-0 lg:h-[calc(100vh-2rem)] lg:w-64 lg:shrink-0 lg:self-start lg:rounded-2xl lg:border lg:shadow-sm lg:shadow-[#043F42]/[0.04]">

            {{-- BRAND HEADER (selaras dengan kartu header keranjang & CTA marketplace) --}}
            <div
                class="relative overflow-hidden border-b border-[#E2ECEC] bg-[#EFF5F5] px-5 pb-5 pt-5 lg:rounded-t-2xl">
                <div aria-hidden="true"
                    class="pointer-events-none absolute -right-10 -top-10 h-28 w-28 rounded-full bg-[#08BDB5]/[0.14] blur-2xl">
                </div>

                <div class="relative z-10 flex items-start justify-between gap-2">
                    <div class="flex flex-col items-start gap-2.5">
                        <a href="{{ route('marketplace.index') }}" aria-label="Gradexia Admin Center — Dashboard"
                            class="inline-flex items-center rounded-lg outline-none focus-visible:ring-2 focus-visible:ring-[#087F83]/35">
                            <img src="{{ asset('img/logo.png') }}" alt="Gradexia Logo"
                                class="h-7 w-auto object-contain">
                        </a>

                        <span
                            class="inline-flex items-center gap-1.5 rounded-full border border-[#C3E6E2] bg-white/85 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-[0.14em] text-[#087F83] backdrop-blur-sm">
                            <span class="gx-dot-pulse h-1.5 w-1.5 rounded-full bg-[#08BDB5]" aria-hidden="true"></span>
                            Admin Center
                        </span>
                    </div>

                    <button type="button" id="admin-sidebar-close" aria-label="Tutup menu navigasi"
                        class="flex h-8 w-8 shrink-0 cursor-pointer items-center justify-center rounded-full border border-[#CFDCDC] bg-white/90 text-[#52666A] outline-none transition-all duration-200 hover:border-[#087F83] hover:text-[#043F42] active:scale-90 focus-visible:ring-2 focus-visible:ring-[#087F83]/30 lg:hidden">
                        <svg class="h-4 w-4" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            {{-- NAVIGATION --}}
            <div class="gx-scroll flex-1 overflow-y-auto px-3 py-5">

                {{-- MENU UTAMA --}}
                <p class="mb-2 px-3.5 text-[10px] font-bold uppercase tracking-[0.14em] text-[#839599]">
                    Menu Utama
                </p>

                <nav aria-label="Menu utama" class="space-y-1">
                    <a href="{{ route('admin.dashboard') }}" data-nav-i="1"
                        @if ($isDashboard) aria-current="page" @endif
                        class="{{ $navBase }} {{ $isDashboard ? $navActive : $navIdle }}">
                        @if ($isDashboard)
                            <span aria-hidden="true"
                                class="gx-nav-indicator absolute left-1 top-1/2 h-5 w-[3px] -translate-y-1/2 rounded-full bg-[#087F83]"></span>
                        @endif
                        <svg class="h-[18px] w-[18px] shrink-0 transition-all duration-200 {{ $isDashboard ? 'text-[#087F83]' : 'text-[#839599] group-hover:scale-105 group-hover:text-[#087F83]' }}"
                            aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="7" height="7" x="3" y="3" rx="1.5" />
                            <rect width="7" height="7" x="14" y="3" rx="1.5" />
                            <rect width="7" height="7" x="14" y="14" rx="1.5" />
                            <rect width="7" height="7" x="3" y="14" rx="1.5" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                </nav>

                {{-- MENU ADMINISTRASI --}}
                <p class="mb-2 mt-6 px-3.5 text-[10px] font-bold uppercase tracking-[0.14em] text-[#839599]">
                    Menu Administrasi
                </p>

                <nav aria-label="Menu administrasi" class="space-y-1">

                    {{-- VERIFIKASI MAHASISWA --}}
                    <a href="{{ route('admin.verifications.index') }}" data-nav-i="2"
                        @if ($isVerification) aria-current="page" @endif
                        class="{{ $navBase }} {{ $isVerification ? $navActive : $navIdle }}">
                        @if ($isVerification)
                            <span aria-hidden="true"
                                class="gx-nav-indicator absolute left-1 top-1/2 h-5 w-[3px] -translate-y-1/2 rounded-full bg-[#087F83]"></span>
                        @endif
                        <svg class="h-[18px] w-[18px] shrink-0 transition-all duration-200 {{ $isVerification ? 'text-[#087F83]' : 'text-[#839599] group-hover:scale-105 group-hover:text-[#087F83]' }}"
                            aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                        <span>Verifikasi Mahasiswa</span>
                    </a>

                    {{-- MODERASI PRODUK --}}
                    <a href="{{ route('admin.products.index') }}" data-nav-i="3"
                        @if ($isProducts) aria-current="page" @endif
                        class="{{ $navBase }} {{ $isProducts ? $navActive : $navIdle }}">
                        @if ($isProducts)
                            <span aria-hidden="true"
                                class="gx-nav-indicator absolute left-1 top-1/2 h-5 w-[3px] -translate-y-1/2 rounded-full bg-[#087F83]"></span>
                        @endif
                        <svg class="h-[18px] w-[18px] shrink-0 transition-all duration-200 {{ $isProducts ? 'text-[#087F83]' : 'text-[#839599] group-hover:scale-105 group-hover:text-[#087F83]' }}"
                            aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m7.5 4.27 9 5.15" />
                            <path
                                d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                            <path d="m3.3 7 8.7 5 8.7-5" />
                            <path d="M12 22V12" />
                        </svg>
                        <span>Moderasi Produk</span>
                    </a>

                    {{-- MODERASI LAPORAN --}}
                    <a href="{{ route('admin.reports.index') }}" data-nav-i="4"
                        @if ($isReports) aria-current="page" @endif
                        class="{{ $navBase }} {{ $isReports ? $navActive : $navIdle }}">
                        @if ($isReports)
                            <span aria-hidden="true"
                                class="gx-nav-indicator absolute left-1 top-1/2 h-5 w-[3px] -translate-y-1/2 rounded-full bg-[#087F83]"></span>
                        @endif
                        <svg class="h-[18px] w-[18px] shrink-0 transition-all duration-200 {{ $isReports ? 'text-[#087F83]' : 'text-[#839599] group-hover:scale-105 group-hover:text-[#087F83]' }}"
                            aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 9v4" />
                            <path d="M12 17h.01" />
                            <path
                                d="M10.3 3.9 2.5 17.4A2 2 0 0 0 4.2 20.5h15.6a2 2 0 0 0 1.7-3.1L13.7 3.9a2 2 0 0 0-3.4 0Z" />
                        </svg>
                        <span>Moderasi Laporan</span>
                    </a>

                </nav>

                {{-- AKSES CEPAT --}}
                <p class="mb-2 mt-6 px-3.5 text-[10px] font-bold uppercase tracking-[0.14em] text-[#839599]">
                    Lainnya
                </p>

                <nav aria-label="Akses cepat" class="space-y-1">
                    <a href="{{ route('marketplace.index') }}" data-nav-i="5"
                        class="gx-nav-link group relative flex items-center justify-between gap-2 rounded-xl pl-4 pr-3.5 py-2.5 text-[13.5px] font-medium text-[#52666A] outline-none transition-colors duration-200 hover:bg-[#F4F7F7] hover:text-[#043F42] focus-visible:ring-2 focus-visible:ring-[#087F83]/30">
                        <span class="flex items-center gap-3">
                            <svg class="h-[18px] w-[18px] shrink-0 text-[#839599] transition-all duration-200 group-hover:scale-105 group-hover:text-[#087F83]"
                                aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7" />
                                <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8" />
                                <path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4" />
                                <path d="M2 7h20" />
                                <path
                                    d="M22 7v3a2 2 0 0 1-2 2a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 16 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 12 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 8 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 4 12a2 2 0 0 1-2-2V7" />
                            </svg>
                            <span>Lihat Marketplace</span>
                        </span>
                        <svg class="h-3.5 w-3.5 shrink-0 text-[#9FB0B3] transition-transform duration-200 group-hover:-translate-y-0.5 group-hover:translate-x-0.5 group-hover:text-[#087F83]"
                            aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M7 17 17 7" />
                            <path d="M7 7h10v10" />
                        </svg>
                    </a>
                </nav>

            </div>

            {{-- SIDEBAR BOTTOM --}}
            <div class="space-y-3 border-t border-[#EDF1F1] p-3.5">

                <div
                    class="flex items-center gap-3 rounded-xl border border-[#E7EFEF] bg-[#F5F8F8] p-2.5 transition-colors duration-200 hover:border-[#CFDCDC]">
                    <div
                        class="relative flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#043F42] text-sm font-bold leading-none text-white">
                        {{ $adminInitial }}
                        <span aria-hidden="true"
                            class="absolute -bottom-0.5 -right-0.5 h-2.5 w-2.5 rounded-full bg-[#08BDB5] ring-2 ring-[#F5F8F8]"></span>
                    </div>

                    <div class="flex min-w-0 flex-1 flex-col justify-center gap-1">
                        <span class="block truncate text-[13px] font-bold leading-tight text-[#182B30]">
                            {{ $adminName }}
                        </span>
                        <span
                            class="inline-flex w-fit items-center rounded-full bg-[#E8F8F6] px-2 py-0.5 text-[9.5px] font-bold uppercase tracking-[0.08em] leading-none text-[#087F83]">
                            Administrator
                        </span>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST" data-gx-logout-form>
                    @csrf

                    <button type="submit" data-gx-logout-btn
                        class="flex h-10 w-full cursor-pointer items-center justify-center gap-2 rounded-full border border-[#CFDCDC] bg-white px-4 text-xs font-semibold text-[#2E4348] outline-none transition-all duration-200 hover:border-[#F3C6C6] hover:bg-[#FDF1F1] hover:text-[#C94545] active:scale-[0.98] focus-visible:ring-2 focus-visible:ring-[#DC5555]/30 disabled:cursor-not-allowed disabled:opacity-70">
                        <svg class="h-4 w-4 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.85" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <polyline points="16 17 21 12 16 7" />
                            <line x1="21" x2="9" y1="12" y2="12" />
                        </svg>
                        <span>Keluar dari akun</span>
                    </button>
                </form>

            </div>

        </aside>

        {{-- ============================================================ --}}
        {{-- MAIN COLUMN                                                  --}}
        {{-- ============================================================ --}}
        <div class="flex min-w-0 flex-1 flex-col p-4 sm:p-5 lg:p-6">

            {{-- STICKY TOP HEADER BAR --}}
            <header id="admin-topbar" class="sticky top-3 z-30 mb-6 rounded-2xl lg:top-4">
                <div id="admin-topbar-shadow" aria-hidden="true"
                    class="pointer-events-none absolute inset-0 -z-10 rounded-2xl"></div>

                <div
                    class="gx-topbar-surface relative flex items-center justify-between gap-4 overflow-hidden rounded-2xl border border-[#DCE5E5] bg-white/92 px-4 py-3 backdrop-blur-md transition-[border-color,background-color] duration-300 sm:px-5 lg:px-6">

                    <div class="flex min-w-0 items-center gap-3">
                        <button type="button" id="admin-sidebar-open" aria-label="Buka menu navigasi"
                            aria-expanded="false" aria-controls="admin-sidebar"
                            class="flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-full border border-[#DCE5E5] bg-[#F4F7F7] text-[#2E4348] outline-none transition-all duration-200 hover:border-[#BFD4D4] hover:bg-white hover:text-[#087F83] active:scale-90 focus-visible:ring-2 focus-visible:ring-[#087F83]/30 lg:hidden">
                            <svg class="h-5 w-5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.95" stroke-linecap="round"
                                stroke-linejoin="round">
                                <line x1="4" x2="20" y1="7" y2="7" />
                                <line x1="4" x2="20" y1="12" y2="12" />
                                <line x1="4" x2="20" y1="17" y2="17" />
                            </svg>
                        </button>

                        <div class="flex min-w-0 flex-col justify-center gap-0.5">
                            <nav aria-label="Breadcrumb"
                                class="flex items-center gap-1.5 text-[11px] font-medium leading-tight text-[#7D9195]">
                                <span>Gradexia</span>
                                <span class="text-[#C5D3D3]" aria-hidden="true">/</span>
                                <span class="text-[#087F83]">Admin Center</span>
                            </nav>
                            <h2
                                class="truncate font-heading text-base font-extrabold leading-tight tracking-tight text-[#182B30] sm:text-[17px]">
                                @yield('page-heading', $defaultHeading)
                            </h2>
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-2.5 sm:gap-3">
                        <div
                            class="hidden items-center gap-2 rounded-full border border-[#DCE5E5] bg-[#F5F8F8] px-3.5 py-1.5 text-xs font-medium tabular-nums text-[#52666A] transition-colors duration-200 hover:border-[#BFD4D4] sm:inline-flex">
                            <svg class="h-3.5 w-3.5 shrink-0 text-[#087F83]" aria-hidden="true" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10" />
                                <polyline points="12 6 12 12 16 14" />
                            </svg>
                            <span>{{ now()->translatedFormat('d F Y') }}</span>
                        </div>

                        <div
                            class="flex items-center gap-2.5 rounded-full border border-[#DCE5E5] bg-white p-1 transition-colors duration-200 hover:border-[#BFD4D4] md:pr-3.5">
                            <div
                                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#043F42] text-xs font-bold leading-none text-white">
                                {{ $adminInitial }}
                            </div>

                            <div class="hidden min-w-0 flex-col justify-center gap-0.5 text-left md:flex">
                                <span
                                    class="block max-w-[140px] truncate text-xs font-bold leading-tight text-[#182B30]">
                                    {{ $adminName }}
                                </span>
                                <span
                                    class="block text-[10px] font-semibold uppercase leading-tight tracking-[0.06em] text-[#087F83]">
                                    Administrator
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Progress Bar Scroll --}}
                    <span id="admin-scroll-progress" aria-hidden="true"></span>
                </div>
            </header>

            {{-- CONTENT --}}
            <main id="admin-main-content" tabindex="-1" class="min-w-0 flex-1 outline-none">
                <div class="mx-auto w-full max-w-7xl">
                    @yield('content')
                </div>
            </main>

            {{-- FOOTER --}}
            <footer data-gx-reveal="up"
                class="mt-10 flex flex-col items-center justify-between gap-3 border-t border-[#DCE5E5] pt-5 text-xs text-[#7D9195] sm:flex-row">
                <div class="flex items-center gap-2">
                    <span class="font-heading text-sm font-extrabold tracking-tight text-[#043F42]">
                        Gradexia<span class="text-[#08BDB5]">.</span>
                    </span>
                    <span class="h-3 w-px bg-[#CFDCDC]" aria-hidden="true"></span>
                    <span>&copy; {{ date('Y') }} All rights reserved.</span>
                </div>
                <div class="flex items-center gap-4">
                    <span class="inline-flex items-center gap-1.5 font-medium text-[#52666A]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#08BDB5]" aria-hidden="true"></span>
                        Admin Center
                    </span>
                    <a href="#top"
                        class="inline-flex items-center gap-1 font-semibold text-[#087F83] transition-colors duration-200 hover:text-[#043F42]">
                        <span>Ke atas</span>
                        <span aria-hidden="true">&uarr;</span>
                    </a>
                </div>
            </footer>

        </div>

    </div>

    {{-- ================================================================ --}}
    {{-- GLOBAL ADMIN UI & SMOOTH SCROLL REVEAL SCRIPT                    --}}
    {{-- ================================================================ --}}
    <script>
        (function() {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('admin-sidebar-backdrop');
            const openBtn = document.getElementById('admin-sidebar-open');
            const closeBtn = document.getElementById('admin-sidebar-close');
            const topbar = document.getElementById('admin-topbar');
            const progressBar = document.getElementById('admin-scroll-progress');
            const mainEl = document.getElementById('admin-main-content');

            const prefersReduced = window.matchMedia &&
                window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // --------------------------------------------------------------
            // 1. Mobile Sidebar Drawer (fade backdrop + slide GPU)
            // --------------------------------------------------------------
            let drawerOpen = false;

            function setSidebar(open, restoreFocus = false) {
                if (!sidebar || !backdrop) return;
                const isMobile = window.innerWidth < 1024;
                const shouldOpen = Boolean(open && isMobile);
                const wasOpen = drawerOpen;
                drawerOpen = shouldOpen;

                sidebar.classList.toggle('is-open', shouldOpen);
                backdrop.classList.toggle('is-open', shouldOpen);
                openBtn?.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
                document.body.style.overflow = shouldOpen ? 'hidden' : '';

                if (shouldOpen && !wasOpen) {
                    setTimeout(() => closeBtn?.focus(), 60);
                } else if (wasOpen && !shouldOpen && restoreFocus) {
                    openBtn?.focus();
                }
            }

            openBtn?.addEventListener('click', () => setSidebar(true));
            closeBtn?.addEventListener('click', () => setSidebar(false, true));
            backdrop?.addEventListener('click', () => setSidebar(false, true));

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && drawerOpen) {
                    setSidebar(false, true);
                }
            });

            window.addEventListener('resize', function() {
                if (window.innerWidth >= 1024 && drawerOpen) {
                    setSidebar(false, false);
                }
            });

            // --------------------------------------------------------------
            // 2. Sticky Topbar Scroll State + Progress Bar
            // --------------------------------------------------------------
            let scrollRaf = null;

            function syncTopbar() {
                const y = window.scrollY || 0;
                const docH = document.documentElement.scrollHeight - window.innerHeight;
                const scrolled = y > 16;

                topbar?.classList.toggle('is-scrolled', scrolled);

                if (progressBar) {
                    if (docH > 20) {
                        const ratio = Math.min(Math.max(y / docH, 0), 1);
                        progressBar.style.transform = 'scaleX(' + ratio.toFixed(4) + ')';
                    } else {
                        progressBar.style.transform = 'scaleX(0)';
                    }
                }
            }

            syncTopbar();
            window.addEventListener('scroll', function() {
                if (scrollRaf) return;
                scrollRaf = requestAnimationFrame(function() {
                    syncTopbar();
                    scrollRaf = null;
                });
            }, {
                passive: true
            });

            // --------------------------------------------------------------
            // 3. Logout Button Double-Submit Guard + Spinner
            // --------------------------------------------------------------
            document.querySelectorAll('[data-gx-logout-form]').forEach(function(form) {
                form.addEventListener('submit', function(e) {
                    if (form.dataset.submitting === '1') {
                        e.preventDefault();
                        return;
                    }
                    form.dataset.submitting = '1';
                    const btn = form.querySelector('[data-gx-logout-btn]');
                    if (btn) {
                        btn.disabled = true;
                        btn.innerHTML =
                            '<svg class="gx-spinner h-3.5 w-3.5" aria-hidden="true" viewBox="0 0 24 24" fill="none">' +
                            '<circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" class="opacity-25"></circle>' +
                            '<path d="M22 12a10 10 0 0 0-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round"></path>' +
                            '</svg><span>Keluar...</span>';
                    }
                });
            });

            // --------------------------------------------------------------
            // 4. Universal Smooth Scroll Slide-In Reveal Engine
            // --------------------------------------------------------------
            if (prefersReduced || typeof IntersectionObserver === 'undefined') {
                return;
            }

            const SKIP_TAGS = new Set([
                'SCRIPT', 'STYLE', 'TEMPLATE', 'NOSCRIPT', 'DIALOG', 'SVG', 'PATH', 'CIRCLE',
                'RECT', 'LINE', 'POLYLINE', 'POLYGON', 'BR', 'HR', 'INPUT', 'SELECT',
                'TEXTAREA', 'OPTION', 'LINK', 'META', 'THEAD', 'TBODY', 'TFOOT', 'TR', 'TH',
                'TD', 'COLGROUP', 'COL'
            ]);

            const ATOMIC_TAGS = new Set([
                'ARTICLE', 'DETAILS', 'BLOCKQUOTE', 'FIGURE', 'TABLE',
                'H1', 'H2', 'H3', 'H4', 'H5', 'H6', 'P'
            ]);

            const dirClassMap = {
                left: 'gx-r-left',
                right: 'gx-r-right',
                scale: 'gx-r-scale'
            };

            function hasStickyOrFixedDescendant(el) {
                const nodes = el.querySelectorAll('[class*="sticky"], [class*="fixed"]');
                for (let i = 0; i < nodes.length; i++) {
                    const cls = nodes[i].classList;
                    if (cls.contains('fixed') || cls.contains('sticky')) return true;
                    const pos = window.getComputedStyle(nodes[i]).position;
                    if (pos === 'sticky' || pos === 'fixed') return true;
                }
                return false;
            }

            function canAnimateEl(el) {
                if (!el || el.nodeType !== 1) return false;
                if (SKIP_TAGS.has(el.tagName)) return false;
                if (el.hasAttribute('data-no-reveal')) return false;
                if (el.hasAttribute('hidden') || el.getAttribute('aria-hidden') === 'true') return false;
                if (el.classList.contains('hidden') || el.classList.contains('fixed')) return false;
                const role = el.getAttribute('role');
                if (role === 'dialog' || role === 'menu' || role === 'listbox' || role === 'tooltip') return false;
                if (el.getAttribute('aria-modal') === 'true') return false;
                const cs = window.getComputedStyle(el);
                if (cs.display === 'none' || cs.visibility === 'hidden') return false;
                if (cs.position === 'fixed' || cs.position === 'sticky' || cs.position === 'absolute') return false;
                const rect = el.getBoundingClientRect();
                if (rect.width < 18 || rect.height < 16) return false;
                return true;
            }

            function markEl(el, dir, staggerMs) {
                if (el.dataset.gxManaged === '1') return;
                el.dataset.gxManaged = '1';
                el.classList.add('gx-r');
                const d = dir || el.getAttribute('data-gx-reveal') || 'up';
                if (dirClassMap[d]) el.classList.add(dirClassMap[d]);
                if (staggerMs > 0) el.dataset.gxStagger = String(staggerMs);

                el.addEventListener('transitionend', function(e) {
                    if (e.target !== el || e.propertyName !== 'transform') return;
                    if (el.classList.contains('gx-in')) settleEl(el);
                });
            }

            function settleEl(el) {
                clearTimeout(el._gxTimer);
                el.classList.add('gx-settled');
                el.style.transitionDelay = '';
            }

            function resetEl(el) {
                if (el.hasAttribute('data-gx-once')) return;
                clearTimeout(el._gxTimer);
                el.classList.add('gx-reset');
                el.classList.remove('gx-in', 'gx-settled');
                el.style.transitionDelay = '';
                void el.offsetWidth;
                el.classList.remove('gx-reset');
            }

            function revealEl(el, overrideDelay) {
                if (el.classList.contains('gx-in') || el.classList.contains('gx-settled')) return;
                const delay = overrideDelay !== undefined ? overrideDelay : (Number(el.dataset.gxStagger) || 0);
                if (delay > 0) el.style.transitionDelay = delay + 'ms';
                el.classList.add('gx-in');
                clearTimeout(el._gxTimer);
                el._gxTimer = setTimeout(function() {
                    if (el.classList.contains('gx-in')) settleEl(el);
                }, delay + 960);
            }

            function collectMainTargets(container, depth, insideGrid) {
                if (!container || depth > 9) return;
                const children = Array.from(container.children).filter(canAnimateEl);
                if (!children.length) return;

                let seq = 0;
                children.forEach(function(el) {
                    if (el.dataset.gxManaged === '1') return;

                    if (el.hasAttribute('data-gx-reveal')) {
                        markEl(el, el.getAttribute('data-gx-reveal'), Math.min(seq * 60, 360));
                        seq++;
                        return;
                    }

                    const hasFixedOrSticky = hasStickyOrFixedDescendant(el);
                    const wrapsTable = Boolean(el.querySelector(':scope > table'));

                    if (wrapsTable && !hasFixedOrSticky) {
                        markEl(el, 'up', Math.min(seq * 60, 320));
                        seq++;
                        return;
                    }

                    if (insideGrid && !hasFixedOrSticky) {
                        const dir =
                            children.length === 2 && el.getBoundingClientRect().height > 140 ?
                            (seq === 0 ? 'left' : 'right') :
                            'up';
                        markEl(el, dir, Math.min(seq * 60, 360));
                        seq++;
                        return;
                    }

                    if (ATOMIC_TAGS.has(el.tagName) && !hasFixedOrSticky) {
                        markEl(el, 'up', Math.min(seq * 55, 300));
                        seq++;
                        return;
                    }

                    const cs = window.getComputedStyle(el);
                    const sub = Array.from(el.children).filter(canAnimateEl);
                    const rect = el.getBoundingClientRect();
                    const isGrid = (cs.display === 'grid' || cs.display === 'inline-grid') && sub.length >= 2;
                    const isContainer =
                        sub.length > 0 &&
                        depth < 8 &&
                        (hasFixedOrSticky ||
                            isGrid ||
                            el.tagName === 'SECTION' ||
                            el.tagName === 'UL' ||
                            el.tagName === 'OL' ||
                            (sub.length === 1 && el.tagName === 'DIV') ||
                            rect.height > Math.min(window.innerHeight * 0.56, 440));

                    if (isContainer) {
                        collectMainTargets(el, depth + 1, isGrid);
                        seq = 0;
                    } else if (!hasFixedOrSticky) {
                        markEl(el, 'up', Math.min(seq * 60, 360));
                        seq++;
                    }
                });
            }

            const io = new IntersectionObserver(function(entries) {
                const entering = [];
                const vh = window.innerHeight || 800;

                entries.forEach(function(entry) {
                    const el = entry.target;
                    if (entry.isIntersecting) {
                        entering.push(entry);
                    } else if (entry.boundingClientRect.top > vh + 60) {
                        resetEl(el);
                    }
                });

                entering
                    .sort(function(a, b) {
                        const dy = a.boundingClientRect.top - b.boundingClientRect.top;
                        return Math.abs(dy) > 24 ? dy : (a.boundingClientRect.left - b.boundingClientRect
                            .left);
                    })
                    .forEach(function(entry, idx) {
                        revealEl(entry.target, Math.min(idx * 60, 360));
                    });
            }, {
                root: null,
                rootMargin: '0px 0px -28px 0px',
                threshold: 0.01
            });

            function scanAndObserve(root) {
                if (root === document && mainEl) {
                    collectMainTargets(mainEl, 0, false);
                } else if (root && root !== document) {
                    collectMainTargets(root, 0, false);
                }

                const scope = root === document ? document : root;
                scope.querySelectorAll('[data-gx-reveal]').forEach(function(el) {
                    if (el.dataset.gxManaged !== '1' && canAnimateEl(el)) {
                        markEl(el, el.getAttribute('data-gx-reveal') || 'up', 0);
                    }
                });

                const targets = Array.from(scope.querySelectorAll('.gx-r'));
                const vh = window.innerHeight || 800;
                const onScreen = [];

                targets.forEach(function(el) {
                    if (el.dataset.gxObserved === '1') return;
                    el.dataset.gxObserved = '1';
                    const rect = el.getBoundingClientRect();

                    if (rect.bottom <= 0) {
                        el.classList.add('gx-in', 'gx-settled');
                        return;
                    }

                    if (rect.top < vh * 0.96) {
                        onScreen.push(el);
                    }
                    io.observe(el);
                });

                if (onScreen.length) {
                    requestAnimationFrame(function() {
                        requestAnimationFrame(function() {
                            onScreen
                                .sort(function(a, b) {
                                    const ra = a.getBoundingClientRect();
                                    const rb = b.getBoundingClientRect();
                                    const dy = ra.top - rb.top;
                                    return Math.abs(dy) > 24 ? dy : (ra.left - rb.left);
                                })
                                .forEach(function(el, idx) {
                                    revealEl(el, Math.min(idx * 60, 360));
                                });
                        });
                    });
                }
            }

            scanAndObserve(document);

            // Safety net jika admin scroll cepat ke dasar halaman
            let bottomRaf = null;
            window.addEventListener('scroll', function() {
                if (bottomRaf) return;
                bottomRaf = requestAnimationFrame(function() {
                    const vh = window.innerHeight || 800;
                    const nearBottom =
                        (window.scrollY + vh) >= (document.documentElement.scrollHeight - 90);
                    document.querySelectorAll('.gx-r:not(.gx-in):not(.gx-settled)').forEach(function(el,
                        idx) {
                        const rect = el.getBoundingClientRect();
                        if (nearBottom || rect.bottom < vh) {
                            revealEl(el, Math.min(idx * 50, 240));
                        }
                    });
                    bottomRaf = null;
                });
            }, {
                passive: true
            });

            // Deteksi konten baru jika ada update dinamis di halaman admin
            if (mainEl && typeof MutationObserver !== 'undefined') {
                let mutTimer = null;
                new MutationObserver(function(mutations) {
                    const hasAddedEl = mutations.some((m) =>
                        Array.from(m.addedNodes).some((n) => n.nodeType === 1)
                    );
                    if (!hasAddedEl) return;
                    clearTimeout(mutTimer);
                    mutTimer = setTimeout(() => scanAndObserve(mainEl), 80);
                }).observe(mainEl, {
                    childList: true,
                    subtree: true
                });
            }

            window.gxRefreshReveal = function(container) {
                scanAndObserve(container || document);
            };
        })();
    </script>

    @stack('scripts')
</body>

</html>
