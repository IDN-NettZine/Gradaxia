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

        .gx-pop {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: translateY(-4px) scale(0.985);
            transition: opacity .15s ease, transform .15s ease, visibility .15s;
        }

        .gx-pop.is-open {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            transform: translateY(0) scale(1);
        }

        #gx-navbar {
            transition: box-shadow .2s ease, border-color .2s ease;
        }

        #gx-navbar.is-scrolled {
            box-shadow: 0 8px 24px -18px rgba(4, 63, 66, 0.25);
            border-color: #D7E1E1;
        }

        @media (prefers-reduced-motion: reduce) {

            .gx-pop,
            #gx-navbar {
                transition: none !important;
            }
        }
    </style>

    @stack('styles')
</head>

@php
    $user = auth()->user();
    $isAuth = (bool) $user;
    $userName = $user?->name ?? '';
    $userInitial = $isAuth ? strtoupper(mb_substr($userName, 0, 1)) : '';
    $hasStore = $isAuth ? $user->store()->exists() : false;
    $isAdmin = $isAuth ? $user->isAdmin() : false;

    $avatarUrl = $user?->studentProfile?->avatar_path
        ? asset('storage/' . $user->studentProfile->avatar_path)
        : null;

    $cartCount = 0;
    $unreadNotificationsCount = 0;
    $unreadChatCount = 0;

    if ($isAuth) {
        $cartCount = (int) optional($user->cart)->items()->sum('quantity');
        $unreadNotificationsCount = (int) $user->unreadNotifications()->count();
        $unreadChatCount = (int) \App\Models\Message::whereNull('read_at')
            ->where('sender_id', '!=', $user->id)
            ->whereHas('conversation', function ($q) use ($user) {
                $q->where('buyer_id', $user->id)->orWhere('seller_id', $user->id);
            })
            ->count();
    }

    $navCategories = \App\Models\Category::where('is_active', true)->orderBy('name')->take(6)->get();

    $gxCurrentType = (string) request('type', '');
    $gxCurrentCategory = (string) request('category', '');
    $gxSearchValue = (string) request('search', '');

    $gxIsHome = request()->routeIs('home');
    $gxIsAllProducts = request()->routeIs('marketplace.index')
        && !filled(request('type'))
        && !filled(request('category'));
    $gxIsCatActive = filled(request('category'));

    $gxClearSearchUrl = route('marketplace.index', array_filter([
        'type' => request('type'),
        'category' => request('category'),
    ]));

    $gxRoleLabel = $isAdmin ? 'Admin' : ($hasStore ? 'Penjual' : 'Mahasiswa');
    $gxRoleBadgeClass = $isAdmin
        ? 'bg-[#E8F8F6] text-[#087F83]'
        : ($hasStore ? 'bg-[#EFF5F5] text-[#043F42]' : 'bg-[#F3F6F6] text-[#52666A]');

    $gxNavLink = 'relative inline-flex h-16 shrink-0 items-center whitespace-nowrap text-[13.5px] transition-colors';
    $gxNavActive = 'font-semibold text-[#043F42] after:absolute after:inset-x-0 after:bottom-0 after:h-[2px] after:bg-[#087F83]';
    $gxNavIdle = 'font-medium text-[#52666A] hover:text-[#043F42]';
@endphp

