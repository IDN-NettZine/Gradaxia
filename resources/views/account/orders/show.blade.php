@extends('layouts.student')

@section('title', 'Detail Pesanan')
@section('page-heading', 'Detail Pesanan')

@section('content')
    @php
        $user = auth()->user();

        $isBuyer = (int) $order->buyer_id === (int) $user->id;
        $isSeller = $user->store && (int) $order->store_id === (int) $user->store->id;
        $canReview = $isBuyer && $order->status === 'completed';

        $statusLabels = [
            'pending' => 'Menunggu Konfirmasi',
            'confirmed' => 'Pesanan Dikonfirmasi',
            'ready_for_meetup' => 'Siap untuk Meetup',
            'completed' => 'Pesanan Selesai',
            'cancelled' => 'Pesanan Dibatalkan',
        ];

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

        $paymentStatusLabels = [
            'pending' => 'Belum Dibayar',
            'paid' => 'Sudah Dibayar',
            'cancelled' => 'Dibatalkan',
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

        $nextStatuses = [
            'pending' => [
                'value' => 'confirmed',
                'label' => 'Konfirmasi Pesanan',
                'description' => 'Konfirmasi bahwa pesanan dapat diproses.',
            ],
            'confirmed' => [
                'value' => 'ready_for_meetup',
                'label' => 'Tandai Siap Meetup',
                'description' => 'Pesanan sudah siap diserahkan kepada pembeli.',
            ],
            'ready_for_meetup' => [
                'value' => 'completed',
                'label' => 'Selesaikan Pesanan',
                'description' => 'Konfirmasi bahwa barang atau layanan telah diserahkan dan pembayaran diterima.',
            ],
        ];

        $nextStatus = $nextStatuses[$order->status] ?? null;

        $paymentStatus = $order->payment?->status;
        $paymentLabel = $paymentStatusLabels[$paymentStatus] ?? 'Tidak tersedia';
        $paymentStyle = $paymentStatusStyles[$paymentStatus] ?? 'border-[#E2EAEA] bg-[#F4F7F7] text-[#52666A]';
        $paymentDot = $paymentStatusDots[$paymentStatus] ?? 'bg-[#9AA8AB]';

        $statusLabel = $statusLabels[$order->status] ?? ucfirst(str_replace('_', ' ', $order->status));

        $canCancel = in_array($order->status, ['pending', 'confirmed', 'ready_for_meetup'], true)
            && ($isBuyer || $isSeller);

        $statusSteps = [
            'pending' => 'Pesanan dibuat',
            'confirmed' => 'Pesanan dikonfirmasi',
            'ready_for_meetup' => 'Siap untuk meetup',
            'completed' => 'Pesanan selesai',
        ];

        $statusOrder = ['pending', 'confirmed', 'ready_for_meetup', 'completed'];
        $currentStep = array_search($order->status, $statusOrder, true);
        $progressPercent = $currentStep !== false
            ? ($currentStep / (count($statusOrder) - 1)) * 100
            : 0;

        $totalQuantity = $order->items->sum('quantity');
        $storeName = $order->store?->store_name ?? 'Toko tidak tersedia';
        $buyerName = $order->buyer?->name ?? 'Pembeli tidak tersedia';
        $buyerInitial = strtoupper(mb_substr($order->buyer?->name ?? 'P', 0, 1));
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

            <div class="relative z-10">

                {{-- Tombol Kembali --}}
                <a href="{{ $isSeller ? route('account.orders.incoming') : route('account.orders.index') }}"
                    class="inline-flex items-center gap-2 rounded-full border border-[#E7ECEC] bg-[#F8FAFA] px-4 py-1.5 text-xs font-semibold text-[#52666A] transition hover:border-[#08BDB5]/50 hover:bg-[#E8F8F6] hover:text-[#087F83]">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="m12 19-7-7 7-7" />
                        <path d="M19 12H5" />
                    </svg>
                    <span>Kembali ke daftar pesanan</span>
                </a>

                <div class="mt-5 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div class="min-w-0">
                        <div
                            class="mb-2.5 inline-flex items-center gap-2 rounded-full border border-[#C6EAE4] bg-[#E8F8F6] px-3 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-[#087F83]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#08BDB5]"></span>
                            Detail Pesanan
                        </div>

                        <div class="flex flex-wrap items-center gap-2.5">
                            <h1
                                class="break-all font-mono text-xl font-extrabold tracking-tight text-[#182B30] sm:text-2xl">
                                {{ $order->order_number }}
                            </h1>

                            <button type="button" data-copy-order="{{ $order->order_number }}"
                                title="Salin nomor pesanan"
                                aria-label="Salin nomor pesanan {{ $order->order_number }}"
                                class="inline-flex h-8 w-8 shrink-0 cursor-pointer items-center justify-center rounded-xl border border-[#E2EAEA] bg-[#F8FAFA] text-[#89999C] transition hover:border-[#08BDB5] hover:bg-[#E8F8F6] hover:text-[#087F83]">
                                <svg data-icon-copy class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <rect width="14" height="14" x="8" y="8" rx="2" ry="2" />
                                    <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2" />
                                </svg>
                                <svg data-icon-check class="hidden h-4 w-4 text-[#087F83]" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M20 6 9 17l-5-5" />
                                </svg>
                            </button>
                        </div>

                        <div class="mt-2 flex items-center gap-1.5 text-xs font-medium text-[#6B7D82]">
                            <svg class="h-3.5 w-3.5 shrink-0 text-[#9AA8AB]" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10" />
                                <polyline points="12 6 12 12 16 14" />
                            </svg>
                            <span>Dibuat {{ $order->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}</span>
                        </div>
                    </div>

                    <span
                        class="inline-flex w-fit shrink-0 items-center gap-2 rounded-full border px-4 py-2 text-xs font-bold sm:text-sm {{ $statusStyles[$order->status] ?? 'border-[#E2EAEA] bg-[#F4F7F7] text-[#52666A]' }}">
                        <span
                            class="h-2 w-2 rounded-full {{ $statusDots[$order->status] ?? 'bg-[#9AA8AB]' }}"></span>
                        {{ $statusLabel }}
                    </span>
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

        @if ($errors->any())
            <div
                class="flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50/90 px-4 py-3.5 text-sm text-red-700">
                <div
                    class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" x2="12" y1="8" y2="12" />
                        <line x1="12" x2="12.01" y1="16" y2="16" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <span class="block font-bold text-red-800">Terjadi kesalahan input</span>
                    <ul class="mt-1 list-inside list-disc space-y-1 text-xs leading-relaxed sm:text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- PROGRES PESANAN --}}
        @if ($order->status !== 'cancelled')
            <div class="rounded-3xl border border-[#E7ECEC] bg-white p-5 sm:p-6">

                <div class="flex items-center justify-between gap-2">
                    <h2 class="font-heading text-base font-extrabold tracking-tight text-[#182B30]">
                        Progres Pesanan<span class="text-[#08BDB5]">.</span>
                    </h2>
                    @if ($currentStep !== false)
                        <span
                            class="inline-flex items-center rounded-full border border-[#C6EAE4] bg-[#E8F8F6] px-2.5 py-0.5 text-[11px] font-bold text-[#087F83]">
                            Tahap {{ $currentStep + 1 }}/{{ count($statusOrder) }}
                        </span>
                    @endif
                </div>

                <div class="relative mt-6">
                    {{-- Garis Track Background --}}
                    <div class="pointer-events-none absolute left-[12.5%] right-[12.5%] top-[18px] h-1 rounded-full bg-[#EBF0F0] sm:top-[20px]">
                        <div class="h-full rounded-full bg-gradient-to-r from-[#08BDB5] to-[#087F83] transition-all duration-500"
                            style="width: {{ $progressPercent }}%;">
                        </div>
                    </div>

                    <div class="relative z-10 grid grid-cols-4 gap-1 sm:gap-2">
                        @foreach ($statusSteps as $step => $label)
                            @php
                                $stepIndex = array_search($step, $statusOrder, true);
                                $isCompleted = $currentStep !== false && $stepIndex <= $currentStep;
                                $isCurrent = $currentStep !== false && $stepIndex === $currentStep;
                            @endphp

                            <div class="flex flex-col items-center text-center">
                                <div
                                    class="flex h-9 w-9 items-center justify-center rounded-full text-xs font-extrabold transition sm:h-10 sm:w-10 {{ $isCompleted ? 'bg-gradient-to-br from-[#08BDB5] to-[#087F83] text-white shadow-md shadow-[#08BDB5]/25' : 'border border-[#DCE5E5] bg-[#F8FAFA] text-[#9AA8AB]' }} {{ $isCurrent ? 'ring-4 ring-[#E8F8F6]' : '' }}">
                                    @if ($isCompleted)
                                        <svg class="h-4 w-4 sm:h-5 sm:w-5" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2.6" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M20 6 9 17l-5-5" />
                                        </svg>
                                    @else
                                        <span>{{ $stepIndex + 1 }}</span>
                                    @endif
                                </div>

                                <span
                                    class="mt-2.5 block px-1 text-[11px] leading-snug sm:text-xs {{ $isCurrent ? 'font-extrabold text-[#182B30]' : ($isCompleted ? 'font-bold text-[#087F83]' : 'font-medium text-[#9AA8AB]') }}">
                                    {{ $label }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        @else
            <div
                class="flex items-start gap-3.5 rounded-3xl border border-red-200 bg-red-50/90 p-5 sm:p-6">
                <div
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-red-200 bg-white text-red-600">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <path d="m15 9-6 6" />
                        <path d="m9 9 6 6" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <h2 class="font-heading text-base font-extrabold text-red-800">
                        Pesanan Telah Dibatalkan
                    </h2>
                    <span class="mt-1 block text-sm leading-relaxed text-red-700">
                        Transaksi ini tidak dapat dilanjutkan. Lihat rincian pembatalan di bawah untuk informasi
                        selengkapnya.
                    </span>
                </div>
            </div>
        @endif

        <div class="grid gap-6 lg:grid-cols-3">

            {{-- KONTEN UTAMA --}}
            <div class="min-w-0 space-y-6 lg:col-span-2">

                {{-- PRODUK PESANAN --}}
                <div class="overflow-hidden rounded-3xl border border-[#E7ECEC] bg-white">

                    <div
                        class="flex items-center justify-between gap-3 border-b border-[#F0F4F4] bg-[#FCFDFD] px-5 py-4 sm:px-6">
                        <h2 class="font-heading text-base font-extrabold tracking-tight text-[#182B30]">
                            Produk Pesanan<span class="text-[#08BDB5]">.</span>
                        </h2>

                        <span
                            class="inline-flex items-center rounded-full border border-[#C6EAE4] bg-[#E8F8F6] px-2.5 py-0.5 text-[11px] font-bold text-[#087F83]">
                            {{ $totalQuantity }} unit
                        </span>
                    </div>

                    <div class="divide-y divide-[#F0F4F4] px-5 sm:px-6">

                        @foreach ($order->items as $item)
                            <div class="py-5">

                                <div class="flex gap-4">

                                    {{-- Gambar Produk --}}
                                    <div
                                        class="h-20 w-20 shrink-0 overflow-hidden rounded-2xl border border-[#E7ECEC] bg-[#F4F7F7]">
                                        @if ($item->product_image)
                                            <img src="{{ \Illuminate\Support\Facades\Storage::url($item->product_image) }}"
                                                alt="{{ $item->product_name }}"
                                                class="h-full w-full object-cover" loading="lazy"
                                                onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">
                                            <div
                                                class="hidden h-full w-full items-center justify-center text-[#9AA8AB]">
                                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="1.6"
                                                    stroke-linecap="round" stroke-linejoin="round">
                                                    <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                                                    <circle cx="9" cy="9" r="2" />
                                                    <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                                </svg>
                                            </div>
                                        @else
                                            <div
                                                class="flex h-full w-full items-center justify-center text-[#9AA8AB]">
                                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="1.6"
                                                    stroke-linecap="round" stroke-linejoin="round">
                                                    <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                                                    <circle cx="9" cy="9" r="2" />
                                                    <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Informasi Produk --}}
                                    <div class="flex min-w-0 flex-1 flex-col justify-between gap-2 sm:flex-row sm:items-start">
                                        <div class="min-w-0">
                                            <h3 class="font-heading text-sm font-extrabold leading-snug text-[#182B30] sm:text-base">
                                                {{ $item->product_name }}
                                            </h3>

                                            <div class="mt-1.5 flex flex-wrap items-center gap-2">
                                                <span
                                                    class="inline-flex items-center rounded-full border border-[#E2EAEA] bg-[#F8FAFA] px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-[0.08em] text-[#52666A]">
                                                    {{ ucfirst($item->product_type) }}
                                                </span>
                                                <span class="text-xs font-medium text-[#89999C]">
                                                    {{ $item->quantity }} unit
                                                </span>
                                            </div>
                                        </div>

                                        <span
                                            class="shrink-0 whitespace-nowrap font-heading text-base font-extrabold text-[#087F83] sm:text-right">
                                            Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                                        </span>
                                    </div>

                                </div>

                                {{-- Komponen Bundle --}}
                                @if ($item->product_type === 'bundle' && $item->bundleItems->isNotEmpty())
                                    <div
                                        class="mt-4 rounded-2xl border border-[#E7ECEC] bg-[#F8FAFA] p-4 sm:ml-24">
                                        <div class="mb-2.5 flex items-center gap-1.5">
                                            <svg class="h-3.5 w-3.5 text-[#087F83]" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path d="m7.5 4.27 9 5.15" />
                                                <path
                                                    d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                                <path d="m3.3 7 8.7 5 8.7-5" />
                                                <path d="M12 22V12" />
                                            </svg>
                                            <span
                                                class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#52666A]">
                                                Isi Bundle
                                            </span>
                                        </div>

                                        <div class="space-y-2">
                                            @foreach ($item->bundleItems as $component)
                                                <div
                                                    class="flex items-center justify-between gap-3 text-xs text-[#52666A]">
                                                    <span class="min-w-0 truncate font-medium">
                                                        {{ $component->product_name }}
                                                    </span>
                                                    <span
                                                        class="shrink-0 rounded-full border border-[#E2EAEA] bg-white px-2 py-0.5 text-[11px] font-bold text-[#182B30]">
                                                        {{ $component->quantity_per_bundle * $item->quantity }} unit
                                                    </span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                {{-- Ulasan Produk --}}
                                @if ($canReview)
                                    <div
                                        class="mt-4 rounded-2xl border border-[#E7ECEC] bg-[#F8FAFA] p-4 sm:ml-24">

                                        @if ($item->productReview)
                                            <div class="flex flex-wrap items-center justify-between gap-2">
                                                <span class="text-sm font-bold text-[#182B30]">
                                                    Ulasan Produk
                                                </span>

                                                <span
                                                    class="inline-flex items-center gap-1 rounded-full border border-[#C6EAE4] bg-[#E8F8F6] px-2.5 py-0.5 text-[11px] font-bold text-[#087F83]">
                                                    <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2.6"
                                                        stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M20 6 9 17l-5-5" />
                                                    </svg>
                                                    Sudah Diulas
                                                </span>
                                            </div>

                                            <div class="mt-2.5 flex items-center gap-1"
                                                aria-label="Rating {{ $item->productReview->rating }} dari 5">
                                                @for ($s = 1; $s <= 5; $s++)
                                                    <svg class="h-4 w-4 {{ $s <= $item->productReview->rating ? 'text-amber-400' : 'text-[#D7E2E2]' }}"
                                                        viewBox="0 0 20 20" fill="currentColor">
                                                        <path
                                                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.367 2.448a1 1 0 00-.364 1.118l1.287 3.957c.3.921-.755 1.688-1.54 1.118l-3.367-2.448a1 1 0 00-1.175 0l-3.367 2.448c-.784.57-1.838-.197-1.539-1.118l1.287-3.957a1 1 0 00-.364-1.118L2.073 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.957z" />
                                                    </svg>
                                                @endfor
                                                <span class="ml-1.5 text-xs font-bold text-[#52666A]">
                                                    {{ $item->productReview->rating }}/5
                                                </span>
                                            </div>

                                            @if ($item->productReview->comment)
                                                <span
                                                    class="mt-2 block text-sm leading-relaxed text-[#52666A]">
                                                    {{ $item->productReview->comment }}
                                                </span>
                                            @endif
                                        @else
                                            <span class="block text-sm font-bold text-[#182B30]">
                                                Berikan Ulasan Produk
                                            </span>

                                            <form action="{{ route('account.reviews.product', $item) }}"
                                                method="POST" class="mt-3 space-y-3" data-star-form>
                                                @csrf

                                                <div>
                                                    <label
                                                        class="mb-1.5 block text-[11px] font-bold uppercase tracking-[0.1em] text-[#89999C]">
                                                        Rating
                                                    </label>

                                                    <div class="mb-2 flex items-center gap-1" data-star-picker>
                                                        @for ($star = 1; $star <= 5; $star++)
                                                            <button type="button"
                                                                data-star-btn="{{ $star }}"
                                                                aria-label="Beri rating {{ $star }} bintang"
                                                                class="cursor-pointer rounded-md p-0.5 text-[#D7E2E2] transition hover:scale-110 focus:outline-none">
                                                                <svg class="h-6 w-6" viewBox="0 0 20 20"
                                                                    fill="currentColor">
                                                                    <path
                                                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.367 2.448a1 1 0 00-.364 1.118l1.287 3.957c.3.921-.755 1.688-1.54 1.118l-3.367-2.448a1 1 0 00-1.175 0l-3.367 2.448c-.784.57-1.838-.197-1.539-1.118l1.287-3.957a1 1 0 00-.364-1.118L2.073 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.957z" />
                                                                </svg>
                                                            </button>
                                                        @endfor
                                                    </div>

                                                    <select name="rating" required data-star-select
                                                        class="w-full rounded-xl border border-[#E2EAEA] bg-white px-3.5 py-2.5 text-sm font-medium text-[#182B30] outline-none transition focus:border-[#08BDB5] focus:ring-4 focus:ring-[#08BDB5]/15">
                                                        <option value="">Pilih rating</option>
                                                        @for ($rating = 5; $rating >= 1; $rating--)
                                                            <option value="{{ $rating }}"
                                                                {{ old('rating') == $rating ? 'selected' : '' }}>
                                                                {{ $rating }} - {{ str_repeat('★', $rating) }}
                                                            </option>
                                                        @endfor
                                                    </select>
                                                </div>

                                                <div>
                                                    <label
                                                        class="mb-1.5 block text-[11px] font-bold uppercase tracking-[0.1em] text-[#89999C]">
                                                        Komentar (Opsional)
                                                    </label>

                                                    <textarea name="comment" rows="2" maxlength="2000"
                                                        placeholder="Bagaimana pengalamanmu dengan produk ini?"
                                                        class="w-full resize-none rounded-xl border border-[#E2EAEA] bg-white px-3.5 py-2.5 text-sm leading-relaxed text-[#182B30] placeholder:text-[#9AA8AB] outline-none transition focus:border-[#08BDB5] focus:ring-4 focus:ring-[#08BDB5]/15">{{ old('comment') }}</textarea>
                                                </div>

                                                <button type="submit"
                                                    class="inline-flex cursor-pointer items-center gap-2 rounded-full bg-gradient-to-r from-[#08BDB5] to-[#087F83] px-5 py-2 text-xs font-bold text-white shadow-md shadow-[#08BDB5]/20 transition-all hover:-translate-y-0.5 hover:from-[#087F83] hover:to-[#044B4E]">
                                                    Kirim Ulasan
                                                </button>
                                            </form>
                                        @endif

                                    </div>
                                @endif

                            </div>
                        @endforeach

                    </div>

                </div>

                {{-- INFORMASI MEETUP --}}
                <div class="rounded-3xl border border-[#E7ECEC] bg-white p-5 sm:p-6">

                    <div class="mb-5 flex items-center gap-2.5">
                        <div
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-[#C6EAE4] bg-[#E8F8F6] text-[#087F83]">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                        </div>

                        <h2 class="font-heading text-base font-extrabold tracking-tight text-[#182B30]">
                            Informasi Meetup<span class="text-[#08BDB5]">.</span>
                        </h2>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl border border-[#E7ECEC] bg-[#F8FAFA] p-4">
                            <span
                                class="block text-[10px] font-bold uppercase tracking-[0.12em] text-[#89999C]">
                                Lokasi Pertemuan
                            </span>
                            <span class="mt-1 block text-sm font-bold leading-snug text-[#182B30]">
                                {{ $order->meetup_location ?: 'Belum ditentukan' }}
                            </span>
                        </div>

                        <div class="rounded-2xl border border-[#E7ECEC] bg-[#F8FAFA] p-4">
                            <span
                                class="block text-[10px] font-bold uppercase tracking-[0.12em] text-[#89999C]">
                                Jadwal Pertemuan
                            </span>
                            <span class="mt-1 block text-sm font-bold leading-snug text-[#182B30]">
                                {{ $order->meetup_at?->translatedFormat('d F Y, H:i') ?? '-' }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-4 rounded-2xl border border-[#E7ECEC] bg-[#F8FAFA] p-4">
                        <span
                            class="block text-[10px] font-bold uppercase tracking-[0.12em] text-[#89999C]">
                            Catatan Tambahan
                        </span>
                        <span
                            class="mt-1 block whitespace-pre-line text-sm leading-relaxed {{ $order->meetup_notes ? 'text-[#52666A]' : 'italic text-[#9AA8AB]' }}">
                            {{ $order->meetup_notes ?: 'Tidak ada catatan.' }}
                        </span>
                    </div>

                </div>

                {{-- INFORMASI PEMBATALAN --}}
                @if ($order->status === 'cancelled')
                    <div class="rounded-3xl border border-red-200 bg-red-50/75 p-5 sm:p-6">

                        <div class="mb-4 flex items-center gap-2.5">
                            <div
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-red-200 bg-white text-red-600">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <line x1="12" x2="12" y1="8" y2="12" />
                                    <line x1="12" x2="12.01" y1="16" y2="16" />
                                </svg>
                            </div>

                            <h2 class="font-heading text-base font-extrabold text-red-800">
                                Informasi Pembatalan
                            </h2>
                        </div>

                        <div class="space-y-4">
                            <div class="rounded-2xl border border-red-200/80 bg-white/75 p-4">
                                <span
                                    class="block text-[10px] font-bold uppercase tracking-[0.12em] text-red-600">
                                    Alasan Pembatalan
                                </span>
                                <span
                                    class="mt-1 block whitespace-pre-line text-sm leading-relaxed text-red-900">
                                    {{ $order->cancellation_reason ?: 'Tidak ada alasan yang dicantumkan.' }}
                                </span>
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div class="rounded-2xl border border-red-200/80 bg-white/75 p-4">
                                    <span
                                        class="block text-[10px] font-bold uppercase tracking-[0.12em] text-red-600">
                                        Waktu Pembatalan
                                    </span>
                                    <span class="mt-1 block text-sm font-bold text-red-900">
                                        {{ $order->cancelled_at?->translatedFormat('d F Y, H:i') ?? '-' }}
                                    </span>
                                </div>

                                <div class="rounded-2xl border border-red-200/80 bg-white/75 p-4">
                                    <span
                                        class="block text-[10px] font-bold uppercase tracking-[0.12em] text-red-600">
                                        Dibatalkan Oleh
                                    </span>
                                    <span class="mt-1 block text-sm font-bold text-red-900">
                                        {{ $order->cancelledBy?->name ?? 'Tidak diketahui' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                    </div>
                @endif

            </div>

            {{-- SIDEBAR --}}
            <div class="min-w-0 space-y-6">

                {{-- RINGKASAN PEMBAYARAN --}}
                <div class="rounded-3xl border border-[#E7ECEC] bg-white p-5 sm:p-6">

                    <h2 class="font-heading text-base font-extrabold tracking-tight text-[#182B30]">
                        Ringkasan Pembayaran<span class="text-[#08BDB5]">.</span>
                    </h2>

                    <div class="mt-4 space-y-3 text-sm">

                        <div class="flex items-center justify-between gap-3 text-[#6B7D82]">
                            <span>Subtotal</span>
                            <span class="font-semibold text-[#182B30]">
                                Rp{{ number_format($order->subtotal, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between gap-3 text-[#6B7D82]">
                            <span>Metode Pembayaran</span>
                            <span
                                class="inline-flex items-center rounded-full border border-[#E2EAEA] bg-[#F8FAFA] px-2.5 py-0.5 text-xs font-extrabold text-[#182B30]">
                                COD
                            </span>
                        </div>

                        <div class="border-t border-dashed border-[#DCE5E5] pt-3.5">
                            <div class="flex items-baseline justify-between gap-3">
                                <span class="font-bold text-[#182B30]">Total</span>
                                <span class="font-heading text-xl font-extrabold tracking-tight text-[#087F83]">
                                    Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <div class="pt-1">
                            <span
                                class="block text-[10px] font-bold uppercase tracking-[0.12em] text-[#89999C]">
                                Status Pembayaran
                            </span>

                            <span
                                class="mt-2 inline-flex items-center gap-1.5 rounded-full border px-3 py-1.5 text-xs font-bold {{ $paymentStyle }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $paymentDot }}"></span>
                                {{ $paymentLabel }}
                            </span>
                        </div>

                    </div>

                    <div
                        class="mt-5 flex items-start gap-2.5 rounded-2xl border border-[#C6EAE4] bg-[#E8F8F6]/70 p-3.5">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#087F83]" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" x2="12" y1="16" y2="12" />
                            <line x1="12" x2="12.01" y1="8" y2="8" />
                        </svg>
                        <span class="block text-xs leading-relaxed text-[#087F83]">
                            Pembayaran dilakukan secara langsung kepada penjual ketika serah terima pesanan.
                        </span>
                    </div>

                </div>

                {{-- INFORMASI PIHAK TERKAIT --}}
                <div class="rounded-3xl border border-[#E7ECEC] bg-white p-5 sm:p-6">

                    <h2 class="font-heading text-base font-extrabold tracking-tight text-[#182B30]">
                        {{ $isBuyer ? 'Informasi Penjual' : 'Informasi Pembeli' }}<span class="text-[#08BDB5]">.</span>
                    </h2>

                    <div class="mt-4 flex items-center gap-3.5">
                        @if ($isBuyer)
                            <div
                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-[#C6EAE4] bg-[#E8F8F6] text-[#087F83]">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7" />
                                    <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8" />
                                    <path d="M2 7h20" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <span class="block truncate text-sm font-extrabold text-[#182B30]">
                                    {{ $storeName }}
                                </span>
                                <span class="block text-xs font-medium text-[#89999C]">
                                    Penjual Gradexia
                                </span>
                            </div>
                        @else
                            <div
                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-[#08BDB5] to-[#087F83] font-heading text-base font-bold leading-none text-white shadow-sm shadow-[#08BDB5]/20">
                                {{ $buyerInitial }}
                            </div>
                            <div class="min-w-0">
                                <span class="block truncate text-sm font-extrabold text-[#182B30]">
                                    {{ $buyerName }}
                                </span>
                                <span class="block text-xs font-medium text-[#89999C]">
                                    Pembeli Gradexia
                                </span>
                            </div>
                        @endif
                    </div>

                </div>

                {{-- ULASAN TOKO --}}
                @if ($canReview)
                    <div class="rounded-3xl border border-[#E7ECEC] bg-white p-5 sm:p-6">

                        <h2 class="font-heading text-base font-extrabold tracking-tight text-[#182B30]">
                            Ulasan Toko<span class="text-[#08BDB5]">.</span>
                        </h2>

                        @if ($order->storeReview)
                            <div class="mt-4">
                                <span
                                    class="inline-flex items-center gap-1 rounded-full border border-[#C6EAE4] bg-[#E8F8F6] px-2.5 py-0.5 text-[11px] font-bold text-[#087F83]">
                                    <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.6" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M20 6 9 17l-5-5" />
                                    </svg>
                                    Sudah Diulas
                                </span>

                                <div class="mt-3 flex items-center gap-1"
                                    aria-label="Rating toko {{ $order->storeReview->rating }} dari 5">
                                    @for ($s = 1; $s <= 5; $s++)
                                        <svg class="h-5 w-5 {{ $s <= $order->storeReview->rating ? 'text-amber-400' : 'text-[#D7E2E2]' }}"
                                            viewBox="0 0 20 20" fill="currentColor">
                                            <path
                                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.367 2.448a1 1 0 00-.364 1.118l1.287 3.957c.3.921-.755 1.688-1.54 1.118l-3.367-2.448a1 1 0 00-1.175 0l-3.367 2.448c-.784.57-1.838-.197-1.539-1.118l1.287-3.957a1 1 0 00-.364-1.118L2.073 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.957z" />
                                        </svg>
                                    @endfor
                                    <span class="ml-1.5 text-xs font-bold text-[#52666A]">
                                        {{ $order->storeReview->rating }}/5
                                    </span>
                                </div>

                                @if ($order->storeReview->comment)
                                    <span class="mt-2 block text-sm leading-relaxed text-[#52666A]">
                                        {{ $order->storeReview->comment }}
                                    </span>
                                @endif
                            </div>
                        @else
                            <span class="mt-1.5 block text-xs leading-relaxed text-[#6B7D82]">
                                Bagaimana pengalamanmu bertransaksi dengan toko ini?
                            </span>

                            <form action="{{ route('account.reviews.store', $order) }}" method="POST"
                                class="mt-4 space-y-3" data-star-form>
                                @csrf

                                <div>
                                    <label
                                        class="mb-1.5 block text-[11px] font-bold uppercase tracking-[0.1em] text-[#89999C]">
                                        Rating Toko
                                    </label>

                                    <div class="mb-2 flex items-center gap-1" data-star-picker>
                                        @for ($star = 1; $star <= 5; $star++)
                                            <button type="button" data-star-btn="{{ $star }}"
                                                aria-label="Beri rating toko {{ $star }} bintang"
                                                class="cursor-pointer rounded-md p-0.5 text-[#D7E2E2] transition hover:scale-110 focus:outline-none">
                                                <svg class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor">
                                                    <path
                                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.367 2.448a1 1 0 00-.364 1.118l1.287 3.957c.3.921-.755 1.688-1.54 1.118l-3.367-2.448a1 1 0 00-1.175 0l-3.367 2.448c-.784.57-1.838-.197-1.539-1.118l1.287-3.957a1 1 0 00-.364-1.118L2.073 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.957z" />
                                                </svg>
                                            </button>
                                        @endfor
                                    </div>

                                    <select name="rating" required data-star-select
                                        class="w-full rounded-xl border border-[#E2EAEA] bg-[#F8FAFA] px-3.5 py-2.5 text-sm font-medium text-[#182B30] outline-none transition focus:border-[#08BDB5] focus:bg-white focus:ring-4 focus:ring-[#08BDB5]/15">
                                        <option value="">Pilih rating</option>
                                        @for ($rating = 5; $rating >= 1; $rating--)
                                            <option value="{{ $rating }}"
                                                {{ old('rating') == $rating ? 'selected' : '' }}>
                                                {{ $rating }} - {{ str_repeat('★', $rating) }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>

                                <div>
                                    <label
                                        class="mb-1.5 block text-[11px] font-bold uppercase tracking-[0.1em] text-[#89999C]">
                                        Komentar (Opsional)
                                    </label>

                                    <textarea name="comment" rows="3" maxlength="2000"
                                        placeholder="Ceritakan pengalamanmu..."
                                        class="w-full resize-none rounded-xl border border-[#E2EAEA] bg-[#F8FAFA] px-3.5 py-2.5 text-sm leading-relaxed text-[#182B30] placeholder:text-[#9AA8AB] outline-none transition focus:border-[#08BDB5] focus:bg-white focus:ring-4 focus:ring-[#08BDB5]/15">{{ old('comment') }}</textarea>
                                </div>

                                <button type="submit"
                                    class="w-full cursor-pointer rounded-full bg-gradient-to-r from-[#08BDB5] to-[#087F83] px-5 py-3 text-sm font-bold text-white shadow-md shadow-[#08BDB5]/25 transition-all hover:-translate-y-0.5 hover:from-[#087F83] hover:to-[#044B4E]">
                                    Kirim Ulasan Toko
                                </button>
                            </form>
                        @endif

                    </div>
                @endif

                {{-- TINDAKAN PENJUAL --}}
                @if ($isSeller && $nextStatus)
                    <div class="rounded-3xl border border-[#C6EAE4] bg-white p-5 shadow-sm shadow-[#087F83]/[0.05] sm:p-6">

                        <div class="flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-[#08BDB5]"></span>
                            <h2 class="font-heading text-base font-extrabold tracking-tight text-[#182B30]">
                                Tindakan Penjual
                            </h2>
                        </div>

                        <span class="mt-2 block text-xs leading-relaxed text-[#6B7D82]">
                            {{ $nextStatus['description'] }}
                        </span>

                        <form action="{{ route('account.orders.status', $order) }}" method="POST" class="mt-5">
                            @csrf
                            @method('PATCH')

                            <input type="hidden" name="status" value="{{ $nextStatus['value'] }}">

                            <button type="submit"
                                onclick="return confirm('Yakin ingin memperbarui status pesanan?')"
                                class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#08BDB5] to-[#087F83] px-5 py-3 text-sm font-bold text-white shadow-lg shadow-[#08BDB5]/25 transition-all hover:-translate-y-0.5 hover:from-[#087F83] hover:to-[#044B4E] hover:shadow-[#087F83]/30">
                                <span>{{ $nextStatus['label'] }}</span>
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M5 12h14" />
                                    <path d="m12 5 7 7-7 7" />
                                </svg>
                            </button>
                        </form>

                    </div>
                @endif

                {{-- PEMBATALAN PESANAN --}}
                @if ($canCancel)
                    <div class="rounded-3xl border border-red-200/80 bg-white p-5 sm:p-6">

                        <h2 class="font-heading text-base font-extrabold tracking-tight text-[#182B30]">
                            Batalkan Pesanan
                        </h2>

                        <span class="mt-1.5 block text-xs leading-relaxed text-[#6B7D82]">
                            Pesanan dapat dibatalkan sebelum selesai. Stok akan dikembalikan apabila pembatalan
                            berhasil.
                        </span>

                        <form action="{{ route('account.orders.cancel', $order) }}" method="POST"
                            class="mt-4 space-y-3">
                            @csrf
                            @method('PATCH')

                            <textarea name="cancellation_reason" rows="3" required minlength="5" maxlength="1000"
                                placeholder="Tuliskan alasan pembatalan..."
                                class="w-full resize-none rounded-xl border border-[#E2EAEA] bg-[#F8FAFA] px-3.5 py-3 text-sm leading-relaxed text-[#182B30] placeholder:text-[#9AA8AB] outline-none transition focus:border-red-400 focus:bg-white focus:ring-4 focus:ring-red-100">{{ old('cancellation_reason') }}</textarea>

                            <button type="submit"
                                onclick="return confirm('Yakin ingin membatalkan pesanan ini?')"
                                class="w-full cursor-pointer rounded-full border border-red-200 bg-white px-5 py-3 text-sm font-bold text-red-600 transition hover:bg-red-50">
                                Batalkan Pesanan
                            </button>
                        </form>

                    </div>
                @endif

            </div>

        </div>

    </div>

    {{-- Salin Nomor Pesanan & Rating Bintang Interaktif Script --}}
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

            // Sinkronisasi bintang interaktif dengan select rating
            document.querySelectorAll('[data-star-form]').forEach(function(form) {
                const select = form.querySelector('[data-star-select]');
                const buttons = Array.from(form.querySelectorAll('[data-star-btn]'));
                if (!select || !buttons.length) return;

                function paintStars(value) {
                    const numeric = Number(value) || 0;
                    buttons.forEach(function(btn) {
                        const star = Number(btn.dataset.starBtn);
                        const active = star <= numeric;
                        btn.classList.toggle('text-amber-400', active);
                        btn.classList.toggle('text-[#D7E2E2]', !active);
                    });
                }

                buttons.forEach(function(btn) {
                    btn.addEventListener('click', function() {
                        const value = btn.dataset.starBtn;
                        select.value = value;
                        paintStars(value);
                    });

                    btn.addEventListener('mouseenter', function() {
                        paintStars(btn.dataset.starBtn);
                    });
                });

                const picker = form.querySelector('[data-star-picker]');
                picker?.addEventListener('mouseleave', function() {
                    paintStars(select.value);
                });

                select.addEventListener('change', function() {
                    paintStars(select.value);
                });

                // Inisialisasi jika ada old('rating')
                paintStars(select.value);
            });
        });
    </script>
@endsection