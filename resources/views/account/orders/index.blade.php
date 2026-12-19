@extends('layouts.student')

@section('title', 'Pesanan Saya')
@section('page-heading', 'Pesanan Saya')

@section('content')
    @php
        $statusStyles = [
            'pending' => 'border-amber-200 bg-amber-50 text-amber-700',
            'confirmed' => 'border-sky-200 bg-sky-50 text-sky-700',
            'ready_for_meetup' => 'border-violet-200 bg-violet-50 text-violet-700',
            'completed' => 'border-[#C6EAE4] bg-[#E8F8F6] text-[#087F83]',
            'cancelled' => 'border-red-200 bg-red-50 text-red-700',
        ];

        $statusDots = [
            'pending' => 'bg-amber-500',
            'confirmed' => 'bg-sky-500',
            'ready_for_meetup' => 'bg-violet-500',
            'completed' => 'bg-[#08BDB5]',
            'cancelled' => 'bg-red-500',
        ];

        $statusLabels = [
            'pending' => 'Menunggu Konfirmasi',
            'confirmed' => 'Pesanan Dikonfirmasi',
            'ready_for_meetup' => 'Siap untuk Meetup',
            'completed' => 'Pesanan Selesai',
            'cancelled' => 'Pesanan Dibatalkan',
        ];

        $paymentStatusStyles = [
            'pending' => 'border-amber-200 bg-amber-50 text-amber-700',
            'paid' => 'border-[#C6EAE4] bg-[#E8F8F6] text-[#087F83]',
            'cancelled' => 'border-red-200 bg-red-50 text-red-700',
        ];

        $paymentStatusDots = [
            'pending' => 'bg-amber-500',
            'paid' => 'bg-[#08BDB5]',
            'cancelled' => 'bg-red-500',
        ];

        $paymentStatusLabels = [
            'pending' => 'Belum Dibayar',
            'paid' => 'Sudah Dibayar',
            'cancelled' => 'Dibatalkan',
        ];

        $totalOrders = method_exists($orders, 'total') ? $orders->total() : $orders->count();

        $pageItems = method_exists($orders, 'getCollection')
            ? $orders->getCollection()
            : collect($orders);

        $statusCounts = [
            'pending' => $pageItems->where('status', 'pending')->count(),
            'confirmed' => $pageItems->where('status', 'confirmed')->count(),
            'ready_for_meetup' => $pageItems->where('status', 'ready_for_meetup')->count(),
            'completed' => $pageItems->where('status', 'completed')->count(),
            'cancelled' => $pageItems->where('status', 'cancelled')->count(),
        ];

        $filterOptions = [
            ['key' => 'all', 'label' => 'Semua', 'count' => null],
            ['key' => 'pending', 'label' => 'Menunggu', 'count' => $statusCounts['pending']],
            ['key' => 'confirmed', 'label' => 'Dikonfirmasi', 'count' => $statusCounts['confirmed']],
            ['key' => 'ready_for_meetup', 'label' => 'Siap Meetup', 'count' => $statusCounts['ready_for_meetup']],
            ['key' => 'completed', 'label' => 'Selesai', 'count' => $statusCounts['completed']],
            ['key' => 'cancelled', 'label' => 'Dibatalkan', 'count' => $statusCounts['cancelled']],
        ];
    @endphp

    <div class="min-w-0 w-full space-y-6">

        {{-- HEADER --}}
        <div class="relative overflow-hidden rounded-3xl border border-[#E7ECEC] bg-white px-6 py-6 sm:px-8 sm:py-7">

            {{-- Dekorasi latar halus --}}
            <div class="pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full bg-[#08BDB5]/10 blur-3xl">
            </div>
            <div class="pointer-events-none absolute -bottom-20 right-1/4 h-40 w-40 rounded-full bg-[#087F83]/[0.06] blur-3xl">
            </div>
            <div class="pointer-events-none absolute inset-y-0 right-0 hidden w-56 opacity-[0.35] sm:block"
                style="background-image: radial-gradient(circle at 1px 1px, #08BDB5 1px, transparent 0); background-size: 20px 20px; -webkit-mask-image: linear-gradient(to left, rgba(0,0,0,0.9), transparent); mask-image: linear-gradient(to left, rgba(0,0,0,0.9), transparent);">
            </div>

            <div class="relative z-10 flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
                <div class="min-w-0">
                    <div
                        class="mb-2.5 inline-flex items-center gap-2 rounded-full border border-[#C6EAE4] bg-[#E8F8F6] px-3 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-[#087F83]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#08BDB5]"></span>
                        Aktivitas Belanja
                    </div>

                    <h1 class="font-heading text-2xl font-extrabold tracking-tight text-[#182B30] sm:text-3xl">
                        Pesanan Saya<span class="text-[#08BDB5]">.</span>
                    </h1>

                    <span class="mt-1.5 block max-w-xl text-sm leading-relaxed text-[#6B7D82]">
                        Pantau status, jadwal pertemuan, dan riwayat pesanan kamu di Gradexia.
                    </span>
                </div>

                {{-- Ringkasan Angka --}}
                <div class="flex shrink-0 flex-wrap items-center gap-3">
                    @if ($statusCounts['ready_for_meetup'] > 0)
                        <div
                            class="inline-flex items-center gap-2 rounded-2xl border border-violet-200 bg-violet-50/90 px-4 py-3">
                            <span class="h-2 w-2 rounded-full bg-violet-500"></span>
                            <div>
                                <span class="block text-[10px] font-bold uppercase tracking-[0.12em] text-violet-700/80">
                                    Siap Meetup
                                </span>
                                <span class="block font-heading text-lg font-extrabold leading-tight text-violet-800">
                                    {{ $statusCounts['ready_for_meetup'] }}
                                </span>
                            </div>
                        </div>
                    @endif

                    <div class="rounded-2xl border border-[#E7ECEC] bg-[#F8FAFA] px-5 py-3">
                        <span class="block text-[10px] font-bold uppercase tracking-[0.12em] text-[#89999C]">
                            Total Pesanan
                        </span>
                        <span class="mt-0.5 block font-heading text-2xl font-extrabold leading-none text-[#182B30]">
                            {{ number_format($totalOrders) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div
                class="flex items-center gap-3 rounded-2xl border border-[#C6EAE4] bg-[#E8F8F6] px-4 py-3.5 text-sm font-medium text-[#087F83]">
                <div
                    class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#08BDB5]/15 text-[#087F83]">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 6 9 17l-5-5" />
                    </svg>
                </div>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div
                class="flex items-center gap-3 rounded-2xl border border-red-200 bg-red-50/90 px-4 py-3.5 text-sm font-medium text-red-700">
                <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" x2="12" y1="8" y2="12" />
                        <line x1="12" x2="12.01" y1="16" y2="16" />
                    </svg>
                </div>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{-- PESANAN KOSONG --}}
        @if ($orders->isEmpty())
            <div
                class="flex flex-col items-center justify-center rounded-3xl border border-[#E7ECEC] bg-white px-6 py-16 text-center sm:py-20">

                <div
                    class="mb-5 flex h-20 w-20 items-center justify-center rounded-3xl border border-[#C6EAE4] bg-[#E8F8F6] text-[#087F83]">
                    <svg class="h-9 w-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="8" cy="21" r="1" />
                        <circle cx="19" cy="21" r="1" />
                        <path
                            d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                    </svg>
                </div>

                <h2 class="font-heading text-xl font-extrabold tracking-tight text-[#182B30] sm:text-2xl">
                    Belum Ada Pesanan<span class="text-[#08BDB5]">.</span>
                </h2>

                <span class="mt-2 block max-w-sm text-sm leading-relaxed text-[#6B7D82]">
                    Pesanan yang kamu buat akan muncul di sini. Yuk, temukan produk atau jasa yang kamu butuhkan.
                </span>

                <a href="{{ route('marketplace.index') }}"
                    class="mt-7 inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#08BDB5] to-[#087F83] px-7 py-3 text-sm font-bold text-white shadow-lg shadow-[#08BDB5]/25 transition-all hover:-translate-y-0.5 hover:from-[#087F83] hover:to-[#044B4E] hover:shadow-[#087F83]/30">
                    <span>Jelajahi Marketplace</span>
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14" />
                        <path d="m12 5 7 7-7 7" />
                    </svg>
                </a>

            </div>
        @else

            {{-- TOOLBAR PENCARIAN & FILTER (Client-Side pada Halaman Aktif) --}}
            <div
                class="flex flex-col gap-3 rounded-3xl border border-[#E7ECEC] bg-white p-4 sm:px-5 lg:flex-row lg:items-center lg:justify-between">

                {{-- Search Input --}}
                <div
                    class="group relative flex flex-1 items-center rounded-full border border-[#E2EAEA] bg-[#F8FAFA] px-4 py-2 transition-all focus-within:border-[#08BDB5] focus-within:bg-white focus-within:ring-4 focus-within:ring-[#08BDB5]/15 lg:max-w-sm">
                    <svg class="h-4 w-4 shrink-0 text-[#89999C] transition-colors group-focus-within:text-[#087F83]"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>

                    <input id="order-search-input" type="text"
                        placeholder="Cari nomor, toko, atau produk..."
                        class="ml-2.5 w-full bg-transparent text-xs font-medium text-[#182B30] placeholder:font-normal placeholder:text-[#9AA8AB] outline-none sm:text-sm">

                    <button id="order-search-clear" type="button" aria-label="Hapus pencarian"
                        class="ml-2 hidden h-5 w-5 shrink-0 cursor-pointer items-center justify-center rounded-full text-[#89999C] transition hover:bg-[#E7ECEC] hover:text-[#182B30]">
                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Status Filter Pills --}}
                <div class="flex flex-wrap items-center gap-1.5" role="tablist" aria-label="Filter status pesanan">
                    @foreach ($filterOptions as $opt)
                        @php $isAll = $opt['key'] === 'all'; @endphp
                        <button type="button" data-order-filter="{{ $opt['key'] }}"
                            aria-pressed="{{ $isAll ? 'true' : 'false' }}"
                            class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border px-3 py-1.5 text-xs transition {{ $isAll ? 'border-[#C6EAE4] bg-[#E8F8F6] font-bold text-[#087F83]' : 'border-transparent bg-[#F4F7F7] font-semibold text-[#6B7D82] hover:bg-[#EBF0F0] hover:text-[#182B30]' }}">
                            <span>{{ $opt['label'] }}</span>
                            @if ($opt['count'] !== null && $opt['count'] > 0)
                                <span
                                    class="inline-flex min-w-[18px] items-center justify-center rounded-full px-1.5 py-0.5 text-[10px] font-bold leading-none {{ $opt['key'] === 'ready_for_meetup' ? 'bg-violet-500 text-white' : 'bg-white text-[#52666A]' }}">
                                    {{ $opt['count'] }}
                                </span>
                            @endif
                        </button>
                    @endforeach
                </div>

            </div>

            {{-- DAFTAR PESANAN --}}
            <div class="space-y-4">

                @foreach ($orders as $order)
                    @php
                        $status = $order->status;
                        $paymentStatus = $order->payment?->status;
                        $statusLabel = $statusLabels[$status] ?? ucfirst(str_replace('_', ' ', $status));
                        $paymentLabel = $paymentStatusLabels[$paymentStatus] ?? 'Informasi pembayaran tidak tersedia';
                        $storeName = $order->store?->store_name ?? 'Toko tidak tersedia';
                        $itemCount = $order->items->sum('quantity');
                        $isReadyMeetup = $status === 'ready_for_meetup';

                        $productNamesJoined = $order->items->pluck('product_name')->filter()->implode(' ');
                        $searchIndex = mb_strtolower(
                            trim($order->order_number . ' ' . $storeName . ' ' . $productNamesJoined . ' ' . ($order->meetup_location ?? ''))
                        );
                    @endphp

                    <article data-order-card data-status="{{ $status }}" data-search="{{ $searchIndex }}"
                        class="relative overflow-hidden rounded-3xl border bg-white transition-all hover:shadow-lg hover:shadow-[#087F83]/[0.05] {{ $isReadyMeetup ? 'border-violet-200/90 hover:border-violet-300' : 'border-[#E7ECEC] hover:border-[#C6EAE4]' }}">

                        {{-- Garis indikator kiri saat pesanan siap meetup --}}
                        @if ($isReadyMeetup)
                            <span
                                class="pointer-events-none absolute inset-y-6 left-0 z-10 w-1 rounded-r-full bg-violet-400"></span>
                        @endif

                        {{-- BAGIAN ATAS --}}
                        <div
                            class="flex flex-col justify-between gap-3 border-b border-[#F0F4F4] bg-[#FCFDFD] px-5 py-4 sm:flex-row sm:items-center sm:px-6">

                            <div class="flex min-w-0 items-center gap-3.5">
                                <div
                                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-[#C6EAE4] bg-white text-[#087F83]">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z" />
                                        <path d="M8 7h8" />
                                        <path d="M8 11h8" />
                                        <path d="M8 15h5" />
                                    </svg>
                                </div>

                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span
                                            class="break-all font-mono text-sm font-extrabold text-[#182B30] sm:text-base">
                                            {{ $order->order_number }}
                                        </span>

                                        <button type="button" data-copy-order="{{ $order->order_number }}"
                                            title="Salin nomor pesanan"
                                            aria-label="Salin nomor pesanan {{ $order->order_number }}"
                                            class="inline-flex h-6 w-6 shrink-0 cursor-pointer items-center justify-center rounded-lg border border-[#E2EAEA] bg-white text-[#89999C] transition hover:border-[#08BDB5] hover:text-[#087F83]">
                                            <svg data-icon-copy class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <rect width="14" height="14" x="8" y="8" rx="2" ry="2" />
                                                <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2" />
                                            </svg>
                                            <svg data-icon-check class="hidden h-3.5 w-3.5 text-[#087F83]"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M20 6 9 17l-5-5" />
                                            </svg>
                                        </button>
                                    </div>

                                    <div class="mt-0.5 flex items-center gap-1.5 text-xs font-medium text-[#89999C]">
                                        <svg class="h-3.5 w-3.5 shrink-0 text-[#9AA8AB]" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="10" />
                                            <polyline points="12 6 12 12 16 14" />
                                        </svg>
                                        <span>{{ $order->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}</span>
                                    </div>
                                </div>
                            </div>

                            <span
                                class="inline-flex w-fit shrink-0 items-center gap-1.5 rounded-full border px-3 py-1.5 text-xs font-bold {{ $statusStyles[$status] ?? 'border-[#E2EAEA] bg-[#F4F7F7] text-[#52666A]' }}">
                                <span
                                    class="h-1.5 w-1.5 rounded-full {{ $statusDots[$status] ?? 'bg-[#9AA8AB]' }}"></span>
                                {{ $statusLabel }}
                            </span>

                        </div>

                        {{-- ISI PESANAN: 2 Kolom di Desktop --}}
                        <div class="grid grid-cols-1 gap-5 p-5 sm:p-6 lg:grid-cols-12">

                            {{-- Kolom Kiri: Toko & Produk --}}
                            <div class="min-w-0 space-y-5 lg:col-span-7">

                                {{-- Informasi Toko --}}
                                <div>
                                    <span
                                        class="block text-[10px] font-bold uppercase tracking-[0.14em] text-[#89999C]">
                                        Toko
                                    </span>

                                    <div class="mt-2.5 flex items-center gap-3">
                                        <div
                                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-[#C6EAE4] bg-[#E8F8F6] text-[#087F83]">
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7" />
                                                <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8" />
                                                <path d="M2 7h20" />
                                            </svg>
                                        </div>

                                        <div class="min-w-0">
                                            <span class="block truncate text-sm font-bold text-[#182B30]">
                                                {{ $storeName }}
                                            </span>
                                            <span class="block text-xs font-medium text-[#89999C]">
                                                Penjual Gradexia
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                {{-- Daftar Produk --}}
                                <div class="border-t border-[#F0F4F4] pt-4">
                                    <div class="mb-3 flex items-center justify-between gap-2">
                                        <span
                                            class="block text-[10px] font-bold uppercase tracking-[0.14em] text-[#89999C]">
                                            Produk Dipesan
                                        </span>
                                        <span
                                            class="inline-flex items-center rounded-full border border-[#E2EAEA] bg-[#F8FAFA] px-2.5 py-0.5 text-[11px] font-bold text-[#52666A]">
                                            {{ $itemCount }} unit
                                        </span>
                                    </div>

                                    <div class="space-y-3">
                                        @forelse ($order->items->take(2) as $item)
                                            <div class="flex items-center gap-3">

                                                {{-- Gambar Produk --}}
                                                <div
                                                    class="h-14 w-14 shrink-0 overflow-hidden rounded-xl border border-[#E7ECEC] bg-[#F4F7F7]">
                                                    @if ($item->product_image)
                                                        <img src="{{ \Illuminate\Support\Facades\Storage::url($item->product_image) }}"
                                                            alt="{{ $item->product_name }}"
                                                            class="h-full w-full object-cover" loading="lazy"
                                                            onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">
                                                        <div
                                                            class="hidden h-full w-full items-center justify-center text-[#9AA8AB]">
                                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                                                stroke="currentColor" stroke-width="1.6"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <rect width="18" height="18" x="3" y="3" rx="2"
                                                                    ry="2" />
                                                                <circle cx="9" cy="9" r="2" />
                                                                <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                                            </svg>
                                                        </div>
                                                    @else
                                                        <div
                                                            class="flex h-full w-full items-center justify-center text-[#9AA8AB]">
                                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                                                stroke="currentColor" stroke-width="1.6"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <rect width="18" height="18" x="3" y="3" rx="2"
                                                                    ry="2" />
                                                                <circle cx="9" cy="9" r="2" />
                                                                <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                                            </svg>
                                                        </div>
                                                    @endif
                                                </div>

                                                {{-- Detail Produk --}}
                                                <div class="min-w-0 flex-1">
                                                    <span class="block truncate text-sm font-bold text-[#182B30]">
                                                        {{ $item->product_name }}
                                                    </span>
                                                    <span class="mt-0.5 block text-xs font-medium text-[#89999C]">
                                                        {{ $item->quantity }} unit
                                                    </span>
                                                </div>

                                                {{-- Subtotal --}}
                                                <span
                                                    class="shrink-0 whitespace-nowrap text-sm font-extrabold text-[#182B30]">
                                                    Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                                                </span>

                                            </div>
                                        @empty
                                            <span class="block text-sm text-[#89999C]">
                                                Tidak ada rincian produk.
                                            </span>
                                        @endforelse
                                    </div>

                                    @if ($order->items->count() > 2)
                                        <span
                                            class="mt-3 inline-flex items-center gap-1 rounded-full border border-[#C6EAE4] bg-[#E8F8F6] px-2.5 py-1 text-[11px] font-bold text-[#087F83]">
                                            + {{ $order->items->count() - 2 }} produk lainnya
                                        </span>
                                    @endif
                                </div>

                            </div>

                            {{-- Kolom Kanan: Informasi Meetup --}}
                            <div class="min-w-0 lg:col-span-5">
                                <div class="h-full rounded-2xl border border-[#E7ECEC] bg-[#F8FAFA] p-4 sm:p-5">

                                    <div class="mb-4 flex items-center gap-2 border-b border-[#E7ECEC] pb-3">
                                        <div
                                            class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg border border-[#C6EAE4] bg-white text-[#087F83]">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                                <circle cx="12" cy="10" r="3" />
                                            </svg>
                                        </div>

                                        <span
                                            class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#52666A]">
                                            Informasi Pertemuan
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2 lg:grid-cols-1">
                                        <div>
                                            <span
                                                class="block text-[10px] font-bold uppercase tracking-[0.1em] text-[#89999C]">
                                                Lokasi Pertemuan
                                            </span>
                                            <span class="mt-0.5 block text-sm font-semibold leading-snug text-[#182B30]">
                                                {{ $order->meetup_location ?: 'Belum ditentukan' }}
                                            </span>
                                        </div>

                                        <div>
                                            <span
                                                class="block text-[10px] font-bold uppercase tracking-[0.1em] text-[#89999C]">
                                                Jadwal Pertemuan
                                            </span>
                                            <span class="mt-0.5 block text-sm font-semibold leading-snug text-[#182B30]">
                                                {{ $order->meetup_at?->translatedFormat('d F Y, H:i') ?? 'Belum ditentukan' }}
                                            </span>
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>

                        {{-- BAGIAN BAWAH --}}
                        <div
                            class="flex flex-col gap-4 border-t border-[#F0F4F4] bg-[#FCFDFD] px-5 py-4 sm:px-6 lg:flex-row lg:items-center lg:justify-between">

                            <div class="flex flex-wrap items-center justify-between gap-x-8 gap-y-3 lg:justify-start">
                                {{-- Pembayaran --}}
                                <div>
                                    <span
                                        class="block text-[10px] font-bold uppercase tracking-[0.12em] text-[#89999C]">
                                        Pembayaran
                                    </span>

                                    <div class="mt-1.5 flex flex-wrap items-center gap-2">
                                        <span class="text-sm font-extrabold text-[#182B30]">
                                            COD
                                        </span>

                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-[11px] font-bold {{ $paymentStatusStyles[$paymentStatus] ?? 'border-[#E2EAEA] bg-[#F4F7F7] text-[#52666A]' }}">
                                            <span
                                                class="h-1.5 w-1.5 rounded-full {{ $paymentStatusDots[$paymentStatus] ?? 'bg-[#9AA8AB]' }}"></span>
                                            {{ $paymentLabel }}
                                        </span>
                                    </div>
                                </div>

                                {{-- Total --}}
                                <div class="text-right lg:border-l lg:border-[#E7ECEC] lg:pl-8 lg:text-left">
                                    <span
                                        class="block text-[10px] font-bold uppercase tracking-[0.12em] text-[#89999C]">
                                        Total Pesanan &bull; {{ $itemCount }} unit
                                    </span>

                                    <span
                                        class="mt-0.5 block font-heading text-xl font-extrabold tracking-tight text-[#087F83]">
                                        Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>

                            {{-- Tombol Detail --}}
                            <a href="{{ route('account.orders.show', $order) }}"
                                class="inline-flex w-full shrink-0 items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#08BDB5] to-[#087F83] px-6 py-2.5 text-sm font-bold text-white shadow-md shadow-[#08BDB5]/25 transition-all hover:-translate-y-0.5 hover:from-[#087F83] hover:to-[#044B4E] hover:shadow-[#087F83]/30 lg:w-fit">
                                <span>Detail Pesanan</span>
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M5 12h14" />
                                    <path d="m12 5 7 7-7 7" />
                                </svg>
                            </a>

                        </div>

                    </article>
                @endforeach

            </div>

            {{-- Empty State Hasil Filter --}}
            <div id="order-filter-empty"
                class="hidden flex-col items-center justify-center rounded-3xl border border-[#E7ECEC] bg-white px-6 py-14 text-center">
                <div
                    class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl border border-[#C6EAE4] bg-[#E8F8F6] text-[#087F83]">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                </div>
                <span class="block font-heading text-base font-extrabold text-[#182B30]">
                    Tidak Ada Pesanan yang Cocok
                </span>
                <span class="mt-1 block max-w-xs text-xs leading-relaxed text-[#6B7D82]">
                    Coba ubah kata kunci atau filter status untuk melihat pesanan lainnya di halaman ini.
                </span>
                <button id="order-filter-reset" type="button"
                    class="mt-4 inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-[#C6EAE4] bg-[#E8F8F6] px-4 py-2 text-xs font-bold text-[#087F83] transition hover:border-[#08BDB5]">
                    Reset Filter
                </button>
            </div>

            {{-- PAGINATION --}}
            @if ($orders->hasPages())
                <div class="rounded-2xl border border-[#E7ECEC] bg-white px-5 py-4">
                    {{ $orders->links() }}
                </div>
            @endif

        @endif

    </div>

    {{-- Filter, Pencarian & Salin Nomor Pesanan Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Salin nomor pesanan
            document.querySelectorAll('[data-copy-order]').forEach(function(btn) {
                btn.addEventListener('click', async function() {
                    const value = btn.dataset.copyOrder || '';
                    if (!value) return;

                    let copied = false;

                    if (navigator.clipboard && window.isSecureContext) {
                        try {
                            await navigator.clipboard.writeText(value);
                            copied = true;
                        } catch (_) {}
                    }

                    if (!copied) {
                        const textarea = document.createElement('textarea');
                        textarea.value = value;
                        textarea.setAttribute('readonly', '');
                        textarea.style.position = 'fixed';
                        textarea.style.opacity = '0';
                        document.body.appendChild(textarea);
                        textarea.select();
                        try {
                            copied = document.execCommand('copy');
                        } catch (_) {}
                        document.body.removeChild(textarea);
                    }

                    if (!copied) return;

                    const copyIcon = btn.querySelector('[data-icon-copy]');
                    const checkIcon = btn.querySelector('[data-icon-check]');
                    copyIcon?.classList.add('hidden');
                    checkIcon?.classList.remove('hidden');
                    btn.classList.add('border-[#08BDB5]', 'bg-[#E8F8F6]');

                    setTimeout(function() {
                        copyIcon?.classList.remove('hidden');
                        checkIcon?.classList.add('hidden');
                        btn.classList.remove('border-[#08BDB5]', 'bg-[#E8F8F6]');
                    }, 1500);
                });
            });

            // Filter & pencarian cepat di halaman aktif
            const cards = Array.from(document.querySelectorAll('[data-order-card]'));
            if (!cards.length) return;

            const searchInput = document.getElementById('order-search-input');
            const clearBtn = document.getElementById('order-search-clear');
            const filterBtns = Array.from(document.querySelectorAll('[data-order-filter]'));
            const emptyState = document.getElementById('order-filter-empty');
            const resetBtn = document.getElementById('order-filter-reset');

            const activeClasses = ['border-[#C6EAE4]', 'bg-[#E8F8F6]', 'font-bold', 'text-[#087F83]'];
            const inactiveClasses = [
                'border-transparent', 'bg-[#F4F7F7]', 'font-semibold', 'text-[#6B7D82]',
                'hover:bg-[#EBF0F0]', 'hover:text-[#182B30]'
            ];

            let activeFilter = 'all';

            function applyFilter() {
                const query = (searchInput?.value || '').trim().toLowerCase();
                let visibleCount = 0;

                if (clearBtn) {
                    clearBtn.classList.toggle('hidden', query.length === 0);
                    clearBtn.classList.toggle('flex', query.length > 0);
                }

                cards.forEach(function(card) {
                    const status = card.dataset.status || '';
                    const haystack = card.dataset.search || '';

                    const matchFilter = activeFilter === 'all' || status === activeFilter;
                    const matchQuery = query === '' || haystack.includes(query);
                    const isVisible = matchFilter && matchQuery;

                    card.classList.toggle('hidden', !isVisible);
                    if (isVisible) visibleCount++;
                });

                if (emptyState) {
                    emptyState.classList.toggle('hidden', visibleCount > 0);
                    emptyState.classList.toggle('flex', visibleCount === 0);
                }
            }

            function setFilter(nextFilter) {
                activeFilter = nextFilter;

                filterBtns.forEach(function(btn) {
                    const isActive = btn.dataset.orderFilter === nextFilter;
                    btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
                    if (isActive) {
                        btn.classList.remove(...inactiveClasses);
                        btn.classList.add(...activeClasses);
                    } else {
                        btn.classList.remove(...activeClasses);
                        btn.classList.add(...inactiveClasses);
                    }
                });

                applyFilter();
            }

            filterBtns.forEach(function(btn) {
                btn.addEventListener('click', function() {
                    setFilter(btn.dataset.orderFilter || 'all');
                });
            });

            searchInput?.addEventListener('input', applyFilter);

            clearBtn?.addEventListener('click', function() {
                if (searchInput) {
                    searchInput.value = '';
                    searchInput.focus();
                }
                applyFilter();
            });

            resetBtn?.addEventListener('click', function() {
                if (searchInput) searchInput.value = '';
                setFilter('all');
            });
        });
    </script>
@endsection