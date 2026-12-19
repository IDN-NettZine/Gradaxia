@extends('layouts.student')

@section('content')
    <div class="max-w-6xl mx-auto px-6 py-10">

        {{-- Header --}}
        <div class="mb-8">
            <a href="{{ route('account.cart.index') }}"
                class="inline-flex items-center gap-2 text-sm font-semibold text-teal-700 hover:text-teal-800">
                ← Kembali ke Keranjang
            </a>

            <p class="mt-5 text-sm font-bold tracking-wide text-teal-700">
                GRADEXIA
            </p>

            <h1 class="text-3xl font-bold text-gray-900 mt-2">
                Checkout
            </h1>

            <p class="text-gray-500 mt-2">
                Lengkapi informasi pertemuan dan periksa kembali pesananmu.
            </p>
        </div>

        {{-- Error Validasi --}}
        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">
                <p class="font-semibold mb-2">
                    Ada informasi yang perlu diperbaiki:
                </p>

                <ul class="list-disc pl-5 space-y-1 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php
            $groupedItems = $items->groupBy(
                fn($item) => $item->product?->store_id ?? 'unavailable'
            );
        @endphp

        <form method="POST" action="{{ route('account.checkout.store') }}" class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            @csrf

            {{-- Kolom Kiri --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Informasi Pertemuan --}}
                <section class="rounded-2xl border border-gray-200 bg-white p-6">

                    <div class="flex items-start gap-3">
                        <div
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-teal-700">
                            <span class="text-lg">📍</span>
                        </div>

                        <div>
                            <h2 class="text-lg font-bold text-gray-900">
                                Informasi Pertemuan
                            </h2>

                            <p class="text-sm text-gray-500 mt-1">
                                Tentukan lokasi dan waktu untuk melakukan serah terima pesanan.
                            </p>
                        </div>
                    </div>

                    {{-- Lokasi --}}
                    <div class="mt-6">
                        <label for="meetup_location" class="block text-sm font-semibold text-gray-800 mb-2">
                            Lokasi Pertemuan
                            <span class="text-red-500">*</span>
                        </label>

                        <input id="meetup_location" type="text" name="meetup_location" value="{{ old('meetup_location') }}"
                            required maxlength="255" placeholder="Contoh: Area parkir kampus PCR"
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-100">

                        <p class="mt-2 text-xs text-gray-500">
                            Gunakan lokasi yang mudah ditemukan dan disepakati bersama penjual.
                        </p>
                    </div>

                    {{-- Waktu --}}
                    <div class="mt-5">
                        <label for="meetup_at" class="block text-sm font-semibold text-gray-800 mb-2">
                            Waktu Pertemuan
                            <span class="text-red-500">*</span>
                        </label>

                        <input id="meetup_at" type="datetime-local" name="meetup_at" value="{{ old('meetup_at') }}" required
                            min="{{ now()->addMinute()->format('Y-m-d\TH:i') }}"
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-100">

                        <p class="mt-2 text-xs text-gray-500">
                            Pilih waktu yang memungkinkan kamu dan penjual untuk bertemu.
                        </p>
                    </div>

                    {{-- Catatan --}}
                    <div class="mt-5">
                        <label for="meetup_notes" class="block text-sm font-semibold text-gray-800 mb-2">
                            Catatan Tambahan
                        </label>

                        <textarea id="meetup_notes" name="meetup_notes" rows="3" maxlength="1000"
                            placeholder="Contoh: Saya menggunakan jaket hitam, silakan hubungi saya ketika sudah sampai."
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-100">{{ old('meetup_notes') }}</textarea>

                        <p class="mt-2 text-xs text-gray-500">
                            Opsional. Catatan ini akan diteruskan kepada penjual.
                        </p>
                    </div>

                </section>

                {{-- Metode Pembayaran --}}
                <section class="rounded-2xl border border-gray-200 bg-white p-6">

                    <div class="flex items-start gap-3">
                        <div
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-teal-700">
                            <span class="text-lg">💵</span>
                        </div>

                        <div>
                            <h2 class="text-lg font-bold text-gray-900">
                                Metode Pembayaran
                            </h2>

                            <p class="text-sm text-gray-500 mt-1">
                                Pilih metode pembayaran yang tersedia.
                            </p>
                        </div>
                    </div>

                    <div class="mt-5 rounded-xl border-2 border-teal-500 bg-teal-50 p-4">

                        <div class="flex items-center justify-between gap-3">

                            <div>
                                <p class="font-bold text-teal-900">
                                    Cash on Delivery (COD)
                                </p>

                                <p class="text-xs text-teal-700 mt-1">
                                    Bayar langsung kepada penjual.
                                </p>
                            </div>

                            <div class="flex h-6 w-6 items-center justify-center rounded-full bg-teal-600 text-white">
                                <span class="text-xs">✓</span>
                            </div>

                        </div>

                        <div class="mt-4 border-t border-teal-200 pt-3">
                            <p class="text-sm leading-relaxed text-teal-800">
                                Pembayaran dilakukan secara langsung ketika barang atau layanan
                                diserahkan. Penjual akan mengonfirmasi penerimaan pembayaran
                                setelah transaksi selesai.
                            </p>
                        </div>

                    </div>

                </section>

                {{-- Informasi Pemesanan --}}
                <section class="rounded-2xl border border-blue-200 bg-blue-50 p-5">

                    <div class="flex items-start gap-3">
                        <span class="text-xl">ℹ️</span>

                        <div>
                            <h3 class="font-bold text-blue-900">
                                Informasi Pemesanan
                            </h3>

                            <p class="mt-1 text-sm leading-relaxed text-blue-800">
                                Produk dari toko yang berbeda akan dibuat menjadi pesanan
                                terpisah. Pastikan informasi pertemuan yang kamu masukkan
                                dapat digunakan untuk koordinasi dengan masing-masing penjual.
                            </p>
                        </div>
                    </div>

                </section>

            </div>

            {{-- Kolom Kanan --}}
            <div class="lg:col-span-1">

                <div class="sticky top-6 rounded-2xl border border-gray-200 bg-white p-6">

                    <h2 class="text-lg font-bold text-gray-900">
                        Ringkasan Pesanan
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        {{ $items->count() }} jenis produk dalam keranjang.
                    </p>

                    <div class="mt-5 space-y-6">

                        @foreach ($groupedItems as $storeId => $storeItems)

                            @php
                                $store = $storeItems->first()->product?->store;
                                $storeSubtotal = $storeItems->sum(
                                    fn($item) => $item->product
                                        ? $item->product->price * $item->quantity
                                        : 0
                                );
                            @endphp

                            <div>

                                {{-- Nama Toko --}}
                                <div class="flex items-center gap-2 border-b border-gray-100 pb-3">

                                    <span class="text-sm">🏪</span>

                                    <div>
                                        <p class="text-sm font-bold text-gray-800">
                                            {{ $store->store_name ?? 'Toko tidak tersedia' }}
                                        </p>

                                        <p class="text-xs text-gray-500">
                                            {{ $storeItems->count() }} produk
                                        </p>
                                    </div>

                                </div>

                                {{-- Produk --}}
                                <div class="mt-3 space-y-4">

                                    @foreach ($storeItems as $item)

                                        @php
                                            $product = $item->product;

                                            if (!$product) {
                                                continue;
                                            }

                                            $subtotal = $product->price * $item->quantity;
                                            $primaryImage =
                                                $product->images->firstWhere('is_primary', true)
                                                ?? $product->images->first();
                                        @endphp

                                        <div class="flex gap-3">

                                            {{-- Gambar --}}
                                            <div class="h-14 w-14 shrink-0 overflow-hidden rounded-lg bg-gray-100">

                                                @if ($primaryImage)

                                                    <img src="{{ asset('storage/' . $primaryImage->image_path) }}"
                                                        alt="{{ $product->name }}" class="h-full w-full object-cover">

                                                @else

                                                    <div class="flex h-full items-center justify-center text-xs text-gray-400">
                                                        No Image
                                                    </div>

                                                @endif

                                            </div>

                                            {{-- Detail --}}
                                            <div class="min-w-0 flex-1">

                                                <p class="text-sm font-semibold text-gray-800 line-clamp-2">
                                                    {{ $product->name }}
                                                </p>

                                                <p class="mt-1 text-xs text-gray-500">
                                                    {{ $item->quantity }} ×
                                                    Rp{{ number_format($product->price, 0, ',', '.') }}
                                                </p>

                                                <p class="mt-1 text-sm font-bold text-gray-900">
                                                    Rp{{ number_format($subtotal, 0, ',', '.') }}
                                                </p>

                                            </div>

                                        </div>

                                        {{-- Isi Bundle --}}
                                        @if ($product->type === 'bundle')

                                            <div class="ml-[68px] rounded-lg bg-gray-50 p-3">

                                                <p class="text-xs font-semibold text-gray-700 mb-2">
                                                    Isi Paket
                                                </p>

                                                <div class="space-y-1">

                                                    @foreach ($product->bundleItems as $bundleItem)

                                                        <p class="text-xs text-gray-500">
                                                            {{ $bundleItem->component?->name ?? 'Produk tidak tersedia' }}
                                                            × {{ $bundleItem->quantity * $item->quantity }}
                                                        </p>

                                                    @endforeach

                                                </div>

                                            </div>

                                        @endif

                                    @endforeach

                                </div>

                                {{-- Subtotal Toko --}}
                                <div class="mt-4 flex justify-between border-t border-gray-100 pt-3 text-sm">

                                    <span class="text-gray-500">
                                        Subtotal toko
                                    </span>

                                    <span class="font-semibold text-gray-900">
                                        Rp{{ number_format($storeSubtotal, 0, ',', '.') }}
                                    </span>

                                </div>

                            </div>

                        @endforeach

                    </div>

                    {{-- Total --}}
                    <div class="mt-6 border-t border-gray-200 pt-5">

                        <div class="flex items-center justify-between gap-3">

                            <span class="font-semibold text-gray-700">
                                Total Pembayaran
                            </span>

                            <span class="text-xl font-bold text-teal-700">
                                Rp{{ number_format($total, 0, ',', '.') }}
                            </span>

                        </div>

                        <p class="mt-2 text-xs leading-relaxed text-gray-500">
                            Pembayaran dilakukan langsung kepada masing-masing penjual
                            saat serah terima pesanan.
                        </p>

                    </div>

                    {{-- Submit --}}
                    <button type="submit"
                        class="mt-6 w-full rounded-xl bg-teal-600 px-5 py-3 font-semibold text-white transition hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2">

                        Buat Pesanan

                    </button>

                    <p class="mt-3 text-center text-xs text-gray-500">
                        Pastikan semua informasi pesanan sudah benar.
                    </p>

                </div>

            </div>

        </form>

    </div>
@endsection