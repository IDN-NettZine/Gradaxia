@extends('layouts.settings')

@section('title', 'Pengaturan Akun')

@section('settings-content')

    @php
        // ---------- DATA (logika asli dipertahankan) ----------
        $status = $verification?->status ?? 'not_submitted';

        $statusConfig = [
            'not_submitted' => [
                'label' => 'Belum Diajukan',
                'badgeClass' => 'border-[#E2EAEA] bg-[#F4F7F7] text-[#6B7D82]',
                'dotClass' => 'bg-[#9AA8AB]',
                'description' => 'Kamu belum mengirim pengajuan verifikasi.',
            ],
            'pending' => [
                'label' => 'Menunggu Pemeriksaan',
                'badgeClass' => 'border-amber-200 bg-amber-50 text-amber-700',
                'dotClass' => 'bg-amber-500',
                'description' => 'Dokumen KTM sedang menunggu pemeriksaan administrator.',
            ],
            'approved' => [
                'label' => 'Disetujui',
                'badgeClass' => 'border-[#C6EAE4] bg-[#E8F8F6] text-[#087F83]',
                'dotClass' => 'bg-[#08BDB5]',
                'description' => 'Identitas mahasiswa kamu telah disetujui administrator.',
            ],
            'rejected' => [
                'label' => 'Ditolak',
                'badgeClass' => 'border-red-200 bg-red-50 text-red-700',
                'dotClass' => 'bg-red-500',
                'description' => 'Pengajuan ditolak. Perhatikan alasan penolakan sebelum mengirim ulang.',
            ],
        ];

        $currentStatus = $statusConfig[$status] ?? [
            'label' => 'Status Tidak Dikenal',
            'badgeClass' => 'border-[#E2EAEA] bg-[#F4F7F7] text-[#6B7D82]',
            'dotClass' => 'bg-[#9AA8AB]',
            'description' => 'Status verifikasi belum dapat ditentukan.',
        ];

        // ---------- TAHAPAN (diturunkan dari data yang ada) ----------
        $hasEmail = filled($verification?->campus_email);
        $hasKtm = filled($verification?->ktm_path);
        $emailVerified = filled($verification?->campus_email_verified_at);

        $steps = [
            [
                'title' => 'Data & KTM',
                'desc' => 'Isi email kampus dan unggah KTM.',
                'done' => $hasEmail && $hasKtm,
                'failed' => false,
            ],
            [
                'title' => 'Konfirmasi OTP',
                'desc' => 'Masukkan kode dari emailmu.',
                'done' => $emailVerified,
                'failed' => false,
            ],
            [
                'title' => 'Persetujuan Admin',
                'desc' => $status === 'rejected' ? 'Pengajuan ditolak.' : 'KTM diperiksa administrator.',
                'done' => $status === 'approved',
                'failed' => $status === 'rejected',
            ],
        ];

        $currentStep = count($steps);
        foreach ($steps as $i => $s) {
            if (!$s['done']) {
                $currentStep = $i;
                break;
            }
        }

        // ---------- COVER ----------
        $coverImg = file_exists(public_path('img/verification-cover.png'))
            ? asset('img/verification-cover.png')
            : (file_exists(public_path('img/settings-cover.png'))
                ? asset('img/settings-cover.png')
                : 'https://unsplash.com/photos/Dg8WzlOE1as/download?force=true&w=1600');

        // ---------- HELPER TAMPILAN ----------
        $errSvg = '<svg class="h-3.5 w-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10A8 8 0 112 10a8 8 0 0116 0zm-8-4a1 1 0 00-1 1v3a1 1 0 002 0V7a1 1 0 00-1-1zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" /></svg>';

        $wrap = fn(string $n) => 'group relative rounded-2xl border px-4 pb-2.5 pt-2.5 transition-all focus-within:border-[#08BDB5] focus-within:bg-white focus-within:ring-4 focus-within:ring-[#08BDB5]/15 '
            . ($errors->has($n) ? 'border-red-300 bg-red-50/40' : 'border-[#E2EAEA] bg-[#EFF4F5]/75');

        $lbl = fn(string $n) => 'block text-[11px] font-semibold leading-tight transition-colors group-focus-within:text-[#087F83] '
            . ($errors->has($n) ? 'text-red-500' : 'text-[#89999C]');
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

        [data-parallax] {
            will-change: transform;
        }

        .gx-js .gx-reveal {
            opacity: 0;
            transform: translate3d(0, 26px, 0);
            transition: opacity .7s cubic-bezier(.2, .7, .2, 1), transform .7s cubic-bezier(.2, .7, .2, 1);
        }

        .gx-js .gx-reveal.is-in {
            opacity: 1;
            transform: none;
        }

        @keyframes gx-float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .gx-float {
            animation: gx-float 7s ease-in-out infinite;
        }

        @keyframes gx-pulse-ring {
            0% {
                box-shadow: 0 0 0 0 rgba(8, 189, 181, .45);
            }

            70% {
                box-shadow: 0 0 0 10px rgba(8, 189, 181, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(8, 189, 181, 0);
            }
        }

        .gx-step-current {
            animation: gx-pulse-ring 2s ease-out infinite;
        }

        @media (prefers-reduced-motion: reduce) {
            .gx-js .gx-reveal {
                opacity: 1;
                transform: none;
                transition: none;
            }

            .gx-float,
            .gx-step-current {
                animation: none;
            }
        }
    </style>
    <script>document.documentElement.classList.add('gx-js');</script>

    {{-- ============================================================== --}}
    {{-- COVER PARALLAX --}}
    {{-- ============================================================== --}}
    <section data-parallax-host class="gx-reveal relative isolate mb-6 overflow-hidden rounded-[2rem]"
        style="background: linear-gradient(135deg, #044B4E 0%, #076A6E 40%, #087F83 70%, #16A7A3 100%);">

        <img data-parallax="0.18" data-scale="1.3" src="{{ $coverImg }}" alt="" aria-hidden="true"
            referrerpolicy="no-referrer"
            class="pointer-events-none absolute inset-0 -z-10 h-full w-full object-cover opacity-[0.2] mix-blend-luminosity"
            onerror="this.style.display='none'">

        <div class="pointer-events-none absolute inset-0 -z-10"
            style="background: linear-gradient(100deg, rgba(4,75,78,.92) 0%, rgba(7,106,110,.68) 55%, rgba(8,189,181,.2) 100%);">
        </div>
        <div class="pointer-events-none absolute inset-0 -z-10 opacity-[0.08]"
            style="background-image: radial-gradient(circle at 1px 1px, #FFFFFF 1px, transparent 0); background-size: 24px 24px;">
        </div>

        <div data-parallax="-0.25"
            class="pointer-events-none absolute -left-16 -top-20 -z-10 h-64 w-64 rounded-full bg-[#08BDB5]/35 blur-3xl">
        </div>
        <div data-parallax="0.3"
            class="pointer-events-none absolute -bottom-24 right-1/4 -z-10 h-72 w-72 rounded-full bg-[#C2FBF8]/25 blur-3xl">
        </div>

        <div
            class="relative flex flex-col gap-6 px-6 py-8 sm:px-10 sm:py-10 md:flex-row md:items-center md:justify-between">

            <div class="flex items-center gap-5">
                {{-- Ikon perisai melayang --}}
                <div data-parallax="-0.12" class="hidden shrink-0 sm:block">
                    <div
                        class="gx-float flex h-20 w-20 items-center justify-center rounded-3xl border border-white/30 bg-white/15 text-white shadow-xl shadow-[#022b2d]/25 backdrop-blur-md">
                        <svg class="h-9 w-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                    </div>
                </div>

                <div class="min-w-0">
                    <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#C2FBF8]">Pengaturan Akun</span>
                    <h2 class="font-heading mt-1 text-2xl font-extrabold leading-tight text-white sm:text-3xl">
                        Verifikasi Mahasiswa
                    </h2>
                    <p class="mt-1.5 max-w-md text-sm leading-relaxed text-white/80">
                        Buktikan identitasmu sebagai mahasiswa supaya bisa belanja dan berjualan dengan aman.
                    </p>
                </div>
            </div>


        </div>
    </section>

    {{-- Alert Sukses --}}
    @if (session('success'))
        <div
            class="gx-reveal mb-6 flex items-center gap-3 rounded-2xl border border-[#C6EAE4] bg-[#E8F8F6] px-4 py-3.5 text-sm font-medium text-[#087F83]">
            <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#08BDB5]/15 text-[#087F83]">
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
                <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" x2="12" y1="8" y2="12" />
                        <line x1="12" x2="12.01" y1="16" y2="16" />
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <span class="block font-bold leading-snug text-red-800">
                        Periksa kembali data berikut:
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

    {{-- ============================================================== --}}
    {{-- STEPPER TAHAPAN --}}
    {{-- ============================================================== --}}
    <div class="gx-reveal mb-6 rounded-[1.75rem] border border-[#E7ECEC] bg-white px-6 py-6 sm:px-8">
        <div class="flex flex-col sm:flex-row sm:items-start">
            @foreach ($steps as $i => $step)
                @php
                    $isDone = $step['done'];
                    $isFailed = $step['failed'];
                    $isCurrent = !$isDone && !$isFailed && $i === $currentStep;

                    $circle = $isFailed
                        ? 'border-red-300 bg-red-50 text-red-500'
                        : ($isDone
                            ? 'border-transparent bg-gradient-to-br from-[#08BDB5] to-[#087F83] text-white shadow-md shadow-[#08BDB5]/30'
                            : ($isCurrent
                                ? 'gx-step-current border-[#08BDB5] bg-white text-[#087F83]'
                                : 'border-[#E2EAEA] bg-[#F4F7F7] text-[#9AA8AB]'));
                @endphp

                <div class="flex items-start gap-3.5 sm:max-w-[16rem]">
                    <span
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border-2 text-sm font-extrabold transition {{ $circle }}">
                        @if ($isFailed)
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 6 6 18" />
                                <path d="m6 6 12 12" />
                            </svg>
                        @elseif ($isDone)
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 6 9 17l-5-5" />
                            </svg>
                        @else
                            {{ $i + 1 }}
                        @endif
                    </span>

                    <div class="min-w-0 pt-0.5">
                        <span
                            class="block text-sm font-bold leading-tight {{ $isFailed ? 'text-red-600' : ($isDone || $isCurrent ? 'text-[#182B30]' : 'text-[#9AA8AB]') }}">
                            {{ $step['title'] }}
                        </span>
                        <span class="mt-1 block text-xs leading-relaxed text-[#6B7D82]">
                            {{ $step['desc'] }}
                        </span>
                    </div>
                </div>

                @if (!$loop->last)
                    <div
                        class="ml-5 h-6 w-px bg-[#E2EAEA] sm:ml-0 sm:mt-5 sm:h-px sm:flex-1 sm:mx-4 {{ $isDone ? '!bg-[#08BDB5]' : '' }}">
                    </div>
                @endif
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-12">

        {{-- ============================================================== --}}
        {{-- MAIN CONTENT --}}
        {{-- ============================================================== --}}
        <div class="min-w-0 space-y-6 xl:col-span-8">

            {{-- Form Pengajuan --}}
            <div class="gx-reveal rounded-[1.75rem] border border-[#E7ECEC] bg-white p-6 sm:p-8">

                <div class="mb-7 flex items-center gap-3.5 border-b border-[#F0F4F4] pb-5">
                    <span
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#08BDB5] to-[#087F83] text-sm font-extrabold text-white shadow-md shadow-[#08BDB5]/25">1</span>
                    <div>
                        <h2 class="font-heading text-lg font-extrabold tracking-tight text-[#182B30]">
                            Formulir Verifikasi<span class="text-[#08BDB5]">.</span>
                        </h2>
                        <span class="block text-sm text-[#6B7D82]">
                            Masukkan email kampus dan unggah KTM yang valid.
                        </span>
                    </div>
                </div>

                <form action="{{ route('account.verification.store') }}" method="POST" enctype="multipart/form-data"
                    id="verificationForm">
                    @csrf

                    <div class="space-y-5">

                        {{-- Email Mahasiswa PCR --}}
                        <div>
                            <div class="{{ $wrap('campus_email') }}">
                                <label for="campus_email" class="{{ $lbl('campus_email') }} cursor-text">
                                    Email Mahasiswa PCR <span class="text-[#08BDB5]">*</span>
                                </label>
                                <input id="campus_email" name="campus_email" type="email"
                                    value="{{ old('campus_email', $verification?->campus_email) }}" required
                                    autocomplete="email" placeholder="nama@mahasiswa.pcr.ac.id"
                                    class="gradexia-inset-input mt-0.5 w-full bg-transparent pr-9 text-sm font-medium text-[#182B30] placeholder:font-normal placeholder:text-[#9AA8AB] outline-none">
                                <div
                                    class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-[#89999C] transition-colors group-focus-within:text-[#08BDB5]">
                                    <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            </div>

                            <span class="mt-1.5 block pl-1 text-[11px] font-medium text-[#89999C]">
                                Gunakan email dengan domain <strong
                                    class="font-semibold text-[#52666A]">&#64;mahasiswa.pcr.ac.id</strong>.
                            </span>

                            @error('campus_email')
                                <div class="mt-1.5 flex items-center gap-1.5 pl-1 text-xs font-medium text-red-500">
                                    {!! $errSvg !!}
                                    <span>{{ $message }}</span>
                                </div>
                            @enderror
                        </div>

                        {{-- Kartu Tanda Mahasiswa (KTM) --}}
                        <div class="space-y-2.5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <label for="ktm" class="block text-xs font-bold uppercase tracking-[0.14em] text-[#89999C]">
                                    Kartu Tanda Mahasiswa (KTM)
                                    @if (!$verification?->ktm_path)
                                        <span class="text-[#08BDB5]">*</span>
                                    @endif
                                </label>

                                @if ($verification?->ktm_path)
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full border border-[#C6EAE4] bg-[#E8F8F6] px-2.5 py-0.5 text-[11px] font-bold text-[#087F83]">
                                        <svg class="h-3 w-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M20 6 9 17l-5-5" />
                                        </svg>
                                        Sudah Diunggah
                                    </span>
                                @endif
                            </div>

                            {{-- Dropzone Upload --}}
                            <div id="ktm-dropzone"
                                class="group/drop flex cursor-pointer flex-col items-center justify-center rounded-[1.5rem] border-2 border-dashed px-5 py-9 text-center transition hover:border-[#08BDB5] hover:bg-[#E8F8F6]/40 {{ $errors->has('ktm') ? 'border-red-300 bg-red-50/40' : 'border-[#D7E2E2] bg-gradient-to-br from-[#F8FAFA] to-[#F1F8F7]' }}">

                                <input id="ktm" name="ktm" type="file"
                                    accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" class="sr-only">

                                {{-- Default Prompt --}}
                                <div id="ktm-empty-state" class="flex flex-col items-center">
                                    <div
                                        class="mb-4 flex h-16 w-16 items-center justify-center rounded-3xl border border-[#C6EAE4] bg-white text-[#087F83] shadow-md shadow-[#08BDB5]/15 transition duration-300 group-hover/drop:-translate-y-1 group-hover/drop:shadow-lg">
                                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                            <polyline points="17 8 12 3 7 8" />
                                            <line x1="12" x2="12" y1="3" y2="15" />
                                        </svg>
                                    </div>

                                    <span class="block text-sm font-bold text-[#182B30]">
                                        Klik untuk pilih file atau tarik ke sini
                                    </span>
                                    <span class="mt-1 block text-xs text-[#6B7D82]">
                                        Format JPG, PNG, atau PDF &bull; Maksimal 5 MB
                                    </span>

                                    <span
                                        class="mt-4 inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#08BDB5] to-[#087F83] px-5 py-2.5 text-xs font-bold text-white shadow-md shadow-[#08BDB5]/25 transition group-hover/drop:from-[#087F83] group-hover/drop:to-[#044B4E]">
                                        Pilih Dokumen KTM
                                    </span>
                                </div>

                                {{-- Selected File Preview --}}
                                <div id="ktm-selected-state"
                                    class="hidden w-full max-w-md items-center gap-3.5 rounded-2xl border border-[#C6EAE4] bg-white p-3.5 text-left shadow-sm">
                                    <img id="ktm-img-preview" src="" alt="Pratinjau KTM"
                                        class="hidden h-14 w-14 shrink-0 rounded-xl border border-[#E7ECEC] object-cover">

                                    <div id="ktm-pdf-icon"
                                        class="hidden h-14 w-14 shrink-0 items-center justify-center rounded-xl border border-[#C6EAE4] bg-[#E8F8F6] text-[#087F83]">
                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                            <path
                                                d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z" />
                                            <polyline points="14 2 14 8 20 8" />
                                        </svg>
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <span id="ktm-filename"
                                            class="block truncate text-sm font-bold text-[#182B30]"></span>
                                        <span id="ktm-filesize"
                                            class="mt-0.5 block text-[11px] font-medium text-[#89999C]"></span>
                                    </div>

                                    <button type="button" id="ktm-clear-btn" aria-label="Batalkan pilihan file"
                                        class="flex h-8 w-8 shrink-0 cursor-pointer items-center justify-center rounded-full border border-[#E7ECEC] bg-[#F8FAFA] text-[#6B7D82] transition hover:border-red-200 hover:bg-red-50 hover:text-red-500">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M18 6 6 18" />
                                            <path d="m6 6 12 12" />
                                        </svg>
                                    </button>
                                </div>

                            </div>

                            @if ($verification?->ktm_path)
                                <div
                                    class="flex items-start gap-2 rounded-xl border border-[#C6EAE4] bg-[#E8F8F6]/60 px-3.5 py-2.5 text-xs font-medium text-[#087F83]">
                                    <svg class="mt-0.5 h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10" />
                                        <line x1="12" x2="12" y1="16" y2="12" />
                                        <line x1="12" x2="12.01" y1="8" y2="8" />
                                    </svg>
                                    <span>Dokumen KTM sudah pernah diunggah. Upload file baru jika ingin
                                        menggantinya.</span>
                                </div>
                            @endif

                            <span id="ktm-client-error"
                                class="hidden items-center gap-1.5 pl-1 text-xs font-medium text-red-500"></span>

                            @error('ktm')
                                <div class="flex items-center gap-1.5 pl-1 text-xs font-medium text-red-500">
                                    {!! $errSvg !!}
                                    <span>{{ $message }}</span>
                                </div>
                            @enderror
                        </div>

                    </div>

                    {{-- Actions --}}
                    <div class="mt-8 flex flex-col-reverse gap-3 border-t border-[#F0F4F4] pt-6 sm:flex-row sm:justify-end">

                        <a href="{{ route('account.dashboard') }}"
                            class="inline-flex items-center justify-center rounded-full border border-[#E2EAEA] bg-white px-6 py-3 text-sm font-semibold text-[#52666A] transition hover:border-[#08BDB5]/50 hover:bg-[#F8FAFA] hover:text-[#087F83]">
                            Kembali
                        </a>

                        <button type="submit" id="submitVerificationBtn"
                            class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#08BDB5] to-[#087F83] px-7 py-3 text-sm font-bold text-white shadow-lg shadow-[#08BDB5]/25 transition-all hover:-translate-y-0.5 hover:from-[#087F83] hover:to-[#044B4E] hover:shadow-[#087F83]/30 active:translate-y-0 disabled:cursor-not-allowed disabled:opacity-70 disabled:hover:translate-y-0">
                            <svg id="verificationSpinner" class="hidden h-4 w-4 animate-spin" fill="none"
                                viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                                </circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                                </path>
                            </svg>
                            <span id="verificationBtnText">
                                {{ $verification?->campus_email_verified_at ? 'Perbarui Data' : 'Kirim Pengajuan & OTP' }}
                            </span>
                        </button>

                    </div>

                </form>

            </div>

            {{-- Form OTP --}}
            @if ($verification?->campus_email && !$verification?->campus_email_verified_at)

                <div class="gx-reveal rounded-[1.75rem] border border-[#E7ECEC] bg-white p-6 sm:p-8">

                    <div class="mb-6 flex items-center gap-3.5 border-b border-[#F0F4F4] pb-5">
                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#08BDB5] to-[#087F83] text-sm font-extrabold text-white shadow-md shadow-[#08BDB5]/25">2</span>

                        <div class="min-w-0">
                            <h2 class="font-heading text-lg font-extrabold tracking-tight text-[#182B30]">
                                Konfirmasi Email Kampus<span class="text-[#08BDB5]">.</span>
                            </h2>
                            <span class="mt-0.5 block text-xs text-[#6B7D82] sm:text-sm">
                                Masukkan kode OTP yang dikirim ke emailmu.
                            </span>
                        </div>
                    </div>

                    <div
                        class="relative mb-6 flex items-center gap-3.5 overflow-hidden rounded-2xl border border-[#C6EAE4] bg-gradient-to-r from-[#E8F8F6] to-[#F1FBFA] px-4 py-3.5">
                        <div
                            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white text-[#087F83] shadow-sm">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                stroke-linecap="round" stroke-linejoin="round">
                                <rect width="20" height="16" x="2" y="4" rx="2" />
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <span class="block text-[10px] font-bold uppercase tracking-[0.16em] text-[#087F83]/80">
                                Kode dikirim ke
                            </span>
                            <span class="mt-0.5 block break-all text-sm font-bold text-[#087F83]">
                                {{ $verification->campus_email }}
                            </span>
                        </div>
                    </div>

                    @if ($verification->campus_email_otp_hash)
                        <form action="{{ route('account.verification.otp') }}" method="POST" id="otpForm">
                            @csrf

                            <div class="space-y-2.5">
                                <label for="otp" class="block text-xs font-bold uppercase tracking-[0.14em] text-[#89999C]">
                                    Kode OTP 6 Digit
                                </label>

                                <input id="otp" name="otp" type="text" inputmode="numeric" autocomplete="one-time-code"
                                    maxlength="6" pattern="[0-9]{6}" placeholder="000000" required
                                    class="w-full rounded-2xl border {{ $errors->has('otp') ? 'border-red-300 bg-red-50/40' : 'border-[#E2EAEA] bg-[#EFF4F5]/75' }} px-4 py-4 text-center font-mono text-2xl font-extrabold tracking-[0.55em] text-[#087F83] placeholder:text-[#B8C7C9] outline-none transition-all focus:border-[#08BDB5] focus:bg-white focus:ring-4 focus:ring-[#08BDB5]/15 sm:text-3xl">

                                <span class="block text-center text-xs font-medium text-[#89999C]">
                                    Kode OTP berlaku selama <strong class="font-semibold text-[#52666A]">5
                                        menit</strong>.
                                </span>

                                @error('otp')
                                    <div class="flex items-center justify-center gap-1.5 text-xs font-medium text-red-500">
                                        {!! $errSvg !!}
                                        <span>{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>

                            <div class="mt-6">
                                <button type="submit" id="submitOtpBtn"
                                    class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#08BDB5] to-[#087F83] py-3.5 text-sm font-bold text-white shadow-lg shadow-[#08BDB5]/25 transition-all hover:-translate-y-0.5 hover:from-[#087F83] hover:to-[#044B4E] hover:shadow-[#087F83]/30 active:translate-y-0 disabled:cursor-not-allowed disabled:opacity-70 disabled:hover:translate-y-0">
                                    <svg id="otpSpinner" class="hidden h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                                        </circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                    </svg>
                                    <span id="otpBtnText">Verifikasi Email</span>
                                </button>
                            </div>
                        </form>
                    @else
                        <div
                            class="rounded-2xl border border-amber-200 bg-amber-50/70 px-4 py-3.5 text-sm font-medium text-amber-700">
                            Belum ada kode OTP aktif. Silakan minta kode baru.
                        </div>
                    @endif

                    {{-- Resend OTP --}}
                    <div class="mt-6 border-t border-[#F0F4F4] pt-5">
                        <span class="mb-3 block text-center text-xs text-[#6B7D82]">
                            Tidak menerima email? Periksa folder spam atau kirim ulang kode.
                        </span>

                        <form action="{{ route('account.verification.otp.resend') }}" method="POST" id="resendOtpForm">
                            @csrf

                            <button type="submit" id="resendOtpBtn"
                                class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-full border border-[#C6EAE4] bg-[#E8F8F6]/60 px-5 py-3 text-sm font-bold text-[#087F83] transition hover:border-[#08BDB5] hover:bg-[#E8F8F6] disabled:cursor-not-allowed disabled:opacity-70">
                                <svg id="resendSpinner" class="hidden h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                                    </circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                                    </path>
                                </svg>
                                <span id="resendBtnText">Kirim Ulang OTP</span>
                            </button>
                        </form>
                    </div>

                </div>

            @endif

        </div>

        {{-- ============================================================== --}}
        {{-- SIDEBAR INFORMASI --}}
        {{-- ============================================================== --}}
        <div class="min-w-0 space-y-6 xl:sticky xl:top-24 xl:col-span-4">

            {{-- Status Verifikasi Email --}}
            <div class="gx-reveal rounded-[1.75rem] border border-[#E7ECEC] bg-white p-6" style="transition-delay: 100ms">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="font-heading text-base font-bold text-[#182B30]">
                        Status Email Kampus
                    </h3>
                    <div
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#E8F8F6] to-[#D8F1ED] text-[#087F83]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                            <polyline points="22,6 12,13 2,6" />
                        </svg>
                    </div>
                </div>

                <div class="mt-4">
                    @if ($verification?->campus_email_verified_at)
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full border border-[#C6EAE4] bg-[#E8F8F6] px-3 py-1 text-xs font-bold text-[#087F83]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#08BDB5]"></span>
                            Email Terverifikasi
                        </span>

                        <span class="mt-3 block text-sm leading-relaxed text-[#6B7D82]">
                            Email kampus berhasil dikonfirmasi melalui kode OTP.
                        </span>

                        <div
                            class="mt-3 inline-flex items-center gap-1.5 rounded-xl bg-[#F8FAFA] px-3 py-1.5 text-[11px] font-medium text-[#89999C]">
                            <svg class="h-3.5 w-3.5 shrink-0 text-[#08BDB5]" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10" />
                                <polyline points="12 6 12 12 16 14" />
                            </svg>
                            <span>Dikonfirmasi:
                                {{ $verification->campus_email_verified_at->format('d M Y, H:i') }}</span>
                        </div>
                    @elseif ($verification?->campus_email)
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-xs font-bold text-amber-700">
                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                            Menunggu Konfirmasi
                        </span>

                        <span class="mt-3 block text-sm leading-relaxed text-[#6B7D82]">
                            Email kampus belum dikonfirmasi. Masukkan kode OTP yang dikirim ke emailmu.
                        </span>
                    @else
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full border border-[#E2EAEA] bg-[#F4F7F7] px-3 py-1 text-xs font-bold text-[#6B7D82]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#9AA8AB]"></span>
                            Belum Diajukan
                        </span>

                        <span class="mt-3 block text-sm leading-relaxed text-[#6B7D82]">
                            Kamu belum memasukkan email kampus.
                        </span>
                    @endif
                </div>
            </div>

            {{-- Status KTM --}}
            <div class="gx-reveal rounded-[1.75rem] border border-[#E7ECEC] bg-white p-6" style="transition-delay: 160ms">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="font-heading text-base font-bold text-[#182B30]">
                        Status Pemeriksaan KTM
                    </h3>
                    <div
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#E8F8F6] to-[#D8F1ED] text-[#087F83]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                    </div>
                </div>

                <div class="mt-4">
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-bold {{ $currentStatus['badgeClass'] }}">
                        <span class="h-1.5 w-1.5 rounded-full {{ $currentStatus['dotClass'] }}"></span>
                        {{ $currentStatus['label'] }}
                    </span>

                    <span class="mt-3 block text-sm leading-relaxed text-[#6B7D82]">
                        {{ $currentStatus['description'] }}
                    </span>
                </div>

                @if ($verification?->rejection_reason)
                    <div class="mt-4 rounded-2xl border border-red-200 bg-red-50/80 p-3.5">
                        <span class="block text-[11px] font-bold uppercase tracking-[0.12em] text-red-700">
                            Alasan Penolakan
                        </span>
                        <span class="mt-1 block text-sm leading-relaxed text-red-600">
                            {{ $verification->rejection_reason }}
                        </span>
                    </div>
                @endif
            </div>

            {{-- Informasi Penting --}}
            <div data-parallax-host
                class="gx-reveal relative isolate overflow-hidden rounded-[1.75rem] border border-[#E7ECEC] bg-white p-6"
                style="transition-delay: 220ms">
                <div data-parallax="-0.3"
                    class="pointer-events-none absolute -right-10 -top-10 -z-10 h-32 w-32 rounded-full bg-[#08BDB5]/15 blur-2xl">
                </div>
                <div data-parallax="0.25"
                    class="pointer-events-none absolute -bottom-12 -left-10 -z-10 h-28 w-28 rounded-full bg-[#087F83]/10 blur-2xl">
                </div>

                <div class="relative z-10">
                    <div
                        class="flex h-11 w-11 items-center justify-center rounded-2xl border border-[#C6EAE4] bg-[#E8F8F6] text-[#087F83]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" x2="12" y1="16" y2="12" />
                            <line x1="12" x2="12.01" y1="8" y2="8" />
                        </svg>
                    </div>

                    <h3 class="mt-4 font-heading text-base font-bold text-[#182B30]">
                        Informasi Penting
                    </h3>

                    <ul class="mt-3.5 space-y-2.5 text-sm leading-relaxed text-[#6B7D82]">
                        <li class="flex items-start gap-2.5">
                            <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#08BDB5]"></span>
                            <span>Gunakan email mahasiswa PCR yang aktif.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#08BDB5]"></span>
                            <span>Kode OTP berlaku selama 5 menit.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#08BDB5]"></span>
                            <span>Pastikan foto KTM terbaca dengan jelas.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#08BDB5]"></span>
                            <span>Jangan mengunggah KTM milik orang lain.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#08BDB5]"></span>
                            <span>Persetujuan akhir tetap dilakukan administrator.</span>
                        </li>
                    </ul>
                </div>
            </div>

        </div>

    </div>

    {{-- KTM Upload Preview, OTP Filter, Submit Loading, Parallax & Reveal Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const dropzone = document.getElementById('ktm-dropzone');
            const ktmInput = document.getElementById('ktm');
            const emptyState = document.getElementById('ktm-empty-state');
            const selectedState = document.getElementById('ktm-selected-state');
            const imgPreview = document.getElementById('ktm-img-preview');
            const pdfIcon = document.getElementById('ktm-pdf-icon');
            const filenameEl = document.getElementById('ktm-filename');
            const filesizeEl = document.getElementById('ktm-filesize');
            const clearBtn = document.getElementById('ktm-clear-btn');
            const clientError = document.getElementById('ktm-client-error');

            let previewUrl = null;

            function showError(msg) {
                if (!clientError) return;
                clientError.textContent = msg;
                clientError.classList.remove('hidden');
                clientError.classList.add('flex');
            }

            function hideError() {
                if (!clientError) return;
                clientError.textContent = '';
                clientError.classList.add('hidden');
                clientError.classList.remove('flex');
            }

            function formatBytes(bytes) {
                if (bytes < 1024) return bytes + ' B';
                if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
                return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
            }

            function resetSelection() {
                if (previewUrl) {
                    URL.revokeObjectURL(previewUrl);
                    previewUrl = null;
                }
                if (ktmInput) ktmInput.value = '';
                imgPreview?.classList.add('hidden');
                if (imgPreview) imgPreview.src = '';
                pdfIcon?.classList.add('hidden');
                pdfIcon?.classList.remove('flex');
                selectedState?.classList.add('hidden');
                selectedState?.classList.remove('flex');
                emptyState?.classList.remove('hidden');
            }

            function handleFile(file) {
                if (!file) return false;

                const allowedTypes = ['image/jpeg', 'image/png', 'application/pdf'];
                const allowedExt = /\.(jpe?g|png|pdf)$/i;

                if (!allowedTypes.includes(file.type) && !allowedExt.test(file.name)) {
                    showError('Format file harus JPG, PNG, atau PDF.');
                    resetSelection();
                    return false;
                }

                if (file.size > 5 * 1024 * 1024) {
                    showError('Ukuran dokumen KTM maksimal 5 MB.');
                    resetSelection();
                    return false;
                }

                hideError();

                if (previewUrl) {
                    URL.revokeObjectURL(previewUrl);
                    previewUrl = null;
                }

                if (filenameEl) filenameEl.textContent = file.name;
                if (filesizeEl) filesizeEl.textContent = formatBytes(file.size);

                const isPdf = file.type === 'application/pdf' || /\.pdf$/i.test(file.name);
                if (isPdf) {
                    imgPreview?.classList.add('hidden');
                    if (imgPreview) imgPreview.src = '';
                    pdfIcon?.classList.remove('hidden');
                    pdfIcon?.classList.add('flex');
                } else {
                    previewUrl = URL.createObjectURL(file);
                    if (imgPreview) {
                        imgPreview.src = previewUrl;
                        imgPreview.classList.remove('hidden');
                    }
                    pdfIcon?.classList.add('hidden');
                    pdfIcon?.classList.remove('flex');
                }

                emptyState?.classList.add('hidden');
                selectedState?.classList.remove('hidden');
                selectedState?.classList.add('flex');
                return true;
            }

            if (dropzone && ktmInput) {
                dropzone.addEventListener('click', function (e) {
                    if (clearBtn && clearBtn.contains(e.target)) return;
                    ktmInput.click();
                });

                ktmInput.addEventListener('change', function () {
                    if (this.files && this.files[0]) {
                        handleFile(this.files[0]);
                    }
                });

                ['dragenter', 'dragover'].forEach(function (evtName) {
                    dropzone.addEventListener(evtName, function (e) {
                        e.preventDefault();
                        e.stopPropagation();
                        dropzone.classList.add('border-[#08BDB5]', 'bg-[#E8F8F6]/60');
                    });
                });

                ['dragleave', 'drop'].forEach(function (evtName) {
                    dropzone.addEventListener(evtName, function (e) {
                        e.preventDefault();
                        e.stopPropagation();
                        dropzone.classList.remove('border-[#08BDB5]', 'bg-[#E8F8F6]/60');
                    });
                });

                dropzone.addEventListener('drop', function (e) {
                    const files = e.dataTransfer?.files;
                    if (!files || !files[0]) return;
                    if (handleFile(files[0])) {
                        try {
                            ktmInput.files = files;
                        } catch (_) { }
                    }
                });
            }

            clearBtn?.addEventListener('click', function (e) {
                e.stopPropagation();
                hideError();
                resetSelection();
            });

            // Filter angka saja untuk input OTP
            const otpInput = document.getElementById('otp');
            if (otpInput) {
                otpInput.addEventListener('input', function () {
                    this.value = this.value.replace(/\D/g, '').slice(0, 6);
                });
            }

            // Loading state untuk semua form
            function bindSubmitLoading(formId, btnId, spinnerId, textId, loadingText) {
                const form = document.getElementById(formId);
                if (!form) return;
                form.addEventListener('submit', function () {
                    const btn = document.getElementById(btnId);
                    if (btn) btn.disabled = true;
                    document.getElementById(spinnerId)?.classList.remove('hidden');
                    const textEl = document.getElementById(textId);
                    if (textEl) textEl.textContent = loadingText;
                });
            }

            bindSubmitLoading(
                'verificationForm',
                'submitVerificationBtn',
                'verificationSpinner',
                'verificationBtnText',
                'Mengirim...'
            );
            bindSubmitLoading('otpForm', 'submitOtpBtn', 'otpSpinner', 'otpBtnText', 'Memverifikasi...');
            bindSubmitLoading('resendOtpForm', 'resendOtpBtn', 'resendSpinner', 'resendBtnText',
                'Mengirim ulang...');

            /* ---------- Parallax on scroll ---------- */
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const layers = Array.from(document.querySelectorAll('[data-parallax]'));
            let ticking = false;

            function updateParallax() {
                const vh = window.innerHeight;

                layers.forEach(function (el) {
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
                layers.forEach(function (el) {
                    const scale = parseFloat(el.dataset.scale) || 1;
                    if (scale > 1) el.style.transform = `scale(${scale})`;
                });
            }

            /* ---------- Scroll reveal ---------- */
            const revealEls = document.querySelectorAll('.gx-reveal');
            if ('IntersectionObserver' in window && !reduceMotion) {
                const io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-in');
                            io.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });
                revealEls.forEach(function (el) { io.observe(el); });
            } else {
                revealEls.forEach(function (el) { el.classList.add('is-in'); });
            }
        });
    </script>

@endsection