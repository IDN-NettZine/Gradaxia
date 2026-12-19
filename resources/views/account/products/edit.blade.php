@extends('layouts.student')

@section('title', 'Edit Produk')
@section('page-heading', 'Edit Produk')

@section('content')

    @php
        $typeMeta = match ($product->type) {
            'goods' => ['label' => 'Barang', 'desc' => 'Listing barang fisik'],
            'service' => ['label' => 'Jasa', 'desc' => 'Listing layanan atau keahlian'],
            'bundle' => ['label' => 'Bundle', 'desc' => 'Paket beberapa barang'],
            default => ['label' => ucfirst((string) $product->type), 'desc' => 'Tipe listing aktif'],
        };

        $isBundle = $product->type === 'bundle';
        $photoStepNumber = $isBundle ? 3 : 2;

        $existingImages = $product->images ?? collect();
        $existingImagesCount = $existingImages->count();
        $remainingImageSlots = max(0, 5 - $existingImagesCount);

        $inputBase =
            'w-full scroll-mt-28 rounded-xl border border-[#DCE5E5] bg-[#F5F8F8] px-4 py-2.5 text-sm text-[#182B30] placeholder:text-[#839599] outline-none transition-all duration-200 focus:border-[#087F83] focus:bg-white focus:ring-2 focus:ring-[#087F83]/15 disabled:cursor-not-allowed disabled:opacity-60';
        $selectBase =
            'w-full scroll-mt-28 appearance-none rounded-xl border border-[#DCE5E5] bg-[#F5F8F8] py-2.5 pl-4 pr-10 text-sm text-[#182B30] outline-none transition-all duration-200 focus:border-[#087F83] focus:bg-white focus:ring-2 focus:ring-[#087F83]/15 disabled:cursor-not-allowed disabled:opacity-60';

        $oldItems = [];
        $nextBundleIndex = 0;
        $componentsData = [];

        if ($isBundle) {
            $oldItems = old(
                'bundle_items',
                $product->bundleItems
                    ->map(
                        fn($item) => [
                            'product_id' => $item->component_product_id,
                            'quantity' => $item->quantity,
                        ],
                    )
                    ->toArray(),
            );

            if (!is_array($oldItems)) {
                $oldItems = [];
            }

            $numericBundleKeys = array_filter(array_keys($oldItems), 'is_numeric');
            $nextBundleIndex = !empty($numericBundleKeys) ? ((int) max($numericBundleKeys)) + 1 : 0;

            $componentsData = $components
                ->map(function ($component) {
                    $attrs = method_exists($component, 'getAttributes') ? $component->getAttributes() : [];
                    $hasPrice = array_key_exists('price', $attrs) && $attrs['price'] !== null;
                    $price = $hasPrice ? (float) $attrs['price'] : null;

                    return [
                        'id' => $component->id,
                        'name' => $component->name,
                        'price' => $price,
                        'price_label' => $price !== null ? 'Rp' . number_format($price, 0, ',', '.') : null,
                    ];
                })
                ->values()
                ->all();
        }
    @endphp

    <style>
        /* ============================================================== */
        /* SCOPED PRODUCT EDIT STYLES & SMOOTH ANIMATIONS                 */
        /* ============================================================== */
        #gx-product-edit-root {
            --gx-pe-ease: cubic-bezier(0.22, 1, 0.36, 1);
            --gx-pe-spring: cubic-bezier(0.16, 1, 0.3, 1);
            overflow-x: clip;
        }

        /* Ambient drift halus pada orb header */
        @keyframes gxPeDriftA {
            0%, 100% {
                transform: translate3d(0, 0, 0) scale(1);
            }
            50% {
                transform: translate3d(-12px, 10px, 0) scale(1.06);
            }
        }

        @keyframes gxPeDriftB {
            0%, 100% {
                transform: translate3d(0, 0, 0) scale(1);
            }
            50% {
                transform: translate3d(14px, -8px, 0) scale(1.08);
            }
        }

        /* Dot status hidup halus */
        @keyframes gxPePulseDot {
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
        @keyframes gxPeItemIn {
            from {
                opacity: 0;
                transform: translate3d(0, 10px, 0);
            }
            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        /* Transisi panel & baris baru */
        @keyframes gxPePanelIn {
            from {
                opacity: 0;
                transform: translate3d(0, 10px, 0) scale(0.992);
            }
            to {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        @keyframes gxPeSpin {
            to {
                transform: rotate(360deg);
            }
        }

        .gx-pe-orb-a {
            animation: gxPeDriftA 13s ease-in-out infinite;
        }

        .gx-pe-orb-b {
            animation: gxPeDriftB 16s ease-in-out infinite;
        }

        .gx-pe-dot-pulse {
            animation: gxPePulseDot 2.6s ease-in-out infinite;
        }

        .gx-pe-panel-in {
            animation: gxPePanelIn 0.34s var(--gx-pe-spring) both;
        }

        .gx-pe-spinner {
            animation: gxPeSpin 0.7s linear infinite;
        }

        .gx-pe-row-out {
            opacity: 0 !important;
            transform: translate3d(0, -6px, 0) scale(0.985) !important;
            transition: opacity 0.18s ease, transform 0.2s var(--gx-pe-ease) !important;
        }

        @media (prefers-reduced-motion: no-preference) {
            #gx-pe-header .gx-pe-hitem {
                animation: gxPeItemIn 0.50s var(--gx-pe-ease) backwards;
            }
            #gx-pe-header .gx-pe-hitem[data-h-i="1"] { animation-delay: 0.05s; }
            #gx-pe-header .gx-pe-hitem[data-h-i="2"] { animation-delay: 0.11s; }
            #gx-pe-header .gx-pe-hitem[data-h-i="3"] { animation-delay: 0.16s; }
            #gx-pe-header .gx-pe-hitem[data-h-i="4"] { animation-delay: 0.21s; }
        }

        /* One-shot slide-in reveal (aktif hanya setelah JS siap -> fallback 100% aman) */
        #gx-product-edit-root.gx-pe-anim-ready .gx-pe-reveal:not(.gx-pe-settled) {
            opacity: 0;
            transform: translate3d(0, 22px, 0) scale(0.99);
            will-change: opacity, transform;
            transition-property: opacity, transform !important;
            transition-duration: 0.60s, 0.72s !important;
            transition-timing-function: var(--gx-pe-ease), var(--gx-pe-spring) !important;
        }

        #gx-product-edit-root.gx-pe-anim-ready .gx-pe-reveal[data-pe-reveal="down"]:not(.gx-pe-settled) {
            transform: translate3d(0, -16px, 0) scale(0.99);
        }

        #gx-product-edit-root.gx-pe-anim-ready .gx-pe-reveal.gx-pe-in:not(.gx-pe-settled) {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        /* Shimmer sweep halus pada tombol utama */
        .gx-pe-btn-sheen {
            position: relative;
            overflow: hidden;
        }

        .gx-pe-btn-sheen::after {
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
            transition: transform 0.65s var(--gx-pe-ease);
            pointer-events: none;
        }

        .gx-pe-btn-sheen:hover:not(:disabled)::after {
            transform: translate3d(120%, 0, 0);
        }

        /* State aktif drag-and-drop zona unggah */
        #edit-image-dropzone.is-dragover {
            border-color: #087F83;
            background-color: #E8F8F6;
            box-shadow: 0 0 0 3px rgba(8, 127, 131, 0.14);
        }

        /* Dismiss alert halus */
        .gx-pe-alert-dismissing {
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
                transform 0.24s var(--gx-pe-ease),
                max-height 0.28s var(--gx-pe-ease),
                padding 0.28s var(--gx-pe-ease),
                margin 0.28s var(--gx-pe-ease) !important;
        }

        @media (prefers-reduced-motion: reduce) {
            #gx-product-edit-root.gx-pe-anim-ready .gx-pe-reveal:not(.gx-pe-settled) {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
                will-change: auto !important;
            }

            .gx-pe-orb-a,
            .gx-pe-orb-b,
            .gx-pe-dot-pulse,
            .gx-pe-panel-in,
            .gx-pe-spinner,
            #gx-pe-header .gx-pe-hitem {
                animation: none !important;
            }

            .gx-pe-btn-sheen::after {
                display: none !important;
            }
        }
    </style>

    <div id="gx-product-edit-root" data-no-reveal class="mx-auto w-full max-w-4xl space-y-5 sm:space-y-6">

        {{-- ============================================================ --}}
        {{-- HEADER EDIT PRODUK (serasi dengan panel Gradexia)            --}}
        {{-- ============================================================ --}}
        <header id="gx-pe-header" data-pe-reveal="down"
            class="gx-pe-reveal relative overflow-hidden rounded-2xl border border-[#DCE8E8] bg-[#EFF5F5] px-5 py-5 sm:px-7 sm:py-6">

            {{-- Dekorasi latar halus --}}
            <div aria-hidden="true"
                class="gx-pe-orb-a pointer-events-none absolute -right-14 -top-14 h-48 w-48 rounded-full bg-[#08BDB5]/[0.13] blur-2xl">
            </div>
            <div aria-hidden="true"
                class="gx-pe-orb-b pointer-events-none absolute -bottom-16 left-1/3 h-36 w-36 rounded-full bg-[#087F83]/[0.07] blur-2xl">
            </div>
            <div aria-hidden="true"
                class="pointer-events-none absolute inset-y-0 right-0 hidden w-56 opacity-[0.26] sm:block"
                style="background-image: radial-gradient(circle at 1px 1px, #087F83 1px, transparent 0); background-size: 18px 18px; -webkit-mask-image: linear-gradient(to left, rgba(0,0,0,0.85), transparent); mask-image: linear-gradient(to left, rgba(0,0,0,0.85), transparent);">
            </div>

            <div class="relative z-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div class="min-w-0">
                    <div data-h-i="1" class="gx-pe-hitem mb-2.5 flex flex-wrap items-center gap-2">
                        <span
                            class="inline-flex items-center gap-2 rounded-full border border-[#C3E6E2] bg-white/85 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.16em] text-[#087F83] backdrop-blur-sm">
                            <span class="gx-pe-dot-pulse h-1.5 w-1.5 rounded-full bg-[#08BDB5]"
                                aria-hidden="true"></span>
                            Seller Center
                        </span>
                        <span
                            class="inline-flex items-center rounded-full border border-[#CFDCDC] bg-white/80 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.10em] text-[#2E4348]">
                            {{ $typeMeta['label'] }}
                        </span>
                    </div>

                    <h1 data-h-i="2"
                        class="gx-pe-hitem font-heading text-2xl font-extrabold tracking-tight text-[#182B30] sm:text-3xl">
                        Edit Produk<span class="text-[#08BDB5]">.</span>
                    </h1>

                    <p data-h-i="3" class="gx-pe-hitem mt-1.5 max-w-xl text-sm leading-relaxed text-[#52666A]">
                        Perbarui informasi produk Gradexia.
                    </p>
                </div>

                <a href="{{ route('account.products.index') }}" data-h-i="4"
                    class="gx-pe-hitem group inline-flex h-10 w-fit shrink-0 items-center gap-2 rounded-full border border-[#CFDCDC] bg-white/95 px-4 text-xs font-semibold text-[#2E4348] shadow-sm shadow-[#043F42]/[0.04] outline-none backdrop-blur-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-[#087F83] hover:bg-[#E8F8F6] hover:text-[#043F42] focus-visible:ring-2 focus-visible:ring-[#087F83]/30">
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
            <div data-gx-alert role="alert" data-pe-reveal="down"
                class="gx-pe-reveal scroll-mt-28 flex items-start justify-between gap-3 rounded-xl border border-[#F3C6C6] bg-[#FDF1F1] px-4 py-3.5 text-sm text-[#B83B3B] sm:px-5">
                <div class="flex min-w-0 items-start gap-3">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#DC5555]" aria-hidden="true" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 8v4" />
                        <path d="M12 16h.01" />
                    </svg>
                    <div class="min-w-0">
                        <p class="font-bold text-[#9C2F2F]">Ada kesalahan yang perlu diperbaiki:</p>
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
        {{-- FORM EDIT PRODUK                                             --}}
        {{-- ============================================================ --}}
        <form id="product-edit-form" action="{{ route('account.products.update', $product) }}" method="POST"
            enctype="multipart/form-data" class="space-y-5 sm:space-y-6">

            @csrf
            @method('PUT')

            {{-- 1. Informasi Produk --}}
            <section data-pe-reveal="up"
                class="gx-pe-reveal overflow-hidden rounded-2xl border border-[#DCE5E5] bg-white shadow-sm shadow-[#043F42]/[0.03]">

                <div class="flex items-center gap-3 border-b border-[#EDF1F1] bg-[#F5F8F8] px-5 py-4 sm:px-6">
                    <span
                        class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg border border-[#C3E6E2] bg-[#E8F8F6] text-xs font-extrabold tabular-nums text-[#087F83]">
                        1
                    </span>
                    <div class="min-w-0">
                        <h2 class="font-heading text-base font-extrabold tracking-tight text-[#182B30]">
                            Informasi Produk
                        </h2>
                        <p class="text-xs text-[#64787C]">
                            Perbarui detail utama agar listing tetap akurat dan menarik.
                        </p>
                    </div>
                </div>

                <div class="space-y-5 p-5 sm:p-6">

                    {{-- Tipe Produk (Read-only) --}}
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-[#182B30]">
                            Tipe Produk
                        </label>

                        <div
                            class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-[#DCE5E5] bg-[#EFF5F5] px-4 py-3">
                            <div class="flex items-center gap-3">
                                <span
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-[#C3E6E2] bg-white text-[#087F83]">
                                    @if ($product->type === 'goods')
                                        <svg class="h-4.5 w-4.5" aria-hidden="true" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="1.9"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m7.5 4.27 9 5.15" />
                                            <path
                                                d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                            <path d="m3.3 7 8.7 5 8.7-5" />
                                            <path d="M12 22V12" />
                                        </svg>
                                    @elseif ($product->type === 'service')
                                        <svg class="h-4.5 w-4.5" aria-hidden="true" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="1.9"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path
                                                d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z" />
                                        </svg>
                                    @else
                                        <svg class="h-4.5 w-4.5" aria-hidden="true" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="1.9"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <polygon points="12 2 2 7 12 12 22 7 12 2" />
                                            <polyline points="2 17 12 22 22 17" />
                                            <polyline points="2 12 12 17 22 12" />
                                        </svg>
                                    @endif
                                </span>
                                <div>
                                    <p class="font-heading text-sm font-extrabold text-[#182B30]">
                                        {{ $typeMeta['label'] }}
                                    </p>
                                    <p class="text-xs text-[#64787C]">
                                        {{ $typeMeta['desc'] }}
                                    </p>
                                </div>
                            </div>

                            <span
                                class="inline-flex items-center gap-1.5 rounded-full border border-[#CFDCDC] bg-white px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.08em] text-[#52666A]">
                                <svg class="h-3 w-3 text-[#7D9195]" aria-hidden="true" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                </svg>
                                Terkunci
                            </span>
                        </div>

                        <p class="mt-1.5 text-xs text-[#7D9195]">
                            Tipe produk tidak dapat diubah setelah listing dibuat.
                        </p>
                    </div>

                    {{-- Nama Produk --}}
                    <div>
                        <label for="edit-product-name" class="mb-1.5 block text-sm font-semibold text-[#182B30]">
                            Nama Produk <span class="text-[#DC5555]">*</span>
                        </label>
                        <input id="edit-product-name" type="text" name="name"
                            value="{{ old('name', $product->name) }}" required
                            placeholder="Contoh: Mouse Logitech G102"
                            class="{{ $inputBase }} @error('name') border-[#DC5555] bg-[#FDF1F1]/40 focus:border-[#DC5555] focus:ring-[#DC5555]/15 @enderror">

                        @error('name')
                            <p class="mt-1.5 text-xs font-medium text-[#C94545]">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Kategori & Harga --}}
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="edit-product-category"
                                class="mb-1.5 block text-sm font-semibold text-[#182B30]">
                                Kategori <span class="text-[#DC5555]">*</span>
                            </label>
                            <div class="relative">
                                <select id="edit-product-category" name="category_id" required
                                    class="{{ $selectBase }} @error('category_id') border-[#DC5555] bg-[#FDF1F1]/40 focus:border-[#DC5555] focus:ring-[#DC5555]/15 @enderror">
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            @selected(old('category_id', $product->category_id) == $category->id)>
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
                            @error('category_id')
                                <p class="mt-1.5 text-xs font-medium text-[#C94545]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="edit-product-price" class="mb-1.5 block text-sm font-semibold text-[#182B30]">
                                Harga <span class="text-[#DC5555]">*</span>
                            </label>
                            <div
                                class="flex items-center overflow-hidden rounded-xl border bg-[#F5F8F8] transition-all duration-200 focus-within:bg-white focus-within:ring-2 {{ $errors->has('price') ? 'border-[#DC5555] focus-within:border-[#DC5555] focus-within:ring-[#DC5555]/15' : 'border-[#DCE5E5] focus-within:border-[#087F83] focus-within:ring-[#087F83]/15' }}">
                                <span
                                    class="flex h-full shrink-0 select-none items-center border-r border-[#DCE5E5] bg-[#EFF5F5] px-3.5 py-2.5 text-sm font-bold text-[#52666A]">
                                    Rp
                                </span>
                                <input id="edit-product-price" type="number" name="price" min="0" step="100"
                                    value="{{ old('price', $product->price) }}" required
                                    placeholder="Contoh: 150000"
                                    class="w-full min-w-0 scroll-mt-28 bg-transparent px-3.5 py-2.5 text-sm tabular-nums text-[#182B30] placeholder:text-[#839599] outline-none">
                            </div>
                            <p id="edit-price-preview"
                                class="mt-1.5 hidden text-[11px] font-semibold tabular-nums text-[#087F83]"></p>
                            @error('price')
                                <p class="mt-1.5 text-xs font-medium text-[#C94545]">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Deskripsi --}}
                    <div>
                        <div class="mb-1.5 flex items-center justify-between gap-2">
                            <label for="edit-product-description" class="text-sm font-semibold text-[#182B30]">
                                Deskripsi
                            </label>
                            <span id="edit-description-counter"
                                class="text-[11px] font-medium tabular-nums text-[#839599]">
                                0 karakter
                            </span>
                        </div>
                        <textarea id="edit-product-description" name="description" rows="5"
                            placeholder="Jelaskan kondisi, spesifikasi, atau detail penting produk..."
                            class="{{ $inputBase }} resize-y leading-relaxed @error('description') border-[#DC5555] bg-[#FDF1F1]/40 focus:border-[#DC5555] focus:ring-[#DC5555]/15 @enderror">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <p class="mt-1.5 text-xs font-medium text-[#C94545]">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </section>

            {{-- 2. Komponen Bundle (khusus tipe bundle) --}}
            @if ($isBundle)
                <section data-pe-reveal="up"
                    class="gx-pe-reveal overflow-hidden rounded-2xl border border-[#C3E6E2] bg-white shadow-sm shadow-[#043F42]/[0.03]">

                    <div
                        class="flex flex-wrap items-center justify-between gap-3 border-b border-[#D9EFECE6] bg-[#EDF8F6] px-5 py-4 sm:px-6">
                        <div class="flex items-center gap-3">
                            <span
                                class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg border border-[#C3E6E2] bg-white text-xs font-extrabold tabular-nums text-[#087F83]">
                                2
                            </span>
                            <div class="min-w-0">
                                <h2 class="font-heading text-base font-extrabold tracking-tight text-[#043F42]">
                                    Komponen Bundle
                                </h2>
                                <p class="text-xs text-[#52666A]">
                                    Atur target program studi dan barang yang termasuk dalam paket ini.
                                </p>
                            </div>
                        </div>

                        <div id="edit-bundle-estimate"
                            class="hidden items-center gap-1.5 rounded-full border border-[#C3E6E2] bg-white px-3 py-1 text-[11px] font-semibold tabular-nums text-[#087F83]">
                            <span class="text-[#64787C]">Total komponen:</span>
                            <strong id="edit-bundle-estimate-value" class="text-[#043F42]">Rp0</strong>
                        </div>
                    </div>

                    <div class="space-y-5 p-5 sm:p-6">

                        {{-- Target Program Studi --}}
                        <div>
                            <label for="edit-target-program"
                                class="mb-1.5 block text-sm font-semibold text-[#182B30]">
                                Target Program Studi
                            </label>
                            <div class="relative">
                                <select id="edit-target-program" name="target_study_program_id"
                                    class="{{ $selectBase }}">
                                    <option value="">Semua Program Studi</option>
                                    @foreach ($studyPrograms as $program)
                                        <option value="{{ $program->id }}"
                                            @selected(old('target_study_program_id', $product->target_study_program_id) == $program->id)>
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

                        {{-- Daftar Baris Komponen --}}
                        <div class="space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-sm font-semibold text-[#182B30]">
                                    Daftar Barang dalam Paket
                                </span>
                                <span id="edit-bundle-count"
                                    class="inline-flex items-center rounded-full border border-[#DCE5E5] bg-[#F5F8F8] px-2.5 py-0.5 text-[11px] font-bold tabular-nums text-[#52666A]">
                                    {{ count($oldItems) }} item
                                </span>
                            </div>

                            <div id="bundle-items" class="space-y-3">
                                @foreach ($oldItems as $index => $item)
                                    @php
                                        $itemProductId = is_array($item) ? ($item['product_id'] ?? '') : '';
                                        $itemQty = is_array($item) ? ($item['quantity'] ?? 1) : 1;
                                    @endphp
                                    <div
                                        class="bundle-row grid grid-cols-1 gap-3 rounded-xl border border-[#C3E6E2] bg-[#F7FBFA] p-4 sm:grid-cols-[1fr_110px_auto]">
                                        <div>
                                            <label class="mb-1.5 block text-xs font-semibold text-[#52666A]">
                                                Barang
                                            </label>
                                            <div class="relative">
                                                <select name="bundle_items[{{ $index }}][product_id]" required
                                                    class="bundle-product-select w-full appearance-none rounded-xl border border-[#DCE5E5] bg-white py-2.5 pl-3.5 pr-9 text-sm text-[#182B30] outline-none transition-all duration-200 focus:border-[#087F83] focus:ring-2 focus:ring-[#087F83]/15">
                                                    <option value="">Pilih barang</option>
                                                    @foreach ($components as $component)
                                                        @php
                                                            $attrs = method_exists($component, 'getAttributes')
                                                                ? $component->getAttributes()
                                                                : [];
                                                            $compPrice =
                                                                array_key_exists('price', $attrs) &&
                                                                $attrs['price'] !== null
                                                                ? (float) $attrs['price']
                                                                : null;
                                                        @endphp
                                                        <option value="{{ $component->id }}"
                                                            @if ($compPrice !== null) data-price="{{ $compPrice }}" @endif
                                                            @selected($itemProductId == $component->id)>
                                                            {{ $component->name }}@if ($compPrice !== null)
                                                                — Rp{{ number_format($compPrice, 0, ',', '.') }}
                                                            @endif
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
                                                min="1" max="999" value="{{ $itemQty }}" required
                                                class="bundle-qty-input w-full rounded-xl border border-[#DCE5E5] bg-white px-3.5 py-2.5 text-sm tabular-nums text-[#182B30] outline-none transition-all duration-200 focus:border-[#087F83] focus:ring-2 focus:ring-[#087F83]/15">
                                        </div>

                                        <div class="flex items-end">
                                            <button type="button"
                                                class="remove-bundle-row inline-flex h-[42px] w-full cursor-pointer items-center justify-center gap-1.5 rounded-xl border border-[#F3C6C6] bg-[#FDF1F1] px-3.5 text-xs font-semibold text-[#C94545] outline-none transition-colors duration-200 hover:border-[#DC5555] hover:bg-[#FCE4E4] focus-visible:ring-2 focus-visible:ring-[#DC5555]/30 disabled:cursor-not-allowed disabled:opacity-45 sm:w-auto">
                                                <svg class="h-3.5 w-3.5 shrink-0" aria-hidden="true"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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

                            <div class="pt-1">
                                <button type="button" id="add-component"
                                    class="inline-flex h-10 cursor-pointer items-center gap-1.5 rounded-full border border-[#087F83] bg-white px-4 text-xs font-semibold text-[#087F83] outline-none transition-all duration-200 hover:border-[#043F42] hover:bg-[#043F42] hover:text-white active:scale-[0.98] focus-visible:ring-2 focus-visible:ring-[#087F83]/35">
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
                                        <path
                                            d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z" />
                                        <path d="M12 9v4" />
                                        <path d="M12 17h.01" />
                                    </svg>
                                    <span>
                                        Belum ada barang lain yang tersedia untuk dijadikan komponen bundle.
                                    </span>
                                </div>
                            @endif
                        </div>

                    </div>
                </section>
            @endif

            {{-- Foto Produk --}}
            <section data-pe-reveal="up"
                class="gx-pe-reveal overflow-hidden rounded-2xl border border-[#DCE5E5] bg-white shadow-sm shadow-[#043F42]/[0.03]">

                <div
                    class="flex flex-wrap items-center justify-between gap-3 border-b border-[#EDF1F1] bg-[#F5F8F8] px-5 py-4 sm:px-6">
                    <div class="flex items-center gap-3">
                        <span
                            class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg border border-[#C3E6E2] bg-[#E8F8F6] text-xs font-extrabold tabular-nums text-[#087F83]">
                            {{ $photoStepNumber }}
                        </span>
                        <div class="min-w-0">
                            <h2 class="font-heading text-base font-extrabold tracking-tight text-[#182B30]">
                                Gambar Produk
                            </h2>
                            <p class="text-xs text-[#64787C]">
                                Maksimal 5 gambar secara keseluruhan. Gambar lama tetap tersimpan.
                            </p>
                        </div>
                    </div>

                    <span id="edit-image-total-badge"
                        data-existing-count="{{ $existingImagesCount }}"
                        class="inline-flex items-center rounded-full border px-3 py-1 text-[11px] font-bold tabular-nums {{ $existingImagesCount >= 5 ? 'border-[#F0D9AC] bg-[#FEF8EC] text-[#9A6A16]' : 'border-[#C3E6E2] bg-[#E8F8F6] text-[#087F83]' }}">
                        {{ $existingImagesCount }}/5 gambar
                    </span>
                </div>

                <div class="space-y-5 p-5 sm:p-6">

                    {{-- Gambar Saat Ini --}}
                    <div class="space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="text-sm font-semibold text-[#182B30]">
                                Gambar Produk Saat Ini
                            </h3>
                            <span class="text-xs font-medium tabular-nums text-[#7D9195]">
                                {{ $existingImagesCount }} tersimpan
                            </span>
                        </div>

                        @if ($existingImages->isNotEmpty())
                            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-5">
                                @foreach ($existingImages as $image)
                                    <div
                                        class="group relative overflow-hidden rounded-xl border border-[#DCE5E5] bg-[#EFF5F5]">
                                        <div class="relative aspect-square w-full overflow-hidden">
                                            <img src="{{ asset('storage/' . $image->image_path) }}"
                                                alt="{{ $product->name }}"
                                                class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                                                onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">
                                            <div
                                                class="hidden h-full w-full flex-col items-center justify-center gap-1 bg-[#EFF5F5] px-2 text-center text-[11px] font-semibold text-[#7D9195]">
                                                <svg class="h-5 w-5 text-[#9FB0B3]" aria-hidden="true"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="1.8" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <rect width="18" height="18" x="3" y="3" rx="2"
                                                        ry="2" />
                                                    <circle cx="9" cy="9" r="2" />
                                                    <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                                </svg>
                                                <span>Tidak tersedia</span>
                                            </div>

                                            @if ($loop->first)
                                                <span
                                                    class="absolute left-2 top-2 rounded-full bg-[#043F42]/90 px-2 py-0.5 text-[10px] font-bold uppercase tracking-[0.06em] text-white backdrop-blur-sm">
                                                    Utama
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div
                                class="flex items-center gap-3 rounded-xl border border-dashed border-[#CFDCDC] bg-[#F5F8F8] px-4 py-5 text-xs text-[#64787C]">
                                <svg class="h-5 w-5 shrink-0 text-[#839599]" aria-hidden="true" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                                    <circle cx="9" cy="9" r="2" />
                                    <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                </svg>
                                <span>Belum ada gambar tersimpan untuk produk ini.</span>
                            </div>
                        @endif
                    </div>

                    <div class="border-t border-[#EDF1F1]"></div>

                    {{-- Tambah Gambar Baru --}}
                    <div class="space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <h3 class="text-sm font-semibold text-[#182B30]">
                                    Tambah Gambar
                                </h3>
                                <p class="mt-0.5 text-xs text-[#64787C]">
                                    Format JPG, PNG, atau WEBP. Maksimal 2 MB per gambar.
                                </p>
                            </div>

                            <div class="flex items-center gap-2">
                                <span id="edit-new-image-count"
                                    class="hidden items-center rounded-full border border-[#C3E6E2] bg-[#E8F8F6] px-2.5 py-0.5 text-[11px] font-bold tabular-nums text-[#087F83]">
                                    +0 baru
                                </span>
                                <button type="button" id="edit-image-clear-all"
                                    class="hidden cursor-pointer rounded-full border border-[#F3C6C6] bg-[#FDF1F1] px-3 py-1 text-[11px] font-semibold text-[#C94545] transition-colors duration-200 hover:bg-[#FCE4E4]">
                                    Hapus pilihan
                                </button>
                            </div>
                        </div>

                        @if ($remainingImageSlots === 0)
                            <div
                                class="flex items-start gap-2.5 rounded-xl border border-[#F0D9AC] bg-[#FEF8EC] px-4 py-3 text-xs leading-relaxed text-[#9A6A16]">
                                <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#B87D14]" aria-hidden="true"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="M12 8v4" />
                                    <path d="M12 16h.01" />
                                </svg>
                                <span>
                                    Batas maksimal 5 gambar sudah terpenuhi oleh gambar yang tersimpan. Penambahan
                                    gambar baru mungkin akan ditolak saat disimpan.
                                </span>
                            </div>
                        @endif

                        {{-- Dropzone Unggah Foto Baru --}}
                        <div id="edit-image-dropzone"
                            class="group relative flex flex-col items-center justify-center rounded-2xl border-2 border-dashed border-[#CFDCDC] bg-[#F5F8F8] px-6 py-8 text-center transition-all duration-200 hover:border-[#087F83] hover:bg-[#EDF8F6]/60">

                            <input id="edit-product-images" type="file" name="images[]" multiple
                                accept="image/jpeg,image/png,image/webp" aria-label="Tambah gambar produk"
                                class="absolute inset-0 z-10 h-full w-full cursor-pointer opacity-0">

                            <div
                                class="mb-3 flex h-11 w-11 items-center justify-center rounded-2xl border border-[#C3E6E2] bg-white text-[#087F83] shadow-sm transition-transform duration-200 group-hover:scale-105">
                                <svg class="h-5 w-5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.85" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                    <polyline points="17 8 12 3 7 8" />
                                    <line x1="12" x2="12" y1="3" y2="15" />
                                </svg>
                            </div>

                            <p class="font-heading text-sm font-bold text-[#182B30]">
                                Seret &amp; lepas foto baru, atau
                                <span
                                    class="text-[#087F83] underline decoration-[#C3E6E2] underline-offset-2">pilih file</span>
                            </p>
                            <p class="mt-1 text-xs text-[#64787C]">
                                @if ($remainingImageSlots > 0)
                                    Sisa slot tersedia: <strong class="tabular-nums text-[#043F42]">{{ $remainingImageSlots }}</strong>
                                    gambar.
                                @else
                                    Maksimal 5 gambar secara keseluruhan telah tercapai.
                                @endif
                            </p>
                        </div>

                        {{-- Peringatan Validasi Klien (non-blocking) --}}
                        <div id="edit-image-feedback" role="status"
                            class="hidden items-start gap-2.5 rounded-xl border border-[#F3C6C6] bg-[#FDF1F1] px-4 py-3 text-xs font-medium text-[#B83B3B]">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#DC5555]" aria-hidden="true"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"
                                stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10" />
                                <path d="M12 8v4" />
                                <path d="M12 16h.01" />
                            </svg>
                            <span id="edit-image-feedback-text"></span>
                        </div>

                        @error('images')
                            <p class="text-xs font-medium text-[#C94545]">{{ $message }}</p>
                        @enderror
                        @error('images.*')
                            <p class="text-xs font-medium text-[#C94545]">{{ $message }}</p>
                        @enderror

                        {{-- Grid Pratinjau Foto Baru --}}
                        <div id="edit-image-preview-grid"
                            class="hidden grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-5"></div>
                    </div>

                </div>
            </section>

            {{-- Footer Aksi Form --}}
            <div data-pe-reveal="up"
                class="gx-pe-reveal flex flex-col justify-between gap-4 rounded-2xl border border-[#DCE5E5] bg-white px-5 py-4 shadow-sm shadow-[#043F42]/[0.03] sm:flex-row sm:items-center sm:px-6">

                <div class="flex items-center gap-2 text-xs font-medium text-[#64787C]">
                    <span
                        class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#E8F8F6] text-[#087F83]">
                        <svg class="h-3.5 w-3.5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                    </span>
                    <span>Pastikan seluruh informasi yang diperbarui sudah akurat sebelum disimpan.</span>
                </div>

                <div class="flex flex-col-reverse gap-2.5 sm:shrink-0 sm:flex-row sm:items-center">
                    <a href="{{ route('account.products.index') }}"
                        class="inline-flex h-11 items-center justify-center rounded-full border border-[#CFDCDC] bg-white px-6 text-sm font-semibold text-[#2E4348] outline-none transition-colors duration-200 hover:border-[#087F83] hover:bg-[#E8F8F6] hover:text-[#043F42] focus-visible:ring-2 focus-visible:ring-[#087F83]/30">
                        Batal
                    </a>

                    <button type="submit" id="submit-edit-btn"
                        class="gx-pe-btn-sheen group inline-flex h-11 cursor-pointer items-center justify-center gap-2 rounded-full bg-[#043F42] px-7 text-sm font-semibold text-white shadow-sm outline-none transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#087F83] hover:shadow-md hover:shadow-[#043F42]/20 active:scale-[0.98] focus-visible:ring-2 focus-visible:ring-[#087F83]/40 disabled:cursor-not-allowed disabled:opacity-70 disabled:hover:translate-y-0 disabled:hover:bg-[#043F42]">
                        <span>Simpan Perubahan</span>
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
    {{-- SCOPED EDIT FORM INTERACTION, PREVIEW & ANIMATION SCRIPT         --}}
    {{-- ================================================================ --}}
    <script>
        (function() {
            const root = document.getElementById('gx-product-edit-root');
            if (!root) return;

            const prefersReduced = window.matchMedia &&
                window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // --------------------------------------------------------------
            // 1. One-Shot Smooth Scroll Reveal
            // --------------------------------------------------------------
            if (!prefersReduced && typeof IntersectionObserver !== 'undefined') {
                const targets = Array.from(root.querySelectorAll('.gx-pe-reveal'));

                function settle(el) {
                    clearTimeout(el._gxPeTimer);
                    el.classList.add('gx-pe-settled');
                    el.style.transitionDelay = '';
                }

                function reveal(el, delayMs) {
                    if (el.classList.contains('gx-pe-in') || el.classList.contains('gx-pe-settled')) return;
                    if (delayMs > 0) el.style.transitionDelay = delayMs + 'ms';
                    el.classList.add('gx-pe-in');
                    clearTimeout(el._gxPeTimer);
                    el._gxPeTimer = setTimeout(() => settle(el), delayMs + 850);
                }

                targets.forEach(function(el) {
                    el.addEventListener('transitionend', function(e) {
                        if (e.target !== el || e.propertyName !== 'transform') return;
                        if (el.classList.contains('gx-pe-in')) settle(el);
                    });
                });

                root.classList.add('gx-pe-anim-ready');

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
                        root.querySelectorAll('.gx-pe-reveal:not(.gx-pe-in):not(.gx-pe-settled)').forEach(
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
                    alertEl.classList.add('gx-pe-alert-dismissing');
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

            const priceInput = document.getElementById('edit-product-price');
            const pricePreview = document.getElementById('edit-price-preview');
            const descInput = document.getElementById('edit-product-description');
            const descCounter = document.getElementById('edit-description-counter');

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

            function updateDescCounter() {
                if (!descInput || !descCounter) return;
                const len = descInput.value.length;
                descCounter.textContent = `${len} karakter`;
            }

            priceInput?.addEventListener('input', updatePricePreview);
            descInput?.addEventListener('input', updateDescCounter);
            updatePricePreview();
            updateDescCounter();

            // --------------------------------------------------------------
            // 4. Komponen Bundle Dinamis (hanya aktif jika tipe bundle)
            // --------------------------------------------------------------
            @if ($isBundle)
                const componentsData = @json($componentsData);
                let itemIndex = {{ (int) $nextBundleIndex }};

                const bundleItems = document.getElementById('bundle-items');
                const addButton = document.getElementById('add-component');
                const bundleCountBadge = document.getElementById('edit-bundle-count');
                const bundleEstimate = document.getElementById('edit-bundle-estimate');
                const bundleEstimateValue = document.getElementById('edit-bundle-estimate-value');

                function getActiveBundleRows() {
                    if (!bundleItems) return [];
                    return Array.from(bundleItems.querySelectorAll('.bundle-row'))
                        .filter((row) => row.dataset.removing !== '1');
                }

                function updateBundleUiState() {
                    const activeRows = getActiveBundleRows();
                    const disableRemove = activeRows.length <= 1;

                    activeRows.forEach(function(row) {
                        const btn = row.querySelector('.remove-bundle-row');
                        if (btn) btn.disabled = disableRemove;
                    });

                    if (bundleCountBadge) {
                        bundleCountBadge.textContent = `${activeRows.length} item`;
                    }

                    if (!bundleEstimate || !bundleEstimateValue) return;

                    let total = 0;
                    let hasPricedSelection = false;

                    activeRows.forEach(function(row) {
                        const select = row.querySelector('select');
                        const qtyInput = row.querySelector('input[type="number"]');
                        const selectedOption = select?.options[select.selectedIndex];
                        const rawPrice = selectedOption?.dataset.price;
                        const price = rawPrice !== undefined && rawPrice !== '' ? Number(rawPrice) : NaN;
                        const qty = Math.max(0, Number(qtyInput?.value || 0));

                        if (select?.value && Number.isFinite(price) && price > 0 && qty > 0) {
                            total += price * qty;
                            hasPricedSelection = true;
                        }
                    });

                    if (hasPricedSelection) {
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
                    [
                        'M3 6h18',
                        'M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6',
                        'M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2'
                    ].forEach(function(d) {
                        const path = document.createElementNS(svgNS, 'path');
                        path.setAttribute('d', d);
                        svg.appendChild(path);
                    });
                    return svg;
                }

                function buildBundleRow(index) {
                    const row = document.createElement('div');
                    row.className =
                        'bundle-row grid grid-cols-1 gap-3 rounded-xl border border-[#C3E6E2] bg-[#F7FBFA] p-4 sm:grid-cols-[1fr_110px_auto]' +
                        (prefersReduced ? '' : ' gx-pe-panel-in');

                    // Kolom Barang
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
                        'bundle-product-select w-full appearance-none rounded-xl border border-[#DCE5E5] bg-white py-2.5 pl-3.5 pr-9 text-sm text-[#182B30] outline-none transition-all duration-200 focus:border-[#087F83] focus:ring-2 focus:ring-[#087F83]/15';

                    const defaultOption = document.createElement('option');
                    defaultOption.value = '';
                    defaultOption.textContent = 'Pilih barang';
                    select.appendChild(defaultOption);

                    componentsData.forEach(function(component) {
                        const opt = document.createElement('option');
                        opt.value = String(component.id);
                        if (component.price !== null) {
                            opt.dataset.price = String(component.price);
                        }
                        opt.textContent = component.price_label
                            ? `${component.name} \u2014 ${component.price_label}`
                            : component.name;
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
                        'bundle-qty-input w-full rounded-xl border border-[#DCE5E5] bg-white px-3.5 py-2.5 text-sm tabular-nums text-[#182B30] outline-none transition-all duration-200 focus:border-[#087F83] focus:ring-2 focus:ring-[#087F83]/15';

                    qtyCol.append(qtyLabel, qtyInput);

                    // Kolom Hapus
                    const removeCol = document.createElement('div');
                    removeCol.className = 'flex items-end';

                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.className =
                        'remove-bundle-row inline-flex h-[42px] w-full cursor-pointer items-center justify-center gap-1.5 rounded-xl border border-[#F3C6C6] bg-[#FDF1F1] px-3.5 text-xs font-semibold text-[#C94545] outline-none transition-colors duration-200 hover:border-[#DC5555] hover:bg-[#FCE4E4] focus-visible:ring-2 focus-visible:ring-[#DC5555]/30 disabled:cursor-not-allowed disabled:opacity-45 sm:w-auto';
                    const btnText = document.createElement('span');
                    btnText.textContent = 'Hapus';
                    removeBtn.append(createTrashSvg(), btnText);

                    removeCol.appendChild(removeBtn);

                    row.append(productCol, qtyCol, removeCol);
                    return row;
                }

                addButton?.addEventListener('click', function() {
                    if (!bundleItems) return;
                    const row = buildBundleRow(itemIndex);
                    bundleItems.appendChild(row);
                    itemIndex++;
                    updateBundleUiState();
                });

                bundleItems?.addEventListener('click', function(event) {
                    const removeBtn = event.target.closest('.remove-bundle-row');
                    if (!removeBtn || removeBtn.disabled) return;

                    if (getActiveBundleRows().length <= 1) return;

                    const row = removeBtn.closest('.bundle-row');
                    if (!row) return;

                    row.dataset.removing = '1';
                    updateBundleUiState();

                    if (prefersReduced) {
                        row.remove();
                        updateBundleUiState();
                    } else {
                        row.classList.add('gx-pe-row-out');
                        setTimeout(function() {
                            row.remove();
                            updateBundleUiState();
                        }, 190);
                    }
                });

                bundleItems?.addEventListener('change', updateBundleUiState);
                bundleItems?.addEventListener('input', updateBundleUiState);
                updateBundleUiState();
            @endif

            // --------------------------------------------------------------
            // 5. Tambah Gambar Baru dengan Pratinjau & Drag-and-Drop
            // --------------------------------------------------------------
            const fileInput = document.getElementById('edit-product-images');
            const dropzone = document.getElementById('edit-image-dropzone');
            const previewGrid = document.getElementById('edit-image-preview-grid');
            const totalBadge = document.getElementById('edit-image-total-badge');
            const newCountBadge = document.getElementById('edit-new-image-count');
            const clearAllBtn = document.getElementById('edit-image-clear-all');
            const feedbackBox = document.getElementById('edit-image-feedback');
            const feedbackText = document.getElementById('edit-image-feedback-text');

            const existingCount = Number(totalBadge?.dataset.existingCount || 0);
            const MAX_TOTAL_FILES = 5;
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
                if (!previewGrid || !totalBadge || !newCountBadge || !clearAllBtn) return;

                revokePreviews();
                previewGrid.replaceChildren();

                const newCount = managedFiles.length;
                const combinedTotal = existingCount + newCount;

                totalBadge.textContent = `${combinedTotal}/${MAX_TOTAL_FILES} gambar`;
                totalBadge.className =
                    'inline-flex items-center rounded-full border px-3 py-1 text-[11px] font-bold tabular-nums ' +
                    (combinedTotal > MAX_TOTAL_FILES
                        ? 'border-[#F3C6C6] bg-[#FDF1F1] text-[#C94545]'
                        : (combinedTotal === MAX_TOTAL_FILES
                            ? 'border-[#F0D9AC] bg-[#FEF8EC] text-[#9A6A16]'
                            : 'border-[#C3E6E2] bg-[#E8F8F6] text-[#087F83]'));

                newCountBadge.textContent = `+${newCount} baru`;
                newCountBadge.classList.toggle('hidden', newCount === 0);
                newCountBadge.classList.toggle('inline-flex', newCount > 0);

                clearAllBtn.classList.toggle('hidden', newCount === 0);
                previewGrid.classList.toggle('hidden', newCount === 0);
                previewGrid.classList.toggle('grid', newCount > 0);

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
                        (hasIssue ? 'border-[#F3C6C6]' : 'border-[#C3E6E2]') +
                        (prefersReduced ? '' : ' gx-pe-panel-in');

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

                    const newBadge = document.createElement('span');
                    newBadge.className =
                        'absolute left-2 top-2 rounded-full bg-[#087F83]/95 px-2 py-0.5 text-[10px] font-bold uppercase tracking-[0.06em] text-white backdrop-blur-sm';
                    newBadge.textContent = 'Baru';
                    thumbBox.appendChild(newBadge);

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
                if (combinedTotal > MAX_TOTAL_FILES) {
                    const excess = combinedTotal - MAX_TOTAL_FILES;
                    warnings.push(
                        `Total gambar menjadi ${combinedTotal}/${MAX_TOTAL_FILES}. Hapus ${excess} gambar baru sebelum menyimpan.`
                    );
                }
                if (invalidTypeCount > 0) {
                    warnings.push(`${invalidTypeCount} gambar berformat selain JPG, PNG, atau WEBP.`);
                }
                if (oversizedCount > 0) {
                    warnings.push(`${oversizedCount} gambar melebihi batas 2 MB.`);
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
            // 6. Double-Submit Guard + Spinner Tombol Submit
            // --------------------------------------------------------------
            const form = document.getElementById('product-edit-form');
            const submitBtn = document.getElementById('submit-edit-btn');
            const defaultSubmitHtml = submitBtn ? submitBtn.innerHTML : '';

            form?.addEventListener('submit', function(e) {
                if (form.dataset.submitting === '1') {
                    e.preventDefault();
                    return;
                }
                form.dataset.submitting = '1';

                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML =
                        '<svg class="gx-pe-spinner h-4 w-4 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none">' +
                        '<circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" class="opacity-25"></circle>' +
                        '<path d="M22 12a10 10 0 0 0-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round"></path>' +
                        '</svg><span>Menyimpan...</span>';
                }
            });

            window.addEventListener('pageshow', function(e) {
                if (e.persisted && form && submitBtn) {
                    form.dataset.submitting = '';
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = defaultSubmitHtml;
                }
            });
        })();
    </script>

@endsection