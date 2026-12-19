<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('img/Logo_aja.png') }}">

    <title>@yield('title', 'Gradexia') - Student Marketplace</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

@php
    $user = auth()->user();
    $userName = $user?->name ?? 'Pengguna';
    $userInitial = strtoupper(mb_substr($userName, 0, 1));
    $unreadNotificationsCount = $user ? $user->unreadNotifications()->count() : 0;
    $hasStore = $user ? $user->store()->exists() : false;
    $roleLabel = $hasStore ? 'Penjual Gradexia' : 'Mahasiswa';

    $avatarUrl = $user?->studentProfile?->avatar_path
        ? asset('storage/' . $user->studentProfile->avatar_path)
        : null;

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
@endphp

<body class="min-h-screen bg-[#F4F7F7] font-sans text-[#182B30] antialiased">

    {{-- MOBILE SIDEBAR BACKDROP --}}
    <div id="student-sidebar-backdrop"
        class="fixed inset-0 z-40 hidden bg-[#182B30]/40 backdrop-blur-[2px] transition-opacity lg:hidden"></div>

    <div class="flex min-h-screen">

        {{-- SIDEBAR --}}
        <aside id="student-sidebar"
            class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col border-r border-[#E7ECEC] bg-white transition-transform duration-200 ease-out lg:sticky lg:top-4 lg:m-4 lg:mr-0 lg:h-[calc(100vh-2rem)] lg:shrink-0 lg:translate-x-0 lg:self-start lg:rounded-3xl lg:border">

            {{-- BRAND --}}
            <div class="flex items-start justify-between gap-2 border-b border-[#F0F4F4] px-6 pb-5 pt-6">
                <div class="flex flex-col items-start gap-2">
                    <a href="{{ route('account.dashboard') }}" class="inline-flex items-center">
                        <img src="{{ asset('img/logo.png') }}" alt="Gradexia Logo" class="h-8 w-auto object-contain">
                    </a>
                    <span class="pl-0.5 text-[10px] font-semibold uppercase tracking-[0.2em] text-[#89999C]">
                        {{ $isSettingsPage ? 'Pengaturan Akun' : 'Student Marketplace' }}
                    </span>
                </div>

                <button type="button" id="student-sidebar-close" aria-label="Tutup menu"
                    class="flex h-8 w-8 shrink-0 cursor-pointer items-center justify-center rounded-full border border-[#E7ECEC] text-[#6B7D82] transition hover:bg-[#F8FAFA] hover:text-[#182B30] lg:hidden">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </button>
            </div>

            {{-- NAVIGATION --}}
            <div class="flex-1 overflow-y-auto pb-6 pt-5">

                @if ($isSettingsPage)

                    {{-- Kembali ke Dashboard --}}
                    <div class="mb-5 px-4">
                        <a href="{{ route('marketplace.index') }}"
                            class="flex items-center justify-center gap-2 rounded-full border border-[#E7ECEC] bg-[#F8FAFA] px-4 py-2 text-xs font-semibold text-[#52666A] transition hover:border-[#08BDB5]/50 hover:bg-[#E8F8F6] hover:text-[#087F83]">
                            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m12 19-7-7 7-7" />
                                <path d="M19 12H5" />
                            </svg>
                            <span>Kembali ke Beranda</span>
                        </a>
                    </div>

                    {{-- SETTINGS SIDEBAR --}}
                    <div class="mb-2 px-6 text-[10px] font-bold uppercase tracking-[0.16em] text-[#A3B0B3]">
                        Pengaturan Akun
                    </div>

                    <nav class="space-y-1">
                        {{-- Profil Saya --}}
                        <a href="{{ route('account.profile.edit') }}"
                            class="group relative flex items-center gap-3 px-6 py-2.5 text-sm transition {{ $isProfile ? 'font-bold text-[#182B30]' : 'font-medium text-[#6B7D82] hover:text-[#182B30]' }}">
                            @if ($isProfile)
                                <span
                                    class="absolute left-0 top-1/2 h-7 w-1 -translate-y-1/2 rounded-r-full bg-[#087F83]"></span>
                            @endif
                            <svg class="h-[18px] w-[18px] shrink-0 transition {{ $isProfile ? 'text-[#087F83]' : 'text-[#89999C] group-hover:text-[#087F83]' }}"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="8" r="4" />
                                <path d="M20 21a8 8 0 0 0-16 0" />
                            </svg>
                            <span>Profil Saya</span>
                        </a>

                        {{-- Verifikasi Mahasiswa --}}
                        <a href="{{ route('account.verification') }}"
                            class="group relative flex items-center gap-3 px-6 py-2.5 text-sm transition {{ $isVerification ? 'font-bold text-[#182B30]' : 'font-medium text-[#6B7D82] hover:text-[#182B30]' }}">
                            @if ($isVerification)
                                <span
                                    class="absolute left-0 top-1/2 h-7 w-1 -translate-y-1/2 rounded-r-full bg-[#087F83]"></span>
                            @endif
                            <svg class="h-[18px] w-[18px] shrink-0 transition {{ $isVerification ? 'text-[#087F83]' : 'text-[#89999C] group-hover:text-[#087F83]' }}"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
                                <path d="m9 12 2 2 4-4" />
                            </svg>
                            <span>Verifikasi Mahasiswa</span>
                        </a>
                    </nav>

                @else

                    {{-- MAIN SIDEBAR --}}
                    <div class="mb-2 px-6 text-[10px] font-bold uppercase tracking-[0.16em] text-[#A3B0B3]">
                        Menu Utama
                    </div>

                    <nav class="space-y-1">

                        {{-- Marketplace --}}
                        <a href="{{ route('marketplace.index') }}"
                            class="group relative flex items-center gap-3 px-6 py-2.5 text-sm transition {{ $isMarketplace ? 'font-bold text-[#182B30]' : 'font-medium text-[#6B7D82] hover:text-[#182B30]' }}">
                            @if ($isMarketplace)
                                <span
                                    class="absolute left-0 top-1/2 h-7 w-1 -translate-y-1/2 rounded-r-full bg-[#087F83]"></span>
                            @endif
                            <svg class="h-[18px] w-[18px] shrink-0 transition {{ $isMarketplace ? 'text-[#087F83]' : 'text-[#89999C] group-hover:text-[#087F83]' }}"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                stroke-linecap="round" stroke-linejoin="round">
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
                        <a href="{{ route('account.cart.index') }}"
                            class="group relative flex items-center gap-3 px-6 py-2.5 text-sm transition {{ $isCart ? 'font-bold text-[#182B30]' : 'font-medium text-[#6B7D82] hover:text-[#182B30]' }}">
                            @if ($isCart)
                                <span
                                    class="absolute left-0 top-1/2 h-7 w-1 -translate-y-1/2 rounded-r-full bg-[#087F83]"></span>
                            @endif
                            <svg class="h-[18px] w-[18px] shrink-0 transition {{ $isCart ? 'text-[#087F83]' : 'text-[#89999C] group-hover:text-[#087F83]' }}"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="8" cy="21" r="1" />
                                <circle cx="19" cy="21" r="1" />
                                <path
                                    d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                            </svg>
                            <span>Keranjang</span>
                        </a>

                        {{-- Transaksi --}}
                        <a href="{{ route('account.orders.index') }}"
                            class="group relative flex items-center gap-3 px-6 py-2.5 text-sm transition {{ $isOrders ? 'font-bold text-[#182B30]' : 'font-medium text-[#6B7D82] hover:text-[#182B30]' }}">
                            @if ($isOrders)
                                <span
                                    class="absolute left-0 top-1/2 h-7 w-1 -translate-y-1/2 rounded-r-full bg-[#087F83]"></span>
                            @endif
                            <svg class="h-[18px] w-[18px] shrink-0 transition {{ $isOrders ? 'text-[#087F83]' : 'text-[#89999C] group-hover:text-[#087F83]' }}"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z" />
                                <path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8" />
                                <path d="M12 17.5v-11" />
                            </svg>
                            <span>Transaksi</span>
                        </a>

                        {{-- Pesan --}}
                        <a href="{{ route('account.chat.index') }}"
                            class="group relative flex items-center gap-3 px-6 py-2.5 text-sm transition {{ $isChat ? 'font-bold text-[#182B30]' : 'font-medium text-[#6B7D82] hover:text-[#182B30]' }}">
                            @if ($isChat)
                                <span
                                    class="absolute left-0 top-1/2 h-7 w-1 -translate-y-1/2 rounded-r-full bg-[#087F83]"></span>
                            @endif
                            <svg class="h-[18px] w-[18px] shrink-0 transition {{ $isChat ? 'text-[#087F83]' : 'text-[#89999C] group-hover:text-[#087F83]' }}"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                            </svg>
                            <span>Pesan</span>
                        </a>
                    </nav>

                    {{-- Seller Center --}}
                    @if ($hasStore)
                        <div class="mb-2 mt-6 px-6 text-[10px] font-bold uppercase tracking-[0.16em] text-[#A3B0B3]">
                            Seller Center
                        </div>

                        <nav class="space-y-1">
                            {{-- Toko Saya --}}
                            <a href="{{ route('account.store.show') }}"
                                class="group relative flex items-center gap-3 px-6 py-2.5 text-sm transition {{ $isStore ? 'font-bold text-[#182B30]' : 'font-medium text-[#6B7D82] hover:text-[#182B30]' }}">
                                @if ($isStore)
                                    <span
                                        class="absolute left-0 top-1/2 h-7 w-1 -translate-y-1/2 rounded-r-full bg-[#087F83]"></span>
                                @endif
                                <svg class="h-[18px] w-[18px] shrink-0 transition {{ $isStore ? 'text-[#087F83]' : 'text-[#89999C] group-hover:text-[#087F83]' }}"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                                    <polyline points="9 22 9 12 15 12 15 22" />
                                </svg>
                                <span>Toko Saya</span>
                            </a>

                            {{-- Produk Saya --}}
                            <a href="{{ route('account.products.index') }}"
                                class="group relative flex items-center gap-3 px-6 py-2.5 text-sm transition {{ $isProducts ? 'font-bold text-[#182B30]' : 'font-medium text-[#6B7D82] hover:text-[#182B30]' }}">
                                @if ($isProducts)
                                    <span
                                        class="absolute left-0 top-1/2 h-7 w-1 -translate-y-1/2 rounded-r-full bg-[#087F83]"></span>
                                @endif
                                <svg class="h-[18px] w-[18px] shrink-0 transition {{ $isProducts ? 'text-[#087F83]' : 'text-[#89999C] group-hover:text-[#087F83]' }}"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m7.5 4.27 9 5.15" />
                                    <path
                                        d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                    <path d="m3.3 7 8.7 5 8.7-5" />
                                    <path d="M12 22V12" />
                                </svg>
                                <span>Produk Saya</span>
                            </a>

                            {{-- Tambah Produk --}}
                            <a href="{{ route('account.products.create') }}"
                                class="group relative flex items-center gap-3 px-6 py-2.5 text-sm transition {{ $isProductCreate ? 'font-bold text-[#182B30]' : 'font-medium text-[#6B7D82] hover:text-[#182B30]' }}">
                                @if ($isProductCreate)
                                    <span
                                        class="absolute left-0 top-1/2 h-7 w-1 -translate-y-1/2 rounded-r-full bg-[#087F83]"></span>
                                @endif
                                <svg class="h-[18px] w-[18px] shrink-0 transition {{ $isProductCreate ? 'text-[#087F83]' : 'text-[#89999C] group-hover:text-[#087F83]' }}"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="M8 12h8" />
                                    <path d="M12 8v8" />
                                </svg>
                                <span>Tambah Produk</span>
                            </a>

                            {{-- Pesanan Masuk --}}
                            <a href="{{ route('account.orders.incoming') }}"
                                class="group relative flex items-center gap-3 px-6 py-2.5 text-sm transition {{ $isIncomingOrders ? 'font-bold text-[#182B30]' : 'font-medium text-[#6B7D82] hover:text-[#182B30]' }}">
                                @if ($isIncomingOrders)
                                    <span
                                        class="absolute left-0 top-1/2 h-7 w-1 -translate-y-1/2 rounded-r-full bg-[#087F83]"></span>
                                @endif
                                <svg class="h-[18px] w-[18px] shrink-0 transition {{ $isIncomingOrders ? 'text-[#087F83]' : 'text-[#89999C] group-hover:text-[#087F83]' }}"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                    stroke-linecap="round" stroke-linejoin="round">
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

        {{-- MAIN COLUMN --}}
        <div class="flex min-w-0 flex-1 flex-col p-4 sm:p-5 lg:p-6">

            {{-- TOP HEADER BAR --}}
            <header
                class="sticky top-4 z-40 mb-6 flex items-center justify-between gap-4 rounded-3xl border border-[#E7ECEC] bg-white px-4 py-3 shadow-sm shadow-[#182B30]/[0.03] sm:px-6 sm:py-3.5">

                {{-- Kiri: Toggle Mobile & Breadcrumb/Heading --}}
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button" id="student-sidebar-open" aria-label="Buka menu"
                        class="flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-full border border-[#E7ECEC] bg-[#F8FAFA] text-[#52666A] transition hover:bg-white hover:text-[#087F83] lg:hidden">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <line x1="4" x2="20" y1="6" y2="6" />
                            <line x1="4" x2="20" y1="12" y2="12" />
                            <line x1="4" x2="20" y1="18" y2="18" />
                        </svg>
                    </button>

                    <div class="flex min-w-0 flex-col justify-center gap-0.5">
                        <span class="block text-[11px] font-medium leading-tight text-[#89999C]">
                            Gradexia <span class="mx-1 text-[#CBD5D6]">/</span> {{ $breadcrumbSection }}
                        </span>
                        <h2 class="truncate text-base font-bold leading-tight text-[#182B30]">
                            @yield('page-heading', $defaultHeading)
                        </h2>
                    </div>
                </div>

                {{-- Kanan: Notifikasi & Profile Dropdown --}}
                <div class="flex shrink-0 items-center gap-2 sm:gap-2.5">

                    {{-- Notifikasi Navbar --}}
                    <div class="relative" id="notification-wrapper">

                        <button type="button" id="notification-toggle"
                            class="relative flex h-10 w-10 cursor-pointer items-center justify-center rounded-full border border-[#E7ECEC] bg-[#F8FAFA] text-[#52666A] transition hover:border-[#08BDB5]/40 hover:bg-[#E8F8F6] hover:text-[#087F83]"
                            aria-label="Notifikasi" aria-expanded="false" aria-controls="notification-dropdown">

                            <svg xmlns="http://www.w3.org/2000/svg" class="h-[19px] w-[19px]" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
                                <path d="M10 21h4" />
                            </svg>

                            <span id="notification-navbar-badge"
                                class="{{ $unreadNotificationsCount > 0 ? 'flex' : 'hidden' }} absolute -right-0.5 -top-0.5 h-5 min-w-5 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-bold leading-none text-white ring-2 ring-white">
                                {{ $unreadNotificationsCount > 99 ? '99+' : $unreadNotificationsCount }}
                            </span>

                        </button>

                        {{-- Dropdown Notifikasi (full-width di mobile, hover bridge pt-2.5 di desktop) --}}
                        <div id="notification-dropdown"
                            class="fixed left-4 right-4 top-[5.25rem] z-50 hidden sm:absolute sm:left-auto sm:right-0 sm:top-full sm:w-[360px] sm:pt-2.5">
                            <div
                                class="overflow-hidden rounded-3xl border border-[#E7ECEC] bg-white shadow-xl shadow-[#182B30]/[0.08]">

                                <div class="flex items-center justify-between border-b border-[#F0F4F4] px-5 py-4">
                                    <div class="flex flex-col gap-0.5">
                                        <h3 class="text-sm font-bold leading-tight text-[#182B30]">
                                            Notifikasi
                                        </h3>
                                        <span id="notification-dropdown-count"
                                            class="block text-[11px] font-medium leading-tight text-[#89999C]">
                                            Memuat notifikasi...
                                        </span>
                                    </div>

                                    <a href="{{ route('account.notifications.index') }}"
                                        class="text-xs font-semibold text-[#087F83] transition hover:text-[#08BDB5]">
                                        Lihat semua
                                    </a>
                                </div>

                                <div id="notification-dropdown-list" class="max-h-96 overflow-y-auto">
                                    <div class="p-6 text-center text-sm text-[#89999C]">
                                        Memuat notifikasi...
                                    </div>
                                </div>

                                <a href="{{ route('account.notifications.index') }}"
                                    class="block border-t border-[#F0F4F4] bg-[#F8FAFA] p-3 text-center text-xs font-bold text-[#087F83] transition hover:bg-[#E8F8F6]">
                                    Buka Pusat Notifikasi
                                </a>

                            </div>
                        </div>
                    </div>

                    {{-- Profile Dropdown --}}
                    <div class="relative" id="profile-wrapper">

                        <button type="button" id="profile-toggle"
                            class="flex cursor-pointer items-center gap-2.5 rounded-full border border-[#E7ECEC] bg-white p-1 transition hover:border-[#08BDB5]/40 hover:bg-[#F8FAFA] sm:pr-3.5"
                            aria-label="Menu profil" aria-expanded="false" aria-controls="profile-dropdown">

                            {{-- Avatar --}}
                            <div
                                class="h-8 w-8 shrink-0 overflow-hidden rounded-full border border-[#E7ECEC] bg-[#E8F8F6]">
                                @if ($avatarUrl)
                                    <img src="{{ $avatarUrl }}" alt="Foto profil {{ $userName }}"
                                        class="h-full w-full object-cover"
                                        onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">

                                    <div
                                        class="hidden h-full w-full items-center justify-center text-xs font-bold leading-none text-[#087F83]">
                                        {{ $userInitial }}
                                    </div>
                                @else
                                    <div
                                        class="flex h-full w-full items-center justify-center text-xs font-bold leading-none text-[#087F83]">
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
                                <span class="block text-[10px] font-medium leading-tight text-[#89999C]">
                                    {{ $roleLabel }}
                                </span>
                            </div>

                            {{-- Chevron --}}
                            <svg id="profile-chevron" xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="hidden text-[#89999C] transition-transform duration-200 sm:block">
                                <path d="m6 9 6 6 6-6" />
                            </svg>

                        </button>

                        {{-- Profile Dropdown Content (pt-2.5 sebagai hover bridge agar tidak berkedip) --}}
                        <div id="profile-dropdown"
                            class="absolute right-0 top-full z-50 hidden w-[min(280px,calc(100vw-3rem))] pt-2.5">
                            <div
                                class="overflow-hidden rounded-3xl border border-[#E7ECEC] bg-white shadow-xl shadow-[#182B30]/[0.08]">

                                {{-- Profile Information --}}
                                <div class="border-b border-[#F0F4F4] p-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="h-11 w-11 shrink-0 overflow-hidden rounded-full border border-[#E7ECEC] bg-[#E8F8F6]">
                                            @if ($avatarUrl)
                                                <img src="{{ $avatarUrl }}" alt="Foto profil"
                                                    class="h-full w-full object-cover"
                                                    onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">

                                                <div
                                                    class="hidden h-full w-full items-center justify-center bg-gradient-to-br from-[#08BDB5] to-[#087F83] text-sm font-bold leading-none text-white">
                                                    {{ $userInitial }}
                                                </div>
                                            @else
                                                <div
                                                    class="flex h-full w-full items-center justify-center bg-gradient-to-br from-[#08BDB5] to-[#087F83] text-sm font-bold leading-none text-white">
                                                    {{ $userInitial }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="flex min-w-0 flex-1 flex-col justify-center gap-0.5">
                                            <span class="block truncate text-sm font-bold leading-tight text-[#182B30]">
                                                {{ $userName }}
                                            </span>
                                            <span class="block text-[11px] font-medium leading-tight text-[#89999C]">
                                                {{ $hasStore ? 'Penjual Gradexia' : 'Mahasiswa Gradexia' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                {{-- Account Navigation --}}
                                <div class="space-y-0.5 p-2">

                                    {{-- Dashboard --}}
                                    <a href="{{ route('account.dashboard') }}"
                                        class="flex items-center gap-3 rounded-2xl px-3.5 py-2.5 text-sm transition {{ $isDashboard ? 'bg-[#E8F8F6] font-semibold text-[#087F83]' : 'font-medium text-[#52666A] hover:bg-[#F8FAFA] hover:text-[#182B30]' }}">
                                        <svg class="h-[17px] w-[17px] shrink-0 {{ $isDashboard ? 'text-[#087F83]' : 'text-[#89999C]' }}"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <rect width="7" height="7" x="3" y="3" rx="1.5" />
                                            <rect width="7" height="7" x="14" y="3" rx="1.5" />
                                            <rect width="7" height="7" x="14" y="14" rx="1.5" />
                                            <rect width="7" height="7" x="3" y="14" rx="1.5" />
                                        </svg>
                                        <span>Dashboard</span>
                                    </a>

                                    {{-- Notifications --}}
                                    <a href="{{ route('account.notifications.index') }}"
                                        class="flex items-center justify-between rounded-2xl px-3.5 py-2.5 text-sm transition {{ $isNotifications ? 'bg-[#E8F8F6] font-semibold text-[#087F83]' : 'font-medium text-[#52666A] hover:bg-[#F8FAFA] hover:text-[#182B30]' }}">
                                        <span class="flex items-center gap-3">
                                            <svg class="h-[17px] w-[17px] shrink-0 {{ $isNotifications ? 'text-[#087F83]' : 'text-[#89999C]' }}"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
                                                <path d="M10 21h4" />
                                            </svg>
                                            <span>Notifikasi</span>
                                        </span>

                                        <span id="notification-profile-badge"
                                            class="{{ $unreadNotificationsCount > 0 ? 'flex' : 'hidden' }} items-center justify-center rounded-full bg-red-100 px-2 py-0.5 text-[11px] font-bold leading-none text-red-600">
                                            {{ $unreadNotificationsCount > 99 ? '99+' : $unreadNotificationsCount }}
                                        </span>
                                    </a>

                                </div>

                                {{-- Settings & Logout --}}
                                <div class="space-y-0.5 border-t border-[#F0F4F4] p-2">

                                    {{-- Pengaturan --}}
                                    <a href="{{ route('account.profile.edit') }}"
                                        class="flex items-center gap-3 rounded-2xl px-3.5 py-2.5 text-sm transition {{ $isSettingsPage ? 'bg-[#E8F8F6] font-semibold text-[#087F83]' : 'font-medium text-[#52666A] hover:bg-[#F8FAFA] hover:text-[#182B30]' }}">
                                        <svg class="h-[17px] w-[17px] shrink-0 {{ $isSettingsPage ? 'text-[#087F83]' : 'text-[#89999C]' }}"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="3" />
                                            <path
                                                d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z" />
                                        </svg>
                                        <span>Pengaturan</span>
                                    </a>

                                    {{-- Logout --}}
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf

                                        <button type="submit"
                                            class="flex w-full cursor-pointer items-center gap-3 rounded-2xl px-3.5 py-2.5 text-left text-sm font-semibold text-[#D44D4D] transition hover:bg-[#FDECEC]">
                                            <svg class="h-[17px] w-[17px] shrink-0" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                                <polyline points="16 17 21 12 16 7" />
                                                <line x1="21" x2="9" y1="12" y2="12" />
                                            </svg>
                                            <span>Keluar dari akun</span>
                                        </button>
                                    </form>

                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </header>

            {{-- CONTENT --}}
            <main class="min-w-0 flex-1">
                <div class="mx-auto w-full max-w-7xl">
                    @yield('content')
                </div>
            </main>

            {{-- FOOTER --}}
            <footer
                class="mt-8 flex flex-col items-center justify-between gap-2 border-t border-[#E7ECEC] pt-5 text-xs text-[#89999C] sm:flex-row">
                <span>&copy; {{ date('Y') }} Gradexia. All rights reserved.</span>
                <span class="font-medium text-[#6B7D82]">Student Marketplace</span>
            </footer>

        </div>

    </div>

    {{-- Sidebar, Dropdown & Notification Scripts --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const supportsHover = window.matchMedia('(hover: hover) and (pointer: fine)');

            /*
             * MOBILE SIDEBAR DRAWER
             */
            const sidebar = document.getElementById('student-sidebar');
            const sidebarBackdrop = document.getElementById('student-sidebar-backdrop');
            const sidebarOpen = document.getElementById('student-sidebar-open');
            const sidebarClose = document.getElementById('student-sidebar-close');

            function toggleSidebar(open) {
                if (!sidebar || !sidebarBackdrop) return;
                sidebar.classList.toggle('-translate-x-full', !open);
                sidebarBackdrop.classList.toggle('hidden', !open);
            }

            sidebarOpen?.addEventListener('click', function () {
                toggleSidebar(true);
            });
            sidebarClose?.addEventListener('click', function () {
                toggleSidebar(false);
            });
            sidebarBackdrop?.addEventListener('click', function () {
                toggleSidebar(false);
            });

            /*
             * PROFILE DROPDOWN
             */
            const profileWrapper = document.getElementById('profile-wrapper');
            const profileToggle = document.getElementById('profile-toggle');
            const profileDropdown = document.getElementById('profile-dropdown');
            const profileChevron = document.getElementById('profile-chevron');

            function openProfileDropdown() {
                if (!profileDropdown || !profileToggle) return;
                profileDropdown.classList.remove('hidden');
                profileToggle.setAttribute('aria-expanded', 'true');
                profileChevron?.classList.add('rotate-180');
            }

            function closeProfileDropdown() {
                if (!profileDropdown || !profileToggle) return;
                profileDropdown.classList.add('hidden');
                profileToggle.setAttribute('aria-expanded', 'false');
                profileChevron?.classList.remove('rotate-180');
            }

            /*
             * NOTIFICATION DROPDOWN
             */
            const toggle = document.getElementById('notification-toggle');
            const dropdown = document.getElementById('notification-dropdown');
            const wrapper = document.getElementById('notification-wrapper');
            const list = document.getElementById('notification-dropdown-list');
            const countText = document.getElementById('notification-dropdown-count');

            const navbarBadge = document.getElementById('notification-navbar-badge');
            const profileBadge = document.getElementById('notification-profile-badge');

            const pollUrl = @json(route('account.notifications.poll'));
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

            function updateBadge(element, count) {
                if (!element) return;
                element.textContent = count > 99 ? '99+' : count;
                element.classList.toggle('hidden', count === 0);
                element.classList.toggle('flex', count > 0);
            }

            function createElement(tag, className, text) {
                const element = document.createElement(tag);
                element.className = className;
                element.textContent = text;
                return element;
            }

            function openNotificationDropdown() {
                if (!dropdown || !toggle) return;
                dropdown.classList.remove('hidden');
                toggle.setAttribute('aria-expanded', 'true');
                fetchNotifications();
            }

            function closeNotificationDropdown() {
                if (!dropdown || !toggle) return;
                dropdown.classList.add('hidden');
                toggle.setAttribute('aria-expanded', 'false');
            }

            function renderNotifications(notifications) {
                if (!list) return;
                list.replaceChildren();

                if (!notifications.length) {
                    list.appendChild(
                        createElement(
                            'div',
                            'px-5 py-10 text-center text-sm text-[#89999C]',
                            'Belum ada notifikasi.'
                        )
                    );
                    return;
                }

                notifications.forEach(function (notification) {
                    const item = document.createElement('div');
                    item.className =
                        'border-b border-[#F0F4F4] px-5 py-4 transition last:border-b-0 ' +
                        (notification.is_unread ? 'bg-[#E8F8F6]/50' : 'bg-white hover:bg-[#F8FAFA]');

                    const titleRow = document.createElement('div');
                    titleRow.className = 'flex items-center justify-between gap-2';

                    const title = createElement(
                        'span',
                        'block text-sm font-bold leading-snug text-[#182B30]',
                        notification.title
                    );
                    titleRow.appendChild(title);

                    if (notification.is_unread) {
                        titleRow.appendChild(
                            createElement(
                                'span',
                                'shrink-0 rounded-full border border-[#C6EAE4] bg-[#E8F8F6] px-2 py-0.5 text-[10px] font-bold leading-none text-[#087F83]',
                                'BARU'
                            )
                        );
                    }

                    const message = createElement(
                        'span',
                        'mt-1.5 block text-xs leading-relaxed text-[#6B7D82]',
                        notification.message
                    );

                    const date = createElement(
                        'span',
                        'mt-1.5 block text-[11px] font-medium text-[#89999C]',
                        notification.created_at
                    );

                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = notification.read_url;
                    form.className = 'mt-2.5';

                    const csrf = document.createElement('input');
                    csrf.type = 'hidden';
                    csrf.name = '_token';
                    csrf.value = csrfToken;

                    const button = document.createElement('button');
                    button.type = 'submit';
                    button.className =
                        'cursor-pointer text-xs font-bold text-[#087F83] transition hover:text-[#08BDB5]';
                    button.textContent = 'Lihat detail →';

                    form.append(csrf, button);
                    item.append(titleRow, message, date, form);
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

                    updateBadge(navbarBadge, count);
                    updateBadge(profileBadge, count);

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
                // Desktop: buka saat hover.
                profileWrapper.addEventListener('mouseenter', function () {
                    if (supportsHover.matches) {
                        closeNotificationDropdown();
                        openProfileDropdown();
                    }
                });

                // Desktop: tutup saat cursor keluar.
                profileWrapper.addEventListener('mouseleave', function () {
                    if (supportsHover.matches) {
                        closeProfileDropdown();
                    }
                });

                // Mobile: buka/tutup melalui klik.
                profileToggle.addEventListener('click', function (event) {
                    if (supportsHover.matches) {
                        event.preventDefault();
                        return;
                    }

                    event.stopPropagation();
                    closeNotificationDropdown();

                    if (profileDropdown.classList.contains('hidden')) {
                        openProfileDropdown();
                    } else {
                        closeProfileDropdown();
                    }
                });

                // Tutup setelah memilih menu.
                profileDropdown.querySelectorAll('a').forEach(function (link) {
                    link.addEventListener('click', closeProfileDropdown);
                });
            }

            if (toggle && dropdown && wrapper && list) {
                // Desktop: buka notifikasi saat hover.
                wrapper.addEventListener('mouseenter', function () {
                    if (supportsHover.matches) {
                        closeProfileDropdown();
                        openNotificationDropdown();
                    }
                });

                // Desktop: tutup saat cursor keluar.
                wrapper.addEventListener('mouseleave', function () {
                    if (supportsHover.matches) {
                        closeNotificationDropdown();
                    }
                });

                // Mobile: klik untuk membuka notifikasi.
                toggle.addEventListener('click', function (event) {
                    if (supportsHover.matches) {
                        event.preventDefault();
                        return;
                    }

                    event.stopPropagation();
                    closeProfileDropdown();

                    if (dropdown.classList.contains('hidden')) {
                        openNotificationDropdown();
                    } else {
                        closeNotificationDropdown();
                    }
                });

                // Ambil notifikasi pertama kali.
                fetchNotifications();

                // Polling setiap 10 detik.
                setInterval(function () {
                    if (!document.hidden) {
                        fetchNotifications();
                    }
                }, 10000);

                // Refresh saat tab kembali aktif.
                document.addEventListener('visibilitychange', function () {
                    if (!document.hidden) {
                        fetchNotifications();
                    }
                });
            }

            // Tutup dropdown saat klik di luar.
            document.addEventListener('click', function (event) {
                if (wrapper && !wrapper.contains(event.target)) {
                    closeNotificationDropdown();
                }

                if (profileWrapper && !profileWrapper.contains(event.target)) {
                    closeProfileDropdown();
                }
            });

            // Tutup dropdown & sidebar mobile dengan Escape.
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeNotificationDropdown();
                    closeProfileDropdown();
                    toggleSidebar(false);
                }
            });

            supportsHover.addEventListener('change', function () {
                closeNotificationDropdown();
                closeProfileDropdown();
            });

        });
    </script>

</body>

</html>