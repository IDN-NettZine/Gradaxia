@extends('layouts.student')

@section('title', 'Buat Toko')
@section('page-heading', 'Buat Toko')

@section('content')

    @php
        $initialStoreName = trim((string) old('store_name', ''));
        $storePreviewName = $initialStoreName !== '' ? $initialStoreName : 'Nama Toko Kamu';
        $storePreviewInitial = $initialStoreName !== ''
            ? mb_strtoupper(mb_substr($initialStoreName, 0, 1))
            : '';

        $inputBase =
            'w-full scroll-mt-28 rounded-xl border border-[#DCE5E5] bg-[#F5F8F8] px-4 py-2.5 text-sm text-[#182B30] placeholder:text-[#839599] outline-none transition-all duration-200 focus:border-[#087F83] focus:bg-white focus:ring-2 focus:ring-[#087F83]/15 disabled:cursor-not-allowed disabled:opacity-60';
    @endphp

    <style>
        /* ============================================================== */
        /* SCOPED STORE CREATE STYLES & SMOOTH ANIMATIONS                 */
        /* ============================================================== */
        #gx-store-create-root {
            --gx-sc-ease: cubic-bezier(0.22, 1, 0.36, 1);
            --gx-sc-spring: cubic-bezier(0.16, 1, 0.3, 1);
            overflow-x: clip;
        }

        /* Ambient drift halus pada orb header */
        @keyframes gxScDriftA {
            0%, 100% {
                transform: translate3d(0, 0, 0) scale(1);
            }
            50% {
                transform: translate3d(-12px, 10px, 0) scale(1.06);
            }
        }

        @keyframes gxScDriftB {
            0%, 100% {
                transform: translate3d(0, 0, 0) scale(1);
            }
            50% {
                transform: translate3d(14px, -8px, 0) scale(1.08);
            }
        }

        /* Dot status hidup halus */
        @keyframes gxScPulseDot {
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
        @keyframes gxScItemIn {
            from {
                opacity: 0;
                transform: translate3d(0, 10px, 0);
            }
            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        @keyframes gxScSpin {
            to {
                transform: rotate(360deg);
            }
        }

        .gx-sc-orb-a {
            animation: gxScDriftA 13s ease-in-out infinite;
        }

        .gx-sc-orb-b {
            animation: gxScDriftB 16s ease-in-out infinite;
        }

        .gx-sc-dot-pulse {
            animation: gxScPulseDot 2.6s ease-in-out infinite;
        }

        .gx-sc-spinner {
            animation: gxScSpin 0.7s linear infinite;
        }

        @media (prefers-reduced-motion: no-preference) {
            #gx-sc-header .gx-sc-hitem {
                animation: gxScItemIn 0.50s var(--gx-sc-ease) backwards;
            }
            #gx-sc-header .gx-sc-hitem[data-h-i="1"] { animation-delay: 0.05s; }
            #gx-sc-header .gx-sc-hitem[data-h-i="2"] { animation-delay: 0.11s; }
            #gx-sc-header .gx-sc-hitem[data-h-i="3"] { animation-delay: 0.16s; }
            #gx-sc-header .gx-sc-hitem[data-h-i="4"] { animation-delay: 0.21s; }
        }

        /* One-shot slide-in reveal (aktif hanya setelah JS siap -> fallback 100% aman) */
        #gx-store-create-root.gx-sc-anim-ready .gx-sc-reveal:not(.gx-sc-settled) {
            opacity: 0;
            transform: translate3d(0, 22px, 0) scale(0.99);
            will-change: opacity, transform;
            transition-property: opacity, transform !important;
            transition-duration: 0.60s, 0.72s !important;
            transition-timing-function: var(--gx-sc-ease), var(--gx-sc-spring) !important;
        }

        #gx-store-create-root.gx-sc-anim-ready .gx-sc-reveal[data-sc-reveal="down"]:not(.gx-sc-settled) {
            transform: translate3d(0, -16px, 0) scale(0.99);
        }

        #gx-store-create-root.gx-sc-anim-ready .gx-sc-reveal.gx-sc-in:not(.gx-sc-settled) {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        /* Highlight halus kartu persetujuan saat dicentang */
        #agreement-card {
            transition:
                background-color 0.2s var(--gx-sc-ease),
                border-color 0.2s var(--gx-sc-ease);
        }

        #agreement-card:has(#agreement:checked) {
            border-color: #C3E6E2;
            background-color: #EDF8F6;
        }

        /* Shimmer sweep halus pada tombol utama */
        .gx-sc-btn-sheen {
            position: relative;
            overflow: hidden;
        }

        .gx-sc-btn-sheen::after {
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
            transition: transform 0.65s var(--gx-sc-ease);
            pointer-events: none;
        }

        .gx-sc-btn-sheen:hover:not(:disabled)::after {
            transform: translate3d(120%, 0, 0);
        }

        /* Dismiss alert halus */
        .gx-sc-alert-dismissing {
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
                transform 0.24s var(--gx-sc-ease),
                max-height 0.28s var(--gx-sc-ease),
                padding 0.28s var(--gx-sc-ease),
                margin 0.28s var(--gx-sc-ease) !important;
        }

        @media (prefers-reduced-motion: reduce) {
            #gx-store-create-root.gx-sc-anim-ready .gx-sc-reveal:not(.gx-sc-settled) {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
                will-change: auto !important;
            }

            .gx-sc-orb-a,
            .gx-sc-orb-b,
            .gx-sc-dot-pulse,
            .gx-sc-spinner,
            #gx-sc-header .gx-sc-hitem {
                animation: none !important;
            }

            .gx-sc-btn-sheen::after {
                display: none !important;
            }
        }
    </style>

    <div id="gx-store-create-root" data-no-reveal class="mx-auto w-full max-w-3xl space-y-5 sm:space-y-6">

        {{-- ============================================================ --}}
        {{-- HEADER BUAT TOKO (serasi dengan seluruh panel Gradexia)      --}}
        {{-- ============================================================ --}}
        <header id="gx-sc-header" data-sc-reveal="down"
            class="gx-sc-reveal relative overflow-hidden rounded-2xl border border-[#DCE8E8] bg-[#EFF5F5] px-5 py-5 sm:px-7 sm:py-6">

            {{-- Dekorasi latar halus --}}
            <div aria-hidden="true"
                class="gx-sc-orb-a pointer-events-none absolute -right-14 -top-14 h-48 w-48 rounded-full bg-[#08BDB5]/[0.13] blur-2xl">
            </div>
            <div aria-hidden="true"
                class="gx-sc-orb-b pointer-events-none absolute -bottom-16 left-1/3 h-36 w-36 rounded-full bg-[#087F83]/[0.07] blur-2xl">
            </div>
            <div aria-hidden="true"
                class="pointer-events-none absolute inset-y-0 right-0 hidden w-56 opacity-[0.26] sm:block"
                style="background-image: radial-gradient(circle at 1px 1px, #087F83 1px, transparent 0); background-size: 18px 18px; -webkit-mask-image: linear-gradient(to left, rgba(0,0,0,0.85), transparent); mask-image: linear-gradient(to left, rgba(0,0,0,0.85), transparent);">
            </div>

            <div class="relative z-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div class="min-w-0">
                    <div data-h-i="1"
                        class="gx-sc-hitem mb-2.5 inline-flex items-center gap-2 rounded-full border border-[#C3E6E2] bg-white/85 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.16em] text-[#087F83] backdrop-blur-sm">
                        <span class="gx-sc-dot-pulse h-1.5 w-1.5 rounded-full bg-[#08BDB5]" aria-hidden="true"></span>
                        Gradexia
                    </div>

                    <h1 data-h-i="2"
                        class="gx-sc-hitem font-heading text-2xl font-extrabold tracking-tight text-[#182B30] sm:text-3xl">
                        Mulai Toko Pertamamu<span class="text-[#08BDB5]">.</span>
                    </h1>

                    <p data-h-i="3" class="gx-sc-hitem mt-1.5 max-w-xl text-sm leading-relaxed text-[#52666A]">
                        Buat toko dan mulai jual produk atau jasa kepada sesama mahasiswa PCR.
                    </p>
                </div>

                <a href="{{ route('account.dashboard') }}" data-h-i="4"
                    class="gx-sc-hitem group inline-flex h-10 w-fit shrink-0 items-center gap-2 rounded-full border border-[#CFDCDC] bg-white/95 px-4 text-xs font-semibold text-[#2E4348] shadow-sm shadow-[#043F42]/[0.04] outline-none backdrop-blur-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-[#087F83] hover:bg-[#E8F8F6] hover:text-[#043F42] focus-visible:ring-2 focus-visible:ring-[#087F83]/30">
                    <svg class="h-3.5 w-3.5 shrink-0 transition-transform duration-200 group-hover:-translate-x-0.5"
                        aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m12 19-7-7 7-7" />
                        <path d="M19 12H5" />
                    </svg>
                    <span>Kembali ke Dashboard</span>
                </a>
            </div>
        </header>

        {{-- ============================================================ --}}
        {{-- VALIDATION ERRORS SUMMARY                                    --}}
        {{-- ============================================================ --}}
        @if ($errors->any())
            <div data-gx-alert role="alert" data-sc-reveal="down"
                class="gx-sc-reveal scroll-mt-28 flex items-start justify-between gap-3 rounded-xl border border-[#F3C6C6] bg-[#FDF1F1] px-4 py-3.5 text-sm text-[#B83B3B] sm:px-5">
                <div class="flex min-w-0 items-start gap-3">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#DC5555]" aria-hidden="true" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 8v4" />
                        <path d="M12 16h.01" />
                    </svg>
                    <div class="min-w-0">
                        <p class="font-bold text-[#9C2F2F]">Ada data yang perlu diperbaiki:</p>
                        <ul class="mt-1.5 list-inside list-disc space-y-1 text-xs leading-relaxed text-[#8C2D2D] sm:text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <button type="button" data-gx-dismiss aria-label="Tutup pemberitahuan"
                    class="shrink-0 cursor-pointer rounded-md p-0.5 text-[#B83B3B] opacity-70 transition hover:bg-[#F9DADA] hover:opacity-100">&times;</button>
            </div>
        @endif

        {{-- ============================================================ --}}
        {{-- KARTU FORM BUAT TOKO                                         --}}
        {{-- ============================================================ --}}
        <section data-sc-reveal="up"
            class="gx-sc-reveal overflow-hidden rounded-2xl border border-[#DCE5E5] bg-white shadow-sm shadow-[#043F42]/[0.03]">

            {{-- Info Bar --}}
            <div class="flex items-center gap-3 border-b border-[#EDF1F1] bg-[#F5F8F8] px-5 py-4 sm:px-6">
                <span
                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl border border-[#C3E6E2] bg-[#E8F8F6] text-[#087F83]">
                    <svg class="h-4 w-4" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.95" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7" />
                        <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8" />
                        <path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4" />
                        <path d="M2 7h20" />
                        <path d="M22 7v3a2 2 0 0 1-2 2 2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 16 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 12 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 8 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 4 12a2 2 0 0 1-2-2V7" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <h2 class="font-heading text-base font-extrabold tracking-tight text-[#182B30]">
                        Identitas Toko Mahasiswa
                    </h2>
                    <p class="text-xs text-[#64787C]">
                        Gunakan nama toko yang mudah dikenali. Deskripsi dapat diubah kembali nanti.
                    </p>
                </div>
            </div>

            <div class="space-y-6 p-5 sm:p-7">

                {{-- Pratinjau Identitas Toko (live) --}}
                <div
                    class="flex items-center gap-3.5 rounded-xl border border-[#C3E6E2] bg-[#EDF8F6]/80 p-4">
                    <div id="store-preview-avatar"
                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-white bg-[#043F42] font-heading text-lg font-extrabold text-white shadow-sm">
                        <span id="store-preview-initial"
                            class="{{ $storePreviewInitial !== '' ? '' : 'hidden' }}">{{ $storePreviewInitial }}</span>
                        <svg id="store-preview-icon"
                            class="h-5 w-5 text-[#E8F8F6] {{ $storePreviewInitial !== '' ? 'hidden' : '' }}"
                            aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7" />
                            <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8" />
                            <path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4" />
                            <path d="M2 7h20" />
                            <path d="M22 7v3a2 2 0 0 1-2 2 2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 16 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 12 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 8 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 4 12a2 2 0 0 1-2-2V7" />
                        </svg>
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <p id="store-preview-name"
                                class="truncate font-heading text-sm font-extrabold sm:text-base {{ $initialStoreName !== '' ? 'text-[#043F42]' : 'text-[#52666A]' }}">
                                {{ $storePreviewName }}
                            </p>
                            <span
                                class="inline-flex shrink-0 items-center rounded-full border border-[#C3E6E2] bg-white px-2 py-0.5 text-[10px] font-bold uppercase leading-none tracking-[0.06em] text-[#087F83]">
                                Pratinjau
                            </span>
                        </div>
                        <p class="mt-0.5 text-xs text-[#52666A]">
                            Toko Mahasiswa Gradexia &bull; Kampus PCR
                        </p>
                    </div>
                </div>

                {{-- Form Buat Toko --}}
                <form id="store-create-form" action="{{ route('account.store.store') }}" method="POST"
                    class="space-y-5">
                    @csrf

                    {{-- Nama Toko --}}
                    <div>
                        <div class="mb-1.5 flex items-center justify-between gap-2">
                            <label for="store_name" class="text-sm font-semibold text-[#182B30]">
                                Nama Toko <span class="text-[#DC5555]">*</span>
                            </label>
                            <span id="store-name-counter"
                                class="text-[11px] font-medium tabular-nums text-[#839599]">
                                0/255
                            </span>
                        </div>

                        <input type="text" id="store_name" name="store_name" value="{{ old('store_name') }}"
                            placeholder="Contoh: Rangga Tech Store" required maxlength="255" autocomplete="organization"
                            class="{{ $inputBase }} @error('store_name') border-[#DC5555] bg-[#FDF1F1]/40 focus:border-[#DC5555] focus:ring-[#DC5555]/15 @enderror">

                        @error('store_name')
                            <p class="mt-1.5 text-xs font-medium text-[#C94545]">{{ $message }}</p>
                        @enderror

                        <p id="store-name-hint" class="mt-1.5 text-xs text-[#7D9195]">
                            Minimal 3 karakter dan maksimal 255 karakter.
                        </p>
                    </div>

                    {{-- Deskripsi Toko --}}
                    <div>
                        <div class="mb-1.5 flex items-center justify-between gap-2">
                            <label for="description" class="text-sm font-semibold text-[#182B30]">
                                Deskripsi Toko
                                <span class="font-normal text-[#839599]">(opsional)</span>
                            </label>
                            <span id="store-description-counter"
                                class="text-[11px] font-medium tabular-nums text-[#839599]">
                                0/2000
                            </span>
                        </div>

                        <textarea id="description" name="description" rows="5" maxlength="2000"
                            placeholder="Ceritakan produk atau jasa yang akan kamu tawarkan..."
                            class="{{ $inputBase }} resize-y leading-relaxed @error('description') border-[#DC5555] bg-[#FDF1F1]/40 focus:border-[#DC5555] focus:ring-[#DC5555]/15 @enderror">{{ old('description') }}</textarea>

                        @error('description')
                            <p class="mt-1.5 text-xs font-medium text-[#C94545]">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Persetujuan --}}
                    <div class="border-t border-[#EDF1F1] pt-5">
                        <label id="agreement-card" for="agreement"
                            class="flex cursor-pointer items-start gap-3 rounded-xl border border-[#DCE5E5] bg-[#F5F8F8] p-4 hover:border-[#BFD4D4]">
                            <input type="checkbox" id="agreement" required
                                class="mt-0.5 h-4 w-4 shrink-0 cursor-pointer rounded border-[#BFD4D4] text-[#087F83] accent-[#087F83] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#087F83]/35">

                            <span class="text-xs leading-relaxed text-[#52666A] sm:text-sm">
                                Saya menyetujui untuk menggunakan <strong class="font-semibold text-[#182B30]">Gradexia</strong>
                                secara bertanggung jawab dan mengikuti ketentuan marketplace mahasiswa.
                            </span>
                        </label>
                    </div>

                    {{-- Aksi Submit --}}
                    <div class="space-y-3 pt-1">
                        <button type="submit" id="submit-store-btn"
                            class="gx-sc-btn-sheen group inline-flex h-12 w-full cursor-pointer items-center justify-center gap-2 rounded-full bg-[#043F42] px-6 text-sm font-semibold text-white shadow-sm outline-none transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#087F83] hover:shadow-md hover:shadow-[#043F42]/20 active:scale-[0.99] focus-visible:ring-2 focus-visible:ring-[#087F83]/40 disabled:cursor-not-allowed disabled:opacity-70 disabled:hover:translate-y-0 disabled:hover:bg-[#043F42]">
                            <span>Buat Toko Sekarang</span>
                            <svg class="h-4 w-4 shrink-0 transition-transform duration-200 group-hover:translate-x-0.5"
                                aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14" />
                                <path d="m12 5 7 7-7 7" />
                            </svg>
                        </button>

                        <div class="flex items-center justify-center gap-1.5 text-[11px] font-medium text-[#7D9195]">
                            <svg class="h-3.5 w-3.5 shrink-0 text-[#087F83]" aria-hidden="true" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
                                <path d="m9 12 2 2 4-4" />
                            </svg>
                            <span>Gratis &amp; langsung aktif untuk akun mahasiswa PCR terverifikasi.</span>
                        </div>
                    </div>

                </form>
            </div>
        </section>

    </div>

    {{-- ================================================================ --}}
    {{-- SCOPED SCRIPT: ANIMATION, LIVE PREVIEW & SUBMIT GUARD            --}}
    {{-- ================================================================ --}}
    <script>
        (function() {
            const root = document.getElementById('gx-store-create-root');
            if (!root) return;

            const prefersReduced = window.matchMedia &&
                window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // --------------------------------------------------------------
            // 1. One-Shot Smooth Scroll Reveal
            // --------------------------------------------------------------
            if (!prefersReduced && typeof IntersectionObserver !== 'undefined') {
                const targets = Array.from(root.querySelectorAll('.gx-sc-reveal'));

                function settle(el) {
                    clearTimeout(el._gxScTimer);
                    el.classList.add('gx-sc-settled');
                    el.style.transitionDelay = '';
                }

                function reveal(el, delayMs) {
                    if (el.classList.contains('gx-sc-in') || el.classList.contains('gx-sc-settled')) return;
                    if (delayMs > 0) el.style.transitionDelay = delayMs + 'ms';
                    el.classList.add('gx-sc-in');
                    clearTimeout(el._gxScTimer);
                    el._gxScTimer = setTimeout(() => settle(el), delayMs + 850);
                }

                targets.forEach(function(el) {
                    el.addEventListener('transitionend', function(e) {
                        if (e.target !== el || e.propertyName !== 'transform') return;
                        if (el.classList.contains('gx-sc-in')) settle(el);
                    });
                });

                root.classList.add('gx-sc-anim-ready');

                const io = new IntersectionObserver(function(entries) {
                    const entering = entries
                        .filter((entry) => entry.isIntersecting)
                        .sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top);

                    entering.forEach(function(entry, idx) {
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
                                reveal(el, Math.min(idx * 65, 300));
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
                        root.querySelectorAll('.gx-sc-reveal:not(.gx-sc-in):not(.gx-sc-settled)').forEach(
                            function(el, idx) {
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
            }

            // --------------------------------------------------------------
            // 2. Dismiss Alert Validasi
            // --------------------------------------------------------------
            root.querySelectorAll('[data-gx-dismiss]').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const alertEl = btn.closest('[data-gx-alert]');
                    if (!alertEl) return;
                    alertEl.style.maxHeight = alertEl.offsetHeight + 'px';
                    void alertEl.offsetHeight;
                    alertEl.classList.add('gx-sc-alert-dismissing');
                    setTimeout(() => alertEl.remove(), 300);
                });
            });

            // --------------------------------------------------------------
            // 3. Pratinjau Nama Toko Langsung & Counter Karakter
            // --------------------------------------------------------------
            const storeNameInput = document.getElementById('store_name');
            const storeNameCounter = document.getElementById('store-name-counter');
            const storeNameHint = document.getElementById('store-name-hint');
            const previewName = document.getElementById('store-preview-name');
            const previewInitial = document.getElementById('store-preview-initial');
            const previewIcon = document.getElementById('store-preview-icon');

            const descInput = document.getElementById('description');
            const descCounter = document.getElementById('store-description-counter');

            function updateStoreNameUi() {
                if (!storeNameInput) return;

                const raw = storeNameInput.value;
                const trimmed = raw.trim();
                const len = raw.length;

                if (storeNameCounter) {
                    storeNameCounter.textContent = `${len}/255`;
                    storeNameCounter.classList.toggle('text-[#C94545]', len >= 245);
                }

                if (storeNameHint) {
                    const tooShort = trimmed.length > 0 && trimmed.length < 3;
                    storeNameHint.textContent = tooShort
                        ? `Tambahkan ${3 - trimmed.length} karakter lagi agar minimal 3 karakter.`
                        : 'Minimal 3 karakter dan maksimal 255 karakter.';
                    storeNameHint.classList.toggle('text-[#9A6A16]', tooShort);
                    storeNameHint.classList.toggle('text-[#7D9195]', !tooShort);
                }

                if (previewName && previewInitial && previewIcon) {
                    if (trimmed.length > 0) {
                        previewName.textContent = trimmed;
                        previewName.classList.add('text-[#043F42]');
                        previewName.classList.remove('text-[#52666A]');
                        previewInitial.textContent = Array.from(trimmed)[0].toUpperCase();
                        previewInitial.classList.remove('hidden');
                        previewIcon.classList.add('hidden');
                    } else {
                        previewName.textContent = 'Nama Toko Kamu';
                        previewName.classList.remove('text-[#043F42]');
                        previewName.classList.add('text-[#52666A]');
                        previewInitial.textContent = '';
                        previewInitial.classList.add('hidden');
                        previewIcon.classList.remove('hidden');
                    }
                }
            }

            function updateDescCounter() {
                if (!descInput || !descCounter) return;
                const len = descInput.value.length;
                descCounter.textContent = `${len}/2000`;
                descCounter.classList.toggle('text-[#C94545]', len >= 1900);
            }

            storeNameInput?.addEventListener('input', updateStoreNameUi);
            descInput?.addEventListener('input', updateDescCounter);
            updateStoreNameUi();
            updateDescCounter();

            // --------------------------------------------------------------
            // 4. Double-Submit Guard + Spinner Tombol Submit
            // --------------------------------------------------------------
            const form = document.getElementById('store-create-form');
            const submitBtn = document.getElementById('submit-store-btn');
            const defaultSubmitHtml = submitBtn ? submitBtn.innerHTML : '';

            form?.addEventListener('submit', function(e) {
                if (form.dataset.submitting === '1') {
                    e.preventDefault();
                    return;
                }
                form.dataset.submitting = '1';

                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML =
                        '<svg class="gx-sc-spinner h-4 w-4 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none">' +
                        '<circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" class="opacity-25"></circle>' +
                        '<path d="M22 12a10 10 0 0 0-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round"></path>' +
                        '</svg><span>Membuat Toko...</span>';
                }
            });

            window.addEventListener('pageshow', function(e) {
                if (e.persisted && form && submitBtn) {
                    form.dataset.submitting = '';
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = defaultSubmitHtml;
                }
            });
        })();
    </script>

@endsection