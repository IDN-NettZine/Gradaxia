<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Gradexia</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Jaga tampilan autofill browser tetap menyatu dengan input inset-label */
        .gradexia-inset-input:-webkit-autofill,
        .gradexia-inset-input:-webkit-autofill:hover,
        .gradexia-inset-input:-webkit-autofill:focus {
            -webkit-text-fill-color: #182B30;
            transition: background-color 9999s ease-in-out 0s;
            box-shadow: 0 0 0 1000px transparent inset;
        }

        /* Animasi masuk halus (staggered) */
        @keyframes gx-fade-up {
            from {
                opacity: 0;
                transform: translate3d(0, 18px, 0);
            }
            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        .gx-enter {
            opacity: 0;
            animation: gx-fade-up 0.65s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .gx-delay-1 { animation-delay: 0.06s; }
        .gx-delay-2 { animation-delay: 0.14s; }
        .gx-delay-3 { animation-delay: 0.22s; }
        .gx-delay-4 { animation-delay: 0.30s; }

        /* Ambient drift lembut untuk dekorasi & kartu */
        @keyframes gx-float-a {
            0%, 100% { transform: translate3d(0, 0, 0); }
            50% { transform: translate3d(0, -10px, 0); }
        }

        @keyframes gx-float-b {
            0%, 100% { transform: translate3d(0, 0, 0); }
            50% { transform: translate3d(0, 8px, 0); }
        }

        .gx-float-a { animation: gx-float-a 7s ease-in-out infinite; }
        .gx-float-b { animation: gx-float-b 8.5s ease-in-out infinite; }

        /* Layer mouse parallax */
        .gx-mouse-layer {
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        /* Efek shimmer halus pada tombol Login */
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
                rgba(255, 255, 255, 0.24) 50%,
                transparent 80%
            );
            transition: transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
            pointer-events: none;
        }

        .gx-btn-shimmer:hover::after {
            transform: translateX(120%);
        }

        @media (prefers-reduced-motion: reduce) {
            .gx-enter {
                opacity: 1 !important;
                animation: none !important;
            }
            .gx-float-a,
            .gx-float-b {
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

<body class="relative min-h-screen overflow-x-hidden bg-[#F8FAFA] font-sans text-[#182B30] antialiased">

    {{-- DEKORASI LATAR BELAKANG (MOBILE & AKSEN HALUS KANAN) --}}
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute -bottom-32 -right-32 h-[28rem] w-[28rem] rounded-full bg-[#08BDB5]/10 blur-3xl"></div>
        <div class="absolute -top-28 right-1/4 h-72 w-72 rounded-full bg-[#087F83]/[0.07] blur-3xl lg:hidden"></div>
    </div>

    {{-- LATAR HERO TEAL KIRI YANG MELEBUR HALUS KE #F8FAFA (DESKTOP) --}}
    <div class="pointer-events-none absolute inset-y-0 left-0 hidden overflow-hidden lg:block lg:w-[56%]"
        style="background: linear-gradient(145deg, #043F42 0%, #065E62 42%, #087F83 78%, #08BDB5 100%);">

        {{-- Pola titik halus dengan parallax --}}
        <div data-login-parallax="8"
            class="gx-mouse-layer absolute -inset-6 opacity-[0.09]"
            style="background-image: radial-gradient(circle at 1px 1px, #FFFFFF 1px, transparent 0); background-size: 26px 26px;">
        </div>

        {{-- Cahaya ambient dengan counter-parallax --}}
        <div data-login-parallax="-20"
            class="gx-mouse-layer absolute -left-24 -top-24 h-96 w-96 rounded-full bg-[#08BDB5]/35 blur-3xl">
        </div>
        <div data-login-parallax="18"
            class="gx-mouse-layer absolute -bottom-28 left-16 h-[26rem] w-[26rem] rounded-full bg-[#044B4E]/65 blur-3xl">
        </div>
        <div data-login-parallax="-12"
            class="gx-mouse-layer absolute left-[42%] top-[28%] h-64 w-64 rounded-full bg-[#7CF2EC]/15 blur-3xl">
        </div>

        {{-- Aksen cincin geometris halus --}}
        <div data-login-parallax="14" class="gx-mouse-layer absolute -right-24 -top-24 h-80 w-80 rounded-full border-[28px] border-white/[0.04]"></div>
        <div data-login-parallax="-10" class="gx-mouse-layer absolute -bottom-20 -left-16 h-72 w-72 rounded-full border border-white/10"></div>

        {{-- Overlay feather agar tepi kanan melebur mulus ke #F8FAFA --}}
        <div class="absolute inset-0"
            style="background: linear-gradient(to right, rgba(248, 250, 250, 0) 0%, rgba(248, 250, 250, 0) 74%, rgba(248, 250, 250, 0.22) 83%, rgba(248, 250, 250, 0.65) 91%, rgba(248, 250, 250, 0.94) 97%, #F8FAFA 100%);">
        </div>
    </div>

    {{-- MAIN FULL-SCREEN SPLIT LAYOUT --}}
    <div class="relative z-10 grid min-h-screen grid-cols-1 lg:grid-cols-12">

        {{-- ========== LEFT SIDE: HERO COPY + FLOATING MARKETPLACE CARDS ========== --}}
        <section
            class="hidden lg:col-span-6 lg:flex lg:flex-col lg:justify-between lg:py-9 lg:pl-12 lg:pr-24 xl:py-11 xl:pl-20 xl:pr-32">

            {{-- Badge Kampus Atas --}}
            <div class="gx-enter">
                <span
                    class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3.5 py-1.5 text-[11px] font-semibold tracking-wide text-white backdrop-blur-sm">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#7CF2EC]"></span>
                    Politeknik Caltex Riau &bull; Student Hub
                </span>
            </div>

            {{-- Headline, CTA Pill & Kartu Aksen Marketplace --}}
            <div class="my-auto max-w-md py-6 xl:max-w-[490px]">
                <div class="gx-enter gx-delay-1 mb-3.5 text-xs font-bold uppercase tracking-[0.2em]"
                    style="color: rgba(255, 255, 255, 0.85);">
                    Marketplace Khusus Mahasiswa
                </div>

                <h1 class="gx-enter gx-delay-2 text-4xl font-extrabold leading-[1.14] tracking-tight xl:text-[46px]"
                    style="color: #FFFFFF;">
                    Jual beli kebutuhan kuliah jadi
                    <span style="color: #7CF2EC;">lebih mudah</span>,
                    langsung dari kampus.
                </h1>

                <div class="gx-enter gx-delay-2 mt-4 max-w-sm text-sm leading-relaxed"
                    style="color: rgba(255, 255, 255, 0.78);">
                    Temukan buku, alat tulis, elektronik, jasa, dan barang preloved dari sesama mahasiswa di kampusmu.
                </div>

                <div class="gx-enter gx-delay-3 mt-7 flex flex-wrap items-center gap-3">
                    <a href="{{ Route::has('marketplace.index') ? route('marketplace.index') : url('/') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-full border border-white/35 bg-white/[0.08] px-6 py-2.5 text-xs font-semibold tracking-wide backdrop-blur-sm transition hover:-translate-y-0.5 hover:border-white/60 hover:bg-white/15"
                        style="color: #FFFFFF;">
                        <span>Jelajahi Produk</span>
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />
                        </svg>
                    </a>

                    <a href="{{ route('register') }}"
                        class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-[#08BDB5] to-[#087F83] px-6 py-2.5 text-xs font-bold tracking-wide shadow-lg shadow-[#08BDB5]/35 transition hover:-translate-y-0.5 hover:from-[#12CBC3] hover:to-[#087F83]"
                        style="color: #FFFFFF;">
                        Daftar Gratis
                    </a>
                </div>

            </div>

            {{-- Info bawah ringkas --}}
            <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-xs"
                style="color: rgba(255, 255, 255, 0.7);">
                <span>&copy; {{ date('Y') }} Gradexia</span>
                <span class="h-1 w-1 rounded-full bg-white/35"></span>
                <span>Komunitas Kampus PCR</span>
            </div>

        </section>

        {{-- ========== RIGHT SIDE: LOGIN FORM ========== --}}
        <section
            class="flex min-h-screen flex-col justify-between px-6 py-6 sm:px-10 lg:col-span-6 lg:px-12 lg:py-9 xl:px-16">

            {{-- Top bar --}}
            <div class="gx-enter flex items-center justify-between gap-4">
                <a href="/" class="inline-flex items-center">
                    <img src="{{ asset('img/Logo.png') }}" alt="Gradexia" class="h-9 w-auto object-contain">
                </a>

                <a href="/"
                    class="group inline-flex items-center gap-1.5 rounded-full border border-[#E2EAEA] bg-white px-4 py-2 text-xs font-semibold text-[#52666A] shadow-sm shadow-[#182B30]/[0.02] transition hover:border-[#08BDB5]/60 hover:bg-[#E8F8F6] hover:text-[#087F83]">
                    <span class="transition group-hover:-translate-x-0.5">&larr;</span>
                    <span>Beranda</span>
                </a>
            </div>

            {{-- Form Container --}}
            <div class="mx-auto my-6 w-full max-w-[420px]">

                {{-- Heading --}}
                <div class="gx-enter gx-delay-1 mb-7 text-center">
                    <span
                        class="mb-3 inline-flex items-center gap-1.5 rounded-full border border-[#C6EAE4] bg-[#E8F8F6] px-3 py-1 text-[10px] font-bold uppercase tracking-[0.14em] text-[#087F83] lg:hidden">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#08BDB5]"></span>
                        Student Marketplace
                    </span>

                    <h2 class="text-4xl font-extrabold leading-[1.08] tracking-tight text-[#182B30] sm:text-[42px]">
                        Welcome
                        back<span class="text-[#08BDB5]">.</span>
                    </h2>
                    <p class="mt-2.5 text-sm text-[#6B7D82]">
                        Masuk ke akunmu untuk langsung menjelajahi marketplace Gradexia.
                    </p>
                </div>

                @if (session('status'))
                    <div
                        class="gx-enter mb-5 flex items-start gap-2.5 rounded-2xl border border-[#C6EAE4] bg-[#E8F8F6] px-4 py-3 text-xs font-medium text-[#087F83] sm:text-sm">
                        <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div
                        class="gx-enter mb-5 flex items-start gap-2.5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-medium text-red-700 sm:text-sm">
                        <svg class="mt-0.5 h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M18 10A8 8 0 112 10a8 8 0 0116 0zm-8-4a1 1 0 00-1 1v3a1 1 0 002 0V7a1 1 0 00-1-1zm0 8a1 1 0 100-2 1 1 0 000 2z"
                                clip-rule="evenodd" />
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <form action="{{ route('login.store') }}" method="POST" id="loginForm"
                    class="gx-enter gx-delay-2 space-y-4">
                    @csrf

                    {{-- Email (Inset-label input) --}}
                    <div>
                        <div
                            class="group relative rounded-2xl border @error('email') border-red-300 bg-red-50/40 @else border-[#E2EAEA] bg-[#EFF4F5]/75 @enderror px-4 pb-2.5 pt-2.5 transition-all focus-within:border-[#08BDB5] focus-within:bg-white focus-within:ring-4 focus-within:ring-[#08BDB5]/15">
                            <label for="email"
                                class="block cursor-text text-[11px] font-semibold leading-tight @error('email') text-red-500 @else text-[#89999C] @enderror transition-colors group-focus-within:text-[#087F83]">
                                Email <span class="text-[#08BDB5]">*</span>
                            </label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                autofocus autocomplete="email" placeholder="mahasiswa@kampus.ac.id"
                                class="gradexia-inset-input mt-0.5 w-full bg-transparent pr-9 text-sm font-medium text-[#182B30] placeholder:font-normal placeholder:text-[#9AA8AB] outline-none">
                            <div
                                class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-[#89999C] transition-colors group-focus-within:text-[#08BDB5]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-[18px] w-[18px]" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                        </div>

                        @error('email')
                            <div class="mt-1.5 flex items-center gap-1.5 pl-1 text-xs font-medium text-red-500">
                                <svg class="h-3.5 w-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M18 10A8 8 0 112 10a8 8 0 0116 0zm-8-4a1 1 0 00-1 1v3a1 1 0 002 0V7a1 1 0 00-1-1zm0 8a1 1 0 100-2 1 1 0 000 2z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    {{-- Password (Inset-label input) --}}
                    <div>
                        <div
                            class="group relative rounded-2xl border @error('password') border-red-300 bg-red-50/40 @else border-[#E2EAEA] bg-[#EFF4F5]/75 @enderror px-4 pb-2.5 pt-2.5 transition-all focus-within:border-[#08BDB5] focus-within:bg-white focus-within:ring-4 focus-within:ring-[#08BDB5]/15">
                            <label for="passwordInput"
                                class="block cursor-text text-[11px] font-semibold leading-tight @error('password') text-red-500 @else text-[#89999C] @enderror transition-colors group-focus-within:text-[#087F83]">
                                Password <span class="text-[#08BDB5]">*</span>
                            </label>
                            <input id="passwordInput" type="password" name="password" required
                                autocomplete="current-password" placeholder="Masukkan password"
                                class="gradexia-inset-input mt-0.5 w-full bg-transparent pr-10 text-sm font-medium text-[#182B30] placeholder:font-normal placeholder:text-[#9AA8AB] outline-none">
                            <button type="button" data-toggle="passwordInput" aria-label="Tampilkan password"
                                aria-pressed="false"
                                class="absolute inset-y-0 right-0 flex cursor-pointer items-center pr-4 text-[#89999C] transition hover:text-[#087F83] focus:outline-none">
                                <svg data-eye="show" xmlns="http://www.w3.org/2000/svg" class="h-[18px] w-[18px]"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg data-eye="hide" xmlns="http://www.w3.org/2000/svg"
                                    class="hidden h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>

                        @error('password')
                            <div class="mt-1.5 flex items-center gap-1.5 pl-1 text-xs font-medium text-red-500">
                                <svg class="h-3.5 w-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M18 10A8 8 0 112 10a8 8 0 0116 0zm-8-4a1 1 0 00-1 1v3a1 1 0 002 0V7a1 1 0 00-1-1zm0 8a1 1 0 100-2 1 1 0 000 2z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    {{-- Remember & Lupa password --}}
                    <div class="flex items-center justify-between gap-3 pt-1 text-xs">
                        <label class="flex cursor-pointer select-none items-center gap-2 text-[#52666A]">
                            <input type="checkbox" name="remember" value="1"
                                class="h-4 w-4 rounded border-[#CBD5D6] text-[#087F83] accent-[#087F83] focus:ring-[#08BDB5]">
                            <span>Remember me</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                                class="font-semibold text-[#087F83] transition hover:text-[#08BDB5]">
                                Lupa password?
                            </a>
                        @endif
                    </div>

                    {{-- Link daftar rata kanan --}}
                    <div class="flex items-center justify-end gap-1.5 pt-1 text-xs font-medium text-[#6B7D82]">
                        <span>Belum punya akun?</span>
                        <a href="{{ route('register') }}"
                            class="font-bold text-[#087F83] transition hover:text-[#08BDB5]">
                            Daftar
                        </a>
                    </div>

                    {{-- Submit Button (Pill + Glow + Shimmer) --}}
                    <button type="submit" id="submitBtn"
                        class="gx-btn-shimmer group flex w-full cursor-pointer items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#08BDB5] to-[#087F83] py-3.5 text-sm font-bold text-white shadow-lg shadow-[#08BDB5]/30 transition-all hover:-translate-y-0.5 hover:from-[#087F83] hover:to-[#044B4E] hover:shadow-[#087F83]/35 active:translate-y-0 disabled:cursor-not-allowed disabled:opacity-70 disabled:hover:translate-y-0">
                        <svg id="spinner" class="hidden h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                            </path>
                        </svg>
                        <span id="btnText">Login</span>
                        <svg id="btnArrow" class="h-4 w-4 transition group-hover:translate-x-0.5"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />
                        </svg>
                    </button>
                </form>

                {{-- Divider --}}
                <div class="gx-enter gx-delay-3 relative flex items-center py-5">
                    <div class="flex-grow border-t border-[#E2EAEA]"></div>
                    <span class="mx-3 shrink-0 text-[11px] font-semibold tracking-wider text-[#89999C]">
                        or login with
                    </span>
                    <div class="flex-grow border-t border-[#E2EAEA]"></div>
                </div>

                {{-- Google Button (Pill) --}}
                <a href="{{ route('google.redirect') }}"
                    class="gx-enter gx-delay-4 flex w-full items-center justify-center gap-2.5 rounded-full border border-[#E2EAEA] bg-white px-4 py-3 text-sm font-semibold text-[#182B30] shadow-sm shadow-[#182B30]/[0.02] transition hover:-translate-y-0.5 hover:border-[#08BDB5]/50 hover:bg-[#F2F8F8] hover:shadow-md hover:shadow-[#087F83]/[0.06]">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24">
                        <path fill="#4285F4"
                            d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z" />
                        <path fill="#34A853"
                            d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24z" />
                        <path fill="#FBBC05"
                            d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14z" />
                        <path fill="#EA4335"
                            d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96z" />
                    </svg>
                    <span>Continue with Google</span>
                </a>

            </div>

            {{-- Footer (mobile & tablet) --}}
            <div class="flex items-center justify-center text-xs text-[#89999C] lg:invisible">
                <span>&copy; {{ date('Y') }} Gradexia</span>
            </div>

        </section>

    </div>

    <script>
        (function() {
            const prefersReduced = window.matchMedia &&
                window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // 1. Toggle show/hide password
            document.querySelectorAll('[data-toggle]').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const input = document.getElementById(btn.dataset.toggle);
                    if (!input) return;
                    const show = input.type === 'password';
                    input.type = show ? 'text' : 'password';
                    btn.setAttribute('aria-pressed', show ? 'true' : 'false');
                    btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
                    btn.querySelector('[data-eye="show"]')?.classList.toggle('hidden', show);
                    btn.querySelector('[data-eye="hide"]')?.classList.toggle('hidden', !show);
                });
            });

            // 2. Loading state saat submit + reset saat user tekan tombol Back browser (bfcache)
            const loginForm = document.getElementById('loginForm');
            const submitBtn = document.getElementById('submitBtn');
            const spinner = document.getElementById('spinner');
            const btnText = document.getElementById('btnText');
            const btnArrow = document.getElementById('btnArrow');

            if (loginForm) {
                loginForm.addEventListener('submit', function() {
                    if (submitBtn) submitBtn.disabled = true;
                    spinner?.classList.remove('hidden');
                    btnArrow?.classList.add('hidden');
                    if (btnText) btnText.textContent = 'Memproses...';
                });
            }

            window.addEventListener('pageshow', function() {
                if (submitBtn) submitBtn.disabled = false;
                spinner?.classList.add('hidden');
                btnArrow?.classList.remove('hidden');
                if (btnText) btnText.textContent = 'Login';
            });

            // 3. Mouse-tracking parallax halus di panel kiri (desktop)
            if (!prefersReduced && window.matchMedia('(hover: hover)').matches) {
                const layers = Array.from(document.querySelectorAll('[data-login-parallax]'));
                let rafId = null;
                let targetX = 0;
                let targetY = 0;

                document.addEventListener('mousemove', function(event) {
                    const vw = window.innerWidth || 1;
                    const vh = window.innerHeight || 1;
                    targetX = (event.clientX / vw) - 0.5;
                    targetY = (event.clientY / vh) - 0.5;

                    if (rafId) return;
                    rafId = requestAnimationFrame(function() {
                        layers.forEach(function(layer) {
                            const depth = parseFloat(layer.dataset.loginParallax || '0');
                            const x = (targetX * depth).toFixed(2);
                            const y = (targetY * depth).toFixed(2);
                            layer.style.transform = `translate3d(${x}px, ${y}px, 0)`;
                        });
                        rafId = null;
                    });
                }, { passive: true });
            }
        })();
    </script>

</body>

</html>