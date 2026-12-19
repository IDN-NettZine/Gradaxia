@extends('layouts.marketplace')

@section('title', 'Gradexia — Marketplace Mahasiswa Politeknik Caltex Riau')

@push('styles')
    <style>
        .gx-no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .gx-no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .gx-scroll {
            scrollbar-width: thin;
            scrollbar-color: #CBD7D7 transparent;
        }

        .gx-scroll::-webkit-scrollbar {
            width: 5px;
        }

        .gx-scroll::-webkit-scrollbar-thumb {
            background-color: #CBD7D7;
            border-radius: 9999px;
        }

        .gx-scroll::-webkit-scrollbar-track {
            background-color: transparent;
        }

        /* Sembunyikan spinner bawaan input number harga */
        .gx-no-spin {
            -moz-appearance: textfield;
            appearance: textfield;
        }

        .gx-no-spin::-webkit-outer-spin-button,
        .gx-no-spin::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .gx-reveal {
            opacity: 0;
            transform: translate3d(0, 14px, 0);
            transition: opacity 0.45s cubic-bezier(0.22, 1, 0.36, 1),
                transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .gx-reveal.is-in {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }

        @keyframes gxDdIn {
            from {
                opacity: 0;
                transform: translateY(-4px) scale(0.99);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .gx-dd-panel:not(.hidden) {
            animation: gxDdIn 0.14s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .gx-filter-panel:not(.hidden) {
            animation: gxDdIn 0.18s cubic-bezier(0.22, 1, 0.36, 1);
        }

        @media (prefers-reduced-motion: reduce) {
            .gx-reveal {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }

            .gx-dd-panel:not(.hidden),
            .gx-filter-panel:not(.hidden) {
                animation: none !important;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $hasActiveFilter =
            filled(request('search')) ||
            filled(request('category')) ||
            filled(request('type')) ||
            filled(request('condition')) ||
            filled(request('study_program')) ||
            filled(request('min_price')) ||
            filled(request('max_price'));

        // Jumlah filter lanjutan di dalam panel Filter
        $advancedFilterCount = collect([
            request('category'),
            request('condition'),
            request('study_program'),
            request('min_price'),
            request('max_price'),
        ])
            ->filter(fn($v) => filled($v))
            ->count();

        $selectedCategory = $categories->first(fn($c) => (string) $c->id === (string) request('category'));
        $selectedProgram = $studyPrograms->first(fn($p) => (string) $p->id === (string) request('study_program'));
        $currentType = (string) request('type', '');
        $currentCondition = (string) request('condition', '');
        $currentSort = (string) ($sort ?? request('sort', 'latest'));

        $typeLabels = [
            'goods' => 'Barang',
            'service' => 'Jasa',
            'bundle' => 'Bundle',
        ];
        $conditionLabels = [
            'new' => 'Baru',
            'used' => 'Bekas',
        ];
        $sortLabels = [
            'latest' => 'Terbaru',
            'price_asc' => 'Termurah',
            'price_desc' => 'Termahal',
            'rating' => 'Rating',
        ];
        $currentSortLabel = $sortLabels[$currentSort] ?? 'Terbaru';

        $sectionTitle = match (true) {
            filled(request('search')) => 'Hasil untuk "' . request('search') . '"',
            $selectedCategory !== null => $selectedCategory->name,
            filled(request('type')) && isset($typeLabels[request('type')]) => 'Kategori ' .
                $typeLabels[request('type')],
            default => 'Katalog Terbaru',
        };

        // Helper ikon kategori berbasis SVG outline bersih (fallback jika gambar belum tersedia)
        $gxCatIcon = function (string $name): string {
            $n = mb_strtolower($name);
            return match (true) {
                str_contains($n, 'buku'),
                str_contains($n, 'tulis'),
                str_contains($n, 'modul')
                => '<path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>',
                str_contains($n, 'elektronik'),
                str_contains($n, 'laptop'),
                str_contains($n, 'gadget'),
                str_contains($n, 'komputer')
                => '<rect width="18" height="12" x="3" y="4" rx="2"/><line x1="2" x2="22" y1="20" y2="20"/>',
                str_contains($n, 'fashion'),
                str_contains($n, 'baju'),
                str_contains($n, 'pakaian'),
                str_contains($n, 'sepatu')
                => '<path d="M20.38 3.46 16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"/>',
                str_contains($n, 'jasa'),
                str_contains($n, 'layanan'),
                str_contains($n, 'servis')
                => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
                str_contains($n, 'kos'),
                str_contains($n, 'kamar'),
                str_contains($n, 'rumah')
                => '<path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
                str_contains($n, 'kuliah'),
                str_contains($n, 'kampus'),
                str_contains($n, 'akademik')
                => '<path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>',
                str_contains($n, 'aksesoris'),
                str_contains($n, 'jam'),
                str_contains($n, 'tas')
                => '<circle cx="12" cy="12" r="6"/><polyline points="12 10 12 12 13 13"/><path d="m16.13 7.66-.81-4.05a2 2 0 0 0-2-1.61h-2.68a2 2 0 0 0-2 1.61l-.78 4.05"/><path d="m7.88 16.36.8 4a2 2 0 0 0 2 1.61h2.72a2 2 0 0 0 2-1.61l.81-4.05"/>',
                str_contains($n, 'makan'),
                str_contains($n, 'minum'),
                str_contains($n, 'kuliner')
                => '<path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2v0a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/>',
                default
                => '<rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/>',
            };
        };

        // Helper gambar kategori dari public/images/categories/ (mendukung fallback berurutan)
        $gxCatImage = function (string $name): ?string {
            $n = mb_strtolower($name);
            $candidates = match (true) {
                str_contains($n, 'aksesoris'), str_contains($n, 'jam') => ['aksesoris.png'],
                str_contains($n, 'kos'), str_contains($n, 'kamar'), str_contains($n, 'rumah') => ['kos.png'],
                str_contains($n, 'tulis') => ['alat-tulis.png', 'buku.png'],
                str_contains($n, 'buku'), str_contains($n, 'modul') => ['buku.png', 'alat-tulis.png'],
                str_contains($n, 'elektronik'),
                str_contains($n, 'laptop'),
                str_contains($n, 'gadget'),
                str_contains($n, 'komputer')
                => ['elektronik.png'],
                str_contains($n, 'fashion'),
                str_contains($n, 'baju'),
                str_contains($n, 'pakaian'),
                str_contains($n, 'sepatu')
                => ['fashion.png'],
                str_contains($n, 'jasa'), str_contains($n, 'layanan'), str_contains($n, 'servis') => ['jasa.png'],
                str_contains($n, 'kuliah'), str_contains($n, 'kampus'), str_contains($n, 'akademik') => ['kuliah.png'],
                str_contains($n, 'makan'), str_contains($n, 'minum'), str_contains($n, 'kuliner') => ['kuliner.png'],
                default => [],
            };

            foreach ($candidates as $file) {
                if (file_exists(public_path('images/categories/' . $file))) {
                    return asset('images/categories/' . $file);
                }
            }

            return null;
        };

        $removeFilterUrl = fn(array $keys) => route(
            'marketplace.index',
            array_filter(request()->except(array_merge($keys, ['page'])), fn($v) => filled($v)),
        );
    @endphp

    {{-- ================================================================ --}}
    {{-- 1. HERO BANNER --}}
    {{-- ================================================================ --}}
    @unless ($hasActiveFilter)
        <section class="relative overflow-hidden bg-[#043F42] text-white">
            <img src="https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=1600&q=85"
                alt="Perangkat dan kebutuhan kuliah mahasiswa" fetchpriority="high"
                class="absolute inset-0 h-full w-full object-cover object-center opacity-50">
            <div class="absolute inset-0 bg-gradient-to-r from-[#043F42] via-[#043F42]/[0.88] to-[#043F42]/30"></div>

            <div
                class="relative mx-auto flex max-w-7xl flex-col justify-between gap-10 px-4 py-14 sm:px-6 sm:py-20 lg:flex-row lg:items-end lg:px-8 lg:py-24">
                <div class="max-w-xl">

                    <h1 class="mt-3 font-heading text-4xl font-extrabold leading-[1.08] tracking-tight text-white sm:text-5xl">
                        Belanja Pintar.<br>Jualan Mudah di Kampus.
                    </h1>

                    <p class="mt-4 max-w-md text-sm leading-relaxed text-[#CFE3E1] sm:text-[15px]">
                        Temukan buku bekas, perangkat praktikum, jasa desain, hingga perlengkapan kos dari sesama mahasiswa PCR
                        yang terverifikasi.
                    </p>

                    <div class="mt-7 flex flex-wrap items-center gap-3">
                        <a href="#katalog"
                            class="inline-flex h-11 items-center gap-2 rounded-full bg-white px-6 text-sm font-bold text-[#043F42] transition hover:bg-[#E8F8F6]">
                            <span>Jelajahi Katalog</span>
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14" />
                                <path d="m12 5 7 7-7 7" />
                            </svg>
                        </a>

                        @auth
                            @if (auth()->user()->store)
                                <a href="{{ route('account.products.create') }}"
                                    class="inline-flex h-11 items-center gap-2 rounded-full border border-white/30 bg-white/10 px-6 text-sm font-semibold text-white backdrop-blur-sm transition hover:bg-white/20">
                                    + Pasang Listing
                                </a>
                            @else
                                <a href="{{ route('account.store.create') }}"
                                    class="inline-flex h-11 items-center gap-2 rounded-full border border-white/30 bg-white/10 px-6 text-sm font-semibold text-white backdrop-blur-sm transition hover:bg-white/20">
                                    Buka Toko Gratis
                                </a>
                            @endif
                        @else
                            <a href="{{ route('register') }}"
                                class="inline-flex h-11 items-center gap-2 rounded-full border border-white/30 bg-white/10 px-6 text-sm font-semibold text-white backdrop-blur-sm transition hover:bg-white/20">
                                Mulai Jualan Gratis
                            </a>
                        @endauth
                    </div>

                    <div class="mt-10 flex flex-wrap items-center gap-x-6 gap-y-3 text-xs font-medium text-[#D3E6E4]">
                        <span class="inline-flex items-center gap-2">
                            <span
                                class="flex h-7 w-7 items-center justify-center rounded-full border border-white/25 bg-white/5">
                                <svg class="h-3.5 w-3.5 text-[#7CF2EC]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10" />
                                    <path d="m9 12 2 2 4-4" />
                                </svg>
                            </span>
                            Email Kampus &amp; KTM
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <span
                                class="flex h-7 w-7 items-center justify-center rounded-full border border-white/25 bg-white/5">
                                <svg class="h-3.5 w-3.5 text-[#7CF2EC]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                    <circle cx="12" cy="10" r="3" />
                                </svg>
                            </span>
                            COD Area Kampus
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <span
                                class="flex h-7 w-7 items-center justify-center rounded-full border border-white/25 bg-white/5">
                                <svg class="h-3.5 w-3.5 text-[#7CF2EC]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path d="M13 2 3 14h9l-1 8 10-12h-9l1-8Z" />
                                </svg>
                            </span>
                            Negosiasi Langsung
                        </span>
                    </div>
                </div>

                {{-- Real Database Metrics Strip --}}
                <dl
                    class="grid grid-cols-3 gap-6 border-t border-white/15 pt-5 sm:gap-8 lg:border-l lg:border-t-0 lg:border-white/15 lg:pl-8 lg:pt-0">
                    <div>
                        <dt class="text-[11px] font-medium text-[#A9C9C7]">Listing Aktif</dt>
                        <dd class="mt-0.5 font-heading text-2xl font-extrabold tabular-nums text-white sm:text-3xl"
                            data-count="{{ $stats['products'] }}">{{ number_format($stats['products'], 0, ',', '.') }}</dd>
                    </div>
                    <div>
                        <dt class="text-[11px] font-medium text-[#A9C9C7]">Kategori</dt>
                        <dd class="mt-0.5 font-heading text-2xl font-extrabold tabular-nums text-white sm:text-3xl"
                            data-count="{{ $stats['categories'] }}">{{ number_format($stats['categories'], 0, ',', '.') }}</dd>
                    </div>
                    <div>
                        <dt class="text-[11px] font-medium text-[#A9C9C7]">Selesai</dt>
                        <dd class="mt-0.5 font-heading text-2xl font-extrabold tabular-nums text-white sm:text-3xl"
                            data-count="{{ $stats['completed_orders'] }}">
                            {{ number_format($stats['completed_orders'], 0, ',', '.') }}
                        </dd>
                    </div>
                </dl>
            </div>
        </section>
    @endunless

    {{-- ================================================================ --}}
    {{-- 2. JELAJAHI KATEGORI --}}
    {{-- ================================================================ --}}
    @if (!$hasActiveFilter && $categories->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 pt-12 sm:px-6 lg:px-8">
            <div class="mb-5 flex items-end justify-between gap-4">
                <div>
                    <h2 class="font-heading text-xl font-extrabold tracking-tight text-[#182B30] sm:text-2xl">
                        Jelajahi Kategori
                    </h2>
                    <p class="mt-0.5 text-xs text-[#64787C] sm:text-sm">
                        Pilih kategori sesuai kebutuhan kuliah atau kosmu.
                    </p>
                </div>

                @if ($categories->count() > 5)
                    <div class="hidden items-center gap-1.5 sm:flex">
                        <button type="button" id="gx-cat-prev" aria-label="Kategori sebelumnya"
                            class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full border border-[#DCE6E6] bg-white text-[#2E4348] transition hover:border-[#087F83] hover:text-[#087F83] disabled:cursor-not-allowed disabled:opacity-35">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="m15 18-6-6 6-6" />
                            </svg>
                        </button>
                        <button type="button" id="gx-cat-next" aria-label="Kategori berikutnya"
                            class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full border border-[#DCE6E6] bg-white text-[#2E4348] transition hover:border-[#087F83] hover:text-[#087F83] disabled:cursor-not-allowed disabled:opacity-35">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
                        </button>
                    </div>
                @endif
            </div>

            {{-- py-2 -my-2 mencegah efek hover lift & bayangan kartu terpotong overflow-x-auto --}}
            <div id="gx-cat-track"
                class="gx-no-scrollbar -my-2 grid auto-cols-[calc((100%-14px)/2.15)] grid-flow-col snap-x snap-mandatory gap-3.5 overflow-x-auto scroll-smooth py-2 sm:auto-cols-[calc((100%-28px)/3.2)] lg:auto-cols-[calc((100%-56px)/5)]">
                @foreach ($categories as $category)
                    @php
                        $count = (int) $category->products_count;
                        $catImgUrl = !empty($category->image)
                            ? asset('storage/' . $category->image)
                            : $gxCatImage($category->name);
                    @endphp

                    <a href="{{ route('marketplace.index', ['category' => $category->id]) }}"
                        class="group relative flex snap-start flex-col items-center rounded-2xl border border-[#EBF1F1] bg-[#F5F8F8] px-4 py-5 text-center transition duration-200 hover:-translate-y-0.5 hover:border-[#BFD9D7] hover:bg-white hover:shadow-md hover:shadow-[#043F42]/[0.06]">

                        @if ($count > 0)
                            <span
                                class="absolute right-3 top-3 z-10 rounded-full bg-[#087F83] px-2 py-0.5 text-[10px] font-bold leading-none tabular-nums text-white">
                                {{ $count }}
                            </span>
                        @endif

                        <div class="flex h-24 w-full items-center justify-center sm:h-28">
                            @if ($catImgUrl)
                                <img src="{{ $catImgUrl }}" alt="{{ $category->name }}" loading="lazy"
                                    class="h-full w-full object-contain mix-blend-multiply transition duration-300 group-hover:scale-105">
                            @else
                                <div
                                    class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-[#087F83] shadow-sm ring-1 ring-[#E7EFEF] transition group-hover:bg-[#043F42] group-hover:text-white group-hover:ring-[#043F42]">
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        {!! $gxCatIcon($category->name) !!}
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <p class="mt-3 line-clamp-1 text-[13px] font-bold text-[#182B30] transition group-hover:text-[#043F42]">
                            {{ $category->name }}
                        </p>
                        <p class="mt-0.5 text-[11px] font-medium {{ $count > 0 ? 'text-[#087F83]' : 'text-[#899B9E]' }}">
                            {{ $count > 0 ? $count . ' listing' : 'Jelajahi' }}
                        </p>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ================================================================ --}}
    {{-- 3. KOLEKSI UNGGULAN & SPLIT PROMO --}}
    {{-- ================================================================ --}}
    @unless ($hasActiveFilter)
        <section class="gx-reveal mx-auto max-w-7xl px-4 pt-12 sm:px-6 lg:px-8">
            <h2 class="mb-5 font-heading text-xl font-extrabold tracking-tight text-[#182B30] sm:text-2xl">
                Koleksi Unggulan
            </h2>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <a href="{{ route('marketplace.index', ['type' => 'goods']) }}"
                    class="group relative h-56 overflow-hidden rounded-2xl bg-[#043F42]">
                    <img src="https://images.unsplash.com/photo-1496181133206-80ce9b88a853?auto=format&fit=crop&w=900&q=80"
                        alt="Elektronik dan laptop mahasiswa" loading="lazy"
                        class="h-full w-full object-cover object-center transition duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-r from-[#043F42]/[0.92] via-[#043F42]/[0.68] to-transparent">
                    </div>
                    <div class="absolute inset-0 flex flex-col justify-center p-7">
                        <h3 class="font-heading text-xl font-extrabold text-white sm:text-2xl">Barang Kampus</h3>
                        <p class="mt-1.5 max-w-xs text-xs leading-relaxed text-[#CFE3E1] sm:text-[13px]">
                            Laptop, perangkat praktikum, dan perlengkapan kos siap pakai.
                        </p>
                        <span
                            class="mt-5 inline-flex w-fit items-center gap-1.5 rounded-full bg-white px-4 py-2 text-xs font-bold text-[#043F42] transition group-hover:bg-[#E8F8F6]">
                            Lihat Barang &rarr;
                        </span>
                    </div>
                </a>

                <a href="{{ route('marketplace.index', ['search' => 'buku']) }}"
                    class="group relative h-56 overflow-hidden rounded-2xl bg-[#043F42]">
                    <img src="https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=1280&h=549&fit=crop"
                        alt="Buku kuliah dan referensi kampus" loading="lazy"
                        class="h-full w-full object-cover object-center transition duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-r from-[#043F42]/[0.92] via-[#043F42]/[0.68] to-transparent">
                    </div>
                    <div class="absolute inset-0 flex flex-col justify-center p-7">
                        <h3 class="font-heading text-xl font-extrabold text-white sm:text-2xl">Buku &amp; Modul Kuliah</h3>
                        <p class="mt-1.5 max-w-xs text-xs leading-relaxed text-[#CFE3E1] sm:text-[13px]">
                            Referensi mata kuliah dan modul bekas layak pakai harga hemat.
                        </p>
                        <span
                            class="mt-5 inline-flex w-fit items-center gap-1.5 rounded-full bg-white px-4 py-2 text-xs font-bold text-[#043F42] transition group-hover:bg-[#E8F8F6]">
                            Cari Buku &rarr;
                        </span>
                    </div>
                </a>
            </div>

            <div class="mt-4 grid grid-cols-1 gap-4 lg:grid-cols-12">
                <div
                    class="flex flex-col justify-between gap-5 overflow-hidden rounded-2xl border border-[#E2ECEC] bg-[#EFF5F5] p-6 sm:flex-row sm:items-center sm:p-7 lg:col-span-8">
                    <div class="max-w-sm">
                        <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#087F83]">Lebih Hemat</p>
                        <h3 class="mt-1.5 font-heading text-2xl font-extrabold leading-tight text-[#182B30]">
                            Paket <span class="text-[#087F83]">Bundle</span> Praktikum
                        </h3>
                        <p class="mt-2 text-xs leading-relaxed text-[#52666A] sm:text-[13px]">
                            Gabungkan beberapa perlengkapan kuliah atau modul dalam satu transaksi praktis.
                        </p>
                        <a href="{{ route('marketplace.index', ['type' => 'bundle']) }}"
                            class="mt-5 inline-flex items-center gap-1.5 rounded-full bg-[#043F42] px-5 py-2.5 text-xs font-bold text-white transition hover:bg-[#087F83]">
                            Lihat Bundle &rarr;
                        </a>
                    </div>
                    <img src="https://images.unsplash.com/photo-1496181133206-80ce9b88a853?auto=format&fit=crop&w=900&q=80"
                        alt="Paket bundle perlengkapan kuliah" loading="lazy"
                        class="h-36 w-full shrink-0 rounded-xl object-cover sm:h-40 sm:w-52">
                </div>

                <div class="flex flex-col justify-center rounded-2xl bg-[#087F83] p-6 text-white sm:p-7 lg:col-span-4">
                    <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#C2FBF8]">Talenta Kampus</p>
                    <h3 class="mt-1.5 font-heading text-2xl font-bold leading-tight text-white sm:text-2xl">
                        Layanan &amp; Jasa Mahasiswa
                    </h3>
                    <p class="mt-2 text-xs leading-relaxed text-[#DCF2F0] sm:text-[13px]">
                        Desain, fotografi, cetak laporan, hingga bantuan teknis dari teman satu kampus.
                    </p>
                    <a href="{{ route('marketplace.index', ['type' => 'service']) }}"
                        class="mt-5 inline-flex w-fit items-center gap-1.5 rounded-full bg-white px-5 py-2.5 text-xs font-bold text-[#043F42] transition hover:bg-[#E8F8F6]">
                        Jelajahi Jasa &rarr;
                    </a>
                </div>
            </div>
        </section>
    @endunless

    {{-- ================================================================ --}}
    {{-- 4. KATALOG TERBARU & TOOLBAR FILTER (100% Custom Dropdown) --}}
    {{-- ================================================================ --}}
    <div id="katalog"
        class="mx-auto max-w-7xl px-4 pb-8 sm:px-6 lg:px-8 {{ $hasActiveFilter ? 'pt-8 sm:pt-10' : 'pt-14' }}">

        <section class="mb-7">
            {{-- Toolbar Header (z-30 agar dropdown Urutkan selalu di atas panel filter & kartu produk) --}}
            <div
                class="relative z-30 flex flex-col gap-4 border-b border-[#E7EFEF] pb-5 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <h2 class="font-heading text-xl font-extrabold tracking-tight text-[#182B30] sm:text-2xl">
                        {{ $sectionTitle }}
                    </h2>
                    <p class="mt-0.5 text-xs text-[#64787C] sm:text-sm">
                        Menampilkan <strong class="font-bold tabular-nums text-[#182B30]">{{ $products->total() }}</strong>
                        listing tersedia di kampus.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    {{-- Segmented Type Tabs (aman di layar sempit) --}}
                    <div
                        class="gx-no-scrollbar inline-flex max-w-full items-center overflow-x-auto rounded-xl bg-[#F3F7F7] p-1">
                        @foreach (['' => 'Semua', 'goods' => 'Barang', 'service' => 'Jasa', 'bundle' => 'Bundle'] as $tKey => $tLabel)
                            @php
                                $isTabActive = $currentType === $tKey;
                                $tabUrl = route(
                                    'marketplace.index',
                                    array_filter(
                                        array_merge(
                                            request()->except(['page', 'type']),
                                            $tKey !== '' ? ['type' => $tKey] : [],
                                        ),
                                    ),
                                );
                            @endphp
                            <a href="{{ $tabUrl }}"
                                class="shrink-0 rounded-lg px-3.5 py-1.5 text-xs font-semibold transition {{ $isTabActive ? 'bg-white text-[#043F42] shadow-sm' : 'text-[#5C7074] hover:text-[#043F42]' }}">
                                {{ $tLabel }}
                            </a>
                        @endforeach
                    </div>

                    {{-- Quick Sort (Custom Dropdown, auto-submit URL bersih) --}}
                    <form action="{{ route('marketplace.index') }}" method="GET" data-gx-clean-form
                        class="relative shrink-0">
                        @foreach (request()->except(['sort', 'page']) as $qKey => $qVal)
                            @if (filled($qVal) && !is_array($qVal))
                                <input type="hidden" name="{{ $qKey }}" value="{{ $qVal }}">
                            @endif
                        @endforeach

                        <div class="relative" data-gx-select data-auto-submit="true" data-always-active="true">
                            <input type="hidden" name="sort" value="{{ $currentSort }}" data-gx-select-input>

                            <button type="button" aria-label="Urutkan listing" aria-expanded="false" aria-haspopup="listbox"
                                aria-controls="gx-sort-listbox" data-gx-select-trigger
                                class="flex h-9 min-w-[128px] cursor-pointer items-center justify-between gap-2.5 rounded-xl border border-[#DCE6E6] bg-white pl-3.5 pr-3 text-xs font-semibold text-[#182B30] outline-none transition hover:border-[#B5CACA] focus-visible:border-[#087F83] focus-visible:ring-2 focus-visible:ring-[#087F83]/15">
                                <span data-gx-select-label class="truncate">{{ $currentSortLabel }}</span>
                                <svg data-gx-select-chevron
                                    class="h-3.5 w-3.5 shrink-0 text-[#64787C] transition-transform duration-150"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </button>

                            <div data-gx-select-panel
                                class="gx-dd-panel absolute left-0 top-full z-50 mt-1.5 hidden min-w-[156px] overflow-hidden rounded-xl border border-[#DCE5E5] bg-white p-1.5 shadow-xl shadow-[#043F42]/[0.12]">
                                <div id="gx-sort-listbox" role="listbox" aria-label="Pilihan urutan">
                                    @foreach ($sortLabels as $sKey => $sLabel)
                                        @php $isSortSelected = $currentSort === $sKey; @endphp
                                        <button type="button" role="option"
                                            aria-selected="{{ $isSortSelected ? 'true' : 'false' }}" data-gx-select-option
                                            data-value="{{ $sKey }}" data-label="{{ $sLabel }}"
                                            class="flex w-full cursor-pointer items-center justify-between gap-2 rounded-lg px-3 py-2 text-left text-xs transition {{ $isSortSelected ? 'bg-[#E8F8F6] font-bold text-[#087F83]' : 'font-medium text-[#344A4F] hover:bg-[#F4F7F7] hover:text-[#043F42]' }}">
                                            <span>{{ $sLabel }}</span>
                                            <svg data-gx-select-check
                                                class="{{ $isSortSelected ? 'block' : 'hidden' }} h-3.5 w-3.5 shrink-0 text-[#087F83]"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6">
                                                <path d="M20 6 9 17l-5-5" />
                                            </svg>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </form>

                    {{-- Advanced Filter Toggle --}}
                    <button type="button" id="gx-filter-toggle"
                        aria-expanded="{{ $advancedFilterCount > 0 ? 'true' : 'false' }}" aria-controls="gx-filter-panel"
                        class="inline-flex h-9 cursor-pointer items-center gap-2 rounded-xl border px-3.5 text-xs font-semibold outline-none transition focus-visible:ring-2 focus-visible:ring-[#087F83]/15 {{ $advancedFilterCount > 0 ? 'border-[#087F83] bg-[#E8F8F6] text-[#087F83]' : 'border-[#DCE6E6] bg-white text-[#182B30] hover:border-[#087F83] hover:text-[#087F83]' }}">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <line x1="4" x2="20" y1="6" y2="6" />
                            <line x1="7" x2="17" y1="12" y2="12" />
                            <line x1="10" x2="14" y1="18" y2="18" />
                        </svg>
                        <span>Filter</span>
                        @if ($advancedFilterCount > 0)
                            <span
                                class="flex h-4 min-w-[16px] items-center justify-center rounded-full bg-[#087F83] px-1 text-[10px] font-bold leading-none tabular-nums text-white">
                                {{ $advancedFilterCount }}
                            </span>
                        @endif
                    </button>
                </div>
            </div>

            {{-- Collapsible Filter Panel (z-20 agar dropdown selalu di atas grid produk) --}}
            <div id="gx-filter-panel"
                class="gx-filter-panel {{ $advancedFilterCount > 0 ? '' : 'hidden' }} relative z-20 mt-4 rounded-2xl border border-[#E2EAEA] bg-[#F8FAFA] p-4 sm:p-5">
                <form id="gx-filter-form" action="{{ route('marketplace.index') }}" method="GET" data-gx-clean-form
                    class="space-y-4">
                    @if (filled(request('search')))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif
                    @if (filled(request('type')))
                        <input type="hidden" name="type" value="{{ request('type') }}">
                    @endif
                    @if (filled($currentSort) && $currentSort !== 'latest')
                        <input type="hidden" name="sort" value="{{ $currentSort }}">
                    @endif

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

                        {{-- Kategori (Custom Searchable Dropdown) --}}
                        <div class="relative" data-gx-select>
                            <label for="f-category-trigger"
                                class="mb-1.5 block text-[11px] font-bold uppercase tracking-[0.08em] text-[#5C7074]">
                                Kategori
                            </label>
                            <input type="hidden" name="category" value="{{ request('category') }}" data-gx-select-input>

                            <button type="button" id="f-category-trigger" aria-expanded="false" aria-haspopup="listbox"
                                aria-controls="gx-category-listbox" data-gx-select-trigger
                                class="flex h-10 w-full cursor-pointer items-center justify-between gap-2 rounded-xl border bg-white px-3.5 text-left text-[13px] outline-none transition hover:border-[#B5CACA] focus-visible:border-[#087F83] focus-visible:ring-2 focus-visible:ring-[#087F83]/15 {{ $selectedCategory ? 'border-[#087F83]/60 font-semibold text-[#043F42]' : 'border-[#D8E3E3] font-medium text-[#182B30]' }}">
                                <span data-gx-select-label class="truncate">
                                    {{ $selectedCategory?->name ?? 'Semua Kategori' }}
                                </span>
                                <svg data-gx-select-chevron
                                    class="h-4 w-4 shrink-0 text-[#64787C] transition-transform duration-150"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </button>

                            <div data-gx-select-panel
                                class="gx-dd-panel absolute left-0 right-0 top-full z-50 mt-1.5 hidden overflow-hidden rounded-xl border border-[#DCE5E5] bg-white shadow-xl shadow-[#043F42]/[0.12]">
                                @if ($categories->count() > 5)
                                    <div class="border-b border-[#EEF2F2] p-2">
                                        <div class="relative flex items-center">
                                            <svg class="pointer-events-none absolute left-2.5 h-3.5 w-3.5 text-[#839599]"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <circle cx="11" cy="11" r="8" />
                                                <path d="m21 21-4.3-4.3" />
                                            </svg>
                                            <input type="text" data-gx-select-search placeholder="Cari kategori..."
                                                aria-label="Cari kategori" autocomplete="off"
                                                class="h-8 w-full rounded-lg border border-[#E2EAEA] bg-[#F6F9F9] pl-8 pr-2.5 text-xs text-[#182B30] outline-none transition placeholder:text-[#839599] focus:border-[#087F83] focus:bg-white">
                                        </div>
                                    </div>
                                @endif

                                <div id="gx-category-listbox" role="listbox" aria-label="Daftar kategori"
                                    class="gx-scroll max-h-60 overflow-y-auto p-1.5">
                                    @php $isAllCat = !filled(request('category')); @endphp
                                    <button type="button" role="option" aria-selected="{{ $isAllCat ? 'true' : 'false' }}"
                                        data-gx-select-option data-value="" data-label="Semua Kategori"
                                        class="flex w-full cursor-pointer items-center justify-between gap-2 rounded-lg px-3 py-2 text-left text-xs transition {{ $isAllCat ? 'bg-[#E8F8F6] font-bold text-[#087F83]' : 'font-medium text-[#344A4F] hover:bg-[#F4F7F7] hover:text-[#043F42]' }}">
                                        <span>Semua Kategori</span>
                                        <svg data-gx-select-check
                                            class="{{ $isAllCat ? 'block' : 'hidden' }} h-3.5 w-3.5 shrink-0 text-[#087F83]"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6">
                                            <path d="M20 6 9 17l-5-5" />
                                        </svg>
                                    </button>

                                    @foreach ($categories as $category)
                                        @php
                                            $isCatSelected = (string) request('category') === (string) $category->id;
                                            $catCount = (int) ($category->products_count ?? 0);
                                        @endphp
                                        <button type="button" role="option"
                                            aria-selected="{{ $isCatSelected ? 'true' : 'false' }}" data-gx-select-option
                                            data-value="{{ $category->id }}" data-label="{{ $category->name }}"
                                            class="flex w-full cursor-pointer items-center justify-between gap-2 rounded-lg px-3 py-2 text-left text-xs transition {{ $isCatSelected ? 'bg-[#E8F8F6] font-bold text-[#087F83]' : 'font-medium text-[#344A4F] hover:bg-[#F4F7F7] hover:text-[#043F42]' }}">
                                            <span class="truncate">{{ $category->name }}</span>
                                            <span class="flex shrink-0 items-center gap-1.5">
                                                @if ($catCount > 0)
                                                    <span
                                                        class="text-[10.5px] font-medium tabular-nums {{ $isCatSelected ? 'text-[#087F83]/80' : 'text-[#8FA0A4]' }}">{{ $catCount }}</span>
                                                @endif
                                                <svg data-gx-select-check
                                                    class="{{ $isCatSelected ? 'block' : 'hidden' }} h-3.5 w-3.5 shrink-0 text-[#087F83]"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6">
                                                    <path d="M20 6 9 17l-5-5" />
                                                </svg>
                                            </span>
                                        </button>
                                    @endforeach

                                    <p data-gx-select-empty class="hidden px-3 py-4 text-center text-xs text-[#839599]">
                                        Kategori tidak ditemukan.
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Kondisi (Custom Dropdown) --}}
                        <div class="relative" data-gx-select>
                            <label for="f-condition-trigger"
                                class="mb-1.5 block text-[11px] font-bold uppercase tracking-[0.08em] text-[#5C7074]">
                                Kondisi
                            </label>
                            <input type="hidden" name="condition" value="{{ $currentCondition }}" data-gx-select-input>

                            <button type="button" id="f-condition-trigger" aria-expanded="false" aria-haspopup="listbox"
                                aria-controls="gx-condition-listbox" data-gx-select-trigger
                                class="flex h-10 w-full cursor-pointer items-center justify-between gap-2 rounded-xl border bg-white px-3.5 text-left text-[13px] outline-none transition hover:border-[#B5CACA] focus-visible:border-[#087F83] focus-visible:ring-2 focus-visible:ring-[#087F83]/15 {{ $currentCondition !== '' ? 'border-[#087F83]/60 font-semibold text-[#043F42]' : 'border-[#D8E3E3] font-medium text-[#182B30]' }}">
                                <span data-gx-select-label class="truncate">
                                    {{ $conditionLabels[$currentCondition] ?? 'Semua Kondisi' }}
                                </span>
                                <svg data-gx-select-chevron
                                    class="h-4 w-4 shrink-0 text-[#64787C] transition-transform duration-150"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </button>

                            <div data-gx-select-panel
                                class="gx-dd-panel absolute left-0 right-0 top-full z-50 mt-1.5 hidden overflow-hidden rounded-xl border border-[#DCE5E5] bg-white p-1.5 shadow-xl shadow-[#043F42]/[0.12]">
                                <div id="gx-condition-listbox" role="listbox" aria-label="Daftar kondisi">
                                    @php $isAllCond = $currentCondition === ''; @endphp
                                    <button type="button" role="option" aria-selected="{{ $isAllCond ? 'true' : 'false' }}"
                                        data-gx-select-option data-value="" data-label="Semua Kondisi"
                                        class="flex w-full cursor-pointer items-center justify-between gap-2 rounded-lg px-3 py-2 text-left text-xs transition {{ $isAllCond ? 'bg-[#E8F8F6] font-bold text-[#087F83]' : 'font-medium text-[#344A4F] hover:bg-[#F4F7F7] hover:text-[#043F42]' }}">
                                        <span>Semua Kondisi</span>
                                        <svg data-gx-select-check
                                            class="{{ $isAllCond ? 'block' : 'hidden' }} h-3.5 w-3.5 shrink-0 text-[#087F83]"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6">
                                            <path d="M20 6 9 17l-5-5" />
                                        </svg>
                                    </button>

                                    @foreach ($conditionLabels as $cKey => $cLabel)
                                        @php $isCondSelected = $currentCondition === $cKey; @endphp
                                        <button type="button" role="option"
                                            aria-selected="{{ $isCondSelected ? 'true' : 'false' }}" data-gx-select-option
                                            data-value="{{ $cKey }}" data-label="{{ $cLabel }}"
                                            class="flex w-full cursor-pointer items-center justify-between gap-2 rounded-lg px-3 py-2 text-left text-xs transition {{ $isCondSelected ? 'bg-[#E8F8F6] font-bold text-[#087F83]' : 'font-medium text-[#344A4F] hover:bg-[#F4F7F7] hover:text-[#043F42]' }}">
                                            <span>{{ $cLabel }}</span>
                                            <svg data-gx-select-check
                                                class="{{ $isCondSelected ? 'block' : 'hidden' }} h-3.5 w-3.5 shrink-0 text-[#087F83]"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6">
                                                <path d="M20 6 9 17l-5-5" />
                                            </svg>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        {{-- Program Studi (Custom Searchable Dropdown) --}}
                        <div class="relative" data-gx-select>
                            <label for="f-prodi-trigger"
                                class="mb-1.5 block text-[11px] font-bold uppercase tracking-[0.08em] text-[#5C7074]">
                                Program Studi
                            </label>
                            <input type="hidden" name="study_program" value="{{ request('study_program') }}"
                                data-gx-select-input>

                            <button type="button" id="f-prodi-trigger" aria-expanded="false" aria-haspopup="listbox"
                                aria-controls="gx-prodi-listbox" data-gx-select-trigger
                                class="flex h-10 w-full cursor-pointer items-center justify-between gap-2 rounded-xl border bg-white px-3.5 text-left text-[13px] outline-none transition hover:border-[#B5CACA] focus-visible:border-[#087F83] focus-visible:ring-2 focus-visible:ring-[#087F83]/15 {{ $selectedProgram ? 'border-[#087F83]/60 font-semibold text-[#043F42]' : 'border-[#D8E3E3] font-medium text-[#182B30]' }}">
                                <span data-gx-select-label class="truncate">
                                    {{ $selectedProgram?->name ?? 'Semua Prodi' }}
                                </span>
                                <svg data-gx-select-chevron
                                    class="h-4 w-4 shrink-0 text-[#64787C] transition-transform duration-150"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </button>

                            <div data-gx-select-panel
                                class="gx-dd-panel absolute left-0 right-0 top-full z-50 mt-1.5 hidden overflow-hidden rounded-xl border border-[#DCE5E5] bg-white shadow-xl shadow-[#043F42]/[0.12]">
                                @if ($studyPrograms->count() > 5)
                                    <div class="border-b border-[#EEF2F2] p-2">
                                        <div class="relative flex items-center">
                                            <svg class="pointer-events-none absolute left-2.5 h-3.5 w-3.5 text-[#839599]"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <circle cx="11" cy="11" r="8" />
                                                <path d="m21 21-4.3-4.3" />
                                            </svg>
                                            <input type="text" data-gx-select-search placeholder="Cari prodi..."
                                                aria-label="Cari program studi" autocomplete="off"
                                                class="h-8 w-full rounded-lg border border-[#E2EAEA] bg-[#F6F9F9] pl-8 pr-2.5 text-xs text-[#182B30] outline-none transition placeholder:text-[#839599] focus:border-[#087F83] focus:bg-white">
                                        </div>
                                    </div>
                                @endif

                                <div id="gx-prodi-listbox" role="listbox" aria-label="Daftar program studi"
                                    class="gx-scroll max-h-56 overflow-y-auto p-1.5">
                                    @php $isAllProdi = !filled(request('study_program')); @endphp
                                    <button type="button" role="option" aria-selected="{{ $isAllProdi ? 'true' : 'false' }}"
                                        data-gx-select-option data-value="" data-label="Semua Prodi"
                                        class="flex w-full cursor-pointer items-center justify-between gap-2 rounded-lg px-3 py-2 text-left text-xs transition {{ $isAllProdi ? 'bg-[#E8F8F6] font-bold text-[#087F83]' : 'font-medium text-[#344A4F] hover:bg-[#F4F7F7] hover:text-[#043F42]' }}">
                                        <span>Semua Prodi</span>
                                        <svg data-gx-select-check
                                            class="{{ $isAllProdi ? 'block' : 'hidden' }} h-3.5 w-3.5 shrink-0 text-[#087F83]"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6">
                                            <path d="M20 6 9 17l-5-5" />
                                        </svg>
                                    </button>

                                    @foreach ($studyPrograms as $program)
                                        @php $isProdiSelected = (string) request('study_program') === (string) $program->id; @endphp
                                        <button type="button" role="option"
                                            aria-selected="{{ $isProdiSelected ? 'true' : 'false' }}" data-gx-select-option
                                            data-value="{{ $program->id }}" data-label="{{ $program->name }}"
                                            class="flex w-full cursor-pointer items-center justify-between gap-2 rounded-lg px-3 py-2 text-left text-xs transition {{ $isProdiSelected ? 'bg-[#E8F8F6] font-bold text-[#087F83]' : 'font-medium text-[#344A4F] hover:bg-[#F4F7F7] hover:text-[#043F42]' }}">
                                            <span class="truncate">{{ $program->name }}</span>
                                            <svg data-gx-select-check
                                                class="{{ $isProdiSelected ? 'block' : 'hidden' }} h-3.5 w-3.5 shrink-0 text-[#087F83]"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6">
                                                <path d="M20 6 9 17l-5-5" />
                                            </svg>
                                        </button>
                                    @endforeach

                                    <p data-gx-select-empty class="hidden px-3 py-4 text-center text-xs text-[#839599]">
                                        Program studi tidak ditemukan.
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Rentang Harga --}}
                        <div>
                            <label for="f-min-price"
                                class="mb-1.5 block text-[11px] font-bold uppercase tracking-[0.08em] text-[#5C7074]">
                                Rentang Harga
                            </label>
                            <div class="grid grid-cols-2 gap-2">
                                <div class="relative">
                                    <span
                                        class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[11px] font-semibold text-[#839599]">Rp</span>
                                    <input type="number" id="f-min-price" name="min_price" min="0" inputmode="numeric"
                                        value="{{ request('min_price') }}" placeholder="Min" aria-label="Harga minimum"
                                        class="gx-no-spin h-10 w-full rounded-xl border bg-white pl-8 pr-2.5 text-[13px] font-medium text-[#182B30] outline-none transition placeholder:text-[#9AA9AC] hover:border-[#B5CACA] focus:border-[#087F83] focus:ring-2 focus:ring-[#087F83]/15 {{ filled(request('min_price')) ? 'border-[#087F83]/60' : 'border-[#D8E3E3]' }}">
                                </div>
                                <div class="relative">
                                    <span
                                        class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[11px] font-semibold text-[#839599]">Rp</span>
                                    <input type="number" id="f-max-price" name="max_price" min="0" inputmode="numeric"
                                        value="{{ request('max_price') }}" placeholder="Maks" aria-label="Harga maksimum"
                                        class="gx-no-spin h-10 w-full rounded-xl border bg-white pl-8 pr-2.5 text-[13px] font-medium text-[#182B30] outline-none transition placeholder:text-[#9AA9AC] hover:border-[#B5CACA] focus:border-[#087F83] focus:ring-2 focus:ring-[#087F83]/15 {{ filled(request('max_price')) ? 'border-[#087F83]/60' : 'border-[#D8E3E3]' }}">
                                </div>
                            </div>
                            <p id="gx-price-error" role="alert"
                                class="mt-1.5 hidden text-[11px] font-medium text-[#B83B3B]">
                                Harga minimum tidak boleh lebih besar dari harga maksimum.
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#E6EDED] pt-4">
                        <a href="{{ route('marketplace.index') }}"
                            class="text-xs font-semibold text-[#64787C] transition hover:text-[#B83B3B]">
                            Reset Semua Filter
                        </a>
                        <button type="submit"
                            class="inline-flex h-9 cursor-pointer items-center rounded-xl bg-[#043F42] px-5 text-xs font-bold text-white outline-none transition hover:bg-[#087F83] focus-visible:ring-2 focus-visible:ring-[#087F83]/30">
                            Terapkan Filter
                        </button>
                    </div>
                </form>
            </div>

            {{-- Active Filter Chips --}}
            @if ($hasActiveFilter)
                <div class="mt-3.5 flex flex-wrap items-center gap-2">
                    @if (filled(request('search')))
                        <a href="{{ $removeFilterUrl(['search']) }}"
                            class="inline-flex items-center gap-1.5 rounded-full border border-[#C6EAE4] bg-[#E8F8F6] px-3 py-1 text-[11px] font-semibold text-[#087F83] transition hover:bg-[#D7F2EE]">
                            <span>Cari: {{ request('search') }}</span>
                            <span aria-hidden="true">&times;</span>
                        </a>
                    @endif
                    @if ($selectedCategory)
                        <a href="{{ $removeFilterUrl(['category']) }}"
                            class="inline-flex items-center gap-1.5 rounded-full border border-[#C6EAE4] bg-[#E8F8F6] px-3 py-1 text-[11px] font-semibold text-[#087F83] transition hover:bg-[#D7F2EE]">
                            <span>{{ $selectedCategory->name }}</span>
                            <span aria-hidden="true">&times;</span>
                        </a>
                    @endif
                    @if (filled(request('type')) && isset($typeLabels[request('type')]))
                        <a href="{{ $removeFilterUrl(['type']) }}"
                            class="inline-flex items-center gap-1.5 rounded-full border border-[#C6EAE4] bg-[#E8F8F6] px-3 py-1 text-[11px] font-semibold text-[#087F83] transition hover:bg-[#D7F2EE]">
                            <span>{{ $typeLabels[request('type')] }}</span>
                            <span aria-hidden="true">&times;</span>
                        </a>
                    @endif
                    @if (filled(request('condition')) && isset($conditionLabels[request('condition')]))
                        <a href="{{ $removeFilterUrl(['condition']) }}"
                            class="inline-flex items-center gap-1.5 rounded-full border border-[#C6EAE4] bg-[#E8F8F6] px-3 py-1 text-[11px] font-semibold text-[#087F83] transition hover:bg-[#D7F2EE]">
                            <span>Kondisi: {{ $conditionLabels[request('condition')] }}</span>
                            <span aria-hidden="true">&times;</span>
                        </a>
                    @endif
                    @if ($selectedProgram)
                        <a href="{{ $removeFilterUrl(['study_program']) }}"
                            class="inline-flex items-center gap-1.5 rounded-full border border-[#C6EAE4] bg-[#E8F8F6] px-3 py-1 text-[11px] font-semibold text-[#087F83] transition hover:bg-[#D7F2EE]">
                            <span>Prodi: {{ $selectedProgram->name }}</span>
                            <span aria-hidden="true">&times;</span>
                        </a>
                    @endif
                    @if (filled(request('min_price')) || filled(request('max_price')))
                        <a href="{{ $removeFilterUrl(['min_price', 'max_price']) }}"
                            class="inline-flex items-center gap-1.5 rounded-full border border-[#C6EAE4] bg-[#E8F8F6] px-3 py-1 text-[11px] font-semibold text-[#087F83] transition hover:bg-[#D7F2EE]">
                            <span>
                                Harga:
                                {{ filled(request('min_price')) ? 'Rp' . number_format((float) request('min_price'), 0, ',', '.') : '0' }}
                                &ndash;
                                {{ filled(request('max_price')) ? 'Rp' . number_format((float) request('max_price'), 0, ',', '.') : 'Maks' }}
                            </span>
                            <span aria-hidden="true">&times;</span>
                        </a>
                    @endif

                    <a href="{{ route('marketplace.index') }}"
                        class="text-[11px] font-semibold text-[#64787C] underline-offset-2 hover:text-[#B83B3B] hover:underline">
                        Hapus semua
                    </a>
                </div>
            @endif
        </section>

        {{-- ================================================================ --}}
        {{-- 5. PRODUCT GRID --}}
        {{-- ================================================================ --}}
        @if ($products->isEmpty())
            <div class="rounded-2xl border border-dashed border-[#CFDADA] bg-[#F9FBFB] px-6 py-16 text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-[#E8F8F6] text-[#087F83]">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                </div>
                <h3 class="mt-4 font-heading text-lg font-bold text-[#182B30]">
                    Belum ada produk yang cocok
                </h3>
                <p class="mx-auto mt-1.5 max-w-md text-sm text-[#64787C]">
                    Coba ubah kata kunci atau reset filter yang sedang aktif. Kamu juga bisa jadi mahasiswa pertama yang
                    menawarkan barang di kategori ini.
                </p>
                <div class="mt-6 flex flex-wrap justify-center gap-2.5">
                    @if ($hasActiveFilter)
                        <a href="{{ route('marketplace.index') }}"
                            class="inline-flex h-10 items-center rounded-xl border border-[#D4E0E0] bg-white px-5 text-sm font-semibold text-[#182B30] transition hover:border-[#087F83] hover:text-[#087F83]">
                            Lihat Semua Produk
                        </a>
                    @endif
                    @auth
                        <a href="{{ auth()->user()->store ? route('account.products.create') : route('account.store.create') }}"
                            class="inline-flex h-10 items-center rounded-xl bg-[#043F42] px-5 text-sm font-semibold text-white transition hover:bg-[#087F83]">
                            Mulai Jual Barang
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                            class="inline-flex h-10 items-center rounded-xl bg-[#043F42] px-5 text-sm font-semibold text-white transition hover:bg-[#087F83]">
                            Daftar &amp; Mulai Jualan
                        </a>
                    @endauth
                </div>
            </div>
        @else
            <div class="grid grid-cols-2 gap-3.5 sm:gap-4 md:grid-cols-3 lg:grid-cols-4">
                @foreach ($products as $product)
                    @php
                        $primaryImg = $product->images->firstWhere('is_primary', true) ?? $product->images->first();
                        $availableStock = $product->available_stock;
                        $isService = $product->type === 'service';
                        $isOutOfStock = !$isService && ($availableStock === null || $availableStock <= 0);
                        $isLowStock = !$isService && !$isOutOfStock && $availableStock <= 3;
                        $ratingAvg = (float) ($product->product_reviews_avg_rating ?? 0);
                        $ratingCount = (int) ($product->product_reviews_count ?? 0);
                        $sellerVerified = $product->store?->user?->studentVerification?->status === 'approved';
                        $isFav = in_array($product->id, $favoriteProductIds ?? [], true);
                    @endphp

                    <article
                        class="group flex h-full flex-col overflow-hidden rounded-2xl border border-[#E7EFEF] bg-white p-2.5 transition duration-200 hover:-translate-y-0.5 hover:border-[#BFD9D7] hover:shadow-lg hover:shadow-[#043F42]/[0.06] sm:p-3">

                        {{-- Thumbnail Stage --}}
                        <div class="relative aspect-[4/3] overflow-hidden rounded-xl bg-[#F4F7F7]">
                            <a href="{{ route('marketplace.show', $product->slug) }}" tabindex="-1" aria-hidden="true"
                                class="block h-full w-full">
                                @if ($primaryImg)
                                    <img src="{{ asset('storage/' . $primaryImg->image_path) }}" alt="{{ $product->name }}"
                                        loading="lazy"
                                        class="h-full w-full object-cover transition duration-300 group-hover:scale-105 {{ $isOutOfStock ? 'opacity-60 grayscale-[35%]' : '' }}">
                                @else
                                    <div class="flex h-full w-full flex-col items-center justify-center text-[#839599]">
                                        <svg class="h-8 w-8 opacity-60" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.6">
                                            <rect width="18" height="18" x="3" y="3" rx="2" />
                                            <circle cx="9" cy="9" r="2" />
                                            <path d="m21 15-3.09-3.09a2 2 0 0 0-2.82 0L6 21" />
                                        </svg>
                                        <span class="mt-1 text-[11px] font-medium">Tanpa foto</span>
                                    </div>
                                @endif
                            </a>

                            {{-- Badges --}}
                            <div class="pointer-events-none absolute left-2 top-2 flex flex-wrap gap-1">
                                <span
                                    class="rounded-md bg-white/95 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-[#087F83] shadow-sm">
                                    {{ $typeLabels[$product->type] ?? ucfirst($product->type) }}
                                </span>
                                @if ($isOutOfStock)
                                    <span class="rounded-md bg-[#182B30]/85 px-2 py-0.5 text-[10px] font-bold uppercase text-white">
                                        Habis
                                    </span>
                                @elseif ($isLowStock)
                                    <span class="rounded-md bg-[#FEF3DC] px-2 py-0.5 text-[10px] font-bold text-[#9A6513]">
                                        Sisa {{ $availableStock }}
                                    </span>
                                @endif
                            </div>

                            {{-- Wishlist --}}
                            @auth
                                <form action="{{ route('account.wishlist.toggle', $product) }}" method="POST"
                                    class="absolute right-2 top-2">
                                    @csrf
                                    <button type="submit" title="{{ $isFav ? 'Hapus dari Wishlist' : 'Simpan ke Wishlist' }}"
                                        aria-label="{{ $isFav ? 'Hapus ' . $product->name . ' dari wishlist' : 'Simpan ' . $product->name . ' ke wishlist' }}"
                                        class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full bg-white/95 shadow-sm transition hover:bg-white {{ $isFav ? 'text-[#DC5555]' : 'text-[#6A8085] hover:text-[#DC5555]' }}">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="{{ $isFav ? 'currentColor' : 'none' }}"
                                            stroke="currentColor" stroke-width="2">
                                            <path
                                                d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                                        </svg>
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" title="Masuk untuk simpan ke wishlist"
                                    aria-label="Masuk untuk menyimpan {{ $product->name }} ke wishlist"
                                    class="absolute right-2 top-2 flex h-8 w-8 items-center justify-center rounded-full bg-white/95 text-[#6A8085] shadow-sm transition hover:bg-white hover:text-[#DC5555]">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path
                                            d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                                    </svg>
                                </a>
                            @endauth
                        </div>

                        {{-- Card Info --}}
                        <a href="{{ route('marketplace.show', $product->slug) }}" class="mt-3 flex flex-1 flex-col px-1">
                            <div class="flex items-center justify-between gap-2 text-[11px] text-[#7A8F93]">
                                <span class="truncate">{{ $product->category?->name ?? 'Umum' }}</span>
                                @if ($product->type === 'goods' && $product->condition)
                                    <span class="shrink-0 font-semibold text-[#4E656A]">
                                        {{ $conditionLabels[$product->condition] ?? $product->condition }}
                                    </span>
                                @endif
                            </div>

                            <h3
                                class="mt-1 line-clamp-2 text-[13.5px] font-bold leading-snug text-[#182B30] transition group-hover:text-[#087F83]">
                                {{ $product->name }}
                            </h3>

                            {{-- Rating Row --}}
                            <div class="mt-1.5 flex items-center gap-1 text-[11px]">
                                @if ($ratingCount > 0)
                                    <svg class="h-3.5 w-3.5 text-[#E9A23B]" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 2 15 9l7.5.6-5.7 5 1.7 7.4L12 18l-6.5 4 1.7-7.4-5.7-5L9 9l3-7Z" />
                                    </svg>
                                    <span class="font-bold text-[#182B30]">{{ number_format($ratingAvg, 1) }}</span>
                                    <span class="text-[#899B9E]">({{ $ratingCount }})</span>
                                @else
                                    <span class="text-[#899B9E]">Listing baru</span>
                                @endif
                            </div>

                            <p class="mt-2 font-heading text-base font-extrabold tabular-nums text-[#043F42] sm:text-lg">
                                Rp{{ number_format((float) $product->price, 0, ',', '.') }}
                            </p>

                            <p class="mt-1 inline-flex min-w-0 items-center gap-1 text-[11px] text-[#64787C]">
                                @if ($sellerVerified)
                                    <svg class="h-3.5 w-3.5 shrink-0 text-[#08BDB5]" viewBox="0 0 24 24" fill="currentColor"
                                        aria-label="Mahasiswa Terverifikasi">
                                        <path
                                            d="M12 2 4 5v6.09c0 5.05 3.41 9.76 8 10.91 4.59-1.15 8-5.86 8-10.91V5l-8-3Zm-1.1 14.3-3.5-3.5 1.4-1.4 2.1 2.1 4.7-4.7 1.4 1.4-6.1 6.1Z" />
                                    </svg>
                                @endif
                                <span class="truncate">{{ $product->store?->store_name ?? 'Toko Mahasiswa' }}</span>
                            </p>
                        </a>

                        {{-- Bottom Full-Width Button --}}
                        <a href="{{ route('marketplace.show', $product->slug) }}"
                            class="mt-3.5 inline-flex h-9 w-full items-center justify-center rounded-xl text-xs font-bold transition {{ $isOutOfStock ? 'bg-[#EDF1F1] text-[#7A8F93] hover:bg-[#E2E8E8]' : 'bg-[#043F42] text-white hover:bg-[#087F83]' }}">
                            {{ $isOutOfStock ? 'Stok Habis' : 'Lihat Detail' }}
                        </a>
                    </article>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $products->links() }}
            </div>
        @endif

        {{-- ================================================================ --}}
        {{-- 6. ALUR TRANSAKSI AMAN --}}
        {{-- ================================================================ --}}
        @unless ($hasActiveFilter)
            <section class="gx-reveal mt-16 rounded-2xl border border-[#E7EFEF] bg-[#F6F9F9] p-6 sm:p-8 lg:p-10">
                <div class="max-w-2xl">
                    <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#087F83]">Alur Transaksi Aman</p>
                    <h2 class="mt-1.5 font-heading text-2xl font-extrabold tracking-tight text-[#182B30]">
                        Jual beli tanpa ragu di lingkungan kampus
                    </h2>
                </div>

                <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-3">
                    <div class="rounded-xl border border-[#E7EFEF] bg-white p-5">
                        <span
                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-[#E8F8F6] font-heading text-xs font-extrabold text-[#087F83]">01</span>
                        <h3 class="mt-3 font-heading text-base font-bold text-[#182B30]">Cari &amp; Cek Identitas</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-[#62767B]">
                            Telusuri katalog tanpa perlu login. Penjual dengan lencana perisai telah terverifikasi email kampus
                            dan KTM oleh admin.
                        </p>
                    </div>
                    <div class="rounded-xl border border-[#E7EFEF] bg-white p-5">
                        <span
                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-[#E8F8F6] font-heading text-xs font-extrabold text-[#087F83]">02</span>
                        <h3 class="mt-3 font-heading text-base font-bold text-[#182B30]">Chat &amp; Jadwalkan COD</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-[#62767B]">
                            Masuk saat siap bertransaksi. Hubungi penjual, pilih titik temu ramai seperti Kantin atau
                            Perpustakaan di sela jadwal kuliah.
                        </p>
                    </div>
                    <div class="rounded-xl border border-[#E7EFEF] bg-white p-5">
                        <span
                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-[#E8F8F6] font-heading text-xs font-extrabold text-[#087F83]">03</span>
                        <h3 class="mt-3 font-heading text-base font-bold text-[#182B30]">Periksa, Bayar &amp; Ulas</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-[#62767B]">
                            Cek kondisi barang secara langsung saat meetup sebelum membayar. Setelah selesai, beri ulasan untuk
                            membantu mahasiswa lain.
                        </p>
                    </div>
                </div>
            </section>
        @endunless
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // Helper: submit GET form dengan query URL bersih (tanpa parameter kosong)
            function submitCleanForm(form) {
                if (!form) return;

                const url = new URL(form.getAttribute('action') || window.location.pathname, window.location
                    .origin);
                const formData = new FormData(form);
                const params = new URLSearchParams();

                for (const [key, rawValue] of formData.entries()) {
                    const value = String(rawValue).trim();
                    if (value !== '') {
                        params.append(key, value);
                    }
                }

                url.search = params.toString();
                window.location.assign(url.toString());
            }

            // Validasi rentang harga & bersihkan URL saat submit form
            const filterForm = document.getElementById('gx-filter-form');
            const minPriceInput = document.getElementById('f-min-price');
            const maxPriceInput = document.getElementById('f-max-price');
            const priceError = document.getElementById('gx-price-error');

            function clearPriceError() {
                priceError?.classList.add('hidden');
                minPriceInput?.classList.remove('border-[#B83B3B]');
                maxPriceInput?.classList.remove('border-[#B83B3B]');
            }

            minPriceInput?.addEventListener('input', clearPriceError);
            maxPriceInput?.addEventListener('input', clearPriceError);

            filterForm?.addEventListener('submit', function (e) {
                e.preventDefault();
                clearPriceError();

                const minRaw = minPriceInput?.value.trim() ?? '';
                const maxRaw = maxPriceInput?.value.trim() ?? '';

                if (minRaw !== '' && maxRaw !== '' && Number(minRaw) > Number(maxRaw)) {
                    priceError?.classList.remove('hidden');
                    minPriceInput?.classList.add('border-[#B83B3B]');
                    maxPriceInput?.classList.add('border-[#B83B3B]');
                    minPriceInput?.focus();
                    return;
                }

                submitCleanForm(filterForm);
            });

            // Scroll reveal
            const revealEls = document.querySelectorAll('.gx-reveal');
            if (!reduceMotion && 'IntersectionObserver' in window) {
                const io = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-in');
                            io.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.08
                });
                revealEls.forEach((el) => io.observe(el));
            } else {
                revealEls.forEach((el) => el.classList.add('is-in'));
            }

            // Count-up stats di Hero
            const counters = document.querySelectorAll('[data-count]');
            if (!reduceMotion && 'IntersectionObserver' in window) {
                const co = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (!entry.isIntersecting) return;
                        const el = entry.target;
                        const target = parseInt(el.dataset.count, 10);
                        co.unobserve(el);
                        if (isNaN(target) || target <= 0) return;
                        const start = performance.now();
                        const duration = 700;
                        const step = (now) => {
                            const p = Math.min((now - start) / duration, 1);
                            const eased = 1 - Math.pow(1 - p, 3);
                            el.textContent = p >= 1 ?
                                target.toLocaleString('id-ID') :
                                Math.round(target * eased).toLocaleString('id-ID');
                            if (p < 1) requestAnimationFrame(step);
                        };
                        requestAnimationFrame(step);
                    });
                }, {
                    threshold: 0.35
                });
                counters.forEach((el) => co.observe(el));
            }

            // Scroll arrow kategori
            const catTrack = document.getElementById('gx-cat-track');
            const catPrev = document.getElementById('gx-cat-prev');
            const catNext = document.getElementById('gx-cat-next');

            if (catTrack && catPrev && catNext) {
                const syncArrows = () => {
                    catPrev.disabled = catTrack.scrollLeft <= 4;
                    catNext.disabled = catTrack.scrollLeft + catTrack.clientWidth >= catTrack.scrollWidth - 4;
                };
                const scrollStep = () => Math.max(260, catTrack.clientWidth * 0.72);
                catPrev.addEventListener('click', () => catTrack.scrollBy({
                    left: -scrollStep(),
                    behavior: 'smooth'
                }));
                catNext.addEventListener('click', () => catTrack.scrollBy({
                    left: scrollStep(),
                    behavior: 'smooth'
                }));
                catTrack.addEventListener('scroll', syncArrows, {
                    passive: true
                });
                window.addEventListener('resize', syncArrows);
                syncArrows();
                setTimeout(syncArrows, 120);
            }

            // Toggle panel filter lanjutan
            const filterToggle = document.getElementById('gx-filter-toggle');
            const filterPanel = document.getElementById('gx-filter-panel');
            filterToggle?.addEventListener('click', function () {
                const willOpen = filterPanel.classList.contains('hidden');
                if (!willOpen) closeAllSelects();
                filterPanel.classList.toggle('hidden', !willOpen);
                filterToggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            });

            // Unified Custom Dropdown Controller (Urutkan, Kategori, Kondisi, Program Studi)
            const selectWrappers = Array.from(document.querySelectorAll('[data-gx-select]'));

            function getVisibleOptions(wrapper) {
                return Array.from(wrapper.querySelectorAll('[data-gx-select-option]'))
                    .filter((btn) => !btn.classList.contains('hidden'));
            }

            function clearActiveHighlight(wrapper) {
                wrapper.querySelectorAll('[data-gx-select-option]').forEach((opt) => {
                    opt.classList.remove('bg-[#F2F7F7]', 'ring-1', 'ring-inset', 'ring-[#087F83]/25');
                    delete opt.dataset.active;
                });
            }

            function setActiveOption(wrapper, targetBtn) {
                clearActiveHighlight(wrapper);
                if (!targetBtn) return;
                targetBtn.dataset.active = 'true';
                if (targetBtn.getAttribute('aria-selected') !== 'true') {
                    targetBtn.classList.add('bg-[#F2F7F7]');
                }
                targetBtn.classList.add('ring-1', 'ring-inset', 'ring-[#087F83]/25');
                targetBtn.scrollIntoView({
                    block: 'nearest'
                });
            }

            function moveActiveOption(wrapper, delta) {
                const visible = getVisibleOptions(wrapper);
                if (!visible.length) return;

                let idx = visible.findIndex((btn) => btn.dataset.active === 'true');
                if (idx === -1) {
                    idx = visible.findIndex((btn) => btn.getAttribute('aria-selected') === 'true');
                }

                if (idx === -1) {
                    idx = delta > 0 ? 0 : visible.length - 1;
                } else {
                    idx = (idx + delta + visible.length) % visible.length;
                }

                setActiveOption(wrapper, visible[idx]);
            }

            function adjustPanelAlignment(wrapper, panel) {
                if (!panel) return;
                panel.classList.remove('right-0');
                panel.classList.add('left-0');
                const rect = panel.getBoundingClientRect();
                if (rect.right > window.innerWidth - 12) {
                    panel.classList.remove('left-0');
                    panel.classList.add('right-0');
                }
            }

            function setSelectOpen(wrapper, open, focusTriggerOnClose = false) {
                const trigger = wrapper.querySelector('[data-gx-select-trigger]');
                const panel = wrapper.querySelector('[data-gx-select-panel]');
                const chevron = wrapper.querySelector('[data-gx-select-chevron]');
                const search = wrapper.querySelector('[data-gx-select-search]');
                if (!trigger || !panel) return;

                const wasOpen = !panel.classList.contains('hidden');
                panel.classList.toggle('hidden', !open);
                wrapper.classList.toggle('z-50', open);
                trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
                trigger.classList.toggle('border-[#087F83]', open);
                trigger.classList.toggle('ring-2', open);
                trigger.classList.toggle('ring-[#087F83]/15', open);
                if (chevron) chevron.classList.toggle('rotate-180', open);

                if (open) {
                    adjustPanelAlignment(wrapper, panel);
                    if (search) {
                        search.value = '';
                        filterSelectOptions(wrapper, '');
                        setTimeout(() => search.focus(), 20);
                    }
                    const selected = getVisibleOptions(wrapper).find((b) => b.getAttribute('aria-selected') ===
                        'true');
                    if (selected) selected.scrollIntoView({
                        block: 'nearest'
                    });
                } else {
                    clearActiveHighlight(wrapper);
                    if (wasOpen && focusTriggerOnClose) {
                        trigger.focus();
                    }
                }
            }

            function closeAllSelects(except = null, focusTriggerOnClose = false) {
                selectWrappers.forEach((w) => {
                    if (w !== except) setSelectOpen(w, false, focusTriggerOnClose);
                });
            }

            function filterSelectOptions(wrapper, keyword) {
                const q = keyword.trim().toLowerCase();
                const options = Array.from(wrapper.querySelectorAll('[data-gx-select-option]'));
                const emptyMsg = wrapper.querySelector('[data-gx-select-empty]');
                let visibleCount = 0;

                options.forEach((btn) => {
                    const label = (btn.dataset.label || '').toLowerCase();
                    const match = !q || label.includes(q);
                    btn.classList.toggle('hidden', !match);
                    if (match) visibleCount++;
                });

                emptyMsg?.classList.toggle('hidden', visibleCount > 0);
                clearActiveHighlight(wrapper);
                if (q && visibleCount > 0) {
                    setActiveOption(wrapper, getVisibleOptions(wrapper)[0]);
                }
            }

            function selectOption(wrapper, btn) {
                const input = wrapper.querySelector('[data-gx-select-input]');
                const labelEl = wrapper.querySelector('[data-gx-select-label]');
                const trigger = wrapper.querySelector('[data-gx-select-trigger]');
                const options = Array.from(wrapper.querySelectorAll('[data-gx-select-option]'));
                const autoSubmit = wrapper.dataset.autoSubmit === 'true';
                const alwaysActive = wrapper.dataset.alwaysActive === 'true';

                const val = btn.dataset.value ?? '';
                const lbl = btn.dataset.label ?? '';

                if (input) input.value = val;
                if (labelEl) labelEl.textContent = lbl;

                if (trigger && !alwaysActive) {
                    const hasVal = val !== '';
                    trigger.classList.toggle('border-[#087F83]/60', hasVal);
                    trigger.classList.toggle('font-semibold', hasVal);
                    trigger.classList.toggle('text-[#043F42]', hasVal);
                    trigger.classList.toggle('border-[#D8E3E3]', !hasVal);
                    trigger.classList.toggle('font-medium', !hasVal);
                    trigger.classList.toggle('text-[#182B30]', !hasVal);
                }

                options.forEach((opt) => {
                    const selected = opt === btn;
                    opt.setAttribute('aria-selected', selected ? 'true' : 'false');
                    opt.classList.toggle('bg-[#E8F8F6]', selected);
                    opt.classList.toggle('font-bold', selected);
                    opt.classList.toggle('text-[#087F83]', selected);
                    opt.classList.toggle('font-medium', !selected);
                    opt.classList.toggle('text-[#344A4F]', !selected);
                    const check = opt.querySelector('[data-gx-select-check]');
                    if (check) {
                        check.classList.toggle('hidden', !selected);
                        check.classList.toggle('block', selected);
                    }
                });

                setSelectOpen(wrapper, false, !autoSubmit);

                if (autoSubmit) {
                    submitCleanForm(wrapper.closest('form'));
                }
            }

            selectWrappers.forEach((wrapper) => {
                const trigger = wrapper.querySelector('[data-gx-select-trigger]');
                const panel = wrapper.querySelector('[data-gx-select-panel]');
                const search = wrapper.querySelector('[data-gx-select-search]');
                const options = Array.from(wrapper.querySelectorAll('[data-gx-select-option]'));

                trigger?.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const willOpen = panel.classList.contains('hidden');
                    closeAllSelects(wrapper);
                    setSelectOpen(wrapper, willOpen);
                });

                trigger?.addEventListener('keydown', (e) => {
                    const isOpen = !panel.classList.contains('hidden');
                    if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                        e.preventDefault();
                        const delta = e.key === 'ArrowDown' ? 1 : -1;
                        if (!isOpen) {
                            closeAllSelects(wrapper);
                            setSelectOpen(wrapper, true);
                        }
                        moveActiveOption(wrapper, delta);
                    } else if (e.key === 'Enter' && isOpen) {
                        const active = getVisibleOptions(wrapper).find((b) => b.dataset.active ===
                            'true');
                        if (active) {
                            e.preventDefault();
                            selectOption(wrapper, active);
                        }
                    }
                });

                search?.addEventListener('input', () => {
                    filterSelectOptions(wrapper, search.value);
                });

                search?.addEventListener('click', (e) => e.stopPropagation());

                search?.addEventListener('keydown', (e) => {
                    if (e.key === 'ArrowDown') {
                        e.preventDefault();
                        moveActiveOption(wrapper, 1);
                    } else if (e.key === 'ArrowUp') {
                        e.preventDefault();
                        moveActiveOption(wrapper, -1);
                    } else if (e.key === 'Enter') {
                        e.preventDefault();
                        const visible = getVisibleOptions(wrapper);
                        const active = visible.find((b) => b.dataset.active === 'true') || visible[
                            0];
                        if (active) selectOption(wrapper, active);
                    }
                });

                options.forEach((btn) => {
                    btn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        selectOption(wrapper, btn);
                    });

                    btn.addEventListener('mouseenter', () => {
                        setActiveOption(wrapper, btn);
                    });

                    btn.addEventListener('keydown', (e) => {
                        if (e.key === 'ArrowDown') {
                            e.preventDefault();
                            moveActiveOption(wrapper, 1);
                        } else if (e.key === 'ArrowUp') {
                            e.preventDefault();
                            moveActiveOption(wrapper, -1);
                        }
                    });
                });
            });

            document.addEventListener('click', (e) => {
                if (!e.target.closest('[data-gx-select]')) {
                    closeAllSelects();
                }
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    closeAllSelects(null, true);
                } else if (e.key === 'Tab') {
                    setTimeout(() => {
                        const activeEl = document.activeElement;
                        selectWrappers.forEach((w) => {
                            if (!w.contains(activeEl)) setSelectOpen(w, false);
                        });
                    }, 0);
                }
            });
        });
    </script>
@endpush