<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Gradexia</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F8FAFA] flex items-center justify-center p-4 md:p-6 font-sans antialiased text-gray-800">

    {{-- Background decor --}}
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
        <div class="absolute -top-32 -right-32 w-[28rem] h-[28rem] bg-[#08BDB5]/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -left-32 w-[30rem] h-[30rem] bg-[#087F83]/10 rounded-full blur-3xl"></div>
    </div>

    <div class="w-full max-w-6xl bg-white rounded-[2rem] shadow-2xl shadow-[#087F83]/10 overflow-hidden grid grid-cols-1 lg:grid-cols-2 min-h-[700px] border border-gray-100">

        {{-- ========== FORM SIDE ========== --}}
        <div class="flex flex-col justify-between p-6 sm:p-10 lg:p-14">

            {{-- Top bar --}}
            <div class="flex items-center justify-between">
                <a href="/" class="inline-flex items-center">
                    {{-- Ganti gambar di: public/images/logo-gradexia.png --}}
                    <img src="{{ asset('images/logo-gradexia.png') }}" alt="Gradexia" class="h-10 w-auto object-contain">
                </a>

                <div class="flex items-center gap-2 text-xs sm:text-sm text-gray-500">
                    <span class="hidden sm:inline">Sudah punya akun?</span>
                    <a href="{{ route('login') }}" class="px-4 py-2 border border-gray-200 rounded-xl font-semibold text-gray-700 hover:border-[#08BDB5] hover:text-[#087F83] hover:bg-[#08BDB5]/5 transition">
                        Login
                    </a>
                </div>
            </div>

            {{-- Form --}}
            <div class="w-full max-w-sm mx-auto my-8">

                <div class="mb-6">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#08BDB5]/10 text-[#087F83] text-[11px] font-semibold tracking-wide uppercase mb-4">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#08BDB5]"></span>
                        Daftar
                    </span>
                    <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">
                        Buat akun baru ✨
                    </h2>
                    <p class="text-sm text-gray-500 mt-2 leading-relaxed">
                        Bergabung dengan komunitas marketplace mahasiswa.
                    </p>
                </div>

                {{-- Google --}}
                <a href="{{ route('google.redirect') }}" class="w-full flex items-center justify-center gap-2.5 bg-white border border-gray-200 hover:border-gray-300 hover:bg-gray-50 text-gray-700 font-medium text-sm py-3 px-4 rounded-xl transition shadow-sm hover:shadow">
                    <svg class="w-4 h-4" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z"/>
                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24z"/>
                        <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14z"/>
                        <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96z"/>
                    </svg>
                    <span>Daftar dengan Google</span>
                </a>

                <div class="relative flex py-5 items-center">
                    <div class="flex-grow border-t border-gray-200"></div>
                    <span class="flex-shrink mx-3 text-[11px] font-semibold uppercase tracking-wider text-gray-400">atau dengan email</span>
                    <div class="flex-grow border-t border-gray-200"></div>
                </div>

                <form action="{{ route('register.store') }}" method="POST" id="registerForm" class="space-y-3.5">
                    @csrf

                    {{-- Nama --}}
                    <div>
                        <label for="name" class="block text-xs font-semibold text-gray-700 mb-1.5">
                            Nama Lengkap <span class="text-[#08BDB5]">*</span>
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400 group-focus-within:text-[#08BDB5] transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <input
                                id="name"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                autofocus
                                autocomplete="name"
                                class="w-full bg-[#F8FAFA] border @error('name') border-red-300 @else border-gray-200 @enderror rounded-xl pl-11 pr-4 py-3 text-sm placeholder:text-gray-400 focus:bg-white focus:outline-none focus:border-[#08BDB5] focus:ring-4 focus:ring-[#08BDB5]/15 transition"
                                placeholder="Masukkan nama lengkap">
                        </div>
                        @error('name')
                            <p class="flex items-center gap-1 text-red-500 text-xs mt-1.5">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10A8 8 0 112 10a8 8 0 0116 0zm-8-4a1 1 0 00-1 1v3a1 1 0 002 0V7a1 1 0 00-1-1zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/></svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-xs font-semibold text-gray-700 mb-1.5">
                            Email <span class="text-[#08BDB5]">*</span>
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400 group-focus-within:text-[#08BDB5] transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="email"
                                class="w-full bg-[#F8FAFA] border @error('email') border-red-300 @else border-gray-200 @enderror rounded-xl pl-11 pr-4 py-3 text-sm placeholder:text-gray-400 focus:bg-white focus:outline-none focus:border-[#08BDB5] focus:ring-4 focus:ring-[#08BDB5]/15 transition"
                                placeholder="nama@email.com">
                        </div>
                        @error('email')
                            <p class="flex items-center gap-1 text-red-500 text-xs mt-1.5">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10A8 8 0 112 10a8 8 0 0116 0zm-8-4a1 1 0 00-1 1v3a1 1 0 002 0V7a1 1 0 00-1-1zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/></svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div>
                        <label for="passwordInput" class="block text-xs font-semibold text-gray-700 mb-1.5">
                            Password <span class="text-[#08BDB5]">*</span>
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400 group-focus-within:text-[#08BDB5] transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <input
                                id="passwordInput"
                                type="password"
                                name="password"
                                required
                                autocomplete="new-password"
                                class="w-full bg-[#F8FAFA] border @error('password') border-red-300 @else border-gray-200 @enderror rounded-xl pl-11 pr-11 py-3 text-sm placeholder:text-gray-400 focus:bg-white focus:outline-none focus:border-[#08BDB5] focus:ring-4 focus:ring-[#08BDB5]/15 transition"
                                placeholder="Minimal 8 karakter">
                            <button type="button" data-toggle="passwordInput" aria-label="Tampilkan password" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-[#087F83] focus:outline-none cursor-pointer transition">
                                <svg data-eye="show" xmlns="http://www.w3.org/2000/svg" class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg data-eye="hide" xmlns="http://www.w3.org/2000/svg" class="w-[18px] h-[18px] hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>

                        {{-- Indikator kekuatan password --}}
                        <div class="mt-2 flex items-center gap-2">
                            <div class="flex-1 grid grid-cols-4 gap-1">
                                <span class="strength-bar h-1 rounded-full bg-gray-200 transition-colors"></span>
                                <span class="strength-bar h-1 rounded-full bg-gray-200 transition-colors"></span>
                                <span class="strength-bar h-1 rounded-full bg-gray-200 transition-colors"></span>
                                <span class="strength-bar h-1 rounded-full bg-gray-200 transition-colors"></span>
                            </div>
                            <span id="strengthLabel" class="text-[11px] font-medium text-gray-400 w-16 text-right"></span>
                        </div>

                        @error('password')
                            <p class="flex items-center gap-1 text-red-500 text-xs mt-1.5">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10A8 8 0 112 10a8 8 0 0116 0zm-8-4a1 1 0 00-1 1v3a1 1 0 002 0V7a1 1 0 00-1-1zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/></svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Konfirmasi --}}
                    <div>
                        <label for="passwordConfirmInput" class="block text-xs font-semibold text-gray-700 mb-1.5">
                            Konfirmasi Password <span class="text-[#08BDB5]">*</span>
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400 group-focus-within:text-[#08BDB5] transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                            <input
                                id="passwordConfirmInput"
                                type="password"
                                name="password_confirmation"
                                required
                                autocomplete="new-password"
                                class="w-full bg-[#F8FAFA] border border-gray-200 rounded-xl pl-11 pr-11 py-3 text-sm placeholder:text-gray-400 focus:bg-white focus:outline-none focus:border-[#08BDB5] focus:ring-4 focus:ring-[#08BDB5]/15 transition"
                                placeholder="Ulangi password">
                            <button type="button" data-toggle="passwordConfirmInput" aria-label="Tampilkan konfirmasi password" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-[#087F83] focus:outline-none cursor-pointer transition">
                                <svg data-eye="show" xmlns="http://www.w3.org/2000/svg" class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg data-eye="hide" xmlns="http://www.w3.org/2000/svg" class="w-[18px] h-[18px] hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                        <p id="matchMsg" class="hidden text-xs mt-1.5"></p>
                    </div>

                    {{-- Submit --}}
                    <button
                        type="submit"
                        id="submitBtn"
                        class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-[#08BDB5] to-[#087F83] hover:from-[#087F83] hover:to-[#087F83] text-white font-semibold text-sm py-3.5 rounded-xl transition-all shadow-lg shadow-[#08BDB5]/25 hover:shadow-[#087F83]/30 hover:-translate-y-0.5 active:translate-y-0 disabled:opacity-70 disabled:cursor-not-allowed disabled:hover:translate-y-0 cursor-pointer mt-2">
                        <svg id="spinner" class="hidden w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                        </svg>
                        <span id="btnText">Daftar Sekarang</span>
                    </button>
                </form>

                <p class="text-center text-xs text-gray-500 mt-6 lg:hidden">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-semibold text-[#087F83] hover:text-[#08BDB5]">Login di sini</a>
                </p>
            </div>

            {{-- Footer --}}
            <div class="flex items-center justify-between text-xs text-gray-400">
                <span>&copy; {{ date('Y') }} Gradexia</span>
                <div class="flex items-center gap-1.5 text-gray-500 font-medium">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                    </svg>
                    <span>ID</span>
                </div>
            </div>
        </div>

        {{-- ========== BRAND SIDE ========== --}}
        <div class="hidden lg:block p-3">
            <div class="relative w-full h-full rounded-3xl bg-gradient-to-br from-[#08BDB5] via-[#087F83] to-[#044B4E] p-12 flex flex-col justify-between overflow-hidden text-white">

                {{-- Decor --}}
                <div class="absolute inset-0 opacity-[0.07] pointer-events-none" style="background-image: radial-gradient(circle at 1px 1px, #fff 1px, transparent 0); background-size: 24px 24px;"></div>
                <div class="absolute -top-20 -right-20 w-72 h-72 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-[#08BDB5]/40 rounded-full blur-3xl pointer-events-none"></div>

                {{-- Headline --}}
                <div class="relative z-10">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/20 backdrop-blur text-xs font-medium mb-6">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#7CF2EC] animate-pulse"></span>
                        Gratis &amp; cuma butuh 1 menit
                    </span>
                    <h1 class="text-4xl font-extrabold leading-tight tracking-tight max-w-md">
                        Satu akun untuk semua transaksi <span class="text-[#7CF2EC]">di kampus.</span>
                    </h1>
                    <p class="text-white/75 text-sm mt-4 max-w-sm leading-relaxed">
                        Beli perlengkapan kuliah atau mulai jualan, semuanya dari satu tempat.
                    </p>
                </div>

                {{-- Benefits --}}
                <ul class="relative z-10 my-8 space-y-3.5">
                    <li class="flex items-start gap-3 bg-white/10 border border-white/15 backdrop-blur-md rounded-2xl p-4">
                        <div class="w-10 h-10 shrink-0 rounded-xl bg-white/20 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold">Belanja lebih hemat</p>
                            <p class="text-xs text-white/70 mt-0.5">Barang baru & preloved dengan harga ramah kantong mahasiswa.</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-3 bg-white/10 border border-white/15 backdrop-blur-md rounded-2xl p-4">
                        <div class="w-10 h-10 shrink-0 rounded-xl bg-white/20 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold">Jualan tanpa ribet</p>
                            <p class="text-xs text-white/70 mt-0.5">Pasang produk dalam hitungan menit dan jangkau sesama mahasiswa.</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-3 bg-white/10 border border-white/15 backdrop-blur-md rounded-2xl p-4">
                        <div class="w-10 h-10 shrink-0 rounded-xl bg-white/20 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold">Komunitas terpercaya</p>
                            <p class="text-xs text-white/70 mt-0.5">Transaksi antar mahasiswa, lebih tenang dan mudah COD di kampus.</p>
                        </div>
                    </li>
                </ul>

                {{-- Bottom info --}}
                <div class="relative z-10 grid grid-cols-2 gap-6 pt-6 border-t border-white/15 text-xs">
                    <div>
                        <h3 class="font-semibold text-white text-sm mb-1">Sudah Terdaftar?</h3>
                        <p class="text-white/75 leading-relaxed">
                            Langsung <a href="{{ route('login') }}" class="underline underline-offset-2 font-medium text-white hover:text-[#7CF2EC] transition">masuk ke akun</a> kamu.
                        </p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-white text-sm mb-1">Butuh Bantuan?</h3>
                        <p class="text-white/75 leading-relaxed">
                            Hubungi <span class="font-medium text-white">support@gradexia.id</span> jika ada kendala pendaftaran.
                        </p>
                    </div>
                </div>

            </div>
        </div>

    </div>

    <script>
        // Toggle show/hide password
        document.querySelectorAll('[data-toggle]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = document.getElementById(btn.dataset.toggle);
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.querySelector('[data-eye="show"]').classList.toggle('hidden', show);
                btn.querySelector('[data-eye="hide"]').classList.toggle('hidden', !show);
            });
        });

        // Indikator kekuatan password
        var pw = document.getElementById('passwordInput');
        var pwc = document.getElementById('passwordConfirmInput');
        var bars = document.querySelectorAll('.strength-bar');
        var label = document.getElementById('strengthLabel');
        var matchMsg = document.getElementById('matchMsg');
        var levels = [
            { text: '',       color: 'bg-gray-200',  textColor: 'text-gray-400' },
            { text: 'Lemah',  color: 'bg-red-400',   textColor: 'text-red-500' },
            { text: 'Cukup',  color: 'bg-amber-400', textColor: 'text-amber-500' },
            { text: 'Bagus',  color: 'bg-[#08BDB5]', textColor: 'text-[#087F83]' },
            { text: 'Kuat',   color: 'bg-[#087F83]', textColor: 'text-[#087F83]' }
        ];
        var allColors = ['bg-gray-200', 'bg-red-400', 'bg-amber-400', 'bg-[#08BDB5]', 'bg-[#087F83]'];
        var allText = ['text-gray-400', 'text-red-500', 'text-amber-500', 'text-[#087F83]'];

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
            var s = score(pw.value);
            var lv = levels[s];
            bars.forEach(function (bar, i) {
                bar.classList.remove.apply(bar.classList, allColors);
                bar.classList.add(i < s ? lv.color : 'bg-gray-200');
            });
            label.classList.remove.apply(label.classList, allText);
            label.classList.add(lv.textColor);
            label.textContent = lv.text;
        }

        function updateMatch() {
            if (!pwc.value) { matchMsg.classList.add('hidden'); return; }
            var ok = pw.value === pwc.value;
            matchMsg.classList.remove('hidden', 'text-red-500', 'text-[#087F83]');
            matchMsg.classList.add(ok ? 'text-[#087F83]' : 'text-red-500');
            matchMsg.textContent = ok ? 'Password cocok ✓' : 'Password belum cocok';
        }

        pw.addEventListener('input', function () { updateStrength(); updateMatch(); });
        pwc.addEventListener('input', updateMatch);

        // Loading state saat submit
        document.getElementById('registerForm').addEventListener('submit', function () {
            var btn = document.getElementById('submitBtn');
            btn.disabled = true;
            document.getElementById('spinner').classList.remove('hidden');
            document.getElementById('btnText').textContent = 'Membuat akun...';
        });
    </script>

</body>

</html>
