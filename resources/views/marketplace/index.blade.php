@extends('layouts.student')

@section('title', 'Marketplace')
@section('page-heading', 'Marketplace')

@section('content')

    @php
        // ---------- DATA & HELPER (logika asli dipertahankan) ----------
        $hasActiveFilter = filled(request('search')) || filled(request('category')) || filled(request('type'));
        $totalProducts = method_exists($products, 'total') ? $products->total() : $products->count();
        $selectedCategoryId = (string) request('category', '');
        $activeCategory = $categories->first(fn($c) => (string) $c->id === $selectedCategoryId);
        $selectedCategoryLabel = $activeCategory?->name ?? 'Semua Kategori';

        $selectedTypeValue = (string) request('type', '');
        $typeLabels = [
            'goods' => 'Barang',
            'service' => 'Jasa',
            'bundle' => 'Bundle',
        ];
        $typeOptions = [
            ['value' => '', 'label' => 'Semua Jenis', 'dot' => 'bg-[#9AA8AB]'],
            ['value' => 'goods', 'label' => 'Barang', 'dot' => 'bg-[#08BDB5]'],
            ['value' => 'service', 'label' => 'Jasa', 'dot' => 'bg-sky-500'],
            ['value' => 'bundle', 'label' => 'Bundle', 'dot' => 'bg-[#087F83]'],
        ];
        $selectedTypeOption = collect($typeOptions)->firstWhere('value', $selectedTypeValue) ?? $typeOptions[0];

        $sectionTitle = match (request('type')) {
            'goods' => 'Barang Kampus',
            'service' => 'Layanan & Jasa',
            'bundle' => 'Paket Bundle',
            default => $activeCategory ? $activeCategory->name : (filled(request('search')) ? 'Hasil Pencarian' : 'Semua Produk & Layanan'),
        };

        // ---------- GAMBAR ----------
        // Kalau file lokal ada di public/img/, itu yang dipakai.
        // Kalau belum ada, dipakai gambar dari Unsplash (gratis, lisensi Unsplash).
        $pickImg = fn(string $file, string $remote) => file_exists(public_path('img/' . $file)) ? asset('img/' . $file) : $remote;

        $img = [
            'hero' => $pickImg('marketplace-hero.png', 'https://unsplash.com/photos/Dg8WzlOE1as/download?force=true&w=1800'),
            'goods' => $pickImg('marketplace-goods.png', 'https://unsplash.com/photos/F8kZs2uSYoI/download?force=true&w=900'),
            'service' => $pickImg('marketplace-service.png', 'https://unsplash.com/photos/DKMB0bIDIT0/download?force=true&w=900'),
            'bundle' => $pickImg('marketplace-bundle.png', 'https://unsplash.com/photos/DiJJ0b0dA6M/download?force=true&w=900'),
        ];

        // ---------- KARTU JENIS PRODUK ----------
        $typeCards = [
            [
                'value' => 'goods',
                'title' => 'Barang Kampus',
                'desc' => 'Perlengkapan kuliah & preloved pilihan mahasiswa.',
                'cta' => 'Lihat Barang',
                'image' => $img['goods'],
            ],
            [
                'value' => 'service',
                'title' => 'Layanan & Jasa',
                'desc' => 'Desain, foto, cetak, hingga bantuan proyek kuliah.',
                'cta' => 'Lihat Jasa',
                'image' => $img['service'],
            ],
            [
                'value' => 'bundle',
                'title' => 'Paket Bundle',
                'desc' => 'Kombinasi barang atau jasa dalam satu paket hemat.',
                'cta' => 'Lihat Bundle',
                'image' => $img['bundle'],
            ],
        ];

        // ---------- IKON KATEGORI ----------
        $iconPaths = [
            'book' => '<path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20" />',
            'laptop' => '<rect width="18" height="12" x="3" y="4" rx="2" /><line x1="2" x2="22" y1="20" y2="20" />',
            'shirt' => '<path d="M20.38 3.46 16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23Z" />',
            'food' => '<path d="M17 8h1a4 4 0 1 1 0 8h-1" /><path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z" /><line x1="6" x2="6" y1="2" y2="4" /><line x1="10" x2="10" y1="2" y2="4" /><line x1="14" x2="14" y1="2" y2="4" />',
            'tool' => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z" />',
            'home' => '<path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" /><polyline points="9 22 9 12 15 12 15 22" />',
            'tag' => '<path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z" /><circle cx="7.5" cy="7.5" r=".5" fill="currentColor" />',
        ];
        $iconKeywords = [
            'book' => ['buku', 'modul', 'alat tulis', 'atk'],
            'laptop' => ['elektronik', 'gadget', 'laptop', 'komputer'],
            'shirt' => ['fashion', 'pakaian', 'baju', 'apparel', 'jaket'],
            'food' => ['makan', 'minum', 'kuliner', 'snack', 'f&b'],
            'tool' => ['jasa', 'desain', 'layanan', 'service'],
            'home' => ['kos', 'kamar', 'living', 'perabot', 'rumah'],
        ];
        $iconFor = function ($name) use ($iconKeywords) {
            $n = mb_strtolower($name ?? '');
            foreach ($iconKeywords as $key => $words) {
                foreach ($words as $w) {
                    if (str_contains($n, $w)) {
                        return $key;
                    }
                }
            }
            return 'tag';
        };
    @endphp

    <style>
        .gx-no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .gx-no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .gx-dropdown-scroll::-webkit-scrollbar {
            width: 5px;
        }

        .gx-dropdown-scroll::-webkit-scrollbar-thumb {
            background-color: #D7E2E2;
            border-radius: 9999px;
        }

        .gx-dropdown-scroll::-webkit-scrollbar-track {
            background-color: transparent;
        }

        /* Parallax layer */
        [data-parallax] {
            will-change: transform;
        }

        /* Scroll reveal (hanya aktif kalau JS jalan) */
        .gx-js .gx-reveal {
            opacity: 0;
            transform: translate3d(0, 28px, 0);
            transition: opacity .75s cubic-bezier(.2, .7, .2, 1), transform .75s cubic-bezier(.2, .7, .2, 1);
        }

        .gx-js .gx-reveal.is-in {
            opacity: 1;
            transform: none;
        }

        /* Floating & mouse-follow */
        @keyframes gx-float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-12px);
            }
        }

        .gx-float {
            animation: gx-float 6s ease-in-out infinite;
        }

        .gx-float-slow {
            animation: gx-float 8s ease-in-out infinite;
            animation-delay: -2s;
        }

        .gx-mouse {
            translate: calc(var(--mx, 0) * var(--d, 12px)) calc(var(--my, 0) * var(--d, 12px));
            transition: translate .25s ease-out;
        }

        /* Garis kilau pada teks hero */
        @keyframes gx-shine {
            0% {
                background-position: 0% 50%;
            }

            100% {
                background-position: 200% 50%;
            }
        }

        .gx-shine-text {
            background: linear-gradient(90deg, #C2FBF8, #FFFFFF, #7CF2EC, #C2FBF8);
            background-size: 200% auto;
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            animation: gx-shine 6s linear infinite;
        }

        @media (prefers-reduced-motion: reduce) {
            .gx-js .gx-reveal {
                opacity: 1;
                transform: none;
                transition: none;
            }

            .gx-float,
            .gx-float-slow,
            .gx-shine-text {
                animation: none;
            }

            .gx-mouse {
                translate: none;
            }
        }
    </style>
    <script>document.documentElement.classList.add('gx-js');</script>

    <div class="space-y-8 sm:space-y-10">

        {{-- ================================================================ --}}
        {{-- HERO PARALLAX --}}
        {{-- ================================================================ --}}
        <section data-parallax-host id="gx-hero" class="relative isolate overflow-hidden rounded-[2rem] bg-[#044B4E]"
            style="background: linear-gradient(135deg, #044B4E 0%, #076A6E 35%, #087F83 65%, #16A7A3 100%);">

            {{-- Foto latar (parallax lambat) --}}
            <img data-parallax="0.18" data-scale="1.3" src="{{ $img['hero'] }}" alt="" aria-hidden="true" loading="eager"
                referrerpolicy="no-referrer"
                class="pointer-events-none absolute inset-0 -z-10 h-full w-full object-cover opacity-[0.28] mix-blend-luminosity"
                onerror="this.style.display='none'">

            {{-- Overlay gradien teal supaya teks selalu terbaca --}}
            <div class="pointer-events-none absolute inset-0 -z-10"
                style="background: linear-gradient(100deg, rgba(4,75,78,.92) 0%, rgba(7,106,110,.72) 45%, rgba(8,189,181,.18) 100%);">
            </div>

            {{-- Pola titik --}}
            <div class="pointer-events-none absolute inset-0 -z-10 opacity-[0.08]"
                style="background-image: radial-gradient(circle at 1px 1px, #FFFFFF 1px, transparent 0); background-size: 26px 26px;">
            </div>

            {{-- Blob cahaya (parallax cepat) --}}
            <div data-parallax="-0.22"
                class="pointer-events-none absolute -left-24 -top-24 -z-10 h-80 w-80 rounded-full bg-[#08BDB5]/35 blur-3xl">
            </div>
            <div data-parallax="0.3"
                class="pointer-events-none absolute -bottom-32 right-1/3 -z-10 h-96 w-96 rounded-full bg-[#C2FBF8]/25 blur-3xl">
            </div>

            <div
                class="relative grid grid-cols-1 items-center gap-10 px-6 pb-24 pt-10 sm:px-10 sm:pt-14 lg:grid-cols-12 lg:px-14 lg:pb-28 lg:pt-16">

                {{-- Copy --}}
                <div class="lg:col-span-7">
                    <div
                        class="gx-reveal inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 px-3.5 py-1.5 text-[11px] font-bold uppercase tracking-[0.18em] text-white backdrop-blur-md">
                        <span class="relative flex h-2 w-2">
                            <span
                                class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#7CF2EC] opacity-75"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-[#7CF2EC]"></span>
                        </span>
                        Gradexia Marketplace
                    </div>

                    <h1 class="gx-reveal font-heading mt-5 text-4xl font-extrabold leading-[1.08] tracking-tight text-white sm:text-5xl lg:text-[56px]"
                        style="transition-delay: 90ms">
                        Temukan Kebutuhanmu,<br class="hidden sm:block">
                        <span class="gx-shine-text">Belanja Hemat di Kampus.</span>
                    </h1>

                    <p class="gx-reveal mt-5 max-w-lg text-sm leading-relaxed text-white/85 sm:text-base"
                        style="transition-delay: 170ms">
                        Jelajahi produk, jasa, dan paket bundle pilihan langsung dari sesama mahasiswa Gradexia.
                    </p>

                    <div class="gx-reveal mt-8 flex flex-wrap items-center gap-3" style="transition-delay: 250ms">
                        <a href="#daftar-produk"
                            class="group inline-flex items-center gap-2 rounded-full bg-white px-7 py-3.5 text-sm font-extrabold tracking-wide text-[#087F83] shadow-xl shadow-[#022b2d]/25 transition hover:-translate-y-0.5 hover:bg-[#E8F8F6]">
                            <span>Jelajahi Produk</span>
                            <svg class="h-4 w-4 transition-transform group-hover:translate-y-0.5" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M12 5v14" />
                                <path d="m19 12-7 7-7-7" />
                            </svg>
                        </a>

                        <a href="{{ route('marketplace.index', ['type' => 'service']) }}"
                            class="inline-flex items-center rounded-full border border-white/40 bg-white/10 px-6 py-3.5 text-sm font-semibold text-white backdrop-blur-md transition hover:border-white/70 hover:bg-white/20">
                            Cari Jasa Mahasiswa
                        </a>
                    </div>

                    {{-- Statistik nyata dari data --}}
                    <div class="gx-reveal mt-10 flex flex-wrap items-center gap-x-8 gap-y-4 border-t border-white/15 pt-6"
                        style="transition-delay: 330ms">
                        <div>
                            <span class="block font-heading text-2xl font-extrabold text-white"
                                data-count="{{ $totalProducts }}">{{ $totalProducts }}</span>
                            <span class="text-xs font-medium text-white/70">Produk &amp; layanan</span>
                        </div>
                        <div class="h-8 w-px bg-white/20"></div>
                        <div>
                            <span class="block font-heading text-2xl font-extrabold text-white"
                                data-count="{{ $categories->count() }}">{{ $categories->count() }}</span>
                            <span class="text-xs font-medium text-white/70">Kategori</span>
                        </div>
                        <div class="h-8 w-px bg-white/20"></div>
                        <div>
                            <span class="block font-heading text-2xl font-extrabold text-white">3 Jenis</span>
                            <span class="text-xs font-medium text-white/70">Barang · Jasa · Bundle</span>
                        </div>
                    </div>
                </div>

                {{-- Visual kanan: kartu foto + chip melayang --}}
                <div class="relative hidden h-[420px] lg:col-span-5 lg:block" data-hero-visual>

                    {{-- Kartu foto utama --}}
                    <div data-parallax="-0.07" class="absolute inset-x-6 inset-y-4">
                        <div class="gx-mouse h-full w-full" style="--d: 10px">
                            <div
                                class="relative h-full w-full rotate-3 overflow-hidden rounded-[2rem] border border-white/30 bg-white/10 p-2.5 shadow-2xl shadow-[#022b2d]/40 backdrop-blur-sm">
                                <img src="{{ $img['goods'] }}" alt="Perlengkapan kuliah" referrerpolicy="no-referrer"
                                    class="h-full w-full rounded-[1.5rem] object-cover" onerror="this.style.display='none'">
                                <div
                                    class="pointer-events-none absolute inset-2.5 rounded-[1.5rem] bg-gradient-to-t from-[#044B4E]/55 via-transparent to-transparent">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Chip 1 --}}
                    <div data-parallax="0.22" class="absolute -left-4 top-10">
                        <div class="gx-mouse" style="--d: 22px">
                            <div
                                class="gx-float flex items-center gap-3 rounded-2xl border border-white/40 bg-white/90 px-4 py-3 shadow-xl shadow-[#022b2d]/20 backdrop-blur-md">
                                <span
                                    class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-[#08BDB5] to-[#087F83] text-white">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">{!! $iconPaths['book'] !!}</svg>
                                </span>
                                <span>
                                    <span class="block text-xs font-extrabold text-[#182B30]">Buku &amp; Modul</span>
                                    <span class="block text-[11px] font-medium text-[#6B7D82]">Preloved hemat</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Chip 2 --}}
                    <div data-parallax="-0.2" class="absolute -right-2 top-1/2">
                        <div class="gx-mouse" style="--d: -18px">
                            <div
                                class="gx-float-slow flex items-center gap-3 rounded-2xl border border-white/40 bg-white/90 px-4 py-3 shadow-xl shadow-[#022b2d]/20 backdrop-blur-md">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-500 text-white">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">{!! $iconPaths['tool'] !!}</svg>
                                </span>
                                <span>
                                    <span class="block text-xs font-extrabold text-[#182B30]">Jasa Desain</span>
                                    <span class="block text-[11px] font-medium text-[#6B7D82]">Dari mahasiswa</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Chip 3 --}}
                    <div data-parallax="0.12" class="absolute -bottom-2 left-10">
                        <div class="gx-mouse" style="--d: 14px">
                            <div class="gx-float flex items-center gap-2.5 rounded-full border border-white/40 bg-white/90 py-2 pl-2 pr-4 shadow-xl shadow-[#022b2d]/20 backdrop-blur-md"
                                style="animation-delay: -3s">
                                <span
                                    class="flex h-8 w-8 items-center justify-center rounded-full bg-[#E8F8F6] text-[#087F83]">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                                    </svg>
                                </span>
                                <span class="text-xs font-extrabold text-[#182B30]">Chat langsung ke penjual</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        {{-- ================================================================ --}}
        {{-- SEARCH & FILTER (melayang menimpa hero) --}}
        {{-- ================================================================ --}}
        <form method="GET" action="{{ route('marketplace.index') }}"
            class="gx-reveal relative z-30 -mt-[4.5rem] mx-2 flex flex-col gap-3 rounded-[1.75rem] border border-white/70 bg-white/90 p-3 shadow-2xl shadow-[#044B4E]/15 ring-1 ring-[#E7ECEC] backdrop-blur-xl sm:mx-8 lg:flex-row lg:items-center">

            {{-- Search Pill --}}
            <div
                class="group relative flex flex-1 items-center rounded-full border border-[#E2EAEA] bg-[#F8FAFA] px-4 py-3 transition-all focus-within:border-[#08BDB5] focus-within:bg-white focus-within:ring-4 focus-within:ring-[#08BDB5]/15">
                <svg class="h-[18px] w-[18px] shrink-0 text-[#89999C] transition-colors group-focus-within:text-[#087F83]"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8" />
                    <path d="m21 21-4.3-4.3" />
                </svg>

                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari buku, alat kuliah, jasa desain, atau produk lainnya..."
                    class="ml-3 w-full bg-transparent text-sm font-medium text-[#182B30] placeholder:font-normal placeholder:text-[#9AA8AB] outline-none">

                @if (filled(request('search')))
                    <a href="{{ route('marketplace.index', array_filter(['category' => request('category'), 'type' => request('type')])) }}"
                        aria-label="Hapus kata kunci"
                        class="ml-2 flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-[#89999C] transition hover:bg-[#E7ECEC] hover:text-[#182B30]">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </a>
                @endif
            </div>

            {{-- Filter Dropdowns & Action --}}
            <div class="grid grid-cols-2 gap-2.5 sm:flex sm:items-center">

                {{-- Custom Dropdown: Kategori --}}
                <div class="relative min-w-0 sm:w-48" data-dropdown>
                    <input type="hidden" name="category" value="{{ $selectedCategoryId }}" data-dropdown-input>

                    <button type="button" data-dropdown-trigger aria-haspopup="listbox" aria-expanded="false"
                        class="flex w-full cursor-pointer items-center justify-between gap-2 rounded-full border border-[#E2EAEA] bg-[#F8FAFA] py-3 pl-4 pr-3.5 text-left text-xs font-semibold text-[#182B30] outline-none transition-all hover:border-[#08BDB5]/50 sm:text-sm">
                        <span data-dropdown-label class="min-w-0 truncate">{{ $selectedCategoryLabel }}</span>
                        <svg data-dropdown-chevron class="h-4 w-4 shrink-0 text-[#89999C] transition-transform duration-200"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>

                    <div data-dropdown-menu role="listbox"
                        class="gx-dropdown-scroll pointer-events-none invisible absolute left-0 top-full z-40 mt-2 max-h-64 w-56 max-w-[calc(100vw-3rem)] origin-top-left scale-95 overflow-y-auto rounded-2xl border border-[#E7ECEC] bg-white p-1.5 opacity-0 shadow-xl shadow-[#182B30]/[0.08] transition-all duration-150 sm:min-w-full">

                        @php $isAllCatOpt = $selectedCategoryId === ''; @endphp
                        <button type="button" role="option" data-dropdown-option data-value="" data-label="Semua Kategori"
                            aria-selected="{{ $isAllCatOpt ? 'true' : 'false' }}"
                            class="flex w-full cursor-pointer items-center justify-between gap-2 rounded-xl px-3.5 py-2.5 text-left text-xs transition sm:text-sm {{ $isAllCatOpt ? 'bg-[#E8F8F6] font-bold text-[#087F83]' : 'font-medium text-[#52666A] hover:bg-[#F4F7F7] hover:text-[#182B30]' }}">
                            <span class="truncate">Semua Kategori</span>
                            <svg data-dropdown-check
                                class="{{ $isAllCatOpt ? '' : 'hidden' }} h-4 w-4 shrink-0 text-[#087F83]"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 6 9 17l-5-5" />
                            </svg>
                        </button>

                        @foreach ($categories as $category)
                            @php $isSelectedCat = $selectedCategoryId === (string) $category->id; @endphp
                            <button type="button" role="option" data-dropdown-option data-value="{{ $category->id }}"
                                data-label="{{ $category->name }}" aria-selected="{{ $isSelectedCat ? 'true' : 'false' }}"
                                class="flex w-full cursor-pointer items-center justify-between gap-2 rounded-xl px-3.5 py-2.5 text-left text-xs transition sm:text-sm {{ $isSelectedCat ? 'bg-[#E8F8F6] font-bold text-[#087F83]' : 'font-medium text-[#52666A] hover:bg-[#F4F7F7] hover:text-[#182B30]' }}">
                                <span class="truncate">{{ $category->name }}</span>
                                <svg data-dropdown-check
                                    class="{{ $isSelectedCat ? '' : 'hidden' }} h-4 w-4 shrink-0 text-[#087F83]"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 6 9 17l-5-5" />
                                </svg>
                            </button>
                        @endforeach

                    </div>
                </div>

                {{-- Custom Dropdown: Jenis Produk --}}
                <div class="relative min-w-0 sm:w-40" data-dropdown>
                    <input type="hidden" name="type" value="{{ $selectedTypeValue }}" data-dropdown-input>

                    <button type="button" data-dropdown-trigger aria-haspopup="listbox" aria-expanded="false"
                        class="flex w-full cursor-pointer items-center justify-between gap-2 rounded-full border border-[#E2EAEA] bg-[#F8FAFA] py-3 pl-4 pr-3.5 text-left text-xs font-semibold text-[#182B30] outline-none transition-all hover:border-[#08BDB5]/50 sm:text-sm">
                        <span class="flex min-w-0 items-center gap-2">
                            <span data-dropdown-dot
                                class="h-2 w-2 shrink-0 rounded-full {{ $selectedTypeOption['dot'] }} {{ $selectedTypeValue === '' ? 'hidden' : '' }}"></span>
                            <span data-dropdown-label class="truncate">{{ $selectedTypeOption['label'] }}</span>
                        </span>
                        <svg data-dropdown-chevron class="h-4 w-4 shrink-0 text-[#89999C] transition-transform duration-200"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>

                    <div data-dropdown-menu role="listbox"
                        class="pointer-events-none invisible absolute right-0 top-full z-40 mt-2 w-48 max-w-[calc(100vw-3rem)] origin-top-right scale-95 rounded-2xl border border-[#E7ECEC] bg-white p-1.5 opacity-0 shadow-xl shadow-[#182B30]/[0.08] transition-all duration-150 sm:min-w-full">

                        @foreach ($typeOptions as $option)
                            @php $isSelectedType = $selectedTypeValue === $option['value']; @endphp
                            <button type="button" role="option" data-dropdown-option data-value="{{ $option['value'] }}"
                                data-label="{{ $option['label'] }}" data-dot="{{ $option['dot'] }}"
                                aria-selected="{{ $isSelectedType ? 'true' : 'false' }}"
                                class="flex w-full cursor-pointer items-center justify-between gap-2 rounded-xl px-3.5 py-2.5 text-left text-xs transition sm:text-sm {{ $isSelectedType ? 'bg-[#E8F8F6] font-bold text-[#087F83]' : 'font-medium text-[#52666A] hover:bg-[#F4F7F7] hover:text-[#182B30]' }}">
                                <span class="flex min-w-0 items-center gap-2.5">
                                    <span class="h-2 w-2 shrink-0 rounded-full {{ $option['dot'] }}"></span>
                                    <span class="truncate">{{ $option['label'] }}</span>
                                </span>
                                <svg data-dropdown-check
                                    class="{{ $isSelectedType ? '' : 'hidden' }} h-4 w-4 shrink-0 text-[#087F83]"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 6 9 17l-5-5" />
                                </svg>
                            </button>
                        @endforeach

                    </div>
                </div>

                {{-- Submit Button --}}
                <button type="submit"
                    class="col-span-2 inline-flex cursor-pointer items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#08BDB5] to-[#087F83] px-7 py-3 text-sm font-bold text-white shadow-lg shadow-[#08BDB5]/30 transition-all hover:-translate-y-0.5 hover:from-[#087F83] hover:to-[#044B4E] active:translate-y-0 sm:col-span-1 sm:shrink-0">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                    <span>Cari</span>
                </button>

            </div>
        </form>

        {{-- ================================================================ --}}
        {{-- STRIP KATEGORI --}}
        {{-- ================================================================ --}}
        @if ($categories->isNotEmpty())
            <div class="gx-reveal rounded-[1.75rem] border border-[#E7ECEC] bg-white px-4 py-5 sm:px-6">
                <div class="gx-no-scrollbar flex items-start gap-4 overflow-x-auto pb-1 sm:gap-6">

                    {{-- Semua Kategori --}}
                    @php $isAllCat = !filled(request('category')); @endphp
                    <a href="{{ route('marketplace.index', array_filter(['search' => request('search'), 'type' => request('type')])) }}"
                        class="group flex w-20 shrink-0 flex-col items-center gap-2 text-center">
                        <span
                            class="flex h-14 w-14 items-center justify-center rounded-2xl border transition-all duration-300 group-hover:-translate-y-1 {{ $isAllCat ? 'border-transparent bg-gradient-to-br from-[#08BDB5] to-[#087F83] text-white shadow-lg shadow-[#08BDB5]/30' : 'border-[#E7ECEC] bg-[#F8FAFA] text-[#52666A] group-hover:border-[#C6EAE4] group-hover:bg-[#E8F8F6] group-hover:text-[#087F83]' }}">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                stroke-linecap="round" stroke-linejoin="round">
                                <rect width="7" height="7" x="3" y="3" rx="1.5" />
                                <rect width="7" height="7" x="14" y="3" rx="1.5" />
                                <rect width="7" height="7" x="14" y="14" rx="1.5" />
                                <rect width="7" height="7" x="3" y="14" rx="1.5" />
                            </svg>
                        </span>
                        <span
                            class="line-clamp-2 text-xs leading-tight transition {{ $isAllCat ? 'font-bold text-[#087F83]' : 'font-semibold text-[#52666A] group-hover:text-[#087F83]' }}">
                            Semua
                        </span>
                    </a>

                    @foreach ($categories as $category)
                        @php
                            $isActiveCat = $selectedCategoryId === (string) $category->id;
                            $iconKey = $iconFor($category->name);
                        @endphp
                        <a href="{{ route('marketplace.index', array_filter(['search' => request('search'), 'category' => $category->id, 'type' => request('type')])) }}"
                            class="group flex w-20 shrink-0 flex-col items-center gap-2 text-center">
                            <span
                                class="flex h-14 w-14 items-center justify-center rounded-2xl border transition-all duration-300 group-hover:-translate-y-1 {{ $isActiveCat ? 'border-transparent bg-gradient-to-br from-[#08BDB5] to-[#087F83] text-white shadow-lg shadow-[#08BDB5]/30' : 'border-[#E7ECEC] bg-[#F8FAFA] text-[#52666A] group-hover:border-[#C6EAE4] group-hover:bg-[#E8F8F6] group-hover:text-[#087F83]' }}">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    {!! $iconPaths[$iconKey] !!}
                                </svg>
                            </span>
                            <span
                                class="line-clamp-2 text-xs leading-tight transition {{ $isActiveCat ? 'font-bold text-[#087F83]' : 'font-semibold text-[#52666A] group-hover:text-[#087F83]' }}">
                                {{ $category->name }}
                            </span>
                        </a>
                    @endforeach

                </div>
            </div>
        @endif

        {{-- ================================================================ --}}
        {{-- KARTU JENIS PRODUK (foto + parallax di dalam kartu) --}}
        {{-- ================================================================ --}}
        <section class="grid grid-cols-1 gap-4 md:grid-cols-3">
            @foreach ($typeCards as $card)
                @php $isCardActive = request('type') === $card['value']; @endphp
                <a href="{{ route('marketplace.index', array_filter(['search' => request('search'), 'category' => request('category'), 'type' => $card['value']])) }}"
                    data-parallax-host
                    class="gx-reveal group relative isolate flex min-h-[230px] flex-col justify-end overflow-hidden rounded-[1.75rem] bg-[#087F83] p-6 shadow-sm transition-shadow duration-300 hover:shadow-2xl hover:shadow-[#087F83]/25 {{ $isCardActive ? 'ring-4 ring-[#08BDB5]/50' : '' }}"
                    style="transition-delay: {{ $loop->index * 100 }}ms">

                    <img data-parallax="0.1" data-scale="1.25" src="{{ $card['image'] }}" alt="{{ $card['title'] }}"
                        loading="lazy" referrerpolicy="no-referrer"
                        class="absolute inset-0 -z-10 h-full w-full object-cover transition-opacity duration-500"
                        onerror="this.style.display='none'">

                    <div
                        class="absolute inset-0 -z-10 bg-gradient-to-t from-[#033F42]/95 via-[#065E62]/60 to-[#087F83]/10 transition-opacity duration-300 group-hover:opacity-90">
                    </div>

                    <span
                        class="absolute right-4 top-4 inline-flex items-center rounded-full border border-white/30 bg-white/15 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-white backdrop-blur-md">
                        {{ $typeLabels[$card['value']] }}
                    </span>

                    <span class="block font-heading text-xl font-extrabold leading-tight text-white">
                        {{ $card['title'] }}
                    </span>
                    <span class="mt-1.5 block max-w-xs text-xs leading-relaxed text-white/80">
                        {{ $card['desc'] }}
                    </span>
                    <span
                        class="mt-4 inline-flex items-center gap-2 text-xs font-extrabold text-[#C2FBF8] transition-all group-hover:gap-3">
                        <span>{{ $card['cta'] }}</span>
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />
                        </svg>
                    </span>
                </a>
            @endforeach
        </section>

        {{-- ================================================================ --}}
        {{-- DAFTAR PRODUK --}}
        {{-- ================================================================ --}}
        <section id="daftar-produk" class="scroll-mt-24">

            <div class="gx-reveal mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#08BDB5]">Katalog</span>
                    <div class="mt-1 flex flex-wrap items-center gap-2.5">
                        <h2 class="font-heading text-2xl font-extrabold tracking-tight text-[#182B30] sm:text-3xl">
                            {{ $sectionTitle }}<span class="text-[#08BDB5]">.</span>
                        </h2>
                        <span
                            class="inline-flex items-center rounded-full border border-[#E7ECEC] bg-white px-3 py-1 text-xs font-bold text-[#6B7D82]">
                            {{ $totalProducts }} produk
                        </span>
                    </div>
                </div>

                @if ($hasActiveFilter)
                    <a href="{{ route('marketplace.index') }}"
                        class="inline-flex w-fit items-center gap-1.5 rounded-full border border-[#E2EAEA] bg-white px-4 py-2 text-xs font-bold text-[#52666A] transition hover:border-[#08BDB5]/50 hover:bg-[#E8F8F6] hover:text-[#087F83]">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                            <path d="M3 3v5h5" />
                        </svg>
                        <span>Lihat Semua</span>
                    </a>
                @endif
            </div>

            {{-- Active Filter Pills --}}
            @if ($hasActiveFilter)
                <div class="mb-5 flex flex-wrap items-center gap-2 text-xs">
                    <span class="font-medium text-[#89999C]">Filter aktif:</span>

                    @if (filled(request('search')))
                        <a href="{{ route('marketplace.index', array_filter(['category' => request('category'), 'type' => request('type')])) }}"
                            class="inline-flex items-center gap-1.5 rounded-full border border-[#C6EAE4] bg-[#E8F8F6] px-3 py-1 font-semibold text-[#087F83] transition hover:bg-[#d5f2ee]">
                            <span>&ldquo;{{ request('search') }}&rdquo;</span>
                            <span class="text-[#087F83]/70">×</span>
                        </a>
                    @endif

                    @if ($activeCategory)
                        <a href="{{ route('marketplace.index', array_filter(['search' => request('search'), 'type' => request('type')])) }}"
                            class="inline-flex items-center gap-1.5 rounded-full border border-[#C6EAE4] bg-[#E8F8F6] px-3 py-1 font-semibold text-[#087F83] transition hover:bg-[#d5f2ee]">
                            <span>{{ $activeCategory->name }}</span>
                            <span class="text-[#087F83]/70">×</span>
                        </a>
                    @endif

                    @if (filled(request('type')) && isset($typeLabels[request('type')]))
                        <a href="{{ route('marketplace.index', array_filter(['search' => request('search'), 'category' => request('category')])) }}"
                            class="inline-flex items-center gap-1.5 rounded-full border border-[#C6EAE4] bg-[#E8F8F6] px-3 py-1 font-semibold text-[#087F83] transition hover:bg-[#d5f2ee]">
                            <span>{{ $typeLabels[request('type')] }}</span>
                            <span class="text-[#087F83]/70">×</span>
                        </a>
                    @endif
                </div>
            @endif

            @if ($products->isEmpty())

                <div
                    class="gx-reveal flex flex-col items-center justify-center rounded-[1.75rem] border border-[#E7ECEC] bg-white px-6 py-16 text-center">
                    <div
                        class="gx-float mb-4 flex h-16 w-16 items-center justify-center rounded-2xl border border-[#C6EAE4] bg-[#E8F8F6] text-[#087F83]">
                        <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                    </div>

                    <h3 class="font-heading text-xl font-extrabold text-[#182B30]">
                        Produk Tidak Ditemukan
                    </h3>

                    <span class="mt-1.5 block max-w-sm text-sm leading-relaxed text-[#6B7D82]">
                        Coba gunakan kata kunci, kategori, atau jenis produk lainnya.
                    </span>

                    @if ($hasActiveFilter)
                        <a href="{{ route('marketplace.index') }}"
                            class="mt-6 inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#08BDB5] to-[#087F83] px-6 py-2.5 text-sm font-bold text-white shadow-md shadow-[#08BDB5]/25 transition hover:-translate-y-0.5 hover:from-[#087F83] hover:to-[#044B4E]">
                            Reset Filter
                        </a>
                    @endif
                </div>

            @else

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

                    @foreach ($products as $product)
                        @php
                            $primaryImage =
                                $product->images->firstWhere('is_primary', true)
                                ?? $product->images->first();

                            $availableStock = $product->available_stock;

                            $typeDotClass = match ($product->type) {
                                'goods' => 'bg-[#08BDB5]',
                                'service' => 'bg-sky-500',
                                'bundle' => 'bg-[#087F83]',
                                default => 'bg-[#9AA8AB]',
                            };
                        @endphp

                        <div class="gx-reveal h-full" style="transition-delay: {{ ($loop->index % 4) * 80 }}ms">
                            <a href="{{ route('marketplace.show', $product->slug) }}"
                                class="group flex h-full flex-col overflow-hidden rounded-[1.75rem] border border-[#E7ECEC] bg-white p-3 transition-all duration-300 hover:-translate-y-1.5 hover:border-[#C6EAE4] hover:shadow-2xl hover:shadow-[#087F83]/[0.12]">

                                {{-- Gambar Produk --}}
                                <div class="relative aspect-square w-full overflow-hidden rounded-[1.25rem] bg-[#F4F7F7]">

                                    @if ($primaryImage)
                                        <img src="{{ asset('storage/' . $primaryImage->image_path) }}" alt="{{ $product->name }}"
                                            loading="lazy"
                                            class="h-full w-full object-cover transition duration-500 group-hover:scale-110"
                                            onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">
                                        <div class="hidden h-full w-full flex-col items-center justify-center gap-1.5 text-[#9AA8AB]">
                                            <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                                <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                                                <circle cx="9" cy="9" r="2" />
                                                <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                            </svg>
                                            <span class="text-[11px] font-medium">Tidak Ada Gambar</span>
                                        </div>
                                    @else
                                        <div class="flex h-full w-full flex-col items-center justify-center gap-1.5 text-[#9AA8AB]">
                                            <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                                <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                                                <circle cx="9" cy="9" r="2" />
                                                <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                            </svg>
                                            <span class="text-[11px] font-medium">Tidak Ada Gambar</span>
                                        </div>
                                    @endif

                                    {{-- Gradien halus saat hover --}}
                                    <div
                                        class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#044B4E]/40 via-transparent to-transparent opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                                    </div>

                                    {{-- Label Jenis Produk --}}
                                    @if (isset($typeLabels[$product->type]))
                                        <span
                                            class="absolute left-2.5 top-2.5 inline-flex items-center gap-1.5 rounded-full bg-white/95 px-2.5 py-1 text-[11px] font-bold text-[#182B30] shadow-sm backdrop-blur-sm">
                                            <span class="h-1.5 w-1.5 rounded-full {{ $typeDotClass }}"></span>
                                            {{ $typeLabels[$product->type] }}
                                        </span>
                                    @endif

                                    {{-- Pill "Lihat detail" muncul saat hover --}}
                                    <span
                                        class="absolute inset-x-3 bottom-3 translate-y-3 rounded-full bg-white/95 py-2 text-center text-xs font-extrabold text-[#087F83] opacity-0 shadow-lg backdrop-blur-sm transition-all duration-300 group-hover:translate-y-0 group-hover:opacity-100">
                                        Lihat detail
                                    </span>

                                </div>

                                {{-- Informasi Produk --}}
                                <div class="flex flex-1 flex-col px-1.5 pb-1 pt-3.5">

                                    <span class="block truncate text-[11px] font-bold uppercase tracking-[0.06em] text-[#087F83]">
                                        {{ $product->category->name ?? 'Tanpa Kategori' }}
                                    </span>

                                    <h3
                                        class="mt-1 line-clamp-2 text-sm font-bold leading-snug text-[#182B30] transition group-hover:text-[#087F83]">
                                        {{ $product->name }}
                                    </h3>

                                    {{-- Nama Toko --}}
                                    <div class="mt-2 flex items-center gap-1.5 text-xs text-[#89999C]">
                                        <svg class="h-3.5 w-3.5 shrink-0 text-[#9AA8AB]" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7" />
                                            <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8" />
                                            <path d="M2 7h20" />
                                        </svg>
                                        <span class="truncate font-medium">
                                            {{ $product->store?->store_name ?? 'Toko Gradexia' }}
                                        </span>
                                    </div>

                                    {{-- Rating & Stok --}}
                                    <div class="mb-3.5 mt-2.5 flex flex-wrap items-center justify-between gap-2 text-xs">
                                        <div class="flex items-center gap-1">
                                            @if ($product->product_reviews_count > 0)
                                                <svg class="h-3.5 w-3.5 shrink-0 fill-amber-400 text-amber-400" viewBox="0 0 24 24">
                                                    <path
                                                        d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                                                </svg>
                                                <span class="font-bold text-[#182B30]">
                                                    {{ number_format($product->product_reviews_avg_rating, 1) }}
                                                </span>
                                                <span class="text-[#89999C]">
                                                    ({{ $product->product_reviews_count }})
                                                </span>
                                            @else
                                                <span class="font-medium text-[#9AA8AB]">
                                                    Belum ada ulasan
                                                </span>
                                            @endif
                                        </div>

                                        @if ($product->type === 'service')
                                            <span class="inline-flex items-center gap-1 font-semibold text-sky-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-sky-500"></span>
                                                Tersedia
                                            </span>
                                        @elseif ($availableStock > 0)
                                            <span class="inline-flex items-center gap-1 font-semibold text-[#087F83]">
                                                <span class="h-1.5 w-1.5 rounded-full bg-[#08BDB5]"></span>
                                                {{ $availableStock }} {{ $product->type === 'bundle' ? 'paket' : 'unit' }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 font-semibold text-red-600">
                                                <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                                Stok habis
                                            </span>
                                        @endif
                                    </div>

                                    {{-- Harga & Tombol Bulat --}}
                                    <div class="mt-auto flex items-center justify-between gap-2 border-t border-[#F0F4F4] pt-3.5">
                                        <span class="truncate text-base font-extrabold text-[#182B30]">
                                            Rp{{ number_format($product->price, 0, ',', '.') }}
                                        </span>

                                        <span
                                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-[#08BDB5] to-[#087F83] text-white shadow-md shadow-[#08BDB5]/25 transition-all group-hover:scale-110 group-hover:from-[#087F83] group-hover:to-[#044B4E]">
                                            <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M5 12h14" />
                                                <path d="m12 5 7 7-7 7" />
                                            </svg>
                                        </span>
                                    </div>

                                </div>
                            </a>
                        </div>
                    @endforeach

                </div>

                {{-- Pagination --}}
                @if ($products->hasPages())
                    <div class="mt-8 rounded-[1.75rem] border border-[#E7ECEC] bg-white px-5 py-4">
                        {{ $products->withQueryString()->links() }}
                    </div>
                @endif

            @endif

        </section>

        {{-- ================================================================ --}}
        {{-- BAND PARALLAX --}}
        {{-- ================================================================ --}}
        <section data-parallax-host class="gx-reveal relative isolate overflow-hidden rounded-[2rem] bg-[#044B4E]">
            <img data-parallax="0.16" data-scale="1.35" src="{{ $img['hero'] }}" alt="" aria-hidden="true" loading="lazy"
                referrerpolicy="no-referrer"
                class="absolute inset-0 -z-10 h-full w-full object-cover opacity-30 mix-blend-luminosity"
                onerror="this.style.display='none'">
            <div class="absolute inset-0 -z-10"
                style="background: linear-gradient(120deg, rgba(4,75,78,.95) 0%, rgba(8,127,131,.85) 55%, rgba(8,189,181,.55) 100%);">
            </div>
            <div data-parallax="-0.25"
                class="pointer-events-none absolute -right-16 -top-16 -z-10 h-72 w-72 rounded-full bg-[#C2FBF8]/25 blur-3xl">
            </div>

            <div
                class="relative flex flex-col items-start justify-between gap-6 px-7 py-12 sm:px-12 sm:py-16 md:flex-row md:items-center">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#C2FBF8]">Dari mahasiswa, untuk
                        mahasiswa</span>
                    <h2 class="font-heading mt-2 max-w-xl text-3xl font-extrabold leading-tight text-white sm:text-4xl">
                        <span data-count="{{ $totalProducts }}">{{ $totalProducts }}</span> produk &amp; layanan siap kamu
                        jelajahi.
                    </h2>
                    <p class="mt-3 max-w-md text-sm text-white/80">
                        Cari yang kamu butuhkan, tanya langsung ke penjual, dan belanja hemat di lingkungan kampus.
                    </p>
                </div>
                <a href="#gx-hero"
                    class="inline-flex shrink-0 items-center gap-2 rounded-full bg-white px-7 py-3.5 text-sm font-extrabold text-[#087F83] shadow-xl shadow-[#022b2d]/25 transition hover:-translate-y-0.5 hover:bg-[#E8F8F6]">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 19V5" />
                        <path d="m5 12 7-7 7 7" />
                    </svg>
                    <span>Kembali ke atas</span>
                </a>
            </div>
        </section>

        {{-- ================================================================ --}}
        {{-- TRUST STRIP --}}
        {{-- ================================================================ --}}
        <section class="gx-reveal rounded-[1.75rem] border border-[#E7ECEC] bg-white px-6 py-6">
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">

                <div class="flex items-center gap-3.5">
                    <div
                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-[#E8F8F6] to-[#D8F1ED] text-[#087F83]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <span class="block text-sm font-bold leading-tight text-[#182B30]">Komunitas Terverifikasi</span>
                        <span class="mt-0.5 block text-xs text-[#89999C]">Sesama mahasiswa Gradexia</span>
                    </div>
                </div>

                <div class="flex items-center gap-3.5">
                    <div
                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-[#E8F8F6] to-[#D8F1ED] text-[#087F83]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                            <path d="M3 6h18" />
                            <path d="M16 10a4 4 0 0 1-8 0" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <span class="block text-sm font-bold leading-tight text-[#182B30]">Barang &amp; Jasa</span>
                        <span class="mt-0.5 block text-xs text-[#89999C]">Termasuk paket bundle hemat</span>
                    </div>
                </div>

                <div class="flex items-center gap-3.5">
                    <div
                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-[#E8F8F6] to-[#D8F1ED] text-[#087F83]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <span class="block text-sm font-bold leading-tight text-[#182B30]">Chat Langsung</span>
                        <span class="mt-0.5 block text-xs text-[#89999C]">Tanya detail ke penjual</span>
                    </div>
                </div>

                <div class="flex items-center gap-3.5">
                    <div
                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-[#E8F8F6] to-[#D8F1ED] text-[#087F83]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                            stroke-linecap="round" stroke-linejoin="round">
                            <polygon
                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <span class="block text-sm font-bold leading-tight text-[#182B30]">Ulasan Transparan</span>
                        <span class="mt-0.5 block text-xs text-[#89999C]">Rating asli dari pembeli</span>
                    </div>
                </div>

            </div>
        </section>

    </div>

    {{-- ================================================================ --}}
    {{-- SCRIPT: dropdown, parallax, reveal, mouse-follow, count-up --}}
    {{-- ================================================================ --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            /* ---------- Custom Dropdown ---------- */
            const dropdowns = Array.from(document.querySelectorAll('[data-dropdown]'));

            if (dropdowns.length) {
                const activeTriggerClasses = ['border-[#08BDB5]', 'bg-white', 'ring-4', 'ring-[#08BDB5]/15'];
                const inactiveTriggerClasses = ['border-[#E2EAEA]', 'bg-[#F8FAFA]'];
                const openMenuClasses = ['opacity-100', 'scale-100', 'pointer-events-auto', 'visible'];
                const closedMenuClasses = ['opacity-0', 'scale-95', 'pointer-events-none', 'invisible'];

                function closeDropdown(dd) {
                    const trigger = dd.querySelector('[data-dropdown-trigger]');
                    const menu = dd.querySelector('[data-dropdown-menu]');
                    const chevron = dd.querySelector('[data-dropdown-chevron]');

                    trigger.setAttribute('aria-expanded', 'false');
                    trigger.classList.remove(...activeTriggerClasses);
                    trigger.classList.add(...inactiveTriggerClasses);
                    menu.classList.remove(...openMenuClasses);
                    menu.classList.add(...closedMenuClasses);
                    chevron?.classList.remove('rotate-180', 'text-[#087F83]');
                }

                function openDropdown(dd) {
                    dropdowns.forEach(function (other) {
                        if (other !== dd) closeDropdown(other);
                    });

                    const trigger = dd.querySelector('[data-dropdown-trigger]');
                    const menu = dd.querySelector('[data-dropdown-menu]');
                    const chevron = dd.querySelector('[data-dropdown-chevron]');

                    trigger.setAttribute('aria-expanded', 'true');
                    trigger.classList.remove(...inactiveTriggerClasses);
                    trigger.classList.add(...activeTriggerClasses);
                    menu.classList.remove(...closedMenuClasses);
                    menu.classList.add(...openMenuClasses);
                    chevron?.classList.add('rotate-180', 'text-[#087F83]');
                }

                dropdowns.forEach(function (dd) {
                    const trigger = dd.querySelector('[data-dropdown-trigger]');
                    const input = dd.querySelector('[data-dropdown-input]');
                    const labelEl = dd.querySelector('[data-dropdown-label]');
                    const dotEl = dd.querySelector('[data-dropdown-dot]');
                    const options = dd.querySelectorAll('[data-dropdown-option]');

                    trigger.addEventListener('click', function () {
                        const isOpen = trigger.getAttribute('aria-expanded') === 'true';
                        if (isOpen) {
                            closeDropdown(dd);
                        } else {
                            openDropdown(dd);
                        }
                    });

                    options.forEach(function (opt) {
                        opt.addEventListener('click', function () {
                            const value = opt.dataset.value ?? '';
                            const label = opt.dataset.label ?? '';
                            const dotClass = opt.dataset.dot ?? '';

                            input.value = value;
                            labelEl.textContent = label;

                            if (dotEl && dotClass) {
                                dotEl.className = `h-2 w-2 shrink-0 rounded-full ${dotClass}${value === '' ? ' hidden' : ''}`;
                            }

                            options.forEach(function (item) {
                                const isActive = item === opt;
                                const check = item.querySelector('[data-dropdown-check]');
                                item.setAttribute('aria-selected', isActive ? 'true' : 'false');
                                item.classList.toggle('bg-[#E8F8F6]', isActive);
                                item.classList.toggle('font-bold', isActive);
                                item.classList.toggle('text-[#087F83]', isActive);
                                item.classList.toggle('font-medium', !isActive);
                                item.classList.toggle('text-[#52666A]', !isActive);
                                item.classList.toggle('hover:bg-[#F4F7F7]', !isActive);
                                item.classList.toggle('hover:text-[#182B30]', !isActive);
                                check?.classList.toggle('hidden', !isActive);
                            });

                            closeDropdown(dd);
                            trigger.focus();
                        });
                    });
                });

                document.addEventListener('click', function (e) {
                    dropdowns.forEach(function (dd) {
                        if (!dd.contains(e.target)) closeDropdown(dd);
                    });
                });

                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape') {
                        dropdowns.forEach(closeDropdown);
                    }
                });
            }

            /* ---------- Parallax on scroll ---------- */
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const layers = Array.from(document.querySelectorAll('[data-parallax]'));
            let ticking = false;

            function updateParallax() {
                const vh = window.innerHeight;

                layers.forEach(function (el) {
                    const host = el.closest('[data-parallax-host]') || el.parentElement;
                    const rect = host.getBoundingClientRect();

                    // Lewati layer yang jauh di luar layar
                    if (rect.bottom < -250 || rect.top > vh + 250) return;

                    const speed = parseFloat(el.dataset.parallax) || 0.1;
                    const scale = parseFloat(el.dataset.scale) || 1;
                    const offset = rect.top + rect.height / 2 - vh / 2;

                    let shift = -offset * speed;

                    // Untuk gambar ber-scale: batasi pergeseran supaya tepi tidak terlihat
                    if (scale > 1) {
                        const maxShift = (rect.height * (scale - 1)) / 2;
                        shift = Math.max(-maxShift, Math.min(maxShift, shift));
                    }

                    el.style.transform = `translate3d(0, ${shift.toFixed(1)}px, 0)` + (scale > 1 ? ` scale(${scale})` : '');
                });

                ticking = false;
            }

            function requestTick() {
                if (!ticking) {
                    ticking = true;
                    window.requestAnimationFrame(updateParallax);
                }
            }

            if (!reduceMotion && layers.length) {
                updateParallax();
                window.addEventListener('scroll', requestTick, { passive: true });
                window.addEventListener('resize', requestTick);
            } else {
                // Tanpa animasi: tetap skala gambar agar tepi tertutup
                layers.forEach(function (el) {
                    const scale = parseFloat(el.dataset.scale) || 1;
                    if (scale > 1) el.style.transform = `scale(${scale})`;
                });
            }

            /* ---------- Mouse-follow pada hero ---------- */
            const hero = document.getElementById('gx-hero');
            if (hero && !reduceMotion && window.matchMedia('(hover: hover)').matches) {
                hero.addEventListener('mousemove', function (e) {
                    const r = hero.getBoundingClientRect();
                    const x = ((e.clientX - r.left) / r.width - 0.5) * 2;
                    const y = ((e.clientY - r.top) / r.height - 0.5) * 2;
                    hero.style.setProperty('--mx', x.toFixed(3));
                    hero.style.setProperty('--my', y.toFixed(3));
                });
                hero.addEventListener('mouseleave', function () {
                    hero.style.setProperty('--mx', 0);
                    hero.style.setProperty('--my', 0);
                });
            }

            /* ---------- Scroll reveal ---------- */
            const revealEls = document.querySelectorAll('.gx-reveal');
            if ('IntersectionObserver' in window && !reduceMotion) {
                const io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-in');
                            io.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
                revealEls.forEach(function (el) { io.observe(el); });
            } else {
                revealEls.forEach(function (el) { el.classList.add('is-in'); });
            }

            /* ---------- Count-up angka ---------- */
            const counters = document.querySelectorAll('[data-count]');
            if (!reduceMotion && 'IntersectionObserver' in window) {
                const co = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (!entry.isIntersecting) return;
                        const el = entry.target;
                        const target = parseInt(el.dataset.count, 10);
                        co.unobserve(el);
                        if (isNaN(target) || target <= 0) return;

                        const duration = 1200;
                        const start = performance.now();
                        function step(now) {
                            const p = Math.min((now - start) / duration, 1);
                            const eased = 1 - Math.pow(1 - p, 3);
                            el.textContent = Math.round(target * eased).toLocaleString('id-ID');
                            if (p < 1) requestAnimationFrame(step);
                        }
                        requestAnimationFrame(step);
                    });
                }, { threshold: 0.5 });
                counters.forEach(function (el) { co.observe(el); });
            }
        });
    </script>

@endsection