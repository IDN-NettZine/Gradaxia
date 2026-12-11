<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Mahasiswa - Gradexia</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F8FAFA] text-[#182B30]">

    <nav class="border-b border-gray-200 bg-white px-6 py-4">
        <div class="mx-auto max-w-4xl">
            <a href="{{ route('account.dashboard') }}"
                class="text-xl font-bold text-[#087F83]">
                Gradexia
            </a>
        </div>
    </nav>

    <main class="mx-auto max-w-4xl px-6 py-10">

        <div class="mb-8">
            <p class="text-sm font-medium text-[#087F83]">
                PENGATURAN AKUN
            </p>

            <h1 class="mt-2 text-3xl font-bold">
                Profil Mahasiswa
            </h1>

            <p class="mt-2 text-gray-500">
                Lengkapi informasi akademik agar akun Gradexia
                memiliki identitas mahasiswa yang jelas.
            </p>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

            @if ($errors->any())
            <div class="mb-6 rounded-lg bg-red-50 p-4 text-sm text-red-700">
                <p class="mb-2 font-semibold">
                    Ada data yang perlu diperbaiki:
                </p>

                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('account.profile.update') }}"
                method="POST">

                @csrf
                @method('PUT')

                <div class="space-y-6">

                    <div>
                        <label class="mb-2 block text-sm font-semibold">
                            Nama Mahasiswa
                        </label>

                        <input type="text"
                            value="{{ auth()->user()->name }}"
                            disabled
                            class="w-full rounded-lg border border-gray-200 bg-gray-100 px-4 py-3 text-gray-500">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold">
                            NIM
                        </label>

                        <input type="text"
                            name="student_number"
                            value="{{ old('student_number', $profile?->student_number) }}"
                            placeholder="Masukkan NIM"
                            required
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none focus:border-[#08BDB5]">

                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold">
                            Program Studi
                        </label>

                        <select name="study_program_id"
                            required
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 outline-none focus:border-[#08BDB5]">

                            <option value="">Pilih Program Studi</option>

                            @foreach ($studyPrograms->groupBy('department.name') as $departmentName => $programs)

                            <optgroup label="{{ $departmentName }}">

                                @foreach ($programs as $program)

                                <option value="{{ $program->id }}"
                                    @selected(old( 'study_program_id' ,
                                    $profile?->study_program_id
                                    ) == $program->id)>

                                    {{ $program->name }}
                                    ({{ $program->degree }})

                                </option>

                                @endforeach

                            </optgroup>

                            @endforeach

                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold">
                            Nomor Telepon
                        </label>

                        <input type="tel"
                            name="phone"
                            value="{{ old('phone', $profile?->phone) }}"
                            placeholder="Contoh: 08xxxxxxxxxx"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none focus:border-[#08BDB5]">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold">
                            Tahun Masuk
                        </label>

                        <input type="number"
                            name="enrollment_year"
                            value="{{ old('enrollment_year', $profile?->enrollment_year) }}"
                            placeholder="Contoh: 2026"
                            min="2000"
                            max="{{ date('Y') + 1 }}"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none focus:border-[#08BDB5]">
                    </div>

                </div>

                <div class="mt-8 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">

                    <a href="{{ route('account.dashboard') }}"
                        class="rounded-lg border border-gray-300 px-6 py-3 text-center font-medium hover:bg-gray-50">
                        Kembali
                    </a>

                    <button type="submit"
                        class="rounded-lg bg-[#087F83] px-6 py-3 font-semibold text-white transition hover:bg-[#06696D]">
                        Simpan Profil
                    </button>

                </div>

            </form>

        </div>

    </main>

</body>

</html>