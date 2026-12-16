
@extends('layouts.student')

@section('title', 'Dashboard')

@section('content')

    {{-- Welcome Section --}}
    <section class="relative mb-8 overflow-hidden rounded-3xl bg-deep-teal p-7 sm:p-10">

        <div class="relative z-10 max-w-2xl">
            <span class="inline-flex items-center rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-semibold text-white">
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
        <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full border-[35px] border-white/5"></div>
        <div class="pointer-events-none absolute -bottom-32 right-24 h-64 w-64 rounded-full bg-primary/20 blur-3xl"></div>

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
                    <span class="text-xs font-semibold text-text-muted">
                        Segera hadir
                    </span>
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
