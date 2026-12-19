<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('img/Logo_aja.png') }}">

    <title>@yield('title', 'Gradexia') - Student Marketplace</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --gx-ease: cubic-bezier(0.22, 1, 0.36, 1);
            --gx-spring: cubic-bezier(0.16, 1, 0.3, 1);
        }

        /* overflow-x: clip cegah scrollbar horizontal saat slide-in tanpa merusak position: sticky */
        html,
        body {
            overflow-x: clip;
        }

        /* Scrollbar tipis serasi dengan seluruh panel Gradexia */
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

        /* Animasi masuk halus (fill-mode: backwards -> melepas transform otomatis saat selesai) */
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

        @keyframes gxBadgePop {
            0% {
                transform: scale(1);
            }

            40% {
                transform: scale(1.28);
            }

            100% {
                transform: scale(1);
            }
        }

        @keyframes gxBellRing {

            0%,
            100% {
                transform: rotate(0deg);
            }

            25% {
                transform: rotate(-10deg);
            }

            55% {
                transform: rotate(9deg);
            }

            80% {
                transform: rotate(-4deg);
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

        .gx-badge-pop {
            animation: gxBadgePop 0.34s var(--gx-ease);
        }

        .gx-spinner {
            animation: gxSpin 0.7s linear infinite;
        }

        .gx-nav-indicator {
            animation: gxIndicatorPop 0.36s var(--gx-ease) both;
        }

        #notification-toggle:hover .gx-bell-icon {
            animation: gxBellRing 0.55s ease-in-out;
        }

        /* Backdrop & Drawer Mobile (fade + slide GPU mulus) */
        #student-sidebar-backdrop {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition:
                opacity 0.28s ease,
                visibility 0.28s;
        }

        #student-sidebar-backdrop.is-open {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }

        @media (max-width: 1023.98px) {
            #student-sidebar {
                transform: translate3d(-100%, 0, 0);
                box-shadow: 0 24px 48px -12px rgba(4, 63, 66, 0.24);
                transition: transform 0.38s var(--gx-ease);
            }

            #student-sidebar.is-open {
                transform: translate3d(0, 0, 0);
            }
        }

        @media (min-width: 1024px) and (prefers-reduced-motion: no-preference) {
            #student-sidebar {
                animation: gxSidebarSlideIn 0.60s var(--gx-spring) backwards;
            }

            #student-sidebar .gx-nav-link {
                animation: gxNavItemSlideIn 0.46s var(--gx-ease) backwards;
            }

            #student-sidebar .gx-nav-link[data-nav-i="1"] {
                animation-delay: 0.07s;
            }

            #student-sidebar .gx-nav-link[data-nav-i="2"] {
                animation-delay: 0.11s;
            }

            #student-sidebar .gx-nav-link[data-nav-i="3"] {
                animation-delay: 0.15s;
            }

            #student-sidebar .gx-nav-link[data-nav-i="4"] {
                animation-delay: 0.19s;
            }

            #student-sidebar .gx-nav-link[data-nav-i="5"] {
                animation-delay: 0.23s;
            }

            #student-sidebar .gx-nav-link[data-nav-i="6"] {
                animation-delay: 0.27s;
            }

            #student-sidebar .gx-nav-link[data-nav-i="7"] {
                animation-delay: 0.31s;
            }

            #student-sidebar .gx-nav-link[data-nav-i="8"] {
                animation-delay: 0.35s;
            }
        }

        /* Sticky Topbar dengan background kaca & shadow terpisah (dropdown tidak terklip) */
        @media (prefers-reduced-motion: no-preference) {
            #student-topbar {
                animation: gxTopbarSlideDown 0.48s var(--gx-spring) backwards;
            }
        }

        #student-topbar-shadow {
            box-shadow:
                0 12px 28px -12px rgba(4, 63, 66, 0.18),
                0 4px 10px -4px rgba(4, 63, 66, 0.06);
            opacity: 0;
            transition: opacity 0.36s ease;
        }

        #student-topbar.is-scrolled #student-topbar-shadow {
            opacity: 1;
        }

        #student-topbar.is-scrolled .gx-topbar-bg {
            background-color: rgba(255, 255, 255, 0.96);
            border-color: #CBDADA;
        }

        /* Garis progres scroll halus di tepi bawah topbar */
        #student-scroll-progress {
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

        #student-topbar.is-scrolled #student-scroll-progress {
            opacity: 0.85;
        }

        /* Animasi Dropdown Notifikasi & Profil */
        .gx-dropdown {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: translate3d(0, 8px, 0) scale(0.985);
            transform-origin: top right;
            transition:
                opacity 0.22s ease,
                transform 0.26s var(--gx-ease),
                visibility 0.22s;
        }

        .gx-dropdown.is-open {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            transform: translate3d(0, 0, 0) scale(1);
        }

        /* ============================================================== */
        /* UNIVERSAL SCROLL SLIDE-IN REVEAL (menghormati data-no-reveal)  */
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

            #student-sidebar,
            #student-sidebar-backdrop,
            #student-topbar,
            #student-topbar-shadow,
            #student-scroll-progress,
            .gx-dropdown,
            .gx-nav-indicator,
            .gx-dot-pulse,
            .gx-badge-pop,
            .gx-spinner,
            #notification-toggle:hover .gx-bell-icon {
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
    $user = auth()->user();
    $rawName = trim((string) ($user?->name ?? ''));
    $userName = $rawName !== '' ? $rawName : 'Pengguna';
    $userInitial = mb_strtoupper(mb_substr($userName, 0, 1));
    $unreadNotificationsCount = $user ? $user->unreadNotifications()->count() : 0;
    $hasStore = $user ? $user->store()->exists() : false;
    $roleLabel = $hasStore ? 'Penjual Gradexia' : 'Mahasiswa';

    $avatarUrl = $user?->studentProfile?->avatar_path ? asset('storage/' . $user->studentProfile->avatar_path) : null;

    $isDashboard = request()->routeIs('account.dashboard');
    $isMarketplace = request()->routeIs('marketplace.*');
    $isCart = request()->routeIs('account.cart.*', 'account.checkout.*');
    $isOrders = request()->routeIs('account.orders.index', 'account.orders.show');
    $isChat = request()->routeIs('account.chat.*');

    $isStore = request()->routeIs('account.store.show');
    $isProductCreate = request()->routeIs('account.products.create');
    $isProducts = request()->routeIs('account.products.index', 'account.products.edit');
    $isIncomingOrders = request()->routeIs('account.orders.incoming');

    $isProfile = request()->routeIs('account.profile.*');
    $isVerification = request()->routeIs('account.verification*');
    $isNotifications = request()->routeIs('account.notifications.*');

    $isSettingsPage = request()->routeIs('account.profile.*', 'account.verification*');
    $isSellerArea = $isStore || $isProducts || $isProductCreate || $isIncomingOrders;

    $breadcrumbSection = match (true) {
        $isSettingsPage => 'Pengaturan',
        $isSellerArea => 'Seller Center',
        $isMarketplace => 'Marketplace',
        default => 'Akun',
    };

    $pageTitle = trim($__env->yieldContent('title'));
    $defaultHeading = match (true) {
        $isDashboard => 'Dashboard',
        $isMarketplace => 'Marketplace',
        $isCart => 'Keranjang',
        $isIncomingOrders => 'Pesanan Masuk',
        $isOrders => 'Transaksi',
        $isChat => 'Pesan',
        $isStore => 'Toko Saya',
        $isProductCreate => 'Tambah Produk',
        $isProducts => 'Produk Saya',
        $isNotifications => 'Notifikasi',
        $isProfile => 'Profil Saya',
        $isVerification => 'Verifikasi Mahasiswa',
        default => $pageTitle !== '' ? $pageTitle : 'Gradexia',
    };

    $navBase =
        'gx-nav-link group relative flex items-center gap-3 rounded-xl pl-4 pr-3.5 py-2.5 text-[13.5px] outline-none transition-colors duration-200 focus-visible:ring-2 focus-visible:ring-[#087F83]/30';
    $navActive = 'bg-[#E8F8F6] font-semibold text-[#043F42]';
    $navIdle = 'font-medium text-[#52666A] hover:bg-[#F4F7F7] hover:text-[#043F42]';
