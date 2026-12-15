<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Gradexia</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F8FAFA] flex items-center justify-center p-4 md:p-6 font-sans antialiased text-gray-800">

    {{-- Background decor --}}
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
        <div class="absolute -top-32 -left-32 w-[28rem] h-[28rem] bg-[#08BDB5]/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -right-32 w-[30rem] h-[30rem] bg-[#087F83]/10 rounded-full blur-3xl"></div>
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
                    <span class="hidden sm:inline">Belum punya akun?</span>
                    <a href="{{ route('register') }}" class="px-4 py-2 border border-gray-200 rounded-xl font-semibold text-gray-700 hover:border-[#08BDB5] hover:text-[#087F83] hover:bg-[#08BDB5]/5 transition">
                        Daftar
                    </a>
                </div>
            </div>

            {{-- Form --}}
            <div class="w-full max-w-sm mx-auto my-10">

                <div class="mb-8">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#08BDB5]/10 text-[#087F83] text-[11px] font-semibold tracking-wide uppercase mb-4">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#08BDB5]"></span>
                        Login
                    </span>
                    <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">
                        Selamat datang kembali 👋
                    </h2>
                    <p class="text-sm text-gray-500 mt-2 leading-relaxed">
                        Masuk ke akun kamu untuk lanjut belanja dan jualan di kampus.
                    </p>
                </div>

                @if (session('status'))
                    <div class="flex items-start gap-2.5 bg-green-50 border border-green-200 text-green-700 p-3.5 rounded-xl mb-5 text-xs sm:text-sm">
                        <svg class="w-4 h-4 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                {{-- Google --}}
                <a href="{{ route('google.redirect') }}" class="w-full flex items-center justify-center gap-2.5 bg-white border border-gray-200 hover:border-gray-300 hover:bg-gray-50 text-gray-700 font-medium text-sm py-3 px-4 rounded-xl transition shadow-sm hover:shadow">
                    <svg class="w-4 h-4" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z"/>
                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24z"/>
                        <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14z"/>
                        <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96z"/>
                    </svg>
                    <span>Lanjutkan dengan Google</span>
                </a>

                <div class="relative flex py-6 items-center">
                    <div class="flex-grow border-t border-gray-200"></div>
                    <span class="flex-shrink mx-3 text-[11px] font-semibold uppercase tracking-wider text-gray-400">atau dengan email</span>
                    <div class="flex-grow border-t border-gray-200"></div>
                </div>

                <form action="{{ route('login.store') }}" method="POST" id="loginForm" class="space-y-4">
                    @csrf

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
                                autofocus
                                autocomplete="email"
                                class="w-full bg-[#F8FAFA] border @error('email') border-red-300 @else border-gray-200 @enderror rounded-xl pl-11 pr-4 py-3 text-sm placeholder:text-gray-400 focus:bg-white focus:outline-none focus:border-[#08BDB5] focus:ring-4 focus:ring-[#08BDB5]/15 transition"
                                placeholder="mahasiswa@kampus.ac.id">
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
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="passwordInput" class="block text-xs font-semibold text-gray-700">
                                Password <span class="text-[#08BDB5]">*</span>
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-xs font-medium text-[#087F83] hover:text-[#08BDB5] transition">
                                    Lupa password?
                                </a>
                            @endif
                        </div>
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
                                autocomplete="current-password"
                                class="w-full bg-[#F8FAFA] border @error('password') border-red-300 @else border-gray-200 @enderror rounded-xl pl-11 pr-11 py-3 text-sm placeholder:text-gray-400 focus:bg-white focus:outline-none focus:border-[#08BDB5] focus:ring-4 focus:ring-[#08BDB5]/15 transition"
                                placeholder="Masukkan password">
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
                        @error('password')
                            <p class="flex items-center gap-1 text-red-500 text-xs mt-1.5">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10A8 8 0 112 10a8 8 0 0116 0zm-8-4a1 1 0 00-1 1v3a1 1 0 002 0V7a1 1 0 00-1-1zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/></svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Remember --}}
                    <div class="flex items-center">
                        <label class="flex items-center gap-2 text-xs text-gray-600 cursor-pointer select-none">
                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                                class="w-4 h-4 rounded border-gray-300 text-[#08BDB5] focus:ring-[#08BDB5]">
                            <span>Ingat saya di perangkat ini</span>
                        </label>
                    </div>

                    {{-- Submit --}}
                    <button
                        type="submit"
                        id="submitBtn"
                        class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-[#08BDB5] to-[#087F83] hover:from-[#087F83] hover:to-[#087F83] text-white font-semibold text-sm py-3.5 rounded-xl transition-all shadow-lg shadow-[#08BDB5]/25 hover:shadow-[#087F83]/30 hover:-translate-y-0.5 active:translate-y-0 disabled:opacity-70 disabled:cursor-not-allowed disabled:hover:translate-y-0 cursor-pointer">
                        <svg id="spinner" class="hidden w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                        </svg>
                        <span id="btnText">Login</span>
                    </button>
                </form>

                <p class="text-center text-xs text-gray-500 mt-6 lg:hidden">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-semibold text-[#087F83] hover:text-[#08BDB5]">Daftar sekarang</a>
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
                <div class="absolute -top-20 -left-20 w-72 h-72 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-[#08BDB5]/40 rounded-full blur-3xl pointer-events-none"></div>

                {{-- Headline --}}
                <div class="relative z-10">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/20 backdrop-blur text-xs font-medium mb-6">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#7CF2EC] animate-pulse"></span>
                        Marketplace khusus mahasiswa
                    </span>
                    <h1 class="text-4xl font-extrabold leading-tight tracking-tight max-w-md">
                        Jual beli kebutuhan kuliah jadi <span class="text-[#7CF2EC]">lebih mudah.</span>
                    </h1>
                    <p class="text-white/75 text-sm mt-4 max-w-sm leading-relaxed">
                        Temukan buku, alat tulis, elektronik, dan barang preloved dari sesama mahasiswa di kampusmu.
                    </p>
                </div>

                {{-- Floating cards --}}
                <div class="relative z-10 my-8 h-56">
                    <div class="absolute left-0 top-2 w-64 bg-white/10 border border-white/20 backdrop-blur-md rounded-2xl p-4 shadow-xl -rotate-3">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-xl bg-white/20 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold">Buku Kalkulus Jilid 2</p>
                                <p class="text-xs text-white/70">Kondisi 90% &bull; Rp 45.000</p>
                            </div>
                        </div>
                    </div>

                    <div class="absolute right-0 top-20 w-64 bg-white/15 border border-white/25 backdrop-blur-md rounded-2xl p-4 shadow-xl rotate-3">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-xl bg-white/20 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold">Monitor 24&quot; Bekas</p>
                                <p class="text-xs text-white/70">COD di kampus &bull; Rp 650.000</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Bottom info --}}
                <div class="relative z-10 grid grid-cols-2 gap-6 pt-6 border-t border-white/15 text-xs">
                    <div>
                        <h3 class="font-semibold text-white text-sm mb-1">Akses Komunitas</h3>
                        <p class="text-white/75 leading-relaxed">
                            Belum punya akun? <a href="{{ route('register') }}" class="underline underline-offset-2 font-medium text-white hover:text-[#7CF2EC] transition">Daftar sekarang</a> pakai akun mahasiswa kamu.
                        </p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-white text-sm mb-1">Butuh Bantuan?</h3>
                        <p class="text-white/75 leading-relaxed">
                            Hubungi <span class="font-medium text-white">support@gradexia.id</span> jika ada kendala login.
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

        // Loading state saat submit
        document.getElementById('loginForm').addEventListener('submit', function () {
            var btn = document.getElementById('submitBtn');
            btn.disabled = true;
            document.getElementById('spinner').classList.remove('hidden');
            document.getElementById('btnText').textContent = 'Memproses...';
        });
    </script>

</body>

</html>
