@extends('layouts.student')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard')

@section('content')

    @php
        $user = auth()->user();
        $userName = $user?->name ?? 'Mahasiswa';
        $firstName = trim(explode(' ', $userName)[0] ?? $userName);
        $userInitial = strtoupper(mb_substr($userName, 0, 1));

        $hour = now('Asia/Jakarta')->hour;
        $greeting = $hour < 11
            ? 'Selamat pagi'
            : ($hour < 15
                ? 'Selamat siang'
                : ($hour < 18
                    ? 'Selamat sore'
                    : 'Selamat malam'));

        $todayLabel = now('Asia/Jakarta')->translatedFormat('d F Y');

        $verificationStatus = $verification?->status ?? 'not_submitted';
        $emailVerified = (bool) $verification?->campus_email_verified_at;
        $hasKtm = (bool) $verification?->ktm_path;
        $campusEmail = $verification?->campus_email ?? 'Belum ada email kampus';

        // Perhitungan progres verifikasi nyata (tanpa angka fiktif)
        $completedSteps = ($emailVerified ? 1 : 0)
            + ($hasKtm ? 1 : 0)
            + ($verificationStatus === 'approved' ? 1 : 0);

        $verificationPercent = match (true) {
            $verificationStatus === 'approved' => 100,
            $verificationStatus === 'pending' && $emailVerified && $hasKtm => 75,
            $verificationStatus === 'pending' && ($emailVerified || $hasKtm) => 50,
            $verificationStatus === 'rejected' => 35,
            $hasKtm || $emailVerified => 33,
            default => 0,
        };

        // Judul, deskripsi, dan gaya status verifikasi
        $statusHeadline = match (true) {
            $verificationStatus === 'approved' => 'Akun Terverifikasi',
            $verificationStatus === 'rejected' => 'Pengajuan Ditolak',
            $verificationStatus === 'pending' && $emailVerified => 'Menunggu Admin',
            $verificationStatus === 'pending' => 'Verifikasi Email',
            default => 'Belum Terverifikasi',
        };

        $statusDescription = match (true) {
            $verificationStatus === 'approved' => 'Identitas mahasiswa kamu telah berhasil diverifikasi.',
            $verificationStatus === 'rejected' => 'Pengajuan verifikasi kamu perlu diperbaiki.',
            $verificationStatus === 'pending' && $emailVerified => 'Email kampus berhasil dikonfirmasi. Dokumen KTM sedang menunggu pemeriksaan admin.',
            $verificationStatus === 'pending' => 'Silakan konfirmasi email kampus untuk melanjutkan proses verifikasi.',
            default => 'Lengkapi verifikasi untuk membuktikan identitas mahasiswa kamu.',
        };

        $statusBadge = match ($verificationStatus) {
            'approved' => [
                'label' => 'Terverifikasi',
                'class' => 'border-[#C6EAE4] bg-[#E8F8F6] text-[#087F83]',
                'dot' => 'bg-[#08BDB5]',
            ],
            'rejected' => [
                'label' => 'Ditolak',
                'class' => 'border-red-200 bg-red-50 text-red-700',
                'dot' => 'bg-red-500',
            ],
            'pending' => [
                'label' => 'Dalam Proses',
                'class' => 'border-amber-200 bg-amber-50 text-amber-700',
                'dot' => 'bg-amber-500',
            ],
            default => [
                'label' => 'Belum Mengajukan',
                'class' => 'border-[#E2EAEA] bg-[#F4F7F7] text-[#52666A]',
                'dot' => 'bg-[#9AA8AB]',
            ],
        };

        $ktmStatusText = match (true) {
            !$hasKtm => 'Belum diunggah',
            $verificationStatus === 'approved' => 'Dokumen telah disetujui',
            $verificationStatus === 'rejected' => 'Dokumen perlu diperbaiki',
            $verificationStatus === 'pending' && $emailVerified => 'Menunggu pemeriksaan admin',
            $verificationStatus === 'pending' => 'Menunggu verifikasi email',
            default => 'Dokumen sudah diunggah',
        };

        $ktmStatusTone = match (true) {
            $verificationStatus === 'approved' => 'text-[#087F83]',
            $verificationStatus === 'rejected' => 'text-red-600',
            default => 'text-amber-600',
        };

        $verificationActionLabel = match ($verificationStatus) {
            'rejected' => 'Perbaiki Pengajuan',
            'pending' => 'Lihat Proses Verifikasi',
            default => 'Mulai Verifikasi',
        };

        // Data bar kapsul Alur Verifikasi lengkap dengan teks tooltip hover
        $chartSteps = [
            [
                'label' => 'Daftar',
                'title' => 'Pendaftaran Akun',
                'solid' => 70,
                'hatch' => 28,
                'hatchClass' => 'gx-bar-hatch-teal',
                'done' => true,
                'status' => 'Selesai',
                'statusClass' => 'bg-[#08BDB5]/20 text-[#9CEAE5]',
                'dotClass' => 'bg-[#08BDB5]',
                'desc' => 'Akun Gradexia kamu sudah aktif terdaftar.',
                'meta' => 'Tahap 1 dari 4',
                'align' => 'left',
            ],
            [
                'label' => 'Email',
                'title' => 'Email Kampus',
                'solid' => $emailVerified ? 58 : 22,
                'hatch' => $emailVerified ? 34 : 26,
                'hatchClass' => $emailVerified ? 'gx-bar-hatch-teal' : 'gx-bar-hatch-amber',
                'done' => $emailVerified,
                'status' => $emailVerified ? 'Terverifikasi' : 'Belum Verifikasi',
                'statusClass' => $emailVerified
                    ? 'bg-[#08BDB5]/20 text-[#9CEAE5]'
                    : 'bg-amber-400/20 text-amber-200',
                'dotClass' => $emailVerified ? 'bg-[#08BDB5]' : 'bg-amber-400',
                'desc' => $emailVerified
                    ? 'Email kampus berhasil dikonfirmasi.'
                    : 'Konfirmasi email kampus PCR untuk lanjut.',
                'meta' => $verification?->campus_email ?: 'Tahap 2 dari 4',
                'align' => 'center',
            ],
            [
                'label' => 'KTM',
                'title' => 'Dokumen KTM',
                'solid' => $hasKtm ? ($verificationStatus === 'rejected' ? 30 : 54) : 16,
                'hatch' => $hasKtm ? ($verificationStatus === 'rejected' ? 34 : 38) : 18,
                'hatchClass' => $verificationStatus === 'rejected'
                    ? 'gx-bar-hatch-red'
                    : ($hasKtm ? 'gx-bar-hatch-teal' : 'gx-bar-hatch-muted'),
                'done' => $hasKtm && $verificationStatus !== 'rejected',
                'status' => match (true) {
                    $verificationStatus === 'approved' => 'Disetujui',
                    $verificationStatus === 'rejected' => 'Ditolak',
                    $verificationStatus === 'pending' && $emailVerified => 'Review Admin',
                    $verificationStatus === 'pending' => 'Tunggu Email',
                    $hasKtm => 'Diunggah',
                    default => 'Belum Ada',
                },
                'statusClass' => match (true) {
                    $verificationStatus === 'approved' => 'bg-[#08BDB5]/20 text-[#9CEAE5]',
                    $verificationStatus === 'rejected' => 'bg-red-400/20 text-red-200',
                    $hasKtm || $verificationStatus === 'pending' => 'bg-amber-400/20 text-amber-200',
                    default => 'bg-white/10 text-white/70',
                },
                'dotClass' => match (true) {
                    $verificationStatus === 'approved' => 'bg-[#08BDB5]',
                    $verificationStatus === 'rejected' => 'bg-red-400',
                    $hasKtm || $verificationStatus === 'pending' => 'bg-amber-400',
                    default => 'bg-white/45',
                },
                'desc' => match (true) {
                    $verificationStatus === 'approved' => 'Foto KTM kamu telah disetujui admin.',
                    $verificationStatus === 'rejected' => 'Perbaiki dan unggah ulang foto KTM.',
                    $verificationStatus === 'pending' && $emailVerified => 'Dokumen sedang diperiksa oleh admin.',
                    $verificationStatus === 'pending' => 'Selesaikan verifikasi email lebih dulu.',
                    $hasKtm => 'Dokumen siap diajukan untuk verifikasi.',
                    default => 'Unggah foto Kartu Tanda Mahasiswa kamu.',
                },
                'meta' => 'Tahap 3 dari 4',
                'align' => 'center',
            ],
            [
                'label' => 'Aktif',
                'title' => 'Aktivasi Akun',
                'solid' => $verificationStatus === 'approved' ? 68 : ($verificationStatus === 'pending' ? 32 : 12),
                'hatch' => $verificationStatus === 'approved' ? 32 : ($verificationStatus === 'pending' ? 28 : 14),
                'hatchClass' => $verificationStatus === 'approved'
                    ? 'gx-bar-hatch-teal'
                    : ($verificationStatus === 'pending' ? 'gx-bar-hatch-amber' : 'gx-bar-hatch-muted'),
                'done' => $verificationStatus === 'approved',
                'status' => match ($verificationStatus) {
                    'approved' => 'Terverifikasi',
                    'rejected' => 'Perlu Revisi',
                    'pending' => 'Dalam Proses',
                    default => 'Belum Aktif',
                },
                'statusClass' => match ($verificationStatus) {
                    'approved' => 'bg-[#08BDB5]/20 text-[#9CEAE5]',
                    'rejected' => 'bg-red-400/20 text-red-200',
                    'pending' => 'bg-amber-400/20 text-amber-200',
                    default => 'bg-white/10 text-white/70',
                },
                'dotClass' => match ($verificationStatus) {
                    'approved' => 'bg-[#08BDB5]',
                    'rejected' => 'bg-red-400',
                    'pending' => 'bg-amber-400',
                    default => 'bg-white/45',
                },
                'desc' => match ($verificationStatus) {
                    'approved' => 'Akun siap bertransaksi penuh di Gradexia.',
                    'rejected' => 'Perbarui pengajuan agar akun bisa aktif.',
                    'pending' => 'Menunggu seluruh tahapan selesai.',
                    default => 'Ajukan verifikasi untuk membuka fitur penuh.',
                },
                'meta' => 'Tahap 4 dari 4',
                'align' => 'right',
            ],
        ];

        // Daftar akses cepat terhubung ke route aktif Gradexia
        $quickActions = [
            [
                'code' => 'MKT',
                'title' => 'Marketplace',
                'desc' => 'Temukan produk, jasa, dan bundle dari sesama mahasiswa PCR.',
                'category' => 'belanja',
                'categoryLabel' => 'Belanja',
                'status' => 'Tersedia',
                'dot' => 'bg-[#08BDB5]',
                'statusText' => 'text-[#087F83]',
                'iconBg' => 'bg-[#E8F8F6] text-[#087F83]',
                'route' => route('marketplace.index'),
                'icon' => 'bag',
            ],
            [
                'code' => 'CRT',
                'title' => 'Keranjang Belanja',
                'desc' => 'Periksa kembali produk pilihan sebelum lanjut checkout COD.',
                'category' => 'belanja',
                'categoryLabel' => 'Belanja',
                'status' => 'Tersedia',
                'dot' => 'bg-[#08BDB5]',
                'statusText' => 'text-[#087F83]',
                'iconBg' => 'bg-sky-50 text-sky-600',
                'route' => route('account.cart.index'),
                'icon' => 'cart',
            ],
            [
                'code' => 'ORD',
                'title' => 'Pesanan Saya',
                'desc' => 'Pantau status pesanan, jadwal meetup, dan riwayat transaksi.',
                'category' => 'belanja',
                'categoryLabel' => 'Belanja',
                'status' => 'Aktif',
                'dot' => 'bg-[#08BDB5]',
                'statusText' => 'text-[#087F83]',
                'iconBg' => 'bg-violet-50 text-violet-600',
                'route' => route('account.orders.index'),
                'icon' => 'receipt',
            ],
            [
                'code' => 'MSG',
                'title' => 'Pesan & Chat',
                'desc' => 'Koordinasi langsung dengan pembeli maupun penjual di kampus.',
                'category' => 'belanja',
                'categoryLabel' => 'Belanja',
                'status' => 'Aktif',
                'dot' => 'bg-[#08BDB5]',
                'statusText' => 'text-[#087F83]',
                'iconBg' => 'bg-[#E8F8F6] text-[#044B4E]',
                'route' => route('account.chat.index'),
                'icon' => 'chat',
            ],
            [
                'code' => 'SLR',
                'title' => 'Pesanan Masuk',
                'desc' => 'Konfirmasi dan kelola pesanan yang masuk ke tokomu.',
                'category' => 'jualan',
                'categoryLabel' => 'Jualan',
                'status' => 'Seller',
                'dot' => 'bg-sky-500',
                'statusText' => 'text-sky-700',
                'iconBg' => 'bg-sky-50 text-sky-700',
                'route' => route('account.orders.incoming'),
                'icon' => 'inbox',
            ],
            [
                'code' => 'PRD',
                'title' => 'Kelola Produk',
                'desc' => 'Atur katalog barang, layanan jasa, dan paket bundle tokomu.',
                'category' => 'jualan',
                'categoryLabel' => 'Jualan',
                'status' => 'Seller',
                'dot' => 'bg-sky-500',
                'statusText' => 'text-sky-700',
                'iconBg' => 'bg-[#F4F7F7] text-[#182B30]',
                'route' => route('account.products.index'),
                'icon' => 'box',
            ],
            [
                'code' => 'PRF',
                'title' => 'Profil Saya',
                'desc' => 'Kelola informasi pribadi dan data akademik akun mahasiswa.',
                'category' => 'akun',
                'categoryLabel' => 'Akun',
                'status' => 'Aktif',
                'dot' => 'bg-[#08BDB5]',
                'statusText' => 'text-[#087F83]',
                'iconBg' => 'bg-emerald-50 text-emerald-700',
                'route' => route('account.profile.edit'),
                'icon' => 'user',
            ],
            [
                'code' => 'VRF',
                'title' => 'Verifikasi Akun',
                'desc' => 'Verifikasi identitas mahasiswa untuk keamanan komunitas Gradexia.',
                'category' => 'akun',
                'categoryLabel' => 'Akun',
                'status' => $statusBadge['label'],
                'dot' => $statusBadge['dot'],
                'statusText' => $verificationStatus === 'approved'
                    ? 'text-[#087F83]'
                    : ($verificationStatus === 'rejected'
                        ? 'text-red-600'
                        : ($verificationStatus === 'pending' ? 'text-amber-700' : 'text-[#6B7D82]')),
                'iconBg' => 'bg-amber-50 text-amber-600',
                'route' => route('account.verification'),
                'icon' => 'shield',
            ],
        ];
    @endphp

    <style>
        /* Tekstur arsir diagonal ala grafik referensi dalam warna dasar Gradexia */
        .gx-bar-hatch-teal {
            background-color: #08BDB5;
            background-image: repeating-linear-gradient(
                -45deg,
                rgba(255, 255, 255, 0.28) 0px,
                rgba(255, 255, 255, 0.28) 4px,
                transparent 4px,
                transparent 9px
            );
        }

        .gx-bar-hatch-amber {
            background-color: #F59E0B;
            background-image: repeating-linear-gradient(
                -45deg,
                rgba(255, 255, 255, 0.30) 0px,
                rgba(255, 255, 255, 0.30) 4px,
                transparent 4px,
                transparent 9px
            );
        }

        .gx-bar-hatch-red {
            background-color: #EF4444;
            background-image: repeating-linear-gradient(
                -45deg,
                rgba(255, 255, 255, 0.28) 0px,
                rgba(255, 255, 255, 0.28) 4px,
                transparent 4px,
                transparent 9px
            );
        }

        .gx-bar-hatch-muted {
            background-color: #DCE5E5;
            background-image: repeating-linear-gradient(
                -45deg,
                rgba(255, 255, 255, 0.55) 0px,
                rgba(255, 255, 255, 0.55) 4px,
                transparent 4px,
                transparent 9px
            );
        }

        .gx-progress-stripe {
            background-image: linear-gradient(90deg, #087F83 0%, #08BDB5 100%);
            position: relative;
            overflow: hidden;
        }

        .gx-progress-stripe::after {
            content: '';
            position: absolute;
            inset: 0;
            background-image: repeating-linear-gradient(
                -45deg,
                rgba(255, 255, 255, 0.18) 0px,
                rgba(255, 255, 255, 0.18) 6px,
                transparent 6px,
                transparent 12px
            );
            animation: gx-stripe-move 18s linear infinite;
        }

        @keyframes gx-stripe-move {
            from { transform: translateX(0); }
            to { transform: translateX(60px); }
        }

        /* Reveal halus saat scroll */
        .gx-reveal {
            opacity: 0;
            transform: translate3d(0, 18px, 0);
            transition: opacity 0.6s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: opacity, transform;
        }

        .gx-reveal.is-visible {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }

        /* Animasi batang kapsul */
        .gx-bar-segment {
            height: 0%;
            transition: height 0.85s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .gx-bar-group.is-visible .gx-bar-segment {
            height: var(--bar-h, 0%);
        }

        /* Tooltip & animasi hover batang Alur Verifikasi */
        .gx-step-col {
            position: relative;
            transition: opacity 0.2s ease;
        }

        .gx-step-tooltip {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: translate3d(var(--tip-tx, 0px), 6px, 0) scale(0.96);
            transition: opacity 0.2s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.2s cubic-bezier(0.22, 1, 0.36, 1),
                        visibility 0.2s;
        }

        .gx-step-col:hover,
        .gx-step-col:focus-visible,
        .gx-step-col.is-open {
            z-index: 30;
        }

        .gx-step-col:hover .gx-step-tooltip,
        .gx-step-col:focus-visible .gx-step-tooltip,
        .gx-step-col.is-open .gx-step-tooltip {
            opacity: 1;
            visibility: visible;
            transform: translate3d(var(--tip-tx, 0px), 0, 0) scale(1);
        }

        .gx-step-col .gx-bar-segment {
            transition: height 0.85s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.2s cubic-bezier(0.22, 1, 0.36, 1),
                        filter 0.2s ease;
        }

        .gx-step-col:hover .gx-bar-segment,
        .gx-step-col:focus-visible .gx-bar-segment,
        .gx-step-col.is-open .gx-bar-segment {
            transform: scaleX(1.08);
            filter: brightness(1.06);
        }

        .gx-step-label {
            transition: color 0.2s ease, background-color 0.2s ease;
        }

        .gx-step-col:hover .gx-step-label,
        .gx-step-col:focus-visible .gx-step-label,
        .gx-step-col.is-open .gx-step-label {
            color: #087F83;
            background-color: #E8F8F6;
        }

        .gx-chart-grid:hover .gx-step-col:not(:hover):not(.is-open) {
            opacity: 0.45;
        }

        /* 3D tilt parallax pada Kartu Gradexia */
        .gx-tilt-stage {
            perspective: 1100px;
        }

        .gx-tilt-card {
            transform-style: preserve-3d;
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .gx-card-glare {
            background: radial-gradient(
                circle at var(--glare-x, 50%) var(--glare-y, 50%),
                rgba(255, 255, 255, 0.24) 0%,
                rgba(255, 255, 255, 0.05) 38%,
                transparent 70%
            );
            pointer-events: none;
        }

        /* Parallax smooth transition untuk gambar */
        .gx-parallax-layer {
            will-change: transform;
        }

        @media (prefers-reduced-motion: reduce) {
            .gx-reveal {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
            .gx-bar-segment {
                height: var(--bar-h, 0%) !important;
                transition: none !important;
            }
            .gx-step-tooltip {
                transition: none !important;
            }
            .gx-progress-stripe::after {
                animation: none !important;
            }
            .gx-tilt-card,
            .gx-parallax-layer {
                transform: none !important;
                transition: none !important;
            }
        }
    </style>

    <div class="min-w-0 w-full space-y-6">

        {{-- 1. GREETING HEADER (Gaya Airy Modern ala Referensi) --}}
        <header class="gx-reveal flex flex-col justify-between gap-4 pt-1 sm:flex-row sm:items-end">
            <div class="min-w-0">
                <h1 class="font-heading text-3xl font-extrabold tracking-tight text-[#182B30] sm:text-4xl">
                    {{ $greeting }}, {{ $firstName }}<span class="text-[#08BDB5]">.</span>
                </h1>
                <span class="mt-1.5 block max-w-2xl text-sm leading-relaxed text-[#6B7D82] sm:text-[15px]">
                    Selamat datang kembali di Gradexia. Pantau status verifikasi, jelajahi produk mahasiswa, dan kelola
                    aktivitasmu di kampus.
                </span>
            </div>

            <div class="flex shrink-0 flex-wrap items-center gap-2.5">
                <span
                    class="inline-flex items-center gap-2 rounded-full border border-[#E7ECEC] bg-white px-3.5 py-2 text-xs font-semibold text-[#52666A] shadow-sm shadow-[#182B30]/[0.02]">
                    <svg class="h-3.5 w-3.5 text-[#087F83]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="18" height="18" x="3" y="4" rx="2" ry="2" />
                        <line x1="16" x2="16" y1="2" y2="6" />
                        <line x1="8" x2="8" y1="2" y2="6" />
                        <line x1="3" x2="21" y1="10" y2="10" />
                    </svg>
                    <span>{{ $todayLabel }}</span>
                </span>

                <span
                    class="inline-flex items-center gap-1.5 rounded-full border px-3.5 py-2 text-xs font-bold {{ $statusBadge['class'] }}">
                    <span class="h-2 w-2 rounded-full {{ $statusBadge['dot'] }}"></span>
                    <span>{{ $statusBadge['label'] }}</span>
                </span>
            </div>
        </header>

        {{-- 2. TOP BENTO ROW (3 Kolom Proporsional ala Referensi) --}}
        <section class="grid grid-cols-1 gap-5 lg:grid-cols-12">

            {{-- Kolom 1: Status Akun Utama + 2 Pill CTA + 3 Mini Tiles --}}
            <div class="gx-reveal relative flex flex-col justify-between overflow-hidden rounded-3xl border border-[#E7ECEC] bg-white p-6 shadow-sm shadow-[#182B30]/[0.02] lg:col-span-4"
                style="transition-delay: 40ms;">

                <div
                    class="pointer-events-none absolute -right-14 -top-14 h-36 w-36 rounded-full bg-[#08BDB5]/10 blur-2xl">
                </div>

                <div class="relative z-10">
                    {{-- Label Atas --}}
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold uppercase tracking-[0.14em] text-[#89999C]">
                            Status Verifikasi
                        </span>
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full border border-[#E7ECEC] bg-[#F8FAFA] px-2.5 py-1 text-[10px] font-bold text-[#52666A]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#08BDB5]"></span>
                            PCR &bull; ID
                        </span>
                    </div>

                    {{-- Headline Status Besar --}}
                    <div class="mt-3">
                        <h2 class="font-heading text-2xl font-extrabold leading-tight tracking-tight text-[#182B30] sm:text-[27px]">
                            {{ $statusHeadline }}
                        </h2>
                        <span class="mt-1.5 block text-xs leading-relaxed text-[#6B7D82]">
                            {{ $statusDescription }}
                        </span>
                    </div>

                    {{-- 2 Pill CTA Buttons --}}
                    <div class="mt-5 grid grid-cols-2 gap-2.5">
                        @if ($verificationStatus !== 'approved')
                            <a href="{{ route('account.verification') }}"
                                class="inline-flex items-center justify-center gap-1.5 rounded-full bg-gradient-to-r from-[#044B4E] to-[#087F83] px-4 py-2.5 text-xs font-bold text-white shadow-md shadow-[#044B4E]/20 transition-all hover:-translate-y-0.5 hover:from-[#087F83] hover:to-[#08BDB5]">
                                <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
                                    <path d="m9 12 2 2 4-4" />
                                </svg>
                                <span class="truncate">
                                    {{ $verificationStatus === 'rejected' ? 'Perbaiki' : ($verificationStatus === 'pending' ? 'Lihat Proses' : 'Verifikasi') }}
                                </span>
                            </a>
                        @else
                            <a href="{{ route('marketplace.index') }}"
                                class="inline-flex items-center justify-center gap-1.5 rounded-full bg-gradient-to-r from-[#044B4E] to-[#087F83] px-4 py-2.5 text-xs font-bold text-white shadow-md shadow-[#044B4E]/20 transition-all hover:-translate-y-0.5 hover:from-[#087F83] hover:to-[#08BDB5]">
                                <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                    <path d="M3 6h18" />
                                </svg>
                                <span class="truncate">Marketplace</span>
                            </a>
                        @endif

                        <a href="{{ route('account.profile.edit') }}"
                            class="inline-flex items-center justify-center gap-1.5 rounded-full border border-[#E2EAEA] bg-[#F8FAFA] px-4 py-2.5 text-xs font-bold text-[#182B30] transition hover:border-[#08BDB5]/60 hover:bg-[#E8F8F6] hover:text-[#087F83]">
                            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>
                            <span class="truncate">Profil</span>
                        </a>
                    </div>
                </div>

                {{-- 3 Mini Tiles --}}
                <div class="relative z-10 mt-6 border-t border-[#F0F4F4] pt-4">
                    <div class="mb-2.5 flex items-center justify-between text-[11px]">
                        <span class="font-bold text-[#182B30]">Komponen</span>
                        <span class="text-[#89999C]">{{ $completedSteps }}/3 selesai</span>
                    </div>

                    <div class="grid grid-cols-3 gap-2">
                        {{-- Mini Email --}}
                        <div class="rounded-2xl border border-[#E7ECEC] bg-[#F8FAFA] p-2.5">
                            <div
                                class="flex h-6 w-6 items-center justify-center rounded-lg {{ $emailVerified ? 'bg-[#E8F8F6] text-[#087F83]' : 'bg-amber-50 text-amber-600' }}">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect width="20" height="16" x="2" y="4" rx="2" />
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                </svg>
                            </div>
                            <span class="mt-2 block text-[11px] font-bold text-[#182B30]">Email</span>
                            <span
                                class="block text-[10px] font-semibold {{ $emailVerified ? 'text-[#087F83]' : 'text-amber-600' }}">
                                {{ $emailVerified ? 'Aktif' : 'Belum' }}
                            </span>
                        </div>

                        {{-- Mini KTM --}}
                        <div class="rounded-2xl border border-[#E7ECEC] bg-[#F8FAFA] p-2.5">
                            <div
                                class="flex h-6 w-6 items-center justify-center rounded-lg {{ $verificationStatus === 'approved' ? 'bg-[#E8F8F6] text-[#087F83]' : ($verificationStatus === 'rejected' ? 'bg-red-50 text-red-600' : 'bg-amber-50 text-amber-600') }}">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect width="20" height="14" x="2" y="5" rx="2" />
                                    <line x1="2" x2="22" y1="10" y2="10" />
                                </svg>
                            </div>
                            <span class="mt-2 block text-[11px] font-bold text-[#182B30]">KTM</span>
                            <span
                                class="block text-[10px] font-semibold {{ $verificationStatus === 'approved' ? 'text-[#087F83]' : ($verificationStatus === 'rejected' ? 'text-red-600' : ($hasKtm ? 'text-amber-600' : 'text-[#89999C]')) }}">
                                {{ $verificationStatus === 'approved' ? 'Valid' : ($verificationStatus === 'rejected' ? 'Tolak' : ($hasKtm ? 'Review' : 'Kosong')) }}
                            </span>
                        </div>

                        {{-- Mini Status Akun --}}
                        <div class="rounded-2xl border border-[#E7ECEC] bg-[#F8FAFA] p-2.5">
                            <div
                                class="flex h-6 w-6 items-center justify-center rounded-lg {{ $verificationStatus === 'approved' ? 'bg-[#E8F8F6] text-[#087F83]' : 'bg-[#EDF2F3] text-[#6B7D82]' }}">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
                                </svg>
                            </div>
                            <span class="mt-2 block text-[11px] font-bold text-[#182B30]">Akun</span>
                            <span
                                class="block text-[10px] font-semibold {{ $verificationStatus === 'approved' ? 'text-[#087F83]' : ($verificationStatus === 'rejected' ? 'text-red-600' : ($verificationStatus === 'pending' ? 'text-amber-600' : 'text-[#89999C]')) }}">
                                {{ $verificationStatus === 'approved' ? 'Aktif' : ($verificationStatus === 'rejected' ? 'Revisi' : ($verificationStatus === 'pending' ? 'Proses' : 'Draft')) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kolom 2: 2×2 Stat / Shortcut Bento Grid (1 Featured Gradient Card) --}}
            <div class="gx-reveal grid grid-cols-2 gap-4 lg:col-span-4" style="transition-delay: 110ms;">

                {{-- Featured Gradient Card --}}
                <a href="{{ route('account.verification') }}" data-tilt-card
                    class="gx-tilt-card group relative flex flex-col justify-between overflow-hidden rounded-3xl bg-gradient-to-br from-[#08BDB5] via-[#089B96] to-[#087F83] p-5 text-white shadow-lg shadow-[#08BDB5]/25 transition hover:shadow-xl hover:shadow-[#087F83]/30">

                    <div class="gx-card-glare absolute inset-0 rounded-3xl"></div>
                    <div
                        class="pointer-events-none absolute -bottom-8 -right-8 h-28 w-28 rounded-full bg-white/15 blur-2xl">
                    </div>

                    <div class="relative z-10 flex items-center justify-between gap-2">
                        <span class="text-xs font-bold text-white/90">Progres Akun</span>
                        <span
                            class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white/20 backdrop-blur-xs transition group-hover:scale-105">
                            <svg class="h-4 w-4 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
                                <path d="m9 12 2 2 4-4" />
                            </svg>
                        </span>
                    </div>

                    <div class="relative z-10 my-3">
                        <span class="font-heading text-3xl font-extrabold tracking-tight sm:text-4xl">
                            {{ $verificationPercent }}%
                        </span>
                    </div>

                    <div class="relative z-10 flex items-center gap-2">
                        <span
                            class="inline-flex items-center gap-1 rounded-full bg-white/20 px-2.5 py-0.5 text-[10px] font-bold text-white backdrop-blur-xs">
                            {{ $completedSteps }}/3 Tahap
                        </span>
                        <span class="truncate text-[10px] font-medium text-white/80">Identitas</span>
                    </div>
                </a>

                {{-- Card 2: Marketplace --}}
                <a href="{{ route('marketplace.index') }}"
                    class="group flex flex-col justify-between rounded-3xl border border-[#E7ECEC] bg-white p-5 shadow-sm shadow-[#182B30]/[0.02] transition-all hover:-translate-y-0.5 hover:border-[#C6EAE4] hover:shadow-md hover:shadow-[#087F83]/[0.06]">

                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold text-[#6B7D82]">Marketplace</span>
                        <span
                            class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-[#E8F8F6] text-[#087F83] transition group-hover:bg-[#08BDB5] group-hover:text-white">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                <path d="M3 6h18" />
                                <path d="M16 10a4 4 0 0 1-8 0" />
                            </svg>
                        </span>
                    </div>

                    <div class="my-3">
                        <span class="block font-heading text-xl font-extrabold text-[#182B30] sm:text-2xl">
                            Belanja
                        </span>
                        <span class="block text-[11px] font-medium text-[#89999C]">
                            Produk & jasa PCR
                        </span>
                    </div>

                    <span
                        class="inline-flex items-center gap-1 text-[11px] font-bold text-[#087F83] transition group-hover:translate-x-0.5">
                        Jelajahi
                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />
                        </svg>
                    </span>
                </a>

                {{-- Card 3: Pesanan Saya --}}
                <a href="{{ route('account.orders.index') }}"
                    class="group flex flex-col justify-between rounded-3xl border border-[#E7ECEC] bg-white p-5 shadow-sm shadow-[#182B30]/[0.02] transition-all hover:-translate-y-0.5 hover:border-[#C6EAE4] hover:shadow-md hover:shadow-[#087F83]/[0.06]">

                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold text-[#6B7D82]">Pesanan</span>
                        <span
                            class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-violet-50 text-violet-600 transition group-hover:bg-violet-600 group-hover:text-white">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z" />
                                <path d="M8 7h8" />
                                <path d="M8 11h6" />
                            </svg>
                        </span>
                    </div>

                    <div class="my-3">
                        <span class="block font-heading text-xl font-extrabold text-[#182B30] sm:text-2xl">
                            Aktivitas
                        </span>
                        <span class="block text-[11px] font-medium text-[#89999C]">
                            Meetup & COD
                        </span>
                    </div>

                    <span
                        class="inline-flex items-center gap-1 text-[11px] font-bold text-[#087F83] transition group-hover:translate-x-0.5">
                        Pantau
                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />
                        </svg>
                    </span>
                </a>

                {{-- Card 4: Pesan & Diskusi --}}
                <a href="{{ route('account.chat.index') }}"
                    class="group flex flex-col justify-between rounded-3xl border border-[#E7ECEC] bg-white p-5 shadow-sm shadow-[#182B30]/[0.02] transition-all hover:-translate-y-0.5 hover:border-[#C6EAE4] hover:shadow-md hover:shadow-[#087F83]/[0.06]">

                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold text-[#6B7D82]">Pesan</span>
                        <span
                            class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-600 transition group-hover:bg-sky-600 group-hover:text-white">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                            </svg>
                        </span>
                    </div>

                    <div class="my-3">
                        <span class="block font-heading text-xl font-extrabold text-[#182B30] sm:text-2xl">
                            Diskusi
                        </span>
                        <span class="block text-[11px] font-medium text-[#89999C]">
                            Chat penjual
                        </span>
                    </div>

                    <span
                        class="inline-flex items-center gap-1 text-[11px] font-bold text-[#087F83] transition group-hover:translate-x-0.5">
                        Buka Chat
                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />
                        </svg>
                    </span>
                </a>

            </div>

            {{-- Kolom 3: Grafik Alur Verifikasi (Interactive Hover Tooltip) --}}
            <div class="gx-reveal gx-bar-group relative z-10 flex flex-col justify-between rounded-3xl border border-[#E7ECEC] bg-white p-6 shadow-sm shadow-[#182B30]/[0.02] hover:z-30 focus-within:z-30 lg:col-span-4"
                style="transition-delay: 180ms;">

                <div class="flex items-start justify-between gap-2">
                    <div>
                        <h3 class="font-heading text-base font-extrabold tracking-tight text-[#182B30]">
                            Alur Verifikasi<span class="text-[#08BDB5]">.</span>
                        </h3>
                        <span class="mt-0.5 block text-xs text-[#89999C]">
                            Arahkan kursor ke tiap tahap
                        </span>
                    </div>

                    <div class="flex items-center gap-2.5 text-[10px] font-bold text-[#6B7D82]">
                        <span class="inline-flex cursor-help items-center gap-1"
                            title="Progres aktif atau tahap lanjutan">
                            <span class="h-2 w-2 rounded-full bg-[#08BDB5]"></span>
                            Aktif
                        </span>
                        <span class="inline-flex cursor-help items-center gap-1"
                            title="Tahap dasar yang sudah terpenuhi">
                            <span class="h-2 w-2 rounded-full bg-[#044B4E]"></span>
                            Dasar
                        </span>
                    </div>
                </div>

                {{-- Dual-Segment Capsule Bars dengan Tooltip --}}
                <div
                    class="gx-chart-grid relative mt-5 grid h-44 grid-cols-4 items-end gap-3 rounded-2xl border border-[#F0F4F4] bg-[#F8FAFA] px-4 pb-3 pt-5">
                    @foreach ($chartSteps as $step)
                        @php
                            $tipBottom = min(100, $step['hatch'] + $step['solid']);
                            $tipPosClass = match ($step['align']) {
                                'left' => 'left-0',
                                'right' => 'right-0',
                                default => 'left-1/2',
                            };
                            $tipTx = $step['align'] === 'center' ? '-50%' : '0px';
                            $arrowPosClass = match ($step['align']) {
                                'left' => 'left-[15px]',
                                'right' => 'right-[15px]',
                                default => 'left-1/2 -translate-x-1/2',
                            };
                        @endphp

                        <div tabindex="0" role="button" data-step-col
                            aria-label="{{ $step['title'] }}: {{ $step['status'] }}. {{ $step['desc'] }}"
                            class="gx-step-col flex h-full cursor-pointer flex-col items-center justify-end gap-2 rounded-xl outline-none focus-visible:ring-2 focus-visible:ring-[#08BDB5]/40">

                            {{-- Track Batang + Floating Tooltip --}}
                            <div class="relative flex h-full w-full max-w-[40px] flex-col justify-end gap-1.5">

                                {{-- Tooltip Melayang --}}
                                <div role="tooltip"
                                    class="gx-step-tooltip absolute z-40 w-44 rounded-2xl bg-[#182B30] p-3 text-left text-white shadow-xl shadow-[#182B30]/25 {{ $tipPosClass }}"
                                    style="bottom: calc({{ $tipBottom }}% + 16px); --tip-tx: {{ $tipTx }};">

                                    <div class="flex items-center justify-between gap-2">
                                        <span class="truncate text-[11px] font-extrabold text-white">
                                            {{ $step['title'] }}
                                        </span>
                                        <span class="h-2 w-2 shrink-0 rounded-full {{ $step['dotClass'] }}"></span>
                                    </div>

                                    <span
                                        class="mt-1.5 inline-flex items-center rounded-full px-2 py-0.5 text-[9px] font-bold uppercase tracking-[0.06em] {{ $step['statusClass'] }}">
                                        {{ $step['status'] }}
                                    </span>

                                    <span class="mt-2 block text-[11px] leading-snug text-white/80">
                                        {{ $step['desc'] }}
                                    </span>

                                    <span
                                        class="mt-1.5 block truncate border-t border-white/10 pt-1.5 text-[10px] font-medium text-white/55">
                                        {{ $step['meta'] }}
                                    </span>

                                    {{-- Panah Tooltip --}}
                                    <span
                                        class="pointer-events-none absolute -bottom-1 h-2.5 w-2.5 rotate-45 bg-[#182B30] {{ $arrowPosClass }}"></span>
                                </div>

                                {{-- Segmen Atas (Arsir) --}}
                                <div class="gx-bar-segment w-full rounded-lg {{ $step['hatchClass'] }}"
                                    style="--bar-h: {{ $step['hatch'] }}%;"></div>

                                {{-- Segmen Bawah (Solid) --}}
                                <div class="gx-bar-segment w-full rounded-lg {{ $step['done'] ? 'bg-[#044B4E]' : 'bg-[#182B30]/20' }}"
                                    style="--bar-h: {{ $step['solid'] }}%;"></div>
                            </div>

                            <span
                                class="gx-step-label rounded-full px-2 py-0.5 text-[11px] font-bold {{ $step['done'] ? 'text-[#182B30]' : 'text-[#9AA8AB]' }}">
                                {{ $step['label'] }}
                            </span>
                        </div>
                    @endforeach
                </div>

                {{-- Footer Status & Tautan --}}
                <div class="mt-4 flex items-center justify-between gap-2 text-xs">
                    <span class="font-medium text-[#6B7D82]">
                        Status: <strong class="font-bold text-[#182B30]">{{ $statusBadge['label'] }}</strong>
                    </span>
                    <a href="{{ route('account.verification') }}"
                        class="inline-flex items-center gap-1 font-bold text-[#087F83] transition hover:text-[#044B4E]">
                        Detail
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>

        </section>

        {{-- 3. DETAIL CHECKLIST VERIFIKASI & ALASAN PENOLAKAN --}}
        <section class="gx-reveal rounded-3xl border border-[#E7ECEC] bg-white p-5 sm:p-6"
            style="transition-delay: 220ms;">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                {{-- Campus Email --}}
                <div
                    class="flex items-start gap-3.5 rounded-2xl border border-[#E7ECEC] bg-[#F8FAFA] p-4 transition hover:border-[#C6EAE4]">
                    <div
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border {{ $emailVerified ? 'border-[#C6EAE4] bg-[#E8F8F6] text-[#087F83]' : 'border-amber-200 bg-amber-50 text-amber-600' }}">
                        @if ($emailVerified)
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 6 9 17l-5-5" />
                            </svg>
                        @else
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="20" height="16" x="2" y="4" rx="2" />
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                            </svg>
                        @endif
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="text-sm font-extrabold text-[#182B30]">Email Kampus</span>
                            <span
                                class="text-[11px] font-bold {{ $emailVerified ? 'text-[#087F83]' : 'text-amber-600' }}">
                                {{ $emailVerified ? 'Sudah diverifikasi' : 'Belum diverifikasi' }}
                            </span>
                        </div>
                        <span class="mt-1 block truncate text-xs font-medium text-[#6B7D82]">
                            {{ $campusEmail }}
                        </span>
                    </div>
                </div>

                {{-- Dokumen KTM --}}
                <div
                    class="flex items-start gap-3.5 rounded-2xl border border-[#E7ECEC] bg-[#F8FAFA] p-4 transition hover:border-[#C6EAE4]">
                    <div
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border {{ $verificationStatus === 'approved' ? 'border-[#C6EAE4] bg-[#E8F8F6] text-[#087F83]' : ($verificationStatus === 'rejected' ? 'border-red-200 bg-red-50 text-red-600' : 'border-amber-200 bg-amber-50 text-amber-600') }}">
                        @if ($hasKtm && $verificationStatus === 'approved')
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 6 9 17l-5-5" />
                            </svg>
                        @elseif ($verificationStatus === 'rejected')
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10" />
                                <line x1="12" x2="12" y1="8" y2="12" />
                                <line x1="12" x2="12.01" y1="16" y2="16" />
                            </svg>
                        @else
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="20" height="14" x="2" y="5" rx="2" />
                                <line x1="2" x2="22" y1="10" y2="10" />
                            </svg>
                        @endif
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="text-sm font-extrabold text-[#182B30]">Dokumen KTM</span>
                            <span class="text-[11px] font-bold {{ $ktmStatusTone }}">
                                {{ $ktmStatusText }}
                            </span>
                        </div>
                        <span class="mt-1 block truncate text-xs font-medium text-[#6B7D82]">
                            {{ $hasKtm ? 'Dokumen sudah diunggah' : 'Belum ada dokumen KTM' }}
                        </span>
                    </div>
                </div>

            </div>

            {{-- Rejection Reason (jika ditolak) --}}
            @if ($verificationStatus === 'rejected' && $verification?->rejection_reason)
                <div
                    class="mt-4 flex flex-col justify-between gap-4 rounded-2xl border border-red-200 bg-red-50/90 p-4 sm:flex-row sm:items-center">
                    <div class="min-w-0">
                        <span class="block text-xs font-extrabold uppercase tracking-[0.12em] text-red-700">
                            Alasan Penolakan
                        </span>
                        <span class="mt-1 block text-sm leading-relaxed text-red-700">
                            {{ $verification->rejection_reason }}
                        </span>
                    </div>

                    <a href="{{ route('account.verification') }}"
                        class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-full bg-red-600 px-5 py-2.5 text-xs font-bold text-white transition hover:bg-red-700">
                        <span>{{ $verificationActionLabel }}</span>
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />
                        </svg>
                    </a>
                </div>
            @endif
        </section>

        {{-- 4. BOTTOM BENTO ROW (Asimetris 5/7 ala Referensi) --}}
        <section class="grid grid-cols-1 items-start gap-5 xl:grid-cols-12">

            {{-- Kolom Kiri: Progress Bar + Kartu Digital Gradexia (3D Tilt Parallax) --}}
            <div class="min-w-0 space-y-5 xl:col-span-5">

                {{-- Kelengkapan Identitas Bar --}}
                <div class="gx-reveal rounded-3xl border border-[#E7ECEC] bg-white p-6 shadow-sm shadow-[#182B30]/[0.02]"
                    style="transition-delay: 250ms;">

                    <div class="flex items-center justify-between gap-2">
                        <h3 class="font-heading text-base font-extrabold tracking-tight text-[#182B30]">
                            Kelengkapan Identitas
                        </h3>
                        <span
                            class="inline-flex items-center rounded-full border border-[#C6EAE4] bg-[#E8F8F6] px-2.5 py-0.5 text-[11px] font-bold text-[#087F83]">
                            {{ $completedSteps }} dari 3
                        </span>
                    </div>

                    <div class="mt-4 h-3 w-full overflow-hidden rounded-full bg-[#EDF2F3]">
                        <div id="gx-progress-bar" data-target-width="{{ $verificationPercent }}%"
                            class="gx-progress-stripe h-full w-0 rounded-full transition-all duration-1000 ease-out">
                        </div>
                    </div>

                    <div class="mt-3 flex items-center justify-between gap-2 text-xs">
                        <span class="font-medium text-[#6B7D82]">
                            <strong class="font-extrabold text-[#182B30]">{{ $verificationPercent }}%</strong>
                            selesai diverifikasi
                        </span>
                        <span class="font-bold text-[#89999C]">Target 100%</span>
                    </div>
                </div>

                {{-- Kartu Mahasiswa Digital / Campus Pass --}}
                <div class="gx-reveal overflow-hidden rounded-3xl border border-[#E7ECEC] bg-white p-6 shadow-sm shadow-[#182B30]/[0.02]"
                    style="transition-delay: 300ms;">

                    <div class="mb-5 flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <span
                                class="flex h-8 w-8 items-center justify-center rounded-xl border border-[#E7ECEC] bg-[#F8FAFA] text-[#087F83]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect width="20" height="14" x="2" y="5" rx="2" />
                                    <line x1="2" x2="22" y1="10" y2="10" />
                                </svg>
                            </span>
                            <h3 class="font-heading text-base font-extrabold tracking-tight text-[#182B30]">
                                Kartu Gradexia
                            </h3>
                        </div>

                        <a href="{{ $verificationStatus === 'approved' ? route('account.profile.edit') : route('account.verification') }}"
                            class="rounded-full border border-[#E2EAEA] bg-[#F8FAFA] px-3 py-1 text-[11px] font-bold text-[#52666A] transition hover:border-[#08BDB5]/50 hover:bg-[#E8F8F6] hover:text-[#087F83]">
                            {{ $verificationStatus === 'approved' ? 'Lihat Profil' : $verificationActionLabel }}
                        </a>
                    </div>

                    {{-- Deck 2 Kartu Tumpuk dengan 3D Tilt Parallax --}}
                    <div class="gx-tilt-stage relative h-48 sm:h-52">

                        {{-- Kartu Belakang Vibrant Teal --}}
                        <div
                            class="pointer-events-none absolute right-0 top-2 h-[88%] w-[72%] overflow-hidden rounded-3xl bg-gradient-to-br from-[#08BDB5] via-[#089B96] to-[#087F83] p-5 text-white shadow-lg shadow-[#08BDB5]/20">
                            <div
                                class="pointer-events-none absolute -right-6 -top-6 h-24 w-24 rounded-full bg-white/15 blur-xl">
                            </div>
                            <div class="flex justify-end">
                                <svg class="h-5 w-5 text-white/80" viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M12 2l2.2 6.8L21 11l-6.8 2.2L12 20l-2.2-6.8L3 11l6.8-2.2L12 2z" />
                                </svg>
                            </div>
                            <div class="mt-auto flex h-[calc(100%-24px)] flex-col items-end justify-end">
                                <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-white/75">
                                    PCR Campus
                                </span>
                                <span class="font-heading text-sm font-extrabold text-white">
                                    Seller Ready
                                </span>
                            </div>
                        </div>

                        {{-- Kartu Utama Dark Deep Teal (interaktif mouse tilt) --}}
                        <div data-tilt-card
                            class="gx-tilt-card relative z-10 flex h-full w-[82%] flex-col justify-between overflow-hidden rounded-3xl bg-gradient-to-br from-[#182B30] via-[#0A3A3D] to-[#044B4E] p-5 text-white shadow-xl shadow-[#182B30]/20 sm:w-[78%]">

                            {{-- Glare mengikuti cursor --}}
                            <div class="gx-card-glare absolute inset-0 rounded-3xl"></div>

                            {{-- Kotak geometris halus --}}
                            <div class="pointer-events-none absolute right-5 top-5 h-12 w-12 rounded-xl bg-white/[0.06]"></div>
                            <div class="pointer-events-none absolute bottom-8 right-12 h-16 w-16 rounded-2xl bg-[#08BDB5]/[0.10]"></div>

                            <div class="relative z-10 flex items-center justify-between gap-2">
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.12em] text-white backdrop-blur-xs">
                                    <span
                                        class="h-1.5 w-1.5 rounded-full {{ $verificationStatus === 'approved' ? 'bg-[#08BDB5]' : ($verificationStatus === 'rejected' ? 'bg-red-400' : 'bg-amber-400') }}"></span>
                                    {{ $verificationStatus === 'approved' ? 'Verified' : ($verificationStatus === 'rejected' ? 'Revision' : ($verificationStatus === 'pending' ? 'Pending' : 'Active')) }}
                                </span>

                                <div class="flex -space-x-2">
                                    <span class="h-5 w-5 rounded-full bg-[#08BDB5]/85"></span>
                                    <span class="h-5 w-5 rounded-full bg-white/40 backdrop-blur-xs"></span>
                                </div>
                            </div>

                            <div class="relative z-10">
                                <span class="block text-[10px] font-semibold uppercase tracking-[0.2em] text-white/60">
                                    Gradexia Member
                                </span>
                                <span
                                    class="mt-1 block truncate font-heading text-lg font-extrabold tracking-tight text-white">
                                    {{ $userName }}
                                </span>
                                <div class="mt-3 flex items-end justify-between gap-2">
                                    <div class="min-w-0">
                                        <span class="block text-[9px] uppercase tracking-[0.16em] text-white/50">
                                            Institusi
                                        </span>
                                        <span class="block truncate text-xs font-bold text-white/90">
                                            Politeknik Caltex Riau
                                        </span>
                                    </div>
                                    <span
                                        class="shrink-0 rounded-lg border border-white/15 bg-white/10 px-2 py-0.5 font-mono text-[10px] font-bold text-[#9CEAE5]">
                                        {{ $emailVerified ? 'EMAIL OK' : 'UNVERIF' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

            {{-- Kolom Kanan: Akses Cepat Bergaya Tabel (dengan Search + Filter) --}}
            <div class="gx-reveal min-w-0 overflow-hidden rounded-3xl border border-[#E7ECEC] bg-white shadow-sm shadow-[#182B30]/[0.02] xl:col-span-7"
                style="transition-delay: 280ms;">

                {{-- Header & Toolbar --}}
                <div
                    class="flex flex-col gap-3 border-b border-[#F0F4F4] px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div>
                        <h3 class="font-heading text-base font-extrabold tracking-tight text-[#182B30] sm:text-lg">
                            Akses Cepat<span class="text-[#08BDB5]">.</span>
                        </h3>
                        <span class="mt-0.5 block text-xs text-[#89999C]">
                            Semua fitur marketplace dan akun dalam satu tempat.
                        </span>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        {{-- Mini Search Pill --}}
                        <div
                            class="group flex items-center rounded-full border border-[#E2EAEA] bg-[#F8FAFA] px-3.5 py-1.5 transition focus-within:border-[#08BDB5] focus-within:bg-white focus-within:ring-4 focus-within:ring-[#08BDB5]/15">
                            <svg class="h-3.5 w-3.5 shrink-0 text-[#89999C] group-focus-within:text-[#087F83]"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8" />
                                <path d="m21 21-4.3-4.3" />
                            </svg>
                            <input id="gx-quick-search" type="text" placeholder="Cari fitur..."
                                class="ml-2 w-28 bg-transparent text-xs font-medium text-[#182B30] placeholder:text-[#9AA8AB] outline-none sm:w-36">
                        </div>

                        {{-- Filter Pills --}}
                        <div class="flex items-center gap-1 rounded-full border border-[#E7ECEC] bg-[#F8FAFA] p-1">
                            @foreach (['all' => 'Semua', 'belanja' => 'Belanja', 'jualan' => 'Jualan', 'akun' => 'Akun'] as $key => $label)
                                <button type="button" data-quick-filter="{{ $key }}"
                                    aria-pressed="{{ $key === 'all' ? 'true' : 'false' }}"
                                    class="cursor-pointer rounded-full px-2.5 py-1 text-[11px] transition {{ $key === 'all' ? 'bg-white font-bold text-[#087F83] shadow-xs' : 'font-semibold text-[#6B7D82] hover:text-[#182B30]' }}">
                                    {{ $label }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Table Header (Desktop) --}}
                <div
                    class="hidden grid-cols-12 items-center gap-3 border-b border-[#F0F4F4] bg-[#FCFDFD] px-6 py-3 text-[11px] font-bold uppercase tracking-[0.12em] text-[#89999C] sm:grid">
                    <span class="col-span-2">Kode</span>
                    <span class="col-span-5">Fitur</span>
                    <span class="col-span-2">Kategori</span>
                    <span class="col-span-3 text-right">Status</span>
                </div>

                {{-- List Rows --}}
                <div id="gx-quick-list" class="divide-y divide-[#F0F4F4]">
                    @foreach ($quickActions as $action)
                        <a href="{{ $action['route'] }}" data-quick-row data-category="{{ $action['category'] }}"
                            data-search="{{ mb_strtolower($action['title'] . ' ' . $action['desc'] . ' ' . $action['categoryLabel']) }}"
                            class="group grid grid-cols-1 items-center gap-2 px-5 py-3.5 transition hover:bg-[#F8FAFA] sm:grid-cols-12 sm:gap-3 sm:px-6">

                            {{-- Kode --}}
                            <div class="hidden sm:col-span-2 sm:block">
                                <span
                                    class="font-mono text-xs font-bold text-[#89999C] transition group-hover:text-[#087F83]">
                                    GX_{{ $action['code'] }}
                                </span>
                            </div>

                            {{-- Icon + Judul + Deskripsi --}}
                            <div class="flex min-w-0 items-center gap-3 sm:col-span-5">
                                <div
                                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl transition group-hover:scale-105 {{ $action['iconBg'] }}">
                                    @switch($action['icon'])
                                        @case('bag')
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                                <path d="M3 6h18" />
                                                <path d="M16 10a4 4 0 0 1-8 0" />
                                            </svg>
                                        @break

                                        @case('cart')
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <circle cx="8" cy="21" r="1" />
                                                <circle cx="19" cy="21" r="1" />
                                                <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                                            </svg>
                                        @break

                                        @case('receipt')
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z" />
                                                <path d="M8 7h8" />
                                                <path d="M8 11h8" />
                                            </svg>
                                        @break

                                        @case('chat')
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                                            </svg>
                                        @break

                                        @case('inbox')
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <polyline points="22 12 16 12 14 15 10 15 8 12 2 12" />
                                                <path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z" />
                                            </svg>
                                        @break

                                        @case('box')
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path d="m7.5 4.27 9 5.15" />
                                                <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                                <path d="m3.3 7 8.7 5 8.7-5" />
                                                <path d="M12 22V12" />
                                            </svg>
                                        @break

                                        @case('user')
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                                <circle cx="12" cy="7" r="4" />
                                            </svg>
                                        @break

                                        @default
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
                                                <path d="m9 12 2 2 4-4" />
                                            </svg>
                                    @endswitch
                                </div>

                                <div class="min-w-0 flex-1">
                                    <span
                                        class="block truncate text-sm font-bold text-[#182B30] transition group-hover:text-[#087F83]">
                                        {{ $action['title'] }}
                                    </span>
                                    <span class="block truncate text-[11px] text-[#89999C]">
                                        {{ $action['desc'] }}
                                    </span>
                                </div>
                            </div>

                            {{-- Kategori --}}
                            <div class="hidden sm:col-span-2 sm:block">
                                <span
                                    class="inline-flex items-center rounded-full border border-[#E7ECEC] bg-[#F8FAFA] px-2.5 py-0.5 text-[11px] font-semibold text-[#52666A]">
                                    {{ $action['categoryLabel'] }}
                                </span>
                            </div>

                            {{-- Status + Panah --}}
                            <div class="flex items-center justify-between gap-2 sm:col-span-3 sm:justify-end">
                                <span
                                    class="inline-flex items-center rounded-full border border-[#E7ECEC] bg-[#F8FAFA] px-2 py-0.5 text-[10px] font-semibold text-[#52666A] sm:hidden">
                                    {{ $action['categoryLabel'] }}
                                </span>

                                <div class="flex items-center gap-2">
                                    <span
                                        class="inline-flex items-center gap-1.5 text-xs font-bold {{ $action['statusText'] }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $action['dot'] }}"></span>
                                        {{ $action['status'] }}
                                    </span>

                                    <svg class="h-4 w-4 text-[#C2CED0] transition group-hover:translate-x-0.5 group-hover:text-[#08BDB5]"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m9 18 6-6-6-6" />
                                    </svg>
                                </div>
                            </div>

                        </a>
                    @endforeach
                </div>

                {{-- Empty State Hasil Filter --}}
                <div id="gx-quick-empty" class="hidden flex-col items-center justify-center px-6 py-12 text-center">
                    <span class="block text-sm font-bold text-[#182B30]">Fitur tidak ditemukan</span>
                    <span class="mt-1 block text-xs text-[#89999C]">Coba kata kunci atau kategori lain.</span>
                </div>

            </div>

        </section>

        {{-- 5. PARALLAX CAMPUS SHOWCASE BANNER --}}
        <section data-parallax-section
            class="gx-reveal relative min-h-[260px] overflow-hidden rounded-3xl border border-[#C6EAE4]/60 bg-[#044B4E] sm:min-h-[300px]"
            style="transition-delay: 320ms;">

            {{-- Layer Background Foto Parallax --}}
            <div data-parallax-speed="0.18"
                class="gx-parallax-layer pointer-events-none absolute -inset-y-16 inset-x-0">
                <img src="https://images.pexels.com/photos/6684514/pexels-photo-6684514.jpeg?auto=compress&cs=tinysrgb&w=1400"
                    alt="Mahasiswa belajar bersama di kampus"
                    loading="lazy"
                    class="h-full w-full object-cover object-center opacity-40"
                    onerror="this.style.display='none';">
            </div>

            {{-- Gradient Overlay Warna Dasar Gradexia --}}
            <div
                class="pointer-events-none absolute inset-0 bg-gradient-to-r from-[#044B4E]/95 via-[#087F83]/85 to-[#08BDB5]/55">
            </div>

            {{-- Ambient Glow Parallax --}}
            <div data-parallax-speed="-0.12"
                class="gx-parallax-layer pointer-events-none absolute -right-12 -top-12 h-64 w-64 rounded-full bg-[#08BDB5]/35 blur-3xl">
            </div>
            <div data-parallax-speed="0.1"
                class="gx-parallax-layer pointer-events-none absolute -bottom-16 left-1/3 h-48 w-48 rounded-full bg-[#E8F8F6]/15 blur-3xl">
            </div>

            {{-- Konten Foreground --}}
            <div
                class="relative z-10 flex flex-col items-start justify-between gap-8 p-7 sm:p-10 lg:flex-row lg:items-center">

                <div class="max-w-xl">
                    <span
                        class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/15 px-3.5 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-white backdrop-blur-xs">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#9CEAE5]"></span>
                        Politeknik Caltex Riau
                    </span>

                    <h2 class="mt-4 font-heading text-2xl font-extrabold leading-tight tracking-tight text-white sm:text-3xl">
                        Satu kampus, banyak peluang<span class="text-[#9CEAE5]">.</span>
                    </h2>

                    <span class="mt-2.5 block text-sm leading-relaxed text-white/85 sm:text-[15px]">
                        Gradexia hadir untuk menghubungkan mahasiswa melalui aktivitas jual beli yang lebih mudah, aman,
                        dan terorganisir di lingkungan kampus.
                    </span>

                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        <a href="{{ route('marketplace.index') }}"
                            class="inline-flex items-center gap-2 rounded-full bg-white px-6 py-2.5 text-sm font-bold text-[#044B4E] shadow-lg shadow-[#044B4E]/20 transition hover:-translate-y-0.5 hover:bg-[#E8F8F6]">
                            <span>Jelajahi Marketplace</span>
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14" />
                                <path d="m12 5 7 7-7 7" />
                            </svg>
                        </a>

                        <a href="{{ route('account.profile.edit') }}"
                            class="inline-flex items-center gap-2 rounded-full border border-white/30 bg-white/10 px-5 py-2.5 text-sm font-semibold text-white backdrop-blur-xs transition hover:bg-white/20">
                            <span>Lengkapi Profil</span>
                        </a>
                    </div>
                </div>

                {{-- Floating Glass Photo Card (Counter-Parallax) --}}
                <div data-parallax-speed="-0.1"
                    class="gx-parallax-layer hidden w-72 shrink-0 overflow-hidden rounded-3xl border border-white/25 bg-white/10 p-2.5 shadow-2xl shadow-[#044B4E]/35 backdrop-blur-md lg:block">
                    <div class="relative h-36 w-full overflow-hidden rounded-2xl bg-[#087F83]/60">
                        <img src="https://images.pexels.com/photos/8199133/pexels-photo-8199133.jpeg?auto=compress&cs=tinysrgb&w=800"
                            alt="Suasana belajar digital mahasiswa"
                            loading="lazy"
                            class="h-full w-full object-cover transition duration-700 hover:scale-105"
                            onerror="this.style.display='none';">
                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#044B4E]/75 via-transparent to-transparent"></div>
                        <span
                            class="absolute bottom-2.5 left-3 inline-flex items-center gap-1.5 rounded-full bg-white/90 px-2.5 py-0.5 text-[10px] font-bold text-[#044B4E]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#08BDB5]"></span>
                            Komunitas Kampus
                        </span>
                    </div>
                    <div class="px-1.5 pb-1 pt-2.5 text-white">
                        <span class="block text-xs font-extrabold">Transaksi Sesama Mahasiswa</span>
                        <span class="mt-0.5 block text-[11px] text-white/75">
                            Aman dengan verifikasi KTM & meetup COD
                        </span>
                    </div>
                </div>

            </div>
        </section>

    </div>

    {{-- SCRIPT: Scroll Parallax, 3D Tilt Cards, Reveal Observer, Progress Bar, Tooltip & Filter --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const prefersReduced = window.matchMedia &&
                window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // 1. Scroll Reveal + Trigger Progress Bar & Capsule Chart
            const revealItems = document.querySelectorAll('.gx-reveal');
            const progressBar = document.getElementById('gx-progress-bar');

            function activateProgress() {
                if (!progressBar) return;
                const target = progressBar.dataset.targetWidth || '0%';
                requestAnimationFrame(function() {
                    progressBar.style.width = target;
                });
            }

            if (prefersReduced || !('IntersectionObserver' in window)) {
                revealItems.forEach(el => el.classList.add('is-visible'));
                activateProgress();
            } else {
                const observer = new IntersectionObserver(function(entries) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            if (entry.target.contains(progressBar)) {
                                activateProgress();
                            }
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12 });

                revealItems.forEach(el => observer.observe(el));

                // Fallback agar progress bar tetap terisi meski langsung di viewport
                setTimeout(activateProgress, 350);
            }

            // 2. Scroll-Driven Parallax (GPU-accelerated translate3d)
            if (!prefersReduced) {
                const parallaxSections = Array.from(document.querySelectorAll('[data-parallax-section]'));
                let ticking = false;

                function updateParallax() {
                    const vh = window.innerHeight || document.documentElement.clientHeight;

                    parallaxSections.forEach(function(section) {
                        const rect = section.getBoundingClientRect();
                        if (rect.bottom < -120 || rect.top > vh + 120) return;

                        const centerOffset = (rect.top + rect.height / 2) - (vh / 2);
                        const layers = section.querySelectorAll('[data-parallax-speed]');

                        layers.forEach(function(layer) {
                            const speed = parseFloat(layer.dataset.parallaxSpeed || '0');
                            const y = -(centerOffset * speed);
                            layer.style.transform = `translate3d(0, ${y.toFixed(2)}px, 0)`;
                        });
                    });

                    ticking = false;
                }

                window.addEventListener('scroll', function() {
                    if (!ticking) {
                        ticking = true;
                        requestAnimationFrame(updateParallax);
                    }
                }, { passive: true });

                window.addEventListener('resize', updateParallax, { passive: true });
                updateParallax();
            }

            // 3. Mouse-Tracking 3D Tilt + Glare Parallax pada Kartu
            if (!prefersReduced && window.matchMedia('(hover: hover)').matches) {
                const tiltCards = document.querySelectorAll('[data-tilt-card]');

                tiltCards.forEach(function(card) {
                    card.addEventListener('mousemove', function(event) {
                        const rect = card.getBoundingClientRect();
                        const px = (event.clientX - rect.left) / rect.width;
                        const py = (event.clientY - rect.top) / rect.height;

                        const rotateY = (px - 0.5) * 10;
                        const rotateX = (0.5 - py) * 8;

                        card.style.transform =
                            `rotateX(${rotateX.toFixed(2)}deg) rotateY(${rotateY.toFixed(2)}deg) translateY(-2px)`;
                        card.style.setProperty('--glare-x', `${(px * 100).toFixed(1)}%`);
                        card.style.setProperty('--glare-y', `${(py * 100).toFixed(1)}%`);
                    });

                    card.addEventListener('mouseleave', function() {
                        card.style.transform = 'rotateX(0deg) rotateY(0deg) translateY(0px)';
                    });
                });
            }

            // 4. Filter & Pencarian Akses Cepat
            const searchInput = document.getElementById('gx-quick-search');
            const filterButtons = Array.from(document.querySelectorAll('[data-quick-filter]'));
            const rows = Array.from(document.querySelectorAll('[data-quick-row]'));
            const emptyState = document.getElementById('gx-quick-empty');

            const activeBtn = ['bg-white', 'font-bold', 'text-[#087F83]', 'shadow-xs'];
            const inactiveBtn = ['font-semibold', 'text-[#6B7D82]', 'hover:text-[#182B30]'];
            let activeCategory = 'all';

            function applyQuickFilter() {
                const query = (searchInput?.value || '').trim().toLowerCase();
                let visible = 0;

                rows.forEach(function(row) {
                    const cat = row.dataset.category || '';
                    const hay = row.dataset.search || '';
                    const matchCat = activeCategory === 'all' || cat === activeCategory;
                    const matchQuery = query === '' || hay.includes(query);
                    const show = matchCat && matchQuery;

                    row.classList.toggle('hidden', !show);
                    if (show) visible++;
                });

                if (emptyState) {
                    emptyState.classList.toggle('hidden', visible > 0);
                    emptyState.classList.toggle('flex', visible === 0);
                }
            }

            filterButtons.forEach(function(btn) {
                btn.addEventListener('click', function() {
                    activeCategory = btn.dataset.quickFilter || 'all';
                    filterButtons.forEach(function(b) {
                        const isCurrent = b === btn;
                        b.setAttribute('aria-pressed', isCurrent ? 'true' : 'false');
                        if (isCurrent) {
                            b.classList.remove(...inactiveBtn);
                            b.classList.add(...activeBtn);
                        } else {
                            b.classList.remove(...activeBtn);
                            b.classList.add(...inactiveBtn);
                        }
                    });
                    applyQuickFilter();
                });
            });

            searchInput?.addEventListener('input', applyQuickFilter);

            // 5. Toggle tooltip Alur Verifikasi saat tap/klik (mobile-friendly)
            const stepCols = Array.from(document.querySelectorAll('[data-step-col]'));
            stepCols.forEach(function(col) {
                col.addEventListener('click', function(event) {
                    event.stopPropagation();
                    const wasOpen = col.classList.contains('is-open');
                    stepCols.forEach(c => c.classList.remove('is-open'));
                    if (!wasOpen) col.classList.add('is-open');
                });
            });

            document.addEventListener('click', function() {
                stepCols.forEach(c => c.classList.remove('is-open'));
            });
        });
    </script>

@endsection