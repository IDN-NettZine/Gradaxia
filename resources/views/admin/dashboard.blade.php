@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-heading', 'Dashboard')

@section('content')

    @php
        $fmtNum = static fn ($val): string => number_format((int) $val, 0, ',', '.');
        $fmtPct = static fn (float $val): string => $val == floor($val)
            ? number_format($val, 0, ',', '.')
            : number_format($val, 1, ',', '.');

        // ------------------------------------------------------------------
        // Statistik verifikasi & data segmen gauge
        // ------------------------------------------------------------------
        $approvedCount = (int) $approvedVerifications;
        $pendingCount = (int) $pendingVerifications;
        $rejectedCount = (int) $rejectedVerifications;
        $totalVerifications = $approvedCount + $pendingCount + $rejectedCount;

        $approvedPercent = $totalVerifications > 0
            ? round(($approvedCount / $totalVerifications) * 100)
            : 0;

        $approvedArc = $totalVerifications > 0
            ? ($approvedCount / $totalVerifications) * 100
            : 0;

        $pendingArc = $totalVerifications > 0
            ? ($pendingCount / $totalVerifications) * 100
            : 0;

        $rejectedArc = $totalVerifications > 0
            ? ($rejectedCount / $totalVerifications) * 100
            : 0;

        $verificationSegments = [
            [
                'key' => 'approved',
                'label' => 'Disetujui',
                'count' => $approvedCount,
                'arc' => $approvedArc,
                'offset' => 0,
                'pct' => $totalVerifications > 0 ? ($approvedCount / $totalVerifications) * 100 : 0,
                'color' => '#087F83',
                'activeBg' => 'border-[#C3E6E2] bg-[#E8F8F6] text-[#043F42]',
                'desc' => 'Identitas mahasiswa sudah diverifikasi oleh admin.',
            ],
            [
                'key' => 'pending',
                'label' => 'Pending',
                'count' => $pendingCount,
                'arc' => $pendingArc,
                'offset' => $approvedArc,
                'pct' => $totalVerifications > 0 ? ($pendingCount / $totalVerifications) * 100 : 0,
                'color' => '#E59F1B',
                'activeBg' => 'border-[#F0D9AC] bg-[#FEF8EC] text-[#9A6A16]',
                'desc' => 'Pengajuan sedang menunggu pemeriksaan dokumen KTM.',
            ],
            [
                'key' => 'rejected',
                'label' => 'Ditolak',
                'count' => $rejectedCount,
                'arc' => $rejectedArc,
                'offset' => $approvedArc + $pendingArc,
                'pct' => $totalVerifications > 0 ? ($rejectedCount / $totalVerifications) * 100 : 0,
                'color' => '#DC5555',
                'activeBg' => 'border-[#F3C6C6] bg-[#FDF1F1] text-[#B83B3B]',
                'desc' => 'Pengajuan tidak memenuhi persyaratan verifikasi.',
            ],
        ];

        // ------------------------------------------------------------------
        // Distribusi mini diagram: Aktivitas Marketplace
        // ------------------------------------------------------------------
        $totalStoresInt = (int) $totalStores;
        $activeStoresInt = (int) $activeStores;
        $inactiveStoresInt = (int) $inactiveStores;
        $suspendedStoresInt = (int) $suspendedStores;
        $otherStores = max(0, $totalStoresInt - ($activeStoresInt + $inactiveStoresInt + $suspendedStoresInt));
        $storesDenom = max($totalStoresInt, $activeStoresInt + $inactiveStoresInt + $suspendedStoresInt);

        $storeSegments = array_values(array_filter([
            [
                'label' => 'Toko Aktif',
                'count' => $activeStoresInt,
                'color' => '#1B9E63',
                'desc' => 'Beroperasi normal dan tampil di marketplace.',
            ],
            [
                'label' => 'Toko Nonaktif',
                'count' => $inactiveStoresInt,
                'color' => '#9FB0B3',
                'desc' => 'Sedang tidak aktif atau ditutup sementara oleh penjual.',
            ],
            [
                'label' => 'Toko Suspend',
                'count' => $suspendedStoresInt,
                'color' => '#DC5555',
                'desc' => 'Ditangguhkan sementara oleh admin.',
            ],
            [
                'label' => 'Status Lainnya',
                'count' => $otherStores,
                'color' => '#CBD8D8',
                'desc' => 'Toko dengan status di luar kategori utama.',
            ],
        ], static fn ($seg): bool => $seg['count'] > 0));

        $totalProductsInt = (int) $totalProducts;
        $publishedProductsInt = (int) $publishedProducts;
        $pendingProductsInt = (int) $pendingProducts;
        $rejectedProductsInt = (int) $rejectedProducts;
        $otherProducts = max(0, $totalProductsInt - ($publishedProductsInt + $pendingProductsInt + $rejectedProductsInt));
        $productsDenom = max($totalProductsInt, $publishedProductsInt + $pendingProductsInt + $rejectedProductsInt);

        $productSegments = array_values(array_filter([
            [
                'label' => 'Produk Terbit',
                'count' => $publishedProductsInt,
                'color' => '#1B9E63',
                'desc' => 'Sudah tayang dan dapat dibeli mahasiswa.',
            ],
            [
                'label' => 'Produk Pending',
                'count' => $pendingProductsInt,
                'color' => '#E59F1B',
                'desc' => 'Menunggu moderasi sebelum ditayangkan.',
            ],
            [
                'label' => 'Produk Ditolak',
                'count' => $rejectedProductsInt,
                'color' => '#DC5555',
                'desc' => 'Tidak lolos moderasi marketplace.',
            ],
            [
                'label' => 'Status Lainnya',
                'count' => $otherProducts,
                'color' => '#CBD8D8',
                'desc' => 'Draft atau status produk lainnya.',
            ],
        ], static fn ($seg): bool => $seg['count'] > 0));

        $totalOrdersInt = (int) $totalOrders;
        $completedOrdersInt = (int) $completedOrders;
        $pendingOrdersInt = (int) $pendingOrders;
        $cancelledOrdersInt = (int) $cancelledOrders;
        $inProgressOrdersInt = max(0, $totalOrdersInt - ($completedOrdersInt + $pendingOrdersInt + $cancelledOrdersInt));
        $ordersDenom = max($totalOrdersInt, $completedOrdersInt + $pendingOrdersInt + $cancelledOrdersInt);

        $orderSegments = array_values(array_filter([
            [
                'label' => 'Pesanan Selesai',
                'count' => $completedOrdersInt,
                'color' => '#087F83',
                'desc' => 'Transaksi telah tuntas dan diserahterimakan.',
            ],
            [
                'label' => 'Pesanan Diproses',
                'count' => $inProgressOrdersInt,
                'color' => '#2B82B2',
                'desc' => 'Pesanan dikonfirmasi atau siap untuk meetup.',
            ],
            [
                'label' => 'Pesanan Pending',
                'count' => $pendingOrdersInt,
                'color' => '#E59F1B',
                'desc' => 'Menunggu konfirmasi awal dari penjual.',
            ],
            [
                'label' => 'Pesanan Batal',
                'count' => $cancelledOrdersInt,
                'color' => '#DC5555',
                'desc' => 'Transaksi dibatalkan sebelum selesai.',
            ],
        ], static fn ($seg): bool => $seg['count'] > 0));

        $totalReportsInt = (int) $totalReports;
        $pendingReportsInt = (int) $pendingReports;
        $reviewedReportsInt = (int) $reviewedReports;
        $resolvedReportsInt = (int) $resolvedReports;
        $rejectedReportsInt = (int) $rejectedReports;
        $otherReports = max(0, $totalReportsInt - ($pendingReportsInt + $reviewedReportsInt + $resolvedReportsInt + $rejectedReportsInt));
        $reportsDenom = max($totalReportsInt, $pendingReportsInt + $reviewedReportsInt + $resolvedReportsInt + $rejectedReportsInt);

        $reportSegments = array_values(array_filter([
            [
                'label' => 'Laporan Pending',
                'count' => $pendingReportsInt,
                'color' => '#E59F1B',
                'desc' => 'Belum diperiksa oleh admin.',
            ],
            [
                'label' => 'Laporan Ditinjau',
                'count' => $reviewedReportsInt,
                'color' => '#087F83',
                'desc' => 'Sedang dalam proses peninjauan.',
            ],
            [
                'label' => 'Laporan Selesai',
                'count' => $resolvedReportsInt,
                'color' => '#1B9E63',
                'desc' => 'Sudah ditindaklanjuti dan diselesaikan.',
            ],
            [
                'label' => 'Laporan Ditolak',
                'count' => $rejectedReportsInt,
                'color' => '#DC5555',
                'desc' => 'Dinyatakan tidak valid atau ditolak.',
            ],
            [
                'label' => 'Status Lainnya',
                'count' => $otherReports,
                'color' => '#CBD8D8',
                'desc' => 'Laporan dengan status lainnya.',
            ],
        ], static fn ($seg): bool => $seg['count'] > 0));

        // ------------------------------------------------------------------
        // Grafik pesanan (7 hari terakhir)
        // ------------------------------------------------------------------
        $ordersCount = $ordersChart->count();
        $maxOrdersRaw = $ordersCount > 0 ? (int) ($ordersChart->max('total') ?? 0) : 0;
        $maxOrders = max(1, $maxOrdersRaw);
        $ordersMid = $maxOrdersRaw >= 2 ? (int) round($maxOrdersRaw / 2) : null;
        $totalOrdersWeek = (int) $ordersChart->sum('total');
        $avgOrders = $ordersCount > 0 ? $totalOrdersWeek / $ordersCount : 0;
        $avgOrdersText = $fmtPct($avgOrders);

        // ------------------------------------------------------------------
        // Grafik pertumbuhan pengguna (6 bulan terakhir)
        // ------------------------------------------------------------------
        $usersCount = $userGrowthChart->count();
        $maxUsersRaw = $usersCount > 0 ? (int) ($userGrowthChart->max('total') ?? 0) : 0;
        $maxUsers = max(1, $maxUsersRaw);
        $usersMid = $maxUsersRaw >= 2 ? (int) round($maxUsersRaw / 2) : null;
        $totalNewUsers = (int) $userGrowthChart->sum('total');
        $prevMonthUsers = null;

        // ------------------------------------------------------------------
        // Status pesanan & laporan (selaras dengan seluruh panel Gradexia)
        // ------------------------------------------------------------------
        $orderStatusLabels = [
            'pending' => [
                'label' => 'Pending',
                'class' => 'border-[#F0D9AC] bg-[#FEF8EC] text-[#9A6A16]',
                'dot' => 'bg-[#D6921A]',
            ],
            'confirmed' => [
                'label' => 'Dikonfirmasi',
                'class' => 'border-[#C7DFEE] bg-[#F0F7FC] text-[#1D5E82]',
                'dot' => 'bg-[#2B82B2]',
            ],
            'ready_for_meetup' => [
                'label' => 'Siap Meetup',
                'class' => 'border-[#DED2F2] bg-[#F4F0FA] text-[#5F3F99]',
                'dot' => 'bg-[#7E57C2]',
            ],
            'completed' => [
                'label' => 'Selesai',
                'class' => 'border-[#C3E6E2] bg-[#E8F8F6] text-[#087F83]',
                'dot' => 'bg-[#08BDB5]',
            ],
            'cancelled' => [
                'label' => 'Dibatalkan',
                'class' => 'border-[#F3C6C6] bg-[#FDF1F1] text-[#B83B3B]',
                'dot' => 'bg-[#DC5555]',
            ],
        ];

        $reportStatusLabels = [
            'pending' => [
                'label' => 'Pending',
                'class' => 'border-[#F0D9AC] bg-[#FEF8EC] text-[#9A6A16]',
                'dot' => 'bg-[#D6921A]',
            ],
            'reviewed' => [
                'label' => 'Ditinjau',
                'class' => 'border-[#C3E6E2] bg-[#E8F8F6] text-[#087F83]',
                'dot' => 'bg-[#08BDB5]',
            ],
            'resolved' => [
                'label' => 'Diselesaikan',
                'class' => 'border-[#BCE5CF] bg-[#EAF8F0] text-[#147A4C]',
                'dot' => 'bg-[#1B9E63]',
            ],
            'rejected' => [
                'label' => 'Ditolak',
                'class' => 'border-[#F3C6C6] bg-[#FDF1F1] text-[#B83B3B]',
                'dot' => 'bg-[#DC5555]',
            ],
        ];
    @endphp

    <style>
        /* ============================================================== */
        /* SCOPED ADMIN DASHBOARD STYLES, ANIMATIONS & CHART TOOLTIPS     */
        /* ============================================================== */
        #gx-admin-dash-root {
            --gx-ad-ease: cubic-bezier(0.22, 1, 0.36, 1);
            --gx-ad-spring: cubic-bezier(0.16, 1, 0.3, 1);
            overflow-x: clip;
        }

        @keyframes gxAdDriftA {
            0%, 100% { transform: translate3d(0, 0, 0) scale(1); }
            50% { transform: translate3d(-12px, 10px, 0) scale(1.06); }
        }

        @keyframes gxAdDriftB {
            0%, 100% { transform: translate3d(0, 0, 0) scale(1); }
            50% { transform: translate3d(14px, -8px, 0) scale(1.08); }
        }

        @keyframes gxAdPulseDot {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.38); opacity: 0.55; }
        }

        @keyframes gxAdItemIn {
            from { opacity: 0; transform: translate3d(0, 10px, 0); }
            to { opacity: 1; transform: translate3d(0, 0, 0); }
        }

        @keyframes gxAdBarGrow {
            from { transform: scaleY(0); }
            to { transform: scaleY(1); }
        }

        .gx-ad-orb-a { animation: gxAdDriftA 13s ease-in-out infinite; }
        .gx-ad-orb-b { animation: gxAdDriftB 16s ease-in-out infinite; }
        .gx-ad-dot-pulse { animation: gxAdPulseDot 2.6s ease-in-out infinite; }

        .gx-ad-bar-fill {
            transform-origin: bottom center;
            animation: gxAdBarGrow 0.65s var(--gx-ad-ease) backwards;
            transition: background-color 0.2s ease, opacity 0.2s ease, box-shadow 0.2s ease, transform 0.2s var(--gx-ad-ease);
        }

        .gx-ad-bar-col .gx-ad-bar-band {
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        .gx-ad-bar-col.is-active .gx-ad-bar-band {
            opacity: 1;
        }

        .gx-ad-bar-col.is-dimmed .gx-ad-bar-fill {
            opacity: 0.34;
        }

        .gx-ad-bar-col.is-active .gx-ad-bar-fill {
            box-shadow: 0 6px 16px -4px rgba(4, 63, 66, 0.28);
        }

        .gx-ad-bar-col.is-active .gx-ad-bar-value {
            color: #043F42;
            transform: translate(-50%, -2px) scale(1.06);
        }

        .gx-ad-bar-value {
            transition: color 0.18s ease, transform 0.18s var(--gx-ad-ease);
        }

        /* Gauge SVG arc hover states */
        .gx-ad-arc-seg {
            pointer-events: stroke;
            transition: stroke-width 0.22s var(--gx-ad-ease), opacity 0.22s ease, filter 0.22s ease;
        }

        .gx-ad-arc-seg.is-active {
            stroke-width: 24;
            filter: drop-shadow(0 4px 8px rgba(4, 63, 66, 0.22));
        }

        .gx-ad-arc-seg.is-dimmed {
            opacity: 0.28;
        }

        .gx-ad-legend-btn {
            transition: background-color 0.18s ease, border-color 0.18s ease, opacity 0.18s ease, color 0.18s ease;
        }

        .gx-ad-legend-btn.is-dimmed {
            opacity: 0.45;
        }

        /* Mini stacked bar hover states */
        .gx-ad-mini-seg {
            transition: opacity 0.18s ease, filter 0.18s ease;
        }

        .gx-ad-mini-seg.is-active {
            filter: brightness(0.95);
        }

        .gx-ad-mini-seg.is-dimmed {
            opacity: 0.34;
        }

        /* Shared floating tooltip */
        .gx-ad-tooltip {
            position: absolute;
            z-index: 40;
            pointer-events: none;
            opacity: 0;
            transform: translate3d(0, 6px, 0) scale(0.96);
            transition: opacity 0.16s var(--gx-ad-ease), transform 0.18s var(--gx-ad-ease), left 0.14s var(--gx-ad-ease), top 0.14s var(--gx-ad-ease);
            will-change: opacity, transform;
        }

        .gx-ad-tooltip.is-visible {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        @media (prefers-reduced-motion: no-preference) {
            #gx-ad-header .gx-ad-hitem {
                animation: gxAdItemIn 0.5s var(--gx-ad-ease) backwards;
            }
            #gx-ad-header .gx-ad-hitem[data-h-i="1"] { animation-delay: 0.05s; }
            #gx-ad-header .gx-ad-hitem[data-h-i="2"] { animation-delay: 0.11s; }
            #gx-ad-header .gx-ad-hitem[data-h-i="3"] { animation-delay: 0.16s; }
            #gx-ad-header .gx-ad-hitem[data-h-i="4"] { animation-delay: 0.21s; }
        }

        /* One-shot smooth scroll reveal (fallback 100% visible tanpa JS) */
        #gx-admin-dash-root.gx-ad-anim-ready .gx-ad-reveal:not(.gx-ad-settled) {
            opacity: 0;
            transform: translate3d(0, 20px, 0) scale(0.99);
            will-change: opacity, transform;
            transition-property: opacity, transform !important;
            transition-duration: 0.56s, 0.68s !important;
            transition-timing-function: var(--gx-ad-ease), var(--gx-ad-spring) !important;
        }

        #gx-admin-dash-root.gx-ad-anim-ready .gx-ad-reveal[data-ad-reveal="down"]:not(.gx-ad-settled) {
            transform: translate3d(0, -14px, 0) scale(0.99);
        }

        #gx-admin-dash-root.gx-ad-anim-ready .gx-ad-reveal.gx-ad-in:not(.gx-ad-settled) {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        /* Shimmer sweep pada tombol utama */
        .gx-ad-btn-sheen {
            position: relative;
            overflow: hidden;
        }

        .gx-ad-btn-sheen::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(110deg, transparent 25%, rgba(255, 255, 255, 0.20) 50%, transparent 75%);
            transform: translate3d(-120%, 0, 0);
            transition: transform 0.65s var(--gx-ad-ease);
            pointer-events: none;
        }

        .gx-ad-btn-sheen:hover::after {
            transform: translate3d(120%, 0, 0);
        }

        /* Dismiss alert halus */
        .gx-ad-alert-dismissing {
            opacity: 0 !important;
            transform: translate3d(0, -6px, 0) !important;
            max-height: 0 !important;
            padding-top: 0 !important;
            padding-bottom: 0 !important;
            margin-top: 0 !important;
            margin-bottom: 0 !important;
            border-width: 0 !important;
            overflow: hidden;
            transition:
                opacity 0.2s ease,
                transform 0.24s var(--gx-ad-ease),
                max-height 0.28s var(--gx-ad-ease),
                padding 0.28s var(--gx-ad-ease),
                margin 0.28s var(--gx-ad-ease) !important;
        }

        @media (prefers-reduced-motion: reduce) {
            #gx-admin-dash-root.gx-ad-anim-ready .gx-ad-reveal:not(.gx-ad-settled) {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
                will-change: auto !important;
            }

            .gx-ad-orb-a,
            .gx-ad-orb-b,
            .gx-ad-dot-pulse,
            .gx-ad-bar-fill,
            #gx-ad-header .gx-ad-hitem {
                animation: none !important;
            }

            .gx-ad-tooltip,
            .gx-ad-arc-seg,
            .gx-ad-bar-fill,
            .gx-ad-btn-sheen::after {
                transition: none !important;
            }

            .gx-ad-btn-sheen::after { display: none !important; }
        }
    </style>

    <div id="gx-admin-dash-root" data-no-reveal class="min-w-0 w-full space-y-5 sm:space-y-6">

        {{-- ============================================================ --}}
        {{-- NOTIFIKASI                                                   --}}
        {{-- ============================================================ --}}
        @if (session('success'))
            <div data-gx-alert role="status" data-ad-reveal="down"
                class="gx-ad-reveal flex items-start justify-between gap-3 rounded-xl border border-[#C3E6E2] bg-[#EDF8F6] px-4 py-3.5 text-sm font-medium text-[#043F42] sm:px-5">
                <div class="flex min-w-0 items-start gap-3">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#087F83]" aria-hidden="true" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <path d="m9 11 3 3L22 4" />
                    </svg>
                    <span class="min-w-0 leading-relaxed">{{ session('success') }}</span>
                </div>
                <button type="button" data-gx-dismiss aria-label="Tutup pemberitahuan"
                    class="shrink-0 cursor-pointer rounded-md p-0.5 text-[#087F83] opacity-75 transition hover:bg-[#D5F0EC] hover:opacity-100">&times;</button>
            </div>
        @endif

        @if (session('error'))
            <div data-gx-alert role="alert" data-ad-reveal="down"
                class="gx-ad-reveal flex items-start justify-between gap-3 rounded-xl border border-[#F3C6C6] bg-[#FDF1F1] px-4 py-3.5 text-sm font-medium text-[#B83B3B] sm:px-5">
                <div class="flex min-w-0 items-start gap-3">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#DC5555]" aria-hidden="true" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 8v4" />
                        <path d="M12 16h.01" />
                    </svg>
                    <span class="min-w-0 leading-relaxed">{{ session('error') }}</span>
                </div>
                <button type="button" data-gx-dismiss aria-label="Tutup pemberitahuan"
                    class="shrink-0 cursor-pointer rounded-md p-0.5 text-[#B83B3B] opacity-75 transition hover:bg-[#F9DADA] hover:opacity-100">&times;</button>
            </div>
        @endif

        {{-- ============================================================ --}}
        {{-- TOP HEADER                                                   --}}
        {{-- ============================================================ --}}
        <header id="gx-ad-header" data-ad-reveal="down"
            class="gx-ad-reveal relative overflow-hidden rounded-2xl border border-[#DCE8E8] bg-[#EFF5F5] px-5 py-5 sm:px-7 sm:py-6">

            <div aria-hidden="true"
                class="gx-ad-orb-a pointer-events-none absolute -right-14 -top-14 h-52 w-52 rounded-full bg-[#08BDB5]/[0.14] blur-2xl">
            </div>
            <div aria-hidden="true"
                class="gx-ad-orb-b pointer-events-none absolute -bottom-16 left-1/3 h-40 w-40 rounded-full bg-[#087F83]/[0.07] blur-2xl">
            </div>
            <div aria-hidden="true"
                class="pointer-events-none absolute inset-y-0 right-0 hidden w-64 opacity-[0.26] sm:block"
                style="background-image: radial-gradient(circle at 1px 1px, #087F83 1px, transparent 0); background-size: 18px 18px; -webkit-mask-image: linear-gradient(to left, rgba(0,0,0,0.85), transparent); mask-image: linear-gradient(to left, rgba(0,0,0,0.85), transparent);">
            </div>

            <div class="relative z-10 flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
                <div class="min-w-0">
                    <div data-h-i="1"
                        class="gx-ad-hitem mb-2.5 inline-flex items-center gap-2 rounded-full border border-[#C3E6E2] bg-white/85 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.16em] text-[#087F83] backdrop-blur-sm">
                        <span class="gx-ad-dot-pulse h-1.5 w-1.5 rounded-full bg-[#08BDB5]"
                            aria-hidden="true"></span>
                        Overview
                    </div>

                    <h1 data-h-i="2"
                        class="gx-ad-hitem font-heading text-2xl font-extrabold tracking-tight text-[#182B30] sm:text-3xl">
                        Selamat datang, {{ auth()->user()->name }}<span class="text-[#08BDB5]">!</span>
                    </h1>

                    <p data-h-i="3" class="gx-ad-hitem mt-1.5 text-sm text-[#52666A]">
                        Berikut ringkasan aktivitas dan pengelolaan Gradexia hari ini.
                    </p>
                </div>

                <div data-h-i="4" class="gx-ad-hitem flex flex-wrap items-center gap-2.5 shrink-0">
                    <a href="{{ route('admin.verifications.index', ['status' => 'pending']) }}"
                        class="gx-ad-btn-sheen inline-flex h-10 items-center gap-2 rounded-full bg-[#043F42] px-5 text-xs font-semibold text-white shadow-sm outline-none transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#087F83] hover:shadow-md hover:shadow-[#043F42]/20 active:scale-[0.98] focus-visible:ring-2 focus-visible:ring-[#087F83]/40 sm:text-sm">
                        <span class="h-2 w-2 rounded-full bg-[#5CEEE6] {{ $pendingCount > 0 ? 'gx-ad-dot-pulse' : '' }}"
                            aria-hidden="true"></span>
                        <span>Cek Pending</span>
                        @if ($pendingCount > 0)
                            <span
                                class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-white/15 px-1.5 text-[11px] font-bold tabular-nums text-white">
                                {{ $fmtNum($pendingCount) }}
                            </span>
                        @endif
                    </a>

                    <a href="{{ route('admin.verifications.index') }}"
                        class="inline-flex h-10 items-center gap-2 rounded-full border border-[#CFDCDC] bg-white/95 px-5 text-xs font-semibold text-[#2E4348] shadow-sm shadow-[#043F42]/[0.04] outline-none backdrop-blur-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-[#087F83] hover:bg-[#E8F8F6] hover:text-[#043F42] focus-visible:ring-2 focus-visible:ring-[#087F83]/30 sm:text-sm">
                        <span>Semua Verifikasi</span>
                    </a>
                </div>
            </div>
        </header>

        {{-- ============================================================ --}}
        {{-- STATISTICS GRID: VERIFIKASI                                  --}}
        {{-- ============================================================ --}}
        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- Total Pengguna --}}
            <div data-ad-reveal="up"
                class="gx-ad-reveal relative overflow-hidden rounded-2xl bg-[#043F42] p-5 text-white shadow-sm shadow-[#043F42]/15 ring-1 ring-inset ring-white/10 sm:p-6">
                <div aria-hidden="true"
                    class="pointer-events-none absolute -right-10 -top-10 h-36 w-36 rounded-full bg-[#08BDB5]/25 blur-2xl">
                </div>
                <div aria-hidden="true"
                    class="pointer-events-none absolute -bottom-12 -left-8 h-28 w-28 rounded-full bg-[#087F83]/35 blur-2xl">
                </div>

                <div class="relative z-10 flex h-full flex-col justify-between">
                    <div class="mb-4 flex items-center justify-between gap-2">
                        <span class="text-sm font-medium text-white/85">Total Pengguna</span>
                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/10 text-[#8DEEE9] ring-1 ring-inset ring-white/15">
                            <svg class="h-4.5 w-4.5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                            </svg>
                        </span>
                    </div>

                    <div>
                        <div class="font-heading text-3xl font-extrabold tracking-tight tabular-nums sm:text-4xl">
                            {{ number_format($totalStudents) }}
                        </div>

                        <div class="mt-3 flex items-center gap-2 text-xs text-white/75">
                            <span
                                class="inline-flex items-center gap-1 rounded-full bg-white/15 px-2 py-0.5 text-[11px] font-semibold text-[#B7F9F5]">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#5CEEE6]" aria-hidden="true"></span>
                                Live
                            </span>
                            <span>Role buyer dan seller</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Pending --}}
            <a href="{{ route('admin.verifications.index', ['status' => 'pending']) }}" data-ad-reveal="up"
                class="gx-ad-reveal group flex flex-col justify-between rounded-2xl border border-[#DCE5E5] bg-white p-5 shadow-sm shadow-[#043F42]/[0.03] outline-none transition-all duration-200 hover:-translate-y-0.5 hover:border-[#E59F1B]/60 hover:shadow-md hover:shadow-[#043F42]/[0.06] focus-visible:ring-2 focus-visible:ring-[#087F83]/30 sm:p-6">
                <div class="mb-4 flex items-center justify-between gap-2">
                    <span class="text-sm font-semibold text-[#182B30]">Pending Review</span>
                    <span
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-[#DCE5E5] bg-[#F5F8F8] text-[#52666A] transition-colors duration-200 group-hover:border-[#F0D9AC] group-hover:bg-[#FEF8EC] group-hover:text-[#9A6A16]">
                        <svg class="h-4 w-4 transition-transform duration-200 group-hover:-translate-y-0.5 group-hover:translate-x-0.5"
                            aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M7 17 17 7" />
                            <path d="M7 7h10v10" />
                        </svg>
                    </span>
                </div>

                <div>
                    <div class="font-heading text-3xl font-extrabold tracking-tight tabular-nums text-[#182B30] sm:text-4xl">
                        {{ number_format($pendingVerifications) }}
                    </div>

                    <div class="mt-3 flex items-center gap-2 text-xs text-[#7D9195]">
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full border border-[#F0D9AC] bg-[#FEF8EC] px-2 py-0.5 text-[11px] font-bold text-[#9A6A16]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#D6921A]" aria-hidden="true"></span>
                            Pending
                        </span>
                        <span>Menunggu pemeriksaan</span>
                    </div>
                </div>
            </a>

            {{-- Disetujui --}}
            <a href="{{ route('admin.verifications.index', ['status' => 'approved']) }}" data-ad-reveal="up"
                class="gx-ad-reveal group flex flex-col justify-between rounded-2xl border border-[#DCE5E5] bg-white p-5 shadow-sm shadow-[#043F42]/[0.03] outline-none transition-all duration-200 hover:-translate-y-0.5 hover:border-[#087F83]/50 hover:shadow-md hover:shadow-[#043F42]/[0.06] focus-visible:ring-2 focus-visible:ring-[#087F83]/30 sm:p-6">
                <div class="mb-4 flex items-center justify-between gap-2">
                    <span class="text-sm font-semibold text-[#182B30]">Disetujui</span>
                    <span
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-[#DCE5E5] bg-[#F5F8F8] text-[#52666A] transition-colors duration-200 group-hover:border-[#C3E6E2] group-hover:bg-[#E8F8F6] group-hover:text-[#087F83]">
                        <svg class="h-4 w-4 transition-transform duration-200 group-hover:-translate-y-0.5 group-hover:translate-x-0.5"
                            aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M7 17 17 7" />
                            <path d="M7 7h10v10" />
                        </svg>
                    </span>
                </div>

                <div>
                    <div class="font-heading text-3xl font-extrabold tracking-tight tabular-nums text-[#182B30] sm:text-4xl">
                        {{ number_format($approvedVerifications) }}
                    </div>

                    <div class="mt-3 flex items-center gap-2 text-xs text-[#7D9195]">
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full border border-[#BCE5CF] bg-[#EAF8F0] px-2 py-0.5 text-[11px] font-bold text-[#147A4C]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#1B9E63]" aria-hidden="true"></span>
                            Verified
                        </span>
                        <span>Pengajuan disetujui</span>
                    </div>
                </div>
            </a>

            {{-- Ditolak --}}
            <a href="{{ route('admin.verifications.index', ['status' => 'rejected']) }}" data-ad-reveal="up"
                class="gx-ad-reveal group flex flex-col justify-between rounded-2xl border border-[#DCE5E5] bg-white p-5 shadow-sm shadow-[#043F42]/[0.03] outline-none transition-all duration-200 hover:-translate-y-0.5 hover:border-[#DC5555]/50 hover:shadow-md hover:shadow-[#043F42]/[0.06] focus-visible:ring-2 focus-visible:ring-[#087F83]/30 sm:p-6">
                <div class="mb-4 flex items-center justify-between gap-2">
                    <span class="text-sm font-semibold text-[#182B30]">Ditolak</span>
                    <span
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-[#DCE5E5] bg-[#F5F8F8] text-[#52666A] transition-colors duration-200 group-hover:border-[#F3C6C6] group-hover:bg-[#FDF1F1] group-hover:text-[#B83B3B]">
                        <svg class="h-4 w-4 transition-transform duration-200 group-hover:-translate-y-0.5 group-hover:translate-x-0.5"
                            aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M7 17 17 7" />
                            <path d="M7 7h10v10" />
                        </svg>
                    </span>
                </div>

                <div>
                    <div class="font-heading text-3xl font-extrabold tracking-tight tabular-nums text-[#182B30] sm:text-4xl">
                        {{ number_format($rejectedVerifications) }}
                    </div>

                    <div class="mt-3 flex items-center gap-2 text-xs text-[#7D9195]">
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full border border-[#F3C6C6] bg-[#FDF1F1] px-2 py-0.5 text-[11px] font-bold text-[#B83B3B]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#DC5555]" aria-hidden="true"></span>
                            Rejected
                        </span>
                        <span>Pengajuan ditolak</span>
                    </div>
                </div>
            </a>
        </section>

        {{-- ============================================================ --}}
        {{-- MIDDLE BENTO ROW                                             --}}
        {{-- ============================================================ --}}
        <section class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-12">

            {{-- Progress Verifikasi (Semi-circle Gauge Interaktif) --}}
            <div data-ad-reveal="up" data-gauge-widget
                data-default-percent="{{ $approvedPercent }}%"
                data-default-label="Telah Disetujui"
                data-default-sub="{{ $totalVerifications > 0 ? $fmtNum($approvedCount) . ' dari ' . $fmtNum($totalVerifications) . ' pengajuan' : 'Belum ada data masuk' }}"
                class="gx-ad-reveal relative flex flex-col justify-between rounded-2xl border border-[#DCE5E5] bg-white p-5 shadow-sm shadow-[#043F42]/[0.03] sm:p-6 md:col-span-2 xl:col-span-4">

                <div class="mb-2 flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <h3 class="font-heading text-base font-extrabold tracking-tight text-[#182B30]">
                            Progress Verifikasi<span class="text-[#08BDB5]">.</span>
                        </h3>
                        <p class="mt-0.5 text-xs text-[#7D9195]">
                            Arahkan kursor ke segmen untuk melihat rincian.
                        </p>
                    </div>

                    <span
                        class="shrink-0 rounded-full border border-[#C3E6E2] bg-[#E8F8F6] px-2.5 py-1 text-[11px] font-bold tabular-nums text-[#087F83]">
                        {{ number_format($totalVerifications) }} Total
                    </span>
                </div>

                {{-- SVG Gauge + Floating Tooltip --}}
                <div class="relative mx-auto my-3 w-full max-w-[250px]" data-gauge-stage>

                    <div data-gauge-tooltip role="tooltip"
                        class="gx-ad-tooltip w-52 rounded-xl border border-[#0B5A5E] bg-[#043F42] px-3.5 py-2.5 text-left text-white shadow-xl shadow-[#043F42]/25">
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold">
                                <span data-gtip-dot class="h-2 w-2 rounded-full bg-[#08BDB5]" aria-hidden="true"></span>
                                <span data-gtip-title>Disetujui</span>
                            </span>
                            <span data-gtip-pct class="font-mono text-[11px] font-bold tabular-nums text-[#8DEEE9]">0%</span>
                        </div>
                        <div data-gtip-count class="mt-1 text-sm font-extrabold tabular-nums text-white">0 pengajuan</div>
                        <p data-gtip-desc class="mt-0.5 text-[11px] leading-snug text-white/75"></p>
                    </div>

                    <svg viewBox="0 0 200 122" class="h-auto w-full overflow-visible" role="img"
                        aria-label="Diagram distribusi status verifikasi mahasiswa">
                        <path d="M 20 108 A 80 80 0 0 1 180 108" fill="none" stroke="#E6EFEF" stroke-width="20"
                            stroke-linecap="round" pathLength="100" class="pointer-events-none" />

                        @if ($totalVerifications > 0)
                            @foreach ($verificationSegments as $seg)
                                @if ($seg['arc'] > 0)
                                    <path d="M 20 108 A 80 80 0 0 1 180 108"
                                        fill="none"
                                        stroke="{{ $seg['color'] }}"
                                        stroke-width="20"
                                        stroke-linecap="butt"
                                        pathLength="100"
                                        stroke-dasharray="{{ $seg['arc'] }} 100"
                                        stroke-dashoffset="-{{ $seg['offset'] }}"
                                        tabindex="0"
                                        role="button"
                                        aria-label="{{ $seg['label'] }}: {{ $fmtNum($seg['count']) }} pengajuan ({{ $fmtPct($seg['pct']) }}%)"
                                        data-arc-seg="{{ $seg['key'] }}"
                                        data-label="{{ $seg['label'] }}"
                                        data-count="{{ $fmtNum($seg['count']) }} pengajuan"
                                        data-pct="{{ $fmtPct($seg['pct']) }}%"
                                        data-color="{{ $seg['color'] }}"
                                        data-desc="{{ $seg['desc'] }}"
                                        data-mid-pct="{{ $seg['offset'] + ($seg['arc'] / 2) }}"
                                        class="gx-ad-arc-seg cursor-pointer outline-none" />
                                @endif
                            @endforeach
                        @else
                            <path d="M 20 108 A 80 80 0 0 1 180 108"
                                fill="none" stroke="#DCE5E5" stroke-width="20" stroke-linecap="round"
                                pathLength="100" tabindex="0" role="button"
                                aria-label="Belum ada pengajuan verifikasi"
                                data-arc-seg="empty"
                                data-label="Belum Ada Data"
                                data-count="0 pengajuan"
                                data-pct="0%"
                                data-color="#9FB0B3"
                                data-desc="Pengajuan verifikasi mahasiswa yang masuk akan tampil di diagram ini."
                                data-mid-pct="50"
                                class="gx-ad-arc-seg cursor-pointer outline-none" />
                        @endif
                    </svg>

                    <div class="pointer-events-none absolute inset-x-0 bottom-1.5 text-center">
                        <div data-gauge-center-pct
                            class="font-heading text-3xl font-extrabold tracking-tight tabular-nums text-[#182B30]">
                            {{ $approvedPercent }}%
                        </div>
                        <div data-gauge-center-label class="mt-0.5 text-xs font-semibold text-[#52666A]">
                            Telah Disetujui
                        </div>
                        <div data-gauge-center-sub class="mt-0.5 text-[10px] font-medium tabular-nums text-[#839599]">
                            {{ $totalVerifications > 0 ? $fmtNum($approvedCount) . ' dari ' . $fmtNum($totalVerifications) . ' pengajuan' : 'Belum ada data masuk' }}
                        </div>
                    </div>
                </div>

                {{-- Legend Interaktif --}}
                <div class="flex flex-wrap items-center justify-center gap-2 border-t border-[#EDF1F1] pt-3">
                    @foreach ($verificationSegments as $seg)
                        <button type="button"
                            data-arc-trigger="{{ $seg['key'] }}"
                            data-active-class="{{ $seg['activeBg'] }}"
                            data-label="{{ $seg['label'] }}"
                            data-count="{{ $fmtNum($seg['count']) }} pengajuan"
                            data-pct="{{ $fmtPct($seg['pct']) }}%"
                            data-color="{{ $seg['color'] }}"
                            data-desc="{{ $seg['desc'] }}"
                            data-mid-pct="{{ $seg['arc'] > 0 ? $seg['offset'] + ($seg['arc'] / 2) : 50 }}"
                            aria-label="Sorot {{ $seg['label'] }}: {{ $fmtNum($seg['count']) }} pengajuan"
                            class="gx-ad-legend-btn inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-[#DCE5E5] bg-[#F5F8F8] px-2.5 py-1 text-[11px] font-semibold text-[#52666A] outline-none hover:border-[#CFDCDC] focus-visible:ring-2 focus-visible:ring-[#087F83]/30">
                            <span class="h-2 w-2 rounded-full" style="background-color: {{ $seg['color'] }};"
                                aria-hidden="true"></span>
                            <span>{{ $seg['label'] }}</span>
                            <span class="font-mono text-[10px] font-bold tabular-nums text-[#182B30]">{{ $fmtNum($seg['count']) }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Manajemen Verifikasi --}}
            <div data-ad-reveal="up"
                class="gx-ad-reveal overflow-hidden rounded-2xl border border-[#DCE5E5] bg-white shadow-sm shadow-[#043F42]/[0.03] xl:col-span-4 flex flex-col">
                <div
                    class="flex items-start justify-between gap-2 border-b border-[#EDF1F1] bg-[#F5F8F8] px-5 py-4 sm:px-6">
                    <div>
                        <h3 class="font-heading text-base font-extrabold tracking-tight text-[#182B30]">
                            Manajemen Verifikasi<span class="text-[#08BDB5]">.</span>
                        </h3>
                        <p class="mt-0.5 text-xs text-[#7D9195]">Pengelolaan identitas mahasiswa.</p>
                    </div>

                    <span
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-[#C3E6E2] bg-[#E8F8F6] text-[#087F83]">
                        <svg class="h-4 w-4" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2.1" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                    </span>
                </div>

                <div class="flex flex-1 flex-col justify-center divide-y divide-[#EDF1F1] px-5 py-2 text-sm sm:px-6">
                    <div class="flex items-center justify-between gap-3 py-3.5">
                        <span class="text-[#64787C]">Status pengajuan</span>
                        <strong
                            class="inline-flex items-center gap-1.5 rounded-full border border-[#F0D9AC] bg-[#FEF8EC] px-2.5 py-0.5 text-xs font-bold tabular-nums text-[#9A6A16]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#D6921A]" aria-hidden="true"></span>
                            {{ number_format($pendingVerifications) }} menunggu
                        </strong>
                    </div>

                    <div class="flex items-center justify-between gap-3 py-3.5">
                        <span class="text-[#64787C]">Dokumen identitas</span>
                        <strong class="font-bold text-[#182B30]">KTM Mahasiswa</strong>
                    </div>

                    <div class="flex items-center justify-between gap-3 py-3.5">
                        <span class="text-[#64787C]">Metode verifikasi</span>
                        <strong class="font-bold text-[#182B30]">Email + KTM</strong>
                    </div>

                    <div class="flex items-center justify-between gap-3 py-3.5">
                        <span class="text-[#64787C]">Pengajuan ditolak</span>
                        <strong class="font-bold tabular-nums text-[#B83B3B]">{{ number_format($rejectedVerifications) }}</strong>
                    </div>
                </div>
            </div>

            {{-- Informasi Sistem --}}
            <div data-ad-reveal="up"
                class="gx-ad-reveal relative flex flex-col justify-between overflow-hidden rounded-2xl bg-[#043F42] p-5 text-white shadow-sm shadow-[#043F42]/15 ring-1 ring-inset ring-white/10 sm:p-6 xl:col-span-4">

                <svg class="pointer-events-none absolute -bottom-10 -right-12 h-56 w-56 opacity-30" viewBox="0 0 200 200"
                    fill="none" aria-hidden="true">
                    <circle cx="150" cy="150" r="120" stroke="#7CF2EC" stroke-width="1" stroke-opacity="0.35" />
                    <circle cx="150" cy="150" r="90" stroke="#7CF2EC" stroke-width="1" stroke-opacity="0.28" />
                    <circle cx="150" cy="150" r="60" stroke="#08BDB5" stroke-width="1.5" stroke-opacity="0.45" />
                    <circle cx="150" cy="150" r="32" fill="#08BDB5" fill-opacity="0.18" />
                </svg>

                <div aria-hidden="true"
                    class="pointer-events-none absolute -left-10 -top-10 h-36 w-36 rounded-full bg-[#08BDB5]/25 blur-3xl">
                </div>

                <div class="relative z-10 flex items-center justify-between gap-3">
                    <span
                        class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-[11px] font-semibold tracking-wide text-[#B7F9F5] ring-1 ring-inset ring-white/15 backdrop-blur-sm">
                        <span class="relative flex h-2 w-2">
                            <span
                                class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#5CEEE6] opacity-70"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-[#5CEEE6]"></span>
                        </span>
                        Sistem Aktif
                    </span>

                    <div
                        class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-white/10 p-1 ring-1 ring-inset ring-white/15 backdrop-blur-sm">
                        <img src="{{ asset('img/Logo_aja.png') }}" alt="Logo Gradexia"
                            class="h-full w-full object-contain">
                    </div>
                </div>

                <div class="relative z-10 my-5">
                    <div class="mb-1.5 text-[10px] font-bold uppercase tracking-[0.2em] text-[#8DEEE9]">
                        Informasi Sistem
                    </div>

                    <div class="font-heading text-xl font-extrabold leading-snug tracking-tight text-white">
                        Gradexia Administration
                    </div>

                    <p class="mt-2 text-xs leading-relaxed text-white/75">
                        Panel administrasi marketplace mahasiswa PCR berjalan normal dengan data terbaru.
                    </p>
                </div>

                <div class="relative z-10 space-y-2.5">
                    <div
                        class="flex items-center justify-between rounded-xl bg-white/10 px-3.5 py-2.5 text-xs ring-1 ring-inset ring-white/10 backdrop-blur-sm">
                        <span class="text-white/70">Pembaruan</span>
                        <span class="font-semibold text-white">{{ now()->translatedFormat('d M Y') }}</span>
                    </div>

                    <a href="{{ route('admin.verifications.index', ['status' => 'pending']) }}"
                        class="group flex items-center justify-between rounded-full bg-white px-4 py-2.5 text-xs font-bold text-[#043F42] shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#E8F8F6]">
                        <span>Kelola Verifikasi</span>
                        <span
                            class="flex h-5 w-5 items-center justify-center rounded-full bg-[#087F83] text-white transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5">
                            <svg class="h-3 w-3" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.6" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M7 17 17 7" />
                                <path d="M7 7h10v10" />
                            </svg>
                        </span>
                    </a>
                </div>
            </div>
        </section>

        {{-- ============================================================ --}}
        {{-- MARKETPLACE STATISTICS (dengan Mini Diagram Interaktif)      --}}
        {{-- ============================================================ --}}
        <section class="space-y-4">
            <div data-ad-reveal="up" class="gx-ad-reveal">
                <div
                    class="mb-1 inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-[0.18em] text-[#087F83]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#08BDB5]" aria-hidden="true"></span>
                    Marketplace Overview
                </div>
                <h2 class="font-heading text-xl font-extrabold tracking-tight text-[#182B30]">
                    Aktivitas Marketplace<span class="text-[#08BDB5]">.</span>
                </h2>
                <p class="mt-0.5 text-sm text-[#7D9195]">
                    Ringkasan kondisi toko, produk, pesanan, dan laporan. Arahkan kursor ke bar warna untuk detail.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                {{-- Total Toko --}}
                <div data-ad-reveal="up" data-mini-chart
                    class="gx-ad-reveal relative rounded-2xl border border-[#DCE5E5] bg-white p-5 shadow-sm shadow-[#043F42]/[0.03]">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-sm font-semibold text-[#52666A]">Total Toko</span>
                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-[#C3E6E2] bg-[#E8F8F6] text-[#087F83]">
                            <svg class="h-4.5 w-4.5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7" />
                                <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8" />
                                <path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4" />
                                <path d="M2 7h20" />
                            </svg>
                        </span>
                    </div>

                    <div class="mt-3 font-heading text-3xl font-extrabold tracking-tight tabular-nums text-[#182B30]">
                        {{ number_format($totalStores) }}
                    </div>

                    <p class="mt-1 text-xs text-[#7D9195]">
                        {{ number_format($activeStores) }} toko aktif beroperasi
                    </p>

                    {{-- Mini Stacked Bar Interaktif --}}
                    <div class="relative mt-4" data-mini-stage>
                        <div data-mini-tooltip role="tooltip"
                            class="gx-ad-tooltip w-48 rounded-xl border border-[#0B5A5E] bg-[#043F42] px-3 py-2 text-left text-white shadow-xl shadow-[#043F42]/25">
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-1.5 text-[11px] font-bold">
                                    <span data-mtip-dot class="h-2 w-2 rounded-full bg-[#08BDB5]" aria-hidden="true"></span>
                                    <span data-mtip-title></span>
                                </span>
                                <span data-mtip-pct class="font-mono text-[10px] font-bold tabular-nums text-[#8DEEE9]"></span>
                            </div>
                            <div data-mtip-count class="mt-0.5 text-xs font-extrabold tabular-nums"></div>
                            <p data-mtip-desc class="mt-0.5 text-[10px] leading-snug text-white/75"></p>
                        </div>

                        <div class="flex h-2.5 w-full overflow-hidden rounded-full bg-[#E6EFEF]" role="group"
                            aria-label="Distribusi status toko">
                            @forelse ($storeSegments as $seg)
                                @php
                                    $segPct = $storesDenom > 0 ? ($seg['count'] / $storesDenom) * 100 : 0;
                                @endphp
                                <button type="button" data-mini-seg
                                    data-label="{{ $seg['label'] }}"
                                    data-count="{{ $fmtNum($seg['count']) }} toko"
                                    data-pct="{{ $fmtPct($segPct) }}%"
                                    data-color="{{ $seg['color'] }}"
                                    data-desc="{{ $seg['desc'] }}"
                                    aria-label="{{ $seg['label'] }}: {{ $fmtNum($seg['count']) }} toko ({{ $fmtPct($segPct) }}%)"
                                    style="width: {{ $segPct }}%; background-color: {{ $seg['color'] }};"
                                    class="gx-ad-mini-seg h-full min-w-[6px] cursor-pointer outline-none focus-visible:ring-1 focus-visible:ring-inset focus-visible:ring-white"></button>
                            @empty
                                <button type="button" data-mini-seg
                                    data-label="Belum Ada Toko"
                                    data-count="0 toko"
                                    data-pct="0%"
                                    data-color="#9FB0B3"
                                    data-desc="Belum ada toko terdaftar di marketplace."
                                    aria-label="Belum ada toko terdaftar"
                                    class="gx-ad-mini-seg h-full w-full cursor-pointer bg-[#DCE5E5] outline-none"></button>
                            @endforelse
                        </div>
                    </div>

                    <div class="mt-3 flex flex-wrap gap-x-3 gap-y-1.5 border-t border-[#EDF1F1] pt-3 text-[11px] font-semibold">
                        <span class="inline-flex items-center gap-1 text-[#147A4C] tabular-nums">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#1B9E63]" aria-hidden="true"></span>
                            {{ $fmtNum($activeStores) }} Aktif
                        </span>
                        <span class="inline-flex items-center gap-1 text-[#64787C] tabular-nums">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#9FB0B3]" aria-hidden="true"></span>
                            {{ $fmtNum($inactiveStores) }} Nonaktif
                        </span>
                        <span class="inline-flex items-center gap-1 text-[#B83B3B] tabular-nums">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#DC5555]" aria-hidden="true"></span>
                            {{ $fmtNum($suspendedStores) }} Suspend
                        </span>
                    </div>
                </div>

                {{-- Total Produk --}}
                <div data-ad-reveal="up" data-mini-chart
                    class="gx-ad-reveal relative rounded-2xl border border-[#DCE5E5] bg-white p-5 shadow-sm shadow-[#043F42]/[0.03]">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-sm font-semibold text-[#52666A]">Total Produk</span>
                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-[#F0D9AC] bg-[#FEF8EC] text-[#9A6A16]">
                            <svg class="h-4.5 w-4.5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="m7.5 4.27 9 5.15" />
                                <path
                                    d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                <path d="m3.3 7 8.7 5 8.7-5" />
                                <path d="M12 22V12" />
                            </svg>
                        </span>
                    </div>

                    <div class="mt-3 font-heading text-3xl font-extrabold tracking-tight tabular-nums text-[#182B30]">
                        {{ number_format($totalProducts) }}
                    </div>

                    <p class="mt-1 text-xs text-[#7D9195]">
                        {{ number_format($pendingProducts) }} menunggu moderasi
                    </p>

                    <div class="relative mt-4" data-mini-stage>
                        <div data-mini-tooltip role="tooltip"
                            class="gx-ad-tooltip w-48 rounded-xl border border-[#0B5A5E] bg-[#043F42] px-3 py-2 text-left text-white shadow-xl shadow-[#043F42]/25">
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-1.5 text-[11px] font-bold">
                                    <span data-mtip-dot class="h-2 w-2 rounded-full bg-[#08BDB5]" aria-hidden="true"></span>
                                    <span data-mtip-title></span>
                                </span>
                                <span data-mtip-pct class="font-mono text-[10px] font-bold tabular-nums text-[#8DEEE9]"></span>
                            </div>
                            <div data-mtip-count class="mt-0.5 text-xs font-extrabold tabular-nums"></div>
                            <p data-mtip-desc class="mt-0.5 text-[10px] leading-snug text-white/75"></p>
                        </div>

                        <div class="flex h-2.5 w-full overflow-hidden rounded-full bg-[#E6EFEF]" role="group"
                            aria-label="Distribusi status produk">
                            @forelse ($productSegments as $seg)
                                @php
                                    $segPct = $productsDenom > 0 ? ($seg['count'] / $productsDenom) * 100 : 0;
                                @endphp
                                <button type="button" data-mini-seg
                                    data-label="{{ $seg['label'] }}"
                                    data-count="{{ $fmtNum($seg['count']) }} produk"
                                    data-pct="{{ $fmtPct($segPct) }}%"
                                    data-color="{{ $seg['color'] }}"
                                    data-desc="{{ $seg['desc'] }}"
                                    aria-label="{{ $seg['label'] }}: {{ $fmtNum($seg['count']) }} produk ({{ $fmtPct($segPct) }}%)"
                                    style="width: {{ $segPct }}%; background-color: {{ $seg['color'] }};"
                                    class="gx-ad-mini-seg h-full min-w-[6px] cursor-pointer outline-none focus-visible:ring-1 focus-visible:ring-inset focus-visible:ring-white"></button>
                            @empty
                                <button type="button" data-mini-seg
                                    data-label="Belum Ada Produk"
                                    data-count="0 produk"
                                    data-pct="0%"
                                    data-color="#9FB0B3"
                                    data-desc="Belum ada listing produk di marketplace."
                                    aria-label="Belum ada produk"
                                    class="gx-ad-mini-seg h-full w-full cursor-pointer bg-[#DCE5E5] outline-none"></button>
                            @endforelse
                        </div>
                    </div>

                    <div class="mt-3 flex flex-wrap gap-x-3 gap-y-1.5 border-t border-[#EDF1F1] pt-3 text-[11px] font-semibold">
                        <span class="inline-flex items-center gap-1 text-[#147A4C] tabular-nums">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#1B9E63]" aria-hidden="true"></span>
                            {{ $fmtNum($publishedProducts) }} Terbit
                        </span>
                        <span class="inline-flex items-center gap-1 text-[#9A6A16] tabular-nums">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#E59F1B]" aria-hidden="true"></span>
                            {{ $fmtNum($pendingProducts) }} Pending
                        </span>
                        <span class="inline-flex items-center gap-1 text-[#B83B3B] tabular-nums">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#DC5555]" aria-hidden="true"></span>
                            {{ $fmtNum($rejectedProducts) }} Ditolak
                        </span>
                    </div>
                </div>

                {{-- Total Pesanan --}}
                <div data-ad-reveal="up" data-mini-chart
                    class="gx-ad-reveal relative rounded-2xl border border-[#DCE5E5] bg-white p-5 shadow-sm shadow-[#043F42]/[0.03]">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-sm font-semibold text-[#52666A]">Total Pesanan</span>
                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-[#C3E6E2] bg-[#E8F8F6] text-[#087F83]">
                            <svg class="h-4.5 w-4.5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                <path d="M3 6h18" />
                                <path d="M16 10a4 4 0 0 1-8 0" />
                            </svg>
                        </span>
                    </div>

                    <div class="mt-3 font-heading text-3xl font-extrabold tracking-tight tabular-nums text-[#182B30]">
                        {{ number_format($totalOrders) }}
                    </div>

                    <p class="mt-1 text-xs text-[#7D9195]">
                        {{ number_format($pendingOrders) }} menunggu konfirmasi
                    </p>

                    <div class="relative mt-4" data-mini-stage>
                        <div data-mini-tooltip role="tooltip"
                            class="gx-ad-tooltip w-48 rounded-xl border border-[#0B5A5E] bg-[#043F42] px-3 py-2 text-left text-white shadow-xl shadow-[#043F42]/25">
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-1.5 text-[11px] font-bold">
                                    <span data-mtip-dot class="h-2 w-2 rounded-full bg-[#08BDB5]" aria-hidden="true"></span>
                                    <span data-mtip-title></span>
                                </span>
                                <span data-mtip-pct class="font-mono text-[10px] font-bold tabular-nums text-[#8DEEE9]"></span>
                            </div>
                            <div data-mtip-count class="mt-0.5 text-xs font-extrabold tabular-nums"></div>
                            <p data-mtip-desc class="mt-0.5 text-[10px] leading-snug text-white/75"></p>
                        </div>

                        <div class="flex h-2.5 w-full overflow-hidden rounded-full bg-[#E6EFEF]" role="group"
                            aria-label="Distribusi status pesanan">
                            @forelse ($orderSegments as $seg)
                                @php
                                    $segPct = $ordersDenom > 0 ? ($seg['count'] / $ordersDenom) * 100 : 0;
                                @endphp
                                <button type="button" data-mini-seg
                                    data-label="{{ $seg['label'] }}"
                                    data-count="{{ $fmtNum($seg['count']) }} pesanan"
                                    data-pct="{{ $fmtPct($segPct) }}%"
                                    data-color="{{ $seg['color'] }}"
                                    data-desc="{{ $seg['desc'] }}"
                                    aria-label="{{ $seg['label'] }}: {{ $fmtNum($seg['count']) }} pesanan ({{ $fmtPct($segPct) }}%)"
                                    style="width: {{ $segPct }}%; background-color: {{ $seg['color'] }};"
                                    class="gx-ad-mini-seg h-full min-w-[6px] cursor-pointer outline-none focus-visible:ring-1 focus-visible:ring-inset focus-visible:ring-white"></button>
                            @empty
                                <button type="button" data-mini-seg
                                    data-label="Belum Ada Pesanan"
                                    data-count="0 pesanan"
                                    data-pct="0%"
                                    data-color="#9FB0B3"
                                    data-desc="Belum ada transaksi masuk di Gradexia."
                                    aria-label="Belum ada pesanan"
                                    class="gx-ad-mini-seg h-full w-full cursor-pointer bg-[#DCE5E5] outline-none"></button>
                            @endforelse
                        </div>
                    </div>

                    <div class="mt-3 flex flex-wrap gap-x-3 gap-y-1.5 border-t border-[#EDF1F1] pt-3 text-[11px] font-semibold">
                        <span class="inline-flex items-center gap-1 text-[#087F83] tabular-nums">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#087F83]" aria-hidden="true"></span>
                            {{ $fmtNum($completedOrders) }} Selesai
                        </span>
                        <span class="inline-flex items-center gap-1 text-[#9A6A16] tabular-nums">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#E59F1B]" aria-hidden="true"></span>
                            {{ $fmtNum($pendingOrders) }} Pending
                        </span>
                        <span class="inline-flex items-center gap-1 text-[#B83B3B] tabular-nums">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#DC5555]" aria-hidden="true"></span>
                            {{ $fmtNum($cancelledOrders) }} Batal
                        </span>
                    </div>
                </div>

                {{-- Total Laporan --}}
                <div data-ad-reveal="up" data-mini-chart
                    class="gx-ad-reveal relative rounded-2xl border border-[#DCE5E5] bg-white p-5 shadow-sm shadow-[#043F42]/[0.03]">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-sm font-semibold text-[#52666A]">Total Laporan</span>
                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-[#F3C6C6] bg-[#FDF1F1] text-[#DC5555]">
                            <svg class="h-4.5 w-4.5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z" />
                                <line x1="4" x2="4" y1="22" y2="15" />
                            </svg>
                        </span>
                    </div>

                    <div class="mt-3 font-heading text-3xl font-extrabold tracking-tight tabular-nums text-[#182B30]">
                        {{ number_format($totalReports) }}
                    </div>

                    <p class="mt-1 text-xs text-[#7D9195]">
                        {{ number_format($pendingReports) }} belum diperiksa
                    </p>

                    <div class="relative mt-4" data-mini-stage>
                        <div data-mini-tooltip role="tooltip"
                            class="gx-ad-tooltip w-48 rounded-xl border border-[#0B5A5E] bg-[#043F42] px-3 py-2 text-left text-white shadow-xl shadow-[#043F42]/25">
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-1.5 text-[11px] font-bold">
                                    <span data-mtip-dot class="h-2 w-2 rounded-full bg-[#08BDB5]" aria-hidden="true"></span>
                                    <span data-mtip-title></span>
                                </span>
                                <span data-mtip-pct class="font-mono text-[10px] font-bold tabular-nums text-[#8DEEE9]"></span>
                            </div>
                            <div data-mtip-count class="mt-0.5 text-xs font-extrabold tabular-nums"></div>
                            <p data-mtip-desc class="mt-0.5 text-[10px] leading-snug text-white/75"></p>
                        </div>

                        <div class="flex h-2.5 w-full overflow-hidden rounded-full bg-[#E6EFEF]" role="group"
                            aria-label="Distribusi status laporan">
                            @forelse ($reportSegments as $seg)
                                @php
                                    $segPct = $reportsDenom > 0 ? ($seg['count'] / $reportsDenom) * 100 : 0;
                                @endphp
                                <button type="button" data-mini-seg
                                    data-label="{{ $seg['label'] }}"
                                    data-count="{{ $fmtNum($seg['count']) }} laporan"
                                    data-pct="{{ $fmtPct($segPct) }}%"
                                    data-color="{{ $seg['color'] }}"
                                    data-desc="{{ $seg['desc'] }}"
                                    aria-label="{{ $seg['label'] }}: {{ $fmtNum($seg['count']) }} laporan ({{ $fmtPct($segPct) }}%)"
                                    style="width: {{ $segPct }}%; background-color: {{ $seg['color'] }};"
                                    class="gx-ad-mini-seg h-full min-w-[6px] cursor-pointer outline-none focus-visible:ring-1 focus-visible:ring-inset focus-visible:ring-white"></button>
                            @empty
                                <button type="button" data-mini-seg
                                    data-label="Belum Ada Laporan"
                                    data-count="0 laporan"
                                    data-pct="0%"
                                    data-color="#9FB0B3"
                                    data-desc="Belum ada laporan pengguna masuk."
                                    aria-label="Belum ada laporan"
                                    class="gx-ad-mini-seg h-full w-full cursor-pointer bg-[#DCE5E5] outline-none"></button>
                            @endforelse
                        </div>
                    </div>

                    <div class="mt-3 flex flex-wrap gap-x-3 gap-y-1.5 border-t border-[#EDF1F1] pt-3 text-[11px] font-semibold">
                        <span class="inline-flex items-center gap-1 text-[#087F83] tabular-nums">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#087F83]" aria-hidden="true"></span>
                            {{ $fmtNum($reviewedReports) }} Review
                        </span>
                        <span class="inline-flex items-center gap-1 text-[#147A4C] tabular-nums">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#1B9E63]" aria-hidden="true"></span>
                            {{ $fmtNum($resolvedReports) }} Selesai
                        </span>
                        <span class="inline-flex items-center gap-1 text-[#B83B3B] tabular-nums">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#DC5555]" aria-hidden="true"></span>
                            {{ $fmtNum($rejectedReports) }} Ditolak
                        </span>
                    </div>
                </div>
            </div>
        </section>

        {{-- ============================================================ --}}
        {{-- BUSINESS PERFORMANCE                                         --}}
        {{-- ============================================================ --}}
        <section class="space-y-4">
            <div data-ad-reveal="up" class="gx-ad-reveal">
                <div
                    class="mb-1 inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-[0.18em] text-[#087F83]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#08BDB5]" aria-hidden="true"></span>
                    Business Performance
                </div>
                <h2 class="font-heading text-xl font-extrabold tracking-tight text-[#182B30]">
                    Performa Bisnis<span class="text-[#08BDB5]">.</span>
                </h2>
                <p class="mt-0.5 text-sm text-[#7D9195]">
                    Ringkasan transaksi dan pendapatan Gradexia.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

                {{-- Total Omzet --}}
                <div data-ad-reveal="up"
                    class="gx-ad-reveal rounded-2xl border border-[#DCE5E5] bg-white p-5 shadow-sm shadow-[#043F42]/[0.03] sm:p-6">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-sm font-semibold text-[#52666A]">Total Omzet</span>
                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-[#C3E6E2] bg-[#E8F8F6] text-xs font-extrabold text-[#087F83]">
                            Rp
                        </span>
                    </div>

                    <div class="mt-4 font-heading text-2xl font-extrabold tracking-tight tabular-nums text-[#182B30] sm:text-[26px]">
                        Rp{{ number_format((float) $completedRevenue, 0, ',', '.') }}
                    </div>

                    <p class="mt-2 text-xs text-[#7D9195]">
                        Akumulasi nilai pesanan yang telah selesai.
                    </p>
                </div>

                {{-- Omzet Bulan Ini --}}
                <div data-ad-reveal="up"
                    class="gx-ad-reveal rounded-2xl border border-[#DCE5E5] bg-white p-5 shadow-sm shadow-[#043F42]/[0.03] sm:p-6">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-sm font-semibold text-[#52666A]">Omzet Bulan Ini</span>
                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-[#BCE5CF] bg-[#EAF8F0] text-[#147A4C]">
                            <svg class="h-4.5 w-4.5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <polyline points="22 7 13.5 15.5 8.5 10.5 2 17" />
                                <polyline points="16 7 22 7 22 13" />
                            </svg>
                        </span>
                    </div>

                    <div class="mt-4 font-heading text-2xl font-extrabold tracking-tight tabular-nums text-[#182B30] sm:text-[26px]">
                        Rp{{ number_format((float) $completedRevenueThisMonth, 0, ',', '.') }}
                    </div>

                    <p class="mt-2 text-xs text-[#7D9195]">
                        Nilai pesanan selesai pada bulan ini.
                    </p>
                </div>

                {{-- Transaksi Selesai Bulan Ini --}}
                <div data-ad-reveal="up"
                    class="gx-ad-reveal rounded-2xl border border-[#DCE5E5] bg-white p-5 shadow-sm shadow-[#043F42]/[0.03] sm:col-span-2 sm:p-6 xl:col-span-1">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-sm font-semibold text-[#52666A]">Transaksi Selesai Bulan Ini</span>
                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-[#C7DFEE] bg-[#F0F7FC] text-[#1D5E82]">
                            <svg class="h-4.5 w-4.5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.1" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                <path d="m9 11 3 3L22 4" />
                            </svg>
                        </span>
                    </div>

                    <div class="mt-4 font-heading text-3xl font-extrabold tracking-tight tabular-nums text-[#182B30]">
                        {{ number_format($completedOrdersThisMonth) }}
                    </div>

                    <p class="mt-2 text-xs text-[#7D9195]">
                        Jumlah pesanan yang selesai bulan ini.
                    </p>
                </div>
            </div>
        </section>

        {{-- ============================================================ --}}
        {{-- INTERACTIVE CHARTS ROW                                       --}}
        {{-- ============================================================ --}}
        <section class="grid grid-cols-1 gap-5 sm:gap-6 xl:grid-cols-2">

            {{-- ORDER CHART (7 Hari Terakhir) --}}
            <div data-ad-reveal="up" data-bar-chart
                class="gx-ad-reveal relative flex flex-col justify-between rounded-2xl border border-[#DCE5E5] bg-white p-5 shadow-sm shadow-[#043F42]/[0.03] sm:p-6">

                <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-start">
                    <div>
                        <h3 class="font-heading text-base font-extrabold tracking-tight text-[#182B30]">
                            Aktivitas Pesanan<span class="text-[#08BDB5]">.</span>
                        </h3>
                        <p class="mt-0.5 text-xs text-[#7D9195]">
                            Jumlah pesanan tujuh hari terakhir. Hover batang untuk melihat teks rincian.
                        </p>
                    </div>

                    <span
                        class="inline-flex w-fit shrink-0 items-center rounded-full border border-[#C3E6E2] bg-[#E8F8F6] px-3 py-1 text-[11px] font-bold text-[#087F83]">
                        7 Hari Terakhir
                    </span>
                </div>

                <div class="mt-4 flex flex-wrap items-end justify-between gap-2">
                    <div>
                        <span class="font-heading text-2xl font-extrabold tracking-tight tabular-nums text-[#182B30]">
                            {{ $fmtNum($totalOrdersWeek) }}
                        </span>
                        <span class="ml-1.5 text-xs font-medium text-[#7D9195]">total pesanan</span>
                    </div>
                    <span class="text-[11px] font-semibold text-[#64787C] tabular-nums">
                        Rata-rata {{ $avgOrdersText }}/hari
                    </span>
                </div>

                @if ($ordersCount > 0)
                    <div class="mt-5 flex gap-2.5 sm:gap-3">
                        {{-- Y-Axis Labels --}}
                        <div class="flex h-48 shrink-0 flex-col justify-between pt-0 pb-0 text-right font-mono text-[10px] font-semibold tabular-nums text-[#839599] sm:h-52">
                            <span>{{ $fmtNum($maxOrdersRaw) }}</span>
                            <span>{{ $ordersMid !== null ? $fmtNum($ordersMid) : '' }}</span>
                            <span>0</span>
                        </div>

                        {{-- Plot Area --}}
                        <div class="min-w-0 flex-1">
                            <div class="relative h-48 pt-6 sm:h-52" data-chart-plot>

                                {{-- Dashed Reference Gridlines --}}
                                <div aria-hidden="true"
                                    class="pointer-events-none absolute inset-x-0 bottom-0 top-6 flex flex-col justify-between">
                                    <div class="border-t border-dashed border-[#E2EBEB]"></div>
                                    <div class="border-t border-dashed border-[#E2EBEB]"></div>
                                    <div class="border-t border-[#DCE5E5]"></div>
                                </div>

                                {{-- Shared Floating Tooltip --}}
                                <div data-chart-tooltip role="tooltip"
                                    class="gx-ad-tooltip w-52 rounded-xl border border-[#0B5A5E] bg-[#043F42] px-3.5 py-2.5 text-left text-white shadow-xl shadow-[#043F42]/25">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="inline-flex items-center gap-1.5 text-[11px] font-bold">
                                            <span data-tip-dot class="h-2 w-2 rounded-full bg-[#08BDB5]" aria-hidden="true"></span>
                                            <span data-tip-title></span>
                                        </span>
                                        <span data-tip-badge class="font-mono text-[10px] font-bold tabular-nums text-[#8DEEE9]"></span>
                                    </div>
                                    <div data-tip-value class="mt-1 text-sm font-extrabold tabular-nums text-white"></div>
                                    <p data-tip-share class="mt-0.5 text-[11px] font-medium text-[#B7F9F5]"></p>
                                    <p data-tip-note class="mt-0.5 text-[10px] leading-snug text-white/75"></p>
                                </div>

                                {{-- Bar Columns --}}
                                <div class="relative z-10 flex h-full items-end justify-between gap-1.5 sm:gap-2.5">
                                    @foreach ($ordersChart as $day)
                                        @php
                                            $dayTotal = (int) $day['total'];
                                            $barHeight = $dayTotal > 0 ? ($dayTotal / $maxOrders) * 100 : 0;
                                            $sharePct = $totalOrdersWeek > 0 ? ($dayTotal / $totalOrdersWeek) * 100 : 0;

                                            if ($dayTotal === 0) {
                                                $dayNote = 'Tidak ada pesanan masuk pada hari ini.';
                                            } elseif ($maxOrdersRaw > 0 && $dayTotal === $maxOrdersRaw) {
                                                $dayNote = 'Puncak pesanan dalam 7 hari terakhir.';
                                            } elseif ($dayTotal > $avgOrders) {
                                                $dayNote = 'Di atas rata-rata harian (' . $avgOrdersText . ' pesanan).';
                                            } elseif ($dayTotal < $avgOrders) {
                                                $dayNote = 'Di bawah rata-rata harian (' . $avgOrdersText . ' pesanan).';
                                            } else {
                                                $dayNote = 'Sesuai rata-rata harian.';
                                            }
                                        @endphp

                                        <button type="button" data-bar-col data-bar-index="{{ $loop->index }}"
                                            data-title="{{ $day['label'] }}"
                                            data-value="{{ $fmtNum($dayTotal) }} pesanan"
                                            data-badge="{{ $fmtPct($sharePct) }}%"
                                            data-share="{{ $totalOrdersWeek > 0 ? $fmtPct($sharePct) . '% dari total 7 hari' : 'Total periode 0 pesanan' }}"
                                            data-note="{{ $dayNote }}"
                                            data-color="#08BDB5"
                                            aria-label="{{ $day['label'] }}: {{ $fmtNum($dayTotal) }} pesanan. {{ $dayNote }}"
                                            class="gx-ad-bar-col relative flex h-full min-w-0 flex-1 cursor-pointer items-end justify-center outline-none focus-visible:ring-2 focus-visible:ring-[#087F83]/35 focus-visible:rounded-lg">

                                            <span aria-hidden="true"
                                                class="gx-ad-bar-band pointer-events-none absolute inset-x-0 bottom-0 top-0 rounded-t-lg bg-[#E8F8F6]/70"></span>

                                            <div data-bar-body
                                                class="gx-ad-bar-fill relative z-10 w-full max-w-11 rounded-t-lg {{ $dayTotal > 0 ? 'bg-[#08BDB5] hover:bg-[#087F83]' : 'bg-[#DCE5E5]' }}"
                                                style="height: {{ $barHeight }}%; min-height: {{ $dayTotal > 0 ? '8px' : '4px' }}; animation-delay: {{ $loop->index * 45 }}ms;">
                                                <span
                                                    class="gx-ad-bar-value pointer-events-none absolute -top-5 left-1/2 -translate-x-1/2 whitespace-nowrap font-mono text-[11px] font-bold tabular-nums text-[#52666A]">
                                                    {{ $dayTotal }}
                                                </span>
                                            </div>
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            {{-- X-Axis Labels --}}
                            <div class="mt-2.5 flex items-start justify-between gap-1.5 sm:gap-2.5">
                                @foreach ($ordersChart as $day)
                                    <span data-bar-xlabel="{{ $loop->index }}"
                                        class="min-w-0 flex-1 truncate text-center text-[11px] font-medium text-[#7D9195] transition-colors duration-150">
                                        {{ $day['label'] }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @else
                    <div class="mt-6 flex h-44 items-center justify-center rounded-xl border border-dashed border-[#DCE5E5] bg-[#F5F8F8] text-xs font-medium text-[#7D9195]">
                        Belum ada data pesanan dalam tujuh hari terakhir.
                    </div>
                @endif
            </div>

            {{-- USER GROWTH CHART (6 Bulan Terakhir) --}}
            <div data-ad-reveal="up" data-bar-chart
                class="gx-ad-reveal relative flex flex-col justify-between rounded-2xl border border-[#DCE5E5] bg-white p-5 shadow-sm shadow-[#043F42]/[0.03] sm:p-6">

                <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-start">
                    <div>
                        <h3 class="font-heading text-base font-extrabold tracking-tight text-[#182B30]">
                            Pertumbuhan Pengguna<span class="text-[#08BDB5]">.</span>
                        </h3>
                        <p class="mt-0.5 text-xs text-[#7D9195]">
                            Pengguna baru enam bulan terakhir. Hover batang untuk melihat perbandingan.
                        </p>
                    </div>

                    <span
                        class="inline-flex w-fit shrink-0 items-center rounded-full border border-[#C3E6E2] bg-[#E8F8F6] px-3 py-1 text-[11px] font-bold tabular-nums text-[#087F83]">
                        +{{ number_format($newUsersThisMonth) }} Bulan Ini
                    </span>
                </div>

                <div class="mt-4 flex flex-wrap items-end justify-between gap-2">
                    <div>
                        <span class="font-heading text-2xl font-extrabold tracking-tight tabular-nums text-[#182B30]">
                            {{ number_format($totalNewUsers) }}
                        </span>
                        <span class="ml-1.5 text-xs font-medium text-[#7D9195]">pengguna baru</span>
                    </div>
                    <span class="text-[11px] font-semibold text-[#64787C]">
                        Total periode grafik
                    </span>
                </div>

                @if ($usersCount > 0)
                    <div class="mt-5 flex gap-2.5 sm:gap-3">
                        {{-- Y-Axis Labels --}}
                        <div class="flex h-48 shrink-0 flex-col justify-between pt-0 pb-0 text-right font-mono text-[10px] font-semibold tabular-nums text-[#839599] sm:h-52">
                            <span>{{ $fmtNum($maxUsersRaw) }}</span>
                            <span>{{ $usersMid !== null ? $fmtNum($usersMid) : '' }}</span>
                            <span>0</span>
                        </div>

                        {{-- Plot Area --}}
                        <div class="min-w-0 flex-1">
                            <div class="relative h-48 pt-6 sm:h-52" data-chart-plot>

                                {{-- Dashed Reference Gridlines --}}
                                <div aria-hidden="true"
                                    class="pointer-events-none absolute inset-x-0 bottom-0 top-6 flex flex-col justify-between">
                                    <div class="border-t border-dashed border-[#E2EBEB]"></div>
                                    <div class="border-t border-dashed border-[#E2EBEB]"></div>
                                    <div class="border-t border-[#DCE5E5]"></div>
                                </div>

                                {{-- Shared Floating Tooltip --}}
                                <div data-chart-tooltip role="tooltip"
                                    class="gx-ad-tooltip w-56 rounded-xl border border-[#0B5A5E] bg-[#043F42] px-3.5 py-2.5 text-left text-white shadow-xl shadow-[#043F42]/25">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="inline-flex items-center gap-1.5 text-[11px] font-bold">
                                            <span data-tip-dot class="h-2 w-2 rounded-full bg-[#08BDB5]" aria-hidden="true"></span>
                                            <span data-tip-title></span>
                                        </span>
                                        <span data-tip-badge class="font-mono text-[10px] font-bold tabular-nums text-[#8DEEE9]"></span>
                                    </div>
                                    <div data-tip-value class="mt-1 text-sm font-extrabold tabular-nums text-white"></div>
                                    <p data-tip-share class="mt-0.5 text-[11px] font-medium text-[#B7F9F5]"></p>
                                    <p data-tip-note class="mt-0.5 text-[10px] leading-snug text-white/75"></p>
                                </div>

                                {{-- Bar Columns --}}
                                <div class="relative z-10 flex h-full items-end justify-between gap-1.5 sm:gap-2.5">
                                    @foreach ($userGrowthChart as $month)
                                        @php
                                            $monthTotal = (int) $month['total'];
                                            $barHeight = $monthTotal > 0 ? ($monthTotal / $maxUsers) * 100 : 0;
                                            $sharePct = $totalNewUsers > 0 ? ($monthTotal / $totalNewUsers) * 100 : 0;

                                            if ($prevMonthUsers === null) {
                                                $monthNote = $monthTotal === 0
                                                    ? 'Belum ada pengguna baru pada awal periode.'
                                                    : 'Titik awal periode grafik 6 bulan.';
                                            } else {
                                                $diff = $monthTotal - $prevMonthUsers;
                                                if ($diff > 0) {
                                                    $monthNote = 'Naik +' . $fmtNum($diff) . ' pengguna dibanding bulan sebelumnya.';
                                                } elseif ($diff < 0) {
                                                    $monthNote = 'Turun ' . $fmtNum(abs($diff)) . ' pengguna dibanding bulan sebelumnya.';
                                                } else {
                                                    $monthNote = 'Sama dengan bulan sebelumnya.';
                                                }
                                            }

                                            $prevMonthUsers = $monthTotal;
                                        @endphp

                                        <button type="button" data-bar-col data-bar-index="{{ $loop->index }}"
                                            data-title="{{ $month['label'] }}"
                                            data-value="{{ $fmtNum($monthTotal) }} pengguna baru"
                                            data-badge="{{ $fmtPct($sharePct) }}%"
                                            data-share="{{ $totalNewUsers > 0 ? $fmtPct($sharePct) . '% dari total 6 bulan' : 'Total periode 0 pengguna' }}"
                                            data-note="{{ $monthNote }}"
                                            data-color="#087F83"
                                            aria-label="{{ $month['label'] }}: {{ $fmtNum($monthTotal) }} pengguna baru. {{ $monthNote }}"
                                            class="gx-ad-bar-col relative flex h-full min-w-0 flex-1 cursor-pointer items-end justify-center outline-none focus-visible:ring-2 focus-visible:ring-[#087F83]/35 focus-visible:rounded-lg">

                                            <span aria-hidden="true"
                                                class="gx-ad-bar-band pointer-events-none absolute inset-x-0 bottom-0 top-0 rounded-t-lg bg-[#E8F8F6]/70"></span>

                                            <div data-bar-body
                                                class="gx-ad-bar-fill relative z-10 w-full max-w-12 rounded-t-lg {{ $monthTotal > 0 ? 'bg-[#087F83] hover:bg-[#043F42]' : 'bg-[#DCE5E5]' }}"
                                                style="height: {{ $barHeight }}%; min-height: {{ $monthTotal > 0 ? '8px' : '4px' }}; animation-delay: {{ $loop->index * 55 }}ms;">
                                                <span
                                                    class="gx-ad-bar-value pointer-events-none absolute -top-5 left-1/2 -translate-x-1/2 whitespace-nowrap font-mono text-[11px] font-bold tabular-nums text-[#52666A]">
                                                    {{ $monthTotal }}
                                                </span>
                                            </div>
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            {{-- X-Axis Labels --}}
                            <div class="mt-2.5 flex items-start justify-between gap-1.5 sm:gap-2.5">
                                @foreach ($userGrowthChart as $month)
                                    <span data-bar-xlabel="{{ $loop->index }}"
                                        class="min-w-0 flex-1 truncate text-center text-[11px] font-medium text-[#7D9195] transition-colors duration-150">
                                        {{ $month['label'] }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @else
                    <div class="mt-6 flex h-44 items-center justify-center rounded-xl border border-dashed border-[#DCE5E5] bg-[#F5F8F8] text-xs font-medium text-[#7D9195]">
                        Belum ada data pertumbuhan pengguna dalam enam bulan terakhir.
                    </div>
                @endif
            </div>
        </section>

        {{-- ============================================================ --}}
        {{-- RECENT MARKETPLACE ACTIVITY                                  --}}
        {{-- ============================================================ --}}
        <section class="grid grid-cols-1 gap-5 sm:gap-6 xl:grid-cols-2">

            {{-- PESANAN TERBARU --}}
            <div data-ad-reveal="up"
                class="gx-ad-reveal overflow-hidden rounded-2xl border border-[#DCE5E5] bg-white shadow-sm shadow-[#043F42]/[0.03]">
                <div
                    class="flex items-center justify-between gap-3 border-b border-[#EDF1F1] bg-[#F5F8F8] px-5 py-4 sm:px-6">
                    <div>
                        <h3 class="font-heading text-base font-extrabold tracking-tight text-[#182B30]">
                            Pesanan Terbaru<span class="text-[#08BDB5]">.</span>
                        </h3>
                        <p class="mt-0.5 text-xs text-[#7D9195]">Transaksi terbaru yang masuk ke Gradexia.</p>
                    </div>

                    <span
                        class="shrink-0 rounded-full border border-[#C3E6E2] bg-[#E8F8F6] px-2.5 py-1 text-[11px] font-bold tabular-nums text-[#087F83]">
                        {{ number_format($totalOrders) }} Pesanan
                    </span>
                </div>

                <div class="divide-y divide-[#EDF1F1]">
                    @forelse ($recentOrders as $order)
                        @php
                            $orderBadge = $orderStatusLabels[$order->status] ?? [
                                'label' => ucfirst(str_replace('_', ' ', (string) $order->status)),
                                'class' => 'border-[#DCE5E5] bg-[#F5F8F8] text-[#52666A]',
                                'dot' => 'bg-[#839599]',
                            ];
                        @endphp

                        <div class="flex items-center justify-between gap-3 px-5 py-4 transition-colors duration-150 hover:bg-[#F8FAFA] sm:px-6">
                            <div class="min-w-0">
                                <p class="truncate font-mono text-sm font-bold tabular-nums text-[#182B30]">
                                    {{ $order->order_number }}
                                </p>

                                <p class="mt-1 truncate text-xs text-[#7D9195]">
                                    {{ $order->buyer?->name ?? 'Pembeli tidak ditemukan' }}
                                    <span class="mx-1 text-[#CFDCDC]">·</span>
                                    {{ $order->store?->name ?? 'Toko tidak ditemukan' }}
                                </p>

                                <p class="mt-1 font-heading text-xs font-extrabold tabular-nums text-[#087F83]">
                                    Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}
                                </p>
                            </div>

                            <span
                                class="inline-flex shrink-0 items-center gap-1.5 rounded-full border px-2.5 py-1 text-[11px] font-bold whitespace-nowrap {{ $orderBadge['class'] }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $orderBadge['dot'] }}" aria-hidden="true"></span>
                                {{ $orderBadge['label'] }}
                            </span>
                        </div>
                    @empty
                        <div class="px-5 py-10 text-center">
                            <p class="text-sm font-bold text-[#52666A]">Belum ada pesanan.</p>
                            <p class="mt-1 text-xs text-[#839599]">Pesanan pengguna akan muncul di sini.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- PRODUK PENDING --}}
            <div data-ad-reveal="up"
                class="gx-ad-reveal overflow-hidden rounded-2xl border border-[#DCE5E5] bg-white shadow-sm shadow-[#043F42]/[0.03]">
                <div
                    class="flex items-center justify-between gap-3 border-b border-[#EDF1F1] bg-[#F5F8F8] px-5 py-4 sm:px-6">
                    <div>
                        <h3 class="font-heading text-base font-extrabold tracking-tight text-[#182B30]">
                            Produk Menunggu Moderasi<span class="text-[#08BDB5]">.</span>
                        </h3>
                        <p class="mt-0.5 text-xs text-[#7D9195]">Pengajuan produk terbaru.</p>
                    </div>

                    <span
                        class="shrink-0 rounded-full border border-[#F0D9AC] bg-[#FEF8EC] px-2.5 py-1 text-[11px] font-bold tabular-nums text-[#9A6A16]">
                        {{ number_format($pendingProducts) }} Pending
                    </span>
                </div>

                <div class="divide-y divide-[#EDF1F1]">
                    @forelse ($recentProducts as $product)
                        <div class="flex items-center justify-between gap-3 px-5 py-4 transition-colors duration-150 hover:bg-[#F8FAFA] sm:px-6">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-[#182B30]">
                                    {{ $product->name }}
                                </p>

                                <p class="mt-1 truncate text-xs text-[#7D9195]">
                                    {{ $product->store?->name ?? 'Toko tidak ditemukan' }}
                                </p>
                            </div>

                            <span
                                class="inline-flex shrink-0 items-center gap-1.5 rounded-full border border-[#F0D9AC] bg-[#FEF8EC] px-2.5 py-1 text-[11px] font-bold text-[#9A6A16]">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#D6921A]" aria-hidden="true"></span>
                                Pending
                            </span>
                        </div>
                    @empty
                        <div class="px-5 py-10 text-center">
                            <p class="text-sm font-bold text-[#52666A]">Semua produk sudah dimoderasi.</p>
                            <p class="mt-1 text-xs text-[#839599]">Tidak ada produk yang menunggu moderasi.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- LAPORAN TERBARU --}}
            <div data-ad-reveal="up"
                class="gx-ad-reveal overflow-hidden rounded-2xl border border-[#DCE5E5] bg-white shadow-sm shadow-[#043F42]/[0.03] xl:col-span-2">
                <div
                    class="flex items-center justify-between gap-3 border-b border-[#EDF1F1] bg-[#F5F8F8] px-5 py-4 sm:px-6">
                    <div>
                        <h3 class="font-heading text-base font-extrabold tracking-tight text-[#182B30]">
                            Laporan Terbaru<span class="text-[#08BDB5]">.</span>
                        </h3>
                        <p class="mt-0.5 text-xs text-[#7D9195]">Aktivitas pelaporan pengguna.</p>
                    </div>

                    <a href="{{ route('admin.reports.index') }}"
                        class="group inline-flex shrink-0 items-center gap-1.5 text-xs font-bold text-[#087F83] transition hover:text-[#043F42]">
                        <span>Lihat Semua</span>
                        <svg class="h-3.5 w-3.5 transition-transform duration-200 group-hover:translate-x-0.5"
                            aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />
                        </svg>
                    </a>
                </div>

                <div class="divide-y divide-[#EDF1F1]">
                    @forelse ($recentReports as $report)
                        @php
                            $reportBadge = $reportStatusLabels[$report->status] ?? [
                                'label' => ucfirst((string) $report->status),
                                'class' => 'border-[#DCE5E5] bg-[#F5F8F8] text-[#52666A]',
                                'dot' => 'bg-[#839599]',
                            ];
                        @endphp

                        <a href="{{ route('admin.reports.show', $report->id) }}"
                            class="group block px-5 py-4 transition-colors duration-150 hover:bg-[#F5F8F8] sm:px-6">
                            <div class="flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-bold text-[#182B30] transition-colors group-hover:text-[#087F83]">
                                        {{ $report->reporter?->name ?? 'Pengguna tidak ditemukan' }}
                                    </p>

                                    <p class="mt-1 text-xs text-[#7D9195]">
                                        {{ ucfirst((string) $report->reason) }}
                                        <span class="mx-1 text-[#CFDCDC]">·</span>
                                        {{ $report->created_at?->diffForHumans() ?? '-' }}
                                    </p>
                                </div>

                                <div class="flex shrink-0 items-center gap-2.5">
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-[11px] font-bold whitespace-nowrap {{ $reportBadge['class'] }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $reportBadge['dot'] }}" aria-hidden="true"></span>
                                        {{ $reportBadge['label'] }}
                                    </span>

                                    <svg class="h-4 w-4 text-[#9FB0B3] transition-transform duration-200 group-hover:translate-x-0.5 group-hover:text-[#087F83]"
                                        aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m9 18 6-6-6-6" />
                                    </svg>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="px-5 py-10 text-center">
                            <p class="text-sm font-bold text-[#52666A]">Belum ada laporan pengguna.</p>
                            <p class="mt-1 text-xs text-[#839599]">Laporan yang masuk akan tampil di sini.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- ============================================================ --}}
        {{-- RECENT VERIFICATIONS TABLE                                   --}}
        {{-- ============================================================ --}}
        <section data-ad-reveal="up"
            class="gx-ad-reveal overflow-hidden rounded-2xl border border-[#DCE5E5] bg-white shadow-sm shadow-[#043F42]/[0.03]">

            <div
                class="flex flex-col justify-between gap-3 border-b border-[#EDF1F1] bg-[#F5F8F8] px-5 py-4 sm:flex-row sm:items-center sm:px-6">
                <div>
                    <h3 class="font-heading text-base font-extrabold tracking-tight text-[#182B30] sm:text-lg">
                        Pengajuan Verifikasi Mahasiswa<span class="text-[#08BDB5]">.</span>
                    </h3>
                    <p class="mt-0.5 text-xs text-[#7D9195]">Daftar pengajuan terbaru yang masuk ke Gradexia.</p>
                </div>

                <a href="{{ route('admin.verifications.index') }}"
                    class="group inline-flex h-9 w-fit items-center gap-1.5 rounded-full border border-[#CFDCDC] bg-white px-4 text-xs font-semibold text-[#2E4348] shadow-sm shadow-[#043F42]/[0.04] transition-all duration-200 hover:border-[#043F42] hover:bg-[#043F42] hover:text-white">
                    <span>Lihat Semua</span>
                    <svg class="h-3.5 w-3.5 transition-transform duration-200 group-hover:translate-x-0.5"
                        aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14" />
                        <path d="m12 5 7 7-7 7" />
                    </svg>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[900px] text-left">
                    <thead>
                        <tr class="border-b border-[#EDF1F1] bg-[#FCFDFD]">
                            <th class="px-6 py-3.5 text-[11px] font-bold uppercase tracking-[0.10em] text-[#7D9195]">Mahasiswa</th>
                            <th class="px-6 py-3.5 text-[11px] font-bold uppercase tracking-[0.10em] text-[#7D9195]">NIM</th>
                            <th class="px-6 py-3.5 text-[11px] font-bold uppercase tracking-[0.10em] text-[#7D9195]">Program Studi</th>
                            <th class="px-6 py-3.5 text-[11px] font-bold uppercase tracking-[0.10em] text-[#7D9195]">Email Kampus</th>
                            <th class="px-6 py-3.5 text-[11px] font-bold uppercase tracking-[0.10em] text-[#7D9195]">Status</th>
                            <th class="px-6 py-3.5 text-right text-[11px] font-bold uppercase tracking-[0.10em] text-[#7D9195]">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#EDF1F1]">
                        @forelse ($recentVerifications as $verification)
                            @php
                                $studentName = $verification->user?->name ?? 'Pengguna tidak ditemukan';
                                $initial = mb_strtoupper(mb_substr(trim((string) $studentName) ?: 'M', 0, 1));
                            @endphp

                            <tr class="transition-colors duration-150 hover:bg-[#F8FAFA]">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3.5">
                                        <div
                                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-[#C3E6E2] bg-[#E8F8F6] font-heading text-sm font-extrabold text-[#087F83]">
                                            {{ $initial }}
                                        </div>

                                        <strong class="text-sm font-bold text-[#182B30]">{{ $studentName }}</strong>
                                    </div>
                                </td>

                                <td class="px-6 py-4 font-mono text-sm font-medium tabular-nums text-[#52666A]">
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
                                            <span
                                                class="inline-flex items-center gap-1.5 rounded-full border border-[#F0D9AC] bg-[#FEF8EC] px-3 py-1 text-xs font-bold text-[#9A6A16] whitespace-nowrap">
                                                <span class="h-1.5 w-1.5 rounded-full bg-[#D6921A]" aria-hidden="true"></span>
                                                Pending
                                            </span>
                                            @break

                                        @case('approved')
                                            <span
                                                class="inline-flex items-center gap-1.5 rounded-full border border-[#BCE5CF] bg-[#EAF8F0] px-3 py-1 text-xs font-bold text-[#147A4C] whitespace-nowrap">
                                                <span class="h-1.5 w-1.5 rounded-full bg-[#1B9E63]" aria-hidden="true"></span>
                                                Disetujui
                                            </span>
                                            @break

                                        @case('rejected')
                                            <span
                                                class="inline-flex items-center gap-1.5 rounded-full border border-[#F3C6C6] bg-[#FDF1F1] px-3 py-1 text-xs font-bold text-[#B83B3B] whitespace-nowrap">
                                                <span class="h-1.5 w-1.5 rounded-full bg-[#DC5555]" aria-hidden="true"></span>
                                                Ditolak
                                            </span>
                                            @break

                                        @default
                                            <span
                                                class="inline-flex items-center rounded-full border border-[#DCE5E5] bg-[#F5F8F8] px-3 py-1 text-xs font-bold text-[#64787C] whitespace-nowrap">
                                                Belum diajukan
                                            </span>
                                    @endswitch
                                </td>

                                <td class="px-6 py-4 text-right">
                                    <button type="button"
                                        data-modal-open="verification-modal-{{ $verification->id }}"
                                        class="group inline-flex h-9 cursor-pointer items-center gap-1.5 rounded-full border border-[#CFDCDC] bg-white px-4 text-xs font-semibold text-[#2E4348] outline-none transition-all duration-200 hover:border-[#043F42] hover:bg-[#043F42] hover:text-white focus-visible:ring-2 focus-visible:ring-[#087F83]/30 whitespace-nowrap">
                                        <span>Detail</span>
                                        <svg class="h-3.5 w-3.5 transition-transform duration-200 group-hover:-translate-y-0.5 group-hover:translate-x-0.5"
                                            aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M7 17 17 7" />
                                            <path d="M7 7h10v10" />
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-16 text-center">
                                    <div
                                        class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl border border-[#DCE5E5] bg-[#F5F8F8] text-[#839599]">
                                        <svg class="h-5 w-5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <circle cx="11" cy="11" r="8" />
                                            <path d="m21 21-4.3-4.3" />
                                        </svg>
                                    </div>

                                    <strong class="block text-sm font-bold text-[#182B30]">
                                        Belum ada pengajuan verifikasi.
                                    </strong>

                                    <p class="mt-1 text-xs text-[#7D9195]">
                                        Data pengajuan mahasiswa akan muncul di sini.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-[#EDF1F1] bg-[#F5F8F8] px-6 py-3.5 text-xs text-[#7D9195]">
                Menampilkan maksimal 8 pengajuan terbaru.
            </div>
        </section>

    </div>

    {{-- RENDER POPUP MODAL --}}
    @foreach ($recentVerifications as $verification)
        @include('admin.components.verification-detail-modal', [
            'verification' => $verification
        ])
    @endforeach

    {{-- ================================================================ --}}
    {{-- SCOPED SCRIPT: ANIMATION, DISMISS & INTERACTIVE CHART TOOLTIPS   --}}
    {{-- ================================================================ --}}
    <script>
        (function() {
            const root = document.getElementById('gx-admin-dash-root');
            if (!root) return;

            const prefersReduced = window.matchMedia &&
                window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            const clamp = (val, min, max) => Math.max(min, Math.min(max, val));

            // --------------------------------------------------------------
            // 1. One-Shot Smooth Scroll Reveal
            // --------------------------------------------------------------
            if (!prefersReduced && typeof IntersectionObserver !== 'undefined') {
                const targets = Array.from(root.querySelectorAll('.gx-ad-reveal'));

                function settle(el) {
                    clearTimeout(el._gxAdTimer);
                    el.classList.add('gx-ad-settled');
                    el.style.transitionDelay = '';
                }

                function reveal(el, delayMs) {
                    if (el.classList.contains('gx-ad-in') || el.classList.contains('gx-ad-settled')) return;
                    if (delayMs > 0) el.style.transitionDelay = delayMs + 'ms';
                    el.classList.add('gx-ad-in');
                    clearTimeout(el._gxAdTimer);
                    el._gxAdTimer = setTimeout(() => settle(el), delayMs + 820);
                }

                targets.forEach(function(el) {
                    el.addEventListener('transitionend', function(e) {
                        if (e.target !== el || e.propertyName !== 'transform') return;
                        if (el.classList.contains('gx-ad-in')) settle(el);
                    });
                });

                root.classList.add('gx-ad-anim-ready');

                const io = new IntersectionObserver(function(entries) {
                    const entering = entries
                        .filter((entry) => entry.isIntersecting)
                        .sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top);

                    entering.forEach(function(entry, idx) {
                        io.unobserve(entry.target);
                        reveal(entry.target, Math.min(idx * 55, 260));
                    });
                }, {
                    root: null,
                    rootMargin: '0px 0px -20px 0px',
                    threshold: 0.01
                });

                const vh = window.innerHeight || 800;
                const initial = [];

                targets.forEach(function(el) {
                    const rect = el.getBoundingClientRect();
                    if (rect.bottom <= 0) {
                        settle(el);
                    } else if (rect.top < vh * 0.96) {
                        initial.push(el);
                    } else {
                        io.observe(el);
                    }
                });

                if (initial.length) {
                    requestAnimationFrame(function() {
                        requestAnimationFrame(function() {
                            initial.forEach(function(el, idx) {
                                reveal(el, Math.min(idx * 55, 280));
                            });
                        });
                    });
                }

                let scrollRaf = null;
                window.addEventListener('scroll', function() {
                    if (scrollRaf) return;
                    scrollRaf = requestAnimationFrame(function() {
                        const height = window.innerHeight || 800;
                        const nearBottom =
                            (window.scrollY + height) >= (document.documentElement.scrollHeight - 90);
                        root.querySelectorAll('.gx-ad-reveal:not(.gx-ad-in):not(.gx-ad-settled)').forEach(
                            function(el, idx) {
                                const rect = el.getBoundingClientRect();
                                if (nearBottom || rect.bottom < height) {
                                    reveal(el, Math.min(idx * 45, 200));
                                }
                            }
                        );
                        scrollRaf = null;
                    });
                }, {
                    passive: true
                });
            }

            // --------------------------------------------------------------
            // 2. Dismiss Alert Flash Messages
            // --------------------------------------------------------------
            root.querySelectorAll('[data-gx-dismiss]').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const alertEl = btn.closest('[data-gx-alert]');
                    if (!alertEl) return;
                    alertEl.style.maxHeight = alertEl.offsetHeight + 'px';
                    void alertEl.offsetHeight;
                    alertEl.classList.add('gx-ad-alert-dismissing');
                    setTimeout(() => alertEl.remove(), 300);
                });
            });

            const closeHandlers = [];

            // --------------------------------------------------------------
            // 3. Interactive Semi-Circle Gauge (Progress Verifikasi)
            // --------------------------------------------------------------
            root.querySelectorAll('[data-gauge-widget]').forEach(function(widget) {
                const stage = widget.querySelector('[data-gauge-stage]');
                const tooltip = widget.querySelector('[data-gauge-tooltip]');
                const tipDot = widget.querySelector('[data-gtip-dot]');
                const tipTitle = widget.querySelector('[data-gtip-title]');
                const tipPct = widget.querySelector('[data-gtip-pct]');
                const tipCount = widget.querySelector('[data-gtip-count]');
                const tipDesc = widget.querySelector('[data-gtip-desc]');

                const centerPct = widget.querySelector('[data-gauge-center-pct]');
                const centerLabel = widget.querySelector('[data-gauge-center-label]');
                const centerSub = widget.querySelector('[data-gauge-center-sub]');

                const defaultPct = widget.dataset.defaultPercent || '0%';
                const defaultLabel = widget.dataset.defaultLabel || 'Telah Disetujui';
                const defaultSub = widget.dataset.defaultSub || '';

                const arcs = Array.from(widget.querySelectorAll('[data-arc-seg]'));
                const triggers = Array.from(widget.querySelectorAll('[data-arc-trigger]'));

                if (!stage || !tooltip) return;

                function positionTooltipForArc(midPct, pointerEvent) {
                    const stageRect = stage.getBoundingClientRect();
                    const tipW = tooltip.offsetWidth || 208;
                    const tipH = tooltip.offsetHeight || 82;

                    let anchorX;
                    let anchorY;

                    if (pointerEvent && typeof pointerEvent.clientX === 'number' && pointerEvent.type === 'mousemove') {
                        anchorX = pointerEvent.clientX - stageRect.left;
                        anchorY = pointerEvent.clientY - stageRect.top;
                    } else {
                        const pct = Number(midPct);
                        const safePct = Number.isFinite(pct) ? clamp(pct, 0, 100) : 50;
                        const angle = Math.PI * (1 - safePct / 100);
                        const svgX = 100 + 80 * Math.cos(angle);
                        const svgY = 108 - 80 * Math.sin(angle);
                        anchorX = (svgX / 200) * stageRect.width;
                        anchorY = (svgY / 122) * stageRect.height;
                    }

                    const left = clamp(anchorX - tipW / 2, -8, Math.max(-8, stageRect.width - tipW + 8));
                    const top = anchorY - tipH - 18;

                    tooltip.style.left = left + 'px';
                    tooltip.style.top = top + 'px';
                }

                function setActive(el, pointerEvent) {
                    const key = el.dataset.arcSeg || el.dataset.arcTrigger || '';
                    const label = el.dataset.label || '';
                    const count = el.dataset.count || '';
                    const pct = el.dataset.pct || '0%';
                    const color = el.dataset.color || '#087F83';
                    const desc = el.dataset.desc || '';
                    const midPct = el.dataset.midPct || '50';

                    arcs.forEach(function(arc) {
                        const match = arc.dataset.arcSeg === key;
                        arc.classList.toggle('is-active', match);
                        arc.classList.toggle('is-dimmed', !match && key !== 'empty');
                    });

                    triggers.forEach(function(btn) {
                        const match = btn.dataset.arcTrigger === key;
                        const activeClasses = (btn.dataset.activeClass || '').split(/\s+/).filter(Boolean);

                        btn.classList.toggle('is-dimmed', !match);
                        btn.classList.toggle('border-[#DCE5E5]', !match);
                        btn.classList.toggle('bg-[#F5F8F8]', !match);
                        btn.classList.toggle('text-[#52666A]', !match);
                        activeClasses.forEach((cls) => btn.classList.toggle(cls, match));
                    });

                    if (centerPct) centerPct.textContent = pct;
                    if (centerLabel) centerLabel.textContent = label;
                    if (centerSub) centerSub.textContent = count;

                    if (tipDot) tipDot.style.backgroundColor = color;
                    if (tipTitle) tipTitle.textContent = label;
                    if (tipPct) tipPct.textContent = pct;
                    if (tipCount) tipCount.textContent = count;
                    if (tipDesc) tipDesc.textContent = desc;

                    positionTooltipForArc(midPct, pointerEvent);
                    tooltip.classList.add('is-visible');
                }

                function resetGauge() {
                    arcs.forEach(function(arc) {
                        arc.classList.remove('is-active', 'is-dimmed');
                    });

                    triggers.forEach(function(btn) {
                        const activeClasses = (btn.dataset.activeClass || '').split(/\s+/).filter(Boolean);
                        btn.classList.remove('is-dimmed');
                        activeClasses.forEach((cls) => btn.classList.remove(cls));
                        btn.classList.add('border-[#DCE5E5]', 'bg-[#F5F8F8]', 'text-[#52666A]');
                    });

                    if (centerPct) centerPct.textContent = defaultPct;
                    if (centerLabel) centerLabel.textContent = defaultLabel;
                    if (centerSub) centerSub.textContent = defaultSub;

                    tooltip.classList.remove('is-visible');
                }

                arcs.forEach(function(arc) {
                    arc.addEventListener('mouseenter', (e) => setActive(arc, e));
                    arc.addEventListener('mousemove', (e) => positionTooltipForArc(arc.dataset.midPct, e));
                    arc.addEventListener('focus', () => setActive(arc, null));
                    arc.addEventListener('click', (e) => {
                        e.stopPropagation();
                        setActive(arc, null);
                    });
                    arc.addEventListener('mouseleave', resetGauge);
                    arc.addEventListener('blur', resetGauge);
                });

                triggers.forEach(function(btn) {
                    btn.addEventListener('mouseenter', () => setActive(btn, null));
                    btn.addEventListener('focus', () => setActive(btn, null));
                    btn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        setActive(btn, null);
                    });
                    btn.addEventListener('mouseleave', resetGauge);
                    btn.addEventListener('blur', resetGauge);
                });

                closeHandlers.push(resetGauge);
            });

            // --------------------------------------------------------------
            // 4. Interactive Bar Charts (Pesanan & Pertumbuhan Pengguna)
            // --------------------------------------------------------------
            root.querySelectorAll('[data-bar-chart]').forEach(function(chart) {
                const plot = chart.querySelector('[data-chart-plot]');
                const tooltip = chart.querySelector('[data-chart-tooltip]');
                const tipDot = chart.querySelector('[data-tip-dot]');
                const tipTitle = chart.querySelector('[data-tip-title]');
                const tipBadge = chart.querySelector('[data-tip-badge]');
                const tipValue = chart.querySelector('[data-tip-value]');
                const tipShare = chart.querySelector('[data-tip-share]');
                const tipNote = chart.querySelector('[data-tip-note]');
                const cols = Array.from(chart.querySelectorAll('[data-bar-col]'));
                const xLabels = Array.from(chart.querySelectorAll('[data-bar-xlabel]'));

                if (!plot || !tooltip || !cols.length) return;

                function activateBar(col) {
                    const idx = col.dataset.barIndex;
                    const color = col.dataset.color || '#087F83';

                    cols.forEach(function(other) {
                        const isMatch = other === col;
                        other.classList.toggle('is-active', isMatch);
                        other.classList.toggle('is-dimmed', !isMatch);
                    });

                    xLabels.forEach(function(lbl) {
                        const isMatch = lbl.dataset.barXlabel === idx;
                        lbl.classList.toggle('font-extrabold', isMatch);
                        lbl.classList.toggle('text-[#043F42]', isMatch);
                        lbl.classList.toggle('text-[#7D9195]', !isMatch);
                    });

                    if (tipDot) tipDot.style.backgroundColor = color;
                    if (tipTitle) tipTitle.textContent = col.dataset.title || '';
                    if (tipBadge) tipBadge.textContent = col.dataset.badge || '';
                    if (tipValue) tipValue.textContent = col.dataset.value || '';
                    if (tipShare) tipShare.textContent = col.dataset.share || '';
                    if (tipNote) tipNote.textContent = col.dataset.note || '';

                    // Position tooltip smartly inside plot bounds
                    const plotRect = plot.getBoundingClientRect();
                    const colRect = col.getBoundingClientRect();
                    const barBody = col.querySelector('[data-bar-body]') || col;
                    const barRect = barBody.getBoundingClientRect();
                    const tipW = tooltip.offsetWidth || 210;
                    const tipH = tooltip.offsetHeight || 96;

                    const barCenterX = (colRect.left - plotRect.left) + colRect.width / 2;
                    const barTopRel = barRect.top - plotRect.top;

                    let left;
                    let top;

                    if (barTopRel >= tipH + 28) {
                        left = clamp(barCenterX - tipW / 2, 0, Math.max(0, plotRect.width - tipW));
                        top = barTopRel - tipH - 26;
                    } else {
                        const placeRight = barCenterX < plotRect.width / 2;
                        if (placeRight) {
                            left = clamp((colRect.right - plotRect.left) + 8, 0, Math.max(0, plotRect.width - tipW));
                        } else {
                            left = clamp((colRect.left - plotRect.left) - tipW - 8, 0, Math.max(0, plotRect.width - tipW));
                        }
                        top = clamp(barTopRel + 8, 0, Math.max(0, plotRect.height - tipH));
                    }

                    tooltip.style.left = left + 'px';
                    tooltip.style.top = top + 'px';
                    tooltip.classList.add('is-visible');
                }

                function resetBars() {
                    cols.forEach((col) => col.classList.remove('is-active', 'is-dimmed'));
                    xLabels.forEach(function(lbl) {
                        lbl.classList.remove('font-extrabold', 'text-[#043F42]');
                        lbl.classList.add('text-[#7D9195]');
                    });
                    tooltip.classList.remove('is-visible');
                }

                cols.forEach(function(col) {
                    col.addEventListener('mouseenter', () => activateBar(col));
                    col.addEventListener('focus', () => activateBar(col));
                    col.addEventListener('click', (e) => {
                        e.stopPropagation();
                        activateBar(col);
                    });
                    col.addEventListener('blur', resetBars);
                });

                plot.addEventListener('mouseleave', resetBars);
                closeHandlers.push(resetBars);
            });

            // --------------------------------------------------------------
            // 5. Interactive Mini Stacked Bars (Aktivitas Marketplace)
            // --------------------------------------------------------------
            root.querySelectorAll('[data-mini-chart]').forEach(function(card) {
                const stage = card.querySelector('[data-mini-stage]');
                const tooltip = card.querySelector('[data-mini-tooltip]');
                const tipDot = card.querySelector('[data-mtip-dot]');
                const tipTitle = card.querySelector('[data-mtip-title]');
                const tipPct = card.querySelector('[data-mtip-pct]');
                const tipCount = card.querySelector('[data-mtip-count]');
                const tipDesc = card.querySelector('[data-mtip-desc]');
                const segs = Array.from(card.querySelectorAll('[data-mini-seg]'));

                if (!stage || !tooltip || !segs.length) return;

                function activateSeg(seg) {
                    segs.forEach(function(other) {
                        const match = other === seg;
                        other.classList.toggle('is-active', match);
                        other.classList.toggle('is-dimmed', !match);
                    });

                    if (tipDot) tipDot.style.backgroundColor = seg.dataset.color || '#08BDB5';
                    if (tipTitle) tipTitle.textContent = seg.dataset.label || '';
                    if (tipPct) tipPct.textContent = seg.dataset.pct || '';
                    if (tipCount) tipCount.textContent = seg.dataset.count || '';
                    if (tipDesc) tipDesc.textContent = seg.dataset.desc || '';

                    const stageRect = stage.getBoundingClientRect();
                    const segRect = seg.getBoundingClientRect();
                    const tipW = tooltip.offsetWidth || 192;
                    const tipH = tooltip.offsetHeight || 72;

                    const centerX = (segRect.left - stageRect.left) + segRect.width / 2;
                    const left = clamp(centerX - tipW / 2, -4, Math.max(-4, stageRect.width - tipW + 4));
                    const top = -tipH - 10;

                    tooltip.style.left = left + 'px';
                    tooltip.style.top = top + 'px';
                    tooltip.classList.add('is-visible');
                }

                function resetSegs() {
                    segs.forEach((seg) => seg.classList.remove('is-active', 'is-dimmed'));
                    tooltip.classList.remove('is-visible');
                }

                segs.forEach(function(seg) {
                    seg.addEventListener('mouseenter', () => activateSeg(seg));
                    seg.addEventListener('focus', () => activateSeg(seg));
                    seg.addEventListener('click', (e) => {
                        e.stopPropagation();
                        activateSeg(seg);
                    });
                    seg.addEventListener('blur', resetSegs);
                });

                stage.addEventListener('mouseleave', resetSegs);
                closeHandlers.push(resetSegs);
            });

            // Tutup tooltip saat klik di luar diagram atau tekan Escape
            document.addEventListener('click', function() {
                closeHandlers.forEach((fn) => fn());
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeHandlers.forEach((fn) => fn());
                }
            });
        })();
    </script>

@endsection