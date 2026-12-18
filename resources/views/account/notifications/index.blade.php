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

            {{-- Tandai Semua Dibaca --}}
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
                $status = $notification->data['status'] ?? 'info';

                $isApproved = $status === 'approved';
                $isUnread = !$notification->read_at;
            @endphp

            <div class="flex flex-col gap-4 border-b border-border p-5 transition last:border-b-0 sm:flex-row sm:items-start sm:p-6
                                {{ $isUnread ? 'bg-soft-mint/40' : 'bg-white' }}">

                {{-- Notification Icon --}}
                <div
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl
                                    {{ $isApproved ? 'bg-emerald-100 text-emerald-700' : ($status === 'rejected' ? 'bg-red-100 text-red-600' : 'bg-soft-mint text-deep-teal') }}">

                    @if ($isApproved)
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m5 12 4 4L19 6" />
                        </svg>
                    @elseif ($status === 'rejected')
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 9v4" />
                            <path d="M12 17h.01" />
                            <circle cx="12" cy="12" r="10" />
                        </svg>
                    @else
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
                            {{ $notification->data['title'] ?? 'Notifikasi Gradexia' }}
                        </h2>

                        @if ($isUnread)
                            <span
                                class="rounded-full bg-teal-100 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-deep-teal">
                                Baru
                            </span>
                        @endif

                    </div>

                    <p class="mt-2 text-sm leading-relaxed text-text-muted">
                        {{ $notification->data['message'] ?? 'Ada informasi baru untuk akun kamu.' }}
                    </p>

                    {{-- Rejection Reason --}}
                    @if (!empty($notification->data['rejection_reason']))
                        <div class="mt-3 rounded-xl border border-red-100 bg-red-50 p-4">

                            <p class="text-xs font-bold uppercase tracking-wide text-red-600">
                                Alasan Penolakan
                            </p>

                            <p class="mt-1 text-sm leading-relaxed text-red-800">
                                {{ $notification->data['rejection_reason'] }}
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

                    @if ($isUnread)

                        <form action="{{ route('account.notifications.read', $notification->id) }}" method="POST">
                            @csrf

                            <button type="submit" class="text-sm font-semibold text-deep-teal transition hover:text-primary">
                                Lihat detail →
                            </button>
                        </form>

                    @else

                        <a href="{{ $notification->data['url'] ?? route('account.notifications.index') }}"
                            class="text-sm font-semibold text-deep-teal transition hover:text-primary">
                            Buka →
                        </a>

                    @endif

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