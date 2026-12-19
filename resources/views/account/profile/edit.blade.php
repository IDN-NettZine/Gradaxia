@extends('layouts.settings')

@section('title', 'Pengaturan Akun')

@section('settings-content')

    @php
        // ---------- DATA (logika asli dipertahankan) ----------
        $user = auth()->user();
        $userName = $user->name;
        $userInitial = strtoupper(mb_substr($userName, 0, 1));
        $avatarUrl = $profile?->avatar_path
            ? asset('storage/' . $profile->avatar_path)
            : null;

        // ---------- COVER ----------
        // Pakai public/img/settings-cover.png kalau ada, kalau tidak pakai foto Unsplash.
        $coverImg = file_exists(public_path('img/settings-cover.png'))
            ? asset('img/settings-cover.png')
            : 'https://unsplash.com/photos/Dg8WzlOE1as/download?force=true&w=1600';

        // ---------- HELPER TAMPILAN ----------
        $errSvg = '<svg class="h-3.5 w-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10A8 8 0 112 10a8 8 0 0116 0zm-8-4a1 1 0 00-1 1v3a1 1 0 002 0V7a1 1 0 00-1-1zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" /></svg>';

        $wrap = fn(string $n) => 'group relative rounded-2xl border px-4 pb-2.5 pt-2.5 transition-all focus-within:border-[#08BDB5] focus-within:bg-white focus-within:ring-4 focus-within:ring-[#08BDB5]/15 '
            . ($errors->has($n) ? 'border-red-300 bg-red-50/40' : 'border-[#E2EAEA] bg-[#EFF4F5]/75');

        $lbl = fn(string $n) => 'block text-[11px] font-semibold leading-tight transition-colors group-focus-within:text-[#087F83] '
            . ($errors->has($n) ? 'text-red-500' : 'text-[#89999C]');

        $ico = 'pointer-events-none absolute inset-y-0 right-4 flex items-center text-[#89999C] transition-colors group-focus-within:text-[#08BDB5]';

        // Cincin progress
        $ringCircumference = 2 * M_PI * 44; // r = 44
        $ringTarget = round($ringCircumference * (1 - max(0, min(100, (float) $profileProgress)) / 100), 2);
        $ringFull = round($ringCircumference, 2);
    @endphp

        <style>
            /* Jaga tampilan autofill browser tetap menyatu dengan input inset-label */
            .gradexia-inset-input:-webkit-autofill,
            .gradexia-inset-input:-webkit-autofill:hover,
            .gradexia-inset-input:-webkit-autofill:focus {
                -webkit-text-fill-color: #182B30;
                transition: background-color 9999s ease-in-out 0s;
                box-shadow: 0 0 0 1000px transparent inset;
            }

            [data-parallax] { will-change: transform; }

            /* Scroll reveal (aktif kalau JS jalan) */
            .gx-js .gx-reveal {
                opacity: 0;
                transform: translate3d(0, 26px, 0);
                transition: opacity .7s cubic-bezier(.2, .7, .2, 1), transform .7s cubic-bezier(.2, .7, .2, 1);
            }
            .gx-js .gx-reveal.is-in { opacity: 1; transform: none; }

            /* Cincin progress */
            .gx-ring { stroke-dashoffset: var(--target); transition: stroke-dashoffset 1.3s cubic-bezier(.2, .7, .2, 1) .2s; }
            .gx-js .gx-ring:not(.is-in) { stroke-dashoffset: var(--full); }

            @keyframes gx-float {
                0%, 100% { transform: translateY(0); }
                50% { transform: translateY(-10px); }
            }
            .gx-float { animation: gx-float 7s ease-in-out infinite; }

            @keyframes gx-shine {
                0% { background-position: 0% 50%; }
                100% { background-position: 200% 50%; }
            }
            .gx-shine-text {
                background: linear-gradient(90deg, #C2FBF8, #FFFFFF, #7CF2EC, #C2FBF8);
                background-size: 200% auto;
                -webkit-background-clip: text;
                background-clip: text;
                color: transparent;
                animation: gx-shine 6s linear infinite;
            }

            @media (prefers-reduced-motion: reduce) {
                .gx-js .gx-reveal { opacity: 1; transform: none; transition: none; }
                .gx-ring { transition: none; }
                .gx-float, .gx-shine-text { animation: none; }
            }
        </style>
        <script>document.documentElement.classList.add('gx-js');</script>

        {{-- ============================================================== --}}
        {{-- COVER PARALLAX                                                  --}}
        {{-- ============================================================== --}}
        <section data-parallax-host
            class="gx-reveal relative isolate mb-6 overflow-hidden rounded-[2rem]"
            style="background: linear-gradient(135deg, #044B4E 0%, #076A6E 40%, #087F83 70%, #16A7A3 100%);">

            <img data-parallax="0.18" data-scale="1.3" src="{{ $coverImg }}" alt="" aria-hidden="true"
                referrerpolicy="no-referrer"
                class="pointer-events-none absolute inset-0 -z-10 h-full w-full object-cover opacity-[0.22] mix-blend-luminosity"
                onerror="this.style.display='none'">

            <div class="pointer-events-none absolute inset-0 -z-10"
                style="background: linear-gradient(100deg, rgba(4,75,78,.9) 0%, rgba(7,106,110,.65) 55%, rgba(8,189,181,.2) 100%);">
            </div>
            <div class="pointer-events-none absolute inset-0 -z-10 opacity-[0.08]"
                style="background-image: radial-gradient(circle at 1px 1px, #FFFFFF 1px, transparent 0); background-size: 24px 24px;">
            </div>

            <div data-parallax="-0.25"
                class="pointer-events-none absolute -left-16 -top-20 -z-10 h-64 w-64 rounded-full bg-[#08BDB5]/35 blur-3xl"></div>
            <div data-parallax="0.3"
                class="pointer-events-none absolute -bottom-24 right-1/4 -z-10 h-72 w-72 rounded-full bg-[#C2FBF8]/25 blur-3xl"></div>

            <div class="relative flex flex-col gap-6 px-6 py-8 sm:px-10 sm:py-10 md:flex-row md:items-center md:justify-between">

                <div class="flex items-center gap-5">

                    {{-- Avatar ringkasan (id dipertahankan untuk script preview) --}}
                    <div class="gx-float relative shrink-0">
                        <div
                            class="h-20 w-20 overflow-hidden rounded-full border-4 border-white/40 bg-[#E8F8F6] shadow-xl shadow-[#022b2d]/30 sm:h-24 sm:w-24">
                            <img id="summary-avatar-preview" src="{{ $avatarUrl ?? '' }}" alt="Foto {{ $userName }}"
                                class="{{ $avatarUrl ? '' : 'hidden' }} h-full w-full object-cover"
                                onerror="this.classList.add('hidden'); const sph = document.getElementById('summary-avatar-placeholder'); sph.classList.remove('hidden'); sph.classList.add('flex');">

                            <div id="summary-avatar-placeholder"
                                class="{{ $avatarUrl ? 'hidden' : 'flex' }} h-full w-full items-center justify-center bg-gradient-to-br from-[#08BDB5] to-[#087F83] font-heading text-3xl font-bold leading-none text-white">
                                {{ $userInitial }}
                            </div>
                        </div>
                        <span class="absolute bottom-1 right-1 h-4 w-4 rounded-full border-2 border-white bg-[#7CF2EC]"></span>
                    </div>

                    <div class="min-w-0">
                        <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#C2FBF8]">Pengaturan Akun</span>
                        <h2 class="font-heading mt-1 truncate text-2xl font-extrabold leading-tight text-white sm:text-3xl">
                            {{ $userName }}
                        </h2>
                        <div class="mt-2 flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center rounded-full border border-white/25 bg-white/10 px-3 py-1 text-xs font-semibold text-white backdrop-blur-md">
                                Mahasiswa Gradexia
                            </span>
                            @if (filled($profile?->student_number))
                                <span class="inline-flex items-center rounded-full border border-white/25 bg-white/10 px-3 py-1 text-xs font-semibold text-white backdrop-blur-md">
                                    NIM {{ $profile->student_number }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-3 rounded-2xl border border-white/25 bg-white/10 px-5 py-3.5 backdrop-blur-md">
                    <div>
                        <span class="block font-heading text-2xl font-extrabold leading-none text-white" data-count="{{ (int) $profileProgress }}" data-suffix="%">{{ $profileProgress }}%</span>
                        <span class="mt-1 block text-[11px] font-medium text-white/75">Profil lengkap</span>
                    </div>
                </div>

            </div>
        </section>

        {{-- Alert Sukses --}}
        @if (session('success'))
            <div
                class="gx-reveal mb-6 flex items-center gap-3 rounded-2xl border border-[#C6EAE4] bg-[#E8F8F6] px-4 py-3.5 text-sm font-medium text-[#087F83]">
                <div
                    class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#08BDB5]/15 text-[#087F83]">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 6 9 17l-5-5" />
                    </svg>
                </div>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- Alert Error Global --}}
        @if ($errors->any())
            <div class="gx-reveal mb-6 rounded-2xl border border-red-200 bg-red-50/90 p-4 text-sm text-red-700">
                <div class="flex items-start gap-3">
                    <div
                        class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" x2="12" y1="8" y2="12" />
                            <line x1="12" x2="12.01" y1="16" y2="16" />
                        </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <span class="block font-bold leading-snug text-red-800">
                            Ada data yang perlu diperbaiki:
                        </span>
                        <ul class="mt-1.5 list-inside list-disc space-y-1 text-xs leading-relaxed text-red-700 sm:text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-12">

            {{-- ============================================================== --}}
            {{-- FORM UTAMA                                                      --}}
            {{-- ============================================================== --}}
            <div class="min-w-0 xl:col-span-8">

                <form action="{{ route('account.profile.update') }}" method="POST" enctype="multipart/form-data"
                    id="profileForm" class="space-y-6">
                    @csrf
                    @method('PUT')

                    {{-- ---------- 1. Foto Profil ---------- --}}
                    <div class="gx-reveal rounded-[1.75rem] border border-[#E7ECEC] bg-white p-6 sm:p-8">

                        <div class="mb-6 flex items-center gap-3.5">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#08BDB5] to-[#087F83] text-sm font-extrabold text-white shadow-md shadow-[#08BDB5]/25">1</span>
                            <div>
                                <h2 class="font-heading text-lg font-extrabold tracking-tight text-[#182B30]">
                                    Foto Profil<span class="text-[#08BDB5]">.</span>
                                </h2>
                                <span class="block text-sm text-[#6B7D82]">Tampil sebagai identitas visual akunmu.</span>
                            </div>
                        </div>

                        <div
                            class="flex flex-col gap-5 rounded-2xl border border-[#E7ECEC] bg-gradient-to-br from-[#F8FAFA] to-[#F1F8F7] p-5 sm:flex-row sm:items-center">

                            {{-- Avatar Preview (klik untuk ganti) --}}
                            <label for="avatar" class="group/avatar relative shrink-0 cursor-pointer self-start sm:self-center">
                                <div
                                    class="h-28 w-28 overflow-hidden rounded-full border-4 border-white bg-[#E8F8F6] shadow-lg shadow-[#182B30]/10 ring-2 ring-[#08BDB5]/20 transition-all duration-300 group-hover/avatar:ring-[#08BDB5]/60">
                                    <img id="avatar-preview" src="{{ $avatarUrl ?? '' }}" alt="Foto profil"
                                        class="{{ $avatarUrl ? '' : 'hidden' }} h-full w-full object-cover transition duration-500 group-hover/avatar:scale-110"
                                        onerror="this.classList.add('hidden'); const ph = document.getElementById('avatar-placeholder'); ph.classList.remove('hidden'); ph.classList.add('flex');">

                                    <div id="avatar-placeholder"
                                        class="{{ $avatarUrl ? 'hidden' : 'flex' }} h-full w-full items-center justify-center bg-gradient-to-br from-[#08BDB5] to-[#087F83] font-heading text-4xl font-bold leading-none text-white">
                                        {{ $userInitial }}
                                    </div>
                                </div>

                                <span class="absolute bottom-0.5 right-0.5 flex h-9 w-9 items-center justify-center rounded-full border-4 border-white bg-gradient-to-br from-[#08BDB5] to-[#087F83] text-white shadow-md transition-transform duration-300 group-hover/avatar:scale-110">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z" />
                                        <circle cx="12" cy="13" r="3" />
                                    </svg>
                                </span>
                            </label>

                            {{-- Upload Controls --}}
                            <div class="min-w-0 flex-1">
                                <span class="block text-sm font-bold text-[#182B30]">
                                    Gunakan foto terbaikmu
                                </span>

                                <span class="mt-1 block text-xs leading-relaxed text-[#6B7D82] sm:text-sm">
                                    Foto ini akan digunakan sebagai identitas visual akun Gradexia kamu.
                                </span>

                                <div class="mt-4 flex flex-wrap items-center gap-3">
                                    <label for="avatar"
                                        class="inline-flex cursor-pointer items-center gap-2 rounded-full bg-gradient-to-r from-[#08BDB5] to-[#087F83] px-5 py-2.5 text-xs font-bold text-white shadow-md shadow-[#08BDB5]/25 transition hover:-translate-y-0.5 hover:from-[#087F83] hover:to-[#044B4E]">
                                        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                            <polyline points="17 8 12 3 7 8" />
                                            <line x1="12" x2="12" y1="3" y2="15" />
                                        </svg>
                                        <span>Pilih Foto</span>
                                    </label>

                                    <span id="avatar-filename"
                                        class="max-w-[220px] truncate text-xs font-medium text-[#6B7D82]">
                                        Belum ada foto baru dipilih
                                    </span>
                                </div>

                                <span class="mt-2.5 block text-[11px] font-medium text-[#89999C]">
                                    JPG, JPEG, PNG, WEBP &bull; Maksimal 2 MB
                                </span>

                                <input type="file" id="avatar" name="avatar"
                                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="hidden">

                                <span id="avatar-client-error"
                                    class="mt-2 hidden items-center gap-1.5 text-xs font-medium text-red-500"></span>

                                @error('avatar')
                                    <div class="mt-2 flex items-center gap-1.5 text-xs font-medium text-red-500">
                                        {!! $errSvg !!}
                                        <span>{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>

                        </div>
                    </div>

                    {{-- ---------- 2. Data Akademik ---------- --}}
                    <div class="gx-reveal rounded-[1.75rem] border border-[#E7ECEC] bg-white p-6 sm:p-8">

                        <div class="mb-6 flex items-center gap-3.5">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#08BDB5] to-[#087F83] text-sm font-extrabold text-white shadow-md shadow-[#08BDB5]/25">2</span>
                            <div>
                                <h2 class="font-heading text-lg font-extrabold tracking-tight text-[#182B30]">
                                    Informasi Mahasiswa<span class="text-[#08BDB5]">.</span>
                                </h2>
                                <span class="block text-sm text-[#6B7D82]">
                                    Pastikan informasi yang kamu masukkan benar dan sesuai data kampus.
                                </span>
                            </div>
                        </div>

                        <div class="space-y-5">

                            {{-- Nama Lengkap (Disabled / Read-only) --}}
                            <div>
                                <div
                                    class="relative cursor-not-allowed rounded-2xl border border-dashed border-[#D7E2E2] bg-[#F4F7F7]/80 px-4 pb-2.5 pt-2.5">
                                    <span class="block text-[11px] font-semibold leading-tight text-[#89999C]">
                                        Nama Lengkap
                                    </span>
                                    <input type="text" value="{{ $userName }}" disabled
                                        class="mt-0.5 w-full cursor-not-allowed bg-transparent pr-9 text-sm font-medium text-[#6B7D82] outline-none">
                                    <div
                                        class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-[#9AA8AB]">
                                        <svg class="h-[17px] w-[17px]" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                                            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                        </svg>
                                    </div>
                                </div>
                                <span class="mt-1.5 block pl-1 text-[11px] font-medium text-[#89999C]">
                                    Nama berasal dari informasi akun dan tidak dapat diubah di sini.
                                </span>
                            </div>

                            {{-- NIM --}}
                            <div>
                                <div class="{{ $wrap('student_number') }}">
                                    <label for="student_number" class="{{ $lbl('student_number') }} cursor-text">
                                        Nomor Induk Mahasiswa (NIM) <span class="text-[#08BDB5]">*</span>
                                    </label>
                                    <input id="student_number" type="text" name="student_number"
                                        value="{{ old('student_number', $profile?->student_number) }}" required
                                        placeholder="Masukkan NIM kamu"
                                        class="gradexia-inset-input mt-0.5 w-full bg-transparent pr-9 text-sm font-medium text-[#182B30] placeholder:font-normal placeholder:text-[#9AA8AB] outline-none">
                                    <div class="{{ $ico }}">
                                        <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <rect width="18" height="14" x="3" y="5" rx="2" />
                                            <path d="M7 15h4" />
                                            <path d="M15 15h2" />
                                            <path d="M7 11h10" />
                                        </svg>
                                    </div>
                                </div>

                                @error('student_number')
                                    <div class="mt-1.5 flex items-center gap-1.5 pl-1 text-xs font-medium text-red-500">
                                        {!! $errSvg !!}
                                        <span>{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>

                            {{-- Program Studi --}}
                            <div>
                                <div class="{{ $wrap('study_program_id') }}">
                                    <label for="study_program_id" class="{{ $lbl('study_program_id') }} cursor-pointer">
                                        Program Studi <span class="text-[#08BDB5]">*</span>
                                    </label>
                                    <select id="study_program_id" name="study_program_id" required
                                        class="mt-0.5 w-full cursor-pointer appearance-none bg-transparent pr-9 text-sm font-medium text-[#182B30] outline-none">
                                        <option value="">Pilih Program Studi</option>

                                        @foreach ($studyPrograms->groupBy('department.name') as $departmentName => $programs)
                                            <optgroup label="{{ $departmentName }}">
                                                @foreach ($programs as $program)
                                                    <option value="{{ $program->id }}"
                                                        @selected(old('study_program_id', $profile?->study_program_id) == $program->id)>
                                                        {{ $program->name }}
                                                        @if ($program->degree)
                                                            ({{ $program->degree }})
                                                        @endif
                                                    </option>
                                                @endforeach
                                            </optgroup>
                                        @endforeach
                                    </select>
                                    <div class="{{ $ico }}">
                                        <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="m6 9 6 6 6-6" />
                                        </svg>
                                    </div>
                                </div>

                                @error('study_program_id')
                                    <div class="mt-1.5 flex items-center gap-1.5 pl-1 text-xs font-medium text-red-500">
                                        {!! $errSvg !!}
                                        <span>{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>

                        </div>
                    </div>

                    {{-- ---------- 3. Kontak & Angkatan ---------- --}}
                    <div class="gx-reveal rounded-[1.75rem] border border-[#E7ECEC] bg-white p-6 sm:p-8">

                        <div class="mb-6 flex items-center gap-3.5">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#08BDB5] to-[#087F83] text-sm font-extrabold text-white shadow-md shadow-[#08BDB5]/25">3</span>
                            <div>
                                <h2 class="font-heading text-lg font-extrabold tracking-tight text-[#182B30]">
                                    Kontak &amp; Angkatan<span class="text-[#08BDB5]">.</span>
                                </h2>
                                <span class="block text-sm text-[#6B7D82]">Supaya penjual dan pembeli mudah menghubungimu.</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                            {{-- Nomor Telepon --}}
                            <div>
                                <div class="{{ $wrap('phone') }}">
                                    <label for="phone" class="{{ $lbl('phone') }} cursor-text">
                                        Nomor Telepon
                                    </label>
                                    <input id="phone" type="tel" name="phone"
                                        value="{{ old('phone', $profile?->phone) }}"
                                        placeholder="Contoh: 08xxxxxxxxxx"
                                        class="gradexia-inset-input mt-0.5 w-full bg-transparent pr-9 text-sm font-medium text-[#182B30] placeholder:font-normal placeholder:text-[#9AA8AB] outline-none">
                                    <div class="{{ $ico }}">
                                        <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path
                                                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                                        </svg>
                                    </div>
                                </div>

                                <span class="mt-1.5 block pl-1 text-[11px] font-medium text-[#89999C]">
                                    Gunakan nomor telepon yang masih aktif.
                                </span>

                                @error('phone')
                                    <div class="mt-1 flex items-center gap-1.5 pl-1 text-xs font-medium text-red-500">
                                        {!! $errSvg !!}
                                        <span>{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>

                            {{-- Tahun Masuk --}}
                            <div>
                                <div class="{{ $wrap('enrollment_year') }}">
                                    <label for="enrollment_year" class="{{ $lbl('enrollment_year') }} cursor-text">
                                        Tahun Masuk
                                    </label>
                                    <input id="enrollment_year" type="number" name="enrollment_year"
                                        value="{{ old('enrollment_year', $profile?->enrollment_year) }}"
                                        placeholder="Contoh: 2026"
                                        class="gradexia-inset-input mt-0.5 w-full bg-transparent pr-9 text-sm font-medium text-[#182B30] placeholder:font-normal placeholder:text-[#9AA8AB] outline-none">
                                    <div class="{{ $ico }}">
                                        <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <rect width="18" height="18" x="3" y="4" rx="2" ry="2" />
                                            <line x1="16" x2="16" y1="2" y2="6" />
                                            <line x1="8" x2="8" y1="2" y2="6" />
                                            <line x1="3" x2="21" y1="10" y2="10" />
                                        </svg>
                                    </div>
                                </div>

                                @error('enrollment_year')
                                    <div class="mt-1.5 flex items-center gap-1.5 pl-1 text-xs font-medium text-red-500">
                                        {!! $errSvg !!}
                                        <span>{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>

                        </div>

                        {{-- Actions --}}
                        <div
                            class="mt-8 flex flex-col-reverse gap-3 border-t border-[#F0F4F4] pt-6 sm:flex-row sm:justify-end">

                            <a href="{{ route('account.dashboard') }}"
                                class="inline-flex items-center justify-center rounded-full border border-[#E2EAEA] bg-white px-6 py-3 text-sm font-semibold text-[#52666A] transition hover:border-[#08BDB5]/50 hover:bg-[#F8FAFA] hover:text-[#087F83]">
                                Kembali
                            </a>

                            <button type="submit" id="submitBtn"
                                class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#08BDB5] to-[#087F83] px-7 py-3 text-sm font-bold text-white shadow-lg shadow-[#08BDB5]/25 transition-all hover:-translate-y-0.5 hover:from-[#087F83] hover:to-[#044B4E] hover:shadow-[#087F83]/30 active:translate-y-0 disabled:cursor-not-allowed disabled:opacity-70 disabled:hover:translate-y-0">
                                <svg id="spinner" class="hidden h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                        stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                </svg>
                                <span id="btnText">Simpan Perubahan</span>
                            </button>

                        </div>
                    </div>

                </form>
            </div>

            {{-- ============================================================== --}}
            {{-- SIDEBAR                                                         --}}
            {{-- ============================================================== --}}
            <div class="min-w-0 space-y-6 xl:sticky xl:top-24 xl:col-span-4">

                {{-- Kelengkapan Profil (cincin progress) --}}
                <div class="gx-reveal rounded-[1.75rem] border border-[#E7ECEC] bg-white p-6" style="transition-delay: 100ms">

                    <div class="flex items-center justify-between gap-2">
                        <span class="text-sm font-bold text-[#182B30]">
                            Kelengkapan Profil
                        </span>
                        <span
                            class="inline-flex items-center rounded-full border border-[#C6EAE4] bg-[#E8F8F6] px-2.5 py-0.5 text-xs font-extrabold text-[#087F83]">
                            {{ $profileProgress }}%
                        </span>
                    </div>

                    <div class="mt-5 flex items-center gap-5">
                        <div class="relative h-28 w-28 shrink-0">
                            <svg class="h-full w-full -rotate-90" viewBox="0 0 100 100">
                                <defs>
                                    <linearGradient id="gxRingGrad" x1="0" y1="0" x2="1" y2="1">
                                        <stop offset="0%" stop-color="#08BDB5" />
                                        <stop offset="100%" stop-color="#087F83" />
                                    </linearGradient>
                                </defs>
                                <circle cx="50" cy="50" r="44" fill="none" stroke="#EFF4F5" stroke-width="9" />
                                <circle id="gx-ring" class="gx-ring" cx="50" cy="50" r="44" fill="none"
                                    stroke="url(#gxRingGrad)" stroke-width="9" stroke-linecap="round"
                                    stroke-dasharray="{{ $ringFull }}"
                                    style="--full: {{ $ringFull }}; --target: {{ $ringTarget }};" />
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center">
                                <span class="font-heading text-2xl font-extrabold leading-none text-[#182B30]">{{ $profileProgress }}<span class="text-sm text-[#08BDB5]">%</span></span>
                            </div>
                        </div>

                        <div class="min-w-0">
                            <span class="block text-sm font-bold leading-snug text-[#182B30]">
                                {{ $completedFields }} dari 4
                            </span>
                            <span class="mt-1 block text-xs leading-relaxed text-[#6B7D82]">
                                informasi profil sudah dilengkapi.
                            </span>
                        </div>
                    </div>

                </div>

                {{-- Info card --}}
                <div data-parallax-host
                    class="gx-reveal relative isolate overflow-hidden rounded-[1.75rem] border border-[#E7ECEC] bg-white p-6"
                    style="transition-delay: 180ms">
                    <div data-parallax="-0.3"
                        class="pointer-events-none absolute -right-10 -top-10 -z-10 h-32 w-32 rounded-full bg-[#08BDB5]/15 blur-2xl">
                    </div>
                    <div data-parallax="0.25"
                        class="pointer-events-none absolute -bottom-12 -left-10 -z-10 h-28 w-28 rounded-full bg-[#087F83]/10 blur-2xl">
                    </div>

                    <div class="relative z-10">
                        <div
                            class="flex h-11 w-11 items-center justify-center rounded-2xl border border-[#C6EAE4] bg-[#E8F8F6] text-[#087F83]">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10" />
                                <line x1="12" x2="12" y1="16" y2="12" />
                                <line x1="12" x2="12.01" y1="8" y2="8" />
                            </svg>
                        </div>

                        <h3 class="mt-4 font-heading text-base font-bold text-[#182B30]">
                            Mengapa profil perlu dilengkapi?
                        </h3>

                        <span class="mt-2 block text-sm leading-relaxed text-[#6B7D82]">
                            Informasi akademik membantu Gradexia mengenali identitas mahasiswa dan mendukung aktivitas
                            marketplace di lingkungan kampus.
                        </span>
                    </div>
                </div>

            </div>

        </div>

        {{-- Avatar Preview, Submit Loading, Parallax & Reveal Script --}}
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const avatarInput = document.getElementById('avatar');
                const avatarPreview = document.getElementById('avatar-preview');
                const avatarPlaceholder = document.getElementById('avatar-placeholder');
                const summaryPreview = document.getElementById('summary-avatar-preview');
                const summaryPlaceholder = document.getElementById('summary-avatar-placeholder');
                const avatarFilename = document.getElementById('avatar-filename');
                const avatarClientError = document.getElementById('avatar-client-error');

                let previewUrl = null;

                function showClientError(msg) {
                    if (!avatarClientError) return;
                    avatarClientError.textContent = msg;
                    avatarClientError.classList.remove('hidden');
                    avatarClientError.classList.add('flex');
                }

                function hideClientError() {
                    if (!avatarClientError) return;
                    avatarClientError.textContent = '';
                    avatarClientError.classList.add('hidden');
                    avatarClientError.classList.remove('flex');
                }

                if (avatarInput) {
                    avatarInput.addEventListener('change', function() {
                        const file = this.files[0];

                        if (!file) return;

                        const allowedTypes = [
                            'image/jpeg',
                            'image/png',
                            'image/webp'
                        ];

                        if (!allowedTypes.includes(file.type)) {
                            showClientError('Format foto harus JPG, JPEG, PNG, atau WEBP.');
                            this.value = '';
                            return;
                        }

                        if (file.size > 2 * 1024 * 1024) {
                            showClientError('Ukuran foto maksimal 2 MB.');
                            this.value = '';
                            return;
                        }

                        hideClientError();

                        if (previewUrl) {
                            URL.revokeObjectURL(previewUrl);
                        }

                        previewUrl = URL.createObjectURL(file);

                        if (avatarPreview) {
                            avatarPreview.src = previewUrl;
                            avatarPreview.classList.remove('hidden');
                        }
                        if (avatarPlaceholder) {
                            avatarPlaceholder.classList.add('hidden');
                            avatarPlaceholder.classList.remove('flex');
                        }

                        if (summaryPreview) {
                            summaryPreview.src = previewUrl;
                            summaryPreview.classList.remove('hidden');
                        }
                        if (summaryPlaceholder) {
                            summaryPlaceholder.classList.add('hidden');
                            summaryPlaceholder.classList.remove('flex');
                        }

                        if (avatarFilename) {
                            avatarFilename.textContent = file.name;
                        }
                    });
                }

                // Loading state saat submit
                const profileForm = document.getElementById('profileForm');
                if (profileForm) {
                    profileForm.addEventListener('submit', function() {
                        const btn = document.getElementById('submitBtn');
                        if (btn) btn.disabled = true;
                        document.getElementById('spinner')?.classList.remove('hidden');
                        const btnText = document.getElementById('btnText');
                        if (btnText) btnText.textContent = 'Menyimpan...';
                    });
                }

                /* ---------- Parallax on scroll ---------- */
                const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                const layers = Array.from(document.querySelectorAll('[data-parallax]'));
                let ticking = false;

                function updateParallax() {
                    const vh = window.innerHeight;

                    layers.forEach(function(el) {
                        const host = el.closest('[data-parallax-host]') || el.parentElement;
                        const rect = host.getBoundingClientRect();

                        if (rect.bottom < -250 || rect.top > vh + 250) return;

                        const speed = parseFloat(el.dataset.parallax) || 0.1;
                        const scale = parseFloat(el.dataset.scale) || 1;
                        const offset = rect.top + rect.height / 2 - vh / 2;

                        let shift = -offset * speed;

                        if (scale > 1) {
                            const maxShift = (rect.height * (scale - 1)) / 2;
                            shift = Math.max(-maxShift, Math.min(maxShift, shift));
                        }

                        el.style.transform = `translate3d(0, ${shift.toFixed(1)}px, 0)` + (scale > 1 ? ` scale(${scale})` : '');
                    });

                    ticking = false;
                }

                function requestTick() {
                    if (!ticking) {
                        ticking = true;
                        window.requestAnimationFrame(updateParallax);
                    }
                }

                if (!reduceMotion && layers.length) {
                    updateParallax();
                    window.addEventListener('scroll', requestTick, { passive: true });
                    window.addEventListener('resize', requestTick);
                } else {
                    layers.forEach(function(el) {
                        const scale = parseFloat(el.dataset.scale) || 1;
                        if (scale > 1) el.style.transform = `scale(${scale})`;
                    });
                }

                /* ---------- Scroll reveal + cincin progress ---------- */
                const ring = document.getElementById('gx-ring');
                const revealEls = document.querySelectorAll('.gx-reveal');

                if ('IntersectionObserver' in window && !reduceMotion) {
                    const io = new IntersectionObserver(function(entries) {
                        entries.forEach(function(entry) {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('is-in');
                                if (ring && entry.target.contains(ring)) ring.classList.add('is-in');
                                io.unobserve(entry.target);
                            }
                        });
                    }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });
                    revealEls.forEach(function(el) { io.observe(el); });
                } else {
                    revealEls.forEach(function(el) { el.classList.add('is-in'); });
                    if (ring) ring.classList.add('is-in');
                }

                /* ---------- Count-up persentase ---------- */
                const counters = document.querySelectorAll('[data-count]');
                if (!reduceMotion) {
                    counters.forEach(function(el) {
                        const target = parseInt(el.dataset.count, 10);
                        const suffix = el.dataset.suffix || '';
                        if (isNaN(target) || target <= 0) return;

                        const duration = 1200;
                        const start = performance.now();
                        function step(now) {
                            const p = Math.min((now - start) / duration, 1);
                            const eased = 1 - Math.pow(1 - p, 3);
                            el.textContent = Math.round(target * eased) + suffix;
                            if (p < 1) requestAnimationFrame(step);
                        }
                        requestAnimationFrame(step);
                    });
                }
            });
        </script>

@endsection