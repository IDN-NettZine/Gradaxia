@extends('layouts.student')

@section('title', 'Pesanan Berhasil')
@section('page-heading', 'Pesanan Berhasil')

@section('content')

    @php
        $orderList = collect($orders);
        $orderCount = $orderList->count();
        $grandTotal = $orderList->sum('total_amount');
    @endphp

    <style>
        @keyframes gradexia-success-pop {
            0% {
                opacity: 0;
                transform: scale(0.8);
            }

            70% {
                opacity: 1;
                transform: scale(1.05);
            }

            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        .gradexia-success-badge {
            animation: gradexia-success-pop 0.45s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
    </style>

    <div class="mx-auto max-w-3xl py-2 sm:py-4">

        <div
            class="relative overflow-hidden rounded-3xl border border-[#E7ECEC] bg-white px-6 py-8 text-center sm:px-10 sm:py-11">

            {{-- Dekorasi latar halus --}}
            <div class="pointer-events-none absolute -right-20 -top-20 h-56 w-56 rounded-full bg-[#08BDB5]/10 blur-3xl">
            </div>
            <div
                class="pointer-events-none absolute -left-20 -bottom-24 h-56 w-56 rounded-full bg-[#087F83]/[0.07] blur-3xl">
            </div>
            <div class="pointer-events-none absolute inset-x-0 top-0 h-32 opacity-[0.28]"
                style="background-image: radial-gradient(circle at 1px 1px, #08BDB5 1px, transparent 0); background-size: 20px 20px; -webkit-mask-image: linear-gradient(to bottom, rgba(0,0,0,0.85), transparent); mask-image: linear-gradient(to bottom, rgba(0,0,0,0.85), transparent);">
            </div>

            <div class="relative z-10">

                {{-- Ikon Sukses --}}
                <div
                    class="gradexia-success-badge mx-auto mb-6 flex h-20 w-20 items-center justify-center rounded-full bg-gradient-to-br from-[#08BDB5] to-[#087F83] text-white shadow-xl shadow-[#08BDB5]/25 ring-8 ring-[#E8F8F6]">
                    <svg class="h-10 w-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 6 9 17l-5-5" />
                    </svg>
                </div>

                {{-- Badge --}}
                <div
                    class="mb-3 inline-flex items-center gap-2 rounded-full border border-[#C6EAE4] bg-[#E8F8F6] px-3.5 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-[#087F83]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#08BDB5]"></span>
                    Pesanan Tercatat
                </div>

                {{-- Judul & Deskripsi --}}
                <h1 class="font-heading text-2xl font-extrabold tracking-tight text-[#182B30] sm:text-3xl">
                    Pesanan Berhasil Dibuat<span class="text-[#08BDB5]">!</span>
                </h1>

                <span class="mx-auto mt-2.5 block max-w-md text-sm leading-relaxed text-[#6B7D82]">
                    Pesanan kamu sudah tercatat. Silakan koordinasikan pertemuan dengan penjual untuk serah terima
                    pesanan.
                </span>

                {{-- Daftar Pesanan --}}
                @if ($orderCount > 0)
                    <div class="mt-8 text-left">

                        <div class="mb-3.5 flex items-center justify-between gap-2">
                            <span class="text-xs font-bold uppercase tracking-[0.14em] text-[#89999C]">
                                Rincian Pesanan
                            </span>
                            <span
                                class="inline-flex items-center rounded-full border border-[#C6EAE4] bg-[#E8F8F6] px-2.5 py-0.5 text-[11px] font-bold text-[#087F83]">
                                {{ $orderCount }} pesanan
                            </span>
                        </div>

                        <div class="space-y-3.5">
                            @foreach ($orderList as $order)
                                <div
                                    class="rounded-2xl border border-[#E7ECEC] bg-[#F8FAFA] p-4 transition hover:border-[#C6EAE4] hover:bg-white sm:p-5">

                                    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start">

                                        <div class="flex min-w-0 items-start gap-3">
                                            <div
                                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-[#C6EAE4] bg-white text-[#087F83]">
                                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                                    <path
                                                        d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z" />
                                                    <path d="M8 7h8" />
                                                    <path d="M8 11h8" />
                                                    <path d="M8 15h5" />
                                                </svg>
                                            </div>

                                            <div class="min-w-0 flex-1">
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
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path d="M20 6 9 17l-5-5" />
                                                        </svg>
                                                    </button>
                                                </div>

                                                <div class="mt-1 flex items-center gap-1.5 text-xs text-[#6B7D82]">
                                                    <svg class="h-3.5 w-3.5 shrink-0 text-[#9AA8AB]" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
                                                        stroke-linejoin="round">
                                                        <path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7" />
                                                        <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8" />
                                                        <path d="M2 7h20" />
                                                    </svg>
                                                    <span class="truncate font-medium">
                                                        {{ $order->store?->store_name ?? 'Toko tidak tersedia' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Badge Status --}}
                                        <span
                                            class="inline-flex w-fit shrink-0 items-center gap-1.5 rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-[11px] font-bold text-amber-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                            Menunggu konfirmasi
                                        </span>

                                    </div>

                                    {{-- Total per Pesanan --}}
                                    <div
                                        class="mt-4 flex items-center justify-between gap-3 border-t border-dashed border-[#DCE5E5] pt-3.5">
                                        <span class="text-xs font-semibold text-[#89999C]">
                                            Total Pesanan
                                        </span>
                                        <span class="text-base font-extrabold text-[#087F83] sm:text-lg">
                                            Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                                        </span>
                                    </div>

                                </div>
                            @endforeach
                        </div>

                        {{-- Total Keseluruhan bila lebih dari 1 pesanan --}}
                        @if ($orderCount > 1)
                            <div
                                class="mt-4 flex items-center justify-between gap-3 rounded-2xl border border-[#C6EAE4] bg-[#E8F8F6]/65 px-5 py-4">
                                <div class="min-w-0">
                                    <span class="block text-sm font-bold text-[#182B30]">
                                        Total Keseluruhan
                                    </span>
                                    <span class="block text-[11px] font-medium text-[#087F83]">
                                        Gabungan dari {{ $orderCount }} pesanan berbeda
                                    </span>
                                </div>
                                <span class="shrink-0 text-xl font-extrabold tracking-tight text-[#087F83]">
                                    Rp{{ number_format($grandTotal, 0, ',', '.') }}
                                </span>
                            </div>
                        @endif

                    </div>
                @endif

                {{-- Catatan Langkah Berikutnya --}}
                <div class="mt-6 flex items-start gap-3 rounded-2xl border border-[#E7ECEC] bg-[#F8FAFA] p-4 text-left">
                    <div
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl border border-[#C6EAE4] bg-white text-[#087F83]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" x2="12" y1="16" y2="12" />
                            <line x1="12" x2="12.01" y1="8" y2="8" />
                        </svg>
                    </div>
                    <span class="block text-xs leading-relaxed text-[#6B7D82] sm:text-sm">
                        Pembayaran dilakukan langsung saat serah terima pesanan (COD). Simpan nomor pesananmu untuk
                        memudahkan koordinasi dengan penjual.
                    </span>
                </div>

                {{-- Tombol Aksi --}}
                <div class="mt-8 flex flex-col-reverse gap-3 sm:flex-row sm:justify-center">
                    <a href="{{ route('account.dashboard') }}"
                        class="inline-flex items-center justify-center rounded-full border border-[#E2EAEA] bg-white px-6 py-3 text-sm font-semibold text-[#52666A] transition hover:border-[#08BDB5]/50 hover:bg-[#F8FAFA] hover:text-[#087F83]">
                        Ke Dashboard
                    </a>

                    <a href="{{ route('marketplace.index') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#08BDB5] to-[#087F83] px-7 py-3 text-sm font-bold text-white shadow-lg shadow-[#08BDB5]/25 transition-all hover:-translate-y-0.5 hover:from-[#087F83] hover:to-[#044B4E] hover:shadow-[#087F83]/30">
                        <span>Kembali ke Marketplace</span>
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />
                        </svg>
                    </a>
                </div>

            </div>

        </div>

    </div>

    {{-- Salin Nomor Pesanan Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const copyButtons = document.querySelectorAll('[data-copy-order]');

            copyButtons.forEach(function (btn) {
                btn.addEventListener('click', async function () {
                    const value = btn.dataset.copyOrder || '';
                    if (!value) return;

                    let copied = false;

                    if (navigator.clipboard && window.isSecureContext) {
                        try {
                            await navigator.clipboard.writeText(value);
                            copied = true;
                        } catch (_) { }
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
                        } catch (_) { }
                        document.body.removeChild(textarea);
                    }

                    if (!copied) return;

                    const copyIcon = btn.querySelector('[data-icon-copy]');
                    const checkIcon = btn.querySelector('[data-icon-check]');
                    copyIcon?.classList.add('hidden');
                    checkIcon?.classList.remove('hidden');
                    btn.classList.add('border-[#08BDB5]', 'bg-[#E8F8F6]');

                    setTimeout(function () {
                        copyIcon?.classList.remove('hidden');
                        checkIcon?.classList.add('hidden');
                        btn.classList.remove('border-[#08BDB5]', 'bg-[#E8F8F6]');
                    }, 1500);
                });
            });
        });
    </script>

@endsection