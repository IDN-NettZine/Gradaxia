@extends('layouts.student')

@section('title', 'Dashboard')

@section('content')

    {{-- Welcome Section --}}
    <section class="relative mb-8 overflow-hidden rounded-3xl bg-deep-teal p-7 sm:p-10">

        <div class="relative z-10 max-w-2xl">

            <span
                class="inline-flex items-center rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-semibold text-white">
                Student Marketplace
            </span>

            <h1 class="mt-5 text-3xl font-extrabold leading-tight tracking-tight text-white sm:text-4xl">
                Halo, {{ auth()->user()->name }}!
            </h1>

            <p class="mt-3 max-w-lg text-sm leading-relaxed text-white/75 sm:text-base">
                Selamat datang kembali di Gradexia.
                Temukan kebutuhanmu, jelajahi produk mahasiswa,
                dan mulai aktivitasmu di kampus.
            </p>

            <a href="{{ route('account.profile.edit') }}"
                class="mt-6 inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-deep-teal transition hover:bg-soft-mint">
                Lengkapi Profil
                <span aria-hidden="true">→</span>
            </a>

        </div>

        {{-- Decorative Elements --}}
        <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full border-[35px] border-white/5">
        </div>
        <div class="pointer-events-none absolute -bottom-32 right-24 h-64 w-64 rounded-full bg-primary/20 blur-3xl"></div>

    </section>


    {{-- Verification Status --}}
    <section class="mb-10">

        <div class="mb-5">
            <h2 class="font-heading text-xl font-bold text-text-main">
                Status Verifikasi Akun
            </h2>

            <p class="mt-1 text-sm text-text-muted">
                Pantau proses verifikasi identitas mahasiswa kamu.
            </p>
        </div>

        @php
            $verificationStatus = $verification?->status ?? 'not_submitted';
            $emailVerified = (bool) $verification?->campus_email_verified_at;
        @endphp

        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">

            {{-- Status Badge --}}
            <div class="flex flex-wrap items-center justify-between gap-3">

                <div>
                    <h3 class="font-heading text-lg font-bold text-text-main">
                        @if ($verificationStatus === 'approved')
                            Akun Terverifikasi
                        @elseif ($verificationStatus === 'rejected')
                            Pengajuan Ditolak
                        @elseif ($verificationStatus === 'pending' && $emailVerified)
                            Menunggu Pemeriksaan Admin
                        @elseif ($verificationStatus === 'pending')
                            Menunggu Verifikasi Email
                        @else
                            Akun Belum Terverifikasi
                        @endif
                    </h3>

                    <p class="mt-1 text-sm text-text-muted">
                        @if ($verificationStatus === 'approved')
                            Identitas mahasiswa kamu telah berhasil diverifikasi.
                        @elseif ($verificationStatus === 'rejected')
                            Pengajuan verifikasi kamu perlu diperbaiki.
                        @elseif ($verificationStatus === 'pending' && $emailVerified)
                            Email kampus berhasil dikonfirmasi. Dokumen KTM sedang menunggu pemeriksaan admin.
                        @elseif ($verificationStatus === 'pending')
                            Silakan konfirmasi email kampus untuk melanjutkan proses verifikasi.
                        @else
                            Lengkapi verifikasi untuk membuktikan identitas mahasiswa kamu.
                        @endif
                    </p>
                </div>

                @if ($verificationStatus === 'approved')
                    <span class="rounded-full bg-emerald-100 px-4 py-2 text-xs font-bold text-emerald-700">
                        ✓ Terverifikasi
                    </span>
                @elseif ($verificationStatus === 'rejected')
                    <span class="rounded-full bg-red-100 px-4 py-2 text-xs font-bold text-red-700">
                        Ditolak
                    </span>
                @elseif ($verificationStatus === 'pending')
                    <span class="rounded-full bg-amber-100 px-4 py-2 text-xs font-bold text-amber-700">
                        Dalam Proses
                    </span>
                @else
                    <span class="rounded-full bg-gray-100 px-4 py-2 text-xs font-bold text-gray-600">
                        Belum Mengajukan
                    </span>
                @endif

            </div>


            {{-- Verification Checklist --}}
            <div class="mt-6 grid grid-cols-1 gap-4 border-t border-gray-100 pt-5 sm:grid-cols-2">

                {{-- Campus Email --}}
                <div class="rounded-xl bg-gray-50 p-4">

                    <div class="flex items-center gap-2">
                        @if ($emailVerified)
                            <span class="text-emerald-600">✓</span>
                        @else
                            <span class="text-amber-600">○</span>
                        @endif

                        <span class="text-sm font-semibold text-text-main">
                            Email Kampus
                        </span>
                    </div>

                    <p class="mt-2 text-xs text-text-muted">
                        {{ $verification?->campus_email ?? 'Belum ada email kampus' }}
                    </p>

                    <p class="mt-2 text-xs font-semibold {{ $emailVerified ? 'text-emerald-600' : 'text-amber-600' }}">
                        {{ $emailVerified ? 'Sudah diverifikasi' : 'Belum diverifikasi' }}
                    </p>

                </div>


                {{-- KTM --}}
                <div class="rounded-xl bg-gray-50 p-4">

                    <div class="flex items-center gap-2">
                        @if ($verification?->ktm_path)
                            <span class="text-emerald-600">✓</span>
                        @else
                            <span class="text-amber-600">○</span>
                        @endif

                        <span class="text-sm font-semibold text-text-main">
                            Dokumen KTM
                        </span>
                    </div>

                    <p class="mt-2 text-xs text-text-muted">
                        {{ $verification?->ktm_path ? 'Dokumen sudah diunggah' : 'Belum ada dokumen KTM' }}
                    </p>

                    <p class="mt-2 text-xs font-semibold
                                        @if ($verificationStatus === 'approved') text-emerald-600
                                        @elseif ($verificationStatus === 'rejected')
                                            text-red-600
                                        @else
                                        text-amber-600 @endif">

                        @if (!$verification?->ktm_path)
                            Belum diunggah
                        @elseif ($verificationStatus === 'approved')
                            Dokumen telah disetujui
                        @elseif ($verificationStatus === 'rejected')
                            Dokumen perlu diperbaiki
                        @elseif ($verificationStatus === 'pending' && $emailVerified)
                            Menunggu pemeriksaan admin
                        @elseif ($verificationStatus === 'pending')
                            Menunggu verifikasi email
                        @else
                            Dokumen sudah diunggah
                        @endif

                    </p>

                </div>

            </div>


            {{-- Rejection Reason --}}
            @if ($verificationStatus === 'rejected' && $verification?->rejection_reason)
                <div class="mt-5 rounded-xl border border-red-200 bg-red-50 p-4">

                    <h4 class="text-sm font-bold text-red-700">
                        Alasan Penolakan
                    </h4>

                    <p class="mt-2 text-sm leading-relaxed text-red-600">
                        {{ $verification->rejection_reason }}
                    </p>

                </div>
            @endif


            {{-- Action Button --}}
            <div class="mt-6">

                @if ($verificationStatus !== 'approved')

                    <a href="{{ route('account.verification') }}"
                        class="inline-flex items-center gap-2 rounded-xl bg-deep-teal px-5 py-3 text-sm font-bold text-white transition hover:bg-primary">

                        @if ($verificationStatus === 'rejected')
                            Perbaiki Pengajuan
                        @elseif ($verificationStatus === 'pending')
                            Lihat Proses Verifikasi
                        @else
                            Mulai Verifikasi
                        @endif

                        <span aria-hidden="true">→</span>

                    </a>
                @else
                    <div
                        class="inline-flex items-center gap-2 rounded-xl bg-emerald-50 px-5 py-3 text-sm font-bold text-emerald-700">
                        ✓ Identitas Berhasil Diverifikasi
                    </div>

                @endif

            </div>

        </div>

    </section>


    {{-- Quick Access --}}
    <section class="mb-10">

        <div class="mb-5">
            <h2 class="font-heading text-xl font-bold text-text-main">
                Akses Cepat
            </h2>

            <p class="mt-1 text-sm text-text-muted">
                Semua kebutuhanmu dalam satu tempat.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

            {{-- Marketplace --}}
            <x-ui.card>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-soft-mint text-2xl text-deep-teal">
                    ◈
                </div>

                <h3 class="mt-5 font-heading text-lg font-bold">
                    Marketplace
                </h3>

                <p class="mt-2 text-sm leading-relaxed text-text-muted">
                    Temukan berbagai produk dan kebutuhan
                    dari sesama mahasiswa PCR.
                </p>

                <div class="mt-5">
                    <span class="text-xs font-semibold text-text-muted">
                        Segera hadir
                    </span>
                </div>

            </x-ui.card>


            {{-- Profile --}}
            <x-ui.card>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-2xl text-blue-600">
                    ◉
                </div>

                <h3 class="mt-5 font-heading text-lg font-bold">
                    Profil Saya
                </h3>

                <p class="mt-2 text-sm leading-relaxed text-text-muted">
                    Kelola informasi pribadi dan data
                    akademik akun mahasiswa.
                </p>

                <div class="mt-5">
                    <a href="{{ route('account.profile.edit') }}"
                        class="inline-flex items-center gap-2 text-sm font-bold text-deep-teal transition hover:text-primary">
                        Kelola Profil
                        <span aria-hidden="true">→</span>
                    </a>
                </div>

            </x-ui.card>


            {{-- Verification --}}
            <x-ui.card>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-2xl text-amber-600">
                    ✓
                </div>

                <h3 class="mt-5 font-heading text-lg font-bold">
                    Verifikasi Akun
                </h3>

                <p class="mt-2 text-sm leading-relaxed text-text-muted">
                    Verifikasi identitasmu untuk mendukung
                    keamanan komunitas Gradexia.
                </p>

                <div class="mt-5">
                    <a href="{{ route('account.verification') }}"
                        class="inline-flex items-center gap-2 text-sm font-bold text-deep-teal transition hover:text-primary">
                        Kelola Verifikasi
                        <span aria-hidden="true">→</span>
                    </a>
                </div>

            </x-ui.card>

        </div>

    </section>


    {{-- Information Section --}}
    <section>

        <div class="mb-5">
            <h2 class="font-heading text-xl font-bold text-text-main">
                Mulai Bersama Gradexia
            </h2>

            <p class="mt-1 text-sm text-text-muted">
                Platform marketplace yang dibangun untuk komunitas mahasiswa.
            </p>
        </div>

        <x-ui.card padding="lg" shadow="false">

            <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">

                <div>
                    <h3 class="font-heading text-lg font-bold text-text-main">
                        Satu kampus, banyak peluang.
                    </h3>

                    <p class="mt-2 max-w-xl text-sm leading-relaxed text-text-muted">
                        Gradexia hadir untuk menghubungkan mahasiswa
                        melalui aktivitas jual beli yang lebih mudah,
                        aman, dan terorganisir.
                    </p>
                </div>

                <div class="shrink-0">
                    <span class="inline-flex rounded-xl bg-soft-mint px-4 py-3 text-sm font-bold text-deep-teal">
                        Politeknik Caltex Riau
                    </span>
                </div>

            </div>

        </x-ui.card>

    </section>

@endsection