@endphp

<body id="top"
    class="min-h-screen bg-[#F4F7F7] font-sans text-[#182B30] antialiased selection:bg-[#E0F5F3] selection:text-[#043F42]">

    {{-- Skip to Content Link (Aksesibilitas Keyboard) --}}
    <a href="#student-main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded-lg focus:bg-[#043F42] focus:px-4 focus:py-2 focus:text-xs focus:font-bold focus:text-white focus:shadow-lg focus:outline-none">
        Lewati ke konten utama
    </a>

    {{-- MOBILE SIDEBAR BACKDROP --}}
    <div id="student-sidebar-backdrop" aria-hidden="true"
        class="fixed inset-0 z-[45] bg-[#043F42]/35 backdrop-blur-[2px] lg:hidden"></div>

    <div class="flex min-h-screen">

        {{-- ============================================================ --}}
        {{-- SIDEBAR                                                      --}}
        {{-- ============================================================ --}}
        <aside id="student-sidebar"
            aria-label="{{ $isSettingsPage ? 'Navigasi Pengaturan Akun' : 'Navigasi Student Marketplace' }}"
            class="fixed inset-y-0 left-0 z-50 flex w-64 max-w-[85vw] flex-col border-r border-[#DCE5E5] bg-white lg:sticky lg:top-4 lg:m-4 lg:mr-0 lg:h-[calc(100vh-2rem)] lg:w-64 lg:shrink-0 lg:self-start lg:rounded-2xl lg:border lg:shadow-sm lg:shadow-[#043F42]/[0.04]">

            {{-- BRAND HEADER (selaras dengan Admin Center & header Keranjang) --}}
            <div
                class="relative overflow-hidden border-b border-[#E2ECEC] bg-[#EFF5F5] px-5 pb-5 pt-5 lg:rounded-t-2xl">
                <div aria-hidden="true"
                    class="pointer-events-none absolute -right-10 -top-10 h-28 w-28 rounded-full bg-[#08BDB5]/[0.14] blur-2xl">
                </div>

                <div class="relative z-10 flex items-start justify-between gap-2">
                    <div class="flex flex-col items-start gap-2.5">
                        <a href="{{ route('marketplace.index') }}" aria-label="Gradexia — Dashboard"
                            class="inline-flex items-center rounded-lg outline-none focus-visible:ring-2 focus-visible:ring-[#087F83]/35">
                            <img src="{{ asset('img/logo.png') }}" alt="Gradexia Logo"
                                class="h-7 w-auto object-contain">
                        </a>

                        <span
                            class="inline-flex items-center gap-1.5 rounded-full border border-[#C3E6E2] bg-white/85 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-[0.14em] text-[#087F83] backdrop-blur-sm">
                            <span class="gx-dot-pulse h-1.5 w-1.5 rounded-full bg-[#08BDB5]" aria-hidden="true"></span>
                            {{ $isSettingsPage ? 'Pengaturan Akun' : 'Student Marketplace' }}
                        </span>
                    </div>

                    <button type="button" id="student-sidebar-close" aria-label="Tutup menu navigasi"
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

                @if ($isSettingsPage)

                    {{-- Kembali ke Beranda --}}
                    <div class="mb-5 px-1">
                        <a href="{{ route('marketplace.index') }}" data-nav-i="1"
                            class="gx-nav-link group flex h-10 items-center justify-center gap-2 rounded-full border border-[#CFDCDC] bg-[#F5F8F8] px-4 text-xs font-semibold text-[#2E4348] outline-none transition-all duration-200 hover:border-[#087F83] hover:bg-[#E8F8F6] hover:text-[#043F42] focus-visible:ring-2 focus-visible:ring-[#087F83]/30">
                            <svg class="h-3.5 w-3.5 shrink-0 transition-transform duration-200 group-hover:-translate-x-0.5"
                                aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m12 19-7-7 7-7" />
                                <path d="M19 12H5" />
                            </svg>
                            <span>Kembali ke Beranda</span>
                        </a>
                    </div>

                    {{-- SETTINGS SIDEBAR --}}
                    <p class="mb-2 px-3.5 text-[10px] font-bold uppercase tracking-[0.14em] text-[#839599]">
                        Pengaturan Akun
                    </p>

                    <nav aria-label="Pengaturan akun" class="space-y-1">
                        {{-- Profil Saya --}}
                        <a href="{{ route('account.profile.edit') }}" data-nav-i="2"
                            @if ($isProfile) aria-current="page" @endif
                            class="{{ $navBase }} {{ $isProfile ? $navActive : $navIdle }}">
                            @if ($isProfile)
                                <span aria-hidden="true"
                                    class="gx-nav-indicator absolute left-1 top-1/2 h-5 w-[3px] -translate-y-1/2 rounded-full bg-[#087F83]"></span>
                            @endif
                            <svg class="h-[18px] w-[18px] shrink-0 transition-all duration-200 {{ $isProfile ? 'text-[#087F83]' : 'text-[#839599] group-hover:scale-105 group-hover:text-[#087F83]' }}"
                                aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="8" r="4" />
                                <path d="M20 21a8 8 0 0 0-16 0" />
                            </svg>
                            <span>Profil Saya</span>
                        </a>

                        {{-- Verifikasi Mahasiswa --}}
                        <a href="{{ route('account.verification') }}" data-nav-i="3"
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
                    </nav>
                @else
                    {{-- MAIN SIDEBAR --}}
                    <p class="mb-2 px-3.5 text-[10px] font-bold uppercase tracking-[0.14em] text-[#839599]">
                        Menu Utama
                    </p>

                    <nav aria-label="Menu utama" class="space-y-1">

                        {{-- Marketplace --}}
                        <a href="{{ route('marketplace.index') }}" data-nav-i="1"
                            @if ($isMarketplace) aria-current="page" @endif
                            class="{{ $navBase }} {{ $isMarketplace ? $navActive : $navIdle }}">
                            @if ($isMarketplace)
                                <span aria-hidden="true"
                                    class="gx-nav-indicator absolute left-1 top-1/2 h-5 w-[3px] -translate-y-1/2 rounded-full bg-[#087F83]"></span>
                            @endif
                            <svg class="h-[18px] w-[18px] shrink-0 transition-all duration-200 {{ $isMarketplace ? 'text-[#087F83]' : 'text-[#839599] group-hover:scale-105 group-hover:text-[#087F83]' }}"
                                aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7" />
                                <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8" />
                                <path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4" />
                                <path d="M2 7h20" />
                                <path
                                    d="M22 7v3a2 2 0 0 1-2 2a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 16 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 12 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 8 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 4 12a2 2 0 0 1-2-2V7" />
                            </svg>
                            <span>Marketplace</span>
                        </a>

                        {{-- Keranjang --}}
                        <a href="{{ route('account.cart.index') }}" data-nav-i="2"
                            @if ($isCart) aria-current="page" @endif
                            class="{{ $navBase }} {{ $isCart ? $navActive : $navIdle }}">
                            @if ($isCart)
                                <span aria-hidden="true"
                                    class="gx-nav-indicator absolute left-1 top-1/2 h-5 w-[3px] -translate-y-1/2 rounded-full bg-[#087F83]"></span>
                            @endif
                            <svg class="h-[18px] w-[18px] shrink-0 transition-all duration-200 {{ $isCart ? 'text-[#087F83]' : 'text-[#839599] group-hover:scale-105 group-hover:text-[#087F83]' }}"
                                aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="8" cy="21" r="1" />
                                <circle cx="19" cy="21" r="1" />
                                <path
                                    d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                            </svg>
                            <span>Keranjang</span>
                        </a>

                        {{-- Transaksi --}}
                        <a href="{{ route('account.orders.index') }}" data-nav-i="3"
                            @if ($isOrders) aria-current="page" @endif
                            class="{{ $navBase }} {{ $isOrders ? $navActive : $navIdle }}">
                            @if ($isOrders)
                                <span aria-hidden="true"
                                    class="gx-nav-indicator absolute left-1 top-1/2 h-5 w-[3px] -translate-y-1/2 rounded-full bg-[#087F83]"></span>
                            @endif
                            <svg class="h-[18px] w-[18px] shrink-0 transition-all duration-200 {{ $isOrders ? 'text-[#087F83]' : 'text-[#839599] group-hover:scale-105 group-hover:text-[#087F83]' }}"
                                aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z" />
                                <path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8" />
                                <path d="M12 17.5v-11" />
                            </svg>
                            <span>Transaksi</span>
                        </a>

                        {{-- Pesan --}}
                        <a href="{{ route('account.chat.index') }}" data-nav-i="4"
                            @if ($isChat) aria-current="page" @endif
                            class="{{ $navBase }} {{ $isChat ? $navActive : $navIdle }}">
                            @if ($isChat)
                                <span aria-hidden="true"
                                    class="gx-nav-indicator absolute left-1 top-1/2 h-5 w-[3px] -translate-y-1/2 rounded-full bg-[#087F83]"></span>
                            @endif
                            <svg class="h-[18px] w-[18px] shrink-0 transition-all duration-200 {{ $isChat ? 'text-[#087F83]' : 'text-[#839599] group-hover:scale-105 group-hover:text-[#087F83]' }}"
                                aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                            </svg>
                            <span>Pesan</span>
                        </a>
                    </nav>

                    {{-- Seller Center --}}
                    @if ($hasStore)
                        <p class="mb-2 mt-6 px-3.5 text-[10px] font-bold uppercase tracking-[0.14em] text-[#839599]">
                            Seller Center
                        </p>

                        <nav aria-label="Seller Center" class="space-y-1">
                            {{-- Toko Saya --}}
                            <a href="{{ route('account.store.show') }}" data-nav-i="5"
                                @if ($isStore) aria-current="page" @endif
                                class="{{ $navBase }} {{ $isStore ? $navActive : $navIdle }}">
                                @if ($isStore)
                                    <span aria-hidden="true"
                                        class="gx-nav-indicator absolute left-1 top-1/2 h-5 w-[3px] -translate-y-1/2 rounded-full bg-[#087F83]"></span>
                                @endif
                                <svg class="h-[18px] w-[18px] shrink-0 transition-all duration-200 {{ $isStore ? 'text-[#087F83]' : 'text-[#839599] group-hover:scale-105 group-hover:text-[#087F83]' }}"
                                    aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                                    <polyline points="9 22 9 12 15 12 15 22" />
                                </svg>
                                <span>Toko Saya</span>
                            </a>

                            {{-- Produk Saya --}}
                            <a href="{{ route('account.products.index') }}" data-nav-i="6"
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
                                <span>Produk Saya</span>
                            </a>

                            {{-- Tambah Produk --}}
                            <a href="{{ route('account.products.create') }}" data-nav-i="7"
                                @if ($isProductCreate) aria-current="page" @endif
                                class="{{ $navBase }} {{ $isProductCreate ? $navActive : $navIdle }}">
                                @if ($isProductCreate)
                                    <span aria-hidden="true"
                                        class="gx-nav-indicator absolute left-1 top-1/2 h-5 w-[3px] -translate-y-1/2 rounded-full bg-[#087F83]"></span>
                                @endif
                                <svg class="h-[18px] w-[18px] shrink-0 transition-all duration-200 {{ $isProductCreate ? 'text-[#087F83]' : 'text-[#839599] group-hover:scale-105 group-hover:text-[#087F83]' }}"
                                    aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="M8 12h8" />
                                    <path d="M12 8v8" />
                                </svg>
                                <span>Tambah Produk</span>
                            </a>

                            {{-- Pesanan Masuk --}}
                            <a href="{{ route('account.orders.incoming') }}" data-nav-i="8"
                                @if ($isIncomingOrders) aria-current="page" @endif
                                class="{{ $navBase }} {{ $isIncomingOrders ? $navActive : $navIdle }}">
                                @if ($isIncomingOrders)
                                    <span aria-hidden="true"
                                        class="gx-nav-indicator absolute left-1 top-1/2 h-5 w-[3px] -translate-y-1/2 rounded-full bg-[#087F83]"></span>
                                @endif
                                <svg class="h-[18px] w-[18px] shrink-0 transition-all duration-200 {{ $isIncomingOrders ? 'text-[#087F83]' : 'text-[#839599] group-hover:scale-105 group-hover:text-[#087F83]' }}"
                                    aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="22 12 16 12 14 15 10 15 8 12 2 12" />
                                    <path
                                        d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z" />
                                </svg>
                                <span>Pesanan Masuk</span>
                            </a>
                        </nav>
                    @endif

                @endif

            </div>

        </aside>

        {{-- ============================================================ --}}
        {{-- MAIN COLUMN                                                  --}}
        {{-- ============================================================ --}}
        <div class="flex min-w-0 flex-1 flex-col p-4 sm:p-5 lg:p-6">

            {{-- STICKY TOP HEADER BAR --}}
            <header id="student-topbar" class="sticky top-3 z-40 mb-6 rounded-2xl lg:top-4">
                {{-- Shadow layer terpisah (opacity-only, ringan di GPU) --}}
                <div id="student-topbar-shadow" aria-hidden="true"
                    class="pointer-events-none absolute inset-0 -z-10 rounded-2xl"></div>

                {{-- Lapisan kaca & progress bar terpisah agar tidak memotong dropdown & tidak merusak posisi fixed mobile --}}
                <div aria-hidden="true"
                    class="gx-topbar-bg pointer-events-none absolute inset-0 -z-10 overflow-hidden rounded-2xl border border-[#DCE5E5] bg-white/92 backdrop-blur-md transition-[border-color,background-color] duration-300">
                    <span id="student-scroll-progress"></span>
                </div>

                <div class="relative flex items-center justify-between gap-4 px-4 py-3 sm:px-5 lg:px-6">

                    {{-- Kiri: Toggle Mobile & Breadcrumb/Heading --}}
                    <div class="flex min-w-0 items-center gap-3">
                        <button type="button" id="student-sidebar-open" aria-label="Buka menu navigasi"
                            aria-expanded="false" aria-controls="student-sidebar"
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
                                <span class="text-[#087F83]">{{ $breadcrumbSection }}</span>
                            </nav>
                            <h2
                                class="truncate font-heading text-base font-extrabold leading-tight tracking-tight text-[#182B30] sm:text-[17px]">
                                @yield('page-heading', $defaultHeading)
                            </h2>
                        </div>
                    </div>

                    {{-- Kanan: Notifikasi & Profile Dropdown --}}
                    <div class="flex shrink-0 items-center gap-2 sm:gap-2.5">

                        {{-- Notifikasi Navbar --}}
                        <div class="relative" id="notification-wrapper">

                            <button type="button" id="notification-toggle"
                                class="relative flex h-10 w-10 cursor-pointer items-center justify-center rounded-full border border-[#DCE5E5] bg-[#F5F8F8] text-[#2E4348] outline-none transition-all duration-200 hover:border-[#C3E6E2] hover:bg-[#E8F8F6] hover:text-[#087F83] active:scale-95 focus-visible:ring-2 focus-visible:ring-[#087F83]/30"
                                aria-label="Notifikasi" aria-expanded="false" aria-controls="notification-dropdown">

                                <svg xmlns="http://www.w3.org/2000/svg" class="gx-bell-icon h-[18px] w-[18px]"
                                    aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
                                    <path d="M10 21h4" />
                                </svg>

                                <span id="notification-navbar-badge"
                                    class="{{ $unreadNotificationsCount > 0 ? 'flex' : 'hidden' }} absolute -right-0.5 -top-0.5 h-5 min-w-5 items-center justify-center rounded-full bg-[#DC5555] px-1 text-[10px] font-bold leading-none tabular-nums text-white ring-2 ring-white">
                                    {{ $unreadNotificationsCount > 99 ? '99+' : $unreadNotificationsCount }}
                                </span>

                            </button>

                            {{-- Dropdown Notifikasi (full-width di mobile, hover bridge pt-2.5 di desktop) --}}
                            <div id="notification-dropdown"
                                class="gx-dropdown fixed left-4 right-4 top-[5.25rem] z-50 sm:absolute sm:left-auto sm:right-0 sm:top-full sm:w-[360px] sm:pt-2.5">
                                <div
                                    class="overflow-hidden rounded-2xl border border-[#DCE5E5] bg-white shadow-xl shadow-[#043F42]/[0.10]">

                                    <div
                                        class="flex items-center justify-between border-b border-[#E2ECEC] bg-[#EFF5F5] px-5 py-3.5">
                                        <div class="flex flex-col gap-0.5">
                                            <h3
                                                class="font-heading text-sm font-extrabold leading-tight text-[#182B30]">
                                                Notifikasi
                                            </h3>
                                            <span id="notification-dropdown-count"
                                                class="block text-[11px] font-medium leading-tight text-[#64787C]">
                                                Memuat notifikasi...
                                            </span>
                                        </div>

                                        <a href="{{ route('account.notifications.index') }}"
                                            class="rounded-full border border-[#C3E6E2] bg-white px-3 py-1 text-[11px] font-semibold text-[#087F83] transition-colors duration-200 hover:border-[#087F83] hover:text-[#043F42]">
                                            Lihat semua
                                        </a>
                                    </div>

                                    <div id="notification-dropdown-list"
                                        class="gx-scroll max-h-96 overflow-y-auto divide-y divide-[#EDF1F1]">
                                        <div class="px-5 py-8 text-center text-xs font-medium text-[#7D9195]">
                                            Memuat notifikasi...
                                        </div>
                                    </div>

                                    <a href="{{ route('account.notifications.index') }}"
                                        class="block border-t border-[#EDF1F1] bg-[#F5F8F8] p-3 text-center text-xs font-semibold text-[#087F83] transition-colors duration-200 hover:bg-[#E8F8F6] hover:text-[#043F42]">
                                        Buka Pusat Notifikasi
                                    </a>

                                </div>
                            </div>
                        </div>

                        {{-- Profile Dropdown --}}
                        <div class="relative" id="profile-wrapper">

                            <button type="button" id="profile-toggle"
                                class="flex cursor-pointer items-center gap-2.5 rounded-full border border-[#DCE5E5] bg-white p-1 outline-none transition-all duration-200 hover:border-[#BFD4D4] hover:bg-[#F5F8F8] active:scale-[0.98] focus-visible:ring-2 focus-visible:ring-[#087F83]/30 sm:pr-3.5"
                                aria-label="Menu profil" aria-expanded="false" aria-controls="profile-dropdown">

                                {{-- Avatar --}}
                                <div
                                    class="h-8 w-8 shrink-0 overflow-hidden rounded-full border border-[#DCE5E5] bg-[#043F42]">
                                    @if ($avatarUrl)
                                        <img src="{{ $avatarUrl }}" alt="Foto profil {{ $userName }}"
                                            class="h-full w-full object-cover"
                                            onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">

                                        <div
                                            class="hidden h-full w-full items-center justify-center bg-[#043F42] text-xs font-bold leading-none text-white">
                                            {{ $userInitial }}
                                        </div>
                                    @else
                                        <div
                                            class="flex h-full w-full items-center justify-center bg-[#043F42] text-xs font-bold leading-none text-white">
                                            {{ $userInitial }}
                                        </div>
                                    @endif
                                </div>

                                {{-- Informasi Pengguna --}}
                                <div class="hidden min-w-0 flex-col justify-center gap-0.5 text-left md:flex">
                                    <span
                                        class="block max-w-[140px] truncate text-xs font-bold leading-tight text-[#182B30]">
                                        {{ $userName }}
                                    </span>
                                    <span class="block text-[10px] font-semibold leading-tight text-[#087F83]">
                                        {{ $roleLabel }}
                                    </span>
                                </div>

                                {{-- Chevron --}}
                                <svg id="profile-chevron" xmlns="http://www.w3.org/2000/svg" width="14"
                                    height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true"
                                    class="hidden text-[#7D9195] transition-transform duration-200 sm:block">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>

                            </button>

                            {{-- Profile Dropdown Content (pt-2.5 sebagai hover bridge agar tidak berkedip) --}}
                            <div id="profile-dropdown"
                                class="gx-dropdown absolute right-0 top-full z-50 w-[min(280px,calc(100vw-2rem))] pt-2.5">
                                <div
                                    class="overflow-hidden rounded-2xl border border-[#DCE5E5] bg-white shadow-xl shadow-[#043F42]/[0.10]">

                                    {{-- Profile Information --}}
                                    <div class="border-b border-[#E2ECEC] bg-[#EFF5F5] p-4">
                                        <div class="flex items-center gap-3">
                                            <div class="relative h-11 w-11 shrink-0">
                                                <div
                                                    class="h-full w-full overflow-hidden rounded-full border border-white bg-[#043F42] shadow-sm">
                                                    @if ($avatarUrl)
                                                        <img src="{{ $avatarUrl }}" alt="Foto profil"
                                                            class="h-full w-full object-cover"
                                                            onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">

                                                        <div
                                                            class="hidden h-full w-full items-center justify-center bg-[#043F42] text-sm font-bold leading-none text-white">
                                                            {{ $userInitial }}
                                                        </div>
                                                    @else
                                                        <div
                                                            class="flex h-full w-full items-center justify-center bg-[#043F42] text-sm font-bold leading-none text-white">
                                                            {{ $userInitial }}
                                                        </div>
                                                    @endif
                                                </div>
                                                <span aria-hidden="true"
                                                    class="absolute -bottom-0.5 -right-0.5 h-3 w-3 rounded-full bg-[#08BDB5] ring-2 ring-[#EFF5F5]"></span>
                                            </div>

                                            <div class="flex min-w-0 flex-1 flex-col justify-center gap-1">
                                                <span
                                                    class="block truncate text-sm font-bold leading-tight text-[#182B30]">
                                                    {{ $userName }}
                                                </span>
                                                <span
                                                    class="inline-flex w-fit items-center rounded-full border border-[#C3E6E2] bg-white/90 px-2 py-0.5 text-[9.5px] font-bold uppercase leading-none tracking-[0.08em] text-[#087F83]">
                                                    {{ $hasStore ? 'Penjual Gradexia' : 'Mahasiswa Gradexia' }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Account Navigation --}}
                                    <div class="space-y-0.5 p-2">

                                        {{-- Dashboard --}}
                                        <a href="{{ route('account.dashboard') }}"
                                            class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13.5px] outline-none transition-colors duration-200 focus-visible:ring-2 focus-visible:ring-[#087F83]/30 {{ $isDashboard ? 'bg-[#E8F8F6] font-semibold text-[#043F42]' : 'font-medium text-[#52666A] hover:bg-[#F4F7F7] hover:text-[#043F42]' }}">
                                            <svg class="h-[17px] w-[17px] shrink-0 {{ $isDashboard ? 'text-[#087F83]' : 'text-[#839599]' }}"
                                                aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.85" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <rect width="7" height="7" x="3" y="3" rx="1.5" />
                                                <rect width="7" height="7" x="14" y="3" rx="1.5" />
                                                <rect width="7" height="7" x="14" y="14" rx="1.5" />
                                                <rect width="7" height="7" x="3" y="14" rx="1.5" />
                                            </svg>
                                            <span>Dashboard</span>
                                        </a>

                                        {{-- Notifications --}}
                                        <a href="{{ route('account.notifications.index') }}"
                                            class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-[13.5px] outline-none transition-colors duration-200 focus-visible:ring-2 focus-visible:ring-[#087F83]/30 {{ $isNotifications ? 'bg-[#E8F8F6] font-semibold text-[#043F42]' : 'font-medium text-[#52666A] hover:bg-[#F4F7F7] hover:text-[#043F42]' }}">
                                            <span class="flex items-center gap-3">
                                                <svg class="h-[17px] w-[17px] shrink-0 {{ $isNotifications ? 'text-[#087F83]' : 'text-[#839599]' }}"
                                                    aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="1.85" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
                                                    <path d="M10 21h4" />
                                                </svg>
                                                <span>Notifikasi</span>
                                            </span>

                                            <span id="notification-profile-badge"
                                                class="{{ $unreadNotificationsCount > 0 ? 'flex' : 'hidden' }} items-center justify-center rounded-full border border-[#F3C6C6] bg-[#FDF1F1] px-2 py-0.5 text-[10.5px] font-bold leading-none tabular-nums text-[#C94545]">
                                                {{ $unreadNotificationsCount > 99 ? '99+' : $unreadNotificationsCount }}
                                            </span>
                                        </a>

                                    </div>

                                    {{-- Settings & Logout --}}
                                    <div class="space-y-0.5 border-t border-[#EDF1F1] p-2">

                                        {{-- Pengaturan --}}
                                        <a href="{{ route('account.profile.edit') }}"
                                            class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13.5px] outline-none transition-colors duration-200 focus-visible:ring-2 focus-visible:ring-[#087F83]/30 {{ $isSettingsPage ? 'bg-[#E8F8F6] font-semibold text-[#043F42]' : 'font-medium text-[#52666A] hover:bg-[#F4F7F7] hover:text-[#043F42]' }}">
                                            <svg class="h-[17px] w-[17px] shrink-0 {{ $isSettingsPage ? 'text-[#087F83]' : 'text-[#839599]' }}"
                                                aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.85" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <circle cx="12" cy="12" r="3" />
                                                <path
                                                    d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z" />
                                            </svg>
                                            <span>Pengaturan</span>
                                        </a>

                                        {{-- Logout --}}
                                        <form action="{{ route('logout') }}" method="POST" data-gx-logout-form>
                                            @csrf

                                            <button type="submit" data-gx-logout-btn
                                                class="flex w-full cursor-pointer items-center gap-3 rounded-xl px-3.5 py-2.5 text-left text-[13.5px] font-semibold text-[#C94545] outline-none transition-colors duration-200 hover:bg-[#FDF1F1] focus-visible:ring-2 focus-visible:ring-[#DC5555]/30 disabled:cursor-not-allowed disabled:opacity-70">
                                                <svg class="h-[17px] w-[17px] shrink-0" aria-hidden="true"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="1.85" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                                    <polyline points="16 17 21 12 16 7" />
                                                    <line x1="21" x2="9" y1="12"
                                                        y2="12" />
                                                </svg>
                                                <span>Keluar dari akun</span>
                                            </button>
                                        </form>

                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </header>

            {{-- CONTENT --}}
            <main id="student-main-content" tabindex="-1" class="min-w-0 flex-1 outline-none">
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
                        Student Marketplace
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
    {{-- SIDEBAR, DROPDOWN, NOTIFICATION & SCROLL REVEAL SCRIPTS          --}}
    {{-- ================================================================ --}}
    <script>
        (function() {
            const supportsHover = window.matchMedia('(hover: hover) and (pointer: fine)');
            const prefersReduced = window.matchMedia &&
                window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            const sidebar = document.getElementById('student-sidebar');
            const sidebarBackdrop = document.getElementById('student-sidebar-backdrop');
            const sidebarOpen = document.getElementById('student-sidebar-open');
            const sidebarClose = document.getElementById('student-sidebar-close');
            const topbar = document.getElementById('student-topbar');
            const progressBar = document.getElementById('student-scroll-progress');
            const mainEl = document.getElementById('student-main-content');

            // --------------------------------------------------------------
            // 1. Mobile Sidebar Drawer (fade backdrop + slide GPU)
            // --------------------------------------------------------------
            let drawerOpen = false;

            function setSidebar(open, restoreFocus = false) {
                if (!sidebar || !sidebarBackdrop) return;
                const isMobile = window.innerWidth < 1024;
                const shouldOpen = Boolean(open && isMobile);
                const wasOpen = drawerOpen;
                drawerOpen = shouldOpen;

                sidebar.classList.toggle('is-open', shouldOpen);
                sidebarBackdrop.classList.toggle('is-open', shouldOpen);
                sidebarOpen?.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
                document.body.style.overflow = shouldOpen ? 'hidden' : '';

                if (shouldOpen && !wasOpen) {
                    setTimeout(() => sidebarClose?.focus(), 60);
                } else if (wasOpen && !shouldOpen && restoreFocus) {
                    sidebarOpen?.focus();
                }
            }

            sidebarOpen?.addEventListener('click', () => setSidebar(true));
            sidebarClose?.addEventListener('click', () => setSidebar(false, true));
            sidebarBackdrop?.addEventListener('click', () => setSidebar(false, true));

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
                topbar?.classList.toggle('is-scrolled', y > 16);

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
                            '<svg class="gx-spinner h-4 w-4 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none">' +
                            '<circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" class="opacity-25"></circle>' +
                            '<path d="M22 12a10 10 0 0 0-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round"></path>' +
                            '</svg><span>Keluar...</span>';
                    }
                });
            });

            // --------------------------------------------------------------
            // 4. Profile Dropdown
            // --------------------------------------------------------------
            const profileWrapper = document.getElementById('profile-wrapper');
            const profileToggle = document.getElementById('profile-toggle');
            const profileDropdown = document.getElementById('profile-dropdown');
            const profileChevron = document.getElementById('profile-chevron');
            let profileCloseTimer = null;

            function openProfileDropdown() {
                if (!profileDropdown || !profileToggle) return;
                clearTimeout(profileCloseTimer);
                profileDropdown.classList.add('is-open');
                profileToggle.setAttribute('aria-expanded', 'true');
                profileChevron?.classList.add('rotate-180');
            }

            function closeProfileDropdown() {
                if (!profileDropdown || !profileToggle) return;
                clearTimeout(profileCloseTimer);
                profileDropdown.classList.remove('is-open');
                profileToggle.setAttribute('aria-expanded', 'false');
                profileChevron?.classList.remove('rotate-180');
            }

            // --------------------------------------------------------------
            // 5. Notification Dropdown & Polling
            // --------------------------------------------------------------
            const toggle = document.getElementById('notification-toggle');
            const dropdown = document.getElementById('notification-dropdown');
            const wrapper = document.getElementById('notification-wrapper');
            const list = document.getElementById('notification-dropdown-list');
            const countText = document.getElementById('notification-dropdown-count');

            const navbarBadge = document.getElementById('notification-navbar-badge');
            const profileBadge = document.getElementById('notification-profile-badge');

            const pollUrl = @json(route('account.notifications.poll'));
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
            let notifCloseTimer = null;
            let lastUnreadCount = {{ (int) $unreadNotificationsCount }};

            function updateBadge(element, count, shouldPop) {
                if (!element) return;
                element.textContent = count > 99 ? '99+' : String(count);
                element.classList.toggle('hidden', count === 0);
                element.classList.toggle('flex', count > 0);
                if (shouldPop && count > 0 && !prefersReduced) {
                    element.classList.remove('gx-badge-pop');
                    void element.offsetWidth;
                    element.classList.add('gx-badge-pop');
                }
            }

            function createElement(tag, className, text) {
                const element = document.createElement(tag);
                element.className = className;
                element.textContent = text;
                return element;
            }

            function openNotificationDropdown() {
                if (!dropdown || !toggle) return;
                clearTimeout(notifCloseTimer);
                dropdown.classList.add('is-open');
                toggle.setAttribute('aria-expanded', 'true');
                fetchNotifications();
            }

            function closeNotificationDropdown() {
                if (!dropdown || !toggle) return;
                clearTimeout(notifCloseTimer);
                dropdown.classList.remove('is-open');
                toggle.setAttribute('aria-expanded', 'false');
            }

            function renderNotifications(notifications) {
                if (!list) return;
                list.replaceChildren();

                if (!notifications.length) {
                    list.appendChild(
                        createElement(
                            'div',
                            'px-5 py-10 text-center text-xs font-medium text-[#7D9195]',
                            'Belum ada notifikasi.'
                        )
                    );
                    return;
                }

                notifications.forEach(function(notification) {
                    const item = document.createElement('div');
                    item.className =
                        'px-5 py-3.5 transition-colors duration-200 ' +
                        (notification.is_unread ?
                            'bg-[#EDF8F6]/70 hover:bg-[#E8F8F6]' :
                            'bg-white hover:bg-[#F5F8F8]');

                    const titleRow = document.createElement('div');
                    titleRow.className = 'flex items-start justify-between gap-2';

                    const title = createElement(
                        'span',
                        'block text-[13px] font-bold leading-snug text-[#182B30]',
                        notification.title
                    );
                    titleRow.appendChild(title);

                    if (notification.is_unread) {
                        const badge = document.createElement('span');
                        badge.className =
                            'inline-flex shrink-0 items-center gap-1 rounded-full border border-[#C3E6E2] bg-white px-2 py-0.5 text-[9.5px] font-bold uppercase tracking-[0.06em] leading-none text-[#087F83]';
                        const dot = document.createElement('span');
                        dot.className = 'h-1.5 w-1.5 rounded-full bg-[#08BDB5]';
                        dot.setAttribute('aria-hidden', 'true');
                        badge.append(dot, document.createTextNode('BARU'));
                        titleRow.appendChild(badge);
                    }

                    const message = createElement(
                        'span',
                        'mt-1 block text-xs leading-relaxed text-[#52666A]',
                        notification.message
                    );

                    const footerRow = document.createElement('div');
                    footerRow.className = 'mt-2.5 flex items-center justify-between gap-2';

                    const date = createElement(
                        'span',
                        'text-[11px] font-medium tabular-nums text-[#839599]',
                        notification.created_at
                    );

                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = notification.read_url;

                    const csrf = document.createElement('input');
                    csrf.type = 'hidden';
                    csrf.name = '_token';
                    csrf.value = csrfToken;

                    const button = document.createElement('button');
                    button.type = 'submit';
                    button.className =
                        'cursor-pointer text-xs font-semibold text-[#087F83] transition-colors duration-200 hover:text-[#043F42]';
                    button.textContent = 'Lihat detail \u2192';

                    form.append(csrf, button);
                    footerRow.append(date, form);
                    item.append(titleRow, message, footerRow);
                    list.appendChild(item);
                });
            }

            async function fetchNotifications() {
                try {
                    const response = await fetch(pollUrl, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        credentials: 'same-origin'
                    });

                    if (!response.ok) return;

                    const result = await response.json();
                    const count = Number(result.unread_count) || 0;
                    const shouldPop = count > lastUnreadCount;
                    lastUnreadCount = count;

                    updateBadge(navbarBadge, count, shouldPop);
                    updateBadge(profileBadge, count, shouldPop);

                    if (countText) {
                        countText.textContent = count > 0 ?
                            `${count} notifikasi belum dibaca` :
                            'Tidak ada notifikasi baru';
                    }

                    renderNotifications(result.notifications || []);
                } catch (error) {
                    console.error('Gagal memuat notifikasi:', error);
                }
            }

            if (profileWrapper && profileToggle && profileDropdown) {
                profileWrapper.addEventListener('mouseenter', function() {
                    if (supportsHover.matches) {
                        closeNotificationDropdown();
                        openProfileDropdown();
                    }
                });

                profileWrapper.addEventListener('mouseleave', function() {
                    if (supportsHover.matches) {
                        clearTimeout(profileCloseTimer);
                        profileCloseTimer = setTimeout(closeProfileDropdown, 90);
                    }
                });

                profileToggle.addEventListener('click', function(event) {
                    const isKeyboard = event.detail === 0;
                    if (supportsHover.matches && !isKeyboard) {
                        event.preventDefault();
                        return;
                    }

                    event.stopPropagation();
                    closeNotificationDropdown();

                    if (profileDropdown.classList.contains('is-open')) {
                        closeProfileDropdown();
                    } else {
                        openProfileDropdown();
                    }
                });

                profileDropdown.querySelectorAll('a').forEach(function(link) {
                    link.addEventListener('click', closeProfileDropdown);
                });
            }

            if (toggle && dropdown && wrapper && list) {
                wrapper.addEventListener('mouseenter', function() {
                    if (supportsHover.matches) {
                        closeProfileDropdown();
                        openNotificationDropdown();
                    }
                });

                wrapper.addEventListener('mouseleave', function() {
                    if (supportsHover.matches) {
                        clearTimeout(notifCloseTimer);
                        notifCloseTimer = setTimeout(closeNotificationDropdown, 90);
                    }
                });

                toggle.addEventListener('click', function(event) {
                    const isKeyboard = event.detail === 0;
                    if (supportsHover.matches && !isKeyboard) {
                        event.preventDefault();
                        return;
                    }

                    event.stopPropagation();
                    closeProfileDropdown();

                    if (dropdown.classList.contains('is-open')) {
                        closeNotificationDropdown();
                    } else {
                        openNotificationDropdown();
                    }
                });

                fetchNotifications();

                setInterval(function() {
                    if (!document.hidden) {
                        fetchNotifications();
                    }
                }, 10000);

                document.addEventListener('visibilitychange', function() {
                    if (!document.hidden) {
                        fetchNotifications();
                    }
                });
            }

            document.addEventListener('click', function(event) {
                if (wrapper && !wrapper.contains(event.target)) {
                    closeNotificationDropdown();
                }

                if (profileWrapper && !profileWrapper.contains(event.target)) {
                    closeProfileDropdown();
                }
            });

            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    closeNotificationDropdown();
                    closeProfileDropdown();
                    if (drawerOpen) {
                        setSidebar(false, true);
                    }
                }
            });

            if (typeof supportsHover.addEventListener === 'function') {
                supportsHover.addEventListener('change', function() {
                    closeNotificationDropdown();
                    closeProfileDropdown();
                });
            }

            // --------------------------------------------------------------
            // 6. Universal Smooth Scroll Slide-In Reveal Engine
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
