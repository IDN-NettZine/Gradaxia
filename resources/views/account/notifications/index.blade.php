@extends('layouts.student')

@section('title', 'Notifikasi')

@section('content')

    {{-- Page Header --}}
    <div class="mb-8">
        <p class="mb-2 text-sm font-semibold text-deep-teal">
            Pusat Informasi
        </p>

        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <h1 class="text-2xl font-bold text-text-main sm:text-3xl">
                    Notifikasi
                </h1>

                <p class="mt-2 text-sm text-text-muted">
                    Pantau informasi dan perkembangan aktivitas akun Gradexia kamu.
                </p>
            </div>

            @if (auth()->user()->unreadNotifications()->exists())
                <form action="{{ route('account.notifications.read-all') }}" method="POST">
                    @csrf

                    <button type="submit"
                        class="rounded-xl border border-border px-4 py-2.5 text-sm font-semibold text-deep-teal transition hover:bg-soft-mint">
                        Tandai semua dibaca
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- Notification List --}}
    <div class="overflow-hidden rounded-2xl border border-border bg-white">

        @forelse ($notifications as $notification)

            @php
                $data = $notification->data;

                $status = $data['status'] ?? 'info';
                $type = $data['type'] ?? 'general';

                $isApproved = $status === 'approved';
                $isRejected = $status === 'rejected';
                $isUnread = !$notification->read_at;

                // Warna ikon berdasarkan status dan jenis notifikasi
                if ($isApproved) {
                    $iconClass = 'bg-emerald-100 text-emerald-700';
                } elseif ($isRejected) {
                    $iconClass = 'bg-red-100 text-red-600';
                } elseif ($type === 'new_order') {
                    $iconClass = 'bg-amber-100 text-amber-700';
                } elseif ($type === 'order_status') {
                    $iconClass = 'bg-teal-100 text-deep-teal';
                } elseif ($type === 'product_moderation') {
                    $iconClass = 'bg-blue-100 text-blue-700';
                } else {
                    $iconClass = 'bg-soft-mint text-deep-teal';
                }
            @endphp

            <div class="flex flex-col gap-4 border-b border-border p-5 transition last:border-b-0 sm:flex-row sm:items-start sm:p-6
                                                {{ $isUnread ? 'bg-soft-mint/40' : 'bg-white' }}">

                {{-- Notification Icon --}}
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $iconClass }}">

                    @if ($isApproved)

                        {{-- Approved Icon --}}
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m5 12 4 4L19 6" />
                        </svg>

                    @elseif ($isRejected)

                        {{-- Rejected Icon --}}
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 9v4" />
                            <path d="M12 17h.01" />
                            <circle cx="12" cy="12" r="10" />
                        </svg>

                    @elseif ($type === 'new_order')

                        {{-- New Order Icon --}}
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                            <path d="M3 6h18" />
                            <path d="M16 10a4 4 0 0 1-8 0" />
                        </svg>

                    @elseif ($type === 'order_status')

                        {{-- Order Status Icon --}}
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 11l3 3L22 4" />
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                        </svg>

                    @elseif ($type === 'product_moderation')

                        {{-- Product Moderation Icon --}}
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m3 7 9-4 9 4-9 4-9-4Z" />
                            <path d="M3 7v10l9 4 9-4V7" />
                            <path d="M12 11v10" />
                        </svg>

                    @else

                        {{-- General Notification Icon --}}
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 8v4l3 2" />
                            <circle cx="12" cy="12" r="10" />
                        </svg>

                    @endif

                </div>

                {{-- Notification Content --}}
                <div class="min-w-0 flex-1">

                    <div class="flex flex-wrap items-center gap-2">

                        <h2 class="font-bold text-text-main">
                            {{ $data['title'] ?? 'Notifikasi Gradexia' }}
                        </h2>

                        @if ($isUnread)
                            <span
                                class="rounded-full bg-teal-100 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-deep-teal">
                                Baru
                            </span>
                        @endif

                        {{-- Notification Category --}}
                        @if ($type === 'product_moderation')

                            <span
                                class="rounded-full bg-blue-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-blue-700">
                                Produk
                            </span>

                        @elseif ($type === 'student_verification')

                            <span
                                class="rounded-full bg-purple-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-purple-700">
                                Verifikasi
                            </span>

                        @elseif ($type === 'new_order')

                            <span
                                class="rounded-full bg-amber-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-amber-700">
                                Pesanan Baru
                            </span>

                        @elseif ($type === 'order_status')

                            <span
                                class="rounded-full bg-teal-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-teal-700">
                                Status Pesanan
                            </span>

                        @endif

                    </div>

                    {{-- Message --}}
                    <p class="mt-2 text-sm leading-relaxed text-text-muted">
                        {{ $data['message'] ?? 'Ada informasi baru untuk akun kamu.' }}
                    </p>

                    {{-- Rejection Reason --}}
                    @if (!empty($data['rejection_reason']))
                        <div class="mt-3 rounded-xl border border-red-100 bg-red-50 p-4">
                            <p class="text-xs font-bold uppercase tracking-wide text-red-600">
                                Alasan Penolakan
                            </p>

                            <p class="mt-1 text-sm leading-relaxed text-red-800">
                                {{ $data['rejection_reason'] }}
                            </p>
                        </div>
                    @endif

                    {{-- Date --}}
                    <p class="mt-3 text-xs text-text-muted">
                        {{ $notification->created_at->translatedFormat('d F Y, H:i') }}
                    </p>

                </div>

                {{-- Action --}}
                <div class="shrink-0">
                    <form action="{{ route('account.notifications.read', $notification->id) }}" method="POST">
                        @csrf

                        <button type="submit" class="text-sm font-semibold text-deep-teal transition hover:text-primary">
                            {{ $isUnread ? 'Lihat detail →' : 'Buka →' }}
                        </button>
                    </form>
                </div>

            </div>

        @empty

            {{-- Empty State --}}
            <div class="px-6 py-16 text-center">

                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-soft-mint text-deep-teal">
                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
                        <path d="M10 21h4" />
                    </svg>
                </div>

                <h2 class="mt-5 text-lg font-bold text-text-main">
                    Belum Ada Notifikasi
                </h2>

                <p class="mx-auto mt-2 max-w-sm text-sm leading-relaxed text-text-muted">
                    Semua informasi terbaru tentang aktivitas akun kamu akan muncul di sini.
                </p>

                <a href="{{ route('account.dashboard') }}"
                    class="mt-6 inline-flex items-center justify-center rounded-xl bg-primary px-5 py-3 text-sm font-semibold text-white transition hover:bg-deep-teal">
                    Kembali ke Dashboard
                </a>

            </div>

        @endforelse

    </div>

    {{-- Pagination --}}
    @if ($notifications->hasPages())
        <div class="mt-6">
            {{ $notifications->links() }}
        </div>
    @endif

@endsection