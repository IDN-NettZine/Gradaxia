@extends('layouts.student')

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6">

        {{-- Header --}}
        <div class="mb-8 flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-[#087F83]">
                    Seller Center
                </span>

                <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-[#182B30]">
                    Toko Saya
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    Kelola toko dan produk yang kamu jual di Gradazia.
                </p>
            </div>

            <span
                class="inline-flex w-fit items-center gap-2 rounded-full bg-[#E8F8F6] px-4 py-2 text-sm font-semibold text-[#087F83]">
                <span class="h-2 w-2 rounded-full bg-[#08BDB5]"></span>
                {{ ucfirst($store->status) }}
            </span>
        </div>

        {{-- Store Profile --}}
        <div class="overflow-hidden rounded-2xl border border-[#E7ECEC] bg-white shadow-sm">
            <div class="h-32 bg-gradient-to-r from-[#087F83] to-[#08BDB5]"></div>

            <div class="px-6 pb-7 sm:px-8">
                <div class="-mt-10 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div
                        class="flex h-20 w-20 items-center justify-center rounded-2xl border-4 border-white bg-[#E8F8F6] text-3xl shadow-sm">
                        🏪
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <button type="button" disabled
                            class="cursor-not-allowed rounded-xl border border-[#E7ECEC] px-4 py-2.5 text-sm font-semibold text-gray-400">
                            Edit Toko
                        </button>

                        <button type="button" disabled
                            class="cursor-not-allowed rounded-xl bg-[#087F83]/50 px-4 py-2.5 text-sm font-semibold text-white">
                            + Tambah Produk
                        </button>
                    </div>
                </div>

                <div class="mt-5">
                    <h2 class="text-2xl font-extrabold text-[#182B30]">
                        {{ $store->store_name }}
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-gray-500">
                        {{ $store->description ?: 'Belum ada deskripsi toko.' }}
                    </p>

                    <p class="mt-4 text-xs text-gray-400">
                        Bergabung sejak {{ $store->created_at->format('d M Y') }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Statistics --}}
        <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-3">

            <div class="rounded-2xl border border-[#E7ECEC] bg-white p-5">
                <p class="text-sm font-medium text-gray-500">Total Produk</p>
                <p class="mt-3 text-3xl font-extrabold text-[#182B30]">
                    {{ $store->products()->count() }}
                </p>
            </div>

            <div class="rounded-2xl border border-[#E7ECEC] bg-white p-5">
                <p class="text-sm font-medium text-gray-500">Produk Dipublikasikan</p>
                <p class="mt-3 text-3xl font-extrabold text-[#087F83]">
                    {{ $store->products()->where('status', 'published')->count() }}
                </p>
            </div>

            <div class="rounded-2xl border border-[#E7ECEC] bg-white p-5">
                <p class="text-sm font-medium text-gray-500">Produk Menunggu Moderasi</p>
                <p class="mt-3 text-3xl font-extrabold text-amber-600">
                    {{ $store->products()->where('status', 'pending')->count() }}
                </p>
            </div>

        </div>

        {{-- Products --}}
        <div class="mt-8 rounded-2xl border border-[#E7ECEC] bg-white p-6 sm:p-8">
            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-xl font-bold text-[#182B30]">
                        Produk Toko
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Daftar produk yang kamu kelola.
                    </p>
                </div>
            </div>

            <div class="py-14 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-[#E8F8F6] text-3xl">
                    📦
                </div>

                <h3 class="mt-5 font-bold text-[#182B30]">
                    Belum Ada Produk
                </h3>

                <p class="mx-auto mt-2 max-w-sm text-sm leading-relaxed text-gray-500">
                    Toko kamu sudah siap. Nantinya, produk yang kamu tambahkan akan tampil di bagian ini.
                </p>
            </div>
        </div>

    </div>
@endsection