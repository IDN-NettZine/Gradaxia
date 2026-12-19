<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Gradexia</title>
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
    </style>
</head>

<body class="relative min-h-screen overflow-x-hidden bg-[#F8FAFA] font-sans text-[#182B30] antialiased">

    {{-- DEKORASI LATAR BELAKANG (MOBILE & KANAN HALUS) --}}
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute -bottom-32 -right-32 h-[28rem] w-[28rem] rounded-full bg-[#08BDB5]/10 blur-3xl"></div>
        <div class="absolute -top-28 right-1/4 h-72 w-72 rounded-full bg-[#087F83]/[0.06] blur-3xl lg:hidden"></div>
    </div>

    {{-- LATAR HERO TEAL KIRI YANG MELEBUR HALUS KE #F8FAFA (DESKTOP) --}}
    <div class="pointer-events-none absolute inset-y-0 left-0 hidden overflow-hidden lg:block lg:w-[54%]"
        style="background: linear-gradient(145deg, #043F42 0%, #065E62 42%, #087F83 78%, #08BDB5 100%);">

        {{-- Pola titik halus --}}
        <div class="absolute inset-0 opacity-[0.08]"
            style="background-image: radial-gradient(circle at 1px 1px, #FFFFFF 1px, transparent 0); background-size: 26px 26px;">
        </div>

        {{-- Cahaya lembut --}}
        <div class="absolute -left-24 -top-24 h-96 w-96 rounded-full bg-[#08BDB5]/30 blur-3xl"></div>
        <div class="absolute -bottom-28 left-20 h-[26rem] w-[26rem] rounded-full bg-[#044B4E]/60 blur-3xl"></div>

       


        {{-- Overlay feather agar tepi kanan melebur mulus ke #F8FAFA --}}
        <div class="absolute inset-0"
            style="background: linear-gradient(to right, rgba(248, 250, 250, 0) 0%, rgba(248, 250, 250, 0) 68%, rgba(248, 250, 250, 0.16) 78%, rgba(248, 250, 250, 0.58) 89%, rgba(248, 250, 250, 0.92) 96%, #F8FAFA 100%);">
        </div>
    </div>

    {{-- MAIN FULL-SCREEN SPLIT LAYOUT --}}
    <div class="relative z-10 grid min-h-screen grid-cols-1 lg:grid-cols-12">

        {{-- ========== LEFT SIDE: HERO COPY (ALA REFERENSI) ========== --}}
        <section
            class="hidden lg:col-span-6 lg:flex lg:flex-col lg:justify-between lg:py-12 lg:pl-12 lg:pr-28 xl:py-14 xl:pl-20 xl:pr-36">



            {{-- Headline, Ringkasan Benefit & CTA Pill --}}
            <div class="my-auto max-w-md py-10 xl:max-w-lg">
                <div class="mb-4 text-xs font-bold uppercase tracking-[0.2em]"
                    style="color: rgba(255, 255, 255, 0.85);">
                    Gratis &amp; Cuma Butuh 1 Menit
                </div>

                <h1 class="text-4xl font-extrabold leading-[1.14] tracking-tight xl:text-5xl" style="color: #FFFFFF;">
                    Satu akun untuk semua transaksi
                    <span style="color: #7CF2EC;">di kampus</span>.
                </h1>

                <div class="mt-5 max-w-sm text-sm leading-relaxed" style="color: rgba(255, 255, 255, 0.78);">
                    Beli perlengkapan kuliah atau mulai jualan barang preloved, semuanya dari satu tempat.
                </div>

                {{-- Tiga poin ringkas --}}
                <div class="mt-6 flex flex-wrap gap-2 text-xs font-medium" style="color: rgba(255, 255, 255, 0.90);">
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 backdrop-blur-sm">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#7CF2EC]"></span>
                        Belanja hemat
                    </span>
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 backdrop-blur-sm">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#7CF2EC]"></span>
                        Jualan tanpa ribet
                    </span>
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 backdrop-blur-sm">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#7CF2EC]"></span>
                        Komunitas terpercaya
                    </span>
                </div>

                <div class="mt-8 flex flex-wrap items-center gap-3.5">
                    <a href="{{ Route::has('marketplace.index') ? route('marketplace.index') : url('/') }}"
                        class="inline-flex items-center justify-center rounded-full border border-white/35 bg-white/[0.06] px-7 py-3 text-xs font-semibold tracking-wide backdrop-blur-sm transition hover:border-white/60 hover:bg-white/15"
                        style="color: #FFFFFF;">
                        Jelajahi Produk
                    </a>

                    <a href="{{ route('login') }}"
                        class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-[#08BDB5] to-[#087F83] px-7 py-3 text-xs font-bold tracking-wide shadow-lg shadow-[#08BDB5]/35 transition hover:-translate-y-0.5 hover:from-[#12CBC3] hover:to-[#087F83]"
                        style="color: #FFFFFF;">
                        Masuk Akun
                    </a>
                </div>
            </div>

            {{-- Info bawah ringkas --}}
            <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-xs"
                style="color: rgba(255, 255, 255, 0.68);">
                <span>&copy; {{ date('Y') }} Gradexia</span>
                <span class="h-1 w-1 rounded-full bg-white/35"></span>
                <span>Bantuan: <strong class="font-semibold" style="color: #FFFFFF;">support@gradexia.id</strong></span>
            </div>

        </section>

        {{-- ========== RIGHT SIDE: REGISTER FORM (ALA REFERENSI) ========== --}}
        <section
            class="flex min-h-screen flex-col justify-between px-6 py-7 sm:px-10 lg:col-span-6 lg:px-12 lg:py-10 xl:px-16">

            {{-- Top bar --}}
            <div class="flex items-center justify-between gap-4">
                <a href="/" class="inline-flex items-center">
                    <img src="{{ asset('img/Logo.png') }}" alt="Gradexia" class="h-9 w-auto object-contain">
                </a>

                <a href="/"
                    class="inline-flex items-center gap-1.5 rounded-full border border-[#E2EAEA] bg-white px-4 py-2 text-xs font-semibold text-[#52666A] transition hover:border-[#08BDB5]/50 hover:text-[#087F83]">
                    <span>←</span>
                    Beranda
                </a>
            </div>

            {{-- Form Container (tanpa kotak card berat, menyatu dengan canvas) --}}
            <div class="mx-auto my-8 w-full max-w-[460px]">

                {{-- Heading ala referensi dengan titik warna aksen --}}
                <div class="mb-7">
                    <h2 class="text-4xl font-extrabold leading-[1.1] tracking-tight text-[#182B30] sm:text-[42px]">
                        Buat akun<br>
                        baru<span class="text-[#08BDB5]">.</span>
                    </h2>
                    <p class="mt-3 text-sm text-[#6B7D82]">
                        Bergabung dengan komunitas marketplace mahasiswa Gradexia.
                    </p>
                </div>

                <form action="{{ route('register.store') }}" method="POST" id="registerForm" class="space-y-3.5">
                    @csrf

                    {{-- Nama Lengkap (Inset-label input) --}}
                    <div>
                        <div
                            class="group relative rounded-2xl border @error('name') border-red-300 bg-red-50/40 @else border-[#E2EAEA] bg-[#EFF4F5]/75 @enderror px-4 pb-2.5 pt-2.5 transition-all focus-within:border-[#08BDB5] focus-within:bg-white focus-within:ring-4 focus-within:ring-[#08BDB5]/15">
                            <label for="name"
                                class="block cursor-text text-[11px] font-semibold leading-tight @error('name') text-red-500 @else text-[#89999C] @enderror transition-colors group-focus-within:text-[#087F83]">
                                Nama Lengkap <span class="text-[#08BDB5]">*</span>
                            </label>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required
                                autofocus autocomplete="name" placeholder="Masukkan nama lengkap"
                                class="gradexia-inset-input mt-0.5 w-full bg-transparent pr-9 text-sm font-medium text-[#182B30] placeholder:font-normal placeholder:text-[#9AA8AB] outline-none">
                            <div
                                class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-[#89999C] transition-colors group-focus-within:text-[#08BDB5]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-[18px] w-[18px]" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                        </div>

                        @error('name')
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

                    {{-- Email (Inset-label input) --}}
                    <div>
                        <div
                            class="group relative rounded-2xl border @error('email') border-red-300 bg-red-50/40 @else border-[#E2EAEA] bg-[#EFF4F5]/75 @enderror px-4 pb-2.5 pt-2.5 transition-all focus-within:border-[#08BDB5] focus-within:bg-white focus-within:ring-4 focus-within:ring-[#08BDB5]/15">
                            <label for="email"
                                class="block cursor-text text-[11px] font-semibold leading-tight @error('email') text-red-500 @else text-[#89999C] @enderror transition-colors group-focus-within:text-[#087F83]">
                                Email <span class="text-[#08BDB5]">*</span>
                            </label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                autocomplete="email" placeholder="nama@email.com"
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

                    {{-- Password & Konfirmasi (Grid 2 kolom ala referensi) --}}
                    <div>
                        <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">

                            {{-- Password --}}
                            <div
                                class="group relative rounded-2xl border @error('password') border-red-300 bg-red-50/40 @else border-[#E2EAEA] bg-[#EFF4F5]/75 @enderror px-4 pb-2.5 pt-2.5 transition-all focus-within:border-[#08BDB5] focus-within:bg-white focus-within:ring-4 focus-within:ring-[#08BDB5]/15">
                                <label for="passwordInput"
                                    class="block cursor-text text-[11px] font-semibold leading-tight @error('password') text-red-500 @else text-[#89999C] @enderror transition-colors group-focus-within:text-[#087F83]">
                                    Password <span class="text-[#08BDB5]">*</span>
                                </label>
                                <input id="passwordInput" type="password" name="password" required
                                    autocomplete="new-password" placeholder="Min. 8 karakter"
                                    class="gradexia-inset-input mt-0.5 w-full bg-transparent pr-8 text-sm font-medium text-[#182B30] placeholder:font-normal placeholder:text-[#9AA8AB] outline-none">
                                <button type="button" data-toggle="passwordInput" aria-label="Tampilkan password"
                                    class="absolute inset-y-0 right-0 flex cursor-pointer items-center pr-3.5 text-[#89999C] transition hover:text-[#087F83] focus:outline-none">
                                    <svg data-eye="show" xmlns="http://www.w3.org/2000/svg" class="h-[17px] w-[17px]"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg data-eye="hide" xmlns="http://www.w3.org/2000/svg"
                                        class="hidden h-[17px] w-[17px]" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                    </svg>
                                </button>
                            </div>

                            {{-- Konfirmasi Password --}}
                            <div
                                class="group relative rounded-2xl border border-[#E2EAEA] bg-[#EFF4F5]/75 px-4 pb-2.5 pt-2.5 transition-all focus-within:border-[#08BDB5] focus-within:bg-white focus-within:ring-4 focus-within:ring-[#08BDB5]/15">
                                <label for="passwordConfirmInput"
                                    class="block cursor-text text-[11px] font-semibold leading-tight text-[#89999C] transition-colors group-focus-within:text-[#087F83]">
                                    Konfirmasi <span class="text-[#08BDB5]">*</span>
                                </label>
                                <input id="passwordConfirmInput" type="password" name="password_confirmation" required
                                    autocomplete="new-password" placeholder="Ulangi password"
                                    class="gradexia-inset-input mt-0.5 w-full bg-transparent pr-8 text-sm font-medium text-[#182B30] placeholder:font-normal placeholder:text-[#9AA8AB] outline-none">
                                <button type="button" data-toggle="passwordConfirmInput"
                                    aria-label="Tampilkan konfirmasi password"
                                    class="absolute inset-y-0 right-0 flex cursor-pointer items-center pr-3.5 text-[#89999C] transition hover:text-[#087F83] focus:outline-none">
                                    <svg data-eye="show" xmlns="http://www.w3.org/2000/svg" class="h-[17px] w-[17px]"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg data-eye="hide" xmlns="http://www.w3.org/2000/svg"
                                        class="hidden h-[17px] w-[17px]" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                    </svg>
                                </button>
                            </div>

                        </div>

                        {{-- Indikator kekuatan & kecocokan password --}}
                        <div class="mt-2.5 flex items-center justify-between gap-3 px-1">
                            <div class="flex flex-1 items-center gap-2">
                                <div class="grid flex-1 max-w-[140px] grid-cols-4 gap-1">
                                    <span class="strength-bar h-1 rounded-full bg-[#E2EAEA] transition-colors"></span>
                                    <span class="strength-bar h-1 rounded-full bg-[#E2EAEA] transition-colors"></span>
                                    <span class="strength-bar h-1 rounded-full bg-[#E2EAEA] transition-colors"></span>
                                    <span class="strength-bar h-1 rounded-full bg-[#E2EAEA] transition-colors"></span>
                                </div>
                                <span id="strengthLabel" class="text-[11px] font-semibold text-[#89999C]"></span>
                            </div>

                            <span id="matchMsg" class="hidden shrink-0 text-[11px] font-semibold"></span>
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

                    {{-- Link login rata kanan (selaras dengan referensi) --}}
                    <div class="flex items-center justify-end gap-1.5 pt-1 text-xs font-medium text-[#6B7D82]">
                        <span>Sudah punya akun?</span>
                        <a href="{{ route('login') }}" class="font-bold text-[#087F83] transition hover:text-[#08BDB5]">
                            Login
                        </a>
                    </div>

                    {{-- Submit Button (Pill + Glow) --}}
                    <button type="submit" id="submitBtn"
                        class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#08BDB5] to-[#087F83] py-3.5 text-sm font-bold text-white shadow-lg shadow-[#08BDB5]/30 transition-all hover:-translate-y-0.5 hover:from-[#087F83] hover:to-[#044B4E] hover:shadow-[#087F83]/35 active:translate-y-0 disabled:cursor-not-allowed disabled:opacity-70 disabled:hover:translate-y-0">
                        <svg id="spinner" class="hidden h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                            </path>
                        </svg>
                        <span id="btnText">Daftar Sekarang</span>
                    </button>
                </form>

                {{-- Divider --}}
                <div class="relative flex items-center py-6">
                    <div class="flex-grow border-t border-[#E2EAEA]"></div>
                    <span class="mx-3 shrink-0 text-[11px] font-semibold tracking-wider text-[#89999C]">
                        atau daftar dengan
                    </span>
                    <div class="flex-grow border-t border-[#E2EAEA]"></div>
                </div>

                {{-- Google Button (Pill) --}}
                <a href="{{ route('google.redirect') }}"
                    class="flex w-full items-center justify-center gap-2.5 rounded-full border border-[#E2EAEA] bg-white px-4 py-3 text-sm font-semibold text-[#182B30] shadow-sm transition hover:border-[#08BDB5]/50 hover:bg-[#F2F8F8]">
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
                    <span>Daftar dengan Google</span>
                </a>

            </div>

            {{-- Footer (mobile & tablet) --}}
            <div class="flex items-center justify-center text-xs text-[#89999C] lg:invisible">
                <span>&copy; {{ date('Y') }} Gradexia</span>
            </div>

        </section>

    </div>

    <script>
        // Toggle show/hide password
        document.querySelectorAll('[data-toggle]').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var input = document.getElementById(btn.dataset.toggle);
                if (!input) return;
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.querySelector('[data-eye="show"]')?.classList.toggle('hidden', show);
                btn.querySelector('[data-eye="hide"]')?.classList.toggle('hidden', !show);
            });
        });

        // Indikator kekuatan & kecocokan password
        var pw = document.getElementById('passwordInput');
        var pwc = document.getElementById('passwordConfirmInput');
        var bars = document.querySelectorAll('.strength-bar');
        var label = document.getElementById('strengthLabel');
        var matchMsg = document.getElementById('matchMsg');
        var levels = [
            { text: '',       color: 'bg-[#E2EAEA]', textColor: 'text-[#89999C]' },
            { text: 'Lemah',  color: 'bg-red-400',   textColor: 'text-red-500' },
            { text: 'Cukup',  color: 'bg-amber-400', textColor: 'text-amber-500' },
            { text: 'Bagus',  color: 'bg-[#08BDB5]', textColor: 'text-[#087F83]' },
            { text: 'Kuat',   color: 'bg-[#087F83]', textColor: 'text-[#087F83]' }
        ];
        var allColors = ['bg-[#E2EAEA]', 'bg-red-400', 'bg-amber-400', 'bg-[#08BDB5]', 'bg-[#087F83]'];
        var allText = ['text-[#89999C]', 'text-red-500', 'text-amber-500', 'text-[#087F83]'];

        function score(v) {
            if (!v) return 0;
            var s = 0;
            if (v.length >= 8) s++;
            if (/[a-z]/.test(v) && /[A-Z]/.test(v)) s++;
            if (/\d/.test(v)) s++;
            if (/[^A-Za-z0-9]/.test(v)) s++;
            return Math.max(1, s);
        }

        function updateStrength() {
            if (!pw || !label) return;
            var s = score(pw.value);
            var lv = levels[s];
            bars.forEach(function(bar, i) {
                bar.classList.remove.apply(bar.classList, allColors);
                bar.classList.add(i < s ? lv.color : 'bg-[#E2EAEA]');
            });
            label.classList.remove.apply(label.classList, allText);
            label.classList.add(lv.textColor);
            label.textContent = lv.text;
        }

        function updateMatch() {
            if (!pw || !pwc || !matchMsg) return;
            if (!pwc.value) {
                matchMsg.classList.add('hidden');
                return;
            }
            var ok = pw.value === pwc.value;
            matchMsg.classList.remove('hidden', 'text-red-500', 'text-[#087F83]');
            matchMsg.classList.add(ok ? 'text-[#087F83]' : 'text-red-500');
            matchMsg.textContent = ok ? 'Password cocok ✓' : 'Belum cocok';
        }

        pw?.addEventListener('input', function() {
            updateStrength();
            updateMatch();
        });
        pwc?.addEventListener('input', updateMatch);

        // Loading state saat submit
        var registerForm = document.getElementById('registerForm');
        if (registerForm) {
            registerForm.addEventListener('submit', function() {
                var btn = document.getElementById('submitBtn');
                if (btn) btn.disabled = true;
                document.getElementById('spinner')?.classList.remove('hidden');
                var btnText = document.getElementById('btnText');
                if (btnText) btnText.textContent = 'Membuat akun...';
            });
        }
    </script>

</body>

</html>