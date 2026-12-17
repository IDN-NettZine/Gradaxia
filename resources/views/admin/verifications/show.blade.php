@extends('admin.layouts.app')

@section('content')

    <div class="admin-content">

        {{-- Notifikasi --}}
        @if (session('success'))
            <div style="padding: 14px 18px; background: #E8F8F6; color: #087F83; border-radius: 10px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div style="padding: 14px 18px; background: #FEF2F2; color: #DC2626; border-radius: 10px; margin-bottom: 20px;">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div style="padding: 14px 18px; background: #FEF2F2; color: #DC2626; border-radius: 10px; margin-bottom: 20px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        {{-- Header --}}
        <div style="margin-bottom: 24px;">
            <a href="{{ route('admin.verifications.index') }}" style="color: #087F83; text-decoration: none;">
                ← Kembali ke daftar verifikasi
            </a>

            <h1 style="margin-top: 16px;">Detail Verifikasi Mahasiswa</h1>

            <p style="color: #6B7D82;">
                Periksa informasi mahasiswa dan dokumen KTM sebelum mengambil keputusan.
            </p>
        </div>


        {{-- Informasi Mahasiswa --}}
        <div class="admin-card" style="padding: 24px; margin-bottom: 24px;">

            <h2>Informasi Mahasiswa</h2>

            <div style="margin-top: 20px; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px;">

                <div>
                    <small>Nama Lengkap</small>
                    <p>{{ $verification->user->name ?? '-' }}</p>
                </div>

                <div>
                    <small>NIM</small>
                    <p>{{ $verification->user->studentProfile->student_number ?? '-' }}</p>
                </div>

                <div>
                    <small>Program Studi</small>
                    <p>{{ $verification->user->studentProfile->studyProgram->name ?? '-' }}</p>
                </div>

                <div>
                    <small>Email Kampus</small>
                    <p>{{ $verification->campus_email ?? '-' }}</p>
                </div>

                <div>
                    <small>Tahun Masuk</small>
                    <p>{{ $verification->user->studentProfile->enrollment_year ?? '-' }}</p>
                </div>

                <div>
                    <small>Nomor Telepon</small>
                    <p>{{ $verification->user->studentProfile->phone ?? '-' }}</p>
                </div>

            </div>
        </div>


        {{-- Status Verifikasi --}}
        <div class="admin-card" style="padding: 24px; margin-bottom: 24px;">

            <h2>Status Verifikasi</h2>

            <div style="margin-top: 20px; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px;">

                <div>
                    <small>Verifikasi Email Kampus</small>

                    <p>
                        @if ($verification->campus_email_verified_at)
                            <span style="color: #087F83;">Terverifikasi</span>
                        @else
                            <span style="color: #D97706;">Belum Terverifikasi</span>
                        @endif
                    </p>
                </div>

                <div>
                    <small>Status KTM</small>
                    <p>{{ ucfirst(str_replace('_', ' ', $verification->status)) }}</p>
                </div>

                <div>
                    <small>Tanggal Pengajuan</small>
                    <p>{{ $verification->created_at?->format('d M Y, H:i') ?? '-' }}</p>
                </div>

                <div>
                    <small>Tanggal Ditinjau</small>
                    <p>{{ $verification->reviewed_at?->format('d M Y, H:i') ?? '-' }}</p>
                </div>

            </div>

            @if ($verification->rejection_reason)
                <div style="margin-top: 20px;">
                    <small>Alasan Penolakan</small>
                    <p>{{ $verification->rejection_reason }}</p>
                </div>
            @endif

        </div>


        {{-- Dokumen KTM --}}
        <div class="admin-card" style="padding: 24px; margin-bottom: 24px;">

            <h2>Dokumen Kartu Tanda Mahasiswa</h2>

            <div style="margin-top: 20px;">

                @if ($verification->ktm_path)

                    <p>Dokumen KTM telah diunggah.</p>

                    <div style="margin-top: 16px;">
                        <a href="{{ route('admin.verifications.ktm', $verification->id) }}" target="_blank"
                            rel="noopener noreferrer" style="color: #087F83; font-weight: 600;">
                            Lihat Dokumen KTM →
                        </a>
                    </div>

                @else

                    <p style="color: #D97706;">
                        Mahasiswa belum mengunggah dokumen KTM.
                    </p>

                @endif

            </div>

        </div>


        {{-- Aksi Verifikasi --}}
        @if ($verification->status === 'pending')

            <div class="admin-card" style="padding: 24px; margin-top: 24px;">

                <h2>Keputusan Verifikasi</h2>

                <p style="color: #6B7D82; margin-top: 8px;">
                    Pastikan seluruh informasi mahasiswa dan dokumen KTM sudah diperiksa.
                </p>


                {{-- Approve --}}
                <form action="{{ route('admin.verifications.approve', $verification->id) }}" method="POST"
                    style="margin-top: 20px;" onsubmit="return confirm('Yakin ingin menyetujui verifikasi mahasiswa ini?')">
                    @csrf

                    <button type="submit" @disabled(!$verification->campus_email_verified_at || !$verification->ktm_path)
                        style="background: #087F83; color: white; padding: 12px 22px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">
                        Setujui Pengajuan
                    </button>

                    @if (!$verification->campus_email_verified_at)
                        <p style="color: #D97706; margin-top: 10px;">
                            Email kampus belum diverifikasi.
                        </p>
                    @endif

                    @if (!$verification->ktm_path)
                        <p style="color: #D97706; margin-top: 5px;">
                            Dokumen KTM belum tersedia.
                        </p>
                    @endif

                </form>


                {{-- Reject --}}
                <div style="margin-top: 28px; padding-top: 24px; border-top: 1px solid #E7ECEC;">

                    <h3>Tolak Pengajuan</h3>

                    <form action="{{ route('admin.verifications.reject', $verification->id) }}" method="POST"
                        style="margin-top: 16px;" onsubmit="return confirm('Yakin ingin menolak pengajuan ini?')">
                        @csrf

                        <label for="rejection_reason">
                            Alasan Penolakan
                        </label>

                        <textarea id="rejection_reason" name="rejection_reason" rows="4" minlength="10" maxlength="1000"
                            required placeholder="Jelaskan alasan pengajuan ditolak..."
                            style="display: block; width: 100%; margin-top: 8px; padding: 12px; border: 1px solid #E7ECEC; border-radius: 8px; resize: vertical;">{{ old('rejection_reason') }}</textarea>

                        <button type="submit"
                            style="margin-top: 14px; background: #DC2626; color: white; padding: 12px 22px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">
                            Tolak Pengajuan
                        </button>

                    </form>

                </div>

            </div>

        @else

            {{-- Informasi Jika Sudah Diproses --}}
            <div class="admin-card" style="padding: 24px; margin-top: 24px;">

                <h2>Pengajuan Sudah Diproses</h2>

                <p style="margin-top: 10px;">
                    Status:
                    <strong>{{ ucfirst($verification->status) }}</strong>
                </p>

                <p style="color: #6B7D82; margin-top: 8px;">
                    Diproses pada:
                    {{ $verification->reviewed_at?->format('d M Y, H:i') ?? '-' }}
                </p>

            </div>

        @endif

    </div>

@endsection