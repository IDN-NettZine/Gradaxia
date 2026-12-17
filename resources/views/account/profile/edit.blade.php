@extends('layouts.student')

@section('title', 'Profil Mahasiswa')

@section('content')

    {{-- Page Heading --}}
    <div class="mb-8">
        <p class="text-sm font-semibold uppercase tracking-wider text-deep-teal">
            Pengaturan Akun
        </p>

        <h1 class="mt-2 font-heading text-3xl font-extrabold text-text-main">
            Profil Mahasiswa
        </h1>

        <p class="mt-2 text-sm text-text-muted">
            Kelola informasi pribadi dan akademik akun Gradexia kamu.
        </p>
    </div>


    {{-- Success Notification --}}
    @if (session('success'))
        <div class="mb-6 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            <span class="font-bold">✓</span>
            {{ session('success') }}
        </div>
    @endif


    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="mb-2 font-bold">
                Ada data yang perlu diperbaiki:
            </p>

            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-3">

        {{-- Main Form --}}
        <div class="xl:col-span-2">

            <x-ui.card padding="lg">

                <div class="mb-7">
                    <h2 class="font-heading text-lg font-bold">
                        Informasi Mahasiswa
                    </h2>

                    <p class="mt-1 text-sm text-text-muted">
                        Pastikan informasi yang kamu masukkan benar.
                    </p>
                </div>

                <form action="{{ route('account.profile.update') }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="space-y-6">

                        {{-- Nama --}}
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-text-main">
                                Nama Lengkap
                            </label>

                            <input type="text" value="{{ auth()->user()->name }}" disabled
                                class="w-full cursor-not-allowed rounded-xl border border-border bg-gray-100 px-4 py-3 text-sm text-text-muted" />

                            <p class="text-xs text-text-muted">
                                Nama berasal dari informasi akun dan tidak dapat diubah di sini.
                            </p>
                        </div>


                        {{-- NIM --}}
                        <x-ui.input label="Nomor Induk Mahasiswa (NIM)" name="student_number"
                            placeholder="Masukkan NIM kamu" :value="$profile?->student_number" required />


                        {{-- Program Studi --}}
                        <div class="space-y-2">

                            <label for="study_program_id" class="block text-sm font-semibold text-text-main">
                                Program Studi
                                <span class="text-danger">*</span>
                            </label>

                            <select id="study_program_id" name="study_program_id" required
                                class="w-full rounded-xl border bg-white px-4 py-3 text-sm text-text-main transition focus:border-primary focus:outline-none focus:ring-4 focus:ring-soft-mint
                                {{ $errors->has('study_program_id') ? 'border-danger' : 'border-border' }}">

                                <option value="">Pilih Program Studi</option>

                                @foreach ($studyPrograms->groupBy('department.name') as $departmentName => $programs)
                                    <optgroup label="{{ $departmentName }}">

                                        @foreach ($programs as $program)
                                            <option value="{{ $program->id }}" @selected(old('study_program_id', $profile?->study_program_id) == $program->id)>
                                                {{ $program->name }}
                                                @if ($program->degree)
                                                    ({{ $program->degree }})
                                                @endif
                                            </option>
                                        @endforeach

                                    </optgroup>
                                @endforeach

                            </select>

                            @error('study_program_id')
                                <p class="text-xs text-danger">{{ $message }}</p>
                            @enderror

                        </div>


                        {{-- Phone --}}
                        <x-ui.input label="Nomor Telepon" name="phone" type="tel" placeholder="Contoh: 08xxxxxxxxxx"
                            :value="$profile?->phone" hint="Gunakan nomor telepon yang masih aktif." />


                        {{-- Enrollment Year --}}
                        <x-ui.input label="Tahun Masuk" name="enrollment_year" type="number" placeholder="Contoh: 2026"
                            :value="$profile?->enrollment_year" />

                    </div>


                    {{-- Actions --}}
                    <div class="mt-8 flex flex-col-reverse gap-3 border-t border-border pt-6 sm:flex-row sm:justify-end">

                        <a href="{{ route('account.dashboard') }}"
                            class="rounded-xl border border-border px-6 py-3 text-center text-sm font-semibold text-text-main transition hover:bg-background">
                            Kembali
                        </a>

                        <x-ui.button type="submit">
                            Simpan Perubahan
                        </x-ui.button>

                    </div>

                </form>

            </x-ui.card>

        </div>


        {{-- Profile Summary --}}
        <div class="space-y-6">

            <x-ui.card>

                <div class="flex items-center gap-3">

                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-full bg-soft-mint font-heading text-xl font-bold text-deep-teal">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <div class="min-w-0">
                        <h3 class="truncate font-heading font-bold text-text-main">
                            {{ auth()->user()->name }}
                        </h3>

                        <p class="text-xs text-text-muted">
                            Mahasiswa Gradexia
                        </p>
                    </div>

                </div>

                <div class="mt-6 border-t border-border pt-5">

                    <div class="flex items-center justify-between">
                        <p class="text-sm font-semibold text-text-main">
                            Kelengkapan Profil
                        </p>

                        <p class="text-sm font-bold text-deep-teal">
                            {{ $profileProgress }}%
                        </p>
                    </div>

                    <div class="mt-3 h-2 overflow-hidden rounded-full bg-gray-100">
                        <div class="h-full rounded-full bg-primary transition-all duration-500"
                            style="width: {{ $profileProgress }}%"></div>
                    </div>

                    <p class="mt-3 text-xs leading-relaxed text-text-muted">
                        {{ $completedFields }} dari 4 informasi profil sudah dilengkapi.
                    </p>

                </div>

            </x-ui.card>


            <x-ui.card>

                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-soft-mint text-deep-teal">
                    <span class="text-lg">ⓘ</span>
                </div>

                <h3 class="mt-4 font-heading font-bold text-text-main">
                    Mengapa profil perlu dilengkapi?
                </h3>

                <p class="mt-2 text-sm leading-relaxed text-text-muted">
                    Informasi akademik membantu Gradexia mengenali identitas mahasiswa dan mendukung aktivitas marketplace
                    di lingkungan kampus.
                </p>

            </x-ui.card>

        </div>

    </div>

@endsection
