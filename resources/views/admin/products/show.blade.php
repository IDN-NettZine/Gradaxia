@extends('layouts.admin')

@section('title', 'Detail Produk - Moderasi')
@section('page-heading', 'Moderasi Produk')

@section('content')

    {{-- BACK NAVIGATION --}}
    <div class="mb-5">
        <a href="{{ route('admin.products.index') }}"
            class="inline-flex items-center gap-2 rounded-full border border-[#E7ECEC] bg-white px-4 py-2 text-xs font-semibold text-[#52666A] transition hover:border-[#08BDB5]/50 hover:bg-[#F8FAFA] hover:text-[#087F83]">
            <span>←</span>
            Kembali ke Moderasi Produk
        </a>
    </div>

    {{-- TOP PAGE HEADER --}}
    <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <div class="mb-1.5 inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.18em] text-[#087F83]">
                <span class="h-1.5 w-1.5 rounded-full bg-[#08BDB5]"></span>
                Pemeriksaan Listing
            </div>

            <h1 class="text-3xl font-extrabold tracking-tight text-[#182B30]">
                {{ $product->name }}
            </h1>

            <div class="mt-2.5 flex flex-wrap items-center gap-2 text-xs text-[#52666A]">
                <span class="inline-flex items-center gap-1.5 rounded-full border border-[#E7ECEC] bg-white px-3 py-1">
                    <span class="text-[#89999C]">Toko:</span>
                    <strong class="font-semibold text-[#182B30]">{{ $product->store->store_name }}</strong>
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-full border border-[#E7ECEC] bg-white px-3 py-1">
                    <span class="text-[#89999C]">Penjual:</span>
                    <strong class="font-semibold text-[#182B30]">{{ $product->store->user->name }}</strong>
                </span>
            </div>
        </div>

        <div class="shrink-0">
            @switch($product->status)
                @case('pending')
                    <span
                        class="inline-flex items-center gap-2 rounded-full bg-[#FFF3E2] px-4 py-2 text-xs font-semibold text-[#C48424] whitespace-nowrap">
                        <span class="h-2 w-2 rounded-full bg-[#C48424]"></span>
                        Menunggu Moderasi
                    </span>
                @break

                @case('approved')
                    <span
                        class="inline-flex items-center gap-2 rounded-full bg-[#E6F7ED] px-4 py-2 text-xs font-semibold text-[#15945C] whitespace-nowrap">
                        <span class="h-2 w-2 rounded-full bg-[#15945C]"></span>
                        Disetujui
                    </span>
                @break

                @case('rejected')
                    <span
                        class="inline-flex items-center gap-2 rounded-full bg-[#FDECEC] px-4 py-2 text-xs font-semibold text-[#D44D4D] whitespace-nowrap">
                        <span class="h-2 w-2 rounded-full bg-[#D44D4D]"></span>
                        Ditolak
                    </span>
                @break

                @default
                    <span
                        class="inline-flex items-center gap-2 rounded-full bg-[#F0F2F2] px-4 py-2 text-xs font-semibold capitalize text-[#718184] whitespace-nowrap">
                        <span class="h-2 w-2 rounded-full bg-[#718184]"></span>
                        {{ $product->status }}
                    </span>
            @endswitch
        </div>
    </div>

    {{-- FLASH ERROR --}}
    @if (session('error'))
        <div
            class="mb-6 flex items-center gap-3 rounded-2xl border border-[#F5C6C6] bg-[#FDECEC] px-5 py-3.5 text-sm font-medium text-[#D44D4D]">
            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#D44D4D] text-xs font-bold text-white">!</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- MAIN BENTO GRID --}}
    <div class="grid grid-cols-1 gap-5 lg:grid-cols-12">

        {{-- LEFT COLUMN: IMAGES, DESCRIPTION & PREVIOUS REJECTION --}}
        <div class="space-y-5 lg:col-span-7">

            {{-- GAMBAR PRODUK --}}
            <div class="rounded-3xl border border-[#E7ECEC] bg-white p-6">
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-bold text-[#182B30]">Gambar Produk</h2>
                        <p class="mt-0.5 text-xs text-[#89999C]">Klik foto untuk membuka ukuran penuh di tab baru.</p>
                    </div>
                    <span class="rounded-full bg-[#E8F8F6] px-2.5 py-1 text-xs font-semibold text-[#087F83]">
                        {{ $product->images->count() }} Foto
                    </span>
                </div>

                @if ($product->images->isNotEmpty())
                    <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                        @foreach ($product->images as $image)
                            <a href="{{ asset('storage/' . $image->image_path) }}" target="_blank" rel="noopener noreferrer"
                                class="group relative block overflow-hidden rounded-2xl border border-[#E7ECEC] bg-[#F8FAFA] {{ $loop->first && $product->images->count() % 2 === 1 ? 'aspect-[16/10] sm:col-span-2' : 'aspect-[4/3]' }}">
                                <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $product->name }}"
                                    class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                                <span
                                    class="absolute bottom-3 right-3 inline-flex items-center gap-1 rounded-full bg-[#182B30]/75 px-3 py-1 text-[11px] font-semibold text-white opacity-0 backdrop-blur-sm transition group-hover:opacity-100">
                                    Lihat penuh ↗
                                </span>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-2xl border border-dashed border-[#D7E2E2] bg-[#F8FAFA] px-6 py-16 text-center">
                        <div
                            class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl border border-[#E7ECEC] bg-white text-xl text-[#89999C]">
                            ⌧
                        </div>
                        <p class="text-sm font-semibold text-[#52666A]">Tidak ada gambar produk.</p>
                        <p class="mt-1 text-xs text-[#89999C]">Penjual belum mengunggah foto untuk listing ini.</p>
                    </div>
                @endif
            </div>

            {{-- DESKRIPSI PRODUK --}}
            <div class="rounded-3xl border border-[#E7ECEC] bg-white p-6">
                <h2 class="mb-3 text-base font-bold text-[#182B30]">Deskripsi Produk</h2>
                <div class="rounded-2xl bg-[#F8FAFA] p-4 text-sm leading-relaxed text-[#52666A] whitespace-pre-line">
                    {{ $product->description ?: 'Tidak ada deskripsi.' }}
                </div>
            </div>

            {{-- ALASAN PENOLAKAN SEBELUMNYA --}}
            @if ($product->rejection_reason)
                <div class="rounded-3xl border border-[#F5C6C6] bg-[#FDECEC] p-6">
                    <div class="mb-2 flex items-center gap-2">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#D44D4D] text-xs font-bold text-white">!</span>
                        <h3 class="text-sm font-bold text-[#B33737]">Alasan Penolakan Sebelumnya</h3>
                    </div>
                    <p class="text-sm leading-relaxed text-[#D44D4D]">
                        {{ $product->rejection_reason }}
                    </p>
                </div>
            @endif

        </div>

        {{-- RIGHT COLUMN: PRICE HIGHLIGHT & PRODUCT DETAILS --}}
        <div class="space-y-5 lg:col-span-5">

            {{-- HIGHLIGHT HARGA (gradient teal ala Donezo) --}}
            <div
                class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#08BDB5] via-[#087F83] to-[#044B4E] p-6 text-white shadow-sm">
                <div class="pointer-events-none absolute -right-10 -top-10 h-32 w-32 rounded-full bg-white/10 blur-2xl"></div>

                <div class="relative z-10">
                    <div class="mb-3 flex items-center justify-between">
                        <span class="text-sm font-medium text-white/90">Harga Listing</span>
                        <span
                            class="rounded-full bg-white/15 px-3 py-1 text-xs font-semibold capitalize text-white">
                            {{ $product->type }}
                        </span>
                    </div>

                    <div class="text-4xl font-extrabold tracking-tight">
                        Rp{{ number_format($product->price, 0, ',', '.') }}
                    </div>

                    <div class="mt-4 flex flex-wrap items-center gap-2 text-xs text-white/85">
                        <span class="rounded-full bg-white/15 px-3 py-1 font-medium">
                            {{ $product->category->name }}
                        </span>
                        @if ($product->type === 'goods')
                            <span class="rounded-full bg-white/15 px-3 py-1 font-medium">
                                Stok: {{ $product->stock }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- INFORMASI PRODUK --}}
            <div class="rounded-3xl border border-[#E7ECEC] bg-white p-6">
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-bold text-[#182B30]">Informasi Produk</h2>
                        <p class="mt-0.5 text-xs text-[#89999C]">Ringkasan spesifikasi dan atribut listing.</p>
                    </div>
                    <span
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#E8F8F6] text-sm font-bold text-[#087F83]">
                        i
                    </span>
                </div>

                <div class="divide-y divide-[#F0F4F4] text-sm">
                    <div class="flex items-start justify-between gap-4 py-3">
                        <span class="text-[#89999C]">Nama Produk</span>
                        <strong class="text-right font-semibold text-[#182B30]">
                            {{ $product->name }}
                        </strong>
                    </div>

                    <div class="flex items-center justify-between gap-4 py-3">
                        <span class="text-[#89999C]">Jenis</span>
                        <span
                            class="rounded-full bg-[#E8F8F6] px-3 py-1 text-xs font-semibold capitalize text-[#087F83]">
                            {{ $product->type }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between gap-4 py-3">
                        <span class="text-[#89999C]">Kategori</span>
                        <strong class="text-right font-semibold text-[#182B30]">
                            {{ $product->category->name }}
                        </strong>
                    </div>

                    @if ($product->type === 'goods')
                        <div class="flex items-center justify-between gap-4 py-3">
                            <span class="text-[#89999C]">Stok</span>
                            <strong class="font-semibold text-[#182B30]">
                                {{ $product->stock }}
                            </strong>
                        </div>

                        <div class="flex items-center justify-between gap-4 py-3">
                            <span class="text-[#89999C]">Kondisi</span>
                            <strong class="font-semibold capitalize text-[#182B30]">
                                {{ $product->condition }}
                            </strong>
                        </div>
                    @endif

                    @if ($product->type === 'bundle')
                        <div class="flex items-start justify-between gap-4 py-3">
                            <span class="text-[#89999C]">Target Program Studi</span>
                            <strong class="text-right font-semibold text-[#182B30]">
                                {{ $product->targetStudyProgram?->name ?? 'Semua Program Studi' }}
                            </strong>
                        </div>

                        <div class="pt-4">
                            <p class="mb-2.5 text-xs font-bold uppercase tracking-wider text-[#89999C]">
                                Komponen Bundle
                            </p>
                            <ul class="space-y-2">
                                @foreach ($product->bundleItems as $item)
                                    <li
                                        class="flex items-center justify-between gap-3 rounded-2xl border border-[#E7ECEC] bg-[#F8FAFA] px-4 py-2.5">
                                        <span class="text-sm font-semibold text-[#182B30]">
                                            {{ $item->component?->name ?? 'Produk tidak tersedia' }}
                                        </span>
                                        <span
                                            class="shrink-0 rounded-full bg-white border border-[#E7ECEC] px-2.5 py-0.5 text-xs font-bold text-[#087F83]">
                                            × {{ $item->quantity }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>

        </div>

    </div>

    {{-- KEPUTUSAN MODERASI --}}
    @if ($product->status === 'pending')
        <div class="mt-5 rounded-3xl border border-[#E7ECEC] bg-white p-6">
            <div class="mb-5">
                <h2 class="text-lg font-bold text-[#182B30]">Keputusan Moderasi</h2>
                <p class="mt-1 text-xs text-[#89999C]">
                    Pastikan informasi, harga, dan gambar produk sudah sesuai ketentuan Gradexia sebelum mengambil keputusan.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-5 lg:grid-cols-12">

                {{-- APPROVE BOX --}}
                <div
                    class="flex flex-col justify-between rounded-2xl border border-[#D3F1ED] bg-[#F2FBF9] p-5 lg:col-span-5">
                    <div>
                        <span
                            class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-[#E6F7ED] text-sm font-bold text-[#15945C]">
                            ✓
                        </span>
                        <h3 class="mt-3 font-bold text-[#182B30]">Setujui & Publikasikan</h3>
                        <p class="mt-1 text-xs leading-relaxed text-[#52666A]">
                            Produk akan langsung tampil di marketplace Gradexia dan dapat diakses oleh mahasiswa.
                        </p>
                    </div>

                    <form action="{{ route('admin.products.approve', $product) }}" method="POST"
                        onsubmit="return confirm('Setujui dan publikasikan produk ini?')" class="mt-5">
                        @csrf
                        @method('PATCH')

                        <button type="submit"
                            class="w-full cursor-pointer rounded-full bg-gradient-to-r from-[#087F83] to-[#044B4E] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:opacity-95">
                            Setujui Produk
                        </button>
                    </form>
                </div>

                {{-- REJECT BOX --}}
                <div class="rounded-2xl border border-[#E7ECEC] bg-[#FAFCFC] p-5 lg:col-span-7">
                    <form action="{{ route('admin.products.reject', $product) }}" method="POST" class="space-y-3.5">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label for="rejection_reason" class="block text-sm font-bold text-[#182B30]">
                                Tolak dengan Alasan
                            </label>
                            <p class="mt-0.5 text-xs text-[#89999C]">
                                Jelaskan kekurangan atau pelanggaran agar penjual dapat memperbaikinya.
                            </p>
                        </div>

                        <textarea id="rejection_reason" name="rejection_reason" rows="3" required minlength="5" maxlength="1000"
                            placeholder="Tuliskan alasan penolakan produk..."
                            class="w-full rounded-2xl border border-[#E7ECEC] bg-white px-4 py-3 text-sm text-[#182B30] placeholder:text-[#89999C] outline-none transition focus:border-[#D44D4D] focus:ring-2 focus:ring-[#D44D4D]/15">{{ old('rejection_reason') }}</textarea>

                        @error('rejection_reason')
                            <p class="text-xs font-medium text-[#D44D4D]">{{ $message }}</p>
                        @enderror

                        <div class="flex justify-end">
                            <button type="submit"
                                class="w-full cursor-pointer rounded-full bg-[#D44D4D] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#B83B3B] sm:w-auto">
                                Tolak Produk
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    @else
        <div
            class="mt-5 flex flex-col gap-3 rounded-3xl border border-[#E7ECEC] bg-white px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-sm font-bold text-[#182B30]">Status Moderasi</h2>
                <p class="mt-0.5 text-xs text-[#89999C]">Listing ini sudah tidak berada dalam antrean pemeriksaan.</p>
            </div>

            <span
                class="inline-flex w-fit items-center gap-2 rounded-full border border-[#E7ECEC] bg-[#F8FAFA] px-4 py-2 text-xs font-bold capitalize text-[#182B30]">
                {{ $product->status }}
            </span>
        </div>
    @endif

@endsection