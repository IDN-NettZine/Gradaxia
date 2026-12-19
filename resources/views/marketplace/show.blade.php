@extends('layouts.marketplace')

@section('title', $product->name . ' — Gradexia')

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

        /* Sembunyikan spinner bawaan input number jumlah */
        .gx-no-spin {
            -moz-appearance: textfield;
            appearance: textfield;
        }

        .gx-no-spin::-webkit-outer-spin-button,
        .gx-no-spin::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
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

        @keyframes gxModalIn {
            from {
                opacity: 0;
                transform: translateY(8px) scale(0.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .gx-modal-card {
            animation: gxModalIn 0.18s cubic-bezier(0.22, 1, 0.36, 1);
        }

        @media (prefers-reduced-motion: reduce) {
            .gx-dd-panel:not(.hidden),
            .gx-modal-card {
                animation: none !important;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $availableStock = $product->available_stock;
        $isService = $product->type === 'service';
        $isAvailable = $isService || ($availableStock !== null && $availableStock > 0);
        $maxQty = $isService ? 1 : max(1, (int) $availableStock);
        $isOwner = auth()->check() && (int) ($product->store?->user_id ?? 0) === (int) auth()->id();
        $isFav = (bool) ($isFavorited ?? false);

        $rawImages = ($product->images ?? collect())->filter(fn($img) => filled($img->image_path));
        $primaryImage = $rawImages->firstWhere('is_primary', true) ?? $rawImages->first();
        $orderedImages = $primaryImage
            ? $rawImages
                ->reject(fn($img) => isset($img->id, $primaryImage->id) ? $img->id === $primaryImage->id : $img === $primaryImage)
                ->prepend($primaryImage)
                ->values()
            : collect();
        $galleryUrls = $orderedImages->map(fn($img) => asset('storage/' . $img->image_path))->values();
        $imageCount = $orderedImages->count();

        $typeLabels = [
            'goods' => 'Barang',
            'service' => 'Jasa',
            'bundle' => 'Bundle',
        ];
        $conditionLabels = [
            'new' => 'Baru',
            'used' => 'Bekas',
        ];
        $reportReasons = [
            'spam' => 'Spam',
            'harassment' => 'Pelecehan',
            'fraud' => 'Penipuan',
            'irrelevant' => 'Tidak relevan',
            'inappropriate' => 'Konten tidak pantas',
            'other' => 'Lainnya',
        ];
        $defaultReasonKey = (string) array_key_first($reportReasons);
        $defaultReasonLabel = $reportReasons[$defaultReasonKey] ?? 'Pilih alasan';

        $productReviewCount = (int) ($product->product_reviews_count ?? 0);
        $productRating = (float) ($product->product_reviews_avg_rating ?? 0);

        $store = $product->store;
        $storeName = $store?->store_name ?? 'Toko Mahasiswa';
        $storeInitial = mb_strtoupper(mb_substr($storeName, 0, 1));
        $storeReviewCount = (int) ($store?->reviews_count ?? 0);
        $storeRating = (float) ($store?->reviews_avg_rating ?? 0);
        $completedOrders = (int) ($store?->completed_orders_count ?? 0);
        $sellerVerified = $store?->user?->studentVerification?->status === 'approved';
        $sellerProfile = $store?->user?->studentProfile;

        $productReviewsLinks = method_exists($productReviews, 'withQueryString')
            ? $productReviews->withQueryString()->fragment('ulasan')->links()
            : $productReviews->links();
        $storeReviewsLinks = method_exists($storeReviews, 'withQueryString')
            ? $storeReviews->withQueryString()->fragment('ulasan')->links()
            : $storeReviews->links();
    @endphp

    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8 lg:py-8">

        {{-- ================================================================ --}}
        {{-- BREADCRUMB                                                       --}}
        {{-- ================================================================ --}}
        <nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center gap-1.5 text-xs text-[#64787C]">
            <a href="{{ route('home') }}" class="transition hover:text-[#087F83]">Beranda</a>
            <svg class="h-3.5 w-3.5 shrink-0 text-[#A4B4B7]" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m9 18 6-6-6-6" />
            </svg>
            <a href="{{ route('marketplace.index') }}" class="transition hover:text-[#087F83]">Katalog</a>
            @if ($product->category)
                <svg class="h-3.5 w-3.5 shrink-0 text-[#A4B4B7]" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m9 18 6-6-6-6" />
                </svg>
                <a href="{{ route('marketplace.index', ['category' => $product->category->id]) }}"
                    class="transition hover:text-[#087F83]">{{ $product->category->name }}</a>
            @endif
            <svg class="h-3.5 w-3.5 shrink-0 text-[#A4B4B7]" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m9 18 6-6-6-6" />
            </svg>
            <span aria-current="page"
                class="max-w-[180px] truncate font-semibold text-[#182B30] sm:max-w-[300px]">{{ $product->name }}</span>
        </nav>

        {{-- ================================================================ --}}
        {{-- TOP PRODUCT HERO: GALLERY (LEFT) + PURCHASE & SELLER (RIGHT)     --}}
        {{-- ================================================================ --}}
        <div class="grid grid-cols-1 items-start gap-7 lg:grid-cols-12 lg:gap-10">

            {{-- LEFT: GALLERY STAGE (min-w-0 mencegah overflow thumbnail merusak grid di mobile) --}}
            <div class="min-w-0 space-y-3 lg:col-span-7">
                <div class="group relative overflow-hidden rounded-2xl border border-[#E7EFEF] bg-[#F5F8F8]">
                    <div id="gx-gallery-stage" class="relative aspect-[4/3] w-full overflow-hidden">
                        @if ($imageCount > 0)
                            <img id="gx-main-img" src="{{ $galleryUrls->first() }}" alt="{{ $product->name }}"
                                fetchpriority="high" decoding="async"
                                class="h-full w-full cursor-zoom-in object-cover transition duration-300 {{ !$isAvailable ? 'opacity-70 grayscale-[25%]' : '' }}">

                            {{-- Prev / Next arrows --}}
                            @if ($imageCount > 1)
                                <button type="button" id="gx-gallery-prev" aria-label="Foto sebelumnya"
                                    class="absolute left-3 top-1/2 flex h-9 w-9 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full bg-white/90 text-[#182B30] shadow-md backdrop-blur-sm outline-none transition hover:bg-white hover:text-[#087F83] focus-visible:ring-2 focus-visible:ring-[#087F83]">
                                    <svg class="h-4 w-4" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="m15 18-6-6 6-6" />
                                    </svg>
                                </button>
                                <button type="button" id="gx-gallery-next" aria-label="Foto berikutnya"
                                    class="absolute right-3 top-1/2 flex h-9 w-9 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full bg-white/90 text-[#182B30] shadow-md backdrop-blur-sm outline-none transition hover:bg-white hover:text-[#087F83] focus-visible:ring-2 focus-visible:ring-[#087F83]">
                                    <svg class="h-4 w-4" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="m9 18 6-6-6-6" />
                                    </svg>
                                </button>
                            @endif

                            {{-- Bottom Controls: Counter + Zoom --}}
                            <div class="pointer-events-none absolute inset-x-3 bottom-3 flex items-center justify-between">
                                @if ($imageCount > 1)
                                    <span id="gx-gallery-counter"
                                        class="rounded-full bg-[#043F42]/80 px-2.5 py-1 text-[11px] font-semibold tabular-nums text-white backdrop-blur-sm">
                                        1 / {{ $imageCount }}
                                    </span>
                                @else
                                    <span></span>
                                @endif

                                <button type="button" id="gx-zoom-btn" aria-label="Perbesar foto"
                                    class="pointer-events-auto inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded-full bg-white/95 text-[#182B30] shadow-md outline-none transition hover:bg-white hover:text-[#087F83] focus-visible:ring-2 focus-visible:ring-[#087F83]">
                                    <svg class="h-4 w-4" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="11" cy="11" r="8" />
                                        <path d="m21 21-4.3-4.3" />
                                        <path d="M11 8v6M8 11h6" />
                                    </svg>
                                </button>
                            </div>
                        @else
                            <div class="flex h-full w-full flex-col items-center justify-center text-[#839599]">
                                <svg class="h-12 w-12 opacity-60" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.5">
                                    <rect width="18" height="18" x="3" y="3" rx="2" />
                                    <circle cx="9" cy="9" r="2" />
                                    <path d="m21 15-3.09-3.09a2 2 0 0 0-2.82 0L6 21" />
                                </svg>
                                <span class="mt-2 text-xs font-medium">Foto produk belum tersedia</span>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Thumbnail Strip --}}
                @if ($imageCount > 1)
                    <div id="gx-thumb-strip" class="gx-no-scrollbar flex gap-2.5 overflow-x-auto pb-1">
                        @foreach ($orderedImages as $idx => $img)
                            <button type="button" data-thumb-idx="{{ $idx }}"
                                aria-label="Tampilkan foto {{ $idx + 1 }} dari {{ $imageCount }}"
                                aria-current="{{ $idx === 0 ? 'true' : 'false' }}"
                                class="gx-thumb h-[72px] w-[72px] shrink-0 cursor-pointer overflow-hidden rounded-xl border-2 bg-[#F5F8F8] outline-none transition focus-visible:ring-2 focus-visible:ring-[#087F83] sm:h-20 sm:w-20 {{ $idx === 0 ? 'border-[#087F83] opacity-100' : 'border-transparent opacity-65 hover:opacity-100' }}">
                                <img src="{{ asset('storage/' . $img->image_path) }}"
                                    alt="{{ $product->name }} — foto {{ $idx + 1 }}"
                                    loading="{{ $idx === 0 ? 'eager' : 'lazy' }}" class="h-full w-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif

                {{-- Mini Campus Trust Strip --}}
                <div class="grid grid-cols-3 gap-2 pt-1 sm:gap-2.5">
                    <div
                        class="flex flex-col items-center gap-1.5 rounded-xl border border-[#EBF1F1] bg-[#F5F8F8] px-2.5 py-2.5 text-center sm:flex-row sm:gap-2 sm:px-3 sm:text-left">
                        <span
                            class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-white text-[#087F83] shadow-sm">
                            <svg class="h-3.5 w-3.5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                        </span>
                        <span class="text-[11px] font-semibold leading-tight text-[#2E4348]">COD Area Kampus</span>
                    </div>
                    <div
                        class="flex flex-col items-center gap-1.5 rounded-xl border border-[#EBF1F1] bg-[#F5F8F8] px-2.5 py-2.5 text-center sm:flex-row sm:gap-2 sm:px-3 sm:text-left">
                        <span
                            class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-white text-[#087F83] shadow-sm">
                            <svg class="h-3.5 w-3.5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10" />
                                <path d="m9 12 2 2 4-4" />
                            </svg>
                        </span>
                        <span class="text-[11px] font-semibold leading-tight text-[#2E4348]">Akun Mahasiswa</span>
                    </div>
                    <div
                        class="flex flex-col items-center gap-1.5 rounded-xl border border-[#EBF1F1] bg-[#F5F8F8] px-2.5 py-2.5 text-center sm:flex-row sm:gap-2 sm:px-3 sm:text-left">
                        <span
                            class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-white text-[#087F83] shadow-sm">
                            <svg class="h-3.5 w-3.5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                            </svg>
                        </span>
                        <span class="text-[11px] font-semibold leading-tight text-[#2E4348]">Cek Sebelum Bayar</span>
                    </div>
                </div>
            </div>

            {{-- RIGHT: PURCHASE PANEL & SELLER CARD --}}
            <aside class="min-w-0 space-y-4 lg:sticky lg:top-24 lg:col-span-5">

                {{-- Purchase Box --}}
                <div class="rounded-2xl border border-[#E7EFEF] bg-white p-5 sm:p-6">
                    {{-- Badges --}}
                    <div class="flex flex-wrap items-center gap-1.5">
                        <span
                            class="rounded-md bg-[#E8F8F6] px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-[#087F83]">
                            {{ $typeLabels[$product->type] ?? ucfirst($product->type) }}
                        </span>
                        @if ($product->category)
                            <a href="{{ route('marketplace.index', ['category' => $product->category->id]) }}"
                                class="rounded-md bg-[#F4F7F7] px-2.5 py-1 text-[11px] font-medium text-[#52666A] transition hover:bg-[#E7EFEF] hover:text-[#182B30]">
                                {{ $product->category->name }}
                            </a>
                        @endif
                        <span
                            class="inline-flex items-center gap-1 rounded-md px-2.5 py-1 text-[11px] font-bold {{ $isAvailable ? 'bg-[#E7F6EF] text-[#147D52]' : 'bg-[#FDF1F1] text-[#B83B3B]' }}">
                            <span
                                class="h-1.5 w-1.5 rounded-full {{ $isAvailable ? 'bg-[#147D52]' : 'bg-[#DC5555]' }}"></span>
                            {{ $isAvailable ? ($isService ? 'Tersedia' : 'Stok ' . $availableStock) : 'Stok Habis' }}
                        </span>
                    </div>

                    {{-- Title --}}
                    <h1
                        class="mt-3.5 break-words font-heading text-2xl font-extrabold leading-tight tracking-tight text-[#182B30] sm:text-[26px]">
                        {{ $product->name }}
                    </h1>

                    {{-- Rating Row --}}
                    <div class="mt-2.5 flex flex-wrap items-center gap-3 text-xs text-[#64787C]">
                        @if ($productReviewCount > 0)
                            <a href="#ulasan" class="inline-flex items-center gap-1.5 transition hover:text-[#087F83]">
                                <div class="flex items-center gap-0.5" aria-hidden="true">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <svg class="h-3.5 w-3.5 {{ $i <= round($productRating) ? 'text-[#E9A23B]' : 'text-[#DCE5E5]' }}"
                                            viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M12 2 15 9l7.5.6-5.7 5 1.7 7.4L12 18l-6.5 4 1.7-7.4-5.7-5L9 9l3-7Z" />
                                        </svg>
                                    @endfor
                                </div>
                                <span class="font-bold tabular-nums text-[#182B30]">{{ number_format($productRating, 1) }}</span>
                                <span>({{ $productReviewCount }} ulasan)</span>
                            </a>
                        @else
                            <span class="text-[#839599]">Belum ada ulasan</span>
                        @endif
                    </div>

                    {{-- Price --}}
                    <div class="mt-5 rounded-xl bg-[#F5F8F8] px-4 py-3.5">
                        <p class="text-[11px] font-medium text-[#64787C]">Harga Satuan</p>
                        <p class="mt-0.5 font-heading text-3xl font-extrabold tracking-tight tabular-nums text-[#043F42]">
                            Rp{{ number_format((float) $product->price, 0, ',', '.') }}
                        </p>
                    </div>

                    {{-- Specs --}}
                    <dl class="mt-5 grid grid-cols-2 gap-3 text-xs">
                        <div class="rounded-xl border border-[#EEF2F2] px-3.5 py-2.5">
                            <dt class="text-[#7A8F93]">Kondisi</dt>
                            <dd class="mt-0.5 font-bold text-[#182B30]">
                                {{ $product->type === 'goods' ? ($conditionLabels[$product->condition] ?? '-') : ($isService ? 'Layanan / Jasa' : 'Paket Bundle') }}
                            </dd>
                        </div>
                        <div class="rounded-xl border border-[#EEF2F2] px-3.5 py-2.5">
                            <dt class="text-[#7A8F93]">Serah Terima</dt>
                            <dd class="mt-0.5 font-bold text-[#182B30]">COD Area Kampus</dd>
                        </div>
                        @if ($product->targetStudyProgram)
                            <div class="col-span-2 rounded-xl border border-[#EEF2F2] px-3.5 py-2.5">
                                <dt class="text-[#7A8F93]">Rekomendasi Program Studi</dt>
                                <dd class="mt-0.5 font-bold text-[#182B30]">{{ $product->targetStudyProgram->name }}</dd>
                            </div>
                        @endif
                    </dl>

                    {{-- Action Buttons --}}
                    <div class="mt-5 space-y-2.5">
                        @if ($isOwner)
                            <a href="{{ route('account.products.edit', $product) }}"
                                class="flex h-11 w-full items-center justify-center gap-2 rounded-xl bg-[#043F42] text-sm font-bold text-white transition hover:bg-[#087F83]">
                                <svg class="h-4 w-4" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 20h9" />
                                    <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z" />
                                </svg>
                                Kelola Produk Ini
                            </a>
                            <p class="text-center text-xs text-[#7A8F93]">Ini adalah listing milik tokomu sendiri.</p>
                        @elseif ($isAvailable)
                            @auth
                                <form id="gx-cart-form" action="{{ route('account.cart.store', $product) }}" method="POST"
                                    class="space-y-3">
                                    @csrf
                                    @if (!$isService)
                                        <div
                                            class="flex items-center justify-between gap-3 rounded-xl border border-[#E7EFEF] px-3.5 py-2.5">
                                            <div class="min-w-0">
                                                <label for="gx-qty" class="block text-xs font-bold text-[#182B30]">Jumlah</label>
                                                <span id="gx-subtotal"
                                                    class="block truncate text-[11px] font-semibold tabular-nums text-[#087F83]">
                                                    Subtotal: Rp{{ number_format((float) $product->price, 0, ',', '.') }}
                                                </span>
                                            </div>
                                            <div
                                                class="flex shrink-0 items-center overflow-hidden rounded-lg border border-[#D4E0E0] bg-white">
                                                <button type="button" data-qty-minus aria-label="Kurangi jumlah"
                                                    class="flex h-8 w-8 cursor-pointer items-center justify-center bg-[#F5F8F8] text-sm font-bold text-[#182B30] transition hover:bg-[#E7EFEF] disabled:cursor-not-allowed disabled:opacity-40">&minus;</button>
                                                <input id="gx-qty" type="number" name="quantity" value="1" min="1"
                                                    max="{{ $maxQty }}" inputmode="numeric"
                                                    data-price="{{ (float) $product->price }}"
                                                    class="gx-no-spin h-8 w-11 border-x border-[#D4E0E0] text-center text-sm font-bold tabular-nums text-[#182B30] outline-none focus:bg-[#F5F8F8]">
                                                <button type="button" data-qty-plus aria-label="Tambah jumlah"
                                                    class="flex h-8 w-8 cursor-pointer items-center justify-center bg-[#F5F8F8] text-sm font-bold text-[#182B30] transition hover:bg-[#E7EFEF] disabled:cursor-not-allowed disabled:opacity-40">+</button>
                                            </div>
                                        </div>
                                    @else
                                        <input type="hidden" name="quantity" value="1">
                                    @endif

                                    <button type="submit"
                                        class="flex h-11 w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#043F42] text-sm font-bold text-white outline-none transition hover:bg-[#087F83] focus-visible:ring-2 focus-visible:ring-[#087F83]/30">
                                        <svg class="h-4 w-4" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <circle cx="8" cy="21" r="1" />
                                            <circle cx="19" cy="21" r="1" />
                                            <path
                                                d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                                        </svg>
                                        Tambah ke Keranjang
                                    </button>
                                </form>

                                <div class="grid grid-cols-2 gap-2.5">
                                    <form action="{{ route('account.chat.start', $product) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="flex h-10 w-full cursor-pointer items-center justify-center gap-1.5 rounded-xl border border-[#087F83] bg-white text-xs font-bold text-[#087F83] transition hover:bg-[#E8F8F6]">
                                            <svg class="h-3.5 w-3.5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                                            </svg>
                                            Chat Penjual
                                        </button>
                                    </form>
                                    <form action="{{ route('account.wishlist.toggle', $product) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="flex h-10 w-full cursor-pointer items-center justify-center gap-1.5 rounded-xl border text-xs font-bold transition {{ $isFav ? 'border-[#DC5555]/50 bg-[#FDF1F1] text-[#DC5555] hover:bg-[#FBE4E4]' : 'border-[#DCE6E6] bg-white text-[#4B6166] hover:border-[#087F83] hover:text-[#087F83]' }}">
                                            <svg class="h-3.5 w-3.5" aria-hidden="true" viewBox="0 0 24 24"
                                                fill="{{ $isFav ? 'currentColor' : 'none' }}" stroke="currentColor"
                                                stroke-width="2">
                                                <path
                                                    d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                                            </svg>
                                            {{ $isFav ? 'Tersimpan' : 'Simpan' }}
                                        </button>
                                    </form>
                                </div>
                            @else
                                <a href="{{ route('login') }}"
                                    class="flex h-11 w-full items-center justify-center gap-2 rounded-xl bg-[#043F42] text-sm font-bold text-white transition hover:bg-[#087F83]">
                                    Masuk untuk Membeli / Chat
                                </a>
                                <p class="text-center text-xs text-[#64787C]">
                                    Belum punya akun?
                                    <a href="{{ route('register') }}" class="font-bold text-[#087F83] hover:underline">Daftar
                                        gratis</a>
                                </p>
                            @endauth
                        @else
                            <button type="button" disabled
                                class="flex h-11 w-full cursor-not-allowed items-center justify-center rounded-xl bg-[#EDF1F1] text-sm font-bold text-[#839599]">
                                Stok Sedang Habis
                            </button>
                        @endif

                        <button type="button" id="gx-share-btn"
                            class="flex h-9 w-full cursor-pointer items-center justify-center gap-1.5 rounded-xl text-xs font-semibold text-[#64787C] transition hover:bg-[#F5F8F8] hover:text-[#182B30]">
                            <svg class="h-3.5 w-3.5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="18" cy="5" r="3" />
                                <circle cx="6" cy="12" r="3" />
                                <circle cx="18" cy="19" r="3" />
                                <path d="m8.6 13.5 6.8 4M15.4 6.5l-6.8 4" />
                            </svg>
                            <span id="gx-share-label" aria-live="polite">Bagikan Tautan Produk</span>
                        </button>
                    </div>
                </div>

                {{-- Verified Seller Trust Card --}}
                @if ($store)
                    <div class="rounded-2xl border border-[#E7EFEF] bg-white p-5">
                        <div class="flex items-center gap-3.5">
                            <div
                                class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#043F42] font-heading text-lg font-extrabold text-white">
                                {{ $storeInitial }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <p class="truncate font-heading text-sm font-bold text-[#182B30]">{{ $storeName }}</p>
                                    @if ($sellerVerified)
                                        <span title="Mahasiswa Terverifikasi"
                                            class="inline-flex shrink-0 items-center gap-1 rounded-full bg-[#E8F8F6] px-2 py-0.5 text-[10px] font-bold text-[#087F83]">
                                            <svg class="h-3 w-3 text-[#08BDB5]" aria-hidden="true" viewBox="0 0 24 24"
                                                fill="currentColor">
                                                <path
                                                    d="M12 2 4 5v6.09c0 5.05 3.41 9.76 8 10.91 4.59-1.15 8-5.86 8-10.91V5l-8-3Zm-1.1 14.3-3.5-3.5 1.4-1.4 2.1 2.1 4.7-4.7 1.4 1.4-6.1 6.1Z" />
                                            </svg>
                                            Terverifikasi
                                        </span>
                                    @endif
                                </div>
                                <p class="mt-0.5 truncate text-xs text-[#64787C]">
                                    {{ $sellerProfile?->studyProgram?->name ?? 'Mahasiswa PCR' }}
                                    @if ($sellerProfile?->enrollment_year)
                                        &middot; Angkatan {{ $sellerProfile->enrollment_year }}
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="mt-4 grid grid-cols-2 gap-2.5">
                            <div class="rounded-xl bg-[#F5F8F8] px-3.5 py-2.5 text-center">
                                <p
                                    class="inline-flex items-center justify-center gap-1 font-heading text-sm font-extrabold tabular-nums text-[#182B30]">
                                    @if ($storeReviewCount > 0)
                                        <svg class="h-3.5 w-3.5 text-[#E9A23B]" aria-hidden="true" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <path d="M12 2 15 9l7.5.6-5.7 5 1.7 7.4L12 18l-6.5 4 1.7-7.4-5.7-5L9 9l3-7Z" />
                                        </svg>
                                        <span>{{ number_format($storeRating, 1) }}</span>
                                    @else
                                        <span>&mdash;</span>
                                    @endif
                                </p>
                                <p class="mt-0.5 text-[11px] text-[#64787C]">{{ $storeReviewCount }} ulasan toko</p>
                            </div>
                            <div class="rounded-xl bg-[#F5F8F8] px-3.5 py-2.5 text-center">
                                <p class="font-heading text-sm font-extrabold tabular-nums text-[#182B30]">
                                    {{ $completedOrders }}
                                </p>
                                <p class="mt-0.5 text-[11px] text-[#64787C]">transaksi selesai</p>
                            </div>
                        </div>
                    </div>
                @endif
            </aside>
        </div>

        {{-- ================================================================ --}}
        {{-- DESCRIPTION & BUNDLE CONTENTS                                    --}}
        {{-- ================================================================ --}}
        <section class="mt-12 grid grid-cols-1 gap-6 lg:grid-cols-12">
            <div
                class="min-w-0 rounded-2xl border border-[#E7EFEF] bg-white p-6 sm:p-7 {{ $product->type === 'bundle' && $product->bundleItems->isNotEmpty() ? 'lg:col-span-8' : 'lg:col-span-12' }}">
                <h2 class="font-heading text-lg font-extrabold tracking-tight text-[#182B30]">
                    Deskripsi &amp; Detail
                </h2>
                {{-- Satu baris agar whitespace-pre-line tidak menambah baris kosong di awal/akhir --}}
                <div class="mt-4 max-w-3xl whitespace-pre-line break-words text-sm leading-relaxed text-[#465C61]">{{ trim((string) $product->description) !== '' ? trim((string) $product->description) : 'Penjual belum menambahkan deskripsi lengkap untuk produk ini. Kamu dapat menanyakan detail tambahan melalui fitur Chat Penjual.' }}</div>
            </div>

            @if ($product->type === 'bundle' && $product->bundleItems->isNotEmpty())
                <div class="min-w-0 rounded-2xl border border-[#E7EFEF] bg-[#F5F8F8] p-6 sm:p-7 lg:col-span-4">
                    <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#087F83]">Isi Paket</p>
                    <h2 class="mt-1 font-heading text-lg font-extrabold tracking-tight text-[#182B30]">
                        Komponen Bundle
                    </h2>
                    <ul class="mt-4 space-y-2.5">
                        @foreach ($product->bundleItems as $bItem)
                            <li
                                class="flex items-center justify-between gap-3 rounded-xl border border-[#E2ECEC] bg-white px-4 py-3 text-sm">
                                <span class="min-w-0 break-words font-semibold text-[#182B30]">
                                    {{ $bItem->component?->name ?? 'Komponen' }}
                                </span>
                                <span
                                    class="shrink-0 rounded-full bg-[#E8F8F6] px-2.5 py-0.5 text-xs font-bold tabular-nums text-[#087F83]">
                                    {{ $bItem->quantity }}&times;
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </section>

        {{-- ================================================================ --}}
        {{-- REVIEWS SECTION (Product & Store Reviews)                        --}}
        {{-- ================================================================ --}}
        <section id="ulasan" class="mt-8 scroll-mt-24 rounded-2xl border border-[#E7EFEF] bg-white p-6 sm:p-7">
            <div class="flex flex-col gap-5 border-b border-[#EEF2F2] pb-6 md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="font-heading text-lg font-extrabold tracking-tight text-[#182B30]">
                        Ulasan Pembeli
                    </h2>
                    <p class="mt-0.5 text-xs text-[#64787C]">
                        Pengalaman transaksi nyata dari mahasiswa Politeknik Caltex Riau.
                    </p>
                </div>

                {{-- Rating Summary Pills --}}
                <div class="flex flex-wrap items-center gap-3">
                    <div class="flex items-center gap-3 rounded-xl bg-[#F5F8F8] px-4 py-2.5">
                        <span class="font-heading text-2xl font-extrabold leading-none tabular-nums text-[#043F42]">
                            {{ $productReviewCount > 0 ? number_format($productRating, 1) : '—' }}
                        </span>
                        <div>
                            <div class="flex items-center gap-0.5" aria-hidden="true">
                                @for ($i = 1; $i <= 5; $i++)
                                    <svg class="h-3 w-3 {{ $productReviewCount > 0 && $i <= round($productRating) ? 'text-[#E9A23B]' : 'text-[#DCE5E5]' }}"
                                        viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 2 15 9l7.5.6-5.7 5 1.7 7.4L12 18l-6.5 4 1.7-7.4-5.7-5L9 9l3-7Z" />
                                    </svg>
                                @endfor
                            </div>
                            <p class="mt-0.5 text-[11px] font-medium text-[#64787C]">{{ $productReviewCount }} ulasan produk
                            </p>
                        </div>
                    </div>

                    <div class="rounded-xl border border-[#E7EFEF] px-4 py-2.5 text-center">
                        <p class="font-heading text-sm font-extrabold tabular-nums text-[#182B30]">{{ $storeReviewCount }}
                        </p>
                        <p class="text-[11px] text-[#64787C]">ulasan toko</p>
                    </div>
                </div>
            </div>

            {{-- Product Reviews List --}}
            <div class="mt-6 space-y-3.5">
                @forelse ($productReviews as $review)
                    @php
                        $reviewerName = $review->orderItem?->order?->buyer?->name ?? 'Mahasiswa';
                        $reviewerInitial = mb_strtoupper(mb_substr($reviewerName, 0, 1));
                    @endphp
                    <div class="rounded-xl border border-[#EEF2F2] bg-[#FAFBFB] p-4 sm:p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex min-w-0 items-center gap-3">
                                <div
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#E8F8F6] text-xs font-extrabold text-[#087F83]">
                                    {{ $reviewerInitial }}
                                </div>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-bold text-[#182B30]">{{ $reviewerName }}</p>
                                    <div class="mt-0.5 flex flex-wrap items-center gap-1.5">
                                        <div class="flex items-center gap-0.5"
                                            aria-label="Rating {{ $review->rating }} dari 5">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <svg class="h-3 w-3 {{ $i <= $review->rating ? 'text-[#E9A23B]' : 'text-[#DCE5E5]' }}"
                                                    aria-hidden="true" viewBox="0 0 24 24" fill="currentColor">
                                                    <path d="M12 2 15 9l7.5.6-5.7 5 1.7 7.4L12 18l-6.5 4 1.7-7.4-5.7-5L9 9l3-7Z" />
                                                </svg>
                                            @endfor
                                        </div>
                                        @if ($review->created_at)
                                            <span class="text-[11px] text-[#839599]">
                                                {{ $review->created_at->translatedFormat('d M Y') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            @auth
                                @if ((int) ($review->orderItem?->order?->buyer_id ?? 0) !== (int) auth()->id())
                                    <button type="button" data-report-trigger
                                        data-report-url="{{ route('account.reports.product-review', $review) }}"
                                        class="shrink-0 cursor-pointer rounded-lg px-2.5 py-1 text-[11px] font-semibold text-[#7A8F93] transition hover:bg-[#FDF1F1] hover:text-[#DC5555]">
                                        Laporkan
                                    </button>
                                @endif
                            @endauth
                        </div>

                        @if ($review->comment)
                            <p class="mt-3 break-words text-sm leading-relaxed text-[#465C61]">{{ $review->comment }}</p>
                        @endif
                    </div>
                @empty
                    <div class="rounded-xl border border-dashed border-[#DCE6E6] bg-[#FAFBFB] px-5 py-10 text-center">
                        <p class="text-sm font-bold text-[#182B30]">Belum ada ulasan untuk produk ini</p>
                        <p class="mt-1 text-xs text-[#64787C]">Jadilah pembeli pertama yang membagikan pengalaman transaksimu.
                        </p>
                    </div>
                @endforelse
            </div>

            @if ($productReviews->hasPages())
                <div class="mt-5">{{ $productReviewsLinks }}</div>
            @endif

            {{-- Store Reviews Preview --}}
            @if ($storeReviews->isNotEmpty())
                <div class="mt-8 border-t border-[#EEF2F2] pt-6">
                    <h3 class="text-xs font-bold uppercase tracking-[0.14em] text-[#52666A]">
                        Ulasan Toko ({{ $storeName }})
                    </h3>
                    <div class="mt-4 grid grid-cols-1 gap-3 md:grid-cols-2">
                        @foreach ($storeReviews as $sReview)
                            @php
                                $sReviewerName = $sReview->order?->buyer?->name ?? 'Mahasiswa';
                                $sReviewerInitial = mb_strtoupper(mb_substr($sReviewerName, 0, 1));
                            @endphp
                            <div class="flex items-start justify-between gap-3 rounded-xl border border-[#EEF2F2] bg-white p-4">
                                <div class="flex min-w-0 items-start gap-3">
                                    <div
                                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#F3F7F7] text-[11px] font-extrabold text-[#4E656A]">
                                        {{ $sReviewerInitial }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <p class="truncate text-sm font-bold text-[#182B30]">{{ $sReviewerName }}</p>
                                            <span
                                                class="inline-flex items-center gap-0.5 rounded-full bg-[#FEF6E6] px-2 py-0.5 text-[11px] font-bold tabular-nums text-[#9A6513]">
                                                <svg class="h-3 w-3 text-[#E9A23B]" aria-hidden="true" viewBox="0 0 24 24"
                                                    fill="currentColor">
                                                    <path d="M12 2 15 9l7.5.6-5.7 5 1.7 7.4L12 18l-6.5 4 1.7-7.4-5.7-5L9 9l3-7Z" />
                                                </svg>
                                                {{ $sReview->rating }}/5
                                            </span>
                                            @if ($sReview->created_at)
                                                <span class="text-[11px] text-[#839599]">
                                                    {{ $sReview->created_at->translatedFormat('d M Y') }}
                                                </span>
                                            @endif
                                        </div>
                                        @if ($sReview->comment)
                                            <p class="mt-2 break-words text-xs leading-relaxed text-[#52666A]">{{ $sReview->comment }}</p>
                                        @endif
                                    </div>
                                </div>
                                @auth
                                    @if ((int) ($sReview->order?->buyer_id ?? 0) !== (int) auth()->id())
                                        <button type="button" data-report-trigger
                                            data-report-url="{{ route('account.reports.store-review', $sReview) }}"
                                            class="shrink-0 cursor-pointer rounded-lg px-2 py-1 text-[11px] font-semibold text-[#7A8F93] transition hover:bg-[#FDF1F1] hover:text-[#DC5555]">
                                            Laporkan
                                        </button>
                                    @endif
                                @endauth
                            </div>
                        @endforeach
                    </div>
                    @if ($storeReviews->hasPages())
                        <div class="mt-4">{{ $storeReviewsLinks }}</div>
                    @endif
                </div>
            @endif
        </section>

        {{-- ================================================================ --}}
        {{-- SIMILAR PRODUCTS                                                 --}}
        {{-- ================================================================ --}}
        @if ($similarProducts->isNotEmpty())
            <section class="mt-14">
                <div class="mb-5 flex items-end justify-between gap-4">
                    <div>
                        <h2 class="font-heading text-xl font-extrabold tracking-tight text-[#182B30]">
                            Produk Serupa
                        </h2>
                        <p class="mt-0.5 text-xs text-[#64787C]">Pilihan lain di kategori yang sama.</p>
                    </div>
                    <a href="{{ route('marketplace.index', array_filter(['category' => $product->category_id])) }}"
                        class="shrink-0 text-xs font-semibold text-[#087F83] transition hover:text-[#043F42] hover:underline">
                        Lihat semua &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-2 gap-3.5 sm:gap-4 md:grid-cols-4">
                    @foreach ($similarProducts as $sim)
                        @php $simImg = $sim->images->firstWhere('is_primary', true) ?? $sim->images->first(); @endphp
                        <article
                            class="group flex h-full flex-col overflow-hidden rounded-2xl border border-[#E7EFEF] bg-white p-2.5 transition duration-200 hover:-translate-y-0.5 hover:border-[#BFD9D7] hover:shadow-lg hover:shadow-[#043F42]/[0.06] sm:p-3">
                            <a href="{{ route('marketplace.show', $sim->slug) }}" tabindex="-1" aria-hidden="true"
                                class="relative block aspect-[4/3] overflow-hidden rounded-xl bg-[#F4F7F7]">
                                @if ($simImg)
                                    <img src="{{ asset('storage/' . $simImg->image_path) }}" alt="{{ $sim->name }}"
                                        loading="lazy"
                                        class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                                @else
                                    <div class="flex h-full w-full items-center justify-center text-[#839599]">
                                        <svg class="h-7 w-7 opacity-60" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.6">
                                            <rect width="18" height="18" x="3" y="3" rx="2" />
                                            <circle cx="9" cy="9" r="2" />
                                            <path d="m21 15-3.09-3.09a2 2 0 0 0-2.82 0L6 21" />
                                        </svg>
                                    </div>
                                @endif
                                @if (isset($typeLabels[$sim->type]))
                                    <span
                                        class="absolute left-2 top-2 rounded-md bg-white/95 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-[#087F83] shadow-sm">
                                        {{ $typeLabels[$sim->type] }}
                                    </span>
                                @endif
                            </a>

                            <a href="{{ route('marketplace.show', $sim->slug) }}" class="mt-3 flex flex-1 flex-col px-1">
                                <h3
                                    class="line-clamp-2 text-[13px] font-bold leading-snug text-[#182B30] transition group-hover:text-[#087F83]">
                                    {{ $sim->name }}
                                </h3>
                                <p class="mt-auto pt-2 font-heading text-base font-extrabold tabular-nums text-[#043F42]">
                                    Rp{{ number_format((float) $sim->price, 0, ',', '.') }}
                                </p>
                            </a>

                            <a href="{{ route('marketplace.show', $sim->slug) }}"
                                class="mt-3 inline-flex h-9 w-full items-center justify-center rounded-xl bg-[#043F42] text-xs font-bold text-white transition hover:bg-[#087F83]">
                                Lihat Detail
                            </a>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    {{-- ================================================================ --}}
    {{-- LIGHTBOX (Prev/Next, Keyboard & Touch Swipe)                     --}}
    {{-- ================================================================ --}}
    @if ($imageCount > 0)
        <div id="gx-lightbox" role="dialog" aria-modal="true" aria-label="Pratinjau foto produk"
            class="fixed inset-0 z-50 hidden items-center justify-center bg-[#043F42]/[0.92] p-4 backdrop-blur-sm">
            @if ($imageCount > 1)
                <span id="gx-lb-counter"
                    class="absolute left-4 top-4 rounded-full bg-white/15 px-3 py-1 text-xs font-semibold tabular-nums text-white">
                    1 / {{ $imageCount }}
                </span>
            @endif

            <button type="button" id="gx-lightbox-close" aria-label="Tutup pratinjau"
                class="absolute right-4 top-4 flex h-10 w-10 cursor-pointer items-center justify-center rounded-full bg-white/15 text-xl text-white outline-none transition hover:bg-white/25 focus-visible:ring-2 focus-visible:ring-white">&times;</button>

            @if ($imageCount > 1)
                <button type="button" id="gx-lb-prev" aria-label="Foto sebelumnya"
                    class="absolute left-4 top-1/2 flex h-11 w-11 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full bg-white/15 text-white outline-none transition hover:bg-white/25 focus-visible:ring-2 focus-visible:ring-white">
                    <svg class="h-5 w-5" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2">
                        <path d="m15 18-6-6 6-6" />
                    </svg>
                </button>
                <button type="button" id="gx-lb-next" aria-label="Foto berikutnya"
                    class="absolute right-4 top-1/2 flex h-11 w-11 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full bg-white/15 text-white outline-none transition hover:bg-white/25 focus-visible:ring-2 focus-visible:ring-white">
                    <svg class="h-5 w-5" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2">
                        <path d="m9 18 6-6-6-6" />
                    </svg>
                </button>
            @endif

            <img id="gx-lightbox-img" src="{{ $galleryUrls->first() }}" alt="{{ $product->name }}"
                class="max-h-[86vh] max-w-[90vw] rounded-2xl object-contain shadow-2xl">
        </div>
    @endif

    {{-- ================================================================ --}}
    {{-- REPORT MODAL (Custom Dropdown + Counter + Anti Double-Submit)    --}}
    {{-- ================================================================ --}}
    @auth
        <div id="gx-report-modal" role="dialog" aria-modal="true" aria-labelledby="gx-report-title"
            class="fixed inset-0 z-50 hidden items-center justify-center bg-[#043F42]/[0.50] p-4 backdrop-blur-[2px]">
            <div class="gx-modal-card w-full max-w-md rounded-2xl border border-[#DCE6E6] bg-white p-6 shadow-2xl">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h3 id="gx-report-title" class="font-heading text-lg font-extrabold text-[#182B30]">Laporkan Ulasan</h3>
                        <p class="mt-0.5 text-xs text-[#64787C]">Admin akan meninjau laporanmu segera.</p>
                    </div>
                    <button type="button" id="gx-report-close" aria-label="Tutup modal"
                        class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full text-lg text-[#7A8F93] outline-none transition hover:bg-[#F4F7F7] hover:text-[#182B30] focus-visible:ring-2 focus-visible:ring-[#087F83]/30">&times;</button>
                </div>

                <form id="gx-report-form" method="POST" class="mt-5 space-y-4">
                    @csrf

                    {{-- Alasan (Custom Dropdown bergaya Gradexia) --}}
                    <div class="relative z-20" data-gx-select data-default-value="{{ $defaultReasonKey }}"
                        data-default-label="{{ $defaultReasonLabel }}">
                        <label for="gx-report-reason-trigger" class="mb-1.5 block text-xs font-bold text-[#182B30]">
                            Alasan
                        </label>
                        <input type="hidden" id="gx-report-reason-input" name="reason" value="{{ $defaultReasonKey }}"
                            data-gx-select-input>

                        <button type="button" id="gx-report-reason-trigger" aria-expanded="false" aria-haspopup="listbox"
                            aria-controls="gx-report-reason-listbox" data-gx-select-trigger
                            class="flex h-10 w-full cursor-pointer items-center justify-between gap-2 rounded-xl border border-[#D4E0E0] bg-white px-3.5 text-left text-sm font-medium text-[#182B30] outline-none transition hover:border-[#B5CACA] focus-visible:border-[#087F83] focus-visible:ring-2 focus-visible:ring-[#087F83]/[0.15]">
                            <span data-gx-select-label class="truncate">{{ $defaultReasonLabel }}</span>
                            <svg data-gx-select-chevron
                                class="h-4 w-4 shrink-0 text-[#64787C] transition-transform duration-150"
                                aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>

                        <div data-gx-select-panel
                            class="gx-dd-panel absolute left-0 right-0 top-full z-50 mt-1.5 hidden overflow-hidden rounded-xl border border-[#DCE5E5] bg-white p-1.5 shadow-xl shadow-[#043F42]/[0.12]">
                            <div id="gx-report-reason-listbox" role="listbox" aria-label="Pilihan alasan laporan"
                                class="gx-scroll max-h-56 overflow-y-auto">
                                @foreach ($reportReasons as $val => $label)
                                    @php $isDefaultReason = (string) $val === $defaultReasonKey; @endphp
                                    <button type="button" role="option"
                                        aria-selected="{{ $isDefaultReason ? 'true' : 'false' }}" data-gx-select-option
                                        data-value="{{ $val }}" data-label="{{ $label }}"
                                        class="flex w-full cursor-pointer items-center justify-between gap-2 rounded-lg px-3 py-2 text-left text-[13px] transition {{ $isDefaultReason ? 'bg-[#E8F8F6] font-bold text-[#087F83]' : 'font-medium text-[#344A4F] hover:bg-[#F4F7F7] hover:text-[#043F42]' }}">
                                        <span>{{ $label }}</span>
                                        <svg data-gx-select-check
                                            class="{{ $isDefaultReason ? 'block' : 'hidden' }} h-3.5 w-3.5 shrink-0 text-[#087F83]"
                                            aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2.6">
                                            <path d="M20 6 9 17l-5-5" />
                                        </svg>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="mb-1.5 flex items-center justify-between gap-2">
                            <label for="gx-report-desc" class="block text-xs font-bold text-[#182B30]">Keterangan
                                Tambahan</label>
                            <span id="gx-report-count" class="text-[11px] font-medium tabular-nums text-[#839599]">0 /
                                2000</span>
                        </div>
                        <textarea id="gx-report-desc" name="description" rows="3" maxlength="2000"
                            placeholder="Jelaskan singkat masalah ulasan ini..."
                            class="w-full rounded-xl border border-[#D4E0E0] px-3.5 py-2.5 text-sm text-[#182B30] outline-none transition placeholder:text-[#9AA9AC] hover:border-[#B5CACA] focus:border-[#087F83] focus:ring-2 focus:ring-[#087F83]/[0.15]"></textarea>
                    </div>

                    <div class="flex gap-2.5 pt-1">
                        <button type="button" id="gx-report-cancel"
                            class="h-10 flex-1 cursor-pointer rounded-xl border border-[#D4E0E0] text-sm font-semibold text-[#4B6166] transition hover:bg-[#F5F8F8]">
                            Batal
                        </button>
                        <button type="submit" id="gx-report-submit"
                            class="h-10 flex-1 cursor-pointer rounded-xl bg-[#DC5555] text-sm font-bold text-white transition hover:bg-[#C44444] disabled:cursor-not-allowed disabled:opacity-60">
                            Kirim Laporan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endauth
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const urls = @json($galleryUrls);
            let currentIdx = 0;
            let lastFocusedBeforeLightbox = null;
            let lastFocusedBeforeReport = null;

            const mainImg = document.getElementById('gx-main-img');
            const galleryStage = document.getElementById('gx-gallery-stage');
            const galleryCounter = document.getElementById('gx-gallery-counter');
            const lightbox = document.getElementById('gx-lightbox');
            const lbImg = document.getElementById('gx-lightbox-img');
            const lbCounter = document.getElementById('gx-lb-counter');
            const thumbs = Array.from(document.querySelectorAll('.gx-thumb'));

            const reportModal = document.getElementById('gx-report-modal');
            const reportForm = document.getElementById('gx-report-form');
            const reportDesc = document.getElementById('gx-report-desc');
            const reportCount = document.getElementById('gx-report-count');
            const reportSubmit = document.getElementById('gx-report-submit');

            function isOverlayOpen(el) {
                return Boolean(el && !el.classList.contains('hidden'));
            }

            function syncBodyLock() {
                const locked = isOverlayOpen(lightbox) || isOverlayOpen(reportModal);
                document.body.classList.toggle('overflow-hidden', locked);
            }

            // ----------------------------------------------------------------
            // Custom Dropdown Controller (alasan laporan, selaras dgn index)
            // ----------------------------------------------------------------
            const selectWrappers = Array.from(document.querySelectorAll('[data-gx-select]'));

            function getVisibleOptions(wrapper) {
                return Array.from(wrapper.querySelectorAll('[data-gx-select-option]'))
                    .filter((btn) => !btn.classList.contains('hidden'));
            }

            function clearActiveHighlight(wrapper) {
                wrapper.querySelectorAll('[data-gx-select-option]').forEach((opt) => {
                    opt.classList.remove('bg-[#F2F7F7]', 'ring-1', 'ring-inset', 'ring-[#087F83]/[0.25]');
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
                targetBtn.classList.add('ring-1', 'ring-inset', 'ring-[#087F83]/[0.25]');
                targetBtn.scrollIntoView({ block: 'nearest' });
            }

            function moveActiveOption(wrapper, delta) {
                const visible = getVisibleOptions(wrapper);
                if (!visible.length) return;
                let idx = visible.findIndex((btn) => btn.dataset.active === 'true');
                if (idx === -1) {
                    idx = visible.findIndex((btn) => btn.getAttribute('aria-selected') === 'true');
                }
                idx = idx === -1 ? (delta > 0 ? 0 : visible.length - 1) : (idx + delta + visible.length) % visible.length;
                setActiveOption(wrapper, visible[idx]);
            }

            function adjustPanelVerticalPlacement(wrapper, panel) {
                const trigger = wrapper.querySelector('[data-gx-select-trigger]');
                if (!trigger || !panel) return;
                const rect = trigger.getBoundingClientRect();
                const spaceBelow = window.innerHeight - rect.bottom;
                const openUpward = spaceBelow < 220 && rect.top > spaceBelow;
                panel.classList.toggle('top-full', !openUpward);
                panel.classList.toggle('mt-1.5', !openUpward);
                panel.classList.toggle('bottom-full', openUpward);
                panel.classList.toggle('mb-1.5', openUpward);
            }

            function setSelectOpen(wrapper, open, focusTriggerOnClose = false) {
                const trigger = wrapper.querySelector('[data-gx-select-trigger]');
                const panel = wrapper.querySelector('[data-gx-select-panel]');
                const chevron = wrapper.querySelector('[data-gx-select-chevron]');
                if (!trigger || !panel) return;

                const wasOpen = !panel.classList.contains('hidden');
                panel.classList.toggle('hidden', !open);
                wrapper.classList.toggle('z-50', open);
                trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
                trigger.classList.toggle('border-[#087F83]', open);
                trigger.classList.toggle('ring-2', open);
                trigger.classList.toggle('ring-[#087F83]/[0.15]', open);
                if (chevron) chevron.classList.toggle('rotate-180', open);

                if (open) {
                    adjustPanelVerticalPlacement(wrapper, panel);
                    const selected = getVisibleOptions(wrapper).find((b) => b.getAttribute('aria-selected') === 'true');
                    if (selected) selected.scrollIntoView({ block: 'nearest' });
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

            function selectOption(wrapper, btn, restoreFocus = true) {
                const input = wrapper.querySelector('[data-gx-select-input]');
                const labelEl = wrapper.querySelector('[data-gx-select-label]');
                const options = Array.from(wrapper.querySelectorAll('[data-gx-select-option]'));

                if (input) input.value = btn.dataset.value ?? '';
                if (labelEl) labelEl.textContent = btn.dataset.label ?? '';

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

                setSelectOpen(wrapper, false, restoreFocus);
            }

            function resetSelect(wrapper) {
                if (!wrapper) return;
                const defaultVal = wrapper.dataset.defaultValue ?? '';
                const options = Array.from(wrapper.querySelectorAll('[data-gx-select-option]'));
                const target = options.find((o) => (o.dataset.value ?? '') === defaultVal) || options[0];
                if (target) selectOption(wrapper, target, false);
            }

            selectWrappers.forEach((wrapper) => {
                const trigger = wrapper.querySelector('[data-gx-select-trigger]');
                const panel = wrapper.querySelector('[data-gx-select-panel]');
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
                        const active = getVisibleOptions(wrapper).find((b) => b.dataset.active === 'true');
                        if (active) {
                            e.preventDefault();
                            selectOption(wrapper, active);
                        }
                    }
                });

                options.forEach((btn) => {
                    btn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        selectOption(wrapper, btn);
                    });

                    btn.addEventListener('mouseenter', () => setActiveOption(wrapper, btn));

                    btn.addEventListener('keydown', (e) => {
                        if (e.key === 'ArrowDown') {
                            e.preventDefault();
                            moveActiveOption(wrapper, 1);
                        } else if (e.key === 'ArrowUp') {
                            e.preventDefault();
                            moveActiveOption(wrapper, -1);
                        } else if (e.key === 'Enter' || e.key === ' ') {
                            e.preventDefault();
                            selectOption(wrapper, btn);
                        }
                    });
                });
            });

            document.addEventListener('click', (e) => {
                if (!e.target.closest('[data-gx-select]')) {
                    closeAllSelects();
                }
            });

            // ----------------------------------------------------------------
            // Report Modal
            // ----------------------------------------------------------------
            function updateReportCounter() {
                if (!reportDesc || !reportCount) return;
                reportCount.textContent = `${reportDesc.value.length} / 2000`;
            }

            window.openReportModal = function (actionUrl, triggerEl = null) {
                if (!reportModal || !reportForm || !actionUrl) return;
                lastFocusedBeforeReport = triggerEl || document.activeElement;
                reportForm.action = actionUrl;
                reportForm.reset();
                resetSelect(reportForm.querySelector('[data-gx-select]'));
                updateReportCounter();
                if (reportSubmit) {
                    reportSubmit.disabled = false;
                    reportSubmit.textContent = 'Kirim Laporan';
                }
                reportModal.classList.remove('hidden');
                reportModal.classList.add('flex');
                syncBodyLock();
                setTimeout(() => reportForm.querySelector('[data-gx-select-trigger]')?.focus(), 20);
            };

            window.closeReportModal = function () {
                if (!reportModal) return;
                closeAllSelects();
                reportModal.classList.add('hidden');
                reportModal.classList.remove('flex');
                syncBodyLock();
                if (lastFocusedBeforeReport && typeof lastFocusedBeforeReport.focus === 'function') {
                    lastFocusedBeforeReport.focus();
                    lastFocusedBeforeReport = null;
                }
            };

            document.querySelectorAll('[data-report-trigger]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    window.openReportModal(btn.dataset.reportUrl, btn);
                });
            });

            document.getElementById('gx-report-close')?.addEventListener('click', window.closeReportModal);
            document.getElementById('gx-report-cancel')?.addEventListener('click', window.closeReportModal);
            reportModal?.addEventListener('click', (e) => {
                if (e.target === reportModal) window.closeReportModal();
            });
            reportDesc?.addEventListener('input', updateReportCounter);
            reportForm?.addEventListener('submit', () => {
                if (reportSubmit) {
                    reportSubmit.disabled = true;
                    reportSubmit.textContent = 'Mengirim...';
                }
            });

            // ----------------------------------------------------------------
            // Gallery & Lightbox (dengan scroll thumbnail & touch swipe)
            // ----------------------------------------------------------------
            function showImage(idx) {
                if (!urls.length) return;
                currentIdx = (idx + urls.length) % urls.length;
                if (mainImg) mainImg.src = urls[currentIdx];
                if (lbImg) lbImg.src = urls[currentIdx];
                if (galleryCounter) galleryCounter.textContent = `${currentIdx + 1} / ${urls.length}`;
                if (lbCounter) lbCounter.textContent = `${currentIdx + 1} / ${urls.length}`;

                thumbs.forEach((t, i) => {
                    const active = i === currentIdx;
                    t.setAttribute('aria-current', active ? 'true' : 'false');
                    t.classList.toggle('border-[#087F83]', active);
                    t.classList.toggle('opacity-100', active);
                    t.classList.toggle('border-transparent', !active);
                    t.classList.toggle('opacity-65', !active);
                    if (active) {
                        t.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
                    }
                });
            }

            thumbs.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const idx = parseInt(btn.dataset.thumbIdx, 10);
                    if (!Number.isNaN(idx)) showImage(idx);
                });
            });

            document.getElementById('gx-gallery-prev')?.addEventListener('click', () => showImage(currentIdx - 1));
            document.getElementById('gx-gallery-next')?.addEventListener('click', () => showImage(currentIdx + 1));
            document.getElementById('gx-lb-prev')?.addEventListener('click', () => showImage(currentIdx - 1));
            document.getElementById('gx-lb-next')?.addEventListener('click', () => showImage(currentIdx + 1));

            function bindSwipe(el) {
                if (!el || urls.length <= 1) return;
                let startX = 0;
                el.addEventListener('touchstart', (e) => {
                    startX = e.changedTouches[0]?.screenX ?? 0;
                }, { passive: true });
                el.addEventListener('touchend', (e) => {
                    const diff = (e.changedTouches[0]?.screenX ?? 0) - startX;
                    if (Math.abs(diff) > 40) {
                        showImage(diff < 0 ? currentIdx + 1 : currentIdx - 1);
                    }
                }, { passive: true });
            }
            bindSwipe(galleryStage);
            bindSwipe(lightbox);

            const openLb = () => {
                if (!lightbox || !lbImg || !urls.length) return;
                lastFocusedBeforeLightbox = document.activeElement;
                showImage(currentIdx);
                lightbox.classList.remove('hidden');
                lightbox.classList.add('flex');
                syncBodyLock();
                setTimeout(() => document.getElementById('gx-lightbox-close')?.focus(), 20);
            };
            const closeLb = () => {
                if (!lightbox) return;
                lightbox.classList.add('hidden');
                lightbox.classList.remove('flex');
                syncBodyLock();
                if (lastFocusedBeforeLightbox && typeof lastFocusedBeforeLightbox.focus === 'function') {
                    lastFocusedBeforeLightbox.focus();
                    lastFocusedBeforeLightbox = null;
                }
            };

            mainImg?.addEventListener('click', openLb);
            document.getElementById('gx-zoom-btn')?.addEventListener('click', openLb);
            document.getElementById('gx-lightbox-close')?.addEventListener('click', closeLb);
            lightbox?.addEventListener('click', (e) => {
                if (e.target === lightbox) closeLb();
            });

            // Unified Keyboard Handler (prioritas: dropdown -> report modal -> lightbox)
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    const hasOpenSelect = selectWrappers.some((w) => {
                        const p = w.querySelector('[data-gx-select-panel]');
                        return p && !p.classList.contains('hidden');
                    });
                    if (hasOpenSelect) {
                        e.stopPropagation();
                        closeAllSelects(null, true);
                        return;
                    }
                    if (isOverlayOpen(reportModal)) {
                        window.closeReportModal();
                        return;
                    }
                    if (isOverlayOpen(lightbox)) {
                        closeLb();
                    }
                } else if (e.key === 'Tab') {
                    setTimeout(() => {
                        const activeEl = document.activeElement;
                        selectWrappers.forEach((w) => {
                            if (!w.contains(activeEl)) setSelectOpen(w, false);
                        });
                    }, 0);
                } else if (isOverlayOpen(lightbox) && !isOverlayOpen(reportModal) && urls.length > 1) {
                    if (e.key === 'ArrowLeft') showImage(currentIdx - 1);
                    if (e.key === 'ArrowRight') showImage(currentIdx + 1);
                }
            });

            // ----------------------------------------------------------------
            // Qty Stepper + Live Subtotal (aman saat input dikosongkan)
            // ----------------------------------------------------------------
            const qty = document.getElementById('gx-qty');
            const sub = document.getElementById('gx-subtotal');
            const qtyMinus = document.querySelector('[data-qty-minus]');
            const qtyPlus = document.querySelector('[data-qty-plus]');
            const cartForm = document.getElementById('gx-cart-form');

            if (qty) {
                const min = parseInt(qty.min || '1', 10);
                const max = Math.max(min, parseInt(qty.max || '1', 10));
                const price = parseFloat(qty.dataset.price || '0');

                const updateDisplay = (num) => {
                    if (sub) {
                        sub.textContent = 'Subtotal: Rp' + Math.round(price * num).toLocaleString('id-ID');
                    }
                    if (qtyMinus) qtyMinus.disabled = num <= min;
                    if (qtyPlus) qtyPlus.disabled = num >= max;
                };

                const clamp = (raw) => {
                    const parsed = parseInt(raw, 10);
                    const safe = Number.isNaN(parsed) ? min : Math.max(min, Math.min(max, parsed));
                    qty.value = safe;
                    updateDisplay(safe);
                };

                qtyMinus?.addEventListener('click', () => clamp((parseInt(qty.value, 10) || min) - 1));
                qtyPlus?.addEventListener('click', () => clamp((parseInt(qty.value, 10) || min) + 1));

                qty.addEventListener('input', () => {
                    const raw = qty.value.trim();
                    if (raw === '') return; // izinkan hapus digit sebelum mengetik angka baru
                    const parsed = parseInt(raw, 10);
                    if (!Number.isNaN(parsed)) {
                        const preview = Math.max(min, Math.min(max, parsed));
                        if (parsed > max) qty.value = max;
                        updateDisplay(preview);
                    }
                });

                qty.addEventListener('change', () => clamp(qty.value));
                qty.addEventListener('blur', () => clamp(qty.value));
                cartForm?.addEventListener('submit', () => clamp(qty.value));

                clamp(qty.value);
            }

            // ----------------------------------------------------------------
            // Share Link (fallback non-HTTPS + reset timer aman)
            // ----------------------------------------------------------------
            const shareBtn = document.getElementById('gx-share-btn');
            const shareLbl = document.getElementById('gx-share-label');
            let shareTimer = null;

            shareBtn?.addEventListener('click', async () => {
                let copied = false;
                try {
                    if (navigator.clipboard && window.isSecureContext) {
                        await navigator.clipboard.writeText(window.location.href);
                        copied = true;
                    }
                } catch (_) { }

                if (!copied) {
                    const tmp = document.createElement('textarea');
                    tmp.value = window.location.href;
                    tmp.style.position = 'fixed';
                    tmp.style.opacity = '0';
                    document.body.appendChild(tmp);
                    tmp.select();
                    try {
                        copied = document.execCommand('copy');
                    } catch (_) { }
                    tmp.remove();
                }

                if (shareLbl) {
                    clearTimeout(shareTimer);
                    shareLbl.textContent = copied ? 'Tautan berhasil disalin ✓' : 'Gagal menyalin tautan';
                    shareTimer = setTimeout(() => {
                        shareLbl.textContent = 'Bagikan Tautan Produk';
                    }, 2000);
                }
            });
        });
    </script>
@endpush