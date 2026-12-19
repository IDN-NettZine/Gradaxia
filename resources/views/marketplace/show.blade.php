@extends('layouts.student')

@section('content')
    <div class="max-w-6xl mx-auto px-6 py-10">

        @php
            $availableStock = $product->available_stock;

            $primaryImage = $product->images->firstWhere('is_primary', true)
                ?? $product->images->first();

            $isAvailable = $product->type === 'service'
                || ($availableStock !== null && $availableStock > 0);
        @endphp

        {{-- Navigasi --}}
        <a href="{{ route('marketplace.index') }}" class="text-sm font-semibold text-teal-700 hover:text-teal-900">
            ← Kembali ke Marketplace
        </a>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="mt-6 rounded-xl bg-green-50 border border-green-200 p-4 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mt-6 rounded-xl bg-red-50 border border-red-200 p-4 text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-6 rounded-xl bg-red-50 border border-red-200 p-4 text-red-700">
                <p class="font-semibold mb-2">Terjadi kesalahan:</p>

                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Detail Produk --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10 mt-8">

            {{-- Gambar Produk --}}
            <div>
                @if ($primaryImage)
                    <img src="{{ asset('storage/' . $primaryImage->image_path) }}" alt="{{ $product->name }}"
                        class="w-full aspect-square rounded-2xl object-cover bg-gray-100">
                @else
                    <div class="aspect-square rounded-2xl bg-gray-100 flex items-center justify-center text-gray-400">
                        Tidak Ada Gambar
                    </div>
                @endif
            </div>

            {{-- Informasi Produk --}}
            <div>

                <p class="text-sm font-semibold text-teal-700">
                    {{ $product->category->name ?? 'Tanpa Kategori' }}
                </p>

                <h1 class="mt-3 text-3xl font-bold text-gray-900">
                    {{ $product->name }}
                </h1>

                <p class="mt-5 text-2xl font-bold text-teal-700">
                    Rp{{ number_format($product->price, 0, ',', '.') }}
                </p>

                {{-- Rating Produk --}}
                <div class="mt-3 flex items-center gap-2 text-sm">
                    @if ($product->product_reviews_count > 0)
                        <span class="text-amber-500 text-lg">★</span>

                        <span class="font-bold text-gray-900">
                            {{ number_format($product->product_reviews_avg_rating, 1) }} / 5
                        </span>

                        <span class="text-gray-500">
                            ({{ $product->product_reviews_count }} ulasan produk)
                        </span>
                    @else
                        <span class="text-gray-400">
                            Belum ada ulasan produk
                        </span>
                    @endif
                </div>

                {{-- Informasi Penjual --}}
                <div class="mt-6 border-y border-gray-200 py-5">

                    <p class="text-sm text-gray-500">
                        Penjual
                    </p>

                    <p class="font-semibold text-gray-900">
                        {{ $product->store->store_name }}
                    </p>

                    {{-- Rating Toko --}}
                    <div class="mt-2 flex items-center gap-2 text-sm">
                        @if ($product->store->reviews_count > 0)
                            <span class="text-amber-500">★</span>

                            <span class="font-semibold text-gray-900">
                                {{ number_format($product->store->reviews_avg_rating, 1) }} / 5
                            </span>

                            <span class="text-gray-500">
                                ({{ $product->store->reviews_count }} ulasan toko)
                            </span>
                        @else
                            <span class="text-gray-400">
                                Toko belum memiliki ulasan
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Informasi Barang --}}
                @if ($product->type === 'goods')

                    <div class="mt-5 space-y-3">

                        <div class="flex items-center justify-between">
                            <p class="text-sm text-gray-600">
                                Stok tersedia
                            </p>

                            <span class="font-semibold {{ $availableStock > 0 ? 'text-green-700' : 'text-red-600' }}">
                                {{ $availableStock > 0 ? $availableStock . ' unit' : 'Stok habis' }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between">
                            <p class="text-sm text-gray-600">
                                Kondisi
                            </p>

                            <span class="font-semibold text-gray-900">
                                {{ $product->condition === 'new' ? 'Baru' : 'Bekas' }}
                            </span>
                        </div>

                    </div>

                @elseif ($product->type === 'service')

                    <div class="mt-5 rounded-xl bg-blue-50 border border-blue-100 p-4">

                        <p class="text-sm font-semibold text-blue-800">
                            Jasa / Layanan
                        </p>

                        <p class="mt-1 text-sm text-blue-700">
                            Layanan ini tidak menggunakan sistem stok barang.
                        </p>

                    </div>

                @elseif ($product->type === 'bundle')

                    <div class="mt-5">

                        <p class="text-sm text-gray-600">
                            Jenis:
                            <span class="font-semibold text-gray-900">
                                Paket Bundle
                            </span>
                        </p>

                        {{-- Stok Bundle --}}
                        <div
                            class="mt-3 rounded-xl border p-4
                                            {{ $availableStock > 0 ? 'border-green-200 bg-green-50' : 'border-red-200 bg-red-50' }}">

                            <p class="text-sm font-semibold
                                                {{ $availableStock > 0 ? 'text-green-800' : 'text-red-700' }}">

                                @if ($availableStock > 0)
                                    {{ $availableStock }} paket tersedia
                                @else
                                    Bundle sedang habis
                                @endif

                            </p>

                            <p class="mt-1 text-xs
                                                {{ $availableStock > 0 ? 'text-green-700' : 'text-red-600' }}">
                                Ketersediaan dihitung berdasarkan stok seluruh komponen bundle.
                            </p>

                        </div>

                        {{-- Isi Bundle --}}
                        <h3 class="mt-5 font-bold text-gray-900">
                            Isi Bundle
                        </h3>

                        <div class="mt-2 space-y-3">

                            @forelse ($product->bundleItems as $item)
                                <div class="flex items-center justify-between rounded-xl border border-gray-100 bg-gray-50 p-3">

                                    <div>
                                        <p class="text-sm font-semibold text-gray-800">
                                            {{ $item->component?->name ?? 'Produk tidak tersedia' }}
                                        </p>

                                        <p class="text-xs text-gray-500 mt-1">
                                            {{ $item->quantity }} buah per paket
                                        </p>
                                    </div>

                                    @if ($item->component)
                                        <span class="text-xs text-gray-500">
                                            Stok: {{ $item->component->stock ?? 0 }}
                                        </span>
                                    @endif

                                </div>
                            @empty
                                <p class="text-sm text-gray-500">
                                    Informasi bundle belum tersedia.
                                </p>
                            @endforelse

                        </div>

                    </div>

                @endif

                {{-- Deskripsi Produk --}}
                <div class="mt-8">

                    <h2 class="font-bold text-gray-900">
                        Deskripsi Produk
                    </h2>

                    <p class="mt-3 leading-relaxed text-gray-600 whitespace-pre-line">
                        {{ $product->description ?: 'Tidak ada deskripsi.' }}
                    </p>

                </div>

                {{-- Aksi Produk --}}
                <div class="mt-8">

                    @auth
                        @if ($product->store->user_id === auth()->id())

                            <div class="rounded-xl bg-gray-100 p-4 text-sm text-gray-600">
                                Ini adalah produk dari tokomu sendiri.
                            </div>

                        @else

                            {{-- Chat Penjual --}}
                            <form action="{{ route('account.chat.start', $product) }}" method="POST">
                                @csrf

                                <button type="submit"
                                    class="w-full rounded-xl border border-[#087F83] px-5 py-3 font-semibold text-[#087F83] transition hover:bg-[#E8F8F6]">
                                    <span class="mr-2">✉</span>
                                    Chat Penjual
                                </button>
                            </form>

                            {{-- Tambah ke Keranjang --}}
                            <div class="mt-3">

                                @if (!$isAvailable)

                                    <div class="rounded-xl bg-red-50 border border-red-100 p-4 text-sm text-red-600">
                                        @if ($product->type === 'bundle')
                                            Stok komponen bundle tidak mencukupi.
                                        @else
                                            Stok produk sedang habis.
                                        @endif
                                    </div>

                                @else

                                    <form method="POST" action="{{ route('account.cart.store', $product) }}">

                                        @csrf

                                        @if ($product->type === 'service')

                                            <input type="hidden" name="quantity" value="1">

                                        @else

                                            <label class="mb-2 block text-sm font-semibold text-gray-700">
                                                Jumlah
                                            </label>

                                            <input type="number" name="quantity" value="1" min="1" max="{{ $availableStock }}" required
                                                class="mb-4 w-24 rounded-xl border border-gray-200 px-4 py-3 focus:border-teal-500 focus:outline-none">

                                            <p class="mb-3 text-xs text-gray-500">
                                                Maksimal pembelian:
                                                {{ $availableStock }}
                                                {{ $product->type === 'bundle' ? 'paket' : 'unit' }}
                                            </p>

                                        @endif

                                        <button type="submit"
                                            class="w-full rounded-xl bg-teal-600 px-6 py-3 font-semibold text-white transition hover:bg-teal-700">
                                            + Tambah ke Keranjang
                                        </button>

                                    </form>

                                @endif

                            </div>

                        @endif

                    @else

                        <a href="{{ route('login') }}"
                            class="block w-full rounded-xl bg-teal-600 px-6 py-3 text-center font-semibold text-white transition hover:bg-teal-700">
                            Login untuk Membeli
                        </a>

                    @endauth

                </div>

            </div>
        </div>

        {{-- ========================================= --}}
        {{-- DAFTAR ULASAN PRODUK --}}
        {{-- ========================================= --}}
        <section class="mt-16 border-t border-gray-200 pt-10">

            <div class="mb-6">

                <h2 class="text-2xl font-bold text-gray-900">
                    Ulasan Produk
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Pengalaman pembeli terhadap produk ini.
                </p>

            </div>

            @forelse ($productReviews as $review)

                <div class="border-b border-gray-100 py-5">

                    <div class="flex items-start justify-between gap-4">

                        <div>
                            <p class="font-semibold text-gray-900">
                                {{ $review->orderItem?->order?->buyer?->name ?? 'Pembeli Gradexia' }}
                            </p>

                            <p class="mt-1 text-xs text-gray-400">
                                {{ $review->created_at->format('d M Y') }}
                            </p>
                        </div>

                        <div class="flex items-center gap-1 text-amber-500">
                            <span>★</span>

                            <span class="font-semibold text-gray-900">
                                {{ $review->rating }}/5
                            </span>
                        </div>

                    </div>

                    @if ($review->comment)
                        <p class="mt-3 text-sm leading-relaxed text-gray-600 whitespace-pre-line">
                            {{ $review->comment }}
                        </p>
                    @else
                        <p class="mt-3 text-sm italic text-gray-400">
                            Pembeli tidak menambahkan komentar.
                        </p>
                    @endif

                    {{-- FORM LAPORKAN ULASAN PRODUK --}}
                    @auth
                        @if ($review->orderItem?->order?->buyer_id !== auth()->id())

                            <details class="mt-3">

                                <summary class="w-fit cursor-pointer text-xs font-semibold text-red-500 hover:text-red-700">
                                    Laporkan ulasan
                                </summary>

                                <form action="{{ route('account.reports.product-review', $review) }}" method="POST"
                                    class="mt-3 max-w-md space-y-3 rounded-xl border border-gray-200 bg-gray-50 p-4">

                                    @csrf

                                    <div>
                                        <label class="mb-1 block text-xs font-semibold text-gray-700">
                                            Alasan laporan
                                        </label>

                                        <select name="reason" required
                                            class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">

                                            <option value="">Pilih alasan</option>
                                            <option value="spam">Spam</option>
                                            <option value="harassment">Pelecehan</option>
                                            <option value="fraud">Penipuan</option>
                                            <option value="irrelevant">Tidak relevan</option>
                                            <option value="inappropriate">Konten tidak pantas</option>
                                            <option value="other">Lainnya</option>

                                        </select>
                                    </div>

                                    <div>
                                        <label class="mb-1 block text-xs font-semibold text-gray-700">
                                            Keterangan tambahan (opsional)
                                        </label>

                                        <textarea name="description" rows="3" maxlength="2000"
                                            placeholder="Jelaskan alasan laporanmu..."
                                            class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm focus:border-teal-500 focus:outline-none"></textarea>
                                    </div>

                                    <button type="submit"
                                        class="rounded-lg bg-red-500 px-4 py-2 text-xs font-semibold text-white transition hover:bg-red-600">
                                        Kirim Laporan
                                    </button>

                                </form>

                            </details>

                        @endif
                    @endauth

                </div>

            @empty

                <div class="rounded-xl bg-gray-50 p-8 text-center">

                    <p class="font-semibold text-gray-700">
                        Belum Ada Ulasan Produk
                    </p>

                    <p class="mt-1 text-sm text-gray-500">
                        Jadilah pembeli pertama yang memberikan ulasan.
                    </p>

                </div>

            @endforelse

            <div class="mt-6">
                {{ $productReviews->links() }}
            </div>

        </section>

        {{-- ========================================= --}}
        {{-- DAFTAR ULASAN TOKO --}}
        {{-- ========================================= --}}
        <section class="mt-12 border-t border-gray-200 pt-10">

            <div class="mb-6">

                <h2 class="text-2xl font-bold text-gray-900">
                    Ulasan Toko
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Penilaian pembeli terhadap {{ $product->store->store_name }}.
                </p>

            </div>

            @forelse ($storeReviews as $review)

                <div class="border-b border-gray-100 py-5">

                    <div class="flex items-start justify-between gap-4">

                        <div>
                            <p class="font-semibold text-gray-900">
                                {{ $review->order?->buyer?->name ?? 'Pembeli Gradexia' }}
                            </p>

                            <p class="mt-1 text-xs text-gray-400">
                                {{ $review->created_at->format('d M Y') }}
                            </p>
                        </div>

                        <div class="flex items-center gap-1 text-amber-500">
                            <span>★</span>

                            <span class="font-semibold text-gray-900">
                                {{ $review->rating }}/5
                            </span>
                        </div>

                    </div>

                    @if ($review->comment)
                        <p class="mt-3 text-sm leading-relaxed text-gray-600 whitespace-pre-line">
                            {{ $review->comment }}
                        </p>
                    @else
                        <p class="mt-3 text-sm italic text-gray-400">
                            Pembeli tidak menambahkan komentar.
                        </p>
                    @endif

                    {{-- FORM LAPORKAN ULASAN TOKO --}}
                    @auth
                        @if ($review->order?->buyer_id !== auth()->id())

                            <details class="mt-3">

                                <summary class="w-fit cursor-pointer text-xs font-semibold text-red-500 hover:text-red-700">
                                    Laporkan ulasan
                                </summary>

                                <form action="{{ route('account.reports.store-review', $review) }}" method="POST"
                                    class="mt-3 max-w-md space-y-3 rounded-xl border border-gray-200 bg-gray-50 p-4">

                                    @csrf

                                    <div>
                                        <label class="mb-1 block text-xs font-semibold text-gray-700">
                                            Alasan laporan
                                        </label>

                                        <select name="reason" required
                                            class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">

                                            <option value="">Pilih alasan</option>
                                            <option value="spam">Spam</option>
                                            <option value="harassment">Pelecehan</option>
                                            <option value="fraud">Penipuan</option>
                                            <option value="irrelevant">Tidak relevan</option>
                                            <option value="inappropriate">Konten tidak pantas</option>
                                            <option value="other">Lainnya</option>

                                        </select>
                                    </div>

                                    <div>
                                        <label class="mb-1 block text-xs font-semibold text-gray-700">
                                            Keterangan tambahan (opsional)
                                        </label>

                                        <textarea name="description" rows="3" maxlength="2000"
                                            placeholder="Jelaskan alasan laporanmu..."
                                            class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm focus:border-teal-500 focus:outline-none"></textarea>
                                    </div>

                                    <button type="submit"
                                        class="rounded-lg bg-red-500 px-4 py-2 text-xs font-semibold text-white transition hover:bg-red-600">
                                        Kirim Laporan
                                    </button>

                                </form>

                            </details>

                        @endif
                    @endauth

                </div>

            @empty

                <div class="rounded-xl bg-gray-50 p-8 text-center">

                    <p class="font-semibold text-gray-700">
                        Belum Ada Ulasan Toko
                    </p>

                    <p class="mt-1 text-sm text-gray-500">
                        Toko ini belum menerima ulasan.
                    </p>

                </div>

            @endforelse

            <div class="mt-6">
                {{ $storeReviews->links() }}
            </div>

        </section>

    </div>
@endsection