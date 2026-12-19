@extends('layouts.student')

@section('title', 'Detail Pesanan')
@section('page-heading', 'Detail Pesanan')

@section('content')
    @php
        $user = auth()->user();

        $isBuyer = (int) $order->buyer_id === (int) $user->id;
        $isSeller = $user->store && (int) $order->store_id === (int) $user->store->id;
        $canReview = $isBuyer && $order->status === 'completed';

        $statusLabels = [
            'pending' => 'Menunggu Konfirmasi',
            'confirmed' => 'Pesanan Dikonfirmasi',
            'ready_for_meetup' => 'Siap untuk Meetup',
            'completed' => 'Pesanan Selesai',
            'cancelled' => 'Pesanan Dibatalkan',
        ];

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

        $paymentStatusLabels = [
            'pending' => 'Belum Dibayar',
            'paid' => 'Sudah Dibayar',
            'cancelled' => 'Dibatalkan',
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

        $nextStatuses = [
            'pending' => [
                'value' => 'confirmed',
                'label' => 'Konfirmasi Pesanan',
                'description' => 'Konfirmasi bahwa pesanan dapat diproses.',
            ],
            'confirmed' => [
                'value' => 'ready_for_meetup',
                'label' => 'Tandai Siap Meetup',
                'description' => 'Pesanan sudah siap diserahkan kepada pembeli.',
            ],
            'ready_for_meetup' => [
                'value' => 'completed',
                'label' => 'Selesaikan Pesanan',
                'description' => 'Konfirmasi bahwa barang atau layanan telah diserahkan dan pembayaran diterima.',
            ],
        ];

        $nextStatus = $nextStatuses[$order->status] ?? null;

        $paymentStatus = $order->payment?->status;
        $paymentLabel = $paymentStatusLabels[$paymentStatus] ?? 'Tidak tersedia';
        $paymentStyle = $paymentStatusStyles[$paymentStatus] ?? 'border-[#DCE5E5] bg-white text-[#52666A]';
        $paymentDot = $paymentStatusDots[$paymentStatus] ?? 'bg-[#839599]';

        $statusLabel = $statusLabels[$order->status] ?? ucfirst(str_replace('_', ' ', (string) $order->status));
        $shouldPulseStatus = in_array($order->status, ['pending', 'ready_for_meetup'], true);

        $canCancel = in_array($order->status, ['pending', 'confirmed', 'ready_for_meetup'], true)
            && ($isBuyer || $isSeller);

        $statusSteps = [
            'pending' => 'Pesanan dibuat',
            'confirmed' => 'Pesanan dikonfirmasi',
            'ready_for_meetup' => 'Siap untuk meetup',
            'completed' => 'Pesanan selesai',
        ];

        $statusOrder = ['pending', 'confirmed', 'ready_for_meetup', 'completed'];
        $currentStep = array_search($order->status, $statusOrder, true);
        $progressPercent = $currentStep !== false
            ? ($currentStep / (count($statusOrder) - 1)) * 100
            : 0;

        $totalQuantity = $order->items->sum('quantity');
        $storeName = $order->store?->store_name ?? 'Toko tidak tersedia';
        $buyerName = $order->buyer?->name ?? 'Pembeli tidak tersedia';
        $buyerInitial = mb_strtoupper(mb_substr(trim((string) ($order->buyer?->name ?? 'P')) ?: 'P', 0, 1));

        $fieldBase =
            'w-full rounded-xl border border-[#DCE5E5] bg-[#F5F8F8] px-3.5 py-2.5 text-sm text-[#182B30] placeholder:text-[#839599] outline-none transition-all duration-200 focus:border-[#087F83] focus:bg-white focus:ring-2 focus:ring-[#087F83]/15';
    @endphp

        <style>
            /* ============================================================== */
            /* SCOPED ORDER DETAIL STYLES & SMOOTH ANIMATIONS                 */
            /* ============================================================== */
            #gx-order-show-root {
                --gx-od-ease: cubic-bezier(0.22, 1, 0.36, 1);
                --gx-od-spring: cubic-bezier(0.16, 1, 0.3, 1);
                overflow-x: clip;
            }

            /* Ambient drift halus pada orb header */
            @keyframes gxOdDriftA {
                0%, 100% {
                    transform: translate3d(0, 0, 0) scale(1);
                }
                50% {
                    transform: translate3d(-12px, 10px, 0) scale(1.06);
                }
            }

            @keyframes gxOdDriftB {
                0%, 100% {
                    transform: translate3d(0, 0, 0) scale(1);
                }
                50% {
                    transform: translate3d(14px, -8px, 0) scale(1.08);
                }
            }

            /* Dot status hidup halus */
            @keyframes gxOdPulseDot {
                0%, 100% {
                    transform: scale(1);
                    opacity: 1;
                }
                50% {
                    transform: scale(1.38);
                    opacity: 0.55;
                }
            }

            /* Entrance mikro-stagger isi header */
            @keyframes gxOdItemIn {
                from {
                    opacity: 0;
                    transform: translate3d(0, 10px, 0);
                }
                to {
                    opacity: 1;
                    transform: translate3d(0, 0, 0);
                }
            }

            /* Reveal halus garis progres stepper */
            @keyframes gxOdProgressFill {
                from {
                    transform: scaleX(0);
                }
                to {
                    transform: scaleX(1);
                }
            }

            @keyframes gxOdSpin {
                to {
                    transform: rotate(360deg);
                }
            }

            .gx-od-orb-a {
                animation: gxOdDriftA 13s ease-in-out infinite;
            }

            .gx-od-orb-b {
                animation: gxOdDriftB 16s ease-in-out infinite;
            }

            .gx-od-dot-pulse {
                animation: gxOdPulseDot 2.6s ease-in-out infinite;
            }

            .gx-od-progress-fill {
                transform-origin: left center;
                animation: gxOdProgressFill 0.75s var(--gx-od-ease) 0.18s backwards;
            }

            .gx-od-spinner {
                animation: gxOdSpin 0.7s linear infinite;
            }

            @media (prefers-reduced-motion: no-preference) {
                #gx-od-header .gx-od-hitem {
                    animation: gxOdItemIn 0.50s var(--gx-od-ease) backwards;
                }
                #gx-od-header .gx-od-hitem[data-h-i="1"] { animation-delay: 0.05s; }
                #gx-od-header .gx-od-hitem[data-h-i="2"] { animation-delay: 0.11s; }
                #gx-od-header .gx-od-hitem[data-h-i="3"] { animation-delay: 0.16s; }
                #gx-od-header .gx-od-hitem[data-h-i="4"] { animation-delay: 0.21s; }
            }

            /* One-shot slide-in reveal (aktif hanya setelah JS siap -> fallback 100% aman) */
            #gx-order-show-root.gx-od-anim-ready .gx-od-reveal:not(.gx-od-settled) {
                opacity: 0;
                transform: translate3d(0, 22px, 0) scale(0.99);
                will-change: opacity, transform;
                transition-property: opacity, transform !important;
                transition-duration: 0.60s, 0.72s !important;
                transition-timing-function: var(--gx-od-ease), var(--gx-od-spring) !important;
            }

            #gx-order-show-root.gx-od-anim-ready .gx-od-reveal[data-od-reveal="down"]:not(.gx-od-settled) {
                transform: translate3d(0, -16px, 0) scale(0.99);
            }

            #gx-order-show-root.gx-od-anim-ready .gx-od-reveal.gx-od-in:not(.gx-od-settled) {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }

            /* Shimmer sweep halus pada tombol utama */
            .gx-od-btn-sheen {
                position: relative;
                overflow: hidden;
            }

            .gx-od-btn-sheen::after {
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
                transition: transform 0.65s var(--gx-od-ease);
                pointer-events: none;
            }

            .gx-od-btn-sheen:hover:not(:disabled)::after {
                transform: translate3d(120%, 0, 0);
            }

            /* Dismiss alert halus */
            .gx-od-alert-dismissing {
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
                    transform 0.24s var(--gx-od-ease),
                    max-height 0.28s var(--gx-od-ease),
                    padding 0.28s var(--gx-od-ease),
                    margin 0.28s var(--gx-od-ease) !important;
            }

            @media (prefers-reduced-motion: reduce) {
                #gx-order-show-root.gx-od-anim-ready .gx-od-reveal:not(.gx-od-settled) {
                    opacity: 1 !important;
                    transform: none !important;
                    transition: none !important;
                    will-change: auto !important;
                }

                .gx-od-orb-a,
                .gx-od-orb-b,
                .gx-od-dot-pulse,
                .gx-od-progress-fill,
                .gx-od-spinner,
                #gx-od-header .gx-od-hitem {
                    animation: none !important;
                }

                .gx-od-btn-sheen::after {
                    display: none !important;
                }
            }
        </style>

        <div id="gx-order-show-root" data-no-reveal class="min-w-0 w-full space-y-5 sm:space-y-6">

            {{-- ============================================================ --}}
            {{-- HEADER DETAIL PESANAN (serasi dengan seluruh panel Gradexia) --}}
            {{-- ============================================================ --}}
            <header id="gx-od-header" data-od-reveal="down"
                class="gx-od-reveal relative overflow-hidden rounded-2xl border border-[#DCE8E8] bg-[#EFF5F5] px-5 py-5 sm:px-7 sm:py-6">

                {{-- Dekorasi latar halus --}}
                <div aria-hidden="true"
                    class="gx-od-orb-a pointer-events-none absolute -right-14 -top-14 h-48 w-48 rounded-full bg-[#08BDB5]/[0.13] blur-2xl">
                </div>
                <div aria-hidden="true"
                    class="gx-od-orb-b pointer-events-none absolute -bottom-16 left-1/3 h-36 w-36 rounded-full bg-[#087F83]/[0.07] blur-2xl">
                </div>
                <div aria-hidden="true"
                    class="pointer-events-none absolute inset-y-0 right-0 hidden w-56 opacity-[0.26] sm:block"
                    style="background-image: radial-gradient(circle at 1px 1px, #087F83 1px, transparent 0); background-size: 18px 18px; -webkit-mask-image: linear-gradient(to left, rgba(0,0,0,0.85), transparent); mask-image: linear-gradient(to left, rgba(0,0,0,0.85), transparent);">
                </div>

                <div class="relative z-10">

                    {{-- Tombol Kembali --}}
                    <div data-h-i="1" class="gx-od-hitem">
                        <a href="{{ $isSeller ? route('account.orders.incoming') : route('account.orders.index') }}"
                            class="group inline-flex h-9 w-fit items-center gap-2 rounded-full border border-[#CFDCDC] bg-white/95 px-4 text-xs font-semibold text-[#2E4348] shadow-sm shadow-[#043F42]/[0.04] outline-none backdrop-blur-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-[#087F83] hover:bg-[#E8F8F6] hover:text-[#043F42] focus-visible:ring-2 focus-visible:ring-[#087F83]/30">
                            <svg class="h-3.5 w-3.5 shrink-0 transition-transform duration-200 group-hover:-translate-x-0.5"
                                aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m12 19-7-7 7-7" />
                                <path d="M19 12H5" />
                            </svg>
                            <span>Kembali ke daftar pesanan</span>
                        </a>
                    </div>

                    <div class="mt-4 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                        <div class="min-w-0">
                            <div data-h-i="2"
                                class="gx-od-hitem mb-2.5 inline-flex items-center gap-2 rounded-full border border-[#C3E6E2] bg-white/85 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.16em] text-[#087F83] backdrop-blur-sm">
                                <span class="gx-od-dot-pulse h-1.5 w-1.5 rounded-full bg-[#08BDB5]"
                                    aria-hidden="true"></span>
                                Detail Pesanan
                            </div>

                            <div data-h-i="3" class="gx-od-hitem flex flex-wrap items-center gap-2.5">
                                <h1
                                    class="break-all font-mono text-xl font-extrabold tracking-tight tabular-nums text-[#182B30] sm:text-2xl">
                                    {{ $order->order_number }}
                                </h1>

                                <button type="button" data-copy-order="{{ $order->order_number }}"
                                    title="Salin nomor pesanan"
                                    aria-label="Salin nomor pesanan {{ $order->order_number }}"
                                    class="inline-flex h-8 w-8 shrink-0 cursor-pointer items-center justify-center rounded-xl border border-[#CFDCDC] bg-white/95 text-[#7D9195] outline-none backdrop-blur-sm transition-colors duration-200 hover:border-[#087F83] hover:bg-[#E8F8F6] hover:text-[#087F83] focus-visible:ring-2 focus-visible:ring-[#087F83]/30">
                                    <svg data-icon-copy class="h-4 w-4" aria-hidden="true" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <rect width="14" height="14" x="8" y="8" rx="2" ry="2" />
                                        <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2" />
                                    </svg>
                                    <svg data-icon-check class="hidden h-4 w-4 text-[#087F83]" aria-hidden="true"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20 6 9 17l-5-5" />
                                    </svg>
                                </button>
                            </div>

                            <div data-h-i="3"
                                class="gx-od-hitem mt-1.5 flex items-center gap-1.5 text-xs font-medium text-[#52666A]">
                                <svg class="h-3.5 w-3.5 shrink-0 text-[#087F83]" aria-hidden="true"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <polyline points="12 6 12 12 16 14" />
                                </svg>
                                <span>Dibuat {{ $order->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}</span>
                            </div>
                        </div>

                        <span data-h-i="4"
                            class="gx-od-hitem inline-flex h-9 w-fit shrink-0 items-center gap-2 rounded-full border px-4 text-xs font-bold leading-none backdrop-blur-sm {{ $statusStyles[$order->status] ?? 'border-[#DCE5E5] bg-white text-[#52666A]' }}">
                            <span
                                class="h-2 w-2 rounded-full {{ $statusDots[$order->status] ?? 'bg-[#839599]' }} {{ $shouldPulseStatus ? 'gx-od-dot-pulse' : '' }}"
                                aria-hidden="true"></span>
                            <span>{{ $statusLabel }}</span>
                        </span>
                    </div>

                </div>
            </header>

            {{-- ============================================================ --}}
            {{-- FLASH MESSAGES & VALIDATION ERRORS                           --}}
            {{-- ============================================================ --}}
            @if (session('success'))
                <div data-gx-alert role="status" data-od-reveal="down"
                    class="gx-od-reveal flex items-start justify-between gap-3 rounded-xl border border-[#C3E6E2] bg-[#EDF8F6] px-4 py-3.5 text-sm font-medium text-[#043F42] sm:px-5">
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
                <div data-gx-alert role="alert" data-od-reveal="down"
                    class="gx-od-reveal flex items-start justify-between gap-3 rounded-xl border border-[#F3C6C6] bg-[#FDF1F1] px-4 py-3.5 text-sm font-medium text-[#B83B3B] sm:px-5">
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

            @if ($errors->any())
                <div data-gx-alert role="alert" data-od-reveal="down"
                    class="gx-od-reveal flex items-start justify-between gap-3 rounded-xl border border-[#F3C6C6] bg-[#FDF1F1] px-4 py-3.5 text-sm text-[#B83B3B] sm:px-5">
                    <div class="flex min-w-0 items-start gap-3">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#DC5555]" aria-hidden="true" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M12 8v4" />
                            <path d="M12 16h.01" />
                        </svg>
                        <div class="min-w-0">
                            <p class="font-bold text-[#9C2F2F]">Terjadi kesalahan input:</p>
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
            {{-- PROGRES PESANAN / BANNER PEMBATALAN                          --}}
            {{-- ============================================================ --}}
            @if ($order->status !== 'cancelled')
                <section data-od-reveal="up"
                    class="gx-od-reveal overflow-hidden rounded-2xl border border-[#DCE5E5] bg-white shadow-sm shadow-[#043F42]/[0.03]">

                    <div
                        class="flex flex-wrap items-center justify-between gap-2 border-b border-[#EDF1F1] bg-[#F5F8F8] px-5 py-3.5 sm:px-6">
                        <h2 class="font-heading text-base font-extrabold tracking-tight text-[#182B30]">
                            Progres Pesanan<span class="text-[#08BDB5]">.</span>
                        </h2>
                        @if ($currentStep !== false)
                            <span
                                class="inline-flex items-center rounded-full border border-[#C3E6E2] bg-[#E8F8F6] px-2.5 py-0.5 text-[11px] font-bold tabular-nums text-[#087F83]">
                                Tahap {{ $currentStep + 1 }}/{{ count($statusOrder) }}
                            </span>
                        @endif
                    </div>

                    <div class="px-4 py-6 sm:px-6 sm:py-7">
                        <div class="relative">
                            {{-- Garis Track Background (center vertikal h-9/sm:h-10) --}}
                            <div aria-hidden="true"
                                class="pointer-events-none absolute left-[12.5%] right-[12.5%] top-[16px] h-1 overflow-hidden rounded-full bg-[#E6EFEF] sm:top-[18px]">
                                <div class="gx-od-progress-fill h-full rounded-full bg-[#087F83]"
                                    style="width: {{ $progressPercent }}%;">
                                </div>
                            </div>

                            <ol class="relative z-10 grid grid-cols-4 gap-1 sm:gap-2">
                                @foreach ($statusSteps as $step => $label)
                                    @php
                                        $stepIndex = array_search($step, $statusOrder, true);
                                        $isCompleted = $currentStep !== false && $stepIndex <= $currentStep;
                                        $isCurrent = $currentStep !== false && $stepIndex === $currentStep;
                                    @endphp

                                    <li class="flex flex-col items-center text-center"
                                        @if ($isCurrent) aria-current="step" @endif>
                                        <div
                                            class="flex h-9 w-9 items-center justify-center rounded-full text-xs font-extrabold tabular-nums transition-colors duration-200 sm:h-10 sm:w-10 {{ $isCurrent ? 'bg-[#043F42] text-white shadow-sm shadow-[#043F42]/20 ring-4 ring-[#C3E6E2]/70' : ($isCompleted ? 'bg-[#087F83] text-white' : 'border border-[#DCE5E5] bg-[#F5F8F8] text-[#839599]') }}">
                                            @if ($isCompleted)
                                                <svg class="h-4 w-4 sm:h-5 sm:w-5" aria-hidden="true"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2.6" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M20 6 9 17l-5-5" />
                                                </svg>
                                            @else
                                                <span>{{ $stepIndex + 1 }}</span>
                                            @endif
                                        </div>

                                        <span
                                            class="mt-2.5 block px-0.5 text-[11px] leading-snug sm:px-1 sm:text-xs {{ $isCurrent ? 'font-extrabold text-[#182B30]' : ($isCompleted ? 'font-bold text-[#087F83]' : 'font-medium text-[#839599]') }}">
                                            {{ $label }}
                                        </span>
                                    </li>
                                @endforeach
                            </ol>
                        </div>
                    </div>

                </section>
            @else
                <section data-od-reveal="up"
                    class="gx-od-reveal flex items-start gap-3.5 rounded-2xl border border-[#F3C6C6] bg-[#FDF1F1] p-5 sm:p-6">
                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-[#F3C6C6] bg-white text-[#DC5555]">
                        <svg class="h-5 w-5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <path d="m15 9-6 6" />
                            <path d="m9 9 6 6" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h2 class="font-heading text-base font-extrabold text-[#9C2F2F]">
                            Pesanan Telah Dibatalkan
                        </h2>
                        <p class="mt-1 text-sm leading-relaxed text-[#8C2D2D]">
                            Transaksi ini tidak dapat dilanjutkan. Lihat rincian pembatalan di bawah untuk informasi
                            selengkapnya.
                        </p>
                    </div>
                </section>
            @endif

            {{-- ============================================================ --}}
            {{-- GRID UTAMA (2/3 Konten + 1/3 Sidebar)                        --}}
            {{-- ============================================================ --}}
            <div class="grid gap-5 sm:gap-6 lg:grid-cols-3">

                {{-- KONTEN UTAMA --}}
                <div class="min-w-0 space-y-5 sm:space-y-6 lg:col-span-2">

                    {{-- PRODUK PESANAN --}}
                    <section data-od-reveal="up"
                        class="gx-od-reveal overflow-hidden rounded-2xl border border-[#DCE5E5] bg-white shadow-sm shadow-[#043F42]/[0.03]">

                        <div
                            class="flex items-center justify-between gap-3 border-b border-[#EDF1F1] bg-[#F5F8F8] px-5 py-4 sm:px-6">
                            <h2 class="font-heading text-base font-extrabold tracking-tight text-[#182B30]">
                                Produk Pesanan<span class="text-[#08BDB5]">.</span>
                            </h2>

                            <span
                                class="inline-flex items-center rounded-full border border-[#C3E6E2] bg-[#E8F8F6] px-2.5 py-0.5 text-[11px] font-bold tabular-nums text-[#087F83]">
                                {{ $totalQuantity }} unit
                            </span>
                        </div>

                        <div class="divide-y divide-[#EDF1F1] px-5 sm:px-6">

                            @foreach ($order->items as $item)
                                @php
                                    $itemUid = 'item-' . ($item->id ?? $loop->index);
                                @endphp
                                <div class="py-5">

                                    <div class="flex gap-3.5 sm:gap-4">

                                        {{-- Gambar Produk --}}
                                        <div
                                            class="h-20 w-20 shrink-0 overflow-hidden rounded-xl border border-[#DCE5E5] bg-[#EFF5F5]">
                                            @if ($item->product_image)
                                                <img src="{{ \Illuminate\Support\Facades\Storage::url($item->product_image) }}"
                                                    alt="{{ $item->product_name }}"
                                                    class="h-full w-full object-cover" loading="lazy"
                                                    onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">
                                                <div
                                                    class="hidden h-full w-full items-center justify-center text-[#9FB0B3]">
                                                    <svg class="h-6 w-6" aria-hidden="true" viewBox="0 0 24 24"
                                                        fill="none" stroke="currentColor" stroke-width="1.6"
                                                        stroke-linecap="round" stroke-linejoin="round">
                                                        <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                                                        <circle cx="9" cy="9" r="2" />
                                                        <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                                    </svg>
                                                </div>
                                            @else
                                                <div
                                                    class="flex h-full w-full items-center justify-center text-[#9FB0B3]">
                                                    <svg class="h-6 w-6" aria-hidden="true" viewBox="0 0 24 24"
                                                        fill="none" stroke="currentColor" stroke-width="1.6"
                                                        stroke-linecap="round" stroke-linejoin="round">
                                                        <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                                                        <circle cx="9" cy="9" r="2" />
                                                        <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>

                                        {{-- Informasi Produk --}}
                                        <div
                                            class="flex min-w-0 flex-1 flex-col justify-between gap-2 sm:flex-row sm:items-start">
                                            <div class="min-w-0">
                                                <h3
                                                    class="font-heading text-sm font-extrabold leading-snug text-[#182B30] sm:text-base">
                                                    {{ $item->product_name }}
                                                </h3>

                                                <div class="mt-1.5 flex flex-wrap items-center gap-2">
                                                    <span
                                                        class="inline-flex items-center rounded-full border border-[#DCE5E5] bg-[#F5F8F8] px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-[0.08em] text-[#52666A]">
                                                        {{ ucfirst((string) $item->product_type) }}
                                                    </span>
                                                    <span class="text-xs font-medium tabular-nums text-[#7D9195]">
                                                        {{ $item->quantity }} unit
                                                    </span>
                                                </div>
                                            </div>

                                            <span
                                                class="shrink-0 whitespace-nowrap font-heading text-base font-extrabold tabular-nums text-[#087F83] sm:text-right">
                                                Rp{{ number_format((float) $item->subtotal, 0, ',', '.') }}
                                            </span>
                                        </div>

                                    </div>

                                    {{-- Komponen Bundle --}}
                                    @if ($item->product_type === 'bundle' && $item->bundleItems->isNotEmpty())
                                        <div
                                            class="mt-4 rounded-xl border border-[#DCE5E5] bg-[#F5F8F8] p-4 sm:ml-24">
                                            <div class="mb-2.5 flex items-center gap-1.5">
                                                <svg class="h-3.5 w-3.5 text-[#087F83]" aria-hidden="true"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="m7.5 4.27 9 5.15" />
                                                    <path
                                                        d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                                    <path d="m3.3 7 8.7 5 8.7-5" />
                                                    <path d="M12 22V12" />
                                                </svg>
                                                <span
                                                    class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#52666A]">
                                                    Isi Bundle
                                                </span>
                                            </div>

                                            <div class="space-y-2">
                                                @foreach ($item->bundleItems as $component)
                                                    <div
                                                        class="flex items-center justify-between gap-3 text-xs text-[#52666A]">
                                                        <span class="min-w-0 truncate font-medium">
                                                            {{ $component->product_name }}
                                                        </span>
                                                        <span
                                                            class="shrink-0 rounded-full border border-[#DCE5E5] bg-white px-2.5 py-0.5 text-[11px] font-bold tabular-nums text-[#182B30]">
                                                            {{ $component->quantity_per_bundle * $item->quantity }} unit
                                                        </span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    {{-- Ulasan Produk --}}
                                    @if ($canReview)
                                        <div
                                            class="mt-4 rounded-xl border border-[#DCE5E5] bg-[#F5F8F8] p-4 sm:ml-24">

                                            @if ($item->productReview)
                                                <div class="flex flex-wrap items-center justify-between gap-2">
                                                    <span class="text-sm font-bold text-[#182B30]">
                                                        Ulasan Produk
                                                    </span>

                                                    <span
                                                        class="inline-flex items-center gap-1 rounded-full border border-[#C3E6E2] bg-[#E8F8F6] px-2.5 py-0.5 text-[11px] font-bold text-[#087F83]">
                                                        <svg class="h-3 w-3" aria-hidden="true"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="2.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M20 6 9 17l-5-5" />
                                                        </svg>
                                                        Sudah Diulas
                                                    </span>
                                                </div>

                                                <div class="mt-2.5 flex items-center gap-1"
                                                    aria-label="Rating {{ $item->productReview->rating }} dari 5">
                                                    @for ($s = 1; $s <= 5; $s++)
                                                        <svg class="h-4 w-4 {{ $s <= $item->productReview->rating ? 'text-[#E59F1B]' : 'text-[#D5E1E1]' }}"
                                                            aria-hidden="true" viewBox="0 0 20 20"
                                                            fill="currentColor">
                                                            <path
                                                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.367 2.448a1 1 0 00-.364 1.118l1.287 3.957c.3.921-.755 1.688-1.54 1.118l-3.367-2.448a1 1 0 00-1.175 0l-3.367 2.448c-.784.57-1.838-.197-1.539-1.118l1.287-3.957a1 1 0 00-.364-1.118L2.073 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.957z" />
                                                        </svg>
                                                    @endfor
                                                    <span class="ml-1.5 text-xs font-bold tabular-nums text-[#52666A]">
                                                        {{ $item->productReview->rating }}/5
                                                    </span>
                                                </div>

                                                @if ($item->productReview->comment)
                                                    <p
                                                        class="mt-2 whitespace-pre-line text-sm leading-relaxed text-[#52666A]">{{ trim((string) $item->productReview->comment) }}</p>
                                                @endif
                                            @else
                                                <p class="text-sm font-bold text-[#182B30]">
                                                    Berikan Ulasan Produk
                                                </p>

                                                <form action="{{ route('account.reviews.product', $item) }}"
                                                    method="POST" class="mt-3 space-y-3" data-star-form
                                                    data-guard-submit>
                                                    @csrf

                                                    <div>
                                                        <div class="mb-1.5 flex items-center justify-between gap-2">
                                                            <label for="rating-{{ $itemUid }}"
                                                                class="text-[11px] font-bold uppercase tracking-[0.10em] text-[#7D9195]">
                                                                Rating
                                                            </label>
                                                            <span data-star-label
                                                                class="text-[11px] font-semibold text-[#839599]">
                                                                Belum dipilih
                                                            </span>
                                                        </div>

                                                        <div class="mb-2 flex items-center gap-1" data-star-picker
                                                            role="group" aria-label="Pilih rating bintang produk">
                                                            @for ($star = 1; $star <= 5; $star++)
                                                                <button type="button"
                                                                    data-star-btn="{{ $star }}"
                                                                    aria-pressed="false"
                                                                    aria-label="Beri rating {{ $star }} bintang"
                                                                    class="cursor-pointer rounded-md p-0.5 text-[#D5E1E1] outline-none transition-transform duration-150 hover:scale-110 focus-visible:ring-2 focus-visible:ring-[#087F83]/35">
                                                                    <svg class="h-6 w-6" aria-hidden="true"
                                                                        viewBox="0 0 20 20" fill="currentColor">
                                                                        <path
                                                                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.367 2.448a1 1 0 00-.364 1.118l1.287 3.957c.3.921-.755 1.688-1.54 1.118l-3.367-2.448a1 1 0 00-1.175 0l-3.367 2.448c-.784.57-1.838-.197-1.539-1.118l1.287-3.957a1 1 0 00-.364-1.118L2.073 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.957z" />
                                                                    </svg>
                                                                </button>
                                                            @endfor
                                                        </div>

                                                        <select id="rating-{{ $itemUid }}" name="rating" required
                                                            data-star-select
                                                            class="{{ $fieldBase }} bg-white font-medium">
                                                            <option value="">Pilih rating</option>
                                                            @for ($rating = 5; $rating >= 1; $rating--)
                                                                <option value="{{ $rating }}"
                                                                    {{ old('rating') == $rating ? 'selected' : '' }}>
                                                                    {{ $rating }} - {{ str_repeat('★', $rating) }}
                                                                </option>
                                                            @endfor
                                                        </select>
                                                    </div>

                                                    <div>
                                                        <div class="mb-1.5 flex items-center justify-between gap-2">
                                                            <label for="comment-{{ $itemUid }}"
                                                                class="text-[11px] font-bold uppercase tracking-[0.10em] text-[#7D9195]">
                                                                Komentar <span class="font-normal normal-case tracking-normal text-[#839599]">(opsional)</span>
                                                            </label>
                                                            <span data-char-counter="comment-{{ $itemUid }}"
                                                                class="text-[11px] font-medium tabular-nums text-[#839599]">
                                                                0/2000
                                                            </span>
                                                        </div>

                                                        <textarea id="comment-{{ $itemUid }}" name="comment" rows="2" maxlength="2000"
                                                            placeholder="Bagaimana pengalamanmu dengan produk ini?"
                                                            class="{{ $fieldBase }} resize-y bg-white leading-relaxed">{{ old('comment') }}</textarea>
                                                    </div>

                                                    <button type="submit" data-loading-text="Mengirim..."
                                                        class="gx-od-btn-sheen inline-flex h-9 cursor-pointer items-center justify-center gap-2 rounded-full bg-[#043F42] px-5 text-xs font-semibold text-white shadow-sm outline-none transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#087F83] active:scale-[0.98] focus-visible:ring-2 focus-visible:ring-[#087F83]/40 disabled:cursor-not-allowed disabled:opacity-70 disabled:hover:translate-y-0">
                                                        Kirim Ulasan
                                                    </button>
                                                </form>
                                            @endif

                                        </div>
                                    @endif

                                </div>
                            @endforeach

                        </div>

                    </section>

                    {{-- INFORMASI MEETUP --}}
                    <section data-od-reveal="up"
                        class="gx-od-reveal overflow-hidden rounded-2xl border border-[#DCE5E5] bg-white shadow-sm shadow-[#043F42]/[0.03]">

                        <div
                            class="flex items-center gap-2.5 border-b border-[#EDF1F1] bg-[#F5F8F8] px-5 py-4 sm:px-6">
                            <div
                                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl border border-[#C3E6E2] bg-[#E8F8F6] text-[#087F83]">
                                <svg class="h-4 w-4" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                    <circle cx="12" cy="10" r="3" />
                                </svg>
                            </div>

                            <h2 class="font-heading text-base font-extrabold tracking-tight text-[#182B30]">
                                Informasi Meetup<span class="text-[#08BDB5]">.</span>
                            </h2>
                        </div>

                        <div class="space-y-4 p-5 sm:p-6">
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div class="rounded-xl border border-[#DCE5E5] bg-[#F5F8F8] p-4">
                                    <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7D9195]">
                                        Lokasi Pertemuan
                                    </p>
                                    <p
                                        class="mt-1 text-sm font-bold leading-snug {{ $order->meetup_location ? 'text-[#182B30]' : 'italic text-[#839599]' }}">
                                        {{ $order->meetup_location ?: 'Belum ditentukan' }}
                                    </p>
                                </div>

                                <div class="rounded-xl border border-[#DCE5E5] bg-[#F5F8F8] p-4">
                                    <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7D9195]">
                                        Jadwal Pertemuan
                                    </p>
                                    <p
                                        class="mt-1 text-sm font-bold leading-snug {{ $order->meetup_at ? 'text-[#182B30]' : 'italic text-[#839599]' }}">
                                        {{ $order->meetup_at?->translatedFormat('d F Y, H:i') ?? '-' }}
                                    </p>
                                </div>
                            </div>

                            <div class="rounded-xl border border-[#DCE5E5] bg-[#F5F8F8] p-4">
                                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7D9195]">
                                    Catatan Tambahan
                                </p>
                                <p
                                    class="mt-1 whitespace-pre-line text-sm leading-relaxed {{ $order->meetup_notes ? 'text-[#52666A]' : 'italic text-[#839599]' }}">{{ $order->meetup_notes ? trim((string) $order->meetup_notes) : 'Tidak ada catatan.' }}</p>
                            </div>
                        </div>

                    </section>

                    {{-- INFORMASI PEMBATALAN --}}
                    @if ($order->status === 'cancelled')
                        <section data-od-reveal="up"
                            class="gx-od-reveal overflow-hidden rounded-2xl border border-[#F3C6C6] bg-[#FDF1F1]/75 shadow-sm shadow-[#043F42]/[0.03]">

                            <div
                                class="flex items-center gap-2.5 border-b border-[#F3C6C6]/80 bg-[#FDF1F1] px-5 py-4 sm:px-6">
                                <div
                                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl border border-[#F3C6C6] bg-white text-[#DC5555]">
                                    <svg class="h-4 w-4" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10" />
                                        <path d="M12 8v4" />
                                        <path d="M12 16h.01" />
                                    </svg>
                                </div>

                                <h2 class="font-heading text-base font-extrabold text-[#9C2F2F]">
                                    Informasi Pembatalan
                                </h2>
                            </div>

                            <div class="space-y-4 p-5 sm:p-6">
                                <div class="rounded-xl border border-[#F3C6C6]/80 bg-white/85 p-4">
                                    <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#B83B3B]">
                                        Alasan Pembatalan
                                    </p>
                                    <p
                                        class="mt-1 whitespace-pre-line text-sm leading-relaxed {{ $order->cancellation_reason ? 'text-[#6E2323]' : 'italic text-[#9E5D5D]' }}">{{ $order->cancellation_reason ? trim((string) $order->cancellation_reason) : 'Tidak ada alasan yang dicantumkan.' }}</p>
                                </div>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div class="rounded-xl border border-[#F3C6C6]/80 bg-white/85 p-4">
                                        <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#B83B3B]">
                                            Waktu Pembatalan
                                        </p>
                                        <p class="mt-1 text-sm font-bold text-[#6E2323]">
                                            {{ $order->cancelled_at?->translatedFormat('d F Y, H:i') ?? '-' }}
                                        </p>
                                    </div>

                                    <div class="rounded-xl border border-[#F3C6C6]/80 bg-white/85 p-4">
                                        <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#B83B3B]">
                                            Dibatalkan Oleh
                                        </p>
                                        <p class="mt-1 text-sm font-bold text-[#6E2323]">
                                            {{ $order->cancelledBy?->name ?? 'Tidak diketahui' }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                        </section>
                    @endif

                </div>

                {{-- SIDEBAR --}}
                <aside class="min-w-0 space-y-5 sm:space-y-6">

                    {{-- RINGKASAN PEMBAYARAN --}}
                    <section data-od-reveal="up"
                        class="gx-od-reveal overflow-hidden rounded-2xl border border-[#DCE5E5] bg-white shadow-sm shadow-[#043F42]/[0.03]">

                        <div class="border-b border-[#EDF1F1] bg-[#F5F8F8] px-5 py-4 sm:px-6">
                            <h2 class="font-heading text-base font-extrabold tracking-tight text-[#182B30]">
                                Ringkasan Pembayaran<span class="text-[#08BDB5]">.</span>
                            </h2>
                        </div>

                        <div class="p-5 sm:p-6">
                            <div class="space-y-3 text-sm">

                                <div class="flex items-center justify-between gap-3 text-[#64787C]">
                                    <span>Subtotal</span>
                                    <span class="font-semibold tabular-nums text-[#182B30]">
                                        Rp{{ number_format((float) $order->subtotal, 0, ',', '.') }}
                                    </span>
                                </div>

                                <div class="flex items-center justify-between gap-3 text-[#64787C]">
                                    <span>Metode Pembayaran</span>
                                    <span
                                        class="inline-flex items-center rounded-full border border-[#DCE5E5] bg-[#F5F8F8] px-2.5 py-0.5 text-xs font-extrabold text-[#182B30]">
                                        COD
                                    </span>
                                </div>

                                <div class="border-t border-dashed border-[#CFDCDC] pt-3.5">
                                    <div class="flex items-baseline justify-between gap-3">
                                        <span class="font-bold text-[#182B30]">Total</span>
                                        <span
                                            class="font-heading text-xl font-extrabold tracking-tight tabular-nums text-[#087F83]">
                                            Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>

                                <div class="pt-1">
                                    <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7D9195]">
                                        Status Pembayaran
                                    </p>

                                    <span
                                        class="mt-2 inline-flex items-center gap-1.5 rounded-full border px-3 py-1.5 text-xs font-bold leading-none {{ $paymentStyle }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $paymentDot }}"
                                            aria-hidden="true"></span>
                                        {{ $paymentLabel }}
                                    </span>
                                </div>

                            </div>

                            <div
                                class="mt-5 flex items-start gap-2.5 rounded-xl border border-[#C3E6E2] bg-[#EDF8F6] p-3.5">
                                <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#087F83]" aria-hidden="true"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="M12 16v-4" />
                                    <path d="M12 8h.01" />
                                </svg>
                                <p class="text-xs leading-relaxed text-[#043F42]">
                                    Pembayaran dilakukan secara langsung kepada penjual ketika serah terima pesanan.
                                </p>
                            </div>
                        </div>

                    </section>

                    {{-- INFORMASI PIHAK TERKAIT --}}
                    <section data-od-reveal="up"
                        class="gx-od-reveal overflow-hidden rounded-2xl border border-[#DCE5E5] bg-white shadow-sm shadow-[#043F42]/[0.03]">

                        <div class="border-b border-[#EDF1F1] bg-[#F5F8F8] px-5 py-4 sm:px-6">
                            <h2 class="font-heading text-base font-extrabold tracking-tight text-[#182B30]">
                                {{ $isBuyer ? 'Informasi Penjual' : 'Informasi Pembeli' }}<span class="text-[#08BDB5]">.</span>
                            </h2>
                        </div>

                        <div class="flex items-center gap-3.5 p-5 sm:p-6">
                            @if ($isBuyer)
                                <div
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-[#C3E6E2] bg-[#E8F8F6] text-[#087F83]">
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
                                    <p class="truncate text-sm font-extrabold text-[#182B30]">
                                        {{ $storeName }}
                                    </p>
                                    <p class="text-xs font-medium text-[#7D9195]">
                                        Penjual Gradexia
                                    </p>
                                </div>
                            @else
                                <div
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#043F42] font-heading text-base font-extrabold leading-none text-white shadow-sm">
                                    {{ $buyerInitial }}
                                </div>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-extrabold text-[#182B30]">
                                        {{ $buyerName }}
                                    </p>
                                    <p class="text-xs font-medium text-[#7D9195]">
                                        Pembeli Gradexia
                                    </p>
                                </div>
                            @endif
                        </div>

                    </section>

                    {{-- ULASAN TOKO --}}
                    @if ($canReview)
                        <section data-od-reveal="up"
                            class="gx-od-reveal overflow-hidden rounded-2xl border border-[#DCE5E5] bg-white shadow-sm shadow-[#043F42]/[0.03]">

                            <div class="border-b border-[#EDF1F1] bg-[#F5F8F8] px-5 py-4 sm:px-6">
                                <h2 class="font-heading text-base font-extrabold tracking-tight text-[#182B30]">
                                    Ulasan Toko<span class="text-[#08BDB5]">.</span>
                                </h2>
                            </div>

                            <div class="p-5 sm:p-6">
                                @if ($order->storeReview)
                                    <div>
                                        <span
                                            class="inline-flex items-center gap-1 rounded-full border border-[#C3E6E2] bg-[#E8F8F6] px-2.5 py-0.5 text-[11px] font-bold text-[#087F83]">
                                            <svg class="h-3 w-3" aria-hidden="true" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="2.6"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M20 6 9 17l-5-5" />
                                            </svg>
                                            Sudah Diulas
                                        </span>

                                        <div class="mt-3 flex items-center gap-1"
                                            aria-label="Rating toko {{ $order->storeReview->rating }} dari 5">
                                            @for ($s = 1; $s <= 5; $s++)
                                                <svg class="h-5 w-5 {{ $s <= $order->storeReview->rating ? 'text-[#E59F1B]' : 'text-[#D5E1E1]' }}"
                                                    aria-hidden="true" viewBox="0 0 20 20" fill="currentColor">
                                                    <path
                                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.367 2.448a1 1 0 00-.364 1.118l1.287 3.957c.3.921-.755 1.688-1.54 1.118l-3.367-2.448a1 1 0 00-1.175 0l-3.367 2.448c-.784.57-1.838-.197-1.539-1.118l1.287-3.957a1 1 0 00-.364-1.118L2.073 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.957z" />
                                                </svg>
                                            @endfor
                                            <span class="ml-1.5 text-xs font-bold tabular-nums text-[#52666A]">
                                                {{ $order->storeReview->rating }}/5
                                            </span>
                                        </div>

                                        @if ($order->storeReview->comment)
                                            <p
                                                class="mt-2 whitespace-pre-line text-sm leading-relaxed text-[#52666A]">{{ trim((string) $order->storeReview->comment) }}</p>
                                        @endif
                                    </div>
                                @else
                                    <p class="text-xs leading-relaxed text-[#64787C]">
                                        Bagaimana pengalamanmu bertransaksi dengan toko ini?
                                    </p>

                                    <form action="{{ route('account.reviews.store', $order) }}" method="POST"
                                        class="mt-4 space-y-3" data-star-form data-guard-submit>
                                        @csrf

                                        <div>
                                            <div class="mb-1.5 flex items-center justify-between gap-2">
                                                <label for="store-rating"
                                                    class="text-[11px] font-bold uppercase tracking-[0.10em] text-[#7D9195]">
                                                    Rating Toko
                                                </label>
                                                <span data-star-label
                                                    class="text-[11px] font-semibold text-[#839599]">
                                                    Belum dipilih
                                                </span>
                                            </div>

                                            <div class="mb-2 flex items-center gap-1" data-star-picker role="group"
                                                aria-label="Pilih rating bintang toko">
                                                @for ($star = 1; $star <= 5; $star++)
                                                    <button type="button" data-star-btn="{{ $star }}"
                                                        aria-pressed="false"
                                                        aria-label="Beri rating toko {{ $star }} bintang"
                                                        class="cursor-pointer rounded-md p-0.5 text-[#D5E1E1] outline-none transition-transform duration-150 hover:scale-110 focus-visible:ring-2 focus-visible:ring-[#087F83]/35">
                                                        <svg class="h-6 w-6" aria-hidden="true" viewBox="0 0 20 20"
                                                            fill="currentColor">
                                                            <path
                                                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.367 2.448a1 1 0 00-.364 1.118l1.287 3.957c.3.921-.755 1.688-1.54 1.118l-3.367-2.448a1 1 0 00-1.175 0l-3.367 2.448c-.784.57-1.838-.197-1.539-1.118l1.287-3.957a1 1 0 00-.364-1.118L2.073 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.957z" />
                                                        </svg>
                                                    </button>
                                                @endfor
                                            </div>

                                            <select id="store-rating" name="rating" required data-star-select
                                                class="{{ $fieldBase }} font-medium">
                                                <option value="">Pilih rating</option>
                                                @for ($rating = 5; $rating >= 1; $rating--)
                                                    <option value="{{ $rating }}"
                                                        {{ old('rating') == $rating ? 'selected' : '' }}>
                                                        {{ $rating }} - {{ str_repeat('★', $rating) }}
                                                    </option>
                                                @endfor
                                            </select>
                                        </div>

                                        <div>
                                            <div class="mb-1.5 flex items-center justify-between gap-2">
                                                <label for="store-comment"
                                                    class="text-[11px] font-bold uppercase tracking-[0.10em] text-[#7D9195]">
                                                    Komentar <span class="font-normal normal-case tracking-normal text-[#839599]">(opsional)</span>
                                                </label>
                                                <span data-char-counter="store-comment"
                                                    class="text-[11px] font-medium tabular-nums text-[#839599]">
                                                    0/2000
                                                </span>
                                            </div>

                                            <textarea id="store-comment" name="comment" rows="3" maxlength="2000"
                                                placeholder="Ceritakan pengalamanmu..."
                                                class="{{ $fieldBase }} resize-y leading-relaxed">{{ old('comment') }}</textarea>
                                        </div>

                                        <button type="submit" data-loading-text="Mengirim..."
                                            class="gx-od-btn-sheen inline-flex h-11 w-full cursor-pointer items-center justify-center gap-2 rounded-full bg-[#043F42] px-5 text-sm font-semibold text-white shadow-sm outline-none transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#087F83] hover:shadow-md hover:shadow-[#043F42]/20 active:scale-[0.98] focus-visible:ring-2 focus-visible:ring-[#087F83]/40 disabled:cursor-not-allowed disabled:opacity-70 disabled:hover:translate-y-0">
                                            Kirim Ulasan Toko
                                        </button>
                                    </form>
                                @endif
                            </div>

                        </section>
                    @endif

                    {{-- TINDAKAN PENJUAL --}}
                    @if ($isSeller && $nextStatus)
                        <section data-od-reveal="up"
                            class="gx-od-reveal overflow-hidden rounded-2xl border border-[#C3E6E2] bg-white shadow-sm shadow-[#043F42]/[0.04]">

                            <div
                                class="flex items-center gap-2 border-b border-[#D7EFEC] bg-[#EDF8F6] px-5 py-4 sm:px-6">
                                <span class="gx-od-dot-pulse h-2 w-2 rounded-full bg-[#08BDB5]"
                                    aria-hidden="true"></span>
                                <h2 class="font-heading text-base font-extrabold tracking-tight text-[#043F42]">
                                    Tindakan Penjual
                                </h2>
                            </div>

                            <div class="p-5 sm:p-6">
                                <p class="text-xs leading-relaxed text-[#52666A]">
                                    {{ $nextStatus['description'] }}
                                </p>

                                <form action="{{ route('account.orders.status', $order) }}" method="POST"
                                    class="mt-4" data-guard-submit
                                    data-confirm="Yakin ingin memperbarui status pesanan?">
                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden" name="status" value="{{ $nextStatus['value'] }}">

                                    <button type="submit" data-loading-text="Memperbarui..."
                                        class="gx-od-btn-sheen group inline-flex h-11 w-full cursor-pointer items-center justify-center gap-2 rounded-full bg-[#043F42] px-5 text-sm font-semibold text-white shadow-sm outline-none transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#087F83] hover:shadow-md hover:shadow-[#043F42]/20 active:scale-[0.98] focus-visible:ring-2 focus-visible:ring-[#087F83]/40 disabled:cursor-not-allowed disabled:opacity-70 disabled:hover:translate-y-0">
                                        <span>{{ $nextStatus['label'] }}</span>
                                        <svg class="h-4 w-4 shrink-0 transition-transform duration-200 group-hover:translate-x-0.5"
                                            aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M5 12h14" />
                                            <path d="m12 5 7 7-7 7" />
                                        </svg>
                                    </button>
                                </form>
                            </div>

                        </section>
                    @endif

                    {{-- PEMBATALAN PESANAN --}}
                    @if ($canCancel)
                        <section data-od-reveal="up"
                            class="gx-od-reveal overflow-hidden rounded-2xl border border-[#F3C6C6] bg-white shadow-sm shadow-[#043F42]/[0.03]">

                            <div class="border-b border-[#F8DADA] bg-[#FDF1F1]/70 px-5 py-4 sm:px-6">
                                <h2 class="font-heading text-base font-extrabold tracking-tight text-[#9C2F2F]">
                                    Batalkan Pesanan
                                </h2>
                            </div>

                            <div class="p-5 sm:p-6">
                                <p class="text-xs leading-relaxed text-[#64787C]">
                                    Pesanan dapat dibatalkan sebelum selesai. Stok akan dikembalikan apabila pembatalan
                                    berhasil.
                                </p>

                                <form action="{{ route('account.orders.cancel', $order) }}" method="POST"
                                    class="mt-4 space-y-3" data-guard-submit
                                    data-confirm="Yakin ingin membatalkan pesanan ini?">
                                    @csrf
                                    @method('PATCH')

                                    <div>
                                        <div class="mb-1.5 flex items-center justify-between gap-2">
                                            <label for="cancellation_reason"
                                                class="text-[11px] font-bold uppercase tracking-[0.10em] text-[#7D9195]">
                                                Alasan Pembatalan <span class="text-[#DC5555]">*</span>
                                            </label>
                                            <span data-char-counter="cancellation_reason"
                                                class="text-[11px] font-medium tabular-nums text-[#839599]">
                                                0/1000
                                            </span>
                                        </div>

                                        <textarea id="cancellation_reason" name="cancellation_reason" rows="3" required
                                            minlength="5" maxlength="1000"
                                            placeholder="Tuliskan alasan pembatalan..."
                                            class="w-full resize-y rounded-xl border border-[#DCE5E5] bg-[#F5F8F8] px-3.5 py-2.5 text-sm leading-relaxed text-[#182B30] placeholder:text-[#839599] outline-none transition-all duration-200 focus:border-[#DC5555] focus:bg-white focus:ring-2 focus:ring-[#DC5555]/15">{{ old('cancellation_reason') }}</textarea>

                                        <p id="cancel-reason-hint" class="mt-1.5 text-[11px] text-[#7D9195]">
                                            Minimal 5 karakter dan maksimal 1000 karakter.
                                        </p>
                                    </div>

                                    <button type="submit" data-loading-text="Membatalkan..."
                                        class="inline-flex h-11 w-full cursor-pointer items-center justify-center gap-2 rounded-full border border-[#F3C6C6] bg-white px-5 text-sm font-semibold text-[#B83B3B] outline-none transition-all duration-200 hover:border-[#DC5555] hover:bg-[#FDF1F1] active:scale-[0.98] focus-visible:ring-2 focus-visible:ring-[#DC5555]/30 disabled:cursor-not-allowed disabled:opacity-70">
                                        Batalkan Pesanan
                                    </button>
                                </form>
                            </div>

                        </section>
                    @endif

                </aside>

            </div>

        </div>

        {{-- ================================================================ --}}
        {{-- SCOPED SCRIPT: ANIMATION, COPY, STAR RATING, COUNTER & GUARDS    --}}
        {{-- ================================================================ --}}
        <script>
            (function() {
                const root = document.getElementById('gx-order-show-root');
                if (!root) return;

                const prefersReduced = window.matchMedia &&
                    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

                // --------------------------------------------------------------
                // 1. One-Shot Smooth Scroll Reveal
                // --------------------------------------------------------------
                if (!prefersReduced && typeof IntersectionObserver !== 'undefined') {
                    const targets = Array.from(root.querySelectorAll('.gx-od-reveal'));

                    function settle(el) {
                        clearTimeout(el._gxOdTimer);
                        el.classList.add('gx-od-settled');
                        el.style.transitionDelay = '';
                    }

                    function reveal(el, delayMs) {
                        if (el.classList.contains('gx-od-in') || el.classList.contains('gx-od-settled')) return;
                        if (delayMs > 0) el.style.transitionDelay = delayMs + 'ms';
                        el.classList.add('gx-od-in');
                        clearTimeout(el._gxOdTimer);
                        el._gxOdTimer = setTimeout(() => settle(el), delayMs + 850);
                    }

                    targets.forEach(function(el) {
                        el.addEventListener('transitionend', function(e) {
                            if (e.target !== el || e.propertyName !== 'transform') return;
                            if (el.classList.contains('gx-od-in')) settle(el);
                        });
                    });

                    root.classList.add('gx-od-anim-ready');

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
                            root.querySelectorAll('.gx-od-reveal:not(.gx-od-in):not(.gx-od-settled)').forEach(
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
                // 2. Dismiss Alert Flash Messages & Validation Errors
                // --------------------------------------------------------------
                root.querySelectorAll('[data-gx-dismiss]').forEach(function(btn) {
                    btn.addEventListener('click', function() {
                        const alertEl = btn.closest('[data-gx-alert]');
                        if (!alertEl) return;
                        alertEl.style.maxHeight = alertEl.offsetHeight + 'px';
                        void alertEl.offsetHeight;
                        alertEl.classList.add('gx-od-alert-dismissing');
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
                // 4. Rating Bintang Interaktif (Tersinkron ke Select)
                // --------------------------------------------------------------
                root.querySelectorAll('[data-star-form]').forEach(function(form) {
                    const select = form.querySelector('[data-star-select]');
                    const buttons = Array.from(form.querySelectorAll('[data-star-btn]'));
                    const labelEl = form.querySelector('[data-star-label]');
                    if (!select || !buttons.length) return;

                    function paintStars(value) {
                        const numeric = Number(value) || 0;
                        const selected = Number(select.value) || 0;

                        buttons.forEach(function(btn) {
                            const star = Number(btn.dataset.starBtn);
                            const active = star <= numeric;
                            btn.classList.toggle('text-[#E59F1B]', active);
                            btn.classList.toggle('text-[#D5E1E1]', !active);
                            btn.setAttribute('aria-pressed', star <= selected && selected > 0 ? 'true' : 'false');
                        });

                        if (labelEl) {
                            if (numeric > 0) {
                                labelEl.textContent = `${numeric} dari 5 bintang`;
                                labelEl.classList.remove('text-[#839599]');
                                labelEl.classList.add('text-[#9A6A16]');
                            } else {
                                labelEl.textContent = 'Belum dipilih';
                                labelEl.classList.add('text-[#839599]');
                                labelEl.classList.remove('text-[#9A6A16]');
                            }
                        }
                    }

                    buttons.forEach(function(btn) {
                        btn.addEventListener('click', function() {
                            const value = btn.dataset.starBtn;
                            select.value = value;
                            paintStars(value);
                        });

                        btn.addEventListener('mouseenter', function() {
                            paintStars(btn.dataset.starBtn);
                        });
                    });

                    const picker = form.querySelector('[data-star-picker]');
                    picker?.addEventListener('mouseleave', function() {
                        paintStars(select.value);
                    });

                    select.addEventListener('change', function() {
                        paintStars(select.value);
                    });

                    paintStars(select.value);
                });

                // --------------------------------------------------------------
                // 5. Counter Karakter & Hint Alasan Pembatalan
                // --------------------------------------------------------------
                root.querySelectorAll('[data-char-counter]').forEach(function(counter) {
                    const targetId = counter.dataset.charCounter;
                    const input = targetId ? document.getElementById(targetId) : null;
                    if (!input) return;

                    const max = Number(input.getAttribute('maxlength')) || 0;
                    const warnThreshold = Math.max(0, max - 80);

                    function updateCounter() {
                        const len = input.value.length;
                        counter.textContent = max > 0 ? `${len}/${max}` : `${len}`;
                        counter.classList.toggle('text-[#C94545]', max > 0 && len >= warnThreshold);
                        counter.classList.toggle('text-[#839599]', !(max > 0 && len >= warnThreshold));
                    }

                    input.addEventListener('input', updateCounter);
                    updateCounter();
                });

                const cancelInput = document.getElementById('cancellation_reason');
                const cancelHint = document.getElementById('cancel-reason-hint');
                if (cancelInput && cancelHint) {
                    function updateCancelHint() {
                        const trimmedLen = cancelInput.value.trim().length;
                        const tooShort = trimmedLen > 0 && trimmedLen < 5;
                        cancelHint.textContent = tooShort
                            ? `Tambahkan ${5 - trimmedLen} karakter lagi agar minimal 5 karakter.`
                            : 'Minimal 5 karakter dan maksimal 1000 karakter.';
                        cancelHint.classList.toggle('text-[#9A6A16]', tooShort);
                        cancelHint.classList.toggle('text-[#7D9195]', !tooShort);
                    }

                    cancelInput.addEventListener('input', updateCancelHint);
                    updateCancelHint();
                }

                // --------------------------------------------------------------
                // 6. Confirm + Double-Submit Guard dengan Spinner
                // --------------------------------------------------------------
                const spinnerSvg =
                    '<svg class="gx-od-spinner h-4 w-4 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none">' +
                    '<circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" class="opacity-25"></circle>' +
                    '<path d="M22 12a10 10 0 0 0-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round"></path>' +
                    '</svg>';

                const guardedForms = Array.from(root.querySelectorAll('form[data-guard-submit]'));

                guardedForms.forEach(function(form) {
                    const submitBtn = form.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.dataset.originalHtml = submitBtn.innerHTML;
                    }

                    form.addEventListener('submit', function(e) {
                        if (form.dataset.submitting === '1') {
                            e.preventDefault();
                            return;
                        }

                        const confirmMessage = form.dataset.confirm;
                        if (confirmMessage && !window.confirm(confirmMessage)) {
                            e.preventDefault();
                            return;
                        }

                        form.dataset.submitting = '1';

                        if (submitBtn) {
                            const loadingText = submitBtn.dataset.loadingText || 'Memproses...';
                            submitBtn.disabled = true;
                            submitBtn.innerHTML = spinnerSvg + '<span>' + loadingText + '</span>';
                        }
                    });
                });

                window.addEventListener('pageshow', function(e) {
                    if (!e.persisted) return;
                    guardedForms.forEach(function(form) {
                        form.dataset.submitting = '';
                        const submitBtn = form.querySelector('button[type="submit"]');
                        if (submitBtn && submitBtn.dataset.originalHtml) {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = submitBtn.dataset.originalHtml;
                        }
                    });
                });
            })();
        </script>

@endsection