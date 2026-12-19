@extends('layouts.student')

@section('title', 'Tambah Listing')
@section('page-heading', 'Tambah Listing')

@section('content')

    @php
        $selectedType = old('type', 'goods');
        $oldBundleItems = old('bundle_items', [['product_id' => '', 'quantity' => 1]]);
        if (!is_array($oldBundleItems) || empty($oldBundleItems)) {
            $oldBundleItems = [['product_id' => '', 'quantity' => 1]];
        }

        $numericBundleKeys = array_filter(array_keys($oldBundleItems), 'is_numeric');
        $nextBundleIndex = !empty($numericBundleKeys) ? ((int) max($numericBundleKeys)) + 1 : 0;

        $componentsData = $components->map(function ($component) {
            return [
                'id' => $component->id,
                'name' => $component->name,
                'price' => (float) $component->price,
                'price_label' => 'Rp' . number_format((float) $component->price, 0, ',', '.'),
            ];
        })->values()->all();

        $typeOptions = [
            'goods' => [
                'label' => 'Barang',
                'desc' => 'Jual barang fisik atau perlengkapan kuliah',
            ],
            'service' => [
                'label' => 'Jasa',
                'desc' => 'Tawarkan keahlian, les, desain, atau layanan',
            ],
            'bundle' => [
                'label' => 'Bundle',
                'desc' => 'Gabungkan beberapa barang dalam satu paket',
            ],
        ];

        $inputBase =
            'w-full scroll-mt-28 rounded-xl border border-[#DCE5E5] bg-[#F5F8F8] px-4 py-2.5 text-sm text-[#182B30] placeholder:text-[#839599] outline-none transition-all duration-200 focus:border-[#087F83] focus:bg-white focus:ring-2 focus:ring-[#087F83]/15 disabled:cursor-not-allowed disabled:opacity-60';
        $selectBase =
            'w-full scroll-mt-28 appearance-none rounded-xl border border-[#DCE5E5] bg-[#F5F8F8] py-2.5 pl-4 pr-10 text-sm text-[#182B30] outline-none transition-all duration-200 focus:border-[#087F83] focus:bg-white focus:ring-2 focus:ring-[#087F83]/15 disabled:cursor-not-allowed disabled:opacity-60';
    @endphp

    <style>
        /* ============================================================== */
        /* SCOPED PRODUCT CREATE STYLES & SMOOTH ANIMATIONS               */
        /* ============================================================== */
        #gx-product-create-root {
            --gx-pc-ease: cubic-bezier(0.22, 1, 0.36, 1);
            --gx-pc-spring: cubic-bezier(0.16, 1, 0.3, 1);
            overflow-x: clip;
        }

        /* Ambient drift halus pada orb header */
        @keyframes gxPcDriftA {
            0%, 100% {
                transform: translate3d(0, 0, 0) scale(1);
            }
            50% {
                transform: translate3d(-12px, 10px, 0) scale(1.06);
            }
        }

        @keyframes gxPcDriftB {
            0%, 100% {
                transform: translate3d(0, 0, 0) scale(1);
            }
            50% {
                transform: translate3d(14px, -8px, 0) scale(1.08);
            }
        }

        /* Dot status hidup halus */
        @keyframes gxPcPulseDot {
            0%, 100% {
                transform: scale(1);
                opacity: 1;
            }
            50% {
                transform: scale(1.38);
                opacity: 0.55;
            }
        }

        /* Entrance mikro-stagger isi header */
        @keyframes gxPcItemIn {
            from {
                opacity: 0;
                transform: translate3d(0, 10px, 0);
            }
            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        /* Transisi panel kondisional & baris bundle */
        @keyframes gxPcPanelIn {
            from {
                opacity: 0;
                transform: translate3d(0, 10px, 0) scale(0.992);
            }
            to {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        @keyframes gxPcSpin {
            to {
                transform: rotate(360deg);
            }
        }

        .gx-pc-orb-a {
            animation: gxPcDriftA 13s ease-in-out infinite;
        }

        .gx-pc-orb-b {
            animation: gxPcDriftB 16s ease-in-out infinite;
        }

        .gx-pc-dot-pulse {
            animation: gxPcPulseDot 2.6s ease-in-out infinite;
        }

        .gx-pc-panel-in {
            animation: gxPcPanelIn 0.34s var(--gx-pc-spring) both;
        }

        .gx-pc-spinner {
            animation: gxPcSpin 0.7s linear infinite;
        }

        .gx-pc-row-out {
            opacity: 0 !important;
            transform: translate3d(0, -6px, 0) scale(0.985) !important;
            transition: opacity 0.18s ease, transform 0.2s var(--gx-pc-ease) !important;
        }

        @media (prefers-reduced-motion: no-preference) {
            #gx-pc-header .gx-pc-hitem {
                animation: gxPcItemIn 0.50s var(--gx-pc-ease) backwards;
            }
            #gx-pc-header .gx-pc-hitem[data-h-i="1"] { animation-delay: 0.05s; }
            #gx-pc-header .gx-pc-hitem[data-h-i="2"] { animation-delay: 0.11s; }
            #gx-pc-header .gx-pc-hitem[data-h-i="3"] { animation-delay: 0.16s; }
            #gx-pc-header .gx-pc-hitem[data-h-i="4"] { animation-delay: 0.21s; }
        }

        /* One-shot slide-in reveal (aktif hanya setelah JS siap -> fallback 100% aman) */
        #gx-product-create-root.gx-pc-anim-ready .gx-pc-reveal:not(.gx-pc-settled) {
            opacity: 0;
            transform: translate3d(0, 22px, 0) scale(0.99);
            will-change: opacity, transform;
            transition-property: opacity, transform !important;
            transition-duration: 0.60s, 0.72s !important;
            transition-timing-function: var(--gx-pc-ease), var(--gx-pc-spring) !important;
        }

        #gx-product-create-root.gx-pc-anim-ready .gx-pc-reveal[data-pc-reveal="down"]:not(.gx-pc-settled) {
            transform: translate3d(0, -16px, 0) scale(0.99);
        }

        #gx-product-create-root.gx-pc-anim-ready .gx-pc-reveal.gx-pc-in:not(.gx-pc-settled) {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        /* Shimmer sweep halus pada tombol utama */
        .gx-pc-btn-sheen {
            position: relative;
            overflow: hidden;
        }

        .gx-pc-btn-sheen::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(
                110deg,
                transparent 25%,
                rgba(255, 255, 255, 0.20) 50%,
                transparent 75%
            );
            transform: translate3d(-120%, 0, 0);
            transition: transform 0.65s var(--gx-pc-ease);
            pointer-events: none;
        }

        .gx-pc-btn-sheen:hover:not(:disabled)::after {
            transform: translate3d(120%, 0, 0);
        }

        /* State aktif drag-and-drop zona unggah */
        #image-dropzone.is-dragover {
            border-color: #087F83;
            background-color: #E8F8F6;
            box-shadow: 0 0 0 3px rgba(8, 127, 131, 0.14);
        }

        /* Dismiss alert halus */
        .gx-pc-alert-dismissing {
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
                transform 0.24s var(--gx-pc-ease),
                max-height 0.28s var(--gx-pc-ease),
                padding 0.28s var(--gx-pc-ease),
                margin 0.28s var(--gx-pc-ease) !important;
        }

        @media (prefers-reduced-motion: reduce) {
            #gx-product-create-root.gx-pc-anim-ready .gx-pc-reveal:not(.gx-pc-settled) {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
                will-change: auto !important;
            }

            .gx-pc-orb-a,
            .gx-pc-orb-b,
            .gx-pc-dot-pulse,
            .gx-pc-panel-in,
            .gx-pc-spinner,
            #gx-pc-header .gx-pc-hitem {
                animation: none !important;
            }

            .gx-pc-btn-sheen::after {
                display: none !important;
            }
        }
    </style>

    <div id="gx-product-create-root" data-no-reveal class="mx-auto w-full max-w-4xl space-y-5 sm:space-y-6">

        {{-- ============================================================ --}}
        {{-- HEADER TAMBAH LISTING (serasi dengan panel Gradexia)         --}}
        {{-- ============================================================ --}}
        <header id="gx-pc-header" data-pc-reveal="down"
            class="gx-pc-reveal relative overflow-hidden rounded-2xl border border-[#DCE8E8] bg-[#EFF5F5] px-5 py-5 sm:px-7 sm:py-6">

            {{-- Dekorasi latar halus --}}
            <div aria-hidden="true"
                class="gx-pc-orb-a pointer-events-none absolute -right-14 -top-14 h-48 w-48 rounded-full bg-[#08BDB5]/[0.13] blur-2xl">
            </div>
            <div aria-hidden="true"
                class="gx-pc-orb-b pointer-events-none absolute -bottom-16 left-1/3 h-36 w-36 rounded-full bg-[#087F83]/[0.07] blur-2xl">
            </div>
            <div aria-hidden="true"
                class="pointer-events-none absolute inset-y-0 right-0 hidden w-56 opacity-[0.26] sm:block"
                style="background-image: radial-gradient(circle at 1px 1px, #087F83 1px, transparent 0); background-size: 18px 18px; -webkit-mask-image: linear-gradient(to left, rgba(0,0,0,0.85), transparent); mask-image: linear-gradient(to left, rgba(0,0,0,0.85), transparent);">
            </div>

            <div class="relative z-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div class="min-w-0">
                    <div data-h-i="1"
                        class="gx-pc-hitem mb-2.5 inline-flex items-center gap-2 rounded-full border border-[#C3E6E2] bg-white/85 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.16em] text-[#087F83] backdrop-blur-sm">
                        <span class="gx-pc-dot-pulse h-1.5 w-1.5 rounded-full bg-[#08BDB5]" aria-hidden="true"></span>
                        Seller Center
                    </div>

                    <h1 data-h-i="2"
                        class="gx-pc-hitem font-heading text-2xl font-extrabold tracking-tight text-[#182B30] sm:text-3xl">
                        Tambah Listing<span class="text-[#08BDB5]">.</span>
                    </h1>

                    <p data-h-i="3" class="gx-pc-hitem mt-1.5 max-w-xl text-sm leading-relaxed text-[#52666A]">
                        Lengkapi informasi listing yang ingin kamu tawarkan di Gradexia.
                    </p>
                </div>

                <a href="{{ route('account.products.index') }}" data-h-i="4"
                    class="gx-pc-hitem group inline-flex h-10 w-fit shrink-0 items-center gap-2 rounded-full border border-[#CFDCDC] bg-white/95 px-4 text-xs font-semibold text-[#2E4348] shadow-sm shadow-[#043F42]/[0.04] outline-none backdrop-blur-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-[#087F83] hover:bg-[#E8F8F6] hover:text-[#043F42] focus-visible:ring-2 focus-visible:ring-[#087F83]/30">
                    <svg class="h-3.5 w-3.5 shrink-0 transition-transform duration-200 group-hover:-translate-x-0.5"
                        aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m12 19-7-7 7-7" />
                        <path d="M19 12H5" />
                    </svg>
                    <span>Kembali ke Produk Saya</span>
                </a>
            </div>
        </header>

        {{-- ============================================================ --}}
        {{-- VALIDATION ERRORS                                            --}}
        {{-- ============================================================ --}}
        @if ($errors->any())
            <div data-gx-alert role="alert" data-pc-reveal="down"
                class="gx-pc-reveal scroll-mt-28 flex items-start justify-between gap-3 rounded-xl border border-[#F3C6C6] bg-[#FDF1F1] px-4 py-3.5 text-sm text-[#B83B3B] sm:px-5">
                <div class="flex min-w-0 items-start gap-3">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#DC5555]" aria-hidden="true" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 8v4" />
                        <path d="M12 16h.01" />
                    </svg>
                    <div class="min-w-0">
                        <p class="font-bold text-[#9C2F2F]">Ada data yang perlu diperbaiki:</p>
                        <ul class="mt-1.5 list-inside list-disc space-y-1 text-xs leading-relaxed text-[#8C2D2D] sm:text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <button type="button" data-gx-dismiss aria-label="Tutup pemberitahuan"
                    class="shrink-0 cursor-pointer rounded-md p-0.5 text-[#B83B3B] opacity-70 transition hover:bg-[#F9DADA] hover:opacity-100">&times;</button>
            </div>
        @endif

        {{-- ============================================================ --}}
        {{-- FORM TAMBAH LISTING                                          --}}
        {{-- ============================================================ --}}
        <form id="product-create-form" action="{{ route('account.products.store') }}" method="POST"
            enctype="multipart/form-data" class="space-y-5 sm:space-y-6">

            @csrf

            {{-- 1. Jenis Listing --}}
            <section data-pc-reveal="up"
                class="gx-pc-reveal overflow-hidden rounded-2xl border border-[#DCE5E5] bg-white shadow-sm shadow-[#043F42]/[0.03]">

                <div class="flex items-center gap-3 border-b border-[#EDF1F1] bg-[#F5F8F8] px-5 py-4 sm:px-6">
                    <span
                        class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg border border-[#C3E6E2] bg-[#E8F8F6] text-xs font-extrabold tabular-nums text-[#087F83]">
                        1
                    </span>
                    <div class="min-w-0">
                        <h2 class="font-heading text-base font-extrabold tracking-tight text-[#182B30]">
                            Jenis Listing
                        </h2>
                        <p class="text-xs text-[#64787C]">
                            Pilih jenis penawaran yang ingin kamu buat.
                        </p>
                    </div>
                </div>

                <div class="p-5 sm:p-6">
                    <div class="grid gap-3 sm:grid-cols-3">
                        @foreach ($typeOptions as $value => $option)
                            <label class="group relative block cursor-pointer">
                                <input type="radio" name="type" value="{{ $value }}" class="peer sr-only"
                                    {{ $selectedType === $value ? 'checked' : '' }} required>

                                <div
                                    class="relative flex h-full flex-col rounded-xl border border-[#DCE5E5] bg-white p-4 transition-all duration-200 hover:border-[#BFD4D4] hover:bg-[#F5F8F8]/70 peer-checked:border-[#087F83] peer-checked:bg-[#E8F8F6]/70 peer-checked:ring-2 peer-checked:ring-[#087F83]/15 peer-focus-visible:ring-2 peer-focus-visible:ring-[#087F83]/40">

                                    {{-- Indikator radio pojok kanan atas --}}
                                    <span aria-hidden="true"
                                        class="absolute right-3.5 top-3.5 flex h-5 w-5 items-center justify-center rounded-full border border-[#CFDCDC] bg-white transition-all duration-200 group-has-[:checked]:border-[#043F42] group-has-[:checked]:bg-[#043F42]">
                                        <svg class="h-3 w-3 scale-50 text-white opacity-0 transition-all duration-200 group-has-[:checked]:scale-100 group-has-[:checked]:opacity-100"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m5 12 4 4L19 6" />
                                        </svg>
                                    </span>

                                    {{-- Ikon SVG jenis listing --}}
                                    <span
                                        class="flex h-10 w-10 items-center justify-center rounded-xl border border-[#C3E6E2] bg-[#E8F8F6] text-[#087F83] transition-colors duration-200 group-has-[:checked]:border-[#043F42] group-has-[:checked]:bg-[#043F42] group-has-[:checked]:text-white">
                                        @if ($value === 'goods')
                                            <svg class="h-5 w-5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.85" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path d="m7.5 4.27 9 5.15" />
                                                <path
                                                    d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                                <path d="m3.3 7 8.7 5 8.7-5" />
                                                <path d="M12 22V12" />
                                            </svg>
                                        @elseif ($value === 'service')
                                            <svg class="h-5 w-5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.85" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path
                                                    d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z" />
                                            </svg>
                                        @else
                                            <svg class="h-5 w-5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.85" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <polygon points="12 2 2 7 12 12 22 7 12 2" />
                                                <polyline points="2 17 12 22 22 17" />
                                                <polyline points="2 12 12 17 22 12" />
                                            </svg>
                                        @endif
                                    </span>

                                    <p class="mt-3.5 font-heading text-sm font-extrabold text-[#182B30]">
                                        {{ $option['label'] }}
                                    </p>
                                    <p class="mt-1 text-xs leading-relaxed text-[#64787C]">
                                        {{ $option['desc'] }}
                                    </p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- 2. Informasi Listing --}}
            <section data-pc-reveal="up"
                class="gx-pc-reveal overflow-hidden rounded-2xl border border-[#DCE5E5] bg-white shadow-sm shadow-[#043F42]/[0.03]">

                <div class="flex items-center gap-3 border-b border-[#EDF1F1] bg-[#F5F8F8] px-5 py-4 sm:px-6">
                    <span
                        class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg border border-[#C3E6E2] bg-[#E8F8F6] text-xs font-extrabold tabular-nums text-[#087F83]">
                        2
                    </span>
                    <div class="min-w-0">
                        <h2 class="font-heading text-base font-extrabold tracking-tight text-[#182B30]">
                            Informasi Listing
                        </h2>
                        <p class="text-xs text-[#64787C]">
                            Detail lengkap membantu pembeli lebih cepat yakin dan memesan.
                        </p>
                    </div>
                </div>

                <div class="space-y-5 p-5 sm:p-6">

                    {{-- Nama Listing --}}
                    <div>
                        <div class="mb-1.5 flex items-center justify-between gap-2">
                            <label for="listing-name" class="text-sm font-semibold text-[#182B30]">
                                Nama Listing <span class="text-[#DC5555]">*</span>
                            </label>
                            <span id="name-counter" class="hidden text-[11px] font-medium tabular-nums text-[#839599]">
                                0/255
                            </span>
                        </div>
                        <input id="listing-name" type="text" name="name" value="{{ old('name') }}" required
                            maxlength="255" placeholder="Contoh: Mouse Logitech G102"
                            class="{{ $inputBase }}">
                    </div>

                    {{-- Kategori & Harga --}}
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="listing-category" class="mb-1.5 block text-sm font-semibold text-[#182B30]">
                                Kategori <span class="text-[#DC5555]">*</span>
                            </label>
                            <div class="relative">
                                <select id="listing-category" name="category_id" required class="{{ $selectBase }}">
                                    <option value="">Pilih kategori</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <svg class="pointer-events-none absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#7D9195]"
                                    aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </div>
                        </div>

                        <div>
                            <label for="listing-price" class="mb-1.5 block text-sm font-semibold text-[#182B30]">
                                Harga <span class="text-[#DC5555]">*</span>
                            </label>
                            <div
                                class="flex items-center overflow-hidden rounded-xl border border-[#DCE5E5] bg-[#F5F8F8] transition-all duration-200 focus-within:border-[#087F83] focus-within:bg-white focus-within:ring-2 focus-within:ring-[#087F83]/15">
                                <span
                                    class="flex h-full shrink-0 select-none items-center border-r border-[#DCE5E5] bg-[#EFF5F5] px-3.5 py-2.5 text-sm font-bold text-[#52666A]">
                                    Rp
                                </span>
                                <input id="listing-price" type="number" name="price" min="0"
                                    max="9999999999.99" step="0.01" value="{{ old('price') }}" required
                                    placeholder="Contoh: 150000"
                                    class="w-full min-w-0 scroll-mt-28 bg-transparent px-3.5 py-2.5 text-sm tabular-nums text-[#182B30] placeholder:text-[#839599] outline-none">
                            </div>
                            <p id="price-preview"
                                class="mt-1.5 hidden text-[11px] font-semibold tabular-nums text-[#087F83]"></p>
                        </div>
                    </div>

                    {{-- Deskripsi --}}
                    <div>
                        <div class="mb-1.5 flex items-center justify-between gap-2">
                            <label for="listing-description" class="text-sm font-semibold text-[#182B30]">
                                Deskripsi
                            </label>
                            <span id="description-counter"
                                class="text-[11px] font-medium tabular-nums text-[#839599]">
                                0/5000
                            </span>
                        </div>
                        <textarea id="listing-description" name="description" rows="5" maxlength="5000"
                            placeholder="Jelaskan kondisi, spesifikasi, durasi pengerjaan, atau detail penting listing kamu..."
                            class="{{ $inputBase }} resize-y leading-relaxed">{{ old('description') }}</textarea>
                    </div>

                    {{-- Panel Kondisional: Barang --}}
                    <div id="goods-fields"
                        class="space-y-4 rounded-xl border border-[#DCE5E5] bg-[#F5F8F8] p-4 sm:p-5">
                        <div class="flex items-center gap-2.5">
                            <span
                                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-[#DCE5E5] bg-white text-[#087F83]">
                                <svg class="h-4 w-4" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="m7.5 4.27 9 5.15" />
                                    <path
                                        d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                    <path d="m3.3 7 8.7 5 8.7-5" />
                                    <path d="M12 22V12" />
                                </svg>
                            </span>
                            <div>
                                <h3 class="font-heading text-sm font-extrabold text-[#182B30]">Detail Barang</h3>
                                <p class="text-xs text-[#64787C]">Atur jumlah stok dan kondisi barang fisik.</p>
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="goods-stock" class="mb-1.5 block text-sm font-semibold text-[#182B30]">
                                    Stok <span class="text-[#DC5555]">*</span>
                                </label>
                                <input id="goods-stock" type="number" name="stock" min="0"
                                    value="{{ old('stock') }}" placeholder="Jumlah barang tersedia"
                                    class="w-full scroll-mt-28 rounded-xl border border-[#DCE5E5] bg-white px-4 py-2.5 text-sm tabular-nums text-[#182B30] placeholder:text-[#839599] outline-none transition-all duration-200 focus:border-[#087F83] focus:ring-2 focus:ring-[#087F83]/15 disabled:cursor-not-allowed disabled:opacity-60">
                            </div>

                            <div>
                                <label for="goods-condition" class="mb-1.5 block text-sm font-semibold text-[#182B30]">
                                    Kondisi Barang <span class="text-[#DC5555]">*</span>
                                </label>
                                <div class="relative">
                                    <select id="goods-condition" name="condition"
                                        class="w-full scroll-mt-28 appearance-none rounded-xl border border-[#DCE5E5] bg-white py-2.5 pl-4 pr-10 text-sm text-[#182B30] outline-none transition-all duration-200 focus:border-[#087F83] focus:ring-2 focus:ring-[#087F83]/15 disabled:cursor-not-allowed disabled:opacity-60">
                                        <option value="">Pilih kondisi</option>
                                        <option value="new" {{ old('condition') === 'new' ? 'selected' : '' }}>
                                            Baru
                                        </option>
                                        <option value="used" {{ old('condition') === 'used' ? 'selected' : '' }}>
                                            Bekas
                                        </option>
                                    </select>
                                    <svg class="pointer-events-none absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#7D9195]"
                                        aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m6 9 6 6 6-6" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Panel Kondisional: Bundle --}}
                    <div id="bundle-fields"
                        class="hidden space-y-5 rounded-xl border border-[#C3E6E2] bg-[#EDF8F6]/70 p-4 sm:p-5">

                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <span
                                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-[#C3E6E2] bg-white text-[#087F83]">
                                    <svg class="h-4 w-4" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <polygon points="12 2 2 7 12 12 22 7 12 2" />
                                        <polyline points="2 17 12 22 22 17" />
                                        <polyline points="2 12 12 17 22 12" />
                                    </svg>
                                </span>
                                <div>
                                    <h3 class="font-heading text-sm font-extrabold text-[#043F42]">Komponen Bundle</h3>
                                    <p class="text-xs text-[#52666A]">
                                        Pilih barang dari tokomu yang akan dimasukkan ke dalam paket.
                                    </p>
                                </div>
                            </div>

                            <div id="bundle-estimate"
                                class="hidden items-center gap-1.5 rounded-full border border-[#C3E6E2] bg-white px-3 py-1 text-[11px] font-semibold tabular-nums text-[#087F83]">
                                <span class="text-[#64787C]">Total komponen:</span>
                                <strong id="bundle-estimate-value" class="text-[#043F42]">Rp0</strong>
                            </div>
                        </div>

                        <div>
                            <label for="target-study-program"
                                class="mb-1.5 block text-sm font-semibold text-[#182B30]">
                                Target Program Studi
                            </label>
                            <div class="relative">
                                <select id="target-study-program" name="target_study_program_id"
                                    class="w-full scroll-mt-28 appearance-none rounded-xl border border-[#C3E6E2] bg-white py-2.5 pl-4 pr-10 text-sm text-[#182B30] outline-none transition-all duration-200 focus:border-[#087F83] focus:ring-2 focus:ring-[#087F83]/15 disabled:cursor-not-allowed disabled:opacity-60">
                                    <option value="">Semua Program Studi</option>
                                    @foreach ($studyPrograms as $program)
                                        <option value="{{ $program->id }}"
                                            {{ old('target_study_program_id') == $program->id ? 'selected' : '' }}>
                                            {{ $program->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <svg class="pointer-events-none absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#7D9195]"
                                    aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </div>
                        </div>

                        <div id="bundle-items" class="space-y-3">
                            @foreach ($oldBundleItems as $index => $oldItem)
                                @php
                                    $itemProductId = is_array($oldItem) ? ($oldItem['product_id'] ?? '') : '';
                                    $itemQty = is_array($oldItem) ? ($oldItem['quantity'] ?? 1) : 1;
                                @endphp
                                <div
                                    class="bundle-item grid grid-cols-1 gap-3 rounded-xl border border-[#C3E6E2] bg-white p-4 shadow-sm shadow-[#043F42]/[0.02] sm:grid-cols-[1fr_110px_auto]">
                                    <div>
                                        <label class="mb-1.5 block text-xs font-semibold text-[#52666A]">
                                            Barang
                                        </label>
                                        <div class="relative">
                                            <select name="bundle_items[{{ $index }}][product_id]"
                                                class="bundle-product-select w-full appearance-none rounded-xl border border-[#DCE5E5] bg-[#F5F8F8] py-2.5 pl-3.5 pr-9 text-sm text-[#182B30] outline-none transition-all duration-200 focus:border-[#087F83] focus:bg-white focus:ring-2 focus:ring-[#087F83]/15 disabled:cursor-not-allowed disabled:opacity-60">
                                                <option value="">Pilih barang</option>
                                                @foreach ($components as $component)
                                                    <option value="{{ $component->id }}"
                                                        data-price="{{ (float) $component->price }}"
                                                        {{ $itemProductId == $component->id ? 'selected' : '' }}>
                                                        {{ $component->name }} —
                                                        Rp{{ number_format($component->price, 0, ',', '.') }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#7D9195]"
                                                aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path d="m6 9 6 6 6-6" />
                                            </svg>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="mb-1.5 block text-xs font-semibold text-[#52666A]">
                                            Jumlah
                                        </label>
                                        <input type="number" name="bundle_items[{{ $index }}][quantity]"
                                            min="1" max="999" value="{{ $itemQty }}"
                                            class="bundle-qty-input w-full rounded-xl border border-[#DCE5E5] bg-[#F5F8F8] px-3.5 py-2.5 text-sm tabular-nums text-[#182B30] outline-none transition-all duration-200 focus:border-[#087F83] focus:bg-white focus:ring-2 focus:ring-[#087F83]/15 disabled:cursor-not-allowed disabled:opacity-60">
                                    </div>

                                    <div class="flex items-end">
                                        <button type="button"
                                            class="remove-bundle-item inline-flex h-[42px] w-full cursor-pointer items-center justify-center gap-1.5 rounded-xl border border-[#F3C6C6] bg-[#FDF1F1] px-3.5 text-xs font-semibold text-[#C94545] outline-none transition-colors duration-200 hover:border-[#DC5555] hover:bg-[#FCE4E4] focus-visible:ring-2 focus-visible:ring-[#DC5555]/30 disabled:cursor-not-allowed disabled:opacity-45 sm:w-auto">
                                            <svg class="h-3.5 w-3.5 shrink-0" aria-hidden="true" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M3 6h18" />
                                                <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                                <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                            </svg>
                                            <span>Hapus</span>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <button type="button" id="add-bundle-item"
                                class="inline-flex h-10 cursor-pointer items-center gap-1.5 rounded-full border border-[#087F83] bg-white px-4 text-xs font-semibold text-[#087F83] outline-none transition-all duration-200 hover:bg-[#043F42] hover:border-[#043F42] hover:text-white active:scale-[0.98] focus-visible:ring-2 focus-visible:ring-[#087F83]/35">
                                <svg class="h-3.5 w-3.5 shrink-0" aria-hidden="true" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M12 5v14" />
                                    <path d="M5 12h14" />
                                </svg>
                                <span>Tambah Komponen</span>
                            </button>
                        </div>

                        @if ($components->isEmpty())
                            <div
                                class="flex items-start gap-2.5 rounded-xl border border-[#F0D9AC] bg-[#FEF8EC] p-3.5 text-xs leading-relaxed text-[#9A6A16] sm:text-sm">
                                <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#B87D14]" aria-hidden="true"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z" />
                                    <path d="M12 9v4" />
                                    <path d="M12 17h.01" />
                                </svg>
                                <span>
                                    Kamu belum memiliki barang yang dipublikasikan dan memiliki stok. Publikasikan
                                    barang terlebih dahulu sebelum membuat bundle.
                                </span>
                            </div>
                        @endif
                    </div>

                    {{-- Panel Kondisional: Jasa --}}
                    <div id="service-fields"
                        class="hidden rounded-xl border border-[#DCE5E5] bg-[#F5F8F8] p-4 sm:p-5">
                        <div class="flex items-start gap-2.5">
                            <span
                                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-[#C3E6E2] bg-[#E8F8F6] text-[#087F83]">
                                <svg class="h-4 w-4" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path
                                        d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z" />
                                </svg>
                            </span>
                            <div>
                                <h3 class="font-heading text-sm font-extrabold text-[#182B30]">Informasi Jasa</h3>
                                <p class="mt-0.5 text-xs leading-relaxed text-[#64787C]">
                                    Jelaskan layanan, cakupan hasil, estimasi waktu pengerjaan, dan syarat revisi secara
                                    lengkap pada bagian deskripsi.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </section>

            {{-- 3. Foto Listing --}}
            <section data-pc-reveal="up"
                class="gx-pc-reveal overflow-hidden rounded-2xl border border-[#DCE5E5] bg-white shadow-sm shadow-[#043F42]/[0.03]">

                <div
                    class="flex flex-wrap items-center justify-between gap-3 border-b border-[#EDF1F1] bg-[#F5F8F8] px-5 py-4 sm:px-6">
                    <div class="flex items-center gap-3">
                        <span
                            class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg border border-[#C3E6E2] bg-[#E8F8F6] text-xs font-extrabold tabular-nums text-[#087F83]">
                            3
                        </span>
                        <div class="min-w-0">
                            <h2 class="font-heading text-base font-extrabold tracking-tight text-[#182B30]">
                                Foto Listing <span class="text-[#DC5555]">*</span>
                            </h2>
                            <p class="text-xs text-[#64787C]">
                                Unggah 1 sampai 5 foto. Format JPG, PNG, atau WEBP. Maksimal 2 MB per foto.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <span id="image-count-badge"
                            class="inline-flex items-center rounded-full border border-[#DCE5E5] bg-white px-3 py-1 text-[11px] font-bold tabular-nums text-[#52666A]">
                            0/5 foto
                        </span>
                        <button type="button" id="image-clear-all"
                            class="hidden cursor-pointer rounded-full border border-[#F3C6C6] bg-[#FDF1F1] px-3 py-1 text-[11px] font-semibold text-[#C94545] transition-colors duration-200 hover:bg-[#FCE4E4]">
                            Hapus semua
                        </button>
                    </div>
                </div>

                <div class="space-y-4 p-5 sm:p-6">

                    {{-- Dropzone Unggah Foto --}}
                    <div id="image-dropzone"
                        class="group relative flex flex-col items-center justify-center rounded-2xl border-2 border-dashed border-[#CFDCDC] bg-[#F5F8F8] px-6 py-9 text-center transition-all duration-200 hover:border-[#087F83] hover:bg-[#EDF8F6]/60 sm:py-10">

                        <input id="listing-images" type="file" name="images[]"
                            accept=".jpg,.jpeg,.png,.webp" multiple required
                            aria-label="Unggah 1 sampai 5 foto listing"
                            class="absolute inset-0 z-10 h-full w-full cursor-pointer opacity-0">

                        <div
                            class="mb-3 flex h-12 w-12 items-center justify-center rounded-2xl border border-[#C3E6E2] bg-white text-[#087F83] shadow-sm transition-transform duration-200 group-hover:scale-105">
                            <svg class="h-6 w-6" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.85" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                <polyline points="17 8 12 3 7 8" />
                                <line x1="12" x2="12" y1="3" y2="15" />
                            </svg>
                        </div>

                        <p class="font-heading text-sm font-bold text-[#182B30]">
                            Seret &amp; lepas foto ke sini, atau
                            <span class="text-[#087F83] underline decoration-[#C3E6E2] underline-offset-2">pilih file</span>
                        </p>
                        <p class="mt-1 text-xs text-[#64787C]">
                            Foto pertama akan tampil sebagai sampul utama listing kamu.
                        </p>
                    </div>

                    {{-- Peringatan Validasi Klien (non-blocking) --}}
                    <div id="image-feedback" role="status"
                        class="hidden items-start gap-2.5 rounded-xl border border-[#F3C6C6] bg-[#FDF1F1] px-4 py-3 text-xs font-medium text-[#B83B3B]">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#DC5555]" aria-hidden="true" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"
                            stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M12 8v4" />
                            <path d="M12 16h.01" />
                        </svg>
                        <span id="image-feedback-text"></span>
                    </div>

                    {{-- Grid Pratinjau Foto --}}
                    <div id="image-preview-grid" class="hidden grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-5"></div>

                </div>
            </section>

            {{-- Footer Aksi Form --}}
            <div data-pc-reveal="up"
                class="gx-pc-reveal flex flex-col justify-between gap-4 rounded-2xl border border-[#DCE5E5] bg-white px-5 py-4 shadow-sm shadow-[#043F42]/[0.03] sm:flex-row sm:items-center sm:px-6">

                <div class="flex items-center gap-2 text-xs font-medium text-[#64787C]">
                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#E8F8F6] text-[#087F83]">
                        <svg class="h-3.5 w-3.5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                    </span>
                    <span>Listing akan ditinjau admin sebelum dipublikasikan.</span>
                </div>

                <div class="flex flex-col-reverse gap-2.5 sm:flex-row sm:items-center sm:shrink-0">
                    <a href="{{ route('account.products.index') }}"
                        class="inline-flex h-11 items-center justify-center rounded-full border border-[#CFDCDC] bg-white px-6 text-sm font-semibold text-[#2E4348] outline-none transition-colors duration-200 hover:border-[#087F83] hover:bg-[#E8F8F6] hover:text-[#043F42] focus-visible:ring-2 focus-visible:ring-[#087F83]/30">
                        Batal
                    </a>

                    <button type="submit" id="submit-listing-btn"
                        class="gx-pc-btn-sheen group inline-flex h-11 cursor-pointer items-center justify-center gap-2 rounded-full bg-[#043F42] px-7 text-sm font-semibold text-white shadow-sm outline-none transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#087F83] hover:shadow-md hover:shadow-[#043F42]/20 active:scale-[0.98] focus-visible:ring-2 focus-visible:ring-[#087F83]/40 disabled:cursor-not-allowed disabled:opacity-70 disabled:hover:translate-y-0 disabled:hover:bg-[#043F42]">
                        <span>Kirim untuk Moderasi</span>
                        <svg class="h-4 w-4 shrink-0 transition-transform duration-200 group-hover:translate-x-0.5"
                            aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />
                        </svg>
                    </button>
                </div>

            </div>

        </form>

    </div>

    {{-- ================================================================ --}}
    {{-- SCOPED FORM INTERACTION, PREVIEW & ANIMATION SCRIPT              --}}
    {{-- ================================================================ --}}
    <script>
        (function() {
            const root = document.getElementById('gx-product-create-root');
            if (!root) return;

            const prefersReduced = window.matchMedia &&
                window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            const componentsData = @json($componentsData);
            let itemIndex = {{ (int) $nextBundleIndex }};

            // --------------------------------------------------------------
            // 1. One-Shot Smooth Scroll Reveal
            // --------------------------------------------------------------
            if (!prefersReduced && typeof IntersectionObserver !== 'undefined') {
                const targets = Array.from(root.querySelectorAll('.gx-pc-reveal'));

                function settle(el) {
                    clearTimeout(el._gxPcTimer);
                    el.classList.add('gx-pc-settled');
                    el.style.transitionDelay = '';
                }

                function reveal(el, delayMs) {
                    if (el.classList.contains('gx-pc-in') || el.classList.contains('gx-pc-settled')) return;
                    if (delayMs > 0) el.style.transitionDelay = delayMs + 'ms';
                    el.classList.add('gx-pc-in');
                    clearTimeout(el._gxPcTimer);
                    el._gxPcTimer = setTimeout(() => settle(el), delayMs + 850);
                }

                targets.forEach(function(el) {
                    el.addEventListener('transitionend', function(e) {
                        if (e.target !== el || e.propertyName !== 'transform') return;
                        if (el.classList.contains('gx-pc-in')) settle(el);
                    });
                });

                root.classList.add('gx-pc-anim-ready');

                const io = new IntersectionObserver(function(entries) {
                    const entering = entries
                        .filter((entry) => entry.isIntersecting)
                        .sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top);

                    entering.forEach(function(entry, idx) {
                        io.unobserve(entry.target);
                        reveal(entry.target, Math.min(idx * 65, 280));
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
                                reveal(el, Math.min(idx * 65, 300));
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
                        root.querySelectorAll('.gx-pc-reveal:not(.gx-pc-in):not(.gx-pc-settled)').forEach(
                            function(el, idx) {
                                const rect = el.getBoundingClientRect();
                                if (nearBottom || rect.bottom < height) {
                                    reveal(el, Math.min(idx * 50, 220));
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
            // 2. Dismiss Alert Validasi
            // --------------------------------------------------------------
            root.querySelectorAll('[data-gx-dismiss]').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const alertEl = btn.closest('[data-gx-alert]');
                    if (!alertEl) return;
                    alertEl.style.maxHeight = alertEl.offsetHeight + 'px';
                    void alertEl.offsetHeight;
                    alertEl.classList.add('gx-pc-alert-dismissing');
                    setTimeout(() => alertEl.remove(), 300);
                });
            });

            // --------------------------------------------------------------
            // 3. Helper Format Rupiah & Counter Teks
            // --------------------------------------------------------------
            function formatRupiah(value) {
                const num = Number(value);
                if (!Number.isFinite(num) || num < 0) return '';
                return 'Rp' + new Intl.NumberFormat('id-ID', {
                    maximumFractionDigits: num % 1 === 0 ? 0 : 2
                }).format(num);
            }

            const nameInput = document.getElementById('listing-name');
            const nameCounter = document.getElementById('name-counter');
            const descInput = document.getElementById('listing-description');
            const descCounter = document.getElementById('description-counter');
            const priceInput = document.getElementById('listing-price');
            const pricePreview = document.getElementById('price-preview');

            function updateNameCounter() {
                if (!nameInput || !nameCounter) return;
                const len = nameInput.value.length;
                nameCounter.textContent = `${len}/255`;
                nameCounter.classList.toggle('hidden', len < 180);
                nameCounter.classList.toggle('text-[#C94545]', len >= 245);
            }

            function updateDescCounter() {
                if (!descInput || !descCounter) return;
                const len = descInput.value.length;
                descCounter.textContent = `${len}/5000`;
                descCounter.classList.toggle('text-[#C94545]', len >= 4900);
            }

            function updatePricePreview() {
                if (!priceInput || !pricePreview) return;
                const raw = priceInput.value.trim();
                const num = Number(raw);
                if (raw === '' || !Number.isFinite(num) || num < 0) {
                    pricePreview.textContent = '';
                    pricePreview.classList.add('hidden');
                    return;
                }
                pricePreview.textContent = num === 0
                    ? 'Gratis (Rp0)'
                    : `Tampil sebagai: ${formatRupiah(num)}`;
                pricePreview.classList.remove('hidden');
            }

            nameInput?.addEventListener('input', updateNameCounter);
            descInput?.addEventListener('input', updateDescCounter);
            priceInput?.addEventListener('input', updatePricePreview);
            updateNameCounter();
            updateDescCounter();
            updatePricePreview();

            // --------------------------------------------------------------
            // 4. Panel Kondisional Berdasarkan Jenis Listing
            // --------------------------------------------------------------
            const typeInputs = document.querySelectorAll('input[name="type"]');
            const goodsFields = document.getElementById('goods-fields');
            const bundleFields = document.getElementById('bundle-fields');
            const serviceFields = document.getElementById('service-fields');
            const stockInput = document.querySelector('input[name="stock"]');
            const conditionInput = document.querySelector('select[name="condition"]');

            function animatePanel(el) {
                if (!el || prefersReduced) return;
                el.classList.remove('gx-pc-panel-in');
                void el.offsetWidth;
                el.classList.add('gx-pc-panel-in');
            }

            function updateFields(withAnim = false) {
                const selected = document.querySelector('input[name="type"]:checked')?.value || 'goods';

                const showGoods = selected === 'goods';
                const showBundle = selected === 'bundle';
                const showService = selected === 'service';

                const goodsWasHidden = goodsFields?.classList.contains('hidden');
                const bundleWasHidden = bundleFields?.classList.contains('hidden');
                const serviceWasHidden = serviceFields?.classList.contains('hidden');

                goodsFields?.classList.toggle('hidden', !showGoods);
                bundleFields?.classList.toggle('hidden', !showBundle);
                serviceFields?.classList.toggle('hidden', !showService);

                if (withAnim) {
                    if (showGoods && goodsWasHidden) animatePanel(goodsFields);
                    if (showBundle && bundleWasHidden) animatePanel(bundleFields);
                    if (showService && serviceWasHidden) animatePanel(serviceFields);
                }

                if (stockInput) {
                    stockInput.required = showGoods;
                    stockInput.disabled = !showGoods;
                }
                if (conditionInput) {
                    conditionInput.required = showGoods;
                    conditionInput.disabled = !showGoods;
                }

                document.querySelectorAll('#bundle-fields select, #bundle-fields input').forEach(function(field) {
                    field.disabled = !showBundle;
                });

                updateBundleEstimate();
            }

            typeInputs.forEach(function(input) {
                input.addEventListener('change', () => updateFields(true));
            });

            // --------------------------------------------------------------
            // 5. Komponen Bundle Dinamis (DOM Aman, Tanpa Template Injection)
            // --------------------------------------------------------------
            const bundleItems = document.getElementById('bundle-items');
            const addButton = document.getElementById('add-bundle-item');
            const bundleEstimate = document.getElementById('bundle-estimate');
            const bundleEstimateValue = document.getElementById('bundle-estimate-value');

            function updateRemoveButtons() {
                if (!bundleItems) return;
                const activeRows = Array.from(bundleItems.querySelectorAll('.bundle-item'))
                    .filter((row) => row.dataset.removing !== '1');
                const disableRemove = activeRows.length <= 1;
                activeRows.forEach(function(row) {
                    const btn = row.querySelector('.remove-bundle-item');
                    if (btn) btn.disabled = disableRemove;
                });
            }

            function updateBundleEstimate() {
                if (!bundleItems || !bundleEstimate || !bundleEstimateValue) return;
                const selectedType = document.querySelector('input[name="type"]:checked')?.value;
                if (selectedType !== 'bundle') {
                    bundleEstimate.classList.add('hidden');
                    bundleEstimate.classList.remove('inline-flex');
                    return;
                }

                let total = 0;
                let hasItem = false;

                bundleItems.querySelectorAll('.bundle-item').forEach(function(row) {
                    if (row.dataset.removing === '1') return;
                    const select = row.querySelector('select');
                    const qtyInput = row.querySelector('input[type="number"]');
                    const selectedOption = select?.options[select.selectedIndex];
                    const price = Number(selectedOption?.dataset.price || 0);
                    const qty = Math.max(0, Number(qtyInput?.value || 0));
                    if (select?.value && price > 0 && qty > 0) {
                        total += price * qty;
                        hasItem = true;
                    }
                });

                if (hasItem) {
                    bundleEstimateValue.textContent = formatRupiah(total);
                    bundleEstimate.classList.remove('hidden');
                    bundleEstimate.classList.add('inline-flex');
                } else {
                    bundleEstimate.classList.add('hidden');
                    bundleEstimate.classList.remove('inline-flex');
                }
            }

            function createChevronSvg() {
                const svgNS = 'http://www.w3.org/2000/svg';
                const svg = document.createElementNS(svgNS, 'svg');
                svg.setAttribute('viewBox', '0 0 24 24');
                svg.setAttribute('fill', 'none');
                svg.setAttribute('stroke', 'currentColor');
                svg.setAttribute('stroke-width', '2.2');
                svg.setAttribute('stroke-linecap', 'round');
                svg.setAttribute('stroke-linejoin', 'round');
                svg.setAttribute('aria-hidden', 'true');
                svg.setAttribute(
                    'class',
                    'pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#7D9195]'
                );
                const path = document.createElementNS(svgNS, 'path');
                path.setAttribute('d', 'm6 9 6 6 6-6');
                svg.appendChild(path);
                return svg;
            }

            function createTrashSvg() {
                const svgNS = 'http://www.w3.org/2000/svg';
                const svg = document.createElementNS(svgNS, 'svg');
                svg.setAttribute('viewBox', '0 0 24 24');
                svg.setAttribute('fill', 'none');
                svg.setAttribute('stroke', 'currentColor');
                svg.setAttribute('stroke-width', '2');
                svg.setAttribute('stroke-linecap', 'round');
                svg.setAttribute('stroke-linejoin', 'round');
                svg.setAttribute('aria-hidden', 'true');
                svg.setAttribute('class', 'h-3.5 w-3.5 shrink-0');
                ['M3 6h18', 'M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6', 'M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2'].forEach(
                    function(d) {
                        const path = document.createElementNS(svgNS, 'path');
                        path.setAttribute('d', d);
                        svg.appendChild(path);
                    }
                );
                return svg;
            }

            function buildBundleRow(index) {
                const wrapper = document.createElement('div');
                wrapper.className =
                    'bundle-item grid grid-cols-1 gap-3 rounded-xl border border-[#C3E6E2] bg-white p-4 shadow-sm shadow-[#043F42]/[0.02] sm:grid-cols-[1fr_110px_auto]' +
                    (prefersReduced ? '' : ' gx-pc-panel-in');

                // Kolom Pilih Barang
                const productCol = document.createElement('div');
                const productLabel = document.createElement('label');
                productLabel.className = 'mb-1.5 block text-xs font-semibold text-[#52666A]';
                productLabel.textContent = 'Barang';

                const selectWrap = document.createElement('div');
                selectWrap.className = 'relative';

                const select = document.createElement('select');
                select.name = `bundle_items[${index}][product_id]`;
                select.required = true;
                select.className =
                    'bundle-product-select w-full appearance-none rounded-xl border border-[#DCE5E5] bg-[#F5F8F8] py-2.5 pl-3.5 pr-9 text-sm text-[#182B30] outline-none transition-all duration-200 focus:border-[#087F83] focus:bg-white focus:ring-2 focus:ring-[#087F83]/15 disabled:cursor-not-allowed disabled:opacity-60';

                const defaultOption = document.createElement('option');
                defaultOption.value = '';
                defaultOption.textContent = 'Pilih barang';
                select.appendChild(defaultOption);

                componentsData.forEach(function(component) {
                    const opt = document.createElement('option');
                    opt.value = String(component.id);
                    opt.dataset.price = String(component.price);
                    opt.textContent = `${component.name} \u2014 ${component.price_label}`;
                    select.appendChild(opt);
                });

                selectWrap.append(select, createChevronSvg());
                productCol.append(productLabel, selectWrap);

                // Kolom Jumlah
                const qtyCol = document.createElement('div');
                const qtyLabel = document.createElement('label');
                qtyLabel.className = 'mb-1.5 block text-xs font-semibold text-[#52666A]';
                qtyLabel.textContent = 'Jumlah';

                const qtyInput = document.createElement('input');
                qtyInput.type = 'number';
                qtyInput.name = `bundle_items[${index}][quantity]`;
                qtyInput.min = '1';
                qtyInput.max = '999';
                qtyInput.value = '1';
                qtyInput.required = true;
                qtyInput.className =
                    'bundle-qty-input w-full rounded-xl border border-[#DCE5E5] bg-[#F5F8F8] px-3.5 py-2.5 text-sm tabular-nums text-[#182B30] outline-none transition-all duration-200 focus:border-[#087F83] focus:bg-white focus:ring-2 focus:ring-[#087F83]/15 disabled:cursor-not-allowed disabled:opacity-60';

                qtyCol.append(qtyLabel, qtyInput);

                // Kolom Hapus
                const removeCol = document.createElement('div');
                removeCol.className = 'flex items-end';

                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className =
                    'remove-bundle-item inline-flex h-[42px] w-full cursor-pointer items-center justify-center gap-1.5 rounded-xl border border-[#F3C6C6] bg-[#FDF1F1] px-3.5 text-xs font-semibold text-[#C94545] outline-none transition-colors duration-200 hover:border-[#DC5555] hover:bg-[#FCE4E4] focus-visible:ring-2 focus-visible:ring-[#DC5555]/30 disabled:cursor-not-allowed disabled:opacity-45 sm:w-auto';
                const btnText = document.createElement('span');
                btnText.textContent = 'Hapus';
                removeBtn.append(createTrashSvg(), btnText);

                removeCol.appendChild(removeBtn);

                wrapper.append(productCol, qtyCol, removeCol);
                return wrapper;
            }

            addButton?.addEventListener('click', function() {
                if (!bundleItems) return;
                const row = buildBundleRow(itemIndex);
                bundleItems.appendChild(row);
                itemIndex++;
                updateRemoveButtons();
                updateBundleEstimate();
            });

            bundleItems?.addEventListener('click', function(event) {
                const removeBtn = event.target.closest('.remove-bundle-item');
                if (!removeBtn || removeBtn.disabled) return;

                const activeRows = Array.from(bundleItems.querySelectorAll('.bundle-item'))
                    .filter((row) => row.dataset.removing !== '1');
                if (activeRows.length <= 1) return;

                const row = removeBtn.closest('.bundle-item');
                if (!row) return;

                row.dataset.removing = '1';
                updateRemoveButtons();

                if (prefersReduced) {
                    row.remove();
                    updateBundleEstimate();
                } else {
                    row.classList.add('gx-pc-row-out');
                    setTimeout(function() {
                        row.remove();
                        updateRemoveButtons();
                        updateBundleEstimate();
                    }, 190);
                }
            });

            bundleItems?.addEventListener('change', updateBundleEstimate);
            bundleItems?.addEventListener('input', updateBundleEstimate);

            updateRemoveButtons();
            updateFields(false);

            // --------------------------------------------------------------
            // 6. Unggah Foto dengan Pratinjau Langsung & Drag-and-Drop
            // --------------------------------------------------------------
            const fileInput = document.getElementById('listing-images');
            const dropzone = document.getElementById('image-dropzone');
            const previewGrid = document.getElementById('image-preview-grid');
            const countBadge = document.getElementById('image-count-badge');
            const clearAllBtn = document.getElementById('image-clear-all');
            const feedbackBox = document.getElementById('image-feedback');
            const feedbackText = document.getElementById('image-feedback-text');

            const MAX_FILES = 5;
            const MAX_BYTES = 2 * 1024 * 1024;
            const ALLOWED_EXT = /\.(jpe?g|png|webp)$/i;
            const ALLOWED_MIME = ['image/jpeg', 'image/png', 'image/webp'];

            const supportsDataTransfer = (function() {
                try {
                    const dt = new DataTransfer();
                    return Boolean(dt && dt.items);
                } catch (e) {
                    return false;
                }
            })();

            let managedFiles = [];
            let previewUrls = [];

            function fileKey(file) {
                return `${file.name}__${file.size}__${file.lastModified}`;
            }

            function formatBytes(bytes) {
                if (bytes >= 1024 * 1024) {
                    return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
                }
                return `${Math.max(1, Math.round(bytes / 1024))} KB`;
            }

            function syncInputFiles() {
                if (!supportsDataTransfer || !fileInput) return;
                const dt = new DataTransfer();
                managedFiles.forEach((file) => dt.items.add(file));
                fileInput.files = dt.files;
            }

            function revokePreviews() {
                previewUrls.forEach((url) => URL.revokeObjectURL(url));
                previewUrls = [];
            }

            function renderImagePreviews() {
                if (!previewGrid || !countBadge || !clearAllBtn) return;

                revokePreviews();
                previewGrid.replaceChildren();

                const total = managedFiles.length;
                countBadge.textContent = `${total}/${MAX_FILES} foto`;
                countBadge.className =
                    'inline-flex items-center rounded-full border px-3 py-1 text-[11px] font-bold tabular-nums ' +
                    (total > MAX_FILES
                        ? 'border-[#F3C6C6] bg-[#FDF1F1] text-[#C94545]'
                        : (total > 0
                            ? 'border-[#C3E6E2] bg-[#E8F8F6] text-[#087F83]'
                            : 'border-[#DCE5E5] bg-white text-[#52666A]'));

                clearAllBtn.classList.toggle('hidden', total === 0);
                previewGrid.classList.toggle('hidden', total === 0);
                previewGrid.classList.toggle('grid', total > 0);

                let oversizedCount = 0;
                let invalidTypeCount = 0;

                managedFiles.forEach(function(file, idx) {
                    const isValidType =
                        (file.type && ALLOWED_MIME.includes(file.type.toLowerCase())) ||
                        ALLOWED_EXT.test(file.name);
                    const isTooLarge = file.size > MAX_BYTES;

                    if (!isValidType) invalidTypeCount++;
                    if (isTooLarge) oversizedCount++;

                    const hasIssue = !isValidType || isTooLarge;

                    const card = document.createElement('div');
                    card.className =
                        'group relative overflow-hidden rounded-xl border bg-white ' +
                        (hasIssue ? 'border-[#F3C6C6]' : 'border-[#DCE5E5]') +
                        (prefersReduced ? '' : ' gx-pc-panel-in');

                    const thumbBox = document.createElement('div');
                    thumbBox.className = 'relative aspect-square w-full overflow-hidden bg-[#EFF5F5]';

                    if (isValidType) {
                        const url = URL.createObjectURL(file);
                        previewUrls.push(url);
                        const img = document.createElement('img');
                        img.src = url;
                        img.alt = file.name;
                        img.className = 'h-full w-full object-cover';
                        thumbBox.appendChild(img);
                    } else {
                        const fallback = document.createElement('div');
                        fallback.className =
                            'flex h-full w-full items-center justify-center bg-[#FDF1F1] px-2 text-center text-[11px] font-semibold text-[#C94545]';
                        fallback.textContent = 'Format tidak valid';
                        thumbBox.appendChild(fallback);
                    }

                    if (idx === 0) {
                        const coverBadge = document.createElement('span');
                        coverBadge.className =
                            'absolute left-2 top-2 rounded-full bg-[#043F42]/90 px-2 py-0.5 text-[10px] font-bold uppercase tracking-[0.06em] text-white backdrop-blur-sm';
                        coverBadge.textContent = 'Utama';
                        thumbBox.appendChild(coverBadge);
                    }

                    if (hasIssue) {
                        const issueBadge = document.createElement('span');
                        issueBadge.className =
                            'absolute bottom-2 left-2 rounded-full bg-[#DC5555] px-2 py-0.5 text-[10px] font-bold text-white shadow-sm';
                        issueBadge.textContent = !isValidType ? 'Format salah' : '> 2 MB';
                        thumbBox.appendChild(issueBadge);
                    }

                    if (supportsDataTransfer) {
                        const removeBtn = document.createElement('button');
                        removeBtn.type = 'button';
                        removeBtn.dataset.removeImageIdx = String(idx);
                        removeBtn.setAttribute('aria-label', `Hapus ${file.name}`);
                        removeBtn.className =
                            'absolute right-2 top-2 flex h-6 w-6 cursor-pointer items-center justify-center rounded-full bg-[#043F42]/80 text-xs font-bold text-white transition hover:bg-[#DC5555]';
                        removeBtn.textContent = '\u00d7';
                        thumbBox.appendChild(removeBtn);
                    }

                    const meta = document.createElement('div');
                    meta.className = 'px-2.5 py-2';

                    const nameEl = document.createElement('p');
                    nameEl.className = 'truncate text-[11px] font-semibold text-[#182B30]';
                    nameEl.textContent = file.name;

                    const sizeEl = document.createElement('p');
                    sizeEl.className =
                        'text-[10.5px] font-medium tabular-nums ' +
                        (isTooLarge ? 'text-[#C94545]' : 'text-[#7D9195]');
                    sizeEl.textContent = formatBytes(file.size);

                    meta.append(nameEl, sizeEl);
                    card.append(thumbBox, meta);
                    previewGrid.appendChild(card);
                });

                const warnings = [];
                if (total > MAX_FILES) {
                    warnings.push(`Maksimal ${MAX_FILES} foto. Hapus ${total - MAX_FILES} foto sebelum mengirim.`);
                }
                if (invalidTypeCount > 0) {
                    warnings.push(`${invalidTypeCount} foto berformat selain JPG, PNG, atau WEBP.`);
                }
                if (oversizedCount > 0) {
                    warnings.push(`${oversizedCount} foto melebihi batas 2 MB.`);
                }

                if (feedbackBox && feedbackText) {
                    if (warnings.length) {
                        feedbackText.textContent = warnings.join(' ');
                        feedbackBox.classList.remove('hidden');
                        feedbackBox.classList.add('flex');
                    } else {
                        feedbackText.textContent = '';
                        feedbackBox.classList.add('hidden');
                        feedbackBox.classList.remove('flex');
                    }
                }
            }

            function addFiles(incomingFiles) {
                const list = Array.from(incomingFiles || []);
                if (!list.length) return;

                if (supportsDataTransfer) {
                    const seen = new Set(managedFiles.map(fileKey));
                    list.forEach(function(file) {
                        const key = fileKey(file);
                        if (!seen.has(key)) {
                            seen.add(key);
                            managedFiles.push(file);
                        }
                    });
                    syncInputFiles();
                } else {
                    managedFiles = list;
                }

                renderImagePreviews();
            }

            fileInput?.addEventListener('change', function() {
                if (!fileInput.files || fileInput.files.length === 0) {
                    if (supportsDataTransfer && managedFiles.length > 0) {
                        syncInputFiles();
                    }
                    return;
                }
                addFiles(fileInput.files);
            });

            if (dropzone) {
                ['dragenter', 'dragover'].forEach(function(evtName) {
                    dropzone.addEventListener(evtName, function(e) {
                        e.preventDefault();
                        dropzone.classList.add('is-dragover');
                    });
                });

                ['dragleave', 'drop'].forEach(function(evtName) {
                    dropzone.addEventListener(evtName, function(e) {
                        e.preventDefault();
                        dropzone.classList.remove('is-dragover');
                    });
                });

                dropzone.addEventListener('drop', function(e) {
                    if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length) {
                        addFiles(e.dataTransfer.files);
                    }
                });
            }

            previewGrid?.addEventListener('click', function(event) {
                const btn = event.target.closest('[data-remove-image-idx]');
                if (!btn || !supportsDataTransfer) return;
                const idx = Number(btn.dataset.removeImageIdx);
                if (Number.isNaN(idx)) return;
                managedFiles.splice(idx, 1);
                syncInputFiles();
                renderImagePreviews();
            });

            clearAllBtn?.addEventListener('click', function() {
                managedFiles = [];
                if (fileInput) fileInput.value = '';
                renderImagePreviews();
            });

            window.addEventListener('beforeunload', revokePreviews);

            // --------------------------------------------------------------
            // 7. Double-Submit Guard + Spinner Tombol Submit
            // --------------------------------------------------------------
            const form = document.getElementById('product-create-form');
            const submitBtn = document.getElementById('submit-listing-btn');

            form?.addEventListener('submit', function(e) {
                if (form.dataset.submitting === '1') {
                    e.preventDefault();
                    return;
                }
                form.dataset.submitting = '1';

                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML =
                        '<svg class="gx-pc-spinner h-4 w-4 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none">' +
                        '<circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" class="opacity-25"></circle>' +
                        '<path d="M22 12a10 10 0 0 0-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round"></path>' +
                        '</svg><span>Mengirim...</span>';
                }
            });
        })();
    </script>

@endsection