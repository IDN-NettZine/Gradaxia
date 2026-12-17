@extends('layouts.student')

@section('title', 'Verifikasi Mahasiswa')

@section('content')

    <div class="mb-8">
        <p class="text-sm font-semibold uppercase tracking-wider text-deep-teal">
            Pengaturan Akun
        </p>

        <h1 class="mt-2 font-heading text-3xl font-extrabold">
            Verifikasi Mahasiswa
        </h1>

        <p class="mt-2 text-sm text-text-muted">
            Lengkapi proses verifikasi untuk membuktikan identitasmu sebagai mahasiswa PCR.
        </p>
    </div>

    {{-- Success Message --}}
    @if (session('success'))
        <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error Message --}}
    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="mb-2 font-bold">Periksa kembali data berikut:</p>

            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-3">

        {{-- Main Content --}}
        <div class="space-y-6 xl:col-span-2">

            {{-- Form Pengajuan --}}
            <x-ui.card padding="lg">

                <div class="mb-6">
                    <h2 class="font-heading text-lg font-bold">
                        Formulir Verifikasi
                    </h2>

                    <p class="mt-1 text-sm text-text-muted">
                        Masukkan email kampus dan unggah KTM yang valid.
                    </p>
                </div>

                <form action="{{ route('account.verification.store') }}" method="POST" enctype="multipart/form-data">

                    @csrf

                    <div class="space-y-6">

                        <x-ui.input label="Email Mahasiswa PCR" name="campus_email" type="email"
                            placeholder="nama@mahasiswa.pcr.ac.id" :value="old('campus_email', $verification?->campus_email)" required
                            hint="Gunakan email dengan domain @mahasiswa.pcr.ac.id." />

                        <div class="space-y-2">

                            <label for="ktm" class="block text-sm font-semibold text-text-main">
                                Kartu Tanda Mahasiswa (KTM)

                                @if (!$verification?->ktm_path)
                                    <span class="text-danger">*</span>
                                @endif
                            </label>

                            <input id="ktm" name="ktm" type="file" accept=".jpg,.jpeg,.png,.pdf"
                                class="block w-full rounded-xl border border-border bg-white text-sm text-text-muted file:mr-4 file:border-0 file:bg-soft-mint file:px-4 file:py-3 file:font-semibold file:text-deep-teal hover:file:bg-[#d5f2ee]" />

                            <p class="text-xs text-text-muted">
                                Format JPG, PNG, atau PDF. Ukuran maksimal 5 MB.
                            </p>

                            @if ($verification?->ktm_path)
                                <p class="text-xs font-medium text-success">
                                    Dokumen KTM sudah pernah diunggah.
                                    Upload file baru jika ingin menggantinya.
                                </p>
                            @endif

                            @error('ktm')
                                <p class="text-xs text-danger">{{ $message }}</p>
                            @enderror

                        </div>

                    </div>

                    <div class="mt-8 flex flex-col-reverse gap-3 border-t border-border pt-6 sm:flex-row sm:justify-end">

                        <a href="{{ route('account.dashboard') }}"
                            class="rounded-xl border border-border px-6 py-3 text-center text-sm font-semibold hover:bg-background">
                            Kembali
                        </a>

                        <x-ui.button type="submit">
                            {{ $verification?->campus_email_verified_at ? 'Perbarui Data' : 'Kirim Pengajuan & OTP' }}
                        </x-ui.button>

                    </div>

                </form>

            </x-ui.card>


            {{-- Form OTP --}}
            @if ($verification?->campus_email && !$verification?->campus_email_verified_at)

                <x-ui.card padding="lg">

                    <div class="mb-6">
                        <div class="flex items-center gap-2">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-soft-mint text-deep-teal">
                                ✉
                            </span>

                            <div>
                                <h2 class="font-heading text-lg font-bold">
                                    Konfirmasi Email Kampus
                                </h2>

                                <p class="text-xs text-text-muted">
                                    Masukkan kode OTP yang dikirim ke emailmu.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mb-5 rounded-xl bg-soft-mint p-4">
                        <p class="text-xs text-text-muted">
                            Kode dikirim ke:
                        </p>

                        <p class="mt-1 break-all text-sm font-bold text-deep-teal">
                            {{ $verification->campus_email }}
                        </p>
                    </div>

                    @if ($verification->campus_email_otp_hash)
                        <form action="{{ route('account.verification.otp') }}" method="POST">

                            @csrf

                            <div class="space-y-2">

                                <label for="otp" class="block text-sm font-semibold text-text-main">
                                    Kode OTP 6 Digit
                                </label>

                                <input id="otp" name="otp" type="text" inputmode="numeric"
                                    autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="000000"
                                    required
                                    class="w-full rounded-xl border border-border bg-white px-4 py-3 text-center text-2xl font-bold tracking-[0.5em] text-deep-teal outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20" />

                                <p class="text-xs text-text-muted">
                                    Kode OTP berlaku selama 5 menit.
                                </p>

                            </div>

                            <div class="mt-6">
                                <x-ui.button type="submit" class="w-full">
                                    Verifikasi Email
                                </x-ui.button>
                            </div>

                        </form>
                    @else
                        <p class="text-sm text-text-muted">
                            Belum ada kode OTP aktif. Silakan minta kode baru.
                        </p>
                    @endif

                    {{-- Resend OTP --}}
                    <div class="mt-5 border-t border-border pt-5">

                        <p class="mb-3 text-xs text-text-muted">
                            Tidak menerima email? Periksa folder spam atau kirim ulang kode.
                        </p>

                        <form action="{{ route('account.verification.otp.resend') }}" method="POST">

                            @csrf

                            <button type="submit"
                                class="w-full rounded-xl border border-border px-4 py-3 text-sm font-semibold text-deep-teal transition hover:bg-soft-mint">
                                Kirim Ulang OTP
                            </button>

                        </form>

                    </div>

                </x-ui.card>

            @endif

        </div>


        {{-- Sidebar Information --}}
        <div class="space-y-6">

            {{-- Status Verifikasi Email --}}
            <x-ui.card>

                <h3 class="font-heading font-bold">
                    Status Email Kampus
                </h3>

                <div class="mt-4">

                    @if ($verification?->campus_email_verified_at)
                        <x-ui.badge variant="success">
                            Email Terverifikasi
                        </x-ui.badge>

                        <p class="mt-3 text-sm leading-relaxed text-text-muted">
                            Email kampus berhasil dikonfirmasi melalui kode OTP.
                        </p>

                        <p class="mt-2 text-xs text-text-muted">
                            Dikonfirmasi:
                            {{ $verification->campus_email_verified_at->format('d M Y, H:i') }}
                        </p>
                    @elseif ($verification?->campus_email)
                        <x-ui.badge variant="warning">
                            Menunggu Konfirmasi
                        </x-ui.badge>

                        <p class="mt-3 text-sm leading-relaxed text-text-muted">
                            Email kampus belum dikonfirmasi. Masukkan kode OTP yang dikirim ke emailmu.
                        </p>
                    @else
                        <x-ui.badge variant="default">
                            Belum Diajukan
                        </x-ui.badge>

                        <p class="mt-3 text-sm leading-relaxed text-text-muted">
                            Kamu belum memasukkan email kampus.
                        </p>
                    @endif

                </div>

            </x-ui.card>


            {{-- Status KTM --}}
            <x-ui.card>

                <h3 class="font-heading font-bold">
                    Status Pemeriksaan KTM
                </h3>

                @php
                    $status = $verification?->status ?? 'not_submitted';

                    $statusLabels = [
                        'not_submitted' => 'Belum Diajukan',
                        'pending' => 'Menunggu Pemeriksaan',
                        'approved' => 'Disetujui',
                        'rejected' => 'Ditolak',
                    ];

                    $statusVariants = [
                        'not_submitted' => 'default',
                        'pending' => 'warning',
                        'approved' => 'success',
                        'rejected' => 'danger',
                    ];
                @endphp

                <div class="mt-4">

                    <x-ui.badge :variant="$statusVariants[$status] ?? 'default'">
                        {{ $statusLabels[$status] ?? 'Status Tidak Dikenal' }}
                    </x-ui.badge>

                </div>

                <p class="mt-3 text-sm leading-relaxed text-text-muted">

                    @if ($status === 'approved')
                        Identitas mahasiswa kamu telah disetujui administrator.
                    @elseif ($status === 'pending')
                        Dokumen KTM sedang menunggu pemeriksaan administrator.
                    @elseif ($status === 'rejected')
                        Pengajuan ditolak. Perhatikan alasan penolakan sebelum mengirim ulang.
                    @else
                        Kamu belum mengirim pengajuan verifikasi.
                    @endif

                </p>

                @if ($verification?->rejection_reason)
                    <div class="mt-4 rounded-xl bg-red-50 p-3">

                        <p class="text-xs font-bold text-red-700">
                            Alasan Penolakan
                        </p>

                        <p class="mt-1 text-sm text-red-600">
                            {{ $verification->rejection_reason }}
                        </p>

                    </div>
                @endif

            </x-ui.card>


            {{-- Informasi Penting --}}
            <x-ui.card>

                <h3 class="font-heading font-bold">
                    Informasi Penting
                </h3>

                <ul class="mt-4 space-y-3 text-sm leading-relaxed text-text-muted">

                    <li class="flex gap-2">
                        <span class="text-primary">•</span>
                        Gunakan email mahasiswa PCR yang aktif.
                    </li>

                    <li class="flex gap-2">
                        <span class="text-primary">•</span>
                        Kode OTP berlaku selama 5 menit.
                    </li>

                    <li class="flex gap-2">
                        <span class="text-primary">•</span>
                        Pastikan foto KTM terbaca dengan jelas.
                    </li>

                    <li class="flex gap-2">
                        <span class="text-primary">•</span>
                        Jangan mengunggah KTM milik orang lain.
                    </li>

                    <li class="flex gap-2">
                        <span class="text-primary">•</span>
                        Persetujuan akhir tetap dilakukan administrator.
                    </li>

                </ul>

            </x-ui.card>

        </div>

    </div>

@endsection
