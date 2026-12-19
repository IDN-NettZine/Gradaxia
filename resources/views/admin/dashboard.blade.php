
@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-heading', 'Dashboard')

@section('content')

    @php
        // Statistik verifikasi
        $totalVerifications = $approvedVerifications + $pendingVerifications + $rejectedVerifications;

        $approvedPercent = $totalVerifications > 0
            ? round(($approvedVerifications / $totalVerifications) * 100)
            : 0;

        $approvedArc = $totalVerifications > 0
            ? ($approvedVerifications / $totalVerifications) * 100
            : 0;

        $pendingArc = $totalVerifications > 0
            ? ($pendingVerifications / $totalVerifications) * 100
            : 0;

        $rejectedArc = $totalVerifications > 0
            ? ($rejectedVerifications / $totalVerifications) * 100
            : 0;

        // Grafik pesanan
        $maxOrders = max(1, $ordersChart->max('total'));

        // Grafik pengguna
        $maxUsers = max(1, $userGrowthChart->max('total'));
        $totalNewUsers = $userGrowthChart->sum('total');

        // Status pesanan
        $orderStatusLabels = [
            'pending' => [
                'label' => 'Pending',
                'class' => 'bg-[#FFF3E2] text-[#C48424]',
            ],
            'confirmed' => [
                'label' => 'Dikonfirmasi',
                'class' => 'bg-[#E8F8F6] text-[#087F83]',
            ],
            'ready_for_meetup' => [
                'label' => 'Siap Meetup',
                'class' => 'bg-[#E8F0FF] text-[#4775C5]',
            ],
            'completed' => [
                'label' => 'Selesai',
                'class' => 'bg-[#E6F7ED] text-[#15945C]',
            ],
            'cancelled' => [
                'label' => 'Dibatalkan',
                'class' => 'bg-[#FDECEC] text-[#D44D4D]',
            ],
        ];

        // Status laporan
        $reportStatusLabels = [
            'pending' => [
                'label' => 'Pending',
                'class' => 'bg-[#FFF3E2] text-[#C48424]',
            ],
            'reviewed' => [
                'label' => 'Ditinjau',
                'class' => 'bg-[#E8F8F6] text-[#087F83]',
            ],
            'resolved' => [
                'label' => 'Diselesaikan',
                'class' => 'bg-[#E6F7ED] text-[#15945C]',
            ],
            'rejected' => [
                'label' => 'Ditolak',
                'class' => 'bg-[#FDECEC] text-[#D44D4D]',
            ],
        ];
    @endphp

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="mb-5 flex items-center gap-3 rounded-2xl border border-[#C6EAE4] bg-[#E8F8F6] px-5 py-3.5 text-sm font-medium text-[#087F83]">
            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#087F83] text-xs font-bold text-white">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-5 flex items-center gap-3 rounded-2xl border border-[#F5C6C6] bg-[#FDECEC] px-5 py-3.5 text-sm font-medium text-[#D44D4D]">
            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#D44D4D] text-xs font-bold text-white">!</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- TOP HEADER --}}
    <div class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <div class="mb-1.5 inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.18em] text-[#087F83]">
                <span class="h-1.5 w-1.5 rounded-full bg-[#08BDB5]"></span>
                Overview
            </div>

            <h1 class="text-3xl font-extrabold tracking-tight text-[#182B30]">
                Selamat datang, {{ auth()->user()->name }}!
            </h1>

            <p class="mt-1.5 text-sm text-[#89999C]">
                Berikut ringkasan aktivitas dan pengelolaan Gradexia hari ini.
            </p>
        </div>

        <div class="flex shrink-0 items-center gap-2.5">
            <a href="{{ route('admin.verifications.index', ['status' => 'pending']) }}"
                class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#087F83] to-[#044B4E] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:opacity-95">
                <span>•</span>
                Cek Pending
            </a>

            <a href="{{ route('admin.verifications.index') }}"
                class="inline-flex items-center gap-2 rounded-full border border-[#E7ECEC] bg-white px-5 py-2.5 text-sm font-semibold text-[#182B30] transition hover:bg-[#F8FAFA]">
                Semua Verifikasi
            </a>
        </div>
    </div>

    {{-- STATISTICS GRID: VERIFIKASI --}}
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        {{-- Total Pengguna --}}
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#08BDB5] via-[#087F83] to-[#044B4E] p-6 text-white shadow-sm">
            <div class="pointer-events-none absolute -right-10 -top-10 h-32 w-32 rounded-full bg-white/10 blur-2xl"></div>

            <div class="relative z-10">
                <div class="mb-4 flex items-center justify-between">
                    <span class="text-sm font-medium text-white/90">Total Pengguna</span>
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-sm font-bold text-[#087F83]">♙</span>
                </div>

                <div class="text-4xl font-extrabold tracking-tight">
                    {{ number_format($totalStudents) }}
                </div>

                <div class="mt-3 flex items-center gap-2 text-xs text-white/80">
                    <span class="rounded-full bg-white/15 px-2 py-0.5 font-semibold text-white">Live</span>
                    <span>Role buyer dan seller</span>
                </div>
            </div>
        </div>

        {{-- Pending --}}
        <a href="{{ route('admin.verifications.index', ['status' => 'pending']) }}"
            class="group rounded-3xl border border-[#E7ECEC] bg-white p-6 transition hover:border-[#08BDB5]/50">
            <div class="mb-4 flex items-center justify-between">
                <span class="text-sm font-semibold text-[#182B30]">Pending Review</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-full border border-[#E7ECEC] text-sm text-[#182B30] transition group-hover:border-[#08BDB5]/40 group-hover:bg-[#E8F8F6] group-hover:text-[#087F83]">↗</span>
            </div>

            <div class="text-4xl font-extrabold tracking-tight text-[#182B30]">
                {{ number_format($pendingVerifications) }}
            </div>

            <div class="mt-3 flex items-center gap-2 text-xs text-[#89999C]">
                <span class="rounded-full bg-[#FFF3E2] px-2 py-0.5 font-semibold text-[#C48424]">Pending</span>
                <span>Menunggu pemeriksaan</span>
            </div>
        </a>

        {{-- Disetujui --}}
        <a href="{{ route('admin.verifications.index', ['status' => 'approved']) }}"
            class="group rounded-3xl border border-[#E7ECEC] bg-white p-6 transition hover:border-[#08BDB5]/50">
            <div class="mb-4 flex items-center justify-between">
                <span class="text-sm font-semibold text-[#182B30]">Disetujui</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-full border border-[#E7ECEC] text-sm text-[#182B30] transition group-hover:border-[#08BDB5]/40 group-hover:bg-[#E8F8F6] group-hover:text-[#087F83]">↗</span>
            </div>

            <div class="text-4xl font-extrabold tracking-tight text-[#182B30]">
                {{ number_format($approvedVerifications) }}
            </div>

            <div class="mt-3 flex items-center gap-2 text-xs text-[#89999C]">
                <span class="rounded-full bg-[#E6F7ED] px-2 py-0.5 font-semibold text-[#15945C]">Verified</span>
                <span>Pengajuan disetujui</span>
            </div>
        </a>

        {{-- Ditolak --}}
        <a href="{{ route('admin.verifications.index', ['status' => 'rejected']) }}"
            class="group rounded-3xl border border-[#E7ECEC] bg-white p-6 transition hover:border-[#08BDB5]/50">
            <div class="mb-4 flex items-center justify-between">
                <span class="text-sm font-semibold text-[#182B30]">Ditolak</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-full border border-[#E7ECEC] text-sm text-[#182B30] transition group-hover:border-[#08BDB5]/40 group-hover:bg-[#E8F8F6] group-hover:text-[#087F83]">↗</span>
            </div>

            <div class="text-4xl font-extrabold tracking-tight text-[#182B30]">
                {{ number_format($rejectedVerifications) }}
            </div>

            <div class="mt-3 flex items-center gap-2 text-xs text-[#89999C]">
                <span class="rounded-full bg-[#FDECEC] px-2 py-0.5 font-semibold text-[#D44D4D]">Rejected</span>
                <span>Pengajuan ditolak</span>
            </div>
        </a>
    </div>

    {{-- MIDDLE BENTO ROW --}}
    <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-12">

        {{-- Progress Verifikasi --}}
        <div class="flex flex-col justify-between rounded-3xl border border-[#E7ECEC] bg-white p-6 md:col-span-2 xl:col-span-4">
            <div class="mb-2 flex items-center justify-between gap-2">
                <div>
                    <h3 class="text-base font-bold text-[#182B30]">Progress Verifikasi</h3>
                    <p class="mt-0.5 text-xs text-[#89999C]">Distribusi status pengajuan masuk.</p>
                </div>

                <span class="shrink-0 rounded-full bg-[#E8F8F6] px-2.5 py-1 text-xs font-semibold text-[#087F83]">
                    {{ number_format($totalVerifications) }} Total
                </span>
            </div>

            <div class="relative mx-auto my-3 w-full max-w-[230px]">
                <svg viewBox="0 0 200 122" class="h-auto w-full overflow-visible">
                    <path d="M 20 108 A 80 80 0 0 1 180 108" fill="none" stroke="#EFF4F4" stroke-width="20" stroke-linecap="round" pathLength="100" />

                    @if ($approvedArc > 0)
                        <path d="M 20 108 A 80 80 0 0 1 180 108" fill="none" stroke="#087F83" stroke-width="20" stroke-linecap="butt" pathLength="100" stroke-dasharray="{{ $approvedArc }} 100" stroke-dashoffset="0" />
                    @endif

                    @if ($pendingArc > 0)
                        <path d="M 20 108 A 80 80 0 0 1 180 108" fill="none" stroke="#08BDB5" stroke-width="20" stroke-linecap="butt" pathLength="100" stroke-dasharray="{{ $pendingArc }} 100" stroke-dashoffset="-{{ $approvedArc }}" />
                    @endif

                    @if ($rejectedArc > 0)
                        <path d="M 20 108 A 80 80 0 0 1 180 108" fill="none" stroke="#D44D4D" stroke-width="20" stroke-linecap="butt" pathLength="100" stroke-dasharray="{{ $rejectedArc }} 100" stroke-dashoffset="-{{ $approvedArc + $pendingArc }}" />
                    @endif
                </svg>

                <div class="absolute inset-x-0 bottom-2 text-center">
                    <div class="text-3xl font-extrabold tracking-tight text-[#182B30]">{{ $approvedPercent }}%</div>
                    <div class="mt-0.5 text-xs text-[#89999C]">Telah Disetujui</div>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-x-5 gap-y-2 border-t border-[#F0F4F4] pt-3 text-xs text-[#52666A]">
                <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-[#087F83]"></span>Disetujui</span>
                <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-[#08BDB5]"></span>Pending</span>
                <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-[#D44D4D]"></span>Ditolak</span>
            </div>
        </div>

        {{-- Manajemen Verifikasi --}}
        <div class="flex flex-col justify-between rounded-3xl border border-[#E7ECEC] bg-white p-6 xl:col-span-4">
            <div class="mb-4 flex items-start justify-between gap-2">
                <div>
                    <h3 class="text-base font-bold text-[#182B30]">Manajemen Verifikasi</h3>
                    <p class="mt-0.5 text-xs text-[#89999C]">Pengelolaan identitas mahasiswa.</p>
                </div>

                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#E8F8F6] text-sm font-bold text-[#087F83]">✓</span>
            </div>

            <div class="divide-y divide-[#F0F4F4] text-sm">
                <div class="flex items-center justify-between py-3">
                    <span class="text-[#89999C]">Status pengajuan</span>
                    <strong class="rounded-full bg-[#FFF3E2] px-2.5 py-0.5 text-xs font-semibold text-[#C48424]">{{ number_format($pendingVerifications) }} menunggu</strong>
                </div>

                <div class="flex items-center justify-between py-3">
                    <span class="text-[#89999C]">Dokumen identitas</span>
                    <strong class="font-semibold text-[#182B30]">KTM Mahasiswa</strong>
                </div>

                <div class="flex items-center justify-between py-3">
                    <span class="text-[#89999C]">Metode verifikasi</span>
                    <strong class="font-semibold text-[#182B30]">Email + KTM</strong>
                </div>

                <div class="flex items-center justify-between pt-3">
                    <span class="text-[#89999C]">Pengajuan ditolak</span>
                    <strong class="font-semibold text-[#D44D4D]">{{ number_format($rejectedVerifications) }}</strong>
                </div>
            </div>
        </div>

        {{-- Informasi Sistem --}}
        <div class="relative flex flex-col justify-between overflow-hidden rounded-3xl p-6 text-white shadow-sm xl:col-span-4"
            style="background: linear-gradient(155deg, #0B6E72 0%, #064447 52%, #032628 100%);">

            <svg class="pointer-events-none absolute -bottom-10 -right-12 h-56 w-56 opacity-30" viewBox="0 0 200 200" fill="none" aria-hidden="true">
                <circle cx="150" cy="150" r="120" stroke="#7CF2EC" stroke-width="1" stroke-opacity="0.35" />
                <circle cx="150" cy="150" r="90" stroke="#7CF2EC" stroke-width="1" stroke-opacity="0.28" />
                <circle cx="150" cy="150" r="60" stroke="#08BDB5" stroke-width="1.5" stroke-opacity="0.4" />
                <circle cx="150" cy="150" r="32" fill="#08BDB5" fill-opacity="0.18" />
            </svg>

            <div class="pointer-events-none absolute -left-10 -top-10 h-36 w-36 rounded-full blur-3xl" style="background: rgba(8, 189, 181, 0.30);"></div>
            <div class="pointer-events-none absolute inset-0 rounded-3xl ring-1 ring-inset ring-white/10"></div>

            <div class="relative z-10 flex items-center justify-between gap-3">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-[11px] font-semibold tracking-wide text-[#B7F9F5] ring-1 ring-inset ring-white/15 backdrop-blur-sm">
                    <span class="relative flex h-2 w-2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#5CEEE6] opacity-70"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-[#5CEEE6]"></span>
                    </span>
                    Sistem Aktif
                </span>

                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full ring-1 ring-inset ring-white/15 backdrop-blur-sm">
                    <img src="{{ asset('img/Logo_aja.png') }}" alt="Logo Gradexia" class="h-full w-full object-contain">
                </div>
            </div>

            <div class="relative z-10 my-5">
                <div class="mb-1.5 text-[10px] font-bold uppercase tracking-[0.2em] text-[#8DEEE9]">Informasi Sistem</div>

                <div class="text-xl font-extrabold leading-snug tracking-tight" style="color: #FFFFFF;">
                    Gradexia Administration
                </div>

                <p class="mt-2 text-xs leading-relaxed" style="color: rgba(255, 255, 255, 0.80);">
                    Panel administrasi marketplace mahasiswa PCR berjalan normal dengan data terbaru.
                </p>
            </div>

            <div class="relative z-10 space-y-2.5">
                <div class="flex items-center justify-between rounded-2xl bg-white/10 px-3.5 py-2.5 text-xs ring-1 ring-inset ring-white/10 backdrop-blur-sm">
                    <span style="color: rgba(255, 255, 255, 0.72);">Pembaruan</span>
                    <span class="font-semibold" style="color: #FFFFFF;">{{ now()->translatedFormat('d M Y') }}</span>
                </div>

                <a href="{{ route('admin.verifications.index', ['status' => 'pending']) }}"
                    class="flex items-center justify-between rounded-full bg-white px-4 py-2.5 text-xs font-bold text-[#064E52] shadow-sm transition hover:bg-[#E8F8F6]">
                    <span>Kelola Verifikasi</span>
                    <span class="flex h-5 w-5 items-center justify-center rounded-full bg-[#087F83] text-[11px] font-bold text-white">↗</span>
                </a>
            </div>
        </div>
    </div>

    {{-- MARKETPLACE STATISTICS --}}
    <div class="mb-6">
        <div class="mb-4">
            <div class="mb-1 text-[11px] font-bold uppercase tracking-[0.18em] text-[#087F83]">Marketplace Overview</div>
            <h2 class="text-xl font-extrabold text-[#182B30]">Aktivitas Marketplace</h2>
            <p class="mt-1 text-sm text-[#89999C]">Ringkasan kondisi toko, produk, pesanan, dan laporan.</p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- Toko --}}
            <div class="rounded-3xl border border-[#E7ECEC] bg-white p-5">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-semibold text-[#52666A]">Total Toko</span>
                    <span class="rounded-xl bg-[#E8F8F6] p-2 text-[#087F83]">♧</span>
                </div>

                <div class="mt-4 text-3xl font-extrabold text-[#182B30]">{{ number_format($totalStores) }}</div>

                <div class="mt-2 text-xs text-[#89999C]">
                    {{ number_format($activeStores) }} toko aktif
                </div>

                <div class="mt-3 flex flex-wrap gap-3 border-t border-[#F0F4F4] pt-3 text-xs">
                    <span class="text-[#15945C]">{{ $activeStores }} Aktif</span>
                    <span class="text-[#89999C]">{{ $inactiveStores }} Nonaktif</span>
                    <span class="text-[#D44D4D]">{{ $suspendedStores }} Suspend</span>
                </div>
            </div>

            {{-- Produk --}}
            <div class="rounded-3xl border border-[#E7ECEC] bg-white p-5">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-semibold text-[#52666A]">Total Produk</span>
                    <span class="rounded-xl bg-[#FFF3E2] p-2 text-[#C48424]">▣</span>
                </div>

                <div class="mt-4 text-3xl font-extrabold text-[#182B30]">{{ number_format($totalProducts) }}</div>

                <div class="mt-2 text-xs text-[#89999C]">
                    {{ number_format($pendingProducts) }} menunggu moderasi
                </div>

                <div class="mt-3 flex flex-wrap gap-3 border-t border-[#F0F4F4] pt-3 text-xs">
                    <span class="text-[#15945C]">{{ $publishedProducts }} Terbit</span>
                    <span class="text-[#C48424]">{{ $pendingProducts }} Pending</span>
                    <span class="text-[#D44D4D]">{{ $rejectedProducts }} Ditolak</span>
                </div>
            </div>

            {{-- Pesanan --}}
            <div class="rounded-3xl border border-[#E7ECEC] bg-white p-5">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-semibold text-[#52666A]">Total Pesanan</span>
                    <span class="rounded-xl bg-[#E8F8F6] p-2 text-[#087F83]">▤</span>
                </div>

                <div class="mt-4 text-3xl font-extrabold text-[#182B30]">{{ number_format($totalOrders) }}</div>

                <div class="mt-2 text-xs text-[#89999C]">
                    {{ number_format($pendingOrders) }} menunggu konfirmasi
                </div>

                <div class="mt-3 flex flex-wrap gap-3 border-t border-[#F0F4F4] pt-3 text-xs">
                    <span class="text-[#15945C]">{{ $completedOrders }} Selesai</span>
                    <span class="text-[#C48424]">{{ $pendingOrders }} Pending</span>
                    <span class="text-[#D44D4D]">{{ $cancelledOrders }} Batal</span>
                </div>
            </div>

            {{-- Laporan --}}
            <div class="rounded-3xl border border-[#E7ECEC] bg-white p-5">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-semibold text-[#52666A]">Total Laporan</span>
                    <span class="rounded-xl bg-[#FDECEC] p-2 text-[#D44D4D]">⚑</span>
                </div>

                <div class="mt-4 text-3xl font-extrabold text-[#182B30]">{{ number_format($totalReports) }}</div>

                <div class="mt-2 text-xs text-[#89999C]">
                    {{ number_format($pendingReports) }} belum diperiksa
                </div>

                <div class="mt-3 flex flex-wrap gap-3 border-t border-[#F0F4F4] pt-3 text-xs">
                    <span class="text-[#C48424]">{{ $reviewedReports }} Review</span>
                    <span class="text-[#15945C]">{{ $resolvedReports }} Selesai</span>
                    <span class="text-[#D44D4D]">{{ $rejectedReports }} Ditolak</span>
                </div>
            </div>
        </div>
    </div>

    {{-- BUSINESS PERFORMANCE --}}
    <div class="mb-6">
        <div class="mb-4">
            <div class="mb-1 text-[11px] font-bold uppercase tracking-[0.18em] text-[#087F83]">
                Business Performance
            </div>
            <h2 class="text-xl font-extrabold text-[#182B30]">
                Performa Bisnis
            </h2>
            <p class="mt-1 text-sm text-[#89999C]">
                Ringkasan transaksi dan pendapatan Gradexia.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

            {{-- Total Omzet --}}
            <div class="rounded-3xl border border-[#E7ECEC] bg-white p-6">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-semibold text-[#52666A]">Total Omzet</span>
                    <span class="rounded-xl bg-[#E8F8F6] p-2 text-[#087F83]">Rp</span>
                </div>

                <div class="mt-4 text-2xl font-extrabold text-[#182B30]">
                    Rp{{ number_format((float) $completedRevenue, 0, ',', '.') }}
                </div>

                <p class="mt-2 text-xs text-[#89999C]">
                    Akumulasi nilai pesanan yang telah selesai.
                </p>
            </div>

            {{-- Omzet Bulan Ini --}}
            <div class="rounded-3xl border border-[#E7ECEC] bg-white p-6">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-semibold text-[#52666A]">Omzet Bulan Ini</span>
                    <span class="rounded-xl bg-[#E6F7ED] p-2 text-[#15945C]">↗</span>
                </div>

                <div class="mt-4 text-2xl font-extrabold text-[#182B30]">
                    Rp{{ number_format((float) $completedRevenueThisMonth, 0, ',', '.') }}
                </div>

                <p class="mt-2 text-xs text-[#89999C]">
                    Nilai pesanan selesai pada bulan ini.
                </p>
            </div>

            {{-- Transaksi Selesai Bulan Ini --}}
            <div class="rounded-3xl border border-[#E7ECEC] bg-white p-6">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-semibold text-[#52666A]">Transaksi Selesai Bulan Ini</span>
                    <span class="rounded-xl bg-[#E8F0FF] p-2 text-[#4775C5]">✓</span>
                </div>

                <div class="mt-4 text-3xl font-extrabold text-[#182B30]">
                    {{ number_format($completedOrdersThisMonth) }}
                </div>

                <p class="mt-2 text-xs text-[#89999C]">
                    Jumlah pesanan yang selesai bulan ini.
                </p>
            </div>
        </div>
    </div>

    {{-- ORDER CHART --}}
    <div class="mb-6 rounded-3xl border border-[#E7ECEC] bg-white p-6">
        <div class="mb-6 flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
            <div>
                <h3 class="text-base font-bold text-[#182B30]">Aktivitas Pesanan</h3>
                <p class="mt-1 text-xs text-[#89999C]">Jumlah pesanan berdasarkan tanggal pembuatan dalam tujuh hari terakhir.</p>
            </div>

            <span class="rounded-full bg-[#E8F8F6] px-3 py-1.5 text-xs font-semibold text-[#087F83]">
                7 Hari Terakhir
            </span>
        </div>

        <div class="flex h-44 items-end justify-between gap-3">
            @foreach ($ordersChart as $day)
                @php
                    $barHeight = ($day['total'] / $maxOrders) * 100;
                @endphp

                <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                    <span class="text-xs font-bold text-[#52666A]">{{ $day['total'] }}</span>

                    <div class="flex h-full w-full items-end justify-center">
                        <div class="w-full max-w-12 rounded-t-xl bg-[#08BDB5] transition hover:bg-[#087F83]"
                            style="height: {{ max($barHeight, 3) }}%">
                        </div>
                    </div>

                    <span class="text-xs font-medium text-[#89999C]">{{ $day['label'] }}</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- USER GROWTH CHART --}}
    <div class="mb-6 rounded-3xl border border-[#E7ECEC] bg-white p-6">
        <div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h3 class="text-base font-bold text-[#182B30]">Pertumbuhan Pengguna</h3>
                <p class="mt-1 text-xs text-[#89999C]">
                    Jumlah pengguna baru selama enam bulan terakhir.
                </p>
            </div>

            <span class="rounded-full bg-[#E8F8F6] px-3 py-1.5 text-xs font-semibold text-[#087F83]">
                {{ number_format($newUsersThisMonth) }} Pengguna Baru Bulan Ini
            </span>
        </div>

        <div class="mb-5">
            <div class="text-3xl font-extrabold text-[#182B30]">
                {{ number_format($totalNewUsers) }}
            </div>
            <p class="mt-1 text-xs text-[#89999C]">
                Total pengguna baru dalam periode grafik.
            </p>
        </div>

        <div class="flex h-52 items-end justify-between gap-3 border-b border-[#E7ECEC] pb-2">
            @foreach ($userGrowthChart as $month)
                @php
                    $barHeight = ($month['total'] / $maxUsers) * 100;
                @endphp

                <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                    <span class="text-xs font-bold text-[#52666A]">
                        {{ $month['total'] }}
                    </span>

                    <div class="flex h-full w-full items-end justify-center">
                        <div class="w-full max-w-14 rounded-t-xl bg-[#087F83] transition hover:bg-[#08BDB5]"
                            style="height: {{ max($barHeight, 3) }}%">
                        </div>
                    </div>

                    <span class="text-[11px] font-medium text-[#89999C]">
                        {{ $month['label'] }}
                    </span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- RECENT MARKETPLACE ACTIVITY --}}
    <div class="mb-6 grid grid-cols-1 gap-4 xl:grid-cols-2">

        {{-- PESANAN TERBARU --}}
        <div class="overflow-hidden rounded-3xl border border-[#E7ECEC] bg-white">
            <div class="flex items-center justify-between border-b border-[#E7ECEC] px-5 py-4">
                <div>
                    <h3 class="font-bold text-[#182B30]">Pesanan Terbaru</h3>
                    <p class="mt-1 text-xs text-[#89999C]">Transaksi terbaru yang masuk ke Gradexia.</p>
                </div>

                <span class="rounded-full bg-[#E8F8F6] px-3 py-1 text-xs font-semibold text-[#087F83]">
                    {{ number_format($totalOrders) }} Pesanan
                </span>
            </div>

            <div class="divide-y divide-[#F0F4F4]">
                @forelse ($recentOrders as $order)
                    @php
                        $orderBadge = $orderStatusLabels[$order->status] ?? [
                            'label' => ucfirst(str_replace('_', ' ', $order->status)),
                            'class' => 'bg-[#F0F2F2] text-[#718184]',
                        ];
                    @endphp

                    <div class="flex items-center justify-between gap-3 px-5 py-4">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-[#182B30]">
                                {{ $order->order_number }}
                            </p>

                            <p class="mt-1 truncate text-xs text-[#89999C]">
                                {{ $order->buyer?->name ?? 'Pembeli tidak ditemukan' }}
                                <span class="mx-1">·</span>
                                {{ $order->store?->name ?? 'Toko tidak ditemukan' }}
                            </p>

                            <p class="mt-1 text-xs font-semibold text-[#087F83]">
                                Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}
                            </p>
                        </div>

                        <span class="shrink-0 rounded-full px-3 py-1 text-[10px] font-bold {{ $orderBadge['class'] }}">
                            {{ $orderBadge['label'] }}
                        </span>
                    </div>
                @empty
                    <div class="px-5 py-8 text-center">
                        <p class="text-sm font-semibold text-[#52666A]">Belum ada pesanan.</p>
                        <p class="mt-1 text-xs text-[#89999C]">Pesanan pengguna akan muncul di sini.</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- PRODUK PENDING --}}
        <div class="overflow-hidden rounded-3xl border border-[#E7ECEC] bg-white">
            <div class="flex items-center justify-between border-b border-[#E7ECEC] px-5 py-4">
                <div>
                    <h3 class="font-bold text-[#182B30]">Produk Menunggu Moderasi</h3>
                    <p class="mt-1 text-xs text-[#89999C]">Pengajuan produk terbaru.</p>
                </div>

                <span class="rounded-full bg-[#FFF3E2] px-3 py-1 text-xs font-semibold text-[#C48424]">
                    {{ number_format($pendingProducts) }} Pending
                </span>
            </div>

            <div class="divide-y divide-[#F0F4F4]">
                @forelse ($recentProducts as $product)
                    <div class="flex items-center justify-between gap-3 px-5 py-4">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-[#182B30]">
                                {{ $product->name }}
                            </p>

                            <p class="mt-1 text-xs text-[#89999C]">
                                {{ $product->store?->name ?? 'Toko tidak ditemukan' }}
                            </p>
                        </div>

                        <span class="shrink-0 rounded-full bg-[#FFF3E2] px-3 py-1 text-xs font-semibold text-[#C48424]">
                            Pending
                        </span>
                    </div>
                @empty
                    <p class="px-5 py-8 text-center text-sm text-[#89999C]">
                        Tidak ada produk yang menunggu moderasi.
                    </p>
                @endforelse
            </div>
        </div>

        {{-- LAPORAN TERBARU --}}
        <div class="overflow-hidden rounded-3xl border border-[#E7ECEC] bg-white xl:col-span-2">
            <div class="flex items-center justify-between border-b border-[#E7ECEC] px-5 py-4">
                <div>
                    <h3 class="font-bold text-[#182B30]">Laporan Terbaru</h3>
                    <p class="mt-1 text-xs text-[#89999C]">Aktivitas pelaporan pengguna.</p>
                </div>

                <a href="{{ route('admin.reports.index') }}"
                    class="text-xs font-semibold text-[#087F83] hover:underline">
                    Lihat Semua →
                </a>
            </div>

            <div class="divide-y divide-[#F0F4F4]">
                @forelse ($recentReports as $report)
                    @php
                        $reportBadge = $reportStatusLabels[$report->status] ?? [
                            'label' => ucfirst($report->status),
                            'class' => 'bg-[#F0F2F2] text-[#718184]',
                        ];
                    @endphp

                    <a href="{{ route('admin.reports.show', $report->id) }}"
                        class="block px-5 py-4 transition hover:bg-[#F8FAFA]">

                        <div class="flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-[#182B30]">
                                    {{ $report->reporter?->name ?? 'Pengguna tidak ditemukan' }}
                                </p>

                                <p class="mt-1 text-xs text-[#89999C]">
                                    {{ ucfirst($report->reason) }}
                                    <span class="mx-1">·</span>
                                    {{ $report->created_at?->diffForHumans() ?? '-' }}
                                </p>
                            </div>

                            <span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold {{ $reportBadge['class'] }}">
                                {{ $reportBadge['label'] }}
                            </span>
                        </div>
                    </a>
                @empty
                    <p class="px-5 py-8 text-center text-sm text-[#89999C]">
                        Belum ada laporan pengguna.
                    </p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- RECENT VERIFICATIONS TABLE --}}
    <div class="overflow-hidden rounded-3xl border border-[#E7ECEC] bg-white">

        <div class="flex flex-col justify-between gap-3 border-b border-[#E7ECEC] px-6 py-5 sm:flex-row sm:items-center">
            <div>
                <h3 class="text-lg font-bold text-[#182B30]">Pengajuan Verifikasi Mahasiswa</h3>
                <p class="mt-0.5 text-xs text-[#89999C]">Daftar pengajuan terbaru yang masuk ke Gradexia.</p>
            </div>

            <a href="{{ route('admin.verifications.index') }}"
                class="inline-flex items-center gap-1.5 self-start rounded-full border border-[#E7ECEC] bg-white px-4 py-2 text-xs font-semibold text-[#182B30] transition hover:border-[#087F83] hover:bg-[#087F83] hover:text-white sm:self-auto">
                Lihat Semua
                <span>→</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[920px] text-left">
                <thead>
                    <tr class="border-b border-[#E7ECEC] bg-[#FAFCFC]">
                        <th class="px-6 py-3.5 text-[11px] font-bold uppercase tracking-wider text-[#89999C]">Mahasiswa</th>
                        <th class="px-6 py-3.5 text-[11px] font-bold uppercase tracking-wider text-[#89999C]">NIM</th>
                        <th class="px-6 py-3.5 text-[11px] font-bold uppercase tracking-wider text-[#89999C]">Program Studi</th>
                        <th class="px-6 py-3.5 text-[11px] font-bold uppercase tracking-wider text-[#89999C]">Email Kampus</th>
                        <th class="px-6 py-3.5 text-[11px] font-bold uppercase tracking-wider text-[#89999C]">Status</th>
                        <th class="px-6 py-3.5 text-right text-[11px] font-bold uppercase tracking-wider text-[#89999C]">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#F0F4F4]">
                    @forelse ($recentVerifications as $verification)
                        @php
                            $studentName = $verification->user?->name ?? 'Pengguna tidak ditemukan';
                            $initial = strtoupper(mb_substr($studentName, 0, 1));
                        @endphp

                        <tr class="transition hover:bg-[#F8FAFA]">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3.5">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#E8F8F6] text-sm font-bold text-[#087F83]">
                                        {{ $initial }}
                                    </div>

                                    <strong class="text-sm font-semibold text-[#182B30]">{{ $studentName }}</strong>
                                </div>
                            </td>

                            <td class="px-6 py-4 text-sm font-medium text-[#52666A]">
                                {{ $verification->user?->studentProfile?->student_number ?? '-' }}
                            </td>

                            <td class="px-6 py-4 text-sm text-[#52666A]">
                                {{ $verification->user?->studentProfile?->studyProgram?->name ?? '-' }}
                            </td>

                            <td class="px-6 py-4 text-sm text-[#52666A]">
                                {{ $verification->campus_email ?? '-' }}
                            </td>

                            <td class="px-6 py-4">
                                @switch($verification->status)
                                    @case('pending')
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-[#FFF3E2] px-3 py-1 text-xs font-semibold text-[#C48424] whitespace-nowrap">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#C48424]"></span>
                                            Pending
                                        </span>
                                        @break

                                    @case('approved')
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-[#E6F7ED] px-3 py-1 text-xs font-semibold text-[#15945C] whitespace-nowrap">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#15945C]"></span>
                                            Disetujui
                                        </span>
                                        @break

                                    @case('rejected')
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-[#FDECEC] px-3 py-1 text-xs font-semibold text-[#D44D4D] whitespace-nowrap">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#D44D4D]"></span>
                                            Ditolak
                                        </span>
                                        @break

                                    @default
                                        <span class="inline-flex items-center rounded-full bg-[#F0F2F2] px-3 py-1 text-xs font-semibold text-[#718184] whitespace-nowrap">
                                            Belum diajukan
                                        </span>
                                @endswitch
                            </td>

                            <td class="px-6 py-4 text-right">
                                <button type="button"
                                    data-modal-open="verification-modal-{{ $verification->id }}"
                                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-[#E7ECEC] bg-white px-4 py-2 text-xs font-semibold text-[#182B30] transition hover:border-[#087F83] hover:bg-[#087F83] hover:text-white whitespace-nowrap">
                                    Detail
                                    <span>↗</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl border border-[#E7ECEC] bg-[#F8FAFA] text-2xl text-[#89999C]">⌕</div>

                                <strong class="block font-bold text-[#182B30]">
                                    Belum ada pengajuan verifikasi.
                                </strong>

                                <p class="mt-1 text-sm text-[#89999C]">
                                    Data pengajuan mahasiswa akan muncul di sini.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-[#E7ECEC] bg-[#FAFCFC] px-6 py-4 text-xs text-[#89999C]">
            Menampilkan maksimal 8 pengajuan terbaru.
        </div>
    </div>

    {{-- RENDER POPUP MODAL --}}
    @foreach ($recentVerifications as $verification)
        @include('admin.components.verification-detail-modal', [
            'verification' => $verification
        ])
    @endforeach

@endsection
