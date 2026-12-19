<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('img/Logo_aja.png') }}">

    <title>@yield('title', 'Gradexia — Marketplace Mahasiswa Politeknik Caltex Riau')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --gx-nav-h: 54px;
            --gx-nav-ease: cubic-bezier(0.45, 0, 0.2, 1);
            --gx-soft-out: cubic-bezier(0.22, 1, 0.36, 1);
            --gx-slide-ease: cubic-bezier(0.16, 1, 0.3, 1);
        }

        @media (min-width: 640px) {
            :root {
                --gx-nav-h: 60px;
            }
        }

        /* overflow-x: clip mencegah scrollbar horizontal saat slide kiri/kanan TANPA merusak position: sticky */
        html,
        body {
            overflow-x: clip;
        }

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

        /* Popover & dropdown + invisible bridge 16px agar mouse tidak putus saat ke dropdown */
        .gx-pop {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: translate3d(0, -8px, 0) scale(0.975);
            transition:
                opacity 0.22s ease,
                transform 0.28s var(--gx-soft-out),
                visibility 0.22s;
        }

        .gx-pop.is-open {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            transform: translate3d(0, 0, 0) scale(1);
        }

        .gx-pop::before {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            top: -16px;
            height: 16px;
        }

        /* Wrapper sticky tinggi tetap agar konten halaman tidak bergeser saat kapsul mengecil */
        #gx-navbar-shell {
            --gx-pad-x: 24px;
            --gx-nav-open-w: min(1140px, calc(100% - var(--gx-pad-x)));
            height: calc(var(--gx-nav-h) + 16px);
        }

        @media (min-width: 640px) {
            #gx-navbar-shell {
                --gx-pad-x: 48px;
            }
        }

        @media (min-width: 1024px) {
            #gx-navbar-shell {
                --gx-pad-x: 64px;
            }
        }

        /* Kapsul utama: center pakai translate3d, lebar mulus tanpa lonjakan awal */
        #gx-navbar {
            position: absolute;
            top: 12px;
            left: 50%;
            transform: translate3d(-50%, 0, 0);
            height: var(--gx-nav-h);
            width: var(--gx-nav-open-w);
            border-radius: 9999px;
            transition: width 0.62s var(--gx-nav-ease);
        }

        #gx-navbar.is-collapsed {
            width: var(--gx-nav-h);
            transition: width 0.58s var(--gx-nav-ease);
        }

        /* Shadow di layer terpisah: hanya mengubah opacity supaya tetap ringan */
        #gx-navbar-shadow {
            position: absolute;
            inset: 0;
            border-radius: 9999px;
            pointer-events: none;
            box-shadow:
                0 14px 32px -12px rgba(4, 63, 66, 0.24),
                0 4px 12px -4px rgba(4, 63, 66, 0.10);
            opacity: 0.7;
            transition: opacity 0.45s ease;
        }

        #gx-navbar.is-scrolled #gx-navbar-shadow,
        #gx-navbar.is-collapsed #gx-navbar-shadow,
        #gx-navbar:hover #gx-navbar-shadow {
            opacity: 1;
        }

        /* Permukaan kaca & pemotong isi kapsul */
        #gx-navbar-clip {
            position: absolute;
            inset: 0;
            overflow: hidden;
            border-radius: 9999px;
            background-color: rgba(255, 255, 255, 0.93);
            backdrop-filter: blur(10px) saturate(135%);
            -webkit-backdrop-filter: blur(10px) saturate(135%);
            border: 1px solid rgba(211, 224, 224, 0.95);
            transition:
                border-color 0.45s ease,
                background-color 0.45s ease;
        }

        #gx-navbar.is-scrolled #gx-navbar-clip {
            background-color: rgba(255, 255, 255, 0.96);
            border-color: #CBDADA;
        }

        #gx-navbar.is-collapsed #gx-navbar-clip {
            background-color: rgba(255, 255, 255, 0.97);
            border-color: rgba(8, 127, 131, 0.28);
        }

        #gx-navbar:hover #gx-navbar-clip {
            border-color: rgba(8, 127, 131, 0.36);
        }

        /* Layer dropdown terpisah dengan lebar tetap supaya posisi menu tidak ikut bergeser */
        #gx-nav-popovers {
            position: absolute;
            top: 12px;
            left: 50%;
            transform: translate3d(-50%, 0, 0);
            height: var(--gx-nav-h);
            width: var(--gx-nav-open-w);
            pointer-events: none;
            z-index: 50;
        }

        /* Isi kapsul tetap rigid di tengah, fade & scale selaras dengan laju lebar kapsul */
        #gx-navbar-content {
            position: absolute;
            left: 50%;
            top: 0;
            height: 100%;
            width: var(--gx-nav-content-w, 100%);
            opacity: 1;
            transform: translate3d(-50%, 0, 0) scale(1);
            will-change: opacity, transform;
            transition:
                opacity 0.42s var(--gx-soft-out) 0.14s,
                transform 0.52s var(--gx-nav-ease) 0.06s;
        }

        #gx-navbar.is-collapsed #gx-navbar-content {
            opacity: 0;
            pointer-events: none;
            transform: translate3d(-50%, 0, 0) scale(0.95);
            transition:
                opacity 0.28s cubic-bezier(0.4, 0, 0.2, 1) 0s,
                transform 0.42s var(--gx-nav-ease) 0s;
        }

        /* Ikon bulat saat kapsul tertutup */
        #gx-navbar-orb {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            pointer-events: none;
            transform: scale(0.68) rotate(-14deg);
            will-change: opacity, transform;
            transition:
                opacity 0.22s cubic-bezier(0.4, 0, 0.2, 1) 0s,
                transform 0.34s var(--gx-nav-ease) 0s;
        }

        #gx-navbar.is-collapsed #gx-navbar-orb {
            opacity: 1;
            pointer-events: auto;
            transform: scale(1) rotate(0deg);
            transition:
                opacity 0.36s var(--gx-soft-out) 0.20s,
                transform 0.48s var(--gx-soft-out) 0.16s;
        }

        /* Indikator unread pada sudut orb (mengikuti sudut kanan atas saat kapsul mengecil) */
        #gx-orb-badge {
            opacity: 0;
            transform: scale(0.45);
            transition:
                opacity 0.18s ease 0s,
                transform 0.22s ease 0s;
        }

        #gx-navbar.is-collapsed #gx-orb-badge {
            opacity: 1;
            transform: scale(1);
            transition:
                opacity 0.28s ease 0.30s,
                transform 0.36s var(--gx-soft-out) 0.28s;
        }

        /* ============================================================== */
        /* SCROLL SLIDE-IN REVEAL                                         */
        /* ============================================================== */
        .gx-r:not(.gx-settled) {
            opacity: 0;
            transform: translate3d(0, 42px, 0) scale(0.985);
            will-change: opacity, transform;
            transition-property: opacity, transform !important;
            transition-duration: 0.78s, 0.90s !important;
            transition-timing-function: var(--gx-soft-out), var(--gx-slide-ease) !important;
        }

        .gx-r.gx-r-left:not(.gx-settled) {
            transform: translate3d(-44px, 0, 0);
        }

        .gx-r.gx-r-right:not(.gx-settled) {
            transform: translate3d(44px, 0, 0);
        }

        .gx-r.gx-r-scale:not(.gx-settled) {
            transform: translate3d(0, 26px, 0) scale(0.95);
        }

        /* Diletakkan setelah modifier arah supaya specificity sama -> menang saat .gx-in aktif */
        .gx-r.gx-in:not(.gx-settled) {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        /* Saat di-reset di luar layar bawah agar animasi tidak terlihat berkedip */
        .gx-r.gx-reset:not(.gx-settled) {
            transition: none !important;
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto !important;
            }

            .gx-pop,
            #gx-navbar,
            #gx-navbar-shadow,
            #gx-navbar-clip,
            #gx-navbar-content,
            #gx-navbar-orb,
            #gx-orb-badge {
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
    $isAuth = (bool) $user;
    $userName = trim((string) ($user?->name ?? ''));
    $userInitial = $isAuth && $userName !== '' ? mb_strtoupper(mb_substr($userName, 0, 1)) : 'U';
    $hasStore = $isAuth ? $user->store()->exists() : false;
    $isAdmin = $isAuth ? $user->isAdmin() : false;

    $avatarPath = $user?->studentProfile?->avatar_path;
    $avatarUrl = filled($avatarPath) ? asset('storage/' . $avatarPath) : null;

    $cartCount = 0;
    $unreadNotificationsCount = 0;
    $unreadChatCount = 0;

    if ($isAuth) {
        $cartCount = (int) ($user->cart?->items()->sum('quantity') ?? 0);
        $unreadNotificationsCount = (int) $user->unreadNotifications()->count();
        $unreadChatCount = (int) \App\Models\Message::whereNull('read_at')
            ->where('sender_id', '!=', $user->id)
            ->whereHas('conversation', function ($q) use ($user) {
                $q->where('buyer_id', $user->id)->orWhere('seller_id', $user->id);
            })
            ->count();
    }

    $gxTotalUnread = $cartCount + $unreadNotificationsCount + $unreadChatCount;

    $navCategories = \App\Models\Category::where('is_active', true)->orderBy('name')->take(6)->get();

    // Pengaman jika query string dikirim dalam bentuk array (?type[]=...)
    $gxCurrentType = is_string(request('type')) ? request('type') : '';
    $gxCurrentCategory = is_scalar(request('category')) ? (string) request('category') : '';
    $gxSearchValue = is_string(request('search')) ? request('search') : '';

    $gxIsHome = request()->routeIs('home');
    $gxIsAllProducts = request()->routeIs('marketplace.index') && $gxCurrentType === '' && $gxCurrentCategory === '';
    $gxIsCatActive = $gxCurrentCategory !== '';

    $gxClearSearchUrl = route(
        'marketplace.index',
        array_filter(request()->except(['search', 'page']), fn($v) => filled($v)),
    );

    $gxRoleLabel = $isAdmin ? 'Admin' : ($hasStore ? 'Penjual' : 'Mahasiswa');
    $gxRoleBadgeClass = $isAdmin
        ? 'bg-[#E8F8F6] text-[#087F83]'
        : ($hasStore
            ? 'bg-[#EFF5F5] text-[#043F42]'
            : 'bg-[#F3F6F6] text-[#52666A]');

    $gxNavLink =
        'relative inline-flex h-9 shrink-0 items-center whitespace-nowrap rounded-full px-3.5 text-[13px] transition-colors outline-none focus-visible:ring-2 focus-visible:ring-[#087F83]/30 xl:text-[13.5px]';
    $gxNavActive = 'bg-[#E8F8F6] font-semibold text-[#043F42]';
    $gxNavIdle = 'font-medium text-[#52666A] hover:bg-[#F3F7F7] hover:text-[#043F42]';

    $isDashboardActive = request()->routeIs('account.dashboard');
    $isOrdersActive = request()->routeIs('account.orders.*');
    $isWishlistActive = request()->routeIs('account.wishlist.*');
    $isChatActive = request()->routeIs('account.chat.*');
    $isCartActive = request()->routeIs('account.cart.*');
    $isStoreActive = request()->routeIs('account.store.*');
    $isProfileActive = request()->routeIs('account.profile.*');
@endphp

<body id="top"
    class="flex min-h-screen flex-col bg-white font-sans text-[#182B30] antialiased selection:bg-[#E0F5F3] selection:text-[#043F42]">

    {{-- Skip to Content Link (Aksesibilitas Keyboard) --}}
    <a href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded-lg focus:bg-[#043F42] focus:px-4 focus:py-2 focus:text-xs focus:font-bold focus:text-white focus:shadow-lg focus:outline-none">
        Lewati ke konten utama
    </a>

    {{-- ================================================================ --}}
    {{-- TOP ANNOUNCEMENT BAR --}}
    {{-- ================================================================ --}}
    <div class="bg-[#043F42] text-[11px] font-medium tracking-[0.01em] text-[#D7E7E6]">
        <div class="mx-auto flex h-8 max-w-7xl items-center justify-center gap-3 px-4 text-center sm:px-6 lg:px-8">
            <span class="truncate">Platform Penjualan Kebutuhan Mahasiswa</span>
            <span class="hidden h-3 w-px shrink-0 bg-white/20 sm:block" aria-hidden="true"></span>
            <span class="hidden sm:inline">Serah Terima Aman COD Kampus</span>
            <span class="hidden h-3 w-px shrink-0 bg-white/20 md:block" aria-hidden="true"></span>
            <span class="hidden md:inline">Identitas Mahasiswa Terverifikasi</span>
        </div>
    </div>

    {{-- ================================================================ --}}
    {{-- FLOATING MORPHING CAPSULE NAVBAR --}}
    {{-- ================================================================ --}}
    <div id="gx-navbar-shell" class="pointer-events-none sticky top-0 z-40 w-full px-3 sm:px-6 lg:px-8">
        <header id="gx-navbar" class="pointer-events-auto">
            {{-- Layer shadow konstan --}}
            <div id="gx-navbar-shadow" aria-hidden="true"></div>

            {{-- Layer kaca & clip isi kapsul --}}
            <div id="gx-navbar-clip">
                {{-- Konten penuh kapsul --}}
                <div id="gx-navbar-content"
                    class="flex items-center justify-between gap-1.5 px-2.5 sm:gap-3 sm:px-3.5 lg:px-4">

                    {{-- Left: Mobile Menu Toggle + Logo --}}
                    <div class="flex shrink-0 items-center gap-1 sm:gap-2">
                        <button type="button" id="gx-mobile-menu-toggle" aria-label="Buka menu navigasi"
                            aria-expanded="false" aria-controls="gx-mobile-menu"
                            class="inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-full text-[#2E4348] outline-none transition hover:bg-[#F3F6F6] focus-visible:ring-2 focus-visible:ring-[#087F83]/30 sm:h-9 sm:w-9 lg:hidden">
                            <svg data-icon-open class="h-[18px] w-[18px]" aria-hidden="true" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
                                stroke-linejoin="round">
                                <line x1="4" x2="20" y1="7" y2="7" />
                                <line x1="4" x2="20" y1="12" y2="12" />
                                <line x1="4" x2="20" y1="17" y2="17" />
                            </svg>
                            <svg data-icon-close class="hidden h-[18px] w-[18px]" aria-hidden="true" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M18 6 6 18" />
                                <path d="m6 6 12 12" />
                            </svg>
                        </button>

                        <a href="{{ route('home') }}" aria-label="Gradexia — Beranda"
                            class="flex shrink-0 items-center rounded-full px-1 py-1 outline-none focus-visible:ring-2 focus-visible:ring-[#087F83]/30 sm:px-2">
                            <img src="{{ asset('img/Logo.png') }}" alt="Gradexia"
                                class="h-6 w-auto max-w-[80px] object-contain sm:h-7 sm:max-w-[122px] xl:max-w-[132px]">
                        </a>
                    </div>

                    {{-- Center: Desktop Text Navigation (>= lg) --}}
                    <nav aria-label="Navigasi utama" class="hidden items-center gap-1 lg:flex xl:gap-1.5">
                        <a href="{{ route('home') }}" @if ($gxIsHome) aria-current="page" @endif
                            class="{{ $gxNavLink }} {{ $gxIsHome ? $gxNavActive : $gxNavIdle }}">
                            Beranda
                        </a>

                        @if ($navCategories->isNotEmpty())
                            <div id="gx-cat-wrapper" class="relative shrink-0">
                                <button type="button" id="gx-cat-toggle" aria-expanded="false" aria-haspopup="menu"
                                    aria-controls="gx-cat-dropdown"
                                    class="{{ $gxNavLink }} cursor-pointer gap-1 {{ $gxIsCatActive ? $gxNavActive : $gxNavIdle }}">
                                    <span>Kategori</span>
                                    <svg data-chevron
                                        class="h-3.5 w-3.5 text-[#839599] transition-transform duration-200"
                                        aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m6 9 6 6 6-6" />
                                    </svg>
                                </button>
                            </div>
                        @endif
                    </nav>

                    {{-- Right: Search + Actions --}}
                    <div class="flex shrink-0 items-center gap-0.5 sm:gap-1">

                        {{-- Search Input (Desktop >= lg) --}}
                        <form action="{{ route('marketplace.index') }}" method="GET" data-gx-clean-search
                            class="mr-1 hidden w-36 items-center lg:flex xl:mr-1.5 xl:w-56">
                            @if ($gxCurrentType !== '')
                                <input type="hidden" name="type" value="{{ $gxCurrentType }}">
                            @endif
                            @if ($gxCurrentCategory !== '')
                                <input type="hidden" name="category" value="{{ $gxCurrentCategory }}">
                            @endif

                            <div
                                class="relative flex h-9 w-full items-center rounded-full border border-[#E2EAEA] bg-[#F4F7F7] pl-3 pr-1.5 transition focus-within:border-[#087F83] focus-within:bg-white focus-within:ring-2 focus-within:ring-[#087F83]/[0.12] xl:pl-3.5">
                                <svg class="h-3.5 w-3.5 shrink-0 text-[#7C8F93]" aria-hidden="true"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="8" />
                                    <path d="m21 21-4.3-4.3" />
                                </svg>
                                <input type="search" name="search" value="{{ $gxSearchValue }}"
                                    placeholder="Cari produk..." aria-label="Cari produk" data-gx-search-input
                                    class="ml-2 h-full w-full min-w-0 bg-transparent text-[13px] text-[#182B30] placeholder:text-[#839599] outline-none">
                                @if ($gxSearchValue !== '')
                                    <a href="{{ $gxClearSearchUrl }}" aria-label="Hapus kata kunci"
                                        class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full text-[#839599] transition hover:bg-[#E2EAEA] hover:text-[#182B30]">
                                        <svg class="h-3 w-3" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M18 6 6 18" />
                                            <path d="m6 6 12 12" />
                                        </svg>
                                    </a>
                                @endif
                            </div>
                        </form>

                        {{-- Search Toggle Button (Mobile & Tablet < lg) --}} <button type="button" id="gx-mobile-search-toggle"
                            aria-label="Buka pencarian" aria-expanded="false" aria-controls="gx-mobile-search-panel"
                            class="relative inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-full outline-none transition focus-visible:ring-2 focus-visible:ring-[#087F83]/30 sm:h-9 sm:w-9 lg:hidden {{ $gxSearchValue !== '' ? 'bg-[#E8F8F6] text-[#087F83]' : 'text-[#2E4348] hover:bg-[#F3F6F6] hover:text-[#087F83]' }}">
                            <svg class="h-[17px] w-[17px] sm:h-[18px] sm:w-[18px]" aria-hidden="true"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8" />
                                <path d="m21 21-4.3-4.3" />
                            </svg>
                            @if ($gxSearchValue !== '')
                                <span class="absolute right-1.5 top-1.5 h-1.5 w-1.5 rounded-full bg-[#087F83]"></span>
                            @endif
                        </button>

                        @auth
                            {{-- Chat --}}
                            <a href="{{ route('account.chat.index') }}" title="Pesan"
                                aria-label="Pesan{{ $unreadChatCount > 0 ? ', ' . $unreadChatCount . ' belum dibaca' : '' }}"
                                @if ($isChatActive) aria-current="page" @endif
                                class="relative inline-flex h-8 w-8 items-center justify-center rounded-full outline-none transition focus-visible:ring-2 focus-visible:ring-[#087F83]/30 sm:h-9 sm:w-9 {{ $isChatActive ? 'bg-[#E8F8F6] text-[#087F83]' : 'text-[#2E4348] hover:bg-[#F3F6F6] hover:text-[#087F83]' }}">
                                <svg class="h-[17px] w-[17px] sm:h-[19px] sm:w-[19px]" aria-hidden="true"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                                </svg>
                                @if ($unreadChatCount > 0)
                                    <span
                                        class="absolute right-0 top-0 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-[#087F83] px-1 text-[9px] font-bold leading-none tabular-nums text-white ring-2 ring-white sm:right-0.5 sm:top-0.5">
                                        {{ $unreadChatCount > 99 ? '99+' : $unreadChatCount }}
                                    </span>
                                @endif
                            </a>

                            {{-- Cart --}}
                            <a href="{{ route('account.cart.index') }}" title="Keranjang"
                                aria-label="Keranjang{{ $cartCount > 0 ? ', ' . $cartCount . ' item' : '' }}"
                                @if ($isCartActive) aria-current="page" @endif
                                class="relative inline-flex h-8 w-8 items-center justify-center rounded-full outline-none transition focus-visible:ring-2 focus-visible:ring-[#087F83]/30 sm:h-9 sm:w-9 {{ $isCartActive ? 'bg-[#E8F8F6] text-[#087F83]' : 'text-[#2E4348] hover:bg-[#F3F6F6] hover:text-[#087F83]' }}">
                                <svg class="h-[17px] w-[17px] sm:h-[19px] sm:w-[19px]" aria-hidden="true"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="8" cy="21" r="1" />
                                    <circle cx="19" cy="21" r="1" />
                                    <path
                                        d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                                </svg>
                                @if ($cartCount > 0)
                                    <span
                                        class="absolute right-0 top-0 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-[#DC5555] px-1 text-[9px] font-bold leading-none tabular-nums text-white ring-2 ring-white sm:right-0.5 sm:top-0.5">
                                        {{ $cartCount > 99 ? '99+' : $cartCount }}
                                    </span>
                                @endif
                            </a>

                            {{-- Notifications Trigger --}}
                            <div class="relative" id="mp-notif-wrapper">
                                <button type="button" id="mp-notif-toggle" aria-label="Notifikasi"
                                    aria-expanded="false" aria-haspopup="true" aria-controls="mp-notif-dropdown"
                                    class="relative inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-full text-[#2E4348] outline-none transition hover:bg-[#F3F6F6] hover:text-[#087F83] focus-visible:ring-2 focus-visible:ring-[#087F83]/30 sm:h-9 sm:w-9">
                                    <svg class="h-[17px] w-[17px] sm:h-[19px] sm:w-[19px]" aria-hidden="true"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
                                        <path d="M10 21h4" />
                                    </svg>
                                    <span id="mp-notif-badge"
                                        class="{{ $unreadNotificationsCount > 0 ? 'flex' : 'hidden' }} absolute right-0 top-0 h-4 min-w-[16px] items-center justify-center rounded-full bg-[#DC5555] px-1 text-[9px] font-bold leading-none tabular-nums text-white ring-2 ring-white sm:right-0.5 sm:top-0.5">
                                        {{ $unreadNotificationsCount > 99 ? '99+' : $unreadNotificationsCount }}
                                    </span>
                                </button>
                            </div>

                            <span class="mx-1 hidden h-5 w-px bg-[#E5ECEC] sm:block" aria-hidden="true"></span>

                            {{-- User Trigger --}}
                            <div class="relative" id="mp-profile-wrapper">
                                <button type="button" id="mp-profile-toggle" aria-label="Menu akun"
                                    aria-expanded="false" aria-haspopup="menu" aria-controls="mp-profile-dropdown"
                                    class="flex cursor-pointer items-center gap-2 rounded-full border border-[#E2EAEA] bg-white p-0.5 outline-none transition hover:border-[#BFD4D4] focus-visible:ring-2 focus-visible:ring-[#087F83]/30 sm:pr-2.5">
                                    <div
                                        class="h-7 w-7 shrink-0 overflow-hidden rounded-full bg-[#043F42] text-white sm:h-8 sm:w-8">
                                        @if ($avatarUrl)
                                            <img src="{{ $avatarUrl }}" alt="{{ $userName }}"
                                                class="h-full w-full object-cover">
                                        @else
                                            <div class="flex h-full w-full items-center justify-center text-xs font-bold">
                                                {{ $userInitial }}
                                            </div>
                                        @endif
                                    </div>
                                    <span
                                        class="hidden max-w-[92px] truncate text-xs font-semibold text-[#182B30] xl:block">
                                        {{ $userName }}
                                    </span>
                                    <svg data-chevron
                                        class="hidden h-3.5 w-3.5 text-[#7D9195] transition-transform duration-200 sm:block"
                                        aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m6 9 6 6 6-6" />
                                    </svg>
                                </button>
                            </div>
                        @else
                            {{-- Guest Auth --}}
                            <a href="{{ route('login') }}"
                                class="inline-flex h-8 shrink-0 items-center justify-center whitespace-nowrap rounded-full px-2.5 text-[12.5px] font-semibold text-[#2E4348] outline-none transition hover:bg-[#F3F6F6] hover:text-[#043F42] focus-visible:ring-2 focus-visible:ring-[#087F83]/30 sm:h-9 sm:px-3.5 sm:text-[13px]">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}"
                                class="inline-flex h-8 shrink-0 items-center justify-center whitespace-nowrap rounded-full bg-[#043F42] px-3 text-[12.5px] font-semibold text-white outline-none transition hover:bg-[#087F83] focus-visible:ring-2 focus-visible:ring-[#087F83]/30 sm:h-9 sm:px-4 sm:text-[13px]">
                                Daftar
                            </a>
                        @endauth
                    </div>
                </div>

                {{-- Tampilan Bulat (Orb) Saat Di-scroll --}}
                <button type="button" id="gx-navbar-orb" aria-label="Buka navigasi Gradexia" aria-hidden="true"
                    tabindex="-1"
                    class="cursor-pointer rounded-full bg-transparent outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#087F83]/45">
                    <img src="{{ asset('img/Logo_aja.png') }}" alt=""
                        class="h-7 w-7 object-contain sm:h-8 sm:w-8">
                </button>
            </div>

            {{-- Titik Indikator Unread pada Sudut Lingkaran --}}
            @auth
                <span id="gx-orb-badge" aria-hidden="true" data-chat-count="{{ $unreadChatCount }}"
                    data-cart-count="{{ $cartCount }}" data-notif-count="{{ $unreadNotificationsCount }}"
                    class="{{ $gxTotalUnread > 0 ? 'flex' : 'hidden' }} pointer-events-none absolute right-0 top-0 z-20 h-3 w-3 rounded-full bg-[#DC5555] ring-2 ring-white">
                </span>
            @endauth
        </header>

        {{-- ============================================================ --}}
        {{-- LAYER DROPDOWN & PANEL (fixed-width, tidak ikut menyusut) --}}
        {{-- ============================================================ --}}
        <div id="gx-nav-popovers">

            {{-- Desktop Kategori Dropdown --}}
            @if ($navCategories->isNotEmpty())
                <div id="gx-cat-dropdown" role="menu" aria-label="Kategori populer"
                    class="gx-pop absolute left-0 top-full z-50 mt-2.5 w-60 origin-top-left rounded-2xl border border-[#DCE5E5] bg-white shadow-xl shadow-[#043F42]/[0.14]">
                    <p
                        class="rounded-t-2xl border-b border-[#F0F4F4] px-3.5 py-2.5 text-[10px] font-bold uppercase tracking-[0.12em] text-[#839599]">
                        Kategori Populer
                    </p>
                    <div class="p-1.5">
                        @foreach ($navCategories as $navCat)
                            @php $isThisCat = $gxCurrentCategory === (string) $navCat->id; @endphp
                            <a href="{{ route('marketplace.index', ['category' => $navCat->id]) }}" role="menuitem"
                                @if ($isThisCat) aria-current="page" @endif
                                class="flex items-center justify-between gap-2 rounded-xl px-3 py-2 text-[13px] transition {{ $isThisCat ? 'bg-[#E8F8F6] font-semibold text-[#087F83]' : 'font-medium text-[#344A4F] hover:bg-[#F4F7F7] hover:text-[#043F42]' }}">
                                <span class="truncate">{{ $navCat->name }}</span>
                                <svg class="h-3.5 w-3.5 shrink-0 text-[#9FB0B3]" aria-hidden="true"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </a>
                        @endforeach
                    </div>
                    <div class="rounded-b-2xl border-t border-[#F0F4F4] bg-[#F8FAFA] p-1.5">
                        <a href="{{ route('marketplace.index') }}" role="menuitem"
                            class="flex items-center justify-between rounded-xl px-3 py-1.5 text-xs font-semibold text-[#087F83] transition hover:bg-[#E8F8F6]">
                            <span>Lihat semua di katalog</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>
            @endif

            @auth
                {{-- Notifications Dropdown --}}
                <div id="mp-notif-dropdown"
                    class="gx-pop absolute inset-x-0 top-full z-50 mt-2.5 origin-top sm:left-auto sm:right-0 sm:w-[360px] sm:origin-top-right">
                    <div
                        class="flex max-h-[min(28rem,calc(100vh-7rem))] flex-col overflow-hidden rounded-2xl border border-[#DCE5E5] bg-white shadow-xl shadow-[#043F42]/[0.14]">
                        <div class="flex shrink-0 items-center justify-between border-b border-[#EDF1F1] px-4 py-3">
                            <div>
                                <p class="text-sm font-bold text-[#182B30]">Notifikasi</p>
                                <p id="mp-notif-count" aria-live="polite" class="text-[11px] text-[#7D9195]">
                                    {{ $unreadNotificationsCount > 0 ? $unreadNotificationsCount . ' belum dibaca' : 'Semua sudah dibaca' }}
                                </p>
                            </div>
                            <a href="{{ route('account.notifications.index') }}"
                                class="text-xs font-semibold text-[#087F83] transition hover:text-[#043F42] hover:underline">
                                Lihat semua
                            </a>
                        </div>
                        <div id="mp-notif-list"
                            class="gx-scroll min-h-0 flex-1 divide-y divide-[#F0F4F4] overflow-y-auto">
                            <div class="space-y-3 p-4">
                                <div class="flex animate-pulse gap-3">
                                    <div class="mt-1 h-2 w-2 shrink-0 rounded-full bg-[#DCE6E6]"></div>
                                    <div class="flex-1 space-y-2">
                                        <div class="h-3 w-2/3 rounded bg-[#E7ECEC]"></div>
                                        <div class="h-2.5 w-full rounded bg-[#F0F4F4]"></div>
                                    </div>
                                </div>
                                <div class="flex animate-pulse gap-3">
                                    <div class="mt-1 h-2 w-2 shrink-0 rounded-full bg-[#DCE6E6]"></div>
                                    <div class="flex-1 space-y-2">
                                        <div class="h-3 w-1/2 rounded bg-[#E7ECEC]"></div>
                                        <div class="h-2.5 w-5/6 rounded bg-[#F0F4F4]"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- User Dropdown --}}
                <div id="mp-profile-dropdown" role="menu" aria-label="Menu akun"
                    class="gx-pop absolute right-0 top-full z-50 mt-2.5 w-64 origin-top-right rounded-2xl border border-[#DCE5E5] bg-white shadow-xl shadow-[#043F42]/[0.14]">
                    <div class="rounded-t-2xl border-b border-[#EDF1F1] bg-[#FAFBFB] px-4 py-3.5">
                        <div class="flex items-center gap-3">
                            <div class="h-9 w-9 shrink-0 overflow-hidden rounded-full bg-[#043F42] text-white">
                                @if ($avatarUrl)
                                    <img src="{{ $avatarUrl }}" alt="{{ $userName }}"
                                        class="h-full w-full object-cover">
                                @else
                                    <div class="flex h-full w-full items-center justify-center text-sm font-bold">
                                        {{ $userInitial }}
                                    </div>
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-bold text-[#182B30]">{{ $userName }}</p>
                                <p class="truncate text-[11px] text-[#7D9195]">{{ $user->email }}</p>
                            </div>
                        </div>
                        <span
                            class="mt-2.5 inline-flex items-center rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider {{ $gxRoleBadgeClass }}">
                            {{ $gxRoleLabel }}
                        </span>
                    </div>

                    <div class="space-y-0.5 p-1.5 text-[13px]">
                        @if ($isAdmin)
                            <a href="{{ route('admin.dashboard') }}" role="menuitem"
                                class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-semibold text-[#087F83] transition hover:bg-[#E8F8F6]">
                                <svg class="h-4 w-4 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <rect width="7" height="7" x="3" y="3" rx="1" />
                                    <rect width="7" height="7" x="14" y="3" rx="1" />
                                    <rect width="7" height="7" x="14" y="14" rx="1" />
                                    <rect width="7" height="7" x="3" y="14" rx="1" />
                                </svg>
                                <span>Admin Center</span>
                            </a>
                        @endif

                        <a href="{{ route('account.dashboard') }}" role="menuitem"
                            class="flex items-center gap-2.5 rounded-xl px-3 py-2 transition {{ $isDashboardActive ? 'bg-[#E8F8F6] font-semibold text-[#087F83]' : 'font-medium text-[#344A4F] hover:bg-[#F4F7F7] hover:text-[#182B30]' }}">
                            <svg class="h-4 w-4 shrink-0 {{ $isDashboardActive ? 'text-[#087F83]' : 'text-[#839599]' }}"
                                aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="18" height="18" x="3" y="3" rx="2" />
                                <path d="M9 3v18" />
                            </svg>
                            <span>Dashboard Akun</span>
                        </a>

                        <a href="{{ route('account.orders.index') }}" role="menuitem"
                            class="flex items-center gap-2.5 rounded-xl px-3 py-2 transition {{ $isOrdersActive ? 'bg-[#E8F8F6] font-semibold text-[#087F83]' : 'font-medium text-[#344A4F] hover:bg-[#F4F7F7] hover:text-[#182B30]' }}">
                            <svg class="h-4 w-4 shrink-0 {{ $isOrdersActive ? 'text-[#087F83]' : 'text-[#839599]' }}"
                                aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                <path d="M3 6h18" />
                            </svg>
                            <span>Transaksi Saya</span>
                        </a>

                        <a href="{{ route('account.wishlist.index') }}" role="menuitem"
                            class="flex items-center gap-2.5 rounded-xl px-3 py-2 transition {{ $isWishlistActive ? 'bg-[#E8F8F6] font-semibold text-[#087F83]' : 'font-medium text-[#344A4F] hover:bg-[#F4F7F7] hover:text-[#182B30]' }}">
                            <svg class="h-4 w-4 shrink-0 {{ $isWishlistActive ? 'text-[#087F83]' : 'text-[#839599]' }}"
                                aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path
                                    d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                            </svg>
                            <span>Wishlist</span>
                        </a>

                        @if ($hasStore)
                            <a href="{{ route('account.store.show') }}" role="menuitem"
                                class="flex items-center gap-2.5 rounded-xl px-3 py-2 transition {{ $isStoreActive ? 'bg-[#E8F8F6] font-semibold text-[#087F83]' : 'font-medium text-[#344A4F] hover:bg-[#F4F7F7] hover:text-[#182B30]' }}">
                                <svg class="h-4 w-4 shrink-0 {{ $isStoreActive ? 'text-[#087F83]' : 'text-[#839599]' }}"
                                    aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                                    <polyline points="9 22 9 12 15 12 15 22" />
                                </svg>
                                <span>Seller Center</span>
                            </a>
                        @else
                            <a href="{{ route('account.store.create') }}" role="menuitem"
                                class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-semibold text-[#087F83] transition hover:bg-[#E8F8F6]">
                                <svg class="h-4 w-4 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="M8 12h8" />
                                    <path d="M12 8v8" />
                                </svg>
                                <span>Buka Toko</span>
                            </a>
                        @endif

                        <a href="{{ route('account.profile.edit') }}" role="menuitem"
                            class="flex items-center gap-2.5 rounded-xl px-3 py-2 transition {{ $isProfileActive ? 'bg-[#E8F8F6] font-semibold text-[#087F83]' : 'font-medium text-[#344A4F] hover:bg-[#F4F7F7] hover:text-[#182B30]' }}">
                            <svg class="h-4 w-4 shrink-0 {{ $isProfileActive ? 'text-[#087F83]' : 'text-[#839599]' }}"
                                aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="8" r="4" />
                                <path d="M20 21a8 8 0 0 0-16 0" />
                            </svg>
                            <span>Profil &amp; Pengaturan</span>
                        </a>
                    </div>

                    <div class="rounded-b-2xl border-t border-[#EDF1F1] p-1.5">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" role="menuitem"
                                class="flex w-full cursor-pointer items-center gap-2.5 rounded-xl px-3 py-2 text-left text-[13px] font-semibold text-[#C94545] transition hover:bg-[#FDF1F1]">
                                <svg class="h-4 w-4 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                    <polyline points="16 17 21 12 16 7" />
                                    <line x1="21" x2="9" y1="12" y2="12" />
                                </svg>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
            @endauth

            {{-- Mobile / Tablet Floating Search Panel (< lg) --}} <div id="gx-mobile-search-panel"
                class="gx-pop absolute inset-x-0 top-full z-50 mt-2.5 origin-top rounded-2xl border border-[#DCE5E5] bg-white p-2.5 shadow-xl shadow-[#043F42]/[0.14] lg:hidden">
                <form action="{{ route('marketplace.index') }}" method="GET" data-gx-clean-search
                    class="relative flex h-10 items-center rounded-full border border-[#E2EAEA] bg-[#F4F7F7] pl-3.5 pr-1 transition focus-within:border-[#087F83] focus-within:bg-white focus-within:ring-2 focus-within:ring-[#087F83]/[0.12]">
                    @if ($gxCurrentType !== '')
                        <input type="hidden" name="type" value="{{ $gxCurrentType }}">
                    @endif
                    @if ($gxCurrentCategory !== '')
                        <input type="hidden" name="category" value="{{ $gxCurrentCategory }}">
                    @endif
                    <svg class="h-4 w-4 shrink-0 text-[#7C8F93]" aria-hidden="true" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                    <input type="search" name="search" value="{{ $gxSearchValue }}"
                        placeholder="Cari buku, elektronik, jasa, atau bundle..." aria-label="Cari produk"
                        data-gx-search-input
                        class="ml-2 h-full w-full min-w-0 bg-transparent text-sm text-[#182B30] placeholder:text-[#839599] outline-none">
                    @if ($gxSearchValue !== '')
                        <a href="{{ $gxClearSearchUrl }}" aria-label="Hapus kata kunci"
                            class="mr-1 flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-[#839599] transition hover:bg-[#E2EAEA] hover:text-[#182B30]">
                            <svg class="h-3.5 w-3.5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M18 6 6 18" />
                                <path d="m6 6 12 12" />
                            </svg>
                        </a>
                    @endif
                    <button type="submit"
                        class="h-8 shrink-0 cursor-pointer rounded-full bg-[#043F42] px-4 text-xs font-semibold text-white transition hover:bg-[#087F83]">
                        Cari
                    </button>
                </form>
            </div>

            {{-- Mobile / Tablet Floating Navigation Drawer (< lg) --}} <div id="gx-mobile-menu"
                class="gx-pop absolute inset-x-0 top-full z-50 mt-2.5 origin-top rounded-2xl border border-[#DCE5E5] bg-white p-3 shadow-xl shadow-[#043F42]/[0.14] lg:hidden">
                <nav aria-label="Navigasi mobile" class="space-y-1 text-sm">
                    <a href="{{ route('home') }}" @if ($gxIsHome) aria-current="page" @endif
                        class="block rounded-xl px-3.5 py-2 font-medium transition {{ $gxIsHome ? 'bg-[#E8F8F6] font-semibold text-[#087F83]' : 'text-[#2E4348] hover:bg-[#F4F7F7]' }}">
                        Beranda
                    </a>
                    <a href="{{ route('marketplace.index') }}"
                        @if ($gxIsAllProducts) aria-current="page" @endif
                        class="block rounded-xl px-3.5 py-2 font-medium transition {{ $gxIsAllProducts ? 'bg-[#E8F8F6] font-semibold text-[#087F83]' : 'text-[#2E4348] hover:bg-[#F4F7F7]' }}">
                        Semua Produk
                    </a>
                    <a href="{{ route('marketplace.index', ['type' => 'goods']) }}"
                        @if ($gxCurrentType === 'goods') aria-current="page" @endif
                        class="block rounded-xl px-3.5 py-2 font-medium transition {{ $gxCurrentType === 'goods' ? 'bg-[#E8F8F6] font-semibold text-[#087F83]' : 'text-[#2E4348] hover:bg-[#F4F7F7]' }}">
                        Barang Kampus
                    </a>
                    <a href="{{ route('marketplace.index', ['type' => 'service']) }}"
                        @if ($gxCurrentType === 'service') aria-current="page" @endif
                        class="block rounded-xl px-3.5 py-2 font-medium transition {{ $gxCurrentType === 'service' ? 'bg-[#E8F8F6] font-semibold text-[#087F83]' : 'text-[#2E4348] hover:bg-[#F4F7F7]' }}">
                        Jasa &amp; Layanan
                    </a>
                    <a href="{{ route('marketplace.index', ['type' => 'bundle']) }}"
                        @if ($gxCurrentType === 'bundle') aria-current="page" @endif
                        class="block rounded-xl px-3.5 py-2 font-medium transition {{ $gxCurrentType === 'bundle' ? 'bg-[#E8F8F6] font-semibold text-[#087F83]' : 'text-[#2E4348] hover:bg-[#F4F7F7]' }}">
                        Paket Bundle
                    </a>
                </nav>

                @if ($navCategories->isNotEmpty())
                    <div class="mt-3 border-t border-[#EEF2F2] pt-3">
                        <p class="px-3.5 text-[11px] font-bold uppercase tracking-[0.12em] text-[#839599]">Kategori
                        </p>
                        <div class="mt-2 grid grid-cols-2 gap-1.5 sm:grid-cols-3">
                            @foreach ($navCategories as $navCat)
                                <a href="{{ route('marketplace.index', ['category' => $navCat->id]) }}"
                                    class="truncate rounded-xl px-3 py-2 text-xs font-medium transition {{ $gxCurrentCategory === (string) $navCat->id ? 'bg-[#E8F8F6] font-semibold text-[#087F83]' : 'bg-[#F4F7F7] text-[#344A4F] hover:bg-[#EBF1F1]' }}">
                                    {{ $navCat->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ================================================================ --}}
    {{-- FLASH MESSAGES --}}
    {{-- ================================================================ --}}
    @if (session('success') || session('error') || session('warning'))
        <div class="mx-auto w-full max-w-7xl space-y-2.5 px-4 pt-5 sm:px-6 lg:px-8">
            @if (session('success'))
                <div data-flash role="status"
                    class="flex items-start justify-between gap-3 rounded-xl border border-[#C3E6E2] bg-[#EDF8F6] px-4 py-3 text-sm font-medium text-[#06686C] transition duration-200">
                    <div class="flex min-w-0 items-start gap-2.5">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#087F83]" aria-hidden="true" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                        <span class="break-words">{{ session('success') }}</span>
                    </div>
                    <button type="button" data-dismiss-flash aria-label="Tutup pemberitahuan"
                        class="shrink-0 cursor-pointer rounded-md p-0.5 text-[#087F83] opacity-70 transition hover:bg-[#D7F0EC] hover:opacity-100">&times;</button>
                </div>
            @endif

            @if (session('error'))
                <div data-flash role="alert"
                    class="flex items-start justify-between gap-3 rounded-xl border border-[#F3C6C6] bg-[#FDF1F1] px-4 py-3 text-sm font-medium text-[#B83B3B] transition duration-200">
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
                    <button type="button" data-dismiss-flash aria-label="Tutup pemberitahuan"
                        class="shrink-0 cursor-pointer rounded-md p-0.5 text-[#B83B3B] opacity-70 transition hover:bg-[#F9DADA] hover:opacity-100">&times;</button>
                </div>
            @endif

            @if (session('warning'))
                <div data-flash role="alert"
                    class="flex items-start justify-between gap-3 rounded-xl border border-[#F0D9AC] bg-[#FEF8EC] px-4 py-3 text-sm font-medium text-[#9A6A16] transition duration-200">
                    <div class="flex min-w-0 items-start gap-2.5">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#C8881E]" aria-hidden="true" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z" />
                            <path d="M12 9v4" />
                            <path d="M12 17h.01" />
                        </svg>
                        <span class="break-words">{{ session('warning') }}</span>
                    </div>
                    <button type="button" data-dismiss-flash aria-label="Tutup pemberitahuan"
                        class="shrink-0 cursor-pointer rounded-md p-0.5 text-[#9A6A16] opacity-70 transition hover:bg-[#F7E9C9] hover:opacity-100">&times;</button>
                </div>
            @endif
        </div>
    @endif

    {{-- ================================================================ --}}
    {{-- MAIN CONTENT --}}
    {{-- ================================================================ --}}
    <main id="main-content" tabindex="-1" class="flex-1 outline-none">
        @yield('content')
    </main>

    {{-- ================================================================ --}}
    {{-- TRUST BAR --}}
    {{-- ================================================================ --}}
    <section class="mt-14 border-y border-[#E7EFEF] bg-[#F5F8F8] sm:mt-16">
        <div
            class="mx-auto grid max-w-7xl grid-cols-1 divide-y divide-[#E4EDED] px-4 sm:grid-cols-3 sm:divide-x sm:divide-y-0 sm:px-6 lg:px-8">
            <div data-gx-reveal="left" class="flex items-center gap-3.5 py-5 sm:justify-center sm:px-5 sm:py-7">
                <div
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#E8F8F6] text-[#087F83]">
                    <svg class="h-5 w-5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                        <circle cx="12" cy="10" r="3" />
                    </svg>
                </div>
                <div>
                    <p class="text-[13px] font-bold text-[#182B30]">COD Aman Kampus</p>
                    <p class="text-xs text-[#64787C]">Serah terima langsung di area PCR</p>
                </div>
            </div>

            <div data-gx-reveal="up" class="flex items-center gap-3.5 py-5 sm:justify-center sm:px-5 sm:py-7">
                <div
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#E8F8F6] text-[#087F83]">
                    <svg class="h-5 w-5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10" />
                        <path d="m9 12 2 2 4-4" />
                    </svg>
                </div>
                <div>
                    <p class="text-[13px] font-bold text-[#182B30]">Mahasiswa Terverifikasi</p>
                    <p class="text-xs text-[#64787C]">Identitas penjual &amp; pembeli terdata</p>
                </div>
            </div>

            <div data-gx-reveal="right" class="flex items-center gap-3.5 py-5 sm:justify-center sm:px-5 sm:py-7">
                <div
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#E8F8F6] text-[#087F83]">
                    <svg class="h-5 w-5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                    </svg>
                </div>
                <div>
                    <p class="text-[13px] font-bold text-[#182B30]">Chat Langsung</p>
                    <p class="text-xs text-[#64787C]">Negosiasi &amp; janji temu tanpa ribet</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================ --}}
    {{-- COMMUNITY / SELLER CTA STRIP --}}
    {{-- ================================================================ --}}
    <section class="bg-white py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div data-gx-reveal="scale"
                class="relative flex flex-col items-start justify-between gap-5 overflow-hidden rounded-2xl border border-[#DCE8E8] bg-[#EFF5F5] px-6 py-6 sm:flex-row sm:items-center sm:px-8">
                <div aria-hidden="true"
                    class="pointer-events-none absolute -right-12 -top-12 h-44 w-44 rounded-full bg-[#08BDB5]/[0.10] blur-2xl">
                </div>

                <div class="relative flex items-start gap-4 sm:items-center">
                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white text-[#087F83] shadow-sm ring-1 ring-[#E2ECEC]">
                        <svg class="h-5 w-5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m22 2-7 20-4-9-9-4Z" />
                            <path d="M22 2 11 13" />
                        </svg>
                    </div>
                    <div>
                        @auth
                            @if ($hasStore)
                                <h2 class="text-base font-bold text-[#182B30]">Kelola tokomu di Seller Center</h2>
                                <p class="mt-0.5 text-xs text-[#52666A] sm:text-[13px]">Pantau pesanan masuk, stok barang,
                                    dan ulasan pembeli dari satu dashboard.</p>
                            @else
                                <h2 class="text-base font-bold text-[#182B30]">Gabung jadi penjual di Gradexia</h2>
                                <p class="mt-0.5 text-xs text-[#52666A] sm:text-[13px]">Punya barang bekas, karya, atau
                                    jasa kuliah? Buka toko gratis khusus mahasiswa PCR.</p>
                            @endif
                        @else
                            <h2 class="text-base font-bold text-[#182B30]">Gabung Komunitas Gradexia</h2>
                            <p class="mt-0.5 text-xs text-[#52666A] sm:text-[13px]">Belanja kebutuhan kuliah lebih hemat
                                dan jual barangmu langsung ke sesama mahasiswa PCR.</p>
                        @endauth
                    </div>
                </div>

                <div class="relative flex shrink-0 flex-wrap items-center gap-2.5">
                    @auth
                        @if ($hasStore)
                            <a href="{{ route('account.store.show') }}"
                                class="inline-flex h-10 items-center gap-2 rounded-lg bg-[#043F42] px-5 text-xs font-semibold text-white transition hover:bg-[#087F83] sm:text-[13px]">
                                <span>Buka Seller Center</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        @else
                            <a href="{{ route('account.store.create') }}"
                                class="inline-flex h-10 items-center gap-2 rounded-lg bg-[#043F42] px-5 text-xs font-semibold text-white transition hover:bg-[#087F83] sm:text-[13px]">
                                <span>Buka Toko Gratis</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}"
                            class="inline-flex h-10 items-center rounded-lg border border-[#CFDCDC] bg-white px-4 text-xs font-semibold text-[#182B30] transition hover:border-[#087F83] hover:text-[#087F83] sm:text-[13px]">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                            class="inline-flex h-10 items-center gap-2 rounded-lg bg-[#043F42] px-5 text-xs font-semibold text-white transition hover:bg-[#087F83] sm:text-[13px]">
                            <span>Daftar Gratis</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================ --}}
    {{-- FOOTER --}}
    {{-- ================================================================ --}}
    <footer class="bg-[#043F42] text-[#B4CECC]">
        <div class="mx-auto max-w-7xl px-4 pb-8 pt-12 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 md:grid-cols-12">

                <div data-gx-reveal="up" class="sm:col-span-2 md:col-span-5">
                    <a href="{{ route('home') }}" class="inline-flex items-center">
                        <span class="font-heading text-2xl font-extrabold tracking-tight text-white">
                            Gradexia<span class="text-[#08BDB5]">.</span>
                        </span>
                    </a>
                    <p class="mt-3 max-w-sm text-sm leading-relaxed text-[#9ABAB8]">
                        Ruang jual beli terstruktur untuk mahasiswa Politeknik Caltex Riau. Temukan buku kuliah,
                        elektronik, jasa, dan perlengkapan kos dengan identitas terverifikasi.
                    </p>
                </div>

                <div data-gx-reveal="up" class="md:col-span-2">
                    <h3 class="text-[11px] font-bold uppercase tracking-[0.14em] text-white">Jelajahi</h3>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li><a href="{{ route('marketplace.index') }}" class="transition hover:text-white">Semua
                                Produk</a></li>
                        <li><a href="{{ route('marketplace.index', ['type' => 'goods']) }}"
                                class="transition hover:text-white">Barang Kampus</a></li>
                        <li><a href="{{ route('marketplace.index', ['type' => 'service']) }}"
                                class="transition hover:text-white">Layanan &amp; Jasa</a></li>
                        <li><a href="{{ route('marketplace.index', ['type' => 'bundle']) }}"
                                class="transition hover:text-white">Paket Bundle</a></li>
                    </ul>
                </div>

                <div data-gx-reveal="up" class="md:col-span-2">
                    <h3 class="text-[11px] font-bold uppercase tracking-[0.14em] text-white">Kategori</h3>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        @forelse ($navCategories->take(4) as $footCat)
                            <li>
                                <a href="{{ route('marketplace.index', ['category' => $footCat->id]) }}"
                                    class="transition hover:text-white">{{ $footCat->name }}</a>
                            </li>
                        @empty
                            <li class="text-[#7E9F9D]">Kategori belum tersedia</li>
                        @endforelse
                    </ul>
                </div>

                <div data-gx-reveal="up" class="md:col-span-3">
                    <h3 class="text-[11px] font-bold uppercase tracking-[0.14em] text-white">Akun &amp; Kampus</h3>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        @auth
                            <li><a href="{{ route('account.dashboard') }}" class="transition hover:text-white">Dashboard
                                    Akun</a></li>
                            <li><a href="{{ route('account.verification') }}"
                                    class="transition hover:text-white">Verifikasi
                                    Mahasiswa</a></li>
                            <li><a href="{{ route('account.orders.index') }}"
                                    class="transition hover:text-white">Riwayat
                                    Transaksi</a></li>
                        @else
                            <li><a href="{{ route('login') }}" class="transition hover:text-white">Masuk ke Akun</a>
                            </li>
                            <li><a href="{{ route('register') }}" class="transition hover:text-white">Daftar
                                    Mahasiswa</a>
                            </li>
                        @endauth
                        <li class="flex items-center gap-1.5 pt-1 text-xs text-[#7E9F9D]">
                            <svg class="h-3.5 w-3.5 shrink-0 text-[#08BDB5]" aria-hidden="true" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                            <span>Politeknik Caltex Riau &middot; Pekanbaru</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div data-gx-reveal="up"
                class="mt-10 flex flex-col items-center justify-between gap-3 border-t border-white/10 pt-6 text-xs text-[#89AAA8] sm:flex-row">
                <span>&copy; {{ date('Y') }} Gradexia &mdash; Student Marketplace.</span>
                <div class="flex flex-wrap items-center justify-center gap-4">
                    <span>COD Aman &middot; Identitas Mahasiswa Terverifikasi</span>
                    <a href="#top"
                        class="inline-flex items-center gap-1 font-semibold text-[#CBE2E0] transition hover:text-white">
                        <span>Ke atas</span>
                        <span aria-hidden="true">&uarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    {{-- ================================================================ --}}
    {{-- GLOBAL UI SCRIPT (langsung jalan tanpa menunggu load gambar) --}}
    {{-- ================================================================ --}}
    <script>
        (function() {
            const shell = document.getElementById('gx-navbar-shell');
            const navbar = document.getElementById('gx-navbar');
            const popovers = document.getElementById('gx-nav-popovers');
            const navContent = document.getElementById('gx-navbar-content');
            const orbBtn = document.getElementById('gx-navbar-orb');

            const catWrapper = document.getElementById('gx-cat-wrapper');
            const catToggle = document.getElementById('gx-cat-toggle');
            const catDropdown = document.getElementById('gx-cat-dropdown');

            const mobileToggle = document.getElementById('gx-mobile-menu-toggle');
            const mobileMenu = document.getElementById('gx-mobile-menu');

            const mobileSearchToggle = document.getElementById('gx-mobile-search-toggle');
            const mobileSearchPanel = document.getElementById('gx-mobile-search-panel');

            const canHover = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;
            const prefersReduced = window.matchMedia &&
                window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            const COLLAPSE_Y = 72;
            const EXPAND_Y = 28;

            let isScrolled = window.scrollY > COLLAPSE_Y;
            let wasScrolled = isScrolled;
            let isHovered = false;
            let isFocusInside = false;
            let isManualExpanded = false;
            let expandedScrollY = 0;
            let leaveTimer = null;

            function updateCapsuleWidth() {
                if (!shell || !navbar || !popovers) return;
                const cs = window.getComputedStyle(shell);
                const padX = (parseFloat(cs.paddingLeft) || 0) + (parseFloat(cs.paddingRight) || 0);
                const avail = Math.max(240, shell.clientWidth - padX);
                const target = Math.round(Math.min(avail, 1140));
                shell.style.setProperty('--gx-nav-open-w', target + 'px');
                shell.style.setProperty('--gx-nav-content-w', target + 'px');
            }

            function alignCatDropdown() {
                if (!catDropdown || !catToggle || !popovers) return;
                const layerRect = popovers.getBoundingClientRect();
                const btnRect = catToggle.getBoundingClientRect();
                const panelW = catDropdown.offsetWidth || 240;
                const rawLeft = btnRect.left - layerRect.left;
                const maxLeft = Math.max(0, layerRect.width - panelW);
                catDropdown.style.left = Math.max(0, Math.min(rawLeft, maxLeft)) + 'px';
            }

            function hasOpenPopover() {
                return Boolean(popovers?.querySelector('.gx-pop.is-open'));
            }

            function syncPillState() {
                if (!navbar) return;
                const shouldCollapse =
                    isScrolled && !isHovered && !isFocusInside && !isManualExpanded && !hasOpenPopover();

                navbar.classList.toggle('is-scrolled', isScrolled);
                navbar.classList.toggle('is-collapsed', shouldCollapse);

                if (orbBtn) {
                    orbBtn.setAttribute('aria-hidden', shouldCollapse ? 'false' : 'true');
                    orbBtn.setAttribute('tabindex', shouldCollapse ? '0' : '-1');
                }
                if (navContent) {
                    navContent.setAttribute('aria-hidden', shouldCollapse ? 'true' : 'false');
                }
            }

            function scheduleLeave() {
                clearTimeout(leaveTimer);
                leaveTimer = setTimeout(function() {
                    isHovered = false;
                    syncPillState();
                }, 120);
            }

            function cancelLeave() {
                clearTimeout(leaveTimer);
                isHovered = true;
                syncPillState();
            }

            updateCapsuleWidth();
            syncPillState();

            if (typeof ResizeObserver !== 'undefined' && shell) {
                new ResizeObserver(function() {
                    updateCapsuleWidth();
                    if (catDropdown?.classList.contains('is-open')) alignCatDropdown();
                }).observe(shell);
            }

            window.addEventListener('scroll', function() {
                const y = window.scrollY;
                if (y > COLLAPSE_Y) {
                    isScrolled = true;
                } else if (y < EXPAND_Y) {
                    isScrolled = false;
                    isManualExpanded = false;
                }

                // Saat melewati batas scroll ke bawah, selalu tutup mulus jadi bulat walau kursor masih diam di atas
                if (!wasScrolled && isScrolled && !hasOpenPopover() && !isFocusInside) {
                    clearTimeout(leaveTimer);
                    isHovered = false;
                    isManualExpanded = false;
                }
                wasScrolled = isScrolled;

                if (isManualExpanded && Math.abs(y - expandedScrollY) > 70 && !hasOpenPopover() &&
                    !isFocusInside) {
                    isManualExpanded = false;
                }
                syncPillState();
            }, {
                passive: true
            });

            if (canHover) {
                navbar?.addEventListener('mouseenter', cancelLeave);
                navbar?.addEventListener('mouseleave', scheduleLeave);

                popovers?.querySelectorAll('.gx-pop').forEach(function(pop) {
                    pop.addEventListener('mouseenter', cancelLeave);
                    pop.addEventListener('mouseleave', scheduleLeave);
                });
            }

            orbBtn?.addEventListener('click', function(e) {
                e.stopPropagation();
                isManualExpanded = true;
                expandedScrollY = window.scrollY;
                syncPillState();
            });

            function handleFocusIn(e) {
                if (e.target === orbBtn) return;
                isFocusInside = true;
                syncPillState();
            }

            function handleFocusOut() {
                setTimeout(function() {
                    const active = document.activeElement;
                    const inNav = navbar?.contains(active) && active !== orbBtn;
                    const inPop = popovers?.contains(active);
                    isFocusInside = Boolean(inNav || inPop);
                    syncPillState();
                }, 0);
            }

            navbar?.addEventListener('focusin', handleFocusIn);
            navbar?.addEventListener('focusout', handleFocusOut);
            popovers?.addEventListener('focusin', handleFocusIn);
            popovers?.addEventListener('focusout', handleFocusOut);

            document.addEventListener('gx:sync-pill', syncPillState);

            // Dismiss flash alerts
            document.querySelectorAll('[data-dismiss-flash]').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const alertEl = btn.closest('[data-flash]');
                    if (!alertEl) return;
                    alertEl.classList.add('opacity-0', '-translate-y-1', 'pointer-events-none');
                    setTimeout(() => alertEl.remove(), 200);
                });
            });

            // Bersihkan query URL kosong saat submit search
            document.querySelectorAll('form[data-gx-clean-search]').forEach(function(form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const url = new URL(form.getAttribute('action') || window.location.pathname,
                        window.location.origin);
                    const params = new URLSearchParams();
                    for (const [k, v] of new FormData(form).entries()) {
                        const clean = String(v).trim();
                        if (clean !== '') params.append(k, clean);
                    }
                    url.search = params.toString();
                    window.location.assign(url.toString());
                });
            });

            // Mobile / Tablet drawer
            function setMobileOpen(open, restoreFocus = false) {
                if (!mobileMenu || !mobileToggle) return;
                const wasOpen = mobileMenu.classList.contains('is-open');
                mobileMenu.classList.toggle('is-open', open);
                mobileToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                mobileToggle.setAttribute('aria-label', open ? 'Tutup menu navigasi' : 'Buka menu navigasi');
                mobileToggle.querySelector('[data-icon-open]')?.classList.toggle('hidden', open);
                mobileToggle.querySelector('[data-icon-close]')?.classList.toggle('hidden', !open);
                if (wasOpen && !open && restoreFocus) mobileToggle.focus();
                syncPillState();
            }

            mobileToggle?.addEventListener('click', function(e) {
                e.stopPropagation();
                const willOpen = !mobileMenu.classList.contains('is-open');
                if (willOpen) {
                    isManualExpanded = true;
                    expandedScrollY = window.scrollY;
                    document.dispatchEvent(new CustomEvent('gx:close-menus', {
                        detail: 'mobile'
                    }));
                }
                setMobileOpen(willOpen);
            });

            // Mobile / Tablet search panel
            function setMobileSearchOpen(open, restoreFocus = false) {
                if (!mobileSearchPanel || !mobileSearchToggle) return;
                const wasOpen = mobileSearchPanel.classList.contains('is-open');
                mobileSearchPanel.classList.toggle('is-open', open);
                mobileSearchToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                mobileSearchToggle.setAttribute('aria-label', open ? 'Tutup pencarian' : 'Buka pencarian');
                if (open) {
                    setTimeout(function() {
                        mobileSearchPanel.querySelector('[data-gx-search-input]')?.focus();
                    }, 80);
                } else if (wasOpen && restoreFocus) {
                    mobileSearchToggle.focus();
                }
                syncPillState();
            }

            mobileSearchToggle?.addEventListener('click', function(e) {
                e.stopPropagation();
                const willOpen = !mobileSearchPanel.classList.contains('is-open');
                if (willOpen) {
                    isManualExpanded = true;
                    expandedScrollY = window.scrollY;
                    document.dispatchEvent(new CustomEvent('gx:close-menus', {
                        detail: 'mobile-search'
                    }));
                }
                setMobileSearchOpen(willOpen);
            });

            window.addEventListener('resize', function() {
                updateCapsuleWidth();
                if (window.innerWidth >= 1024) {
                    setMobileOpen(false);
                    setMobileSearchOpen(false);
                }
                if (catDropdown?.classList.contains('is-open')) alignCatDropdown();
            });

            // Desktop Kategori dropdown
            function setCatOpen(open, restoreFocus = false) {
                if (!catDropdown || !catToggle) return;
                const wasOpen = catDropdown.classList.contains('is-open');
                if (open) alignCatDropdown();
                catDropdown.classList.toggle('is-open', open);
                catToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                const chevron = catToggle.querySelector('[data-chevron]');
                if (chevron) chevron.classList.toggle('rotate-180', open);
                if (wasOpen && !open && restoreFocus) catToggle.focus();
                syncPillState();
            }

            catToggle?.addEventListener('click', function(e) {
                e.stopPropagation();
                const willOpen = !catDropdown.classList.contains('is-open');
                if (willOpen) {
                    document.dispatchEvent(new CustomEvent('gx:close-menus', {
                        detail: 'cat'
                    }));
                }
                setCatOpen(willOpen);
            });

            document.addEventListener('gx:close-menus', function(e) {
                if (e.detail !== 'cat') setCatOpen(false);
                if (e.detail !== 'mobile') setMobileOpen(false);
                if (e.detail !== 'mobile-search') setMobileSearchOpen(false);
            });

            document.addEventListener('click', function(e) {
                if (catWrapper && !catWrapper.contains(e.target) && !catDropdown?.contains(e.target)) {
                    setCatOpen(false);
                }
                if (!navbar?.contains(e.target) && !popovers?.contains(e.target)) {
                    setMobileOpen(false);
                    setMobileSearchOpen(false);
                    isManualExpanded = false;
                    syncPillState();
                }
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    if (catDropdown?.classList.contains('is-open')) {
                        setCatOpen(false, catWrapper?.contains(document.activeElement) || catDropdown
                            .contains(document.activeElement));
                    }
                    if (mobileMenu?.classList.contains('is-open')) {
                        setMobileOpen(false, navbar?.contains(document.activeElement) || mobileMenu
                            .contains(document.activeElement));
                    }
                    if (mobileSearchPanel?.classList.contains('is-open')) {
                        setMobileSearchOpen(false, navbar?.contains(document.activeElement) ||
                            mobileSearchPanel.contains(document.activeElement));
                    }
                    isManualExpanded = false;
                    syncPillState();
                } else if (e.key === '/' && !e.ctrlKey && !e.metaKey && !e.altKey) {
                    const target = e.target;
                    const isTyping = target && (
                        target.isContentEditable || ['INPUT', 'TEXTAREA', 'SELECT'].includes(target
                            .tagName)
                    );
                    if (!isTyping) {
                        e.preventDefault();
                        isManualExpanded = true;
                        expandedScrollY = window.scrollY;
                        syncPillState();

                        if (window.innerWidth < 1024) {
                            document.dispatchEvent(new CustomEvent('gx:close-menus', {
                                detail: 'mobile-search'
                            }));
                            setMobileSearchOpen(true);
                        } else {
                            setTimeout(function() {
                                navContent?.querySelector('[data-gx-search-input]')?.focus();
                            }, 120);
                        }
                    }
                }
            });

            // ==============================================================
            // UNIVERSAL SMOOTH SCROLL SLIDE-IN REVEAL ENGINE
            // ==============================================================
            if (prefersReduced || typeof IntersectionObserver === 'undefined') {
                return;
            }

            const SKIP_TAGS = new Set([
                'SCRIPT', 'STYLE', 'TEMPLATE', 'NOSCRIPT', 'DIALOG', 'SVG', 'PATH', 'CIRCLE',
                'RECT', 'LINE', 'POLYLINE', 'POLYGON', 'BR', 'HR', 'INPUT', 'SELECT',
                'TEXTAREA', 'OPTION', 'LINK', 'META'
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
                if (el.classList.contains('hidden') || el.classList.contains('gx-pop')) return false;
                const role = el.getAttribute('role');
                if (role === 'dialog' || role === 'menu' || role === 'listbox' || role === 'tooltip') return false;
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
                }, delay + 1020);
            }

            function collectMainTargets(container, depth, insideGrid) {
                if (!container || depth > 9) return;
                const children = Array.from(container.children).filter(canAnimateEl);
                if (!children.length) return;

                let seq = 0;
                children.forEach(function(el) {
                    if (el.dataset.gxManaged === '1') return;

                    if (el.hasAttribute('data-gx-reveal')) {
                        markEl(el, el.getAttribute('data-gx-reveal'), Math.min(seq * 65, 390));
                        seq++;
                        return;
                    }

                    const hasStickyChild = hasStickyOrFixedDescendant(el);

                    // Jika ini kartu di dalam grid (tidak punya child sticky), langsung animasikan utuh!
                    if (insideGrid && !hasStickyChild) {
                        const parentGridCols = children.length;
                        let dir = 'up';
                        if (parentGridCols === 2 && el.getBoundingClientRect().height > 140) {
                            dir = seq === 0 ? 'left' : 'right';
                        }
                        markEl(el, dir, Math.min(seq * 65, 390));
                        seq++;
                        return;
                    }

                    if (ATOMIC_TAGS.has(el.tagName) && !hasStickyChild) {
                        markEl(el, 'up', Math.min(seq * 60, 320));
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
                        (hasStickyChild ||
                            isGrid ||
                            el.tagName === 'SECTION' ||
                            el.tagName === 'UL' ||
                            el.tagName === 'OL' ||
                            (sub.length === 1 && el.tagName === 'DIV') ||
                            rect.height > Math.min(window.innerHeight * 0.58, 460));

                    if (isContainer) {
                        collectMainTargets(el, depth + 1, isGrid);
                        seq = 0;
                    } else if (!hasStickyChild) {
                        markEl(el, 'up', Math.min(seq * 65, 390));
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
                        // Hanya reset elemen yang sudah keluar ke BAWAH layar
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
                        const el = entry.target;
                        revealEl(el, Math.min(idx * 65, 390));
                    });
            }, {
                root: null,
                rootMargin: '0px 0px -30px 0px',
                threshold: 0.01
            });

            function scanAndObserve(root) {
                const mainEl = document.getElementById('main-content');
                if (root === document && mainEl) {
                    collectMainTargets(mainEl, 0, false);
                } else if (root && root !== document) {
                    collectMainTargets(root, 0, false);
                }

                // Pastikan semua elemen bertanda data-gx-reveal (Trust bar, CTA, Footer, atau custom child view) ikut terdaftar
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

                    // Jika saat refresh halaman posisi scroll sudah melewati elemen, langsung tampilkan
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
                    // Double rAF agar frame awal (opacity 0 + offset) benar-benar di-paint sebelum slide-in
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
                                    revealEl(el, Math.min(idx * 65, 390));
                                });
                        });
                    });
                }
            }

            scanAndObserve(document);

            // Safety net jika user scroll cepat langsung ke dasar halaman
            let bottomRaf = null;
            window.addEventListener('scroll', function() {
                if (bottomRaf) return;
                bottomRaf = requestAnimationFrame(function() {
                    const vh = window.innerHeight || 800;
                    const nearBottom = (window.scrollY + vh) >= (document.documentElement.scrollHeight -
                        90);
                    document.querySelectorAll('.gx-r:not(.gx-in):not(.gx-settled)').forEach(function(el,
                        idx) {
                        const rect = el.getBoundingClientRect();
                        if (nearBottom || rect.bottom < vh) {
                            revealEl(el, Math.min(idx * 55, 260));
                        }
                    });
                    bottomRaf = null;
                });
            }, {
                passive: true
            });

            // Auto-deteksi jika ada konten baru ditambahkan dinamis di dalam <main>
            const mainEl = document.getElementById('main-content');
            if (mainEl && typeof MutationObserver !== 'undefined') {
                let mutTimer = null;
                new MutationObserver(function(mutations) {
                    const hasAddedEl = mutations.some((m) =>
                        Array.from(m.addedNodes).some((n) => n.nodeType === 1)
                    );
                    if (!hasAddedEl) return;
                    clearTimeout(mutTimer);
                    mutTimer = setTimeout(function() {
                        scanAndObserve(mainEl);
                    }, 80);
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

    @auth
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const profileWrapper = document.getElementById('mp-profile-wrapper');
                const profileToggle = document.getElementById('mp-profile-toggle');
                const profileDropdown = document.getElementById('mp-profile-dropdown');

                const notifWrapper = document.getElementById('mp-notif-wrapper');
                const notifToggle = document.getElementById('mp-notif-toggle');
                const notifDropdown = document.getElementById('mp-notif-dropdown');
                const notifList = document.getElementById('mp-notif-list');
                const notifCount = document.getElementById('mp-notif-count');
                const notifBadge = document.getElementById('mp-notif-badge');
                const orbBadge = document.getElementById('gx-orb-badge');

                const pollUrl = @json(route('account.notifications.poll'));
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
                let isFetchingNotif = false;

                function syncOrbBadge(newNotifCount) {
                    if (!orbBadge) return;
                    orbBadge.dataset.notifCount = String(newNotifCount);
                    const total = (Number(orbBadge.dataset.chatCount) || 0) +
                        (Number(orbBadge.dataset.cartCount) || 0) +
                        newNotifCount;
                    orbBadge.classList.toggle('hidden', total <= 0);
                    orbBadge.classList.toggle('flex', total > 0);
                }

                function setMenu(dropdown, trigger, wrapper, open, restoreFocus = false) {
                    if (!dropdown || !trigger) return;
                    const wasOpen = dropdown.classList.contains('is-open');
                    dropdown.classList.toggle('is-open', open);
                    trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
                    const chevron = trigger.querySelector('[data-chevron]');
                    if (chevron) chevron.classList.toggle('rotate-180', open);
                    if (wasOpen && !open && restoreFocus && (wrapper?.contains(document.activeElement) || dropdown
                            .contains(document.activeElement))) {
                        trigger.focus();
                    }
                    document.dispatchEvent(new CustomEvent('gx:sync-pill'));
                }

                profileToggle?.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const willOpen = !profileDropdown.classList.contains('is-open');
                    document.dispatchEvent(new CustomEvent('gx:close-menus', {
                        detail: 'profile'
                    }));
                    setMenu(notifDropdown, notifToggle, notifWrapper, false);
                    setMenu(profileDropdown, profileToggle, profileWrapper, willOpen);
                });

                notifToggle?.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const willOpen = !notifDropdown.classList.contains('is-open');
                    document.dispatchEvent(new CustomEvent('gx:close-menus', {
                        detail: 'notif'
                    }));
                    setMenu(profileDropdown, profileToggle, profileWrapper, false);
                    setMenu(notifDropdown, notifToggle, notifWrapper, willOpen);
                    if (willOpen) fetchNotifications();
                });

                document.addEventListener('gx:close-menus', function(e) {
                    if (e.detail !== 'profile') setMenu(profileDropdown, profileToggle, profileWrapper, false);
                    if (e.detail !== 'notif') setMenu(notifDropdown, notifToggle, notifWrapper, false);
                });

                document.addEventListener('click', function(e) {
                    if (profileWrapper && !profileWrapper.contains(e.target) && !profileDropdown?.contains(e
                            .target)) {
                        setMenu(profileDropdown, profileToggle, profileWrapper, false);
                    }
                    if (notifWrapper && !notifWrapper.contains(e.target) && !notifDropdown?.contains(e
                            .target)) {
                        setMenu(notifDropdown, notifToggle, notifWrapper, false);
                    }
                });

                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        setMenu(profileDropdown, profileToggle, profileWrapper, false, true);
                        setMenu(notifDropdown, notifToggle, notifWrapper, false, true);
                    }
                });

                function el(tag, className, text) {
                    const node = document.createElement(tag);
                    node.className = className;
                    if (text !== undefined) node.textContent = text;
                    return node;
                }

                function renderErrorState() {
                    if (!notifList) return;
                    notifList.replaceChildren();
                    const box = el('div', 'px-5 py-8 text-center');
                    const title = el('p', 'text-xs font-bold text-[#182B30]', 'Gagal memuat notifikasi');
                    const desc = el('p', 'mt-1 text-[11px] text-[#839599]',
                        'Periksa koneksi internet lalu coba lagi.');
                    const retry = el(
                        'button',
                        'mt-3 inline-flex h-8 cursor-pointer items-center rounded-lg border border-[#DCE6E6] bg-white px-3.5 text-xs font-semibold text-[#087F83] transition hover:border-[#087F83] hover:bg-[#E8F8F6]',
                        'Coba lagi'
                    );
                    retry.type = 'button';
                    retry.addEventListener('click', () => fetchNotifications(true));
                    box.append(title, desc, retry);
                    notifList.appendChild(box);
                }

                async function fetchNotifications(force = false) {
                    if (isFetchingNotif && !force) return;
                    isFetchingNotif = true;

                    try {
                        const res = await fetch(pollUrl, {
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            credentials: 'same-origin'
                        });
                        if (!res.ok) {
                            renderErrorState();
                            return;
                        }
                        const data = await res.json();
                        const count = Number(data.unread_count) || 0;

                        if (notifBadge) {
                            notifBadge.textContent = count > 99 ? '99+' : String(count);
                            notifBadge.classList.toggle('hidden', count === 0);
                            notifBadge.classList.toggle('flex', count > 0);
                        }
                        if (notifCount) {
                            notifCount.textContent = count > 0 ? `${count} belum dibaca` : 'Semua sudah dibaca';
                        }
                        syncOrbBadge(count);

                        if (!notifList) return;

                        notifList.replaceChildren();
                        const items = Array.isArray(data.notifications) ? data.notifications : [];

                        if (!items.length) {
                            const empty = el('div', 'px-5 py-9 text-center');
                            const iconWrap = el('div',
                                'mx-auto mb-2.5 flex h-10 w-10 items-center justify-center rounded-xl bg-[#F3F7F7] text-[#839599]'
                            );
                            iconWrap.innerHTML =
                                '<svg class="h-5 w-5" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M10 21h4"/></svg>';
                            empty.append(
                                iconWrap,
                                el('p', 'text-xs font-bold text-[#182B30]', 'Belum ada notifikasi'),
                                el('p', 'mt-1 text-[11px] text-[#839599]',
                                    'Pembaruan pesanan & pesan akan muncul di sini.')
                            );
                            notifList.appendChild(empty);
                            return;
                        }

                        items.forEach(function(n) {
                            const row = el(
                                'div',
                                'flex gap-3 px-4 py-3.5 transition ' + (n.is_unread ?
                                    'bg-[#F2FAF9] hover:bg-[#E8F8F6]' : 'bg-white hover:bg-[#F7F9F9]')
                            );
                            const dot = el(
                                'span',
                                'mt-1.5 h-2 w-2 shrink-0 rounded-full ' + (n.is_unread ?
                                    'bg-[#08BDB5]' : 'bg-[#DCE5E5]')
                            );
                            const body = el('div', 'min-w-0 flex-1');
                            const title = el('p', 'break-words text-xs font-bold text-[#182B30]', n.title ??
                                '');
                            const msg = el('p', 'mt-1 break-words text-xs leading-relaxed text-[#52666A]', n
                                .message ?? '');
                            const meta = el('div', 'mt-2 flex items-center justify-between gap-2');
                            const time = el('span', 'text-[10px] font-medium text-[#839599]', n
                                .created_at ?? '');
                            meta.append(time);

                            if (n.read_url) {
                                const form = document.createElement('form');
                                form.method = 'POST';
                                form.action = n.read_url;
                                const token = document.createElement('input');
                                token.type = 'hidden';
                                token.name = '_token';
                                token.value = csrfToken;
                                const btn = el(
                                    'button',
                                    'cursor-pointer text-[11px] font-semibold text-[#087F83] transition hover:text-[#043F42] hover:underline disabled:opacity-60',
                                    'Lihat detail →'
                                );
                                btn.type = 'submit';
                                form.addEventListener('submit', () => {
                                    btn.disabled = true;
                                });
                                form.append(token, btn);
                                meta.append(form);
                            }

                            body.append(title, msg, meta);
                            row.append(dot, body);
                            notifList.appendChild(row);
                        });
                    } catch (_) {
                        renderErrorState();
                    } finally {
                        isFetchingNotif = false;
                    }
                }

                fetchNotifications();
                document.addEventListener('visibilitychange', function() {
                    if (!document.hidden) fetchNotifications();
                });
                setInterval(function() {
                    if (!document.hidden) fetchNotifications();
                }, 15000);
            });
        </script>
    @endauth

    @stack('scripts')
</body>

</html>
