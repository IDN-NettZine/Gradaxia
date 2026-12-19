@extends('layouts.marketplace')

@section('title', $product->name . ' — Gradexia')

@section('content')
    @php
        $availableStock = $product->available_stock;
        $isService = $product->type === 'service';
        $isAvailable = $isService || ($availableStock !== null && $availableStock > 0);
        $isOwner = auth()->check() && (int) ($product->store?->user_id ?? 0) === (int) auth()->id();

        $rawImages = $product->images ?? collect();
        $primaryImage = $rawImages->firstWhere('is_primary', true) ?? $rawImages->first();
        $orderedImages = $primaryImage
            ? $rawImages->reject(fn($img) => $img === $primaryImage)->prepend($primaryImage)->values()
            : collect();
        $galleryUrls = $orderedImages->map(fn($img) => asset('storage/' . $img->image_path))->values();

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

        $productReviewCount = (int) ($product->product_reviews_count ?? 0);
        $productRating = (float) ($product->product_reviews_avg_rating ?? 0);

        $store = $product->store;
        $storeName = $store?->store_name ?? 'Toko Mahasiswa';
        $storeInitial = strtoupper(mb_substr($storeName, 0, 1));
        $storeReviewCount = (int) ($store?->reviews_count ?? 0);
        $storeRating = (float) ($store?->reviews_avg_rating ?? 0);
        $completedOrders = (int) ($store?->completed_orders_count ?? 0);
        $sellerVerified = $store?->user?->studentVerification?->status === 'approved';
        $sellerProfile = $store?->user?->studentProfile;
    @endphp

    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8 lg:py-8">

        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="mb-5 flex flex-wrap items-center gap-1.5 text-xs text-[#6E8286]">
            <a href="{{ route('home') }}" class="transition hover:text-[#087F83]">Marketplace</a>
            <span>/</span>
            @if ($product->category)
                <a href="{{ route('marketplace.index', ['category' => $product->category->id]) }}"
                    class="transition hover:text-[#087F83]">{{ $product->category->name }}</a>
                <span>/</span>
            @endif
            <span class="max-w-[260px] truncate font-medium text-[#16272B]">{{ $product->name }}</span>
        </nav>

        {{-- MAIN 2-COLUMN PRODUCT VIEW --}}
        <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12">

            {{-- LEFT: GALLERY & CONTENT --}}
            <div class="space-y-6 lg:col-span-7">

                {{-- Image Gallery --}}
                <div class="overflow-hidden rounded-xl border border-[#E2EAEA] bg-white">
                    <div class="relative aspect-[4/3] bg-[#F1F5F5]">
                        @if ($orderedImages->isNotEmpty())
                            <img id="gx-main-img" src="{{ $galleryUrls->first() }}" alt="{{ $product->name }}"
                                class="h-full w-full cursor-zoom-in object-cover transition duration-300">
                            <button type="button" id="gx-zoom-btn" aria-label="Perbesar foto"
                                class="absolute bottom-3 right-3 inline-flex h-9 w-9 items-center justify-center rounded-lg bg-white/95 text-[#16272B] shadow-sm transition hover:bg-white">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="11" cy="11" r="8" />
                                    <path d="m21 21-4.3-4.3" />
                                    <path d="M11 8v6M8 11h6" />
                                </svg>
                            </button>
                        @else
                            <div class="flex h-full w-full flex-col items-center justify-center text-[#8CA0A4]">
                                <svg class="h-12 w-12 opacity-60" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.5">
                                    <rect width="18" height="18" x="3" y="3" rx="2" />
                                    <circle cx="9" cy="9" r="2" />
                                    <path d="m21 15-3.09-3.09a2 2 0 0 0-2.82 0L6 21" />
                                </svg>
                                <span class="mt-2 text-xs font-medium">Foto produk belum tersedia</span>
                            </div>
                        @endif
                    </div>

                    @if ($orderedImages->count() > 1)
                        <div class="flex gap-2 overflow-x-auto border-t border-[#EDF1F1] p-3">
                            @foreach ($orderedImages as $idx => $img)
                                <button type="button" data-thumb-idx="{{ $idx }}"
                                    class="gx-thumb h-16 w-16 shrink-0 overflow-hidden rounded-lg border-2 transition {{ $idx === 0 ? 'border-[#087F83]' : 'border-transparent opacity-70 hover:opacity-100' }}">
                                    <img src="{{ asset('storage/' . $img->image_path) }}" alt="Foto {{ $idx + 1 }}"
                                        class="h-full w-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Description --}}
                <section class="rounded-xl border border-[#E2EAEA] bg-white p-5 sm:p-6">
                    <h2 class="font-heading text-base font-bold text-[#16272B]">Deskripsi &amp; Detail</h2>
                    <div class="mt-3 whitespace-pre-line text-sm leading-relaxed text-[#465C61]">
                        {{ $product->description ?: 'Penjual belum menambahkan deskripsi lengkap untuk produk ini. Kamu dapat menanyakan detail tambahan melalui fitur Chat Penjual.' }}
                    </div>

                    @if ($product->type === 'bundle' && $product->bundleItems->isNotEmpty())
                        <div class="mt-6 border-t border-[#EEF2F2] pt-5">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-[#087F83]">Isi Paket Bundle</h3>
                            <ul class="mt-3 divide-y divide-[#F0F4F4] rounded-lg border border-[#E5ECEC]">
                                @foreach ($product->bundleItems as $bItem)
                                    <li class="flex items-center justify-between gap-3 px-4 py-2.5 text-sm">
                                        <span class="font-medium text-[#16272B]">
                                            {{ $bItem->component?->name ?? 'Komponen' }}
                                        </span>
                                        <span class="rounded-md bg-[#E8F8F6] px-2 py-0.5 text-xs font-bold text-[#087F83]">
                                            {{ $bItem->quantity }}×
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </section>

                {{-- Reviews Section --}}
                <section class="rounded-xl border border-[#E2EAEA] bg-white p-5 sm:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#EEF2F2] pb-4">
                        <div>
                            <h2 class="font-heading text-base font-bold text-[#16272B]">Ulasan Produk</h2>
                            <p class="mt-0.5 text-xs text-[#6E8286]">
                                {{ $productReviewCount > 0 ? number_format($productRating, 1) . ' / 5.0 dari ' . $productReviewCount . ' ulasan' : 'Belum ada ulasan dari pembeli' }}
                            </p>
                        </div>
                        <span class="rounded-md bg-[#F4F8F8] px-2.5 py-1 text-xs font-semibold text-[#52676C]">
                            Ulasan Toko: {{ $storeReviewCount }}
                        </span>
                    </div>

                    {{-- Product Reviews --}}
                    <div class="mt-4 space-y-4">
                        @forelse ($productReviews as $review)
                            <div class="rounded-lg border border-[#EDF1F1] bg-[#FAFBFB] p-4">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="text-sm font-bold text-[#16272B]">
                                            {{ $review->orderItem?->order?->buyer?->name ?? 'Mahasiswa' }}
                                        </p>
                                        <div class="mt-1 flex items-center gap-1">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <svg class="h-3.5 w-3.5 {{ $i <= $review->rating ? 'text-[#E9A23B]' : 'text-[#D7E1E1]' }}"
                                                    viewBox="0 0 24 24" fill="currentColor">
                                                    <path d="M12 2 15 9l7.5.6-5.7 5 1.7 7.4L12 18l-6.5 4 1.7-7.4-5.7-5L9 9l3-7Z" />
                                                </svg>
                                            @endfor
                                            <span class="ml-1.5 text-[11px] text-[#7D9195]">
                                                {{ $review->created_at->translatedFormat('d M Y') }}
                                            </span>
                                        </div>
                                    </div>
                                    @auth
                                        @if ((int) ($review->orderItem?->order?->buyer_id ?? 0) !== (int) auth()->id())
                                            <button type="button"
                                                onclick="openReportModal('{{ route('account.reports.product-review', $review) }}')"
                                                class="text-[11px] font-medium text-[#7D9195] transition hover:text-[#DC5555]">
                                                Laporkan
                                            </button>
                                        @endif
                                    @endauth
                                </div>
                                @if ($review->comment)
                                    <p class="mt-2.5 text-sm leading-relaxed text-[#465C61]">{{ $review->comment }}</p>
                                @endif
                            </div>
                        @empty
                            <p class="py-4 text-center text-sm text-[#7D9195]">Belum ada ulasan untuk produk ini.</p>
                        @endforelse
                    </div>

                    @if ($productReviews->hasPages())
                        <div class="mt-4">{{ $productReviews->links() }}</div>
                    @endif

                    {{-- Store Reviews Preview --}}
                    @if ($storeReviews->isNotEmpty())
                        <div class="mt-6 border-t border-[#EEF2F2] pt-5">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-[#5A7075]">Ulasan Toko</h3>
                            <div class="mt-3 space-y-3">
                                @foreach ($storeReviews as $sReview)
                                    <div class="flex items-start justify-between gap-3 rounded-lg border border-[#EDF1F1] p-3.5 text-sm">
                                        <div>
                                            <p class="font-semibold text-[#16272B]">
                                                {{ $sReview->order?->buyer?->name ?? 'Mahasiswa' }}
                                                <span class="ml-1.5 text-xs font-bold text-[#E9A23B]">★ {{ $sReview->rating }}/5</span>
                                            </p>
                                            @if ($sReview->comment)
                                                <p class="mt-1 text-xs leading-relaxed text-[#52676C]">{{ $sReview->comment }}</p>
                                            @endif
                                        </div>
                                        @auth
                                            @if ((int) ($sReview->order?->buyer_id ?? 0) !== (int) auth()->id())
                                                <button type="button"
                                                    onclick="openReportModal('{{ route('account.reports.store-review', $sReview) }}')"
                                                    class="shrink-0 text-[11px] font-medium text-[#7D9195] hover:text-[#DC5555]">
                                                    Laporkan
                                                </button>
                                            @endif
                                        @endauth
                                    </div>
                                @endforeach
                            </div>
                            @if ($storeReviews->hasPages())
                                <div class="mt-3">{{ $storeReviews->links() }}</div>
                            @endif
                        </div>
                    @endif
                </section>
            </div>

            {{-- RIGHT: STICKY PURCHASE PANEL & SELLER TRUST CARD --}}
            <aside class="space-y-4 lg:sticky lg:top-28 lg:col-span-5">

                {{-- Purchase Card --}}
                <div class="rounded-xl border border-[#E2EAEA] bg-white p-5 sm:p-6">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <span class="rounded-md bg-[#E8F8F6] px-2.5 py-0.5 text-[11px] font-bold text-[#087F83]">
                            {{ $typeLabels[$product->type] ?? ucfirst($product->type) }}
                        </span>
                        @if ($product->category)
                            <span class="rounded-md bg-[#F2F6F6] px-2.5 py-0.5 text-[11px] font-medium text-[#52676C]">
                                {{ $product->category->name }}
                            </span>
                        @endif
                        <span
                            class="rounded-md px-2.5 py-0.5 text-[11px] font-bold {{ $isAvailable ? 'bg-[#E7F6EF] text-[#147D52]' : 'bg-[#FDF1F1] text-[#B83B3B]' }}">
                            {{ $isAvailable ? ($isService ? 'Tersedia' : 'Tersedia · ' . $availableStock) : 'Stok Habis' }}
                        </span>
                    </div>

                    <h1 class="mt-3 font-heading text-2xl font-extrabold leading-tight tracking-tight text-[#16272B]">
                        {{ $product->name }}
                    </h1>

                    <div class="mt-2 flex items-center gap-3 text-xs text-[#6E8286]">
                        @if ($productReviewCount > 0)
                            <span class="inline-flex items-center gap-1 font-semibold text-[#16272B]">
                                <svg class="h-3.5 w-3.5 text-[#E9A23B]" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2 15 9l7.5.6-5.7 5 1.7 7.4L12 18l-6.5 4 1.7-7.4-5.7-5L9 9l3-7Z" />
                                </svg>
                                {{ number_format($productRating, 1) }}
                                <span class="font-normal text-[#6E8286]">({{ $productReviewCount }} ulasan)</span>
                            </span>
                        @else
                            <span>Belum ada ulasan</span>
                        @endif
                    </div>

                    <p class="mt-4 font-heading text-3xl font-extrabold tabular-nums text-[#087F83]">
                        Rp{{ number_format((float) $product->price, 0, ',', '.') }}
                    </p>

                    {{-- Quick Specs Grid --}}
                    <dl class="mt-5 grid grid-cols-2 gap-2.5 border-y border-[#EEF2F2] py-4 text-xs">
                        <div>
                            <dt class="text-[#7E9296]">Kondisi</dt>
                            <dd class="mt-0.5 font-semibold text-[#16272B]">
                                {{ $product->type === 'goods' ? ($conditionLabels[$product->condition] ?? '-') : ($isService ? 'Layanan' : 'Paket Bundle') }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-[#7E9296]">Metode Serah Terima</dt>
                            <dd class="mt-0.5 font-semibold text-[#16272B]">COD Area Kampus</dd>
                        </div>
                        @if ($product->targetStudyProgram)
                            <div class="col-span-2">
                                <dt class="text-[#7E9296]">Rekomendasi Program Studi</dt>
                                <dd class="mt-0.5 font-semibold text-[#16272B]">{{ $product->targetStudyProgram->name }}</dd>
                            </div>
                        @endif
                    </dl>

                    {{-- Action Buttons --}}
                    <div class="mt-5 space-y-2.5">
                        @if ($isOwner)
                            <a href="{{ route('account.products.edit', $product) }}"
                                class="flex h-11 w-full items-center justify-center rounded-lg bg-[#087F83] text-sm font-bold text-white transition hover:bg-[#06686C]">
                                Kelola Produk Ini
                            </a>
                            <p class="text-center text-xs text-[#7D9195]">Ini adalah listing milik tokomu sendiri.</p>
                        @elseif ($isAvailable)
                            @auth
                                <form action="{{ route('account.cart.store', $product) }}" method="POST" class="space-y-3">
                                    @csrf
                                    @if (!$isService)
                                        <div class="flex items-center justify-between gap-3">
                                            <label for="gx-qty" class="text-xs font-semibold text-[#4B6166]">Jumlah</label>
                                            <div class="flex items-center overflow-hidden rounded-lg border border-[#D4E0E0]">
                                                <button type="button" data-qty-minus
                                                    class="flex h-9 w-9 items-center justify-center bg-[#F6F9F9] font-bold text-[#16272B] hover:bg-[#E8F0F0]">−</button>
                                                <input id="gx-qty" type="number" name="quantity" value="1" min="1"
                                                    max="{{ $availableStock }}" data-price="{{ (float) $product->price }}"
                                                    class="h-9 w-12 border-x border-[#D4E0E0] text-center text-sm font-semibold tabular-nums outline-none">
                                                <button type="button" data-qty-plus
                                                    class="flex h-9 w-9 items-center justify-center bg-[#F6F9F9] font-bold text-[#16272B] hover:bg-[#E8F0F0]">+</button>
                                            </div>
                                        </div>
                                        <div class="flex items-center justify-between text-xs">
                                            <span class="text-[#6E8286]">Subtotal</span>
                                            <span id="gx-subtotal" class="font-heading text-sm font-extrabold tabular-nums text-[#16272B]">
                                                Rp{{ number_format((float) $product->price, 0, ',', '.') }}
                                            </span>
                                        </div>
                                    @else
                                        <input type="hidden" name="quantity" value="1">
                                    @endif

                                    <button type="submit"
                                        class="flex h-11 w-full items-center justify-center gap-2 rounded-lg bg-[#087F83] text-sm font-bold text-white transition hover:bg-[#06686C]">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <circle cx="8" cy="21" r="1" />
                                            <circle cx="19" cy="21" r="1" />
                                            <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                                        </svg>
                                        Tambah ke Keranjang
                                    </button>
                                </form>

                                <div class="grid grid-cols-2 gap-2">
                                    <form action="{{ route('account.chat.start', $product) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="flex h-10 w-full items-center justify-center gap-1.5 rounded-lg border border-[#087F83] bg-white text-xs font-bold text-[#087F83] transition hover:bg-[#E8F8F6]">
                                            Chat Penjual
                                        </button>
                                    </form>
                                    <form action="{{ route('account.wishlist.toggle', $product) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="flex h-10 w-full items-center justify-center gap-1.5 rounded-lg border text-xs font-bold transition {{ $isFavorited ? 'border-[#DC5555] bg-[#FDF1F1] text-[#DC5555]' : 'border-[#D4E0E0] bg-white text-[#4B6166] hover:border-[#087F83] hover:text-[#087F83]' }}">
                                            {{ $isFavorited ? '♥ Tersimpan' : '♡ Simpan' }}
                                        </button>
                                    </form>
                                </div>
                            @else
                                <a href="{{ route('login') }}"
                                    class="flex h-11 w-full items-center justify-center rounded-lg bg-[#087F83] text-sm font-bold text-white transition hover:bg-[#06686C]">
                                    Masuk untuk Membeli / Chat
                                </a>
                                <p class="text-center text-xs text-[#6E8286]">
                                    Belum punya akun?
                                    <a href="{{ route('register') }}" class="font-semibold text-[#087F83] hover:underline">Daftar gratis</a>
                                </p>
                            @endauth
                        @else
                            <button type="button" disabled
                                class="flex h-11 w-full cursor-not-allowed items-center justify-center rounded-lg bg-[#E6EDED] text-sm font-bold text-[#7C8F93]">
                                Stok Sedang Habis
                            </button>
                        @endif

                        <button type="button" id="gx-share-btn"
                            class="flex h-9 w-full items-center justify-center gap-1.5 rounded-lg border border-transparent text-xs font-semibold text-[#6E8286] transition hover:bg-[#F3F7F7] hover:text-[#16272B]">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="18" cy="5" r="3" />
                                <circle cx="6" cy="12" r="3" />
                                <circle cx="18" cy="19" r="3" />
                                <path d="m8.6 13.5 6.8 4M15.4 6.5l-6.8 4" />
                            </svg>
                            <span id="gx-share-label">Bagikan Tautan Produk</span>
                        </button>
                    </div>
                </div>

                {{-- Verified Seller Trust Card (F-05) --}}
                @if ($store)
                    <div class="rounded-xl border border-[#E2EAEA] bg-white p-5">
                        <div class="flex items-center gap-3">
                            <div
                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-[#0F2C30] font-heading text-base font-extrabold text-white">
                                {{ $storeInitial }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-1.5">
                                    <p class="truncate font-heading text-sm font-bold text-[#16272B]">{{ $storeName }}</p>
                                    @if ($sellerVerified)
                                        <span title="Mahasiswa Terverifikasi"
                                            class="inline-flex shrink-0 items-center gap-0.5 rounded bg-[#E8F8F6] px-1.5 py-0.5 text-[10px] font-bold text-[#087F83]">
                                            ✓ Terverifikasi
                                        </span>
                                    @endif
                                </div>
                                <p class="truncate text-xs text-[#6E8286]">
                                    {{ $sellerProfile?->studyProgram?->name ?? 'Mahasiswa PCR' }}
                                    @if ($sellerProfile?->enrollment_year)
                                        · Angkatan {{ $sellerProfile->enrollment_year }}
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="mt-4 grid grid-cols-2 gap-2 border-t border-[#F0F4F4] pt-3.5 text-center">
                            <div class="rounded-lg bg-[#F6F9F9] px-3 py-2">
                                <p class="font-heading text-sm font-extrabold tabular-nums text-[#16272B]">
                                    {{ $storeReviewCount > 0 ? number_format($storeRating, 1) . ' ★' : '—' }}
                                </p>
                                <p class="text-[10px] text-[#7A8F93]">{{ $storeReviewCount }} ulasan toko</p>
                            </div>
                            <div class="rounded-lg bg-[#F6F9F9] px-3 py-2">
                                <p class="font-heading text-sm font-extrabold tabular-nums text-[#16272B]">
                                    {{ $completedOrders }}
                                </p>
                                <p class="text-[10px] text-[#7A8F93]">transaksi selesai</p>
                            </div>
                        </div>
                    </div>
                @endif
            </aside>
        </div>

        {{-- SIMILAR PRODUCTS --}}
        @if ($similarProducts->isNotEmpty())
            <section class="mt-14 border-t border-[#E4EBEB] pt-10">
                <div class="mb-5 flex items-end justify-between">
                    <h2 class="font-heading text-lg font-bold text-[#16272B] sm:text-xl">Produk Serupa</h2>
                    <a href="{{ route('marketplace.index', array_filter(['category' => $product->category_id])) }}"
                        class="text-xs font-semibold text-[#087F83] hover:underline">Lihat lainnya →</a>
                </div>
                <div class="grid grid-cols-2 gap-3.5 sm:gap-4 md:grid-cols-4">
                    @foreach ($similarProducts as $sim)
                        @php $simImg = $sim->images->firstWhere('is_primary', true) ?? $sim->images->first(); @endphp
                        <a href="{{ route('marketplace.show', $sim->slug) }}"
                            class="group overflow-hidden rounded-xl border border-[#E2EAEA] bg-white transition hover:border-[#087F83]/45 hover:shadow-md hover:shadow-[#16272B]/[0.05]">
                            <div class="aspect-[4/3] bg-[#EEF3F3]">
                                @if ($simImg)
                                    <img src="{{ asset('storage/' . $simImg->image_path) }}" alt="{{ $sim->name }}"
                                        class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]">
                                @endif
                            </div>
                            <div class="p-3.5">
                                <h3 class="line-clamp-2 text-xs font-semibold text-[#16272B] group-hover:text-[#087F83]">
                                    {{ $sim->name }}
                                </h3>
                                <p class="mt-1.5 font-heading text-sm font-extrabold tabular-nums text-[#087F83]">
                                    Rp{{ number_format((float) $sim->price, 0, ',', '.') }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    {{-- LIGHTBOX --}}
    @if ($orderedImages->isNotEmpty())
        <div id="gx-lightbox"
            class="fixed inset-0 z-50 hidden items-center justify-center bg-[#0F2C30]/90 p-4 backdrop-blur-sm">
            <button type="button" id="gx-lightbox-close" aria-label="Tutup"
                class="absolute right-4 top-4 flex h-10 w-10 items-center justify-center rounded-lg bg-white/10 text-xl text-white hover:bg-white/20">&times;</button>
            <img id="gx-lightbox-img" src="{{ $galleryUrls->first() }}" alt="{{ $product->name }}"
                class="max-h-[88vh] max-w-full rounded-lg object-contain">
        </div>
    @endif

    {{-- REPORT MODAL (Auth Only) --}}
    @auth
        <div id="gx-report-modal"
            class="fixed inset-0 z-50 hidden items-center justify-center bg-[#16272B]/50 p-4 backdrop-blur-[2px]">
            <div class="w-full max-w-md rounded-xl border border-[#DCE5E5] bg-white p-6 shadow-xl">
                <div class="flex items-start justify-between">
                    <div>
                        <h3 class="font-heading text-lg font-bold text-[#16272B]">Laporkan Ulasan</h3>
                        <p class="mt-0.5 text-xs text-[#6E8286]">Admin akan meninjau laporanmu segera.</p>
                    </div>
                    <button type="button" onclick="closeReportModal()" class="text-xl text-[#7D9195] hover:text-[#16272B]">&times;</button>
                </div>
                <form id="gx-report-form" method="POST" class="mt-4 space-y-4">
                    @csrf
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-[#16272B]">Alasan</label>
                        <select name="reason" required
                            class="h-10 w-full rounded-lg border border-[#D4E0E0] px-3 text-sm outline-none focus:border-[#087F83]">
                            @foreach ($reportReasons as $val => $label)
                                <option value="{{ $val }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-[#16272B]">Keterangan Tambahan</label>
                        <textarea name="description" rows="3" maxlength="2000"
                            placeholder="Jelaskan singkat masalah ulasan ini..."
                            class="w-full rounded-lg border border-[#D4E0E0] px-3 py-2 text-sm outline-none focus:border-[#087F83]"></textarea>
                    </div>
                    <div class="flex gap-2">
                        <button type="button" onclick="closeReportModal()"
                            class="h-10 flex-1 rounded-lg border border-[#D4E0E0] text-sm font-semibold text-[#4B6166] hover:bg-[#F6F9F9]">
                            Batal
                        </button>
                        <button type="submit"
                            class="h-10 flex-1 rounded-lg bg-[#DC5555] text-sm font-semibold text-white hover:bg-[#C44444]">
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
        function openReportModal(actionUrl) {
            const modal = document.getElementById('gx-report-modal');
            const form = document.getElementById('gx-report-form');
            if (!modal || !form) return;
            form.action = actionUrl;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeReportModal() {
            const modal = document.getElementById('gx-report-modal');
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.addEventListener('DOMContentLoaded', function () {
            const urls = @json($galleryUrls);
            const mainImg = document.getElementById('gx-main-img');
            const lightbox = document.getElementById('gx-lightbox');
            const lbImg = document.getElementById('gx-lightbox-img');
            const thumbs = Array.from(document.querySelectorAll('.gx-thumb'));

            thumbs.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const idx = parseInt(btn.dataset.thumbIdx, 10);
                    if (!urls[idx]) return;
                    if (mainImg) mainImg.src = urls[idx];
                    if (lbImg) lbImg.src = urls[idx];
                    thumbs.forEach((t, i) => {
                        t.classList.toggle('border-[#087F83]', i === idx);
                        t.classList.toggle('border-transparent', i !== idx);
                        t.classList.toggle('opacity-70', i !== idx);
                    });
                });
            });

            const openLb = () => {
                if (!lightbox || !lbImg || !mainImg) return;
                lbImg.src = mainImg.src;
                lightbox.classList.remove('hidden');
                lightbox.classList.add('flex');
            };
            const closeLb = () => {
                if (!lightbox) return;
                lightbox.classList.add('hidden');
                lightbox.classList.remove('flex');
            };

            mainImg?.addEventListener('click', openLb);
            document.getElementById('gx-zoom-btn')?.addEventListener('click', openLb);
            document.getElementById('gx-lightbox-close')?.addEventListener('click', closeLb);
            lightbox?.addEventListener('click', (e) => { if (e.target === lightbox) closeLb(); });

            // Qty stepper
            const qty = document.getElementById('gx-qty');
            const sub = document.getElementById('gx-subtotal');
            if (qty) {
                const min = parseInt(qty.min || '1', 10);
                const max = Math.max(min, parseInt(qty.max || '1', 10));
                const price = parseFloat(qty.dataset.price || '0');
                const sync = (v) => {
                    const safe = Math.max(min, Math.min(max, parseInt(v, 10) || min));
                    qty.value = safe;
                    if (sub) sub.textContent = 'Rp' + Math.round(price * safe).toLocaleString('id-ID');
                };
                document.querySelector('[data-qty-minus]')?.addEventListener('click', () => sync(parseInt(qty.value, 10) - 1));
                document.querySelector('[data-qty-plus]')?.addEventListener('click', () => sync(parseInt(qty.value, 10) + 1));
                qty.addEventListener('change', () => sync(qty.value));
            }

            // Share link
            const shareBtn = document.getElementById('gx-share-btn');
            const shareLbl = document.getElementById('gx-share-label');
            shareBtn?.addEventListener('click', async () => {
                try {
                    await navigator.clipboard.writeText(window.location.href);
                    if (shareLbl) {
                        shareLbl.textContent = 'Tautan disalin ✓';
                        setTimeout(() => shareLbl.textContent = 'Bagikan Tautan Produk', 2000);
                    }
                } catch (_) { }
            });
        });
    </script>
@endpush
