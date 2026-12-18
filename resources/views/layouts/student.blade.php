<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Gradexia') - Student Marketplace</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen">

    <div class="min-h-screen">

        {{-- Navbar --}}
        <header class="sticky top-0 z-40 border-b border-border bg-white">
            <div class="flex h-16 items-center justify-between px-5 lg:px-8">

                {{-- Logo --}}
                <a href="{{ route('account.dashboard') }}" class="inline-flex items-center shrink-0">
                    <img src="{{ asset('img/logo.png') }}" alt="Gradexia Logo" class="h-8 md:h-9 w-auto object-contain">
                </a>

                {{-- Navbar Right --}}
                <div class="flex items-center gap-4">

                    {{-- Notifikasi --}}
                    <a href="{{ route('account.notifications.index') }}"
                        class="relative rounded-xl p-2 text-text-muted transition hover:bg-soft-mint hover:text-deep-teal"
                        aria-label="Notifikasi">

                        <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">

                            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
                            <path d="M10 21h4" />

                        </svg>

                        @php
                            $unreadNotificationsCount = auth()->user()->unreadNotifications()->count();
                        @endphp

                        @if ($unreadNotificationsCount > 0)
                            <span
                                class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-bold text-white">
                                {{ $unreadNotificationsCount > 99 ? '99+' : $unreadNotificationsCount }}
                            </span>
                        @endif

                    </a>

                    {{-- Nama Pengguna --}}
                    <div class="hidden text-right sm:block">
                        <p class="text-sm font-semibold text-text-main">
                            {{ auth()->user()->name }}
                        </p>

                        <p class="text-xs text-text-muted">
                            Mahasiswa
                        </p>
                    </div>

                    {{-- Avatar --}}
                    <div
                        class="flex h-10 w-10 items-center justify-center rounded-full bg-soft-mint font-bold text-deep-teal">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                </div>

            </div>
        </header>

        <div class="flex">

            {{-- Sidebar --}}
            <aside class="hidden min-h-[calc(100vh-4rem)] w-64 shrink-0 border-r border-border bg-white p-5 lg:block">

                <p class="mb-4 px-3 text-xs font-bold uppercase tracking-wider text-text-muted">
                    Menu Utama
                </p>

                <nav class="space-y-1">

                    {{-- Dashboard --}}
                    <a href="{{ route('account.dashboard') }}"
                        class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-text-muted transition hover:bg-background hover:text-deep-teal">
                        <span>▦</span>
                        Dashboard
                    </a>

                    {{-- Marketplace --}}
                    <a href="#"
                        class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-text-muted transition hover:bg-background hover:text-deep-teal">
                        <span>◈</span>
                        Marketplace
                    </a>

                    {{-- Transaksi --}}
                    <a href="#"
                        class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-text-muted transition hover:bg-background hover:text-deep-teal">
                        <span>▤</span>
                        Transaksi
                    </a>

                    {{-- Pesan --}}
                    <a href="#"
                        class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-text-muted transition hover:bg-background hover:text-deep-teal">
                        <span>✉</span>
                        Pesan
                    </a>

                </nav>

                <p class="mb-4 mt-9 px-3 text-xs font-bold uppercase tracking-wider text-text-muted">
                    Akun
                </p>

                <nav class="space-y-1">

                    {{-- Profil Saya --}}
                    <a href="{{ route('account.profile.edit') }}"
                        class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-text-muted transition hover:bg-background hover:text-deep-teal">
                        <span>◉</span>
                        Profil Saya
                    </a>

                    {{-- Verifikasi Mahasiswa --}}
                    <a href="{{ route('account.verification') }}"
                        class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-text-muted transition hover:bg-background hover:text-deep-teal">
                        <span>✓</span>
                        Verifikasi Mahasiswa
                    </a>

                    {{-- Notifikasi --}}
                    <a href="{{ route('account.notifications.index') }}"
                        class="flex items-center justify-between rounded-xl px-4 py-3 text-sm font-medium text-text-muted transition hover:bg-background hover:text-deep-teal">

                        <span class="flex items-center gap-3">
                            <span>♧</span>
                            Notifikasi
                        </span>

                        @if ($unreadNotificationsCount > 0)
                            <span class="rounded-full bg-red-100 px-2 py-0.5 text-xs font-bold text-red-600">
                                {{ $unreadNotificationsCount > 99 ? '99+' : $unreadNotificationsCount }}
                            </span>
                        @endif

                    </a>

                </nav>

                {{-- Logout --}}
                <div class="mt-10 border-t border-border pt-5">

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit"
                            class="w-full rounded-xl px-4 py-3 text-left text-sm font-semibold text-danger transition hover:bg-red-50">
                            Keluar dari akun
                        </button>
                    </form>

                </div>

            </aside>

            {{-- Main Content --}}
            <main class="min-w-0 flex-1 p-5 sm:p-8 lg:p-10">
                <div class="mx-auto w-full max-w-7xl">
                    @yield('content')
                </div>
            </main>

        </div>

    </div>

</body>

</html>