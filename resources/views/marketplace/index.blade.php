@extends('layouts.marketplace')

@section('title', 'Gradexia — Marketplace Mahasiswa Politeknik Caltex Riau')

@push('styles')
    <style>
        .gx-reveal {
            opacity: 0;
            transform: translate3d(0, 16px, 0);
            transition: opacity 0.55s cubic-bezier(0.22, 1, 0.36, 1), transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .gx-reveal.is-in {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }

        [data-parallax] {
            will-change: transform;
        }

        @media (prefers-reduced-motion: reduce) {
            .gx-reveal {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }

            [data-parallax] {
                transform: none !important;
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

        $selectedCategory = $categories->first(fn($c) => (string) $c->id === (string) request('category'));
        $selectedProgram = $studyPrograms->first(fn($p) => (string) $p->id === (string) request('study_program'));
        $typeLabels = [
            'goods' => 'Barang',
            'service' => 'Jasa',
            'bundle' => 'Bundle',
        ];
        $conditionLabels = [
            'new' => 'Baru',
            'used' => 'Bekas',
        ];

        $sectionTitle = match (true) {
            filled(request('search')) => 'Hasil untuk "' . request('search') . '"',
            $selectedCategory !== null => $selectedCategory->name,
            filled(request('type')) && isset($typeLabels[request('type')]) => 'Kategori ' . $typeLabels[request('type')],
            default => 'Katalog Terbaru',
        };
    @endphp

    {{-- HERO SECTION (Hanya tampil saat tanpa filter agar hasil pencarian langsung terlihat) --}}
    @unless ($hasActiveFilter)
        <section data-parallax-host
            class="relative overflow-hidden border-b border-[#E1EAEA] bg-[#0F2C30] text-white">

            {{-- Layered architectural grid (parallax layer 1) --}}
            <div data-parallax="0.16"
                class="pointer-events-none absolute inset-0 opacity-[0.14]"
                style="background-image: linear-gradient(to right, rgba(255,255,255,0.22) 1px, transparent 1px), linear-gradient(to bottom, rgba(255,255,255,0.22) 1px, transparent 1px); background-size: 56px 56px;">
            </div>

            {{-- Subtle geometric arcs (parallax layer 2) --}}
            <svg data-parallax="0.28" aria-hidden="true"
                class="pointer-events-none absolute -right-24 -top-24 h-[460px] w-[460px] opacity-30"
                viewBox="0 0 400 400" fill="none">
                <circle cx="240" cy="160" r="190" stroke="#19C6BE" stroke-width="1" />
                <circle cx="240" cy="160" r="135" stroke="#19C6BE" stroke-width="1" stroke-dasharray="4 8" />
                <circle cx="240" cy="160" r="82" stroke="#FFFFFF" stroke-width="1" stroke-opacity="0.4" />
            </svg>

            <div class="relative mx-auto grid max-w-7xl grid-cols-1 items-center gap-10 px-4 py-12 sm:px-6 sm:py-16 lg:grid-cols-12 lg:px-8 lg:py-20">
                <div class="lg:col-span-7">
                    <div
                        class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-[11px] font-semibold tracking-wide text-[#B9F2EE]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#19C6BE]"></span>
                        Campus Exchange · Politeknik Caltex Riau
                    </div>

                    <h1
                        class="mt-5 font-heading text-3xl font-extrabold leading-[1.12] tracking-tight text-white sm:text-5xl">
                        Jual beli kebutuhan kuliah antar mahasiswa, lebih rapi dan tepercaya.
                    </h1>

                    <p class="mt-4 max-w-xl text-sm leading-relaxed text-[#C4DCDB] sm:text-base">
                        Temukan buku bekas, perangkat praktikum, jasa desain, hingga perlengkapan kos dalam satu katalog.
                        Identitas terverifikasi email kampus &amp; KTM, janjian COD langsung di area ramai kampus.
                    </p>

                    <div class="mt-7 flex flex-wrap items-center gap-3">
                        <a href="#katalog"
                            class="inline-flex h-11 items-center gap-2 rounded-lg bg-[#19C6BE] px-5 text-sm font-bold text-[#0A2528] transition hover:bg-[#36D6CE]">
                            Jelajahi Katalog
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14" />
                                <path d="m12 5 7 7-7 7" />
                            </svg>
                        </a>

                        @auth
                            @if (auth()->user()->store)
                                <a href="{{ route('account.products.create') }}"
                                    class="inline-flex h-11 items-center gap-2 rounded-lg border border-white/25 bg-white/5 px-5 text-sm font-semibold text-white transition hover:bg-white/15">
                                    + Pasang Listing
                                </a>
                            @else
                                <a href="{{ route('account.store.create') }}"
                                    class="inline-flex h-11 items-center gap-2 rounded-lg border border-white/25 bg-white/5 px-5 text-sm font-semibold text-white transition hover:bg-white/15">
                                    Buka Toko Gratis
                                </a>
                            @endif
                        @else
                            <a href="{{ route('register') }}"
                                class="inline-flex h-11 items-center gap-2 rounded-lg border border-white/25 bg-white/5 px-5 text-sm font-semibold text-white transition hover:bg-white/15">
                                Mulai Jualan Gratis
                            </a>
                        @endauth
                    </div>

                    {{-- Real Database Metrics --}}
                    <dl class="mt-9 flex flex-wrap items-center gap-x-8 gap-y-4 border-t border-white/15 pt-6">
                        <div>
                            <dt class="text-[11px] font-medium uppercase tracking-wider text-[#9BBAB9]">Listing Aktif</dt>
                            <dd class="mt-0.5 font-heading text-2xl font-extrabold tabular-nums text-white"
                                data-count="{{ $stats['products'] }}">{{ number_format($stats['products'], 0, ',', '.') }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-medium uppercase tracking-wider text-[#9BBAB9]">Kategori</dt>
                            <dd class="mt-0.5 font-heading text-2xl font-extrabold tabular-nums text-white"
                                data-count="{{ $stats['categories'] }}">{{ number_format($stats['categories'], 0, ',', '.') }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-medium uppercase tracking-wider text-[#9BBAB9]">Transaksi Selesai</dt>
                            <dd class="mt-0.5 font-heading text-2xl font-extrabold tabular-nums text-white"
                                data-count="{{ $stats['completed_orders'] }}">{{ number_format($stats['completed_orders'], 0, ',', '.') }}</dd>
                        </div>
                    </dl>
                </div>

                {{-- Right Editorial Type Navigator (Clean, Zero Unsplash Dependency) --}}
                <div data-parallax="-0.08" class="grid grid-cols-1 gap-3 sm:grid-cols-3 lg:col-span-5 lg:grid-cols-1">
                    <a href="{{ route('marketplace.index', ['type' => 'goods']) }}"
                        class="group flex items-center justify-between gap-4 rounded-xl border border-white/15 bg-white/[0.06] p-4 backdrop-blur-sm transition hover:border-[#19C6BE]/60 hover:bg-white/[0.11]">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#7EE8E2]">Barang Kampus</p>
                            <p class="mt-1 text-sm font-semibold text-white">Buku kuliah, elektronik &amp; perlengkapan kos</p>
                        </div>
                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white/10 text-white transition group-hover:bg-[#19C6BE] group-hover:text-[#0A2528]">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M5 12h14" />
                                <path d="m12 5 7 7-7 7" />
                            </svg>
                        </span>
                    </a>

                    <a href="{{ route('marketplace.index', ['type' => 'service']) }}"
                        class="group flex items-center justify-between gap-4 rounded-xl border border-white/15 bg-white/[0.06] p-4 backdrop-blur-sm transition hover:border-[#19C6BE]/60 hover:bg-white/[0.11]">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#7EE8E2]">Layanan &amp; Jasa</p>
                            <p class="mt-1 text-sm font-semibold text-white">Desain, fotografi, cetak &amp; bantuan teknis</p>
                        </div>
                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white/10 text-white transition group-hover:bg-[#19C6BE] group-hover:text-[#0A2528]">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M5 12h14" />
                                <path d="m12 5 7 7-7 7" />
                            </svg>
                        </span>
                    </a>

                    <a href="{{ route('marketplace.index', ['type' => 'bundle']) }}"
                        class="group flex items-center justify-between gap-4 rounded-xl border border-white/15 bg-white/[0.06] p-4 backdrop-blur-sm transition hover:border-[#19C6BE]/60 hover:bg-white/[0.11]">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#7EE8E2]">Paket Bundle</p>
                            <p class="mt-1 text-sm font-semibold text-white">Gabungan kebutuhan praktikum lebih hemat</p>
                        </div>
                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white/10 text-white transition group-hover:bg-[#19C6BE] group-hover:text-[#0A2528]">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M5 12h14" />
                                <path d="m12 5 7 7-7 7" />
                            </svg>
                        </span>
                    </a>
                </div>
            </div>
        </section>
    @endunless

    {{-- MAIN CATALOG CONTAINER --}}
    <div id="katalog" class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-10">

        {{-- Browse Categories Strip (saat tidak ada filter) --}}
        @if (!$hasActiveFilter && $categories->isNotEmpty())
            <section class="mb-9 gx-reveal">
                <div class="mb-4 flex items-end justify-between gap-4">
                    <div>
                        <h2 class="font-heading text-lg font-bold tracking-tight text-[#16272B] sm:text-xl">
                            Jelajahi Kategori
                        </h2>
                        <p class="mt-0.5 text-xs text-[#6E8286]">Pilih kategori sesuai kebutuhan kuliah atau kosmu.</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2.5 sm:grid-cols-3 lg:grid-cols-5">
                    @foreach ($categories as $category)
                        <a href="{{ route('marketplace.index', ['category' => $category->id]) }}"
                            class="group flex items-center justify-between gap-3 rounded-xl border border-[#E2EAEA] bg-white px-4 py-3.5 transition hover:border-[#087F83]/50 hover:bg-[#F4FBFA]">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-[#16272B] group-hover:text-[#087F83]">
                                    {{ $category->name }}
                                </p>
                                <p class="mt-0.5 text-[11px] tabular-nums text-[#7C9094]">
                                    {{ $category->products_count }} listing
                                </p>
                            </div>
                            <svg class="h-4 w-4 shrink-0 text-[#A0B1B4] transition group-hover:translate-x-0.5 group-hover:text-[#087F83]"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- FILTER & SORT TOOLBAR (F-01 Lengkap) --}}
        <section class="mb-6 rounded-xl border border-[#E2EAEA] bg-white p-4 sm:p-5">
            <div class="flex flex-col justify-between gap-3 border-b border-[#EEF2F2] pb-4 sm:flex-row sm:items-center">
                <div>
                    <h2 class="font-heading text-xl font-bold tracking-tight text-[#16272B]">
                        {{ $sectionTitle }}
                    </h2>
                    <p class="mt-0.5 text-xs text-[#6E8286]">
                        Menampilkan <strong class="font-semibold tabular-nums text-[#16272B]">{{ $products->total() }}</strong>
                        listing tersedia di kampus.
                    </p>
                </div>

                @if ($hasActiveFilter)
                    <a href="{{ route('marketplace.index') }}"
                        class="inline-flex w-fit items-center gap-1.5 rounded-lg border border-[#DCE5E5] bg-[#F6F9F9] px-3 py-1.5 text-xs font-semibold text-[#4B6166] transition hover:border-[#DC5555]/40 hover:bg-[#FDF1F1] hover:text-[#B83B3B]">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                        Reset Semua Filter
                    </a>
                @endif
            </div>

            <form action="{{ route('marketplace.index') }}" method="GET"
                class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-12">
                @if (request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif

                {{-- Jenis --}}
                <div class="lg:col-span-2">
                    <label for="f-type" class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-[#768A8E]">Jenis</label>
                    <select id="f-type" name="type"
                        class="h-9 w-full rounded-lg border border-[#D8E2E2] bg-[#F9FBFB] px-2.5 text-xs font-medium text-[#16272B] outline-none focus:border-[#087F83]">
                        <option value="">Semua Jenis</option>
                        <option value="goods" @selected(request('type') === 'goods')>Barang</option>
                        <option value="service" @selected(request('type') === 'service')>Jasa</option>
                        <option value="bundle" @selected(request('type') === 'bundle')>Bundle</option>
                    </select>
                </div>

                {{-- Kategori --}}
                <div class="lg:col-span-2">
                    <label for="f-category" class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-[#768A8E]">Kategori</label>
                    <select id="f-category" name="category"
                        class="h-9 w-full rounded-lg border border-[#D8E2E2] bg-[#F9FBFB] px-2.5 text-xs font-medium text-[#16272B] outline-none focus:border-[#087F83]">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Kondisi --}}
                <div class="lg:col-span-2">
                    <label for="f-condition" class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-[#768A8E]">Kondisi</label>
                    <select id="f-condition" name="condition"
                        class="h-9 w-full rounded-lg border border-[#D8E2E2] bg-[#F9FBFB] px-2.5 text-xs font-medium text-[#16272B] outline-none focus:border-[#087F83]">
                        <option value="">Semua Kondisi</option>
                        <option value="new" @selected(request('condition') === 'new')>Baru</option>
                        <option value="used" @selected(request('condition') === 'used')>Bekas</option>
                    </select>
                </div>

                {{-- Program Studi Target --}}
                <div class="lg:col-span-2">
                    <label for="f-prodi" class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-[#768A8E]">Prodi</label>
                    <select id="f-prodi" name="study_program"
                        class="h-9 w-full rounded-lg border border-[#D8E2E2] bg-[#F9FBFB] px-2.5 text-xs font-medium text-[#16272B] outline-none focus:border-[#087F83]">
                        <option value="">Semua Prodi</option>
                        @foreach ($studyPrograms as $program)
                            <option value="{{ $program->id }}" @selected((string) request('study_program') === (string) $program->id)>
                                {{ $program->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Harga Min / Max --}}
                <div class="grid grid-cols-2 gap-2 lg:col-span-2">
                    <div>
                        <label for="f-min" class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-[#768A8E]">Min Rp</label>
                        <input id="f-min" type="number" name="min_price" min="0" value="{{ request('min_price') }}"
                            placeholder="0"
                            class="h-9 w-full rounded-lg border border-[#D8E2E2] bg-[#F9FBFB] px-2.5 text-xs text-[#16272B] outline-none focus:border-[#087F83]">
                    </div>
                    <div>
                        <label for="f-max" class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-[#768A8E]">Max Rp</label>
                        <input id="f-max" type="number" name="max_price" min="0" value="{{ request('max_price') }}"
                            placeholder="∞"
                            class="h-9 w-full rounded-lg border border-[#D8E2E2] bg-[#F9FBFB] px-2.5 text-xs text-[#16272B] outline-none focus:border-[#087F83]">
                    </div>
                </div>

                {{-- Urutkan + Tombol Terapkan --}}
                <div class="flex items-end gap-2 lg:col-span-2">
                    <div class="min-w-0 flex-1">
                        <label for="f-sort" class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-[#768A8E]">Urutkan</label>
                        <select id="f-sort" name="sort"
                            class="h-9 w-full rounded-lg border border-[#D8E2E2] bg-[#F9FBFB] px-2 text-xs font-medium text-[#16272B] outline-none focus:border-[#087F83]">
                            <option value="latest" @selected($sort === 'latest')>Terbaru</option>
                            <option value="price_asc" @selected($sort === 'price_asc')>Termurah</option>
                            <option value="price_desc" @selected($sort === 'price_desc')>Termahal</option>
                            <option value="rating" @selected($sort === 'rating')>Rating</option>
                        </select>
                    </div>
                    <button type="submit"
                        class="h-9 shrink-0 rounded-lg bg-[#087F83] px-3.5 text-xs font-semibold text-white transition hover:bg-[#06686C]">
                        Filter
                    </button>
                </div>
            </form>

            {{-- Active Filter Chips --}}
            @if ($hasActiveFilter)
                <div class="mt-3 flex flex-wrap items-center gap-1.5 border-t border-[#F0F4F4] pt-3">
                    @if (filled(request('search')))
                        <span class="rounded-md bg-[#E8F8F6] px-2.5 py-1 text-[11px] font-semibold text-[#087F83]">
                            Cari: {{ request('search') }}
                        </span>
                    @endif
                    @if ($selectedCategory)
                        <span class="rounded-md bg-[#E8F8F6] px-2.5 py-1 text-[11px] font-semibold text-[#087F83]">
                            {{ $selectedCategory->name }}
                        </span>
                    @endif
                    @if (filled(request('type')) && isset($typeLabels[request('type')]))
                        <span class="rounded-md bg-[#E8F8F6] px-2.5 py-1 text-[11px] font-semibold text-[#087F83]">
                            {{ $typeLabels[request('type')] }}
                        </span>
                    @endif
                    @if (filled(request('condition')) && isset($conditionLabels[request('condition')]))
                        <span class="rounded-md bg-[#E8F8F6] px-2.5 py-1 text-[11px] font-semibold text-[#087F83]">
                            Kondisi: {{ $conditionLabels[request('condition')] }}
                        </span>
                    @endif
                    @if ($selectedProgram)
                        <span class="rounded-md bg-[#E8F8F6] px-2.5 py-1 text-[11px] font-semibold text-[#087F83]">
                            Prodi: {{ $selectedProgram->name }}
                        </span>
                    @endif
                </div>
            @endif
        </section>

        {{-- PRODUCT GRID --}}
        @if ($products->isEmpty())
            <div class="rounded-xl border border-dashed border-[#CFDADA] bg-white px-6 py-16 text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-[#EDF5F5] text-[#087F83]">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                </div>
                <h3 class="mt-4 font-heading text-lg font-bold text-[#16272B]">
                    Belum ada produk yang cocok
                </h3>
                <p class="mx-auto mt-1.5 max-w-md text-sm text-[#6E8286]">
                    Coba ubah kata kunci atau reset filter yang sedang aktif. Kamu juga bisa menjadi mahasiswa pertama yang menawarkan barang di kategori ini.
                </p>
                <div class="mt-6 flex flex-wrap justify-center gap-2.5">
                    @if ($hasActiveFilter)
                        <a href="{{ route('marketplace.index') }}"
                            class="inline-flex h-10 items-center rounded-lg border border-[#D4E0E0] bg-white px-4 text-sm font-semibold text-[#16272B] hover:border-[#087F83] hover:text-[#087F83]">
                            Lihat Semua Produk
                        </a>
                    @endif
                    @auth
                        <a href="{{ auth()->user()->store ? route('account.products.create') : route('account.store.create') }}"
                            class="inline-flex h-10 items-center rounded-lg bg-[#087F83] px-4 text-sm font-semibold text-white hover:bg-[#06686C]">
                            Mulai Jual Barang
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                            class="inline-flex h-10 items-center rounded-lg bg-[#087F83] px-4 text-sm font-semibold text-white hover:bg-[#06686C]">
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
                        $isFav = in_array($product->id, $favoriteProductIds, true);
                    @endphp

                    <article
                        class="group flex h-full flex-col overflow-hidden rounded-xl border border-[#E2EAEA] bg-white transition duration-200 hover:-translate-y-0.5 hover:border-[#087F83]/45 hover:shadow-md hover:shadow-[#16272B]/[0.05]">

                        {{-- Thumbnail --}}
                        <div class="relative aspect-[4/3] overflow-hidden bg-[#EEF3F3]">
                            <a href="{{ route('marketplace.show', $product->slug) }}" class="block h-full w-full">
                                @if ($primaryImg)
                                    <img src="{{ asset('storage/' . $primaryImg->image_path) }}"
                                        alt="{{ $product->name }}" loading="lazy"
                                        class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03] {{ $isOutOfStock ? 'opacity-60 grayscale-[40%]' : '' }}">
                                @else
                                    <div
                                        class="flex h-full w-full flex-col items-center justify-center bg-[#EDF4F4] text-[#7F9498]">
                                        <svg class="h-8 w-8 opacity-60" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.6">
                                            <rect width="18" height="18" x="3" y="3" rx="2" />
                                            <circle cx="9" cy="9" r="2" />
                                            <path d="m21 15-3.09-3.09a2 2 0 0 0-2.82 0L6 21" />
                                        </svg>
                                        <span class="mt-1.5 text-[11px] font-medium">Tanpa foto</span>
                                    </div>
                                @endif
                            </a>

                            {{-- Top Left Badges: Type + Availability (F-02) --}}
                            <div class="pointer-events-none absolute left-2.5 top-2.5 flex flex-wrap gap-1">
                                <span
                                    class="rounded-md bg-white/95 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-[#087F83] shadow-sm">
                                    {{ $typeLabels[$product->type] ?? ucfirst($product->type) }}
                                </span>
                                @if ($isOutOfStock)
                                    <span class="rounded-md bg-[#16272B]/85 px-2 py-0.5 text-[10px] font-bold uppercase text-white">
                                        Habis
                                    </span>
                                @elseif ($isLowStock)
                                    <span class="rounded-md bg-[#FEF3DC] px-2 py-0.5 text-[10px] font-bold text-[#9A6513]">
                                        Sisa {{ $availableStock }}
                                    </span>
                                @endif
                            </div>

                            {{-- Wishlist Button --}}
                            @auth
                                <form action="{{ route('account.wishlist.toggle', $product) }}" method="POST"
                                    class="absolute right-2.5 top-2.5">
                                    @csrf
                                    <button type="submit" title="{{ $isFav ? 'Hapus dari Wishlist' : 'Simpan ke Wishlist' }}"
                                        aria-label="Wishlist"
                                        class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/95 shadow-sm transition hover:bg-white {{ $isFav ? 'text-[#DC5555]' : 'text-[#6A8085] hover:text-[#DC5555]' }}">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24"
                                            fill="{{ $isFav ? 'currentColor' : 'none' }}" stroke="currentColor"
                                            stroke-width="2">
                                            <path
                                                d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                                        </svg>
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" title="Masuk untuk simpan ke wishlist" aria-label="Masuk untuk wishlist"
                                    class="absolute right-2.5 top-2.5 flex h-8 w-8 items-center justify-center rounded-lg bg-white/95 text-[#6A8085] shadow-sm transition hover:bg-white hover:text-[#DC5555]">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path
                                            d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                                    </svg>
                                </a>
                            @endauth
                        </div>

                        {{-- Card Body --}}
                        <a href="{{ route('marketplace.show', $product->slug) }}"
                            class="flex flex-1 flex-col p-3.5 sm:p-4">
                            <div class="flex items-center justify-between gap-2 text-[11px] text-[#7A8F93]">
                                <span class="truncate">{{ $product->category?->name ?? 'Umum' }}</span>
                                @if ($product->type === 'goods' && $product->condition)
                                    <span class="shrink-0 font-semibold text-[#4E656A]">
                                        {{ $conditionLabels[$product->condition] ?? $product->condition }}
                                    </span>
                                @endif
                            </div>

                            <h3
                                class="mt-1.5 line-clamp-2 text-sm font-semibold leading-snug text-[#16272B] transition group-hover:text-[#087F83]">
                                {{ $product->name }}
                            </h3>

                            <p class="mt-2 font-heading text-base font-extrabold tabular-nums text-[#087F83] sm:text-lg">
                                Rp{{ number_format((float) $product->price, 0, ',', '.') }}
                            </p>

                            <div class="mt-auto flex items-center justify-between gap-2 border-t border-[#F0F4F4] pt-3 text-[11px] text-[#6B8085]">
                                <span class="inline-flex min-w-0 items-center gap-1">
                                    @if ($sellerVerified)
                                        <svg class="h-3.5 w-3.5 shrink-0 text-[#08BDB5]" viewBox="0 0 24 24"
                                            fill="currentColor" aria-label="Mahasiswa Terverifikasi">
                                            <path
                                                d="M12 2 4 5v6.09c0 5.05 3.41 9.76 8 10.91 4.59-1.15 8-5.86 8-10.91V5l-8-3Zm-1.1 14.3-3.5-3.5 1.4-1.4 2.1 2.1 4.7-4.7 1.4 1.4-6.1 6.1Z" />
                                        </svg>
                                    @endif
                                    <span class="truncate">{{ $product->store?->store_name ?? 'Toko Mahasiswa' }}</span>
                                </span>

                                @if ($ratingCount > 0)
                                    <span class="inline-flex shrink-0 items-center gap-0.5 font-semibold text-[#16272B]">
                                        <svg class="h-3 w-3 text-[#E9A23B]" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M12 2 15 9l7.5.6-5.7 5 1.7 7.4L12 18l-6.5 4 1.7-7.4-5.7-5L9 9l3-7Z" />
                                        </svg>
                                        {{ number_format($ratingAvg, 1) }}
                                    </span>
                                @else
                                    <span class="shrink-0 text-[10px] font-medium text-[#8FA1A5]">Baru</span>
                                @endif
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-8">
                {{ $products->links() }}
            </div>
        @endif

        {{-- 3-STEP SAFE CAMPUS TRANSACTION (Hanya di beranda tanpa filter) --}}
        @unless ($hasActiveFilter)
            <section class="mt-16 rounded-2xl border border-[#E2EAEA] bg-white p-6 sm:p-8 lg:p-10 gx-reveal">
                <div class="max-w-2xl">
                    <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#087F83]">Alur Transaksi Aman</p>
                    <h2 class="mt-1.5 font-heading text-2xl font-extrabold tracking-tight text-[#16272B]">
                        Jual beli tanpa ragu di lingkungan kampus
                    </h2>
                </div>

                <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-3">
                    <div class="border-l-2 border-[#087F83] pl-4">
                        <span class="font-heading text-xs font-extrabold tabular-nums text-[#087F83]">01</span>
                        <h3 class="mt-1 font-heading text-base font-bold text-[#16272B]">Cari &amp; Cek Identitas</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-[#62767B]">
                            Telusuri katalog tanpa perlu login. Penjual dengan lencana perisai telah terverifikasi email kampus dan KTM oleh admin.
                        </p>
                    </div>
                    <div class="border-l-2 border-[#08BDB5] pl-4">
                        <span class="font-heading text-xs font-extrabold tabular-nums text-[#087F83]">02</span>
                        <h3 class="mt-1 font-heading text-base font-bold text-[#16272B]">Chat &amp; Jadwalkan COD</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-[#62767B]">
                            Masuk saat siap bertransaksi. Hubungi penjual, pilih titik temu ramai seperti Kantin atau Perpustakaan di sela jadwal kuliah.
                        </p>
                    </div>
                    <div class="border-l-2 border-[#0F2C30] pl-4">
                        <span class="font-heading text-xs font-extrabold tabular-nums text-[#087F83]">03</span>
                        <h3 class="mt-1 font-heading text-base font-bold text-[#16272B]">Periksa, Bayar &amp; Ulas</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-[#62767B]">
                            Cek kondisi barang secara langsung saat meetup sebelum membayar. Setelah selesai, beri ulasan untuk membantu mahasiswa lain.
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
                }, { threshold: 0.1 });
                revealEls.forEach((el) => io.observe(el));
            } else {
                revealEls.forEach((el) => el.classList.add('is-in'));
            }

            // Layered scroll parallax on hero only
            const layers = Array.from(document.querySelectorAll('[data-parallax]'));
            if (!reduceMotion && layers.length) {
                let ticking = false;
                const update = () => {
                    const vh = window.innerHeight;
                    layers.forEach((el) => {
                        const host = el.closest('[data-parallax-host]') || el.parentElement;
                        const rect = host.getBoundingClientRect();
                        if (rect.bottom < -120 || rect.top > vh + 120) return;
                        const speed = parseFloat(el.dataset.parallax) || 0.1;
                        const offset = rect.top + rect.height / 2 - vh / 2;
                        const shift = Math.max(-60, Math.min(60, -offset * speed));
                        el.style.transform = `translate3d(0, ${shift.toFixed(1)}px, 0)`;
                    });
                    ticking = false;
                };
                update();
                window.addEventListener('scroll', () => {
                    if (!ticking) {
                        ticking = true;
                        requestAnimationFrame(update);
                    }
                }, { passive: true });
            }

            // Count-up stats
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
                        const duration = 800;
                        const step = (now) => {
                            const p = Math.min((now - start) / duration, 1);
                            const eased = 1 - Math.pow(1 - p, 3);
                            el.textContent = Math.round(target * eased).toLocaleString('id-ID');
                            if (p < 1) requestAnimationFrame(step);
                        };
                        requestAnimationFrame(step);
                    });
                }, { threshold: 0.4 });
                counters.forEach((el) => co.observe(el));
            }
        });
    </script>
@endpush
