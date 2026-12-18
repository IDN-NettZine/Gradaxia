@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')
@section('page-heading', 'Dashboard')

@section('content')

    {{-- WELCOME --}}
    <div class="admin-welcome">
        <div>
            <div class="admin-eyebrow">OVERVIEW</div>

            <h1>
                Selamat datang, {{ auth()->user()->name }}!
            </h1>

            <p>
                Berikut ringkasan aktivitas dan pengelolaan Gradexia hari ini.
            </p>
        </div>

        <div class="admin-welcome-logo">
            <img src="{{ asset('img/Logo_aja.png') }}" alt="Logo Gradexia">
        </div>
    </div>

    {{-- STATISTICS --}}
    <div class="admin-section-heading">
        <div>
            <h3>Ringkasan Statistik</h3>
            <p>Informasi umum platform Gradexia.</p>
        </div>

        <span class="admin-live-indicator">
            <span></span> Data terbaru
        </span>
    </div>

    <div class="admin-stat-grid">

        <div class="admin-stat-card">
            <div class="admin-stat-top">
                <div class="admin-stat-icon teal">♙</div>
                <span class="admin-stat-label">TOTAL PENGGUNA</span>
            </div>

            <h2>{{ number_format($totalStudents) }}</h2>
            <p>Pengguna dengan role buyer dan seller</p>
        </div>

        <div class="admin-stat-card">
            <div class="admin-stat-top">
                <div class="admin-stat-icon orange">◷</div>
                <span class="admin-stat-label">PENDING REVIEW</span>
            </div>

            <h2>{{ number_format($pendingVerifications) }}</h2>
            <p>Pengajuan menunggu pemeriksaan</p>
        </div>

        <div class="admin-stat-card">
            <div class="admin-stat-top">
                <div class="admin-stat-icon green">✓</div>
                <span class="admin-stat-label">DISETUJUI</span>
            </div>

            <h2>{{ number_format($approvedVerifications) }}</h2>
            <p>Pengajuan yang telah disetujui</p>
        </div>

    </div>

    {{-- RECENT VERIFICATIONS --}}
    <div class="admin-panel admin-verification-panel">

        <div class="admin-panel-heading">
            <div>
                <h3>Pengajuan Verifikasi Mahasiswa</h3>
                <p>Daftar pengajuan terbaru yang masuk ke Gradexia.</p>
            </div>

            <a href="{{ route('admin.verifications.index') }}" class="admin-view-all">
                Lihat Semua →
            </a>
        </div>

        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Mahasiswa</th>
                        <th>NIM</th>
                        <th>Program Studi</th>
                        <th>Email Kampus</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($recentVerifications as $verification)
                        <tr>
                            <td>
                                <strong>
                                    {{ $verification->user?->name ?? 'Pengguna tidak ditemukan' }}
                                </strong>
                            </td>

                            <td>
                                {{ $verification->user?->studentProfile?->student_number ?? '-' }}
                            </td>

                            <td>
                                {{ $verification->user?->studentProfile?->studyProgram?->name ?? '-' }}
                            </td>

                            <td>
                                {{ $verification->campus_email ?? '-' }}
                            </td>

                            <td>
                                @switch($verification->status)
                                    @case('pending')
                                        <span class="admin-status pending">Pending</span>
                                    @break

                                    @case('approved')
                                        <span class="admin-status approved">Disetujui</span>
                                    @break

                                    @case('rejected')
                                        <span class="admin-status rejected">Ditolak</span>
                                    @break

                                    @default
                                        <span class="admin-status neutral">Belum diajukan</span>
                                @endswitch
                            </td>

                            <td>
                                <a href="{{ route('admin.verifications.show', $verification->id) }}"
                                    class="admin-detail-link">
                                    Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="admin-empty-state">
                                    <strong>Belum ada pengajuan verifikasi.</strong>
                                    <p>Data pengajuan mahasiswa akan muncul di sini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="admin-table-footer">
                Menampilkan maksimal 8 pengajuan terbaru.
            </div>
        </div>

        {{-- LOWER CONTENT --}}
        <div class="admin-bottom-grid">

            <div class="admin-panel">
                <div class="admin-panel-heading">
                    <div>
                        <h3>Manajemen Verifikasi</h3>
                        <p>Pengelolaan identitas mahasiswa Gradexia.</p>
                    </div>

                    <span class="admin-panel-icon">✓</span>
                </div>

                <div class="admin-panel-content">
                    <div class="admin-info-row">
                        <span>Status pengajuan</span>
                        <strong>{{ number_format($pendingVerifications) }} menunggu</strong>
                    </div>

                    <div class="admin-info-row">
                        <span>Dokumen identitas</span>
                        <strong>KTM Mahasiswa</strong>
                    </div>

                    <div class="admin-info-row">
                        <span>Metode verifikasi</span>
                        <strong>Email + KTM</strong>
                    </div>

                    <div class="admin-info-row">
                        <span>Pengajuan ditolak</span>
                        <strong>{{ number_format($rejectedVerifications) }}</strong>
                    </div>
                </div>
            </div>

            <div class="admin-panel admin-quick-panel">
                <div class="admin-panel-heading">
                    <div>
                        <h3>Informasi Sistem</h3>
                        <p>Ringkasan pengelolaan platform.</p>
                    </div>

                    <span class="admin-panel-icon">i</span>
                </div>

                <div class="admin-system-info">
                    <div class="admin-system-dot"></div>

                    <div>
                        <strong>Gradexia Administration</strong>
                        <p>Panel administrasi berhasil dimuat.</p>
                    </div>
                </div>

                <div class="admin-system-footer">
                    Sistem pengelolaan marketplace mahasiswa PCR.
                </div>
            </div>

        </div>

    @endsection