<body id="top"
    class="flex min-h-screen flex-col bg-white font-sans text-[#182B30] antialiased selection:bg-[#E0F5F3] selection:text-[#043F42]">

    {{-- ================================================================ --}}
    {{-- TOP ANNOUNCEMENT BAR (tipis & terpusat seperti Voltix) --}}
    {{-- ================================================================ --}}
    <div class="bg-[#043F42] text-[11px] font-medium tracking-[0.01em] text-[#D7E7E6]">
        <div class="mx-auto flex h-8 max-w-7xl items-center justify-center gap-3 px-4 text-center sm:px-6 lg:px-8">
            <span class="truncate">Khusus Mahasiswa Politeknik Caltex Riau</span>
            <span class="hidden text-white/25 sm:inline">|</span>
            <span class="hidden sm:inline">Serah Terima Aman COD Kampus</span>
            <span class="hidden text-white/25 md:inline">|</span>
            <span class="hidden md:inline">Identitas Mahasiswa Terverifikasi</span>
        </div>
    </div>

    {{-- ================================================================ --}}
    {{-- MAIN SINGLE-ROW STICKY NAVBAR --}}
    {{-- ================================================================ --}}
    <header id="gx-navbar" class="sticky top-0 z-40 border-b border-[#E7ECEC] bg-white/95 backdrop-blur-md">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">

            {{-- Left: Mobile Menu Button + Logo --}}
            <div class="flex shrink-0 items-center gap-2.5">
                <button type="button" id="gx-mobile-menu-toggle" aria-label="Buka menu" aria-expanded="false"
                    aria-controls="gx-mobile-menu"
                    class="inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded-lg text-[#2E4348] transition hover:bg-[#F3F6F6] md:hidden">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <line x1="4" x2="20" y1="7" y2="7" />
                        <line x1="4" x2="20" y1="12" y2="12" />
                        <line x1="4" x2="20" y1="17" y2="17" />
                    </svg>
                </button>

                <a href="{{ route('home') }}" class="flex shrink-0 items-center py-1 focus:outline-none">
                    <img src="{{ asset('img/Logo.png') }}" alt="Gradexia"
                        class="h-7 w-auto max-w-[126px] object-contain sm:h-8 sm:max-w-none">
                </a>
            </div>

            {{-- Center-Left: Clean Text Navigation with Active Underline --}}
            <nav aria-label="Navigasi utama" class="hidden items-center gap-5 md:flex lg:gap-6">
                <a href="{{ route('home') }}" class="{{ $gxNavLink }} {{ $gxIsHome ? $gxNavActive : $gxNavIdle }}">
                    Beranda
                </a>
                <a href="{{ route('marketplace.index') }}"
                    class="{{ $gxNavLink }} {{ $gxIsAllProducts ? $gxNavActive : $gxNavIdle }}">
                    Semua Produk
                </a>
                <a href="{{ route('marketplace.index', ['type' => 'goods']) }}"
                    class="{{ $gxNavLink }} {{ $gxCurrentType === 'goods' ? $gxNavActive : $gxNavIdle }}">
                    Barang
                </a>
                <a href="{{ route('marketplace.index', ['type' => 'service']) }}"
                    class="{{ $gxNavLink }} {{ $gxCurrentType === 'service' ? $gxNavActive : $gxNavIdle }}">
                    Jasa
                </a>
                <a href="{{ route('marketplace.index', ['type' => 'bundle']) }}"
                    class="{{ $gxNavLink }} {{ $gxCurrentType === 'bundle' ? $gxNavActive : $gxNavIdle }}">
                    Bundle
                </a>

                @if ($navCategories->isNotEmpty())
                    <div class="relative flex h-16 items-center" id="gx-cat-wrapper">
                        <button type="button" id="gx-cat-toggle" aria-expanded="false" aria-controls="gx-cat-dropdown"
                            class="{{ $gxNavLink }} cursor-pointer gap-1 {{ $gxIsCatActive ? $gxNavActive : $gxNavIdle }}">
                            <span>Kategori</span>
                            <svg data-chevron class="h-3.5 w-3.5 text-[#839599] transition-transform duration-150"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>

                        <div id="gx-cat-dropdown"
                            class="gx-pop absolute left-0 top-full z-50 mt-0 w-56 origin-top-left overflow-hidden rounded-xl border border-[#E0E8E8] bg-white p-1.5 shadow-xl shadow-[#043F42]/[0.1]">
                            @foreach ($navCategories as $navCat)
                                @php $isThisCat = $gxCurrentCategory === (string) $navCat->id; @endphp
                                <a href="{{ route('marketplace.index', ['category' => $navCat->id]) }}"
                                    class="flex items-center justify-between rounded-lg px-3 py-2 text-[13px] transition {{ $isThisCat ? 'bg-[#E8F8F6] font-semibold text-[#087F83]' : 'font-medium text-[#344A4F] hover:bg-[#F4F7F7] hover:text-[#043F42]' }}">
                                    <span class="truncate">{{ $navCat->name }}</span>
                                    <svg class="h-3.5 w-3.5 shrink-0 text-[#9FB0B3]" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m9 18 6-6-6-6" />
                                    </svg>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </nav>

            {{-- Right: Compact Search + Clean Outline Actions --}}
            <div class="flex shrink-0 items-center gap-1 sm:gap-1.5">

                {{-- Search Input (Desktop >= lg) --}}
                <form action="{{ route('marketplace.index') }}" method="GET"
                    class="mr-1.5 hidden w-48 items-center lg:flex xl:w-64">
                    @if (filled(request('type')))
                        <input type="hidden" name="type" value="{{ $gxCurrentType }}">
                    @endif
                    @if (filled(request('category')))
                        <input type="hidden" name="category" value="{{ $gxCurrentCategory }}">
                    @endif

                    <div
                        class="relative flex h-9 w-full items-center rounded-full border border-[#E2EAEA] bg-[#F4F7F7] pl-3.5 pr-2 transition focus-within:border-[#087F83] focus-within:bg-white">
                        <svg class="h-3.5 w-3.5 shrink-0 text-[#7C8F93]" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                        <input type="search" name="search" value="{{ $gxSearchValue }}" placeholder="Cari produk..."
                            class="ml-2 h-full w-full bg-transparent text-[13px] text-[#182B30] placeholder:text-[#839599] outline-none">
                        @if (filled($gxSearchValue))
                            <a href="{{ $gxClearSearchUrl }}" aria-label="Hapus kata kunci"
                                class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full text-[#839599] transition hover:bg-[#E2EAEA] hover:text-[#182B30]">
                                <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M18 6 6 18" />
                                    <path d="m6 6 12 12" />
                                </svg>
                            </a>
                        @endif
                    </div>
                </form>

                @auth
                    {{-- Wishlist --}}
                    @php $isWishlistActive = request()->routeIs('account.wishlist.*'); @endphp
                    <a href="{{ route('account.wishlist.index') }}" title="Wishlist" aria-label="Wishlist"
                        class="relative hidden h-9 w-9 items-center justify-center rounded-full transition sm:inline-flex {{ $isWishlistActive ? 'bg-[#E8F8F6] text-[#087F83]' : 'text-[#2E4348] hover:bg-[#F3F6F6] hover:text-[#087F83]' }}">
                        <svg class="h-[19px] w-[19px]" viewBox="0 0 24 24"
                            fill="{{ $isWishlistActive ? 'currentColor' : 'none' }}" stroke="currentColor"
                            stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                            <path
                                d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                        </svg>
                    </a>

                    {{-- Chat --}}
                    @php $isChatActive = request()->routeIs('account.chat.*'); @endphp
                    <a href="{{ route('account.chat.index') }}" title="Pesan" aria-label="Pesan"
                        class="relative inline-flex h-9 w-9 items-center justify-center rounded-full transition {{ $isChatActive ? 'bg-[#E8F8F6] text-[#087F83]' : 'text-[#2E4348] hover:bg-[#F3F6F6] hover:text-[#087F83]' }}">
                        <svg class="h-[19px] w-[19px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                        </svg>
                        @if ($unreadChatCount > 0)
                            <span
                                class="absolute right-0.5 top-0.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-[#087F83] px-1 text-[9px] font-bold leading-none tabular-nums text-white ring-2 ring-white">
                                {{ $unreadChatCount > 99 ? '99+' : $unreadChatCount }}
                            </span>
                        @endif
                    </a>

                    {{-- Cart --}}
                    @php $isCartActive = request()->routeIs('account.cart.*'); @endphp
                    <a href="{{ route('account.cart.index') }}" title="Keranjang" aria-label="Keranjang"
                        class="relative inline-flex h-9 w-9 items-center justify-center rounded-full transition {{ $isCartActive ? 'bg-[#E8F8F6] text-[#087F83]' : 'text-[#2E4348] hover:bg-[#F3F6F6] hover:text-[#087F83]' }}">
                        <svg class="h-[19px] w-[19px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="8" cy="21" r="1" />
                            <circle cx="19" cy="21" r="1" />
                            <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                        </svg>
                        @if ($cartCount > 0)
                            <span
                                class="absolute right-0.5 top-0.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-[#DC5555] px-1 text-[9px] font-bold leading-none tabular-nums text-white ring-2 ring-white">
                                {{ $cartCount > 99 ? '99+' : $cartCount }}
                            </span>
                        @endif
                    </a>

                    {{-- Notifications Dropdown --}}
                    <div class="relative" id="mp-notif-wrapper">
                        <button type="button" id="mp-notif-toggle" aria-label="Notifikasi" aria-expanded="false"
                            aria-controls="mp-notif-dropdown"
                            class="relative inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded-full text-[#2E4348] transition hover:bg-[#F3F6F6] hover:text-[#087F83]">
                            <svg class="h-[19px] w-[19px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
                                <path d="M10 21h4" />
                            </svg>
                            <span id="mp-notif-badge"
                                class="{{ $unreadNotificationsCount > 0 ? 'flex' : 'hidden' }} absolute right-0.5 top-0.5 h-4 min-w-4 items-center justify-center rounded-full bg-[#DC5555] px-1 text-[9px] font-bold leading-none tabular-nums text-white ring-2 ring-white">
                                {{ $unreadNotificationsCount > 99 ? '99+' : $unreadNotificationsCount }}
                            </span>
                        </button>

                        <div id="mp-notif-dropdown"
                            class="gx-pop fixed inset-x-3 top-[102px] z-50 origin-top sm:absolute sm:inset-x-auto sm:right-0 sm:top-full sm:mt-2 sm:w-[360px] sm:origin-top-right">
                            <div
                                class="overflow-hidden rounded-xl border border-[#DCE5E5] bg-white shadow-xl shadow-[#043F42]/[0.1]">
                                <div class="flex items-center justify-between border-b border-[#EDF1F1] px-4 py-3">
                                    <div>
                                        <p class="text-sm font-bold text-[#182B30]">Notifikasi</p>
                                        <p id="mp-notif-count" class="text-[11px] text-[#7D9195]">Memuat pembaruan...</p>
                                    </div>
                                    <a href="{{ route('account.notifications.index') }}"
                                        class="text-xs font-semibold text-[#087F83] hover:underline">
                                        Lihat semua
                                    </a>
                                </div>
                                <div id="mp-notif-list"
                                    class="gx-scroll max-h-[min(22rem,calc(100vh-12rem))] divide-y divide-[#F0F4F4] overflow-y-auto">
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
                    </div>

                    <span class="mx-1 hidden h-5 w-px bg-[#E7ECEC] sm:block"></span>

                    {{-- User Dropdown --}}
                    <div class="relative" id="mp-profile-wrapper">
                        <button type="button" id="mp-profile-toggle" aria-expanded="false"
                            aria-controls="mp-profile-dropdown"
                            class="flex cursor-pointer items-center gap-2 rounded-full border border-[#E2EAEA] bg-white p-0.5 transition hover:border-[#C5D5D5] sm:pr-2.5">
                            <div class="h-7 w-7 shrink-0 overflow-hidden rounded-full bg-[#043F42] text-white">
                                @if ($avatarUrl)
                                    <img src="{{ $avatarUrl }}" alt="{{ $userName }}" class="h-full w-full object-cover">
                                @else
                                    <div class="flex h-full w-full items-center justify-center text-xs font-bold">
                                        {{ $userInitial }}
                                    </div>
                                @endif
                            </div>
                            <span class="hidden max-w-[96px] truncate text-xs font-semibold text-[#182B30] xl:block">
                                {{ $userName }}
                            </span>
                            <svg data-chevron
                                class="hidden h-3.5 w-3.5 text-[#7D9195] transition-transform duration-150 sm:block"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>

                        <div id="mp-profile-dropdown"
                            class="gx-pop absolute right-0 top-full z-50 mt-2 w-64 origin-top-right overflow-hidden rounded-xl border border-[#DCE5E5] bg-white shadow-xl shadow-[#043F42]/[0.1]">
                            <div class="border-b border-[#EDF1F1] px-4 py-3.5">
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
                                    class="mt-2.5 inline-flex items-center rounded-md px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider {{ $gxRoleBadgeClass }}">
                                    {{ $gxRoleLabel }}
                                </span>
                            </div>

                            <div class="space-y-0.5 p-1.5 text-[13px]">
                                @if ($isAdmin)
                                    <a href="{{ route('admin.dashboard') }}"
                                        class="flex items-center gap-2.5 rounded-lg px-3 py-2 font-semibold text-[#087F83] transition hover:bg-[#E8F8F6]">
                                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                            <rect width="7" height="7" x="3" y="3" rx="1" />
                                            <rect width="7" height="7" x="14" y="3" rx="1" />
                                            <rect width="7" height="7" x="14" y="14" rx="1" />
                                            <rect width="7" height="7" x="3" y="14" rx="1" />
                                        </svg>
                                        <span>Admin Center</span>
                                    </a>
                                @endif
                                <a href="{{ route('account.dashboard') }}"
                                    class="flex items-center gap-2.5 rounded-lg px-3 py-2 font-medium text-[#344A4F] transition hover:bg-[#F4F7F7] hover:text-[#182B30]">
                                    <svg class="h-4 w-4 shrink-0 text-[#839599]" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <rect width="18" height="18" x="3" y="3" rx="2" />
                                        <path d="M9 3v18" />
                                    </svg>
                                    <span>Dashboard Akun</span>
                                </a>
                                <a href="{{ route('account.orders.index') }}"
                                    class="flex items-center gap-2.5 rounded-lg px-3 py-2 font-medium text-[#344A4F] transition hover:bg-[#F4F7F7] hover:text-[#182B30]">
                                    <svg class="h-4 w-4 shrink-0 text-[#839599]" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                        <path d="M3 6h18" />
                                    </svg>
                                    <span>Transaksi Saya</span>
                                </a>
                                <a href="{{ route('account.wishlist.index') }}"
                                    class="flex items-center gap-2.5 rounded-lg px-3 py-2 font-medium text-[#344A4F] transition hover:bg-[#F4F7F7] hover:text-[#182B30]">
                                    <svg class="h-4 w-4 shrink-0 text-[#839599]" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path
                                            d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                                    </svg>
                                    <span>Wishlist</span>
                                </a>
                                @if ($hasStore)
                                    <a href="{{ route('account.store.show') }}"
                                        class="flex items-center gap-2.5 rounded-lg px-3 py-2 font-medium text-[#344A4F] transition hover:bg-[#F4F7F7] hover:text-[#182B30]">
                                        <svg class="h-4 w-4 shrink-0 text-[#839599]" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                                            <polyline points="9 22 9 12 15 12 15 22" />
                                        </svg>
                                        <span>Seller Center</span>
                                    </a>
                                @else
                                    <a href="{{ route('account.store.create') }}"
                                        class="flex items-center gap-2.5 rounded-lg px-3 py-2 font-semibold text-[#087F83] transition hover:bg-[#E8F8F6]">
                                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="10" />
                                            <path d="M8 12h8" />
                                            <path d="M12 8v8" />
                                        </svg>
                                        <span>Buka Toko</span>
                                    </a>
                                @endif
                                <a href="{{ route('account.profile.edit') }}"
                                    class="flex items-center gap-2.5 rounded-lg px-3 py-2 font-medium text-[#344A4F] transition hover:bg-[#F4F7F7] hover:text-[#182B30]">
                                    <svg class="h-4 w-4 shrink-0 text-[#839599]" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="8" r="4" />
                                        <path d="M20 21a8 8 0 0 0-16 0" />
                                    </svg>
                                    <span>Profil &amp; Pengaturan</span>
                                </a>
                            </div>

                            <div class="border-t border-[#EDF1F1] p-1.5">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="flex w-full cursor-pointer items-center gap-2.5 rounded-lg px-3 py-2 text-left text-[13px] font-semibold text-[#C94545] transition hover:bg-[#FDF1F1]">
                                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                            <polyline points="16 17 21 12 16 7" />
                                            <line x1="21" x2="9" y1="12" y2="12" />
                                        </svg>
                                        <span>Keluar</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    {{-- Guest Auth --}}
                    <a href="{{ route('login') }}"
                        class="inline-flex h-9 shrink-0 items-center justify-center whitespace-nowrap rounded-lg px-3 text-[13px] font-semibold text-[#2E4348] transition hover:bg-[#F3F6F6] hover:text-[#043F42]">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                        class="inline-flex h-9 shrink-0 items-center justify-center whitespace-nowrap rounded-lg bg-[#043F42] px-4 text-[13px] font-semibold text-white transition hover:bg-[#087F83]">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>

        {{-- Search Bar (Tablet & Mobile < lg) --}} <div
            class="border-t border-[#EEF2F2] px-4 py-2.5 sm:px-6 lg:hidden">
            <form action="{{ route('marketplace.index') }}" method="GET"
                class="relative mx-auto flex h-9 max-w-2xl items-center rounded-full border border-[#E2EAEA] bg-[#F4F7F7] pl-3.5 pr-1.5 transition focus-within:border-[#087F83] focus-within:bg-white">
                @if (filled(request('type')))
                    <input type="hidden" name="type" value="{{ $gxCurrentType }}">
                @endif
                @if (filled(request('category')))
                    <input type="hidden" name="category" value="{{ $gxCurrentCategory }}">
                @endif
                <svg class="h-4 w-4 shrink-0 text-[#7C8F93]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8" />
                    <path d="m21 21-4.3-4.3" />
                </svg>
                <input type="search" name="search" value="{{ $gxSearchValue }}"
                    placeholder="Cari buku, elektronik, jasa, atau bundle..."
                    class="ml-2 h-full w-full bg-transparent text-sm text-[#182B30] placeholder:text-[#839599] outline-none">
                @if (filled($gxSearchValue))
                    <a href="{{ $gxClearSearchUrl }}" aria-label="Hapus kata kunci"
                        class="mr-1 flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-[#839599] hover:bg-[#E2EAEA]">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </a>
                @endif
                <button type="submit"
                    class="h-7 shrink-0 rounded-full bg-[#043F42] px-3 text-xs font-semibold text-white">
                    Cari
                </button>
            </form>
            </div>

            {{-- Mobile Navigation Drawer --}}
            <div id="gx-mobile-menu" class="hidden border-t border-[#E7ECEC] bg-white px-4 pb-5 pt-3 md:hidden">
                <nav class="space-y-1 text-sm">
                    <a href="{{ route('home') }}"
                        class="block rounded-lg px-3 py-2 font-medium {{ $gxIsHome ? 'bg-[#E8F8F6] font-semibold text-[#087F83]' : 'text-[#2E4348] hover:bg-[#F4F7F7]' }}">
                        Beranda
                    </a>
                    <a href="{{ route('marketplace.index') }}"
                        class="block rounded-lg px-3 py-2 font-medium {{ $gxIsAllProducts ? 'bg-[#E8F8F6] font-semibold text-[#087F83]' : 'text-[#2E4348] hover:bg-[#F4F7F7]' }}">
                        Semua Produk
                    </a>
                    <a href="{{ route('marketplace.index', ['type' => 'goods']) }}"
                        class="block rounded-lg px-3 py-2 font-medium {{ $gxCurrentType === 'goods' ? 'bg-[#E8F8F6] font-semibold text-[#087F83]' : 'text-[#2E4348] hover:bg-[#F4F7F7]' }}">
                        Barang Kampus
                    </a>
                    <a href="{{ route('marketplace.index', ['type' => 'service']) }}"
                        class="block rounded-lg px-3 py-2 font-medium {{ $gxCurrentType === 'service' ? 'bg-[#E8F8F6] font-semibold text-[#087F83]' : 'text-[#2E4348] hover:bg-[#F4F7F7]' }}">
                        Jasa &amp; Layanan
                    </a>
                    <a href="{{ route('marketplace.index', ['type' => 'bundle']) }}"
                        class="block rounded-lg px-3 py-2 font-medium {{ $gxCurrentType === 'bundle' ? 'bg-[#E8F8F6] font-semibold text-[#087F83]' : 'text-[#2E4348] hover:bg-[#F4F7F7]' }}">
                        Paket Bundle
                    </a>
                </nav>

                @if ($navCategories->isNotEmpty())
                    <div class="mt-4 border-t border-[#EEF2F2] pt-3">
                        <p class="px-3 text-[11px] font-bold uppercase tracking-[0.12em] text-[#839599]">Kategori</p>
                        <div class="mt-2 grid grid-cols-2 gap-1.5">
                            @foreach ($navCategories as $navCat)
                                <a href="{{ route('marketplace.index', ['category' => $navCat->id]) }}"
                                    class="truncate rounded-lg px-3 py-2 text-xs font-medium {{ $gxCurrentCategory === (string) $navCat->id ? 'bg-[#E8F8F6] font-semibold text-[#087F83]' : 'bg-[#F4F7F7] text-[#344A4F]' }}">
                                    {{ $navCat->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
    </header>

    {{-- ================================================================ --}}
    {{-- FLASH MESSAGES --}}
    {{-- ================================================================ --}}
    @if (session('success') || session('error') || session('warning'))
        <div class="mx-auto w-full max-w-7xl space-y-2.5 px-4 pt-5 sm:px-6 lg:px-8">
            @if (session('success'))
                <div data-flash role="status"
                    class="flex items-start justify-between gap-3 rounded-xl border border-[#C3E6E2] bg-[#EDF8F6] px-4 py-3 text-sm font-medium text-[#06686C] transition duration-200">
                    <span>{{ session('success') }}</span>
                    <button type="button" data-dismiss-flash aria-label="Tutup"
                        class="cursor-pointer text-[#087F83] opacity-70 hover:opacity-100">&times;</button>
                </div>
            @endif
            @if (session('error'))
                <div data-flash role="alert"
                    class="flex items-start justify-between gap-3 rounded-xl border border-[#F3C6C6] bg-[#FDF1F1] px-4 py-3 text-sm font-medium text-[#B83B3B] transition duration-200">
                    <span>{{ session('error') }}</span>
                    <button type="button" data-dismiss-flash aria-label="Tutup"
                        class="cursor-pointer text-[#B83B3B] opacity-70 hover:opacity-100">&times;</button>
                </div>
            @endif
            @if (session('warning'))
                <div data-flash role="alert"
                    class="flex items-start justify-between gap-3 rounded-xl border border-[#F0D9AC] bg-[#FEF8EC] px-4 py-3 text-sm font-medium text-[#9A6A16] transition duration-200">
                    <span>{{ session('warning') }}</span>
                    <button type="button" data-dismiss-flash aria-label="Tutup"
                        class="cursor-pointer text-[#9A6A16] opacity-70 hover:opacity-100">&times;</button>
                </div>
            @endif
        </div>
    @endif

    {{-- ================================================================ --}}
    {{-- MAIN CONTENT --}}
    {{-- ================================================================ --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- ================================================================ --}}
    {{-- TRUST BAR (pola Voltix: 3 kolom rata di atas CTA strip) --}}
    {{-- ================================================================ --}}
    <section class="mt-16 border-y border-[#E7EFEF] bg-[#F5F8F8]">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-6 px-4 py-8 sm:grid-cols-3 sm:px-6 lg:px-8">
            <div class="flex items-center gap-3.5 sm:justify-center">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#E8F8F6] text-[#087F83]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                        <circle cx="12" cy="10" r="3" />
                    </svg>
                </div>
                <div>
                    <p class="text-[13px] font-bold text-[#182B30]">COD Aman Kampus</p>
                    <p class="text-xs text-[#64787C]">Serah terima langsung di area PCR</p>
                </div>
            </div>

            <div class="flex items-center gap-3.5 sm:justify-center">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#E8F8F6] text-[#087F83]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10" />
                        <path d="m9 12 2 2 4-4" />
                    </svg>
                </div>
                <div>
                    <p class="text-[13px] font-bold text-[#182B30]">Mahasiswa Terverifikasi</p>
                    <p class="text-xs text-[#64787C]">Identitas penjual &amp; pembeli terdata</p>
                </div>
            </div>

            <div class="flex items-center gap-3.5 sm:justify-center">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#E8F8F6] text-[#087F83]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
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
    {{-- COMMUNITY / SELLER CTA STRIP (pola Voltix Community bar) --}}
    {{-- ================================================================ --}}
    <section class="bg-white py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div
                class="flex flex-col items-start justify-between gap-5 rounded-2xl border border-[#E2ECEC] bg-[#EFF5F5] px-6 py-6 sm:flex-row sm:items-center sm:px-8">
                <div class="flex items-start gap-4 sm:items-center">
                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white text-[#087F83] shadow-sm">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="m22 2-7 20-4-9-9-4Z" />
                            <path d="M22 2 11 13" />
                        </svg>
                    </div>
                    <div>
                        @auth
                            @if ($hasStore)
                                <h2 class="text-base font-bold text-[#182B30]">Kelola tokomu di Seller Center</h2>
                                <p class="mt-0.5 text-xs text-[#52666A] sm:text-[13px]">Pantau pesanan masuk, stok barang, dan
                                    ulasan pembeli dari satu dashboard.</p>
                            @else
                                <h2 class="text-base font-bold text-[#182B30]">Gabung jadi penjual di Gradexia</h2>
                                <p class="mt-0.5 text-xs text-[#52666A] sm:text-[13px]">Punya barang bekas, karya, atau jasa
                                    kuliah? Buka toko gratis khusus mahasiswa PCR.</p>
                            @endif
                        @else
                            <h2 class="text-base font-bold text-[#182B30]">Gabung Komunitas Gradexia</h2>
                            <p class="mt-0.5 text-xs text-[#52666A] sm:text-[13px]">Belanja kebutuhan kuliah lebih hemat dan
                                jual barangmu langsung ke sesama mahasiswa PCR.</p>
                        @endauth
                    </div>
                </div>

                <div class="flex shrink-0 items-center gap-2.5">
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
    {{-- FOOTER (flat, bersih, mempertahankan warna dasar #043F42) --}}
    {{-- ================================================================ --}}
    <footer class="bg-[#043F42] text-[#B4CECC]">
        <div class="mx-auto max-w-7xl px-4 pb-8 pt-12 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-10 md:grid-cols-12">

                <div class="md:col-span-5">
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

                <div class="md:col-span-2">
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

                <div class="md:col-span-2">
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

                <div class="md:col-span-3">
                    <h3 class="text-[11px] font-bold uppercase tracking-[0.14em] text-white">Akun &amp; Kampus</h3>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        @auth
                            <li><a href="{{ route('account.dashboard') }}" class="transition hover:text-white">Dashboard
                                    Akun</a></li>
                            <li><a href="{{ route('account.verification') }}" class="transition hover:text-white">Verifikasi
                                    Mahasiswa</a></li>
                            <li><a href="{{ route('account.orders.index') }}" class="transition hover:text-white">Riwayat
                                    Transaksi</a></li>
                        @else
                            <li><a href="{{ route('login') }}" class="transition hover:text-white">Masuk ke Akun</a></li>
                            <li><a href="{{ route('register') }}" class="transition hover:text-white">Daftar Mahasiswa</a>
                            </li>
                        @endauth
                        <li class="pt-1 text-xs text-[#7E9F9D]">Politeknik Caltex Riau &middot; Pekanbaru</li>
                    </ul>
                </div>

            </div>

            <div
                class="mt-10 flex flex-col items-center justify-between gap-3 border-t border-white/10 pt-6 text-xs text-[#89AAA8] sm:flex-row">
                <span>&copy; {{ date('Y') }} Gradexia — Student Marketplace.</span>
                <span>COD Aman &middot; Identitas Mahasiswa Terverifikasi</span>
            </div>
        </div>
    </footer>

    {{-- ================================================================ --}}
    {{-- GLOBAL UI SCRIPT --}}
    {{-- ================================================================ --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const navbar = document.getElementById('gx-navbar');
            if (navbar) {
                const syncHeader = () => navbar.classList.toggle('is-scrolled', window.scrollY > 8);
                syncHeader();
                window.addEventListener('scroll', syncHeader, { passive: true });
            }

            document.querySelectorAll('[data-dismiss-flash]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const alertEl = btn.closest('[data-flash]');
                    if (!alertEl) return;
                    alertEl.classList.add('opacity-0', '-translate-y-1', 'pointer-events-none');
                    setTimeout(() => alertEl.remove(), 200);
                });
            });

            // Mobile navigation drawer
            const mobileToggle = document.getElementById('gx-mobile-menu-toggle');
            const mobileMenu = document.getElementById('gx-mobile-menu');
            mobileToggle?.addEventListener('click', function () {
                const willOpen = mobileMenu.classList.contains('hidden');
                mobileMenu.classList.toggle('hidden', !willOpen);
                mobileToggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            });

            // Desktop Kategori dropdown
            const catWrapper = document.getElementById('gx-cat-wrapper');
            const catToggle = document.getElementById('gx-cat-toggle');
            const catDropdown = document.getElementById('gx-cat-dropdown');

            function setCatOpen(open) {
                if (!catDropdown || !catToggle) return;
                catDropdown.classList.toggle('is-open', open);
                catToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                const chevron = catToggle.querySelector('[data-chevron]');
                if (chevron) chevron.classList.toggle('rotate-180', open);
            }

            catToggle?.addEventListener('click', function (e) {
                e.stopPropagation();
                const willOpen = !catDropdown.classList.contains('is-open');
                if (willOpen) {
                    document.dispatchEvent(new CustomEvent('gx:close-menus', { detail: 'cat' }));
                }
                setCatOpen(willOpen);
            });

            document.addEventListener('gx:close-menus', function (e) {
                if (e.detail !== 'cat') setCatOpen(false);
            });

            document.addEventListener('click', function (e) {
                if (catWrapper && !catWrapper.contains(e.target)) setCatOpen(false);
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') setCatOpen(false);
            });
        });
    </script>

    @auth
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const profileWrapper = document.getElementById('mp-profile-wrapper');
                const profileToggle = document.getElementById('mp-profile-toggle');
                const profileDropdown = document.getElementById('mp-profile-dropdown');

                const notifWrapper = document.getElementById('mp-notif-wrapper');
                const notifToggle = document.getElementById('mp-notif-toggle');
                const notifDropdown = document.getElementById('mp-notif-dropdown');
                const notifList = document.getElementById('mp-notif-list');
                const notifCount = document.getElementById('mp-notif-count');
                const notifBadge = document.getElementById('mp-notif-badge');

                const pollUrl = @json(route('account.notifications.poll'));
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

                function setMenu(dropdown, trigger, open) {
                    if (!dropdown || !trigger) return;
                    dropdown.classList.toggle('is-open', open);
                    trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
                    const chevron = trigger.querySelector('[data-chevron]');
                    if (chevron) chevron.classList.toggle('rotate-180', open);
                }

                profileToggle?.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const willOpen = !profileDropdown.classList.contains('is-open');
                    document.dispatchEvent(new CustomEvent('gx:close-menus', { detail: 'profile' }));
                    setMenu(notifDropdown, notifToggle, false);
                    setMenu(profileDropdown, profileToggle, willOpen);
                });

                notifToggle?.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const willOpen = !notifDropdown.classList.contains('is-open');
                    document.dispatchEvent(new CustomEvent('gx:close-menus', { detail: 'notif' }));
                    setMenu(profileDropdown, profileToggle, false);
                    setMenu(notifDropdown, notifToggle, willOpen);
                    if (willOpen) fetchNotifications();
                });

                document.addEventListener('gx:close-menus', function (e) {
                    if (e.detail !== 'profile') setMenu(profileDropdown, profileToggle, false);
                    if (e.detail !== 'notif') setMenu(notifDropdown, notifToggle, false);
                });

                document.addEventListener('click', function (e) {
                    if (profileWrapper && !profileWrapper.contains(e.target)) {
                        setMenu(profileDropdown, profileToggle, false);
                    }
                    if (notifWrapper && !notifWrapper.contains(e.target)) {
                        setMenu(notifDropdown, notifToggle, false);
                    }
                });

                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape') {
                        setMenu(profileDropdown, profileToggle, false);
                        setMenu(notifDropdown, notifToggle, false);
                    }
                });

                function el(tag, className, text) {
                    const node = document.createElement(tag);
                    node.className = className;
                    if (text !== undefined) node.textContent = text;
                    return node;
                }

                async function fetchNotifications() {
                    try {
                        const res = await fetch(pollUrl, {
                            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                            credentials: 'same-origin'
                        });
                        if (!res.ok) return;
                        const data = await res.json();
                        const count = Number(data.unread_count) || 0;

                        if (notifBadge) {
                            notifBadge.textContent = count > 99 ? '99+' : count;
                            notifBadge.classList.toggle('hidden', count === 0);
                            notifBadge.classList.toggle('flex', count > 0);
                        }
                        if (notifCount) {
                            notifCount.textContent = count > 0 ? `${count} belum dibaca` : 'Semua sudah dibaca';
                        }
                        if (!notifList) return;

                        notifList.replaceChildren();
                        const items = data.notifications || [];
                        if (!items.length) {
                            const empty = el('div', 'px-5 py-8 text-center');
                            empty.append(
                                el('p', 'text-xs font-bold text-[#182B30]', 'Belum ada notifikasi'),
                                el('p', 'mt-1 text-[11px] text-[#839599]', 'Pembaruan pesanan & pesan akan muncul di sini.')
                            );
                            notifList.appendChild(empty);
                            return;
                        }

                        items.forEach(function (n) {
                            const row = el(
                                'div',
                                'flex gap-3 px-4 py-3.5 transition ' + (n.is_unread ? 'bg-[#F2FAF9] hover:bg-[#E8F8F6]' : 'bg-white hover:bg-[#F7F9F9]')
                            );
                            const dot = el(
                                'span',
                                'mt-1.5 h-2 w-2 shrink-0 rounded-full ' + (n.is_unread ? 'bg-[#08BDB5]' : 'bg-[#DCE5E5]')
                            );
                            const body = el('div', 'min-w-0 flex-1');
                            const title = el('p', 'text-xs font-bold text-[#182B30]', n.title);
                            const msg = el('p', 'mt-1 text-xs leading-relaxed text-[#52666A]', n.message);
                            const meta = el('div', 'mt-2 flex items-center justify-between gap-2');
                            const time = el('span', 'text-[10px] font-medium text-[#839599]', n.created_at);

                            const form = document.createElement('form');
                            form.method = 'POST';
                            form.action = n.read_url;
                            const token = document.createElement('input');
                            token.type = 'hidden';
                            token.name = '_token';
                            token.value = csrfToken;
                            const btn = el(
                                'button',
                                'cursor-pointer text-[11px] font-semibold text-[#087F83] hover:underline',
                                'Lihat detail →'
                            );
                            btn.type = 'submit';
                            form.append(token, btn);

                            meta.append(time, form);
                            body.append(title, msg, meta);
                            row.append(dot, body);
                            notifList.appendChild(row);
                        });
                    } catch (_) { }
                }

                fetchNotifications();
                setInterval(function () {
                    if (!document.hidden) fetchNotifications();
                }, 15000);
            });
        </script>
    @endauth

    @stack('scripts')
</body>

</html>