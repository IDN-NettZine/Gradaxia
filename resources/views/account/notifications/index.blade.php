@extends('layouts.student')

@section('title', 'Notifikasi')
@section('page-heading', 'Notifikasi')

@section('content')

    @php
        $user = auth()->user();
        $unreadCount = $user ? $user->unreadNotifications()->count() : 0;
        $totalCount = method_exists($notifications, 'total') ? $notifications->total() : $notifications->count();
        $firstItem = method_exists($notifications, 'firstItem') ? $notifications->firstItem() : null;
        $lastItem = method_exists($notifications, 'lastItem') ? $notifications->lastItem() : null;
    @endphp

    <style>
        /* ============================================================== */
        /* SCOPED NOTIFICATIONS STYLES & SMOOTH ANIMATIONS                */
        /* ============================================================== */
        #gx-notif-root {
            --gx-n-ease: cubic-bezier(0.22, 1, 0.36, 1);
            --gx-n-spring: cubic-bezier(0.16, 1, 0.3, 1);
            overflow-x: clip;
        }

        /* Ambient drift halus pada orb header */
        @keyframes gxNotifDriftA {

            0%,
            100% {
                transform: translate3d(0, 0, 0) scale(1);
            }

            50% {
                transform: translate3d(-12px, 10px, 0) scale(1.06);
            }
        }

        @keyframes gxNotifDriftB {

            0%,
            100% {
                transform: translate3d(0, 0, 0) scale(1);
            }

            50% {
                transform: translate3d(14px, -8px, 0) scale(1.08);
            }
        }

        /* Dot status hidup halus */
        @keyframes gxNotifPulseDot {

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

        /* Ikon lonceng mengambang halus pada state kosong */
        @keyframes gxNotifFloat {

            0%,
            100% {
                transform: translate3d(0, 0, 0);
            }

            50% {
                transform: translate3d(0, -8px, 0);
            }
        }

        /* Ring denyut halus di sekitar ikon lonceng kosong */
        @keyframes gxNotifRing {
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
        @keyframes gxNotifItemIn {
            from {
                opacity: 0;
                transform: translate3d(0, 10px, 0);
            }

            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        /* Spinner tombol submit */
        @keyframes gxNotifSpin {
            to {
                transform: rotate(360deg);
            }
        }

        .gx-n-orb-a {
            animation: gxNotifDriftA 13s ease-in-out infinite;
        }

        .gx-n-orb-b {
            animation: gxNotifDriftB 16s ease-in-out infinite;
        }

        .gx-n-dot-pulse {
            animation: gxNotifPulseDot 2.6s ease-in-out infinite;
        }

        .gx-n-float {
            animation: gxNotifFloat 3.6s ease-in-out infinite;
        }

        .gx-n-empty-ring {
            animation: gxNotifRing 2.8s var(--gx-n-ease) infinite;
        }

        .gx-n-spinner {
            animation: gxNotifSpin 0.7s linear infinite;
        }

        @media (prefers-reduced-motion: no-preference) {
            #gx-notif-header .gx-n-hitem {
                animation: gxNotifItemIn 0.50s var(--gx-n-ease) backwards;
            }

            #gx-notif-header .gx-n-hitem[data-h-i="1"] {
                animation-delay: 0.05s;
            }

            #gx-notif-header .gx-n-hitem[data-h-i="2"] {
                animation-delay: 0.11s;
            }

            #gx-notif-header .gx-n-hitem[data-h-i="3"] {
                animation-delay: 0.16s;
            }

            #gx-notif-header .gx-n-hitem[data-h-i="4"] {
                animation-delay: 0.21s;
            }
        }

        /* Slide-in reveal (aktif hanya setelah JS siap -> fallback 100% aman) */
        #gx-notif-root.gx-n-anim-ready .gx-n-reveal:not(.gx-n-settled) {
            opacity: 0;
            transform: translate3d(0, 22px, 0) scale(0.99);
            will-change: opacity, transform;
            transition-property: opacity, transform !important;
            transition-duration: 0.60s, 0.72s !important;
            transition-timing-function: var(--gx-n-ease), var(--gx-n-spring) !important;
        }

        #gx-notif-root.gx-n-anim-ready .gx-n-reveal[data-n-reveal="down"]:not(.gx-n-settled) {
            transform: translate3d(0, -16px, 0) scale(0.99);
        }

        #gx-notif-root.gx-n-anim-ready .gx-n-reveal[data-n-reveal="row"]:not(.gx-n-settled) {
            transform: translate3d(0, 16px, 0);
            transition-duration: 0.48s, 0.58s !important;
        }

        #gx-notif-root.gx-n-anim-ready .gx-n-reveal[data-n-reveal="scale"]:not(.gx-n-settled) {
            transform: translate3d(0, 18px, 0) scale(0.965);
        }

        /* Diletakkan setelah modifier arah supaya selalu menang saat .gx-n-in aktif */
        #gx-notif-root.gx-n-anim-ready .gx-n-reveal.gx-n-in:not(.gx-n-settled) {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        /* Shimmer sweep halus pada tombol utama saat hover */
        .gx-n-btn-sheen {
            position: relative;
            overflow: hidden;
        }

        .gx-n-btn-sheen::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(110deg,
                    transparent 25%,
                    rgba(255, 255, 255, 0.20) 50%,
                    transparent 75%);
            transform: translate3d(-120%, 0, 0);
            transition: transform 0.65s var(--gx-n-ease);
            pointer-events: none;
        }

        .gx-n-btn-sheen:hover::after {
            transform: translate3d(120%, 0, 0);
        }

        /* Dismiss alert halus */
        .gx-n-alert-dismissing {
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
                transform 0.24s var(--gx-n-ease),
                max-height 0.28s var(--gx-n-ease),
                padding 0.28s var(--gx-n-ease),
                margin 0.28s var(--gx-n-ease) !important;
        }

        /* Styling selaras untuk pagination bawaan Laravel */
        #gx-notif-pagination p {
            color: #64787C !important;
            font-size: 0.75rem !important;
        }

        #gx-notif-pagination p span {
            color: #043F42 !important;
            font-weight: 700 !important;
            font-variant-numeric: tabular-nums;
        }

        #gx-notif-pagination a,
        #gx-notif-pagination span[aria-current="page"]>span,
        #gx-notif-pagination span[aria-disabled="true"]>span {
            border-color: #DCE5E5 !important;
            border-radius: 0.625rem !important;
            font-size: 0.8125rem !important;
            font-variant-numeric: tabular-nums;
            transition:
                background-color 0.2s var(--gx-n-ease),
                border-color 0.2s var(--gx-n-ease),
                color 0.2s var(--gx-n-ease);
        }

        #gx-notif-pagination a {
            background-color: #FFFFFF !important;
            color: #2E4348 !important;
        }

        #gx-notif-pagination a:hover {
            background-color: #E8F8F6 !important;
            border-color: #C3E6E2 !important;
            color: #043F42 !important;
        }

        #gx-notif-pagination span[aria-current="page"]>span {
            background-color: #043F42 !important;
            border-color: #043F42 !important;
            color: #FFFFFF !important;
            font-weight: 700 !important;
        }

        #gx-notif-pagination span[aria-disabled="true"]>span {
            background-color: #F5F8F8 !important;
            color: #9FB0B3 !important;
        }

        @media (prefers-reduced-motion: reduce) {
            #gx-notif-root.gx-n-anim-ready .gx-n-reveal:not(.gx-n-settled) {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
                will-change: auto !important;
            }

            .gx-n-orb-a,
            .gx-n-orb-b,
            .gx-n-dot-pulse,
            .gx-n-float,
            .gx-n-empty-ring,
            .gx-n-spinner,
            #gx-notif-header .gx-n-hitem {
                animation: none !important;
            }

            .gx-n-btn-sheen::after {
                display: none !important;
            }
        }
    </style>

    <div id="gx-notif-root" data-no-reveal class="space-y-5 sm:space-y-6">

        {{-- ============================================================ --}}
        {{-- HEADER NOTIFIKASI (serasi dengan Keranjang & Pengaturan) --}}
        {{-- ============================================================ --}}
        <header id="gx-notif-header" data-n-reveal="down"
            class="gx-n-reveal relative overflow-hidden rounded-2xl border border-[#DCE8E8] bg-[#EFF5F5] px-5 py-5 sm:px-7 sm:py-6">

            {{-- Dekorasi latar halus --}}
            <div aria-hidden="true"
                class="gx-n-orb-a pointer-events-none absolute -right-14 -top-14 h-48 w-48 rounded-full bg-[#08BDB5]/[0.13] blur-2xl">
            </div>
            <div aria-hidden="true"
                class="gx-n-orb-b pointer-events-none absolute -bottom-16 left-1/3 h-36 w-36 rounded-full bg-[#087F83]/[0.07] blur-2xl">
            </div>
            <div aria-hidden="true"
                class="pointer-events-none absolute inset-y-0 right-0 hidden w-56 opacity-[0.26] sm:block"
                style="background-image: radial-gradient(circle at 1px 1px, #087F83 1px, transparent 0); background-size: 18px 18px; -webkit-mask-image: linear-gradient(to left, rgba(0,0,0,0.85), transparent); mask-image: linear-gradient(to left, rgba(0,0,0,0.85), transparent);">
            </div>

            <div class="relative z-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div class="min-w-0">
                    <div data-h-i="1"
                        class="gx-n-hitem mb-2.5 inline-flex items-center gap-2 rounded-full border border-[#C3E6E2] bg-white/85 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.16em] text-[#087F83] backdrop-blur-sm">
                        <span class="gx-n-dot-pulse h-1.5 w-1.5 rounded-full bg-[#08BDB5]" aria-hidden="true"></span>
                        Pusat Informasi
                    </div>

                    <h1 data-h-i="2"
                        class="gx-n-hitem font-heading text-2xl font-extrabold tracking-tight text-[#182B30] sm:text-3xl">
                        Notifikasi<span class="text-[#08BDB5]">.</span>
                    </h1>

                    <p data-h-i="3" class="gx-n-hitem mt-1.5 max-w-xl text-sm leading-relaxed text-[#52666A]">
                        Pantau informasi dan perkembangan aktivitas akun Gradexia kamu.
                    </p>
                </div>

                <div data-h-i="4" class="gx-n-hitem flex flex-wrap items-center gap-2.5 sm:shrink-0">
                    @if ($totalCount > 0)
                        <div
                            class="inline-flex h-10 items-center gap-2 rounded-full border border-[#CFDCDC] bg-white/95 px-4 text-xs font-semibold tabular-nums text-[#2E4348] shadow-sm shadow-[#043F42]/[0.04] backdrop-blur-sm">
                            @if ($unreadCount > 0)
                                <span class="gx-n-dot-pulse h-2 w-2 rounded-full bg-[#DC5555]" aria-hidden="true"></span>
                                <span><strong class="text-[#043F42]">{{ $unreadCount }}</strong> belum dibaca</span>
                            @else
                                <span class="flex h-5 w-5 items-center justify-center rounded-full bg-[#E8F8F6] text-[#087F83]">
                                    <svg class="h-3 w-3" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m5 12 4 4L19 6" />
                                    </svg>
                                </span>
                                <span>Semua sudah dibaca</span>
                            @endif
                        </div>
                    @endif

                    @if ($unreadCount > 0)
                        <form action="{{ route('account.notifications.read-all') }}" method="POST" data-gx-action-form
                            data-loading-text="Memproses...">
                            @csrf

                            <button type="submit" data-gx-action-btn
                                class="inline-flex h-10 cursor-pointer items-center gap-2 rounded-full border border-[#C3E6E2] bg-white px-4 text-xs font-semibold text-[#087F83] shadow-sm shadow-[#043F42]/[0.04] outline-none transition-all duration-200 hover:-translate-y-0.5 hover:border-[#087F83] hover:bg-[#E8F8F6] hover:text-[#043F42] active:scale-[0.98] focus-visible:ring-2 focus-visible:ring-[#087F83]/30 disabled:cursor-not-allowed disabled:opacity-70">
                                <svg class="h-4 w-4 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M18 6 7 17l-5-5" />
                                    <path d="m22 10-7.5 7.5L13 16" />
                                </svg>
                                <span>Tandai semua dibaca</span>
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </header>

        {{-- ============================================================ --}}
        {{-- FLASH ALERTS (opsional, serasi dengan Keranjang & Layout) --}}
        {{-- ============================================================ --}}
        @if (session('success'))
            <div data-gx-alert role="status" data-n-reveal="down"
                class="gx-n-reveal flex items-start justify-between gap-3 rounded-xl border border-[#C3E6E2] bg-[#EDF8F6] px-4 py-3 text-sm font-medium text-[#06686C]">
                <div class="flex min-w-0 items-start gap-2.5">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#087F83]" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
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
            <div data-gx-alert role="alert" data-n-reveal="down"
                class="gx-n-reveal flex items-start justify-between gap-3 rounded-xl border border-[#F3C6C6] bg-[#FDF1F1] px-4 py-3 text-sm font-medium text-[#B83B3B]">
                <div class="flex min-w-0 items-start gap-2.5">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#DC5555]" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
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

        {{-- ============================================================ --}}
        {{-- DAFTAR NOTIFIKASI --}}
        {{-- ============================================================ --}}
        @if ($notifications->isEmpty())

            {{-- Empty State --}}
            <section data-n-reveal="scale"
                class="gx-n-reveal flex flex-col items-center justify-center rounded-2xl border border-[#DCE5E5] bg-white px-6 py-16 text-center shadow-sm shadow-[#043F42]/[0.03] sm:py-20">

                <div class="relative mb-6 flex h-20 w-20 items-center justify-center">
                    <span aria-hidden="true"
                        class="gx-n-empty-ring absolute inset-0 rounded-2xl border border-[#08BDB5]/40"></span>
                    <div
                        class="gx-n-float relative flex h-20 w-20 items-center justify-center rounded-2xl border border-[#C3E6E2] bg-[#E8F8F6] text-[#087F83]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9" aria-hidden="true" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
                            <path d="M10 21h4" />
                        </svg>
                    </div>
                </div>

                <h2 class="font-heading text-xl font-extrabold tracking-tight text-[#182B30] sm:text-2xl">
                    Belum Ada Notifikasi<span class="text-[#08BDB5]">.</span>
                </h2>

                <p class="mt-2 max-w-sm text-sm leading-relaxed text-[#64787C]">
                    Semua informasi terbaru tentang aktivitas akun kamu akan muncul di sini.
                </p>

                <a href="{{ route('account.dashboard') }}"
                    class="gx-n-btn-sheen group mt-7 inline-flex h-11 items-center gap-2 rounded-full bg-[#043F42] px-7 text-sm font-semibold text-white shadow-sm outline-none transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#087F83] hover:shadow-md hover:shadow-[#043F42]/20 focus-visible:ring-2 focus-visible:ring-[#087F83]/40">
                    <span>Kembali ke Dashboard</span>
                    <svg class="h-4 w-4 shrink-0 transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M5 12h14" />
                        <path d="m12 5 7 7-7 7" />
                    </svg>
                </a>

            </section>

        @else

            <section data-n-reveal="up"
                class="gx-n-reveal overflow-hidden rounded-2xl border border-[#DCE5E5] bg-white shadow-sm shadow-[#043F42]/[0.03]">

                {{-- Bar Info Daftar --}}
                <div
                    class="flex flex-wrap items-center justify-between gap-3 border-b border-[#EDF1F1] bg-[#F5F8F8] px-5 py-3.5 sm:px-6">
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold uppercase tracking-[0.12em] text-[#52666A]">
                            Aktivitas Terbaru
                        </span>
                        <span
                            class="inline-flex items-center rounded-full border border-[#DCE5E5] bg-white px-2.5 py-0.5 text-[11px] font-bold tabular-nums text-[#043F42]">
                            {{ $totalCount }}
                        </span>
                    </div>

                    @if ($firstItem && $lastItem)
                        <span class="text-xs font-medium tabular-nums text-[#7D9195]">
                            Menampilkan {{ $firstItem }}&ndash;{{ $lastItem }} dari {{ $totalCount }}
                        </span>
                    @endif
                </div>

                {{-- Daftar Item --}}
                <div>
                    @foreach ($notifications as $notification)

                        @php
                            $data = is_array($notification->data) ? $notification->data : [];

                            $status = $data['status'] ?? 'info';
                            $type = $data['type'] ?? 'general';

                            $isApproved = $status === 'approved';
                            $isRejected = $status === 'rejected';
                            $isUnread = !$notification->read_at;

                            // Warna ikon selaras palet Gradexia berdasarkan status & jenis notifikasi
                            if ($isApproved) {
                                $iconClass = 'border-[#A7F3D0] bg-[#ECFDF5] text-[#047857]';
                            } elseif ($isRejected) {
                                $iconClass = 'border-[#F3C6C6] bg-[#FDF1F1] text-[#C94545]';
                            } elseif ($type === 'new_order') {
                                $iconClass = 'border-[#F0D9AC] bg-[#FEF8EC] text-[#9A6A16]';
                            } elseif ($type === 'order_status') {
                                $iconClass = 'border-[#C3E6E2] bg-[#E8F8F6] text-[#087F83]';
                            } elseif ($type === 'product_moderation') {
                                $iconClass = 'border-sky-200 bg-sky-50 text-sky-700';
                            } elseif ($type === 'student_verification') {
                                $iconClass = 'border-violet-200 bg-violet-50 text-violet-700';
                            } else {
                                $iconClass = 'border-[#C3E6E2] bg-[#E8F8F6] text-[#087F83]';
                            }

                            $categoryBadge = match ($type) {
                                'product_moderation' => [
                                    'label' => 'Produk',
                                    'class' => 'border-sky-200 bg-sky-50 text-sky-700',
                                ],
                                'student_verification' => [
                                    'label' => 'Verifikasi',
                                    'class' => 'border-violet-200 bg-violet-50 text-violet-700',
                                ],
                                'new_order' => [
                                    'label' => 'Pesanan Baru',
                                    'class' => 'border-[#F0D9AC] bg-[#FEF8EC] text-[#9A6A16]',
                                ],
                                'order_status' => [
                                    'label' => 'Status Pesanan',
                                    'class' => 'border-[#C3E6E2] bg-[#E8F8F6] text-[#087F83]',
                                ],
                                default => null,
                            };

                            $createdAt = $notification->created_at;
                        @endphp

                        <article data-n-reveal="row"
                            class="gx-n-reveal group relative flex flex-col gap-4 border-b border-[#EDF1F1] p-5 transition-colors duration-200 last:border-b-0 sm:flex-row sm:items-start sm:p-6 {{ $isUnread ? 'bg-[#EDF8F6]/60 hover:bg-[#E8F8F6]/80' : 'bg-white hover:bg-[#F5F8F8]' }}">

                            {{-- Indikator garis kiri untuk notifikasi belum dibaca --}}
                            @if ($isUnread)
                                <span aria-hidden="true" class="absolute inset-y-0 left-0 w-[3px] bg-[#08BDB5]"></span>
                            @endif

                            {{-- Notification Icon --}}
                            <div
                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border transition-transform duration-200 group-hover:scale-105 {{ $iconClass }}">

                                @if ($isApproved)
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" aria-hidden="true" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="m5 12 4 4L19 6" />
                                    </svg>
                                @elseif ($isRejected)
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" aria-hidden="true" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M12 9v4" />
                                        <path d="M12 17h.01" />
                                        <circle cx="12" cy="12" r="10" />
                                    </svg>
                                @elseif ($type === 'new_order')
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" aria-hidden="true" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                        <path d="M3 6h18" />
                                        <path d="M16 10a4 4 0 0 1-8 0" />
                                    </svg>
                                @elseif ($type === 'order_status')
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" aria-hidden="true" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M9 11l3 3L22 4" />
                                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                                    </svg>
                                @elseif ($type === 'product_moderation')
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" aria-hidden="true" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="m3 7 9-4 9 4-9 4-9-4Z" />
                                        <path d="M3 7v10l9 4 9-4V7" />
                                        <path d="M12 11v10" />
                                    </svg>
                                @elseif ($type === 'student_verification')
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" aria-hidden="true" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
                                        <path d="m9 12 2 2 4-4" />
                                    </svg>
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" aria-hidden="true" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M12 8v4l3 2" />
                                        <circle cx="12" cy="12" r="10" />
                                    </svg>
                                @endif

                            </div>

                            {{-- Notification Content --}}
                            <div class="min-w-0 flex-1">

                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="font-heading text-[15px] font-bold leading-snug text-[#182B30]">
                                        {{ $data['title'] ?? 'Notifikasi Gradexia' }}
                                    </h2>

                                    @if ($isUnread)
                                        <span
                                            class="inline-flex items-center gap-1 rounded-full border border-[#C3E6E2] bg-white px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-[0.06em] leading-none text-[#087F83]">
                                            <span class="gx-n-dot-pulse h-1.5 w-1.5 rounded-full bg-[#08BDB5]"
                                                aria-hidden="true"></span>
                                            Baru
                                        </span>
                                    @endif

                                    @if ($categoryBadge)
                                        <span
                                            class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-[0.06em] leading-none {{ $categoryBadge['class'] }}">
                                            {{ $categoryBadge['label'] }}
                                        </span>
                                    @endif
                                </div>

                                {{-- Message --}}
                                <p class="mt-2 text-sm leading-relaxed text-[#52666A]">
                                    {{ $data['message'] ?? 'Ada informasi baru untuk akun kamu.' }}
                                </p>

                                {{-- Rejection Reason --}}
                                @if (!empty($data['rejection_reason']))
                                    <div
                                        class="mt-3 flex items-start gap-2.5 rounded-xl border border-[#F3C6C6] bg-[#FDF1F1] p-3.5 sm:p-4">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#DC5555]" aria-hidden="true" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="10" />
                                            <path d="M12 8v4" />
                                            <path d="M12 16h.01" />
                                        </svg>
                                        <div class="min-w-0 flex-1">
                                            <p class="text-[11px] font-bold uppercase tracking-[0.08em] text-[#C94545]">
                                                Alasan Penolakan
                                            </p>
                                            <p class="mt-1 text-sm leading-relaxed text-[#8C2D2D]">
                                                {{ $data['rejection_reason'] }}
                                            </p>
                                        </div>
                                    </div>
                                @endif

                                {{-- Date --}}
                                @if ($createdAt)
                                    <div
                                        class="mt-3 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs font-medium tabular-nums text-[#7D9195]">
                                        <span class="inline-flex items-center gap-1.5">
                                            <svg class="h-3.5 w-3.5 shrink-0 text-[#9FB0B3]" aria-hidden="true" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <circle cx="12" cy="12" r="10" />
                                                <polyline points="12 6 12 12 16 14" />
                                            </svg>
                                            <span>{{ $createdAt->translatedFormat('d F Y, H:i') }}</span>
                                        </span>
                                        <span class="text-[#CFDCDC]" aria-hidden="true">&bull;</span>
                                        <span class="text-[#839599]">{{ $createdAt->diffForHumans() }}</span>
                                    </div>
                                @endif

                            </div>

                            {{-- Action --}}
                            <div class="shrink-0 sm:self-center">
                                <form action="{{ route('account.notifications.read', $notification->id) }}" method="POST"
                                    data-gx-action-form data-loading-text="Membuka...">
                                    @csrf

                                    @if ($isUnread)
                                        <button type="submit" data-gx-action-btn
                                            class="gx-n-btn-sheen group/btn inline-flex h-9 w-full cursor-pointer items-center justify-center gap-1.5 rounded-full bg-[#043F42] px-4 text-xs font-semibold text-white shadow-sm outline-none transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#087F83] hover:shadow-md hover:shadow-[#043F42]/20 active:scale-[0.97] focus-visible:ring-2 focus-visible:ring-[#087F83]/40 disabled:cursor-not-allowed disabled:opacity-70 sm:w-auto">
                                            <span>Lihat detail</span>
                                            <svg class="h-3.5 w-3.5 shrink-0 transition-transform duration-200 group-hover/btn:translate-x-0.5"
                                                aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M5 12h14" />
                                                <path d="m12 5 7 7-7 7" />
                                            </svg>
                                        </button>
                                    @else
                                        <button type="submit" data-gx-action-btn
                                            class="group/btn inline-flex h-9 w-full cursor-pointer items-center justify-center gap-1.5 rounded-full border border-[#CFDCDC] bg-white px-4 text-xs font-semibold text-[#2E4348] outline-none transition-all duration-200 hover:border-[#087F83] hover:bg-[#E8F8F6] hover:text-[#043F42] active:scale-[0.97] focus-visible:ring-2 focus-visible:ring-[#087F83]/30 disabled:cursor-not-allowed disabled:opacity-70 sm:w-auto">
                                            <span>Buka</span>
                                            <svg class="h-3.5 w-3.5 shrink-0 text-[#7D9195] transition-all duration-200 group-hover/btn:translate-x-0.5 group-hover/btn:text-[#087F83]"
                                                aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M5 12h14" />
                                                <path d="m12 5 7 7-7 7" />
                                            </svg>
                                        </button>
                                    @endif
                                </form>
                            </div>

                        </article>

                    @endforeach
                </div>

            </section>

            {{-- Pagination --}}
            @if ($notifications->hasPages())
                <div id="gx-notif-pagination" data-n-reveal="up"
                    class="gx-n-reveal rounded-2xl border border-[#DCE5E5] bg-white px-4 py-3.5 shadow-sm shadow-[#043F42]/[0.03] sm:px-5">
                    {{ $notifications->links() }}
                </div>
            @endif

        @endif

    </div>

    {{-- ================================================================ --}}
    {{-- SCOPED ANIMATION & INTERACTION SCRIPT --}}
    {{-- ================================================================ --}}
    <script>
        (function () {
            const root = document.getElementById('gx-notif-root');
            if (!root) return;

            const prefersReduced = window.matchMedia &&
                window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // --------------------------------------------------------------
            // 1. Scroll / Entrance Slide-In Reveal
            // --------------------------------------------------------------
            if (!prefersReduced && typeof IntersectionObserver !== 'undefined') {
                const targets = Array.from(root.querySelectorAll('.gx-n-reveal'));

                function settle(el) {
                    clearTimeout(el._gxNotifTimer);
                    el.classList.add('gx-n-settled');
                    el.style.transitionDelay = '';
                }

                function reveal(el, delayMs) {
                    if (el.classList.contains('gx-n-in') || el.classList.contains('gx-n-settled')) return;
                    if (delayMs > 0) el.style.transitionDelay = delayMs + 'ms';
                    el.classList.add('gx-n-in');
                    clearTimeout(el._gxNotifTimer);
                    el._gxNotifTimer = setTimeout(() => settle(el), delayMs + 850);
                }

                targets.forEach(function (el) {
                    el.addEventListener('transitionend', function (e) {
                        if (e.target !== el || e.propertyName !== 'transform') return;
                        if (el.classList.contains('gx-n-in')) settle(el);
                    });
                });

                root.classList.add('gx-n-anim-ready');

                const io = new IntersectionObserver(function (entries) {
                    const entering = entries
                        .filter((entry) => entry.isIntersecting)
                        .sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top);

                    entering.forEach(function (entry, idx) {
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
                                const step = el.dataset.nReveal === 'row' ? 45 : 60;
                                reveal(el, Math.min(idx * step, 340));
                            });
                        });
                    });
                }

                // Safety net jika pengguna scroll cepat ke dasar halaman
                let scrollRaf = null;
                window.addEventListener('scroll', function () {
                    if (scrollRaf) return;
                    scrollRaf = requestAnimationFrame(function () {
                        const height = window.innerHeight || 800;
                        const nearBottom =
                            (window.scrollY + height) >= (document.documentElement.scrollHeight - 90);
                        root.querySelectorAll('.gx-n-reveal:not(.gx-n-in):not(.gx-n-settled)').forEach(
                            function (el, idx) {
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
            // 2. Dismiss Alert Halus
            // --------------------------------------------------------------
            root.querySelectorAll('[data-gx-dismiss]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const alertEl = btn.closest('[data-gx-alert]');
                    if (!alertEl) return;
                    alertEl.style.maxHeight = alertEl.offsetHeight + 'px';
                    void alertEl.offsetHeight;
                    alertEl.classList.add('gx-n-alert-dismissing');
                    setTimeout(() => alertEl.remove(), 300);
                });
            });

            // --------------------------------------------------------------
            // 3. Double-Submit Guard + Spinner pada Tombol Aksi
            // --------------------------------------------------------------
            root.querySelectorAll('[data-gx-action-form]').forEach(function (form) {
                form.addEventListener('submit', function (e) {
                    if (form.dataset.submitting === '1') {
                        e.preventDefault();
                        return;
                    }
                    form.dataset.submitting = '1';

                    const btn = form.querySelector('[data-gx-action-btn]');
                    if (btn) {
                        const label = form.dataset.loadingText || 'Memproses...';
                        btn.disabled = true;
                        btn.innerHTML =
                            '<svg class="gx-n-spinner h-3.5 w-3.5 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none">' +
                            '<circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" class="opacity-25"></circle>' +
                            '<path d="M22 12a10 10 0 0 0-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round"></path>' +
                            '</svg><span>' + label + '</span>';
                    }
                });
            });
        })();
    </script>

@endsection