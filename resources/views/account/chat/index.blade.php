@extends('layouts.student')

@section('title', 'Pesan')
@section('page-heading', 'Pesan')

@section('content')

    @php
        $totalConversations = method_exists($conversations, 'total')
            ? $conversations->total()
            : $conversations->count();

        $pageItems = method_exists($conversations, 'getCollection')
            ? $conversations->getCollection()
            : collect($conversations);

        $pageItemsCount = $pageItems->count();
        $unreadConversationsCount = $pageItems->filter(fn($c) => ($c->unread_count ?? 0) > 0)->count();
        $totalUnreadMessages = (int) $pageItems->sum(fn($c) => (int) ($c->unread_count ?? 0));

        $firstItem = method_exists($conversations, 'firstItem') ? $conversations->firstItem() : null;
        $lastItem = method_exists($conversations, 'lastItem') ? $conversations->lastItem() : null;
        $isPaginated = method_exists($conversations, 'hasPages') && $conversations->hasPages();

        $defaultRangeText =
            $firstItem && $lastItem
                ? "Menampilkan {$firstItem}\u{2013}{$lastItem} dari {$totalConversations}"
                : "{$totalConversations} percakapan";
    @endphp

    <style>
        /* ============================================================== */
        /* SCOPED CHAT INDEX STYLES & SMOOTH ANIMATIONS                   */
        /* ============================================================== */
        #gx-chat-root {
            --gx-c-ease: cubic-bezier(0.22, 1, 0.36, 1);
            --gx-c-spring: cubic-bezier(0.16, 1, 0.3, 1);
            overflow-x: clip;
        }

        /* Ambient drift halus pada orb header */
        @keyframes gxChatDriftA {

            0%,
            100% {
                transform: translate3d(0, 0, 0) scale(1);
            }

            50% {
                transform: translate3d(-12px, 10px, 0) scale(1.06);
            }
        }

        @keyframes gxChatDriftB {

            0%,
            100% {
                transform: translate3d(0, 0, 0) scale(1);
            }

            50% {
                transform: translate3d(14px, -8px, 0) scale(1.08);
            }
        }

        /* Dot status hidup halus */
        @keyframes gxChatPulseDot {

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

        /* Ikon pesan mengambang halus pada state kosong */
        @keyframes gxChatFloat {

            0%,
            100% {
                transform: translate3d(0, 0, 0);
            }

            50% {
                transform: translate3d(0, -8px, 0);
            }
        }

        /* Ring denyut halus di sekitar ikon pesan kosong */
        @keyframes gxChatRing {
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
        @keyframes gxChatItemIn {
            from {
                opacity: 0;
                transform: translate3d(0, 10px, 0);
            }

            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        .gx-c-orb-a {
            animation: gxChatDriftA 13s ease-in-out infinite;
        }

        .gx-c-orb-b {
            animation: gxChatDriftB 16s ease-in-out infinite;
        }

        .gx-c-dot-pulse {
            animation: gxChatPulseDot 2.6s ease-in-out infinite;
        }

        .gx-c-float {
            animation: gxChatFloat 3.6s ease-in-out infinite;
        }

        .gx-c-empty-ring {
            animation: gxChatRing 2.8s var(--gx-c-ease) infinite;
        }

        @media (prefers-reduced-motion: no-preference) {
            #gx-chat-header .gx-c-hitem {
                animation: gxChatItemIn 0.50s var(--gx-c-ease) backwards;
            }

            #gx-chat-header .gx-c-hitem[data-h-i="1"] {
                animation-delay: 0.05s;
            }

            #gx-chat-header .gx-c-hitem[data-h-i="2"] {
                animation-delay: 0.11s;
            }

            #gx-chat-header .gx-c-hitem[data-h-i="3"] {
                animation-delay: 0.16s;
            }

            #gx-chat-header .gx-c-hitem[data-h-i="4"] {
                animation-delay: 0.21s;
            }
        }

        /* Slide-in reveal (aktif hanya setelah JS siap -> fallback 100% aman) */
        #gx-chat-root.gx-c-anim-ready .gx-c-reveal:not(.gx-c-settled) {
            opacity: 0;
            transform: translate3d(0, 22px, 0) scale(0.99);
            will-change: opacity, transform;
            transition-property: opacity, transform !important;
            transition-duration: 0.60s, 0.72s !important;
            transition-timing-function: var(--gx-c-ease), var(--gx-c-spring) !important;
        }

        #gx-chat-root.gx-c-anim-ready .gx-c-reveal[data-c-reveal="down"]:not(.gx-c-settled) {
            transform: translate3d(0, -16px, 0) scale(0.99);
        }

        #gx-chat-root.gx-c-anim-ready .gx-c-reveal[data-c-reveal="row"]:not(.gx-c-settled) {
            transform: translate3d(0, 16px, 0);
            transition-duration: 0.48s, 0.58s !important;
        }

        #gx-chat-root.gx-c-anim-ready .gx-c-reveal[data-c-reveal="scale"]:not(.gx-c-settled) {
            transform: translate3d(0, 18px, 0) scale(0.965);
        }

        /* Diletakkan setelah modifier arah supaya selalu menang saat .gx-c-in aktif */
        #gx-chat-root.gx-c-anim-ready .gx-c-reveal.gx-c-in:not(.gx-c-settled) {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        /* Shimmer sweep halus pada tombol utama saat hover */
        .gx-c-btn-sheen {
            position: relative;
            overflow: hidden;
        }

        .gx-c-btn-sheen::after {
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

        .gx-c-btn-sheen:hover::after {
            transform: translate3d(120%, 0, 0);
        }

        /* Styling selaras untuk pagination bawaan Laravel */
        #gx-chat-pagination p {
            color: #64787C !important;
            font-size: 0.75rem !important;
        }

        #gx-chat-pagination p span {
            color: #043F42 !important;
            font-weight: 700 !important;
            font-variant-numeric: tabular-nums;
        }

        #gx-chat-pagination a,
        #gx-chat-pagination span[aria-current="page"]>span,
        #gx-chat-pagination span[aria-disabled="true"]>span {
            border-color: #DCE5E5 !important;
            border-radius: 0.625rem !important;
            font-size: 0.8125rem !important;
            font-variant-numeric: tabular-nums;
            transition:
                background-color 0.2s var(--gx-c-ease),
                border-color 0.2s var(--gx-c-ease),
                color 0.2s var(--gx-c-ease);
        }

        #gx-chat-pagination a {
            background-color: #FFFFFF !important;
            color: #2E4348 !important;
        }

        #gx-chat-pagination a:hover {
            background-color: #E8F8F6 !important;
            border-color: #C3E6E2 !important;
            color: #043F42 !important;
        }

        #gx-chat-pagination span[aria-current="page"]>span {
            background-color: #043F42 !important;
            border-color: #043F42 !important;
            color: #FFFFFF !important;
            font-weight: 700 !important;
        }

        #gx-chat-pagination span[aria-disabled="true"]>span {
            background-color: #F5F8F8 !important;
            color: #9FB0B3 !important;
        }

        @media (prefers-reduced-motion: reduce) {
            #gx-chat-root.gx-c-anim-ready .gx-c-reveal:not(.gx-c-settled) {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
                will-change: auto !important;
            }

            .gx-c-orb-a,
            .gx-c-orb-b,
            .gx-c-dot-pulse,
            .gx-c-float,
            .gx-c-empty-ring,
            #gx-chat-header .gx-c-hitem {
                animation: none !important;
            }

            .gx-c-btn-sheen::after {
                display: none !important;
            }
        }
    </style>

    <div id="gx-chat-root" data-no-reveal class="min-w-0 w-full space-y-5 sm:space-y-6">

        {{-- ============================================================ --}}
        {{-- HEADER PESAN (serasi dengan Keranjang, Pengaturan & Notif)   --}}
        {{-- ============================================================ --}}
        <header id="gx-chat-header" data-c-reveal="down"
            class="gx-c-reveal relative overflow-hidden rounded-2xl border border-[#DCE8E8] bg-[#EFF5F5] px-5 py-5 sm:px-7 sm:py-6">

            {{-- Dekorasi latar halus --}}
            <div aria-hidden="true"
                class="gx-c-orb-a pointer-events-none absolute -right-14 -top-14 h-48 w-48 rounded-full bg-[#08BDB5]/[0.13] blur-2xl">
            </div>
            <div aria-hidden="true"
                class="gx-c-orb-b pointer-events-none absolute -bottom-16 left-1/3 h-36 w-36 rounded-full bg-[#087F83]/[0.07] blur-2xl">
            </div>
            <div aria-hidden="true"
                class="pointer-events-none absolute inset-y-0 right-0 hidden w-56 opacity-[0.26] sm:block"
                style="background-image: radial-gradient(circle at 1px 1px, #087F83 1px, transparent 0); background-size: 18px 18px; -webkit-mask-image: linear-gradient(to left, rgba(0,0,0,0.85), transparent); mask-image: linear-gradient(to left, rgba(0,0,0,0.85), transparent);">
            </div>

            <div class="relative z-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div class="min-w-0">
                    <div data-h-i="1"
                        class="gx-c-hitem mb-2.5 inline-flex items-center gap-2 rounded-full border border-[#C3E6E2] bg-white/85 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.16em] text-[#087F83] backdrop-blur-sm">
                        <span class="gx-c-dot-pulse h-1.5 w-1.5 rounded-full bg-[#08BDB5]" aria-hidden="true"></span>
                        Gradexia Chat
                    </div>

                    <h1 data-h-i="2"
                        class="gx-c-hitem font-heading text-2xl font-extrabold tracking-tight text-[#182B30] sm:text-3xl">
                        Pesan<span class="text-[#08BDB5]">.</span>
                    </h1>

                    <p data-h-i="3" class="gx-c-hitem mt-1.5 max-w-xl text-sm leading-relaxed text-[#52666A]">
                        Komunikasi langsung dengan pembeli dan penjual untuk koordinasi produk maupun pertemuan di
                        Gradexia.
                    </p>
                </div>

                @if ($totalConversations > 0)
                    <div data-h-i="4" class="gx-c-hitem flex shrink-0 flex-wrap items-center gap-2.5">
                        <div
                            class="inline-flex h-10 items-center gap-2 rounded-full border border-[#CFDCDC] bg-white/95 px-4 text-xs font-semibold tabular-nums text-[#2E4348] shadow-sm shadow-[#043F42]/[0.04] backdrop-blur-sm">
                            <svg class="h-4 w-4 text-[#087F83]" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.95" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                            </svg>
                            <span><strong class="text-[#043F42]">{{ $totalConversations }}</strong> percakapan</span>
                        </div>

                        @if ($totalUnreadMessages > 0)
                            <div
                                class="inline-flex h-10 items-center gap-2 rounded-full border border-[#C3E6E2] bg-[#E8F8F6] px-4 text-xs font-semibold tabular-nums text-[#043F42] shadow-sm shadow-[#043F42]/[0.04]">
                                <span class="gx-c-dot-pulse h-2 w-2 rounded-full bg-[#08BDB5]" aria-hidden="true"></span>
                                <span>
                                    <strong
                                        class="text-[#043F42]">{{ $totalUnreadMessages > 99 ? '99+' : $totalUnreadMessages }}</strong>
                                    belum dibaca
                                </span>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </header>

        {{-- ============================================================ --}}
        {{-- DAFTAR PERCAKAPAN                                            --}}
        {{-- ============================================================ --}}
        @if ($conversations->isEmpty())

            {{-- Tampilan Kosong --}}
            <section data-c-reveal="scale"
                class="gx-c-reveal flex flex-col items-center justify-center rounded-2xl border border-[#DCE5E5] bg-white px-6 py-16 text-center shadow-sm shadow-[#043F42]/[0.03] sm:py-20">

                <div class="relative mb-6 flex h-20 w-20 items-center justify-center">
                    <span aria-hidden="true"
                        class="gx-c-empty-ring absolute inset-0 rounded-2xl border border-[#08BDB5]/40"></span>
                    <div
                        class="gx-c-float relative flex h-20 w-20 items-center justify-center rounded-2xl border border-[#C3E6E2] bg-[#E8F8F6] text-[#087F83]">
                        <svg class="h-9 w-9" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                            <path d="M8 10h.01" />
                            <path d="M12 10h.01" />
                            <path d="M16 10h.01" />
                        </svg>
                    </div>
                </div>

                <h2 class="font-heading text-xl font-extrabold tracking-tight text-[#182B30] sm:text-2xl">
                    Belum Ada Percakapan<span class="text-[#08BDB5]">.</span>
                </h2>

                <p class="mt-2 max-w-sm text-sm leading-relaxed text-[#64787C]">
                    Mulai percakapan melalui halaman produk di marketplace untuk bertanya atau berkoordinasi dengan
                    penjual.
                </p>

                <a href="{{ route('marketplace.index') }}"
                    class="gx-c-btn-sheen group mt-7 inline-flex h-11 items-center gap-2 rounded-full bg-[#043F42] px-7 text-sm font-semibold text-white shadow-sm outline-none transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#087F83] hover:shadow-md hover:shadow-[#043F42]/20 focus-visible:ring-2 focus-visible:ring-[#087F83]/40">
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
            <section data-c-reveal="up"
                class="gx-c-reveal overflow-hidden rounded-2xl border border-[#DCE5E5] bg-white shadow-sm shadow-[#043F42]/[0.03]">

                {{-- Bar Info Daftar --}}
                <div
                    class="flex flex-wrap items-center justify-between gap-3 border-b border-[#EDF1F1] bg-[#F5F8F8] px-5 py-3.5 sm:px-6">
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold uppercase tracking-[0.12em] text-[#52666A]">
                            Daftar Percakapan
                        </span>
                        <span
                            class="inline-flex items-center rounded-full border border-[#DCE5E5] bg-white px-2.5 py-0.5 text-[11px] font-bold tabular-nums text-[#043F42]">
                            {{ $totalConversations }}
                        </span>
                    </div>

                    <span id="chat-visible-info" aria-live="polite" data-default-text="{{ $defaultRangeText }}"
                        data-page-count="{{ $pageItemsCount }}" data-paginated="{{ $isPaginated ? '1' : '0' }}"
                        class="text-xs font-medium tabular-nums text-[#7D9195]">
                        {{ $defaultRangeText }}
                    </span>
                </div>

                {{-- Toolbar Pencarian & Filter (Client-Side pada Halaman Aktif) --}}
                <div
                    class="flex flex-col gap-3 border-b border-[#EDF1F1] bg-white px-4 py-3.5 sm:px-6 lg:flex-row lg:items-center lg:justify-between">

                    {{-- Search Input --}}
                    <div
                        class="group relative flex flex-1 items-center rounded-full border border-[#DCE5E5] bg-[#F5F8F8] px-4 py-2 transition-all duration-200 focus-within:border-[#087F83] focus-within:bg-white focus-within:ring-2 focus-within:ring-[#087F83]/15 lg:max-w-md">
                        <svg class="h-4 w-4 shrink-0 text-[#839599] transition-colors duration-200 group-focus-within:text-[#087F83]"
                            aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>

                        <input id="chat-search-input" type="text" aria-label="Cari nama, produk, atau isi pesan"
                            placeholder="Cari nama, produk, atau isi pesan..."
                            class="ml-2.5 w-full bg-transparent text-xs font-medium text-[#182B30] placeholder:font-normal placeholder:text-[#839599] outline-none sm:text-sm">

                        <button id="chat-search-clear" type="button" aria-label="Hapus pencarian"
                            class="ml-2 hidden h-5 w-5 shrink-0 cursor-pointer items-center justify-center rounded-full text-[#7D9195] outline-none transition-colors duration-200 hover:bg-[#DCE5E5] hover:text-[#182B30] focus-visible:ring-2 focus-visible:ring-[#087F83]/30">
                            <svg class="h-3 w-3" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 6 6 18" />
                                <path d="m6 6 12 12" />
                            </svg>
                        </button>
                    </div>

                    {{-- Filter Pills --}}
                    <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter percakapan">
                        <button type="button" data-chat-filter="all" aria-pressed="true"
                            class="cursor-pointer rounded-full border border-[#043F42] bg-[#043F42] px-3.5 py-1.5 text-xs font-semibold text-white shadow-sm outline-none transition-all duration-200 focus-visible:ring-2 focus-visible:ring-[#087F83]/35">
                            Semua
                        </button>

                        <button type="button" data-chat-filter="unread" aria-pressed="false"
                            class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-[#DCE5E5] bg-white px-3.5 py-1.5 text-xs font-semibold text-[#52666A] outline-none transition-all duration-200 hover:border-[#C3E6E2] hover:bg-[#E8F8F6] hover:text-[#043F42] focus-visible:ring-2 focus-visible:ring-[#087F83]/35">
                            <span>Belum Dibaca</span>
                            @if ($unreadConversationsCount > 0)
                                <span data-filter-badge
                                    class="inline-flex min-w-[18px] items-center justify-center rounded-full bg-[#087F83] px-1.5 py-0.5 text-[10px] font-bold leading-none tabular-nums text-white transition-colors duration-200">
                                    {{ $unreadConversationsCount > 99 ? '99+' : $unreadConversationsCount }}
                                </span>
                            @endif
                        </button>

                        <button type="button" data-chat-filter="buyer" aria-pressed="false"
                            class="cursor-pointer rounded-full border border-[#DCE5E5] bg-white px-3.5 py-1.5 text-xs font-semibold text-[#52666A] outline-none transition-all duration-200 hover:border-[#C3E6E2] hover:bg-[#E8F8F6] hover:text-[#043F42] focus-visible:ring-2 focus-visible:ring-[#087F83]/35">
                            Pembelian
                        </button>

                        <button type="button" data-chat-filter="seller" aria-pressed="false"
                            class="cursor-pointer rounded-full border border-[#DCE5E5] bg-white px-3.5 py-1.5 text-xs font-semibold text-[#52666A] outline-none transition-all duration-200 hover:border-[#C3E6E2] hover:bg-[#E8F8F6] hover:text-[#043F42] focus-visible:ring-2 focus-visible:ring-[#087F83]/35">
                            Penjualan
                        </button>
                    </div>

                </div>

                {{-- List Item Percakapan --}}
                <div id="chat-list">
                    @foreach ($conversations as $conversation)
                        @php
                            $isBuyer = (int) $conversation->buyer_id === (int) auth()->id();

                            $otherUser = $isBuyer ? $conversation->seller : $conversation->buyer;

                            $otherUserName = $otherUser?->name ?? 'Pengguna Gradexia';
                            $productName = $conversation->product_name ?? 'Produk Gradexia';
                            $lastMessage = $conversation->latestMessage;
                            $lastMessageText = $lastMessage?->message ?? 'Belum ada pesan. Mulai percakapan!';
                            $unreadCount = (int) ($conversation->unread_count ?? 0);
                            $hasUnread = $unreadCount > 0;
                            $productInitial = mb_strtoupper(mb_substr($productName, 0, 1));
                            $searchIndex = mb_strtolower(
                                trim($otherUserName . ' ' . $productName . ' ' . $lastMessageText),
                            );
                            $roleBadgeClass = $isBuyer
                                ? 'border-[#C3E6E2] bg-[#E8F8F6] text-[#087F83]'
                                : 'border-[#CFDCDC] bg-[#EFF5F5] text-[#2E4348]';
                        @endphp

                        <a href="{{ route('account.chat.show', $conversation) }}" data-chat-item data-c-reveal="row"
                            data-role="{{ $isBuyer ? 'buyer' : 'seller' }}" data-unread="{{ $hasUnread ? '1' : '0' }}"
                            data-search="{{ $searchIndex }}"
                            class="gx-c-reveal group relative flex items-center gap-4 border-b border-[#EDF1F1] px-5 py-4 transition-colors duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#087F83] sm:px-6 sm:py-5 {{ $loop->last ? 'border-b-0' : '' }} {{ $hasUnread ? 'bg-[#EDF8F6]/60 hover:bg-[#E8F8F6]/85' : 'bg-white hover:bg-[#F5F8F8]' }}">

                            {{-- Indikator garis kiri untuk pesan belum dibaca --}}
                            @if ($hasUnread)
                                <span aria-hidden="true" class="absolute inset-y-0 left-0 w-[3px] bg-[#08BDB5]"></span>
                            @endif

                            {{-- Gambar Produk --}}
                            <div
                                class="relative h-14 w-14 shrink-0 overflow-hidden rounded-xl border border-[#DCE5E5] bg-[#EFF5F5] sm:h-16 sm:w-16">
                                @if ($conversation->product_image)
                                    <img src="{{ Storage::url($conversation->product_image) }}"
                                        alt="{{ $productName }}"
                                        class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                                        onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">
                                    <div
                                        class="hidden h-full w-full items-center justify-center bg-[#E8F8F6] font-heading text-xl font-extrabold text-[#087F83]">
                                        {{ $productInitial }}
                                    </div>
                                @else
                                    <div
                                        class="flex h-full w-full items-center justify-center bg-[#E8F8F6] font-heading text-xl font-extrabold text-[#087F83]">
                                        {{ $productInitial }}
                                    </div>
                                @endif
                            </div>

                            {{-- Informasi Percakapan --}}
                            <div class="min-w-0 flex-1">

                                {{-- Baris Atas: Nama Lawan Bicara + Badge Peran + Waktu --}}
                                <div class="flex items-center justify-between gap-3">
                                    <div class="flex min-w-0 items-center gap-2">
                                        <h3
                                            class="truncate font-heading text-[15px] leading-tight text-[#182B30] transition-colors duration-200 group-hover:text-[#087F83] sm:text-base {{ $hasUnread ? 'font-extrabold' : 'font-bold' }}">
                                            {{ $otherUserName }}
                                        </h3>

                                        <span
                                            class="hidden shrink-0 items-center rounded-full border px-2 py-0.5 text-[10px] font-bold uppercase leading-none tracking-[0.06em] sm:inline-flex {{ $roleBadgeClass }}">
                                            {{ $isBuyer ? 'Pembelian' : 'Penjualan' }}
                                        </span>
                                    </div>

                                    @if ($conversation->last_message_at)
                                        <span title="{{ $conversation->last_message_at->translatedFormat('d F Y, H:i') }}"
                                            class="shrink-0 whitespace-nowrap text-[11px] tabular-nums {{ $hasUnread ? 'font-bold text-[#087F83]' : 'font-medium text-[#839599]' }}">
                                            {{ $conversation->last_message_at->diffForHumans() }}
                                        </span>
                                    @endif
                                </div>

                                {{-- Baris Tengah: Nama Produk (+ Badge Peran di Mobile) --}}
                                <div class="mt-1 flex min-w-0 items-center gap-1.5">
                                    <svg class="h-3.5 w-3.5 shrink-0 text-[#08BDB5]" aria-hidden="true"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                        <path d="M3 6h18" />
                                        <path d="M16 10a4 4 0 0 1-8 0" />
                                    </svg>
                                    <span class="truncate text-xs font-semibold text-[#087F83]">
                                        {{ $productName }}
                                    </span>
                                    <span
                                        class="inline-flex shrink-0 items-center rounded-full border px-1.5 py-0.5 text-[9px] font-bold uppercase leading-none tracking-[0.05em] sm:hidden {{ $roleBadgeClass }}">
                                        {{ $isBuyer ? 'Pembelian' : 'Penjualan' }}
                                    </span>
                                </div>

                                {{-- Baris Bawah: Cuplikan Pesan Terakhir + Badge Unread --}}
                                <div class="mt-1.5 flex items-center justify-between gap-3">
                                    <span
                                        class="block min-w-0 flex-1 truncate text-xs sm:text-sm {{ $hasUnread ? 'font-semibold text-[#182B30]' : ($lastMessage ? 'text-[#64787C]' : 'italic text-[#9FB0B3]') }}">
                                        {{ $lastMessageText }}
                                    </span>

                                    @if ($hasUnread)
                                        <span
                                            class="inline-flex min-w-[22px] shrink-0 items-center justify-center rounded-full bg-[#043F42] px-2 py-0.5 text-[11px] font-bold leading-tight tabular-nums text-white shadow-sm">
                                            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                                        </span>
                                    @else
                                        <svg class="h-4 w-4 shrink-0 text-[#B7C7C9] transition-all duration-200 group-hover:translate-x-0.5 group-hover:text-[#087F83]"
                                            aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m9 18 6-6-6-6" />
                                        </svg>
                                    @endif
                                </div>

                            </div>

                        </a>
                    @endforeach
                </div>

                {{-- Empty State Hasil Filter --}}
                <div id="chat-filter-empty" class="hidden flex-col items-center justify-center px-6 py-14 text-center">
                    <div
                        class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl border border-[#C3E6E2] bg-[#E8F8F6] text-[#087F83]">
                        <svg class="h-6 w-6" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                    </div>
                    <h3 class="font-heading text-base font-extrabold tracking-tight text-[#182B30]">
                        Tidak Ada Percakapan yang Cocok
                    </h3>
                    <p class="mt-1.5 max-w-xs text-xs leading-relaxed text-[#64787C]">
                        Coba ubah kata kunci atau filter untuk melihat percakapan lainnya di halaman ini.
                    </p>
                    <button id="chat-filter-reset" type="button"
                        class="mt-5 inline-flex h-9 cursor-pointer items-center gap-1.5 rounded-full border border-[#C3E6E2] bg-[#E8F8F6] px-4 text-xs font-semibold text-[#087F83] outline-none transition-colors duration-200 hover:border-[#087F83] hover:text-[#043F42] focus-visible:ring-2 focus-visible:ring-[#087F83]/30">
                        Reset Filter
                    </button>
                </div>

            </section>

            {{-- Pagination (terpisah, selaras dengan halaman Notifikasi) --}}
            @if ($conversations->hasPages())
                <div id="gx-chat-pagination" data-c-reveal="up"
                    class="gx-c-reveal rounded-2xl border border-[#DCE5E5] bg-white px-4 py-3.5 shadow-sm shadow-[#043F42]/[0.03] sm:px-5">
                    {{ $conversations->links() }}
                </div>
            @endif

        @endif

    </div>

    {{-- ================================================================ --}}
    {{-- SCOPED ANIMATION, SEARCH & FILTER SCRIPT                         --}}
    {{-- ================================================================ --}}
    <script>
        (function() {
            const root = document.getElementById('gx-chat-root');
            if (!root) return;

            const prefersReduced = window.matchMedia &&
                window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // --------------------------------------------------------------
            // 1. Scroll / Entrance Slide-In Reveal
            // --------------------------------------------------------------
            function settle(el) {
                clearTimeout(el._gxChatTimer);
                el.classList.add('gx-c-settled');
                el.style.transitionDelay = '';
            }

            function reveal(el, delayMs) {
                if (el.classList.contains('gx-c-in') || el.classList.contains('gx-c-settled')) return;
                if (delayMs > 0) el.style.transitionDelay = delayMs + 'ms';
                el.classList.add('gx-c-in');
                clearTimeout(el._gxChatTimer);
                el._gxChatTimer = setTimeout(() => settle(el), delayMs + 850);
            }

            if (!prefersReduced && typeof IntersectionObserver !== 'undefined') {
                const targets = Array.from(root.querySelectorAll('.gx-c-reveal'));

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
                        reveal(entry.target, Math.min(idx * 55, 280));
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
                                const step = el.dataset.cReveal === 'row' ? 45 : 60;
                                reveal(el, Math.min(idx * step, 340));
                            });
                        });
                    });
                }

                // Safety net jika pengguna scroll cepat ke dasar halaman
                let scrollRaf = null;
                window.addEventListener('scroll', function() {
                    if (scrollRaf) return;
                    scrollRaf = requestAnimationFrame(function() {
                        const height = window.innerHeight || 800;
                        const nearBottom =
                            (window.scrollY + height) >= (document.documentElement.scrollHeight - 90);
                        root.querySelectorAll('.gx-c-reveal:not(.gx-c-in):not(.gx-c-settled)').forEach(
                            function(el, idx) {
                                if (el.classList.contains('hidden')) return;
                                const rect = el.getBoundingClientRect();
                                if (nearBottom || rect.bottom < height) {
                                    reveal(el, Math.min(idx * 40, 200));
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
            // 2. Pencarian & Filter Percakapan (Client-Side)
            // --------------------------------------------------------------
            const items = Array.from(root.querySelectorAll('[data-chat-item]'));
            if (!items.length) return;

            const searchInput = document.getElementById('chat-search-input');
            const clearBtn = document.getElementById('chat-search-clear');
            const filterBtns = Array.from(root.querySelectorAll('[data-chat-filter]'));
            const emptyState = document.getElementById('chat-filter-empty');
            const resetBtn = document.getElementById('chat-filter-reset');
            const visibleInfo = document.getElementById('chat-visible-info');

            const defaultInfoText = visibleInfo?.dataset.defaultText || '';
            const pageCount = Number(visibleInfo?.dataset.pageCount) || items.length;
            const isPaginated = visibleInfo?.dataset.paginated === '1';

            const activeBtnClasses = ['border-[#043F42]', 'bg-[#043F42]', 'text-white', 'shadow-sm'];
            const inactiveBtnClasses = [
                'border-[#DCE5E5]', 'bg-white', 'text-[#52666A]',
                'hover:border-[#C3E6E2]', 'hover:bg-[#E8F8F6]', 'hover:text-[#043F42]'
            ];

            const activeBadgeClasses = ['bg-[#08BDB5]', 'text-[#043F42]'];
            const inactiveBadgeClasses = ['bg-[#087F83]', 'text-white'];

            let activeFilter = 'all';

            function applyFilter() {
                const query = (searchInput?.value || '').trim().toLowerCase();
                const isFiltering = query !== '' || activeFilter !== 'all';
                let lastVisible = null;
                let visibleCount = 0;

                if (clearBtn) {
                    clearBtn.classList.toggle('hidden', query.length === 0);
                    clearBtn.classList.toggle('flex', query.length > 0);
                }

                items.forEach(function(item) {
                    const role = item.dataset.role || '';
                    const isUnread = item.dataset.unread === '1';
                    const haystack = item.dataset.search || '';

                    const matchFilter =
                        activeFilter === 'all' ||
                        (activeFilter === 'unread' && isUnread) ||
                        role === activeFilter;

                    const matchQuery = query === '' || haystack.includes(query);
                    const isVisible = matchFilter && matchQuery;

                    item.classList.toggle('hidden', !isVisible);
                    item.classList.remove('border-b-0');

                    if (isVisible) {
                        visibleCount++;
                        lastVisible = item;
                        // Pastikan item yang baru dimunculkan oleh filter tidak tertahan di opacity 0
                        if (isFiltering && root.classList.contains('gx-c-anim-ready')) {
                            reveal(item, 0);
                        }
                    }
                });

                // Hapus border bawah hanya pada item terakhir yang sedang terlihat
                if (lastVisible) {
                    lastVisible.classList.add('border-b-0');
                }

                if (visibleInfo) {
                    if (isFiltering) {
                        visibleInfo.textContent = isPaginated ?
                            `Menampilkan ${visibleCount} dari ${pageCount} di halaman ini` :
                            `Menampilkan ${visibleCount} dari ${pageCount} percakapan`;
                    } else {
                        visibleInfo.textContent = defaultInfoText;
                    }
                }

                if (emptyState) {
                    emptyState.classList.toggle('hidden', visibleCount > 0);
                    emptyState.classList.toggle('flex', visibleCount === 0);
                }
            }

            function setFilter(nextFilter) {
                activeFilter = nextFilter;

                filterBtns.forEach(function(btn) {
                    const isActive = btn.dataset.chatFilter === nextFilter;
                    btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');

                    if (isActive) {
                        btn.classList.remove(...inactiveBtnClasses);
                        btn.classList.add(...activeBtnClasses);
                    } else {
                        btn.classList.remove(...activeBtnClasses);
                        btn.classList.add(...inactiveBtnClasses);
                    }

                    const badge = btn.querySelector('[data-filter-badge]');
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

            filterBtns.forEach(function(btn) {
                btn.addEventListener('click', function() {
                    setFilter(btn.dataset.chatFilter || 'all');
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
