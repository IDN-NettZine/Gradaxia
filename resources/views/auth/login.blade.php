<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('img/Logo_aja.png') }}">
    <title>Masuk — Gradexia</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            color-scheme: light;
        }

        /* Jaga tampilan autofill browser tetap menyatu dengan input inset-label */
        .gradexia-inset-input:-webkit-autofill,
        .gradexia-inset-input:-webkit-autofill:hover,
        .gradexia-inset-input:-webkit-autofill:focus,
        .gradexia-inset-input:autofill {
            -webkit-text-fill-color: #182B30;
            caret-color: #087F83;
            background-color: transparent !important;
            transition: background-color 9999s ease-in-out 0s;
            box-shadow: 0 0 0 1000px transparent inset;
            -webkit-box-shadow: 0 0 0 1000px transparent inset;
        }

        /* Animasi masuk halus (staggered) */
        @keyframes gx-fade-up {
            from {
                opacity: 0;
                transform: translate3d(0, 12px, 0);
            }

            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        .gx-enter {
            opacity: 0;
            animation: gx-fade-up 0.48s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .gx-delay-1 {
            animation-delay: 0.05s;
        }

        .gx-delay-2 {
            animation-delay: 0.11s;
        }

        .gx-delay-3 {
            animation-delay: 0.17s;
        }

        .gx-delay-4 {
            animation-delay: 0.23s;
        }

        /* Layer mouse parallax tipis pada glow ambient */
        .gx-mouse-layer {
            transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
        }

        @media (hover: hover) and (pointer: fine) {
            .gx-mouse-layer {
                will-change: transform;
            }
        }

        /* Efek shimmer halus pada tombol Masuk */
        .gx-btn-shimmer {
            position: relative;
            overflow: hidden;
        }

        .gx-btn-shimmer::after {
            content: '';
            position: absolute;
            inset: 0;
            transform: translateX(-120%);
            background: linear-gradient(
                105deg,
                transparent 20%,
                rgba(255, 255, 255, 0.26) 50%,
                transparent 80%
            );
            transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
            pointer-events: none;
        }

        .gx-btn-shimmer:hover:not(:disabled)::after {
            transform: translateX(120%);
        }

        @media (prefers-reduced-motion: reduce) {
            .gx-enter {
                opacity: 1 !important;
                animation: none !important;
            }

            .gx-mouse-layer {
                transform: none !important;
                transition: none !important;
            }

            .gx-btn-shimmer::after {
                display: none !important;
            }
        }
    </style>
</head>

@php
    $homeUrl = Route::has('home') ? route('home') : url('/');
    $catalogUrl = Route::has('marketplace.index') ? route('marketplace.index') : $homeUrl;
    $loginUrl = Route::has('login') ? route('login') : '#';
@endphp

<body
    class="relative min-h-screen overflow-x-hidden bg-white font-sans text-[#182B30] antialiased selection:bg-[#E0F5F3] selection:text-[#043F42]">

    {{-- LATAR PUTIH + GRADASI TEAL MULUS TANPA GARIS / PERSEGI PANJANG --}}
    <div aria-hidden="true" class="pointer-events-none fixed inset-0 z-0 overflow-hidden bg-white">
        {{-- Wash multi-stop halus (eased falloff agar tidak menimbulkan garis cincin/banding) --}}
        <div class="absolute inset-0"
            style="background:
                radial-gradient(ellipse 58% 72% at 0% 42%, rgba(8, 189, 181, 0.08) 0%, rgba(8, 189, 181, 0.05) 26%, rgba(8, 127, 131, 0.024) 52%, rgba(8, 127, 131, 0.007) 76%, rgba(255, 255, 255, 0) 100%),
                radial-gradient(ellipse 46% 50% at 100% 0%, rgba(8, 189, 181, 0.048) 0%, rgba(8, 189, 181, 0.02) 44%, rgba(8, 189, 181, 0.005) 72%, rgba(255, 255, 255, 0) 100%),
                radial-gradient(ellipse 50% 45% at 22% 100%, rgba(8, 127, 131, 0.04) 0%, rgba(8, 127, 131, 0.016) 46%, rgba(255, 255, 255, 0) 100%);">
        </div>

        {{-- Cahaya ambient parallax berbasis radial-gradient murni (alpha 0 di 74%, bebas tepi kotak/blur clip) --}}
        <div data-login-parallax="-18"
            class="gx-mouse-layer absolute -left-[20rem] top-[4%] h-[48rem] w-[48rem] rounded-full"
            style="background: radial-gradient(circle, rgba(8, 189, 181, 0.085) 0%, rgba(8, 189, 181, 0.048) 28%, rgba(8, 189, 181, 0.016) 54%, rgba(8, 189, 181, 0) 74%);">
        </div>
        <div data-login-parallax="14"
            class="gx-mouse-layer absolute -bottom-[20rem] left-[8%] h-[42rem] w-[42rem] rounded-full"
            style="background: radial-gradient(circle, rgba(8, 127, 131, 0.05) 0%, rgba(8, 127, 131, 0.024) 32%, rgba(8, 127, 131, 0.007) 56%, rgba(8, 127, 131, 0) 74%);">
        </div>
        <div data-login-parallax="-10"
            class="gx-mouse-layer absolute -bottom-[18rem] -right-[16rem] h-[40rem] w-[40rem] rounded-full"
            style="background: radial-gradient(circle, rgba(8, 189, 181, 0.045) 0%, rgba(8, 189, 181, 0.02) 34%, rgba(8, 189, 181, 0.005) 58%, rgba(8, 189, 181, 0) 74%);">
        </div>

        {{-- Pola titik halus dengan mask elips penuh (memudar rata di semua sisi, tanpa garis potong) --}}
        <div class="hidden lg:block absolute inset-0 opacity-[0.18]"
            style="background-image: radial-gradient(circle at 1px 1px, #08BDB5 1px, transparent 0); background-size: 28px 28px; -webkit-mask-image: radial-gradient(ellipse 42% 68% at 10% 48%, rgba(0, 0, 0, 0.9) 0%, rgba(0, 0, 0, 0.45) 45%, rgba(0, 0, 0, 0.08) 76%, transparent 100%); mask-image: radial-gradient(ellipse 42% 68% at 10% 48%, rgba(0, 0, 0, 0.9) 0%, rgba(0, 0, 0, 0.45) 45%, rgba(0, 0, 0, 0.08) 76%, transparent 100%);">
        </div>

        {{-- Dithering noise sangat halus untuk menghilangkan banding 8-bit pada layar monitor --}}
        <div class="absolute inset-0 opacity-[0.02]"
            style="background-image: url(&quot;data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='2' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E&quot;);">
        </div>
    </div>

    <div class="relative z-10 flex min-h-screen flex-col">

        {{-- ========== TOP NAVBAR ========== --}}
        <header class="gx-enter shrink-0">
            <div
                class="mx-auto flex h-[76px] w-full max-w-[1240px] items-center justify-between gap-4 px-5 sm:px-10">

                {{-- Logo kiri --}}
                <a href="{{ $homeUrl }}" aria-label="Gradexia — Beranda"
                    class="inline-flex shrink-0 items-center rounded-md outline-none focus-visible:ring-2 focus-visible:ring-[#087F83]/30">
                    <img src="{{ asset('img/Logo.png') }}" alt="Gradexia"
                        class="h-8 w-auto max-w-[128px] object-contain sm:h-9 sm:max-w-none">
                </a>

                {{-- Aksi ringkas (mobile) --}}
                <div class="flex items-center gap-2 md:hidden">
                    <a href="{{ $homeUrl }}"
                        class="rounded-full border border-[#E2ECEC] bg-white px-3.5 py-1.5 text-xs font-semibold text-[#52666A] transition hover:border-[#08BDB5]/60 hover:text-[#087F83]">
                        Beranda
                    </a>
                    <a href="{{ route('register') }}"
                        class="rounded-full bg-gradient-to-r from-[#08BDB5] to-[#087F83] px-3.5 py-1.5 text-xs font-semibold text-white shadow-sm shadow-[#08BDB5]/25">
                        Daftar
                    </a>
                </div>
            </div>
        </header>

        {{-- ========== MAIN SPLIT CONTENT ========== --}}
        <main class="flex flex-1 items-center">
            <div
                class="mx-auto grid w-full max-w-[1240px] grid-cols-1 items-center gap-10 px-5 py-6 sm:px-10 lg:grid-cols-12 lg:gap-12 lg:py-10">

                {{-- ========== LEFT SIDE: HERO COPY ========== --}}
                <aside aria-label="Tentang Gradexia"
                    class="hidden lg:col-span-6 lg:flex lg:flex-col lg:justify-center lg:pr-8 xl:pr-14">

                    <p
                        class="gx-enter gx-delay-1 mb-3.5 text-xs font-bold uppercase tracking-[0.2em] text-[#087F83]">
                        Marketplace Khusus Mahasiswa
                    </p>

                    <p
                        class="gx-enter gx-delay-2 font-heading text-[40px] font-bold leading-[1.13] tracking-tight text-[#182B30] xl:text-[48px]">
                        Jual beli kebutuhan
                        kuliah <span
                            class="bg-gradient-to-r from-[#08BDB5] to-[#087F83] bg-clip-text text-transparent">lebih mudah</span>,
                        langsung dari kampus.
                    </p>

                    <p class="gx-enter gx-delay-2 mt-5 max-w-[410px] text-sm leading-relaxed text-[#617579]">
                        Temukan buku, alat tulis, elektronik, jasa, dan barang preloved dari sesama mahasiswa di
                        kampusmu.
                    </p>

                    <div class="gx-enter gx-delay-3 mt-8 flex flex-wrap items-center gap-3.5">
                        <a href="{{ $catalogUrl }}"
                            class="inline-flex items-center justify-center gap-2 rounded-full border border-[#CBDADA] bg-white/85 px-7 py-3 text-xs font-semibold tracking-wide text-[#182B30] shadow-sm shadow-[#182B30]/[0.03] backdrop-blur-sm outline-none transition hover:-translate-y-0.5 hover:border-[#08BDB5] hover:bg-[#F2FBFB] hover:text-[#087F83] focus-visible:ring-2 focus-visible:ring-[#08BDB5]/40">
                            <span>Jelajahi Produk</span>
                            <svg class="h-3.5 w-3.5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M5 12h14" />
                                <path d="m12 5 7 7-7 7" />
                            </svg>
                        </a>

                        <a href="{{ route('register') }}"
                            class="gx-btn-shimmer inline-flex items-center justify-center rounded-full bg-gradient-to-r from-[#08BDB5] to-[#087F83] px-7 py-3 text-xs font-bold tracking-wide text-white shadow-lg shadow-[#08BDB5]/[0.28] outline-none transition hover:-translate-y-0.5 hover:shadow-[#087F83]/[0.32] focus-visible:ring-2 focus-visible:ring-[#08BDB5]/50 focus-visible:ring-offset-2">
                            Daftar Gratis
                        </a>
                    </div>
                </aside>

                {{-- ========== RIGHT SIDE: LOGIN FORM ========== --}}
                <section aria-label="Formulir masuk" class="flex flex-col justify-center lg:col-span-6 lg:pl-8 xl:pl-14">
                    <div class="mx-auto w-full max-w-[430px] lg:ml-auto lg:mr-0">

                        {{-- Heading rata kiri 2 baris bertitik aksen --}}
                        <div class="gx-enter gx-delay-1 mb-7">
                            <span
                                class="mb-3 inline-flex items-center gap-1.5 rounded-full border border-[#CBECE7] bg-[#EFFAF8] px-3 py-1 text-[10px] font-bold uppercase tracking-[0.14em] text-[#087F83] lg:hidden">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#08BDB5]"></span>
                                Student Marketplace
                            </span>

                            <h1
                                class="font-heading text-[36px] font-bold leading-[1.08] tracking-tight text-[#182B30] sm:text-[36px]">
                                Selamat Datang kembali<span class="text-[#08BDB5]">.</span>
                            </h1>
                            <p class="mt-2.5 text-sm text-[#617579]">
                                Masuk ke akunmu untuk melanjutkan belanja &amp; berjualan di Gradexia.
                            </p>
                        </div>

                        {{-- Flash Messages --}}
                        @if (session('status') || session('success'))
                            <div data-flash role="status"
                                class="gx-enter mb-4 flex items-start justify-between gap-2.5 rounded-2xl border border-[#C6EAE4] bg-[#E8F8F6] px-4 py-3 text-xs font-medium text-[#06686C] transition duration-200 sm:text-sm">
                                <div class="flex min-w-0 items-start gap-2.5">
                                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#087F83]" aria-hidden="true"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="break-words">{{ session('status') ?? session('success') }}</span>
                                </div>
                                <button type="button" data-dismiss-flash aria-label="Tutup pemberitahuan"
                                    class="shrink-0 cursor-pointer rounded-md p-0.5 text-[#087F83] opacity-70 transition hover:bg-[#D5EFEA] hover:opacity-100">&times;</button>
                            </div>
                        @endif

                        @if (session('warning'))
                            <div data-flash role="alert"
                                class="gx-enter mb-4 flex items-start justify-between gap-2.5 rounded-2xl border border-[#F0D9AC] bg-[#FEF8EC] px-4 py-3 text-xs font-medium text-[#9A6A16] transition duration-200 sm:text-sm">
                                <div class="flex min-w-0 items-start gap-2.5">
                                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#C8881E]" aria-hidden="true"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path
                                            d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z" />
                                        <path d="M12 9v4" />
                                        <path d="M12 17h.01" />
                                    </svg>
                                    <span class="break-words">{{ session('warning') }}</span>
                                </div>
                                <button type="button" data-dismiss-flash aria-label="Tutup pemberitahuan"
                                    class="shrink-0 cursor-pointer rounded-md p-0.5 text-[#9A6A16] opacity-70 transition hover:bg-[#F7E9C9] hover:opacity-100">&times;</button>
                            </div>
                        @endif

                        @if (session('error'))
                            <div data-flash role="alert"
                                class="gx-enter mb-4 flex items-start justify-between gap-2.5 rounded-2xl border border-[#F3C6C6] bg-[#FDF1F1] px-4 py-3 text-xs font-medium text-[#B83B3B] transition duration-200 sm:text-sm">
                                <div class="flex min-w-0 items-start gap-2.5">
                                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#DC5555]" aria-hidden="true"
                                        fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M18 10A8 8 0 112 10a8 8 0 0116 0zm-8-4a1 1 0 00-1 1v3a1 1 0 002 0V7a1 1 0 00-1-1zm0 8a1 1 0 100-2 1 1 0 000 2z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="break-words">{{ session('error') }}</span>
                                </div>
                                <button type="button" data-dismiss-flash aria-label="Tutup pemberitahuan"
                                    class="shrink-0 cursor-pointer rounded-md p-0.5 text-[#B83B3B] opacity-70 transition hover:bg-[#F9DADA] hover:opacity-100">&times;</button>
                            </div>
                        @endif

                        <form action="{{ route('login.store') }}" method="POST" id="loginForm"
                            class="gx-enter gx-delay-2 space-y-4">
                            @csrf

                            {{-- Email (Inset-label input) --}}
                            <div>
                                <div data-field-box="email"
                                    class="group relative cursor-text rounded-2xl border @error('email') border-red-300 bg-red-50/40 @else border-[#E2ECEC] bg-[#F2F7F7]/85 hover:border-[#C2D8D8] @enderror px-4 pb-2.5 pt-2.5 transition-all focus-within:border-[#08BDB5] focus-within:bg-white focus-within:ring-4 focus-within:ring-[#08BDB5]/[0.13]">
                                    <label for="email"
                                        class="block cursor-text text-[11px] font-semibold leading-tight @error('email') text-red-600 @else text-[#75898D] @enderror transition-colors group-focus-within:text-[#087F83]">
                                        Email <span class="text-[#08BDB5]">*</span>
                                    </label>
                                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                                        required autofocus autocomplete="email" inputmode="email"
                                        autocapitalize="none" spellcheck="false"
                                        placeholder="mahasiswa@kampus.ac.id"
                                        @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                                        class="gradexia-inset-input mt-0.5 w-full bg-transparent pr-9 text-sm font-medium text-[#182B30] placeholder:font-normal placeholder:text-[#96A8AC] outline-none">
                                    <div aria-hidden="true"
                                        class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-[#82969A] transition-colors group-focus-within:text-[#08BDB5]">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-[18px] w-[18px]"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                </div>

                                @error('email')
                                    <p id="email-error" role="alert"
                                        class="mt-1.5 flex items-center gap-1.5 pl-1 text-xs font-medium text-red-600">
                                        <svg class="h-3.5 w-3.5 shrink-0" aria-hidden="true" fill="currentColor"
                                            viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M18 10A8 8 0 112 10a8 8 0 0116 0zm-8-4a1 1 0 00-1 1v3a1 1 0 002 0V7a1 1 0 00-1-1zm0 8a1 1 0 100-2 1 1 0 000 2z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        <span>{{ $message }}</span>
                                    </p>
                                @enderror
                            </div>

                            {{-- Password (Inset-label input) --}}
                            <div>
                                <div data-field-box="passwordInput"
                                    class="group relative cursor-text rounded-2xl border @error('password') border-red-300 bg-red-50/40 @else border-[#E2ECEC] bg-[#F2F7F7]/85 hover:border-[#C2D8D8] @enderror px-4 pb-2.5 pt-2.5 transition-all focus-within:border-[#08BDB5] focus-within:bg-white focus-within:ring-4 focus-within:ring-[#08BDB5]/[0.13]">
                                    <label for="passwordInput"
                                        class="block cursor-text text-[11px] font-semibold leading-tight @error('password') text-red-600 @else text-[#75898D] @enderror transition-colors group-focus-within:text-[#087F83]">
                                        Password <span class="text-[#08BDB5]">*</span>
                                    </label>
                                    <input id="passwordInput" type="password" name="password" required
                                        autocomplete="current-password" placeholder="Masukkan password"
                                        @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                                        class="gradexia-inset-input mt-0.5 w-full bg-transparent pr-11 text-sm font-medium text-[#182B30] placeholder:font-normal placeholder:text-[#96A8AC] outline-none">
                                    <button type="button" data-toggle="passwordInput"
                                        aria-label="Tampilkan password" aria-pressed="false"
                                        class="absolute right-2.5 top-1/2 flex h-9 w-9 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full text-[#82969A] outline-none transition hover:bg-[#E7F2F2] hover:text-[#087F83] focus-visible:text-[#087F83] focus-visible:ring-2 focus-visible:ring-[#08BDB5]/40">
                                        <svg data-eye="show" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                            class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <svg data-eye="hide" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                            class="hidden h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                        </svg>
                                    </button>
                                </div>

                                <p id="capsLockHint" aria-live="polite"
                                    class="mt-1.5 hidden items-center gap-1.5 pl-1 text-[11px] font-semibold text-[#9A6A16]">
                                    <svg class="h-3.5 w-3.5 shrink-0 text-[#C8881E]" aria-hidden="true"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path
                                            d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z" />
                                        <path d="M12 9v4" />
                                        <path d="M12 17h.01" />
                                    </svg>
                                    <span>Caps Lock sedang aktif</span>
                                </p>

                                @error('password')
                                    <p id="password-error" role="alert"
                                        class="mt-1.5 flex items-center gap-1.5 pl-1 text-xs font-medium text-red-600">
                                        <svg class="h-3.5 w-3.5 shrink-0" aria-hidden="true" fill="currentColor"
                                            viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M18 10A8 8 0 112 10a8 8 0 0116 0zm-8-4a1 1 0 00-1 1v3a1 1 0 002 0V7a1 1 0 00-1-1zm0 8a1 1 0 100-2 1 1 0 000 2z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        <span>{{ $message }}</span>
                                    </p>
                                @enderror
                            </div>

                            {{-- Ingat saya & Lupa password --}}
                            <div class="flex items-center justify-between gap-3 pt-0.5 text-xs">
                                <label class="flex cursor-pointer select-none items-center gap-2 text-[#52666A]">
                                    <input type="checkbox" name="remember" value="1" @checked(old('remember'))
                                        class="h-4 w-4 cursor-pointer rounded border-[#CBD5D6] text-[#087F83] accent-[#087F83] outline-none focus-visible:ring-2 focus-visible:ring-[#08BDB5]/50 focus-visible:ring-offset-1">
                                    <span>Ingat saya</span>
                                </label>

                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}"
                                        class="rounded font-semibold text-[#087F83] outline-none transition hover:text-[#043F42] hover:underline focus-visible:ring-2 focus-visible:ring-[#08BDB5]/40">
                                        Lupa password?
                                    </a>
                                @endif
                            </div>

                            {{-- Link daftar rata kanan tepat di atas tombol --}}
                            <div
                                class="flex items-center justify-end gap-1.5 pt-1 text-xs font-medium text-[#617579]">
                                <span>Belum punya akun?</span>
                                <a href="{{ route('register') }}"
                                    class="rounded font-bold text-[#087F83] outline-none transition hover:text-[#043F42] hover:underline focus-visible:ring-2 focus-visible:ring-[#08BDB5]/40">
                                    Daftar gratis
                                </a>
                            </div>

                            {{-- Submit Button (Pill + Glow + Shimmer) --}}
                            <button type="submit" id="submitBtn"
                                class="gx-btn-shimmer group flex w-full cursor-pointer items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#08BDB5] to-[#087F83] py-3.5 text-sm font-bold text-white shadow-lg shadow-[#08BDB5]/[0.28] outline-none transition-all hover:-translate-y-0.5 hover:from-[#087F83] hover:to-[#044B4E] hover:shadow-[#087F83]/[0.32] focus-visible:ring-2 focus-visible:ring-[#08BDB5]/60 focus-visible:ring-offset-2 active:translate-y-0 disabled:cursor-not-allowed disabled:opacity-70 disabled:hover:translate-y-0">
                                <svg id="spinner" aria-hidden="true" class="hidden h-4 w-4 animate-spin"
                                    fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                        stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                </svg>
                                <span id="btnText">Masuk</span>
                                <svg id="btnArrow" aria-hidden="true"
                                    class="h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2.4"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14" />
                                    <path d="m12 5 7 7-7 7" />
                                </svg>
                            </button>
                        </form>

                        {{-- Divider --}}
                        <div class="gx-enter gx-delay-3 relative flex items-center py-5">
                            <div class="grow border-t border-[#E6EEEE]"></div>
                            <span class="mx-3 shrink-0 text-[11px] font-semibold tracking-wider text-[#899B9F]">
                                atau masuk dengan
                            </span>
                            <div class="grow border-t border-[#E6EEEE]"></div>
                        </div>

                        {{-- Google Button (Pill) --}}
                        <a href="{{ route('google.redirect') }}"
                            class="gx-enter gx-delay-4 flex w-full items-center justify-center gap-2.5 rounded-full border border-[#E2ECEC] bg-white px-4 py-3 text-sm font-semibold text-[#182B30] shadow-sm shadow-[#182B30]/[0.02] outline-none transition hover:-translate-y-0.5 hover:border-[#08BDB5]/55 hover:bg-[#F4FBFB] hover:shadow-md hover:shadow-[#087F83]/[0.06] focus-visible:ring-2 focus-visible:ring-[#08BDB5]/40">
                            <svg class="h-4 w-4 shrink-0" aria-hidden="true" viewBox="0 0 24 24">
                                <path fill="#4285F4"
                                    d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z" />
                                <path fill="#34A853"
                                    d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24z" />
                                <path fill="#FBBC05"
                                    d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14z" />
                                <path fill="#EA4335"
                                    d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96z" />
                            </svg>
                            <span>Lanjutkan dengan Google</span>
                        </a>
                    </div>
                </section>
            </div>
        </main>

        {{-- ========== FOOTER ========== --}}
        <footer class="shrink-0 py-5">
            <div
                class="mx-auto flex  max-w-[1240px] items-center justify-center gap-3 px-5 text-xs text-[#899B9F] sm:justify-between sm:px-10 text-center" >
                <span>&copy; {{ date('Y') }} Gradexia</span>
            </div>
        </footer>
    </div>

    <script>
        (function () {
            const prefersReduced = window.matchMedia &&
                window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // 1. Klik area padding inset-label ikut memfokuskan input
            document.querySelectorAll('[data-field-box]').forEach(function (box) {
                box.addEventListener('click', function (e) {
                    if (e.target.closest('button, a, input, label')) return;
                    document.getElementById(box.dataset.fieldBox)?.focus();
                });
            });

            // 2. Dismiss flash alert
            document.querySelectorAll('[data-dismiss-flash]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const alertEl = btn.closest('[data-flash]');
                    if (!alertEl) return;
                    alertEl.classList.add('opacity-0', '-translate-y-1', 'pointer-events-none');
                    setTimeout(() => alertEl.remove(), 200);
                });
            });

            // 3. Toggle show/hide password
            document.querySelectorAll('[data-toggle]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const input = document.getElementById(btn.dataset.toggle);
                    if (!input) return;
                    const show = input.type === 'password';
                    input.type = show ? 'text' : 'password';
                    btn.setAttribute('aria-pressed', show ? 'true' : 'false');
                    btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
                    btn.querySelector('[data-eye="show"]')?.classList.toggle('hidden', show);
                    btn.querySelector('[data-eye="hide"]')?.classList.toggle('hidden', !show);
                    input.focus({ preventScroll: true });
                });
            });

            // 4. Indikator Caps Lock saat mengetik password
            const passwordInput = document.getElementById('passwordInput');
            const capsLockHint = document.getElementById('capsLockHint');
            if (passwordInput && capsLockHint) {
                const syncCaps = function (e) {
                    if (typeof e.getModifierState !== 'function') return;
                    const active = e.getModifierState('CapsLock');
                    capsLockHint.classList.toggle('hidden', !active);
                    capsLockHint.classList.toggle('flex', active);
                };
                passwordInput.addEventListener('keydown', syncCaps);
                passwordInput.addEventListener('keyup', syncCaps);
                passwordInput.addEventListener('blur', function () {
                    capsLockHint.classList.add('hidden');
                    capsLockHint.classList.remove('flex');
                });
            }

            // 5. Loading state + anti double-submit + reset bfcache (tombol Back)
            const loginForm = document.getElementById('loginForm');
            const submitBtn = document.getElementById('submitBtn');
            const spinner = document.getElementById('spinner');
            const btnText = document.getElementById('btnText');
            const btnArrow = document.getElementById('btnArrow');

            if (loginForm) {
                loginForm.addEventListener('submit', function (e) {
                    if (loginForm.dataset.submitting === 'true') {
                        e.preventDefault();
                        return;
                    }
                    loginForm.dataset.submitting = 'true';
                    if (submitBtn) submitBtn.disabled = true;
                    spinner?.classList.remove('hidden');
                    btnArrow?.classList.add('hidden');
                    if (btnText) btnText.textContent = 'Memproses...';
                });
            }

            window.addEventListener('pageshow', function () {
                if (loginForm) loginForm.dataset.submitting = 'false';
                if (submitBtn) submitBtn.disabled = false;
                spinner?.classList.add('hidden');
                btnArrow?.classList.remove('hidden');
                if (btnText) btnText.textContent = 'Masuk';
            });

            // 6. Mouse-tracking parallax halus pada cahaya ambient
            if (!prefersReduced && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
                const layers = Array.from(document.querySelectorAll('[data-login-parallax]'));
                let rafId = null;
                let targetX = 0;
                let targetY = 0;

                const applyParallax = function () {
                    layers.forEach(function (layer) {
                        const depth = parseFloat(layer.dataset.loginParallax || '0');
                        const x = (targetX * depth).toFixed(2);
                        const y = (targetY * depth).toFixed(2);
                        layer.style.transform = `translate3d(${x}px, ${y}px, 0)`;
                    });
                    rafId = null;
                };

                document.addEventListener('mousemove', function (event) {
                    const vw = window.innerWidth || 1;
                    const vh = window.innerHeight || 1;
                    targetX = (event.clientX / vw) - 0.5;
                    targetY = (event.clientY / vh) - 0.5;
                    if (!rafId) rafId = requestAnimationFrame(applyParallax);
                }, { passive: true });

                document.addEventListener('mouseleave', function () {
                    targetX = 0;
                    targetY = 0;
                    if (!rafId) rafId = requestAnimationFrame(applyParallax);
                });
            }
        })();
    </script>

</body>

</html>