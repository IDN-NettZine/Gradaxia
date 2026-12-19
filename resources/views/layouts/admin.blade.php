<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Center') - Gradexia</title>
    <link rel="icon" type="image/png" href="{{ asset('img/Logo_aja.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

@php
    $admin = auth()->user();
    $adminName = $admin?->name ?? 'Administrator';
    $adminInitial = strtoupper(mb_substr($adminName, 0, 1));

    $isDashboard = request()->routeIs('admin.dashboard');
    $isVerification = request()->routeIs('admin.verifications.*');
    $isProducts = request()->routeIs('admin.products.*');
    $isReports = request()->routeIs('admin.reports.*');

    $pageTitle = trim($__env->yieldContent('title'));
    $defaultHeading = match (true) {
        $isDashboard => 'Dashboard',
        $isVerification => 'Verifikasi Mahasiswa',
        $isProducts => 'Moderasi Produk',
        $isReports => 'Moderasi Laporan',
        default => $pageTitle !== '' ? $pageTitle : 'Admin Center',
    };
@endphp

<body class="min-h-screen bg-[#F4F7F7] font-sans text-[#182B30] antialiased">

    {{-- MOBILE SIDEBAR BACKDROP --}}
    <div id="admin-sidebar-backdrop"
        class="fixed inset-0 z-40 hidden bg-[#182B30]/40 backdrop-blur-[2px] transition-opacity lg:hidden"></div>

    <div class="flex min-h-screen">

        {{-- SIDEBAR --}}
        <aside id="admin-sidebar"
            class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col border-r border-[#E7ECEC] bg-white transition-transform duration-200 ease-out lg:sticky lg:top-4 lg:m-4 lg:mr-0 lg:h-[calc(100vh-2rem)] lg:shrink-0 lg:translate-x-0 lg:self-start lg:rounded-3xl lg:border">

            {{-- BRAND --}}
            <div class="flex items-start justify-between gap-2 border-b border-[#F0F4F4] px-6 pb-5 pt-6">
                <div class="flex flex-col items-start gap-2">
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center">
                        <img src="{{ asset('img/logo.png') }}" alt="Gradexia Logo" class="h-8 w-auto object-contain">
                    </a>
                    <span class="pl-0.5 text-[10px] font-semibold uppercase tracking-[0.2em] text-[#89999C]">
                        Admin Center
                    </span>
                </div>

                <button type="button" id="admin-sidebar-close" aria-label="Tutup menu"
                    class="flex h-8 w-8 shrink-0 cursor-pointer items-center justify-center rounded-full border border-[#E7ECEC] text-[#6B7D82] transition hover:bg-[#F8FAFA] hover:text-[#182B30] lg:hidden">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </button>
            </div>

            {{-- NAVIGATION --}}
            <div class="flex-1 overflow-y-auto py-5">

                {{-- MENU UTAMA --}}
                <div class="mb-2 px-6 text-[10px] font-bold uppercase tracking-[0.16em] text-[#A3B0B3]">
                    Menu Utama
                </div>

                <nav class="space-y-1">
                    <a href="{{ route('admin.dashboard') }}"
                        class="group relative flex items-center gap-3 px-6 py-2.5 text-sm transition {{ $isDashboard ? 'font-bold text-[#182B30]' : 'font-medium text-[#6B7D82] hover:text-[#182B30]' }}">
                        @if ($isDashboard)
                            <span
                                class="absolute left-0 top-1/2 h-7 w-1 -translate-y-1/2 rounded-r-full bg-[#087F83]"></span>
                        @endif
                        <svg class="h-[18px] w-[18px] shrink-0 transition {{ $isDashboard ? 'text-[#087F83]' : 'text-[#89999C] group-hover:text-[#087F83]' }}"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                            stroke-linecap="round" stroke-linejoin="round">
                            <rect width="7" height="7" x="3" y="3" rx="1.5" />
                            <rect width="7" height="7" x="14" y="3" rx="1.5" />
                            <rect width="7" height="7" x="14" y="14" rx="1.5" />
                            <rect width="7" height="7" x="3" y="14" rx="1.5" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                </nav>

                {{-- MENU ADMINISTRASI --}}
                <div class="mb-2 mt-6 px-6 text-[10px] font-bold uppercase tracking-[0.16em] text-[#A3B0B3]">
                    Menu Administrasi
                </div>

                <nav class="space-y-1">

                    {{-- VERIFIKASI MAHASISWA --}}
                    <a href="{{ route('admin.verifications.index') }}"
                        class="group relative flex items-center gap-3 px-6 py-2.5 text-sm transition {{ $isVerification ? 'font-bold text-[#182B30]' : 'font-medium text-[#6B7D82] hover:text-[#182B30]' }}">
                        @if ($isVerification)
                            <span
                                class="absolute left-0 top-1/2 h-7 w-1 -translate-y-1/2 rounded-r-full bg-[#087F83]"></span>
                        @endif
                        <svg class="h-[18px] w-[18px] shrink-0 transition {{ $isVerification ? 'text-[#087F83]' : 'text-[#89999C] group-hover:text-[#087F83]' }}"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                        <span>Verifikasi Mahasiswa</span>
                    </a>

                    {{-- MODERASI PRODUK --}}
                    <a href="{{ route('admin.products.index') }}"
                        class="group relative flex items-center gap-3 px-6 py-2.5 text-sm transition {{ $isProducts ? 'font-bold text-[#182B30]' : 'font-medium text-[#6B7D82] hover:text-[#182B30]' }}">
                        @if ($isProducts)
                            <span
                                class="absolute left-0 top-1/2 h-7 w-1 -translate-y-1/2 rounded-r-full bg-[#087F83]"></span>
                        @endif
                        <svg class="h-[18px] w-[18px] shrink-0 transition {{ $isProducts ? 'text-[#087F83]' : 'text-[#89999C] group-hover:text-[#087F83]' }}"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="m7.5 4.27 9 5.15" />
                            <path
                                d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                            <path d="m3.3 7 8.7 5 8.7-5" />
                            <path d="M12 22V12" />
                        </svg>
                        <span>Moderasi Produk</span>
                    </a>

                    {{-- MODERASI LAPORAN --}}
                    <a href="{{ route('admin.reports.index') }}"
                        class="group relative flex items-center gap-3 px-6 py-2.5 text-sm transition {{ $isReports ? 'font-bold text-[#182B30]' : 'font-medium text-[#6B7D82] hover:text-[#182B30]' }}">

                        @if ($isReports)
                            <span
                                class="absolute left-0 top-1/2 h-7 w-1 -translate-y-1/2 rounded-r-full bg-[#087F83]"></span>
                        @endif

                        <svg class="h-[18px] w-[18px] shrink-0 transition {{ $isReports ? 'text-[#087F83]' : 'text-[#89999C] group-hover:text-[#087F83]' }}"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                            stroke-linecap="round" stroke-linejoin="round">

                            <path d="M12 9v4" />
                            <path d="M12 17h.01" />
                            <path
                                d="M10.3 3.9 2.5 17.4A2 2 0 0 0 4.2 20.5h15.6a2 2 0 0 0 1.7-3.1L13.7 3.9a2 2 0 0 0-3.4 0Z" />
                        </svg>

                        <span>Moderasi Laporan</span>
                    </a>

                </nav>

                {{-- AKSES CEPAT --}}
                <div class="mb-2 mt-6 px-6 text-[10px] font-bold uppercase tracking-[0.16em] text-[#A3B0B3]">
                    Lainnya
                </div>

                <nav class="space-y-1">
                    <a href="{{ route('marketplace.index') }}"
                        class="group relative flex items-center justify-between gap-2 px-6 py-2.5 text-sm font-medium text-[#6B7D82] transition hover:text-[#182B30]">
                        <span class="flex items-center gap-3">
                            <svg class="h-[18px] w-[18px] shrink-0 text-[#89999C] transition group-hover:text-[#087F83]"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7" />
                                <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8" />
                                <path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4" />
                                <path d="M2 7h20" />
                                <path
                                    d="M22 7v3a2 2 0 0 1-2 2a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 16 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 12 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 8 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 4 12a2 2 0 0 1-2-2V7" />
                            </svg>
                            <span>Lihat Marketplace</span>
                        </span>
                        <svg class="h-3.5 w-3.5 shrink-0 text-[#B4C0C2] transition group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-[#087F83]"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M7 17 17 7" />
                            <path d="M7 7h10v10" />
                        </svg>
                    </a>
                </nav>

            </div>

            {{-- SIDEBAR BOTTOM --}}
            <div class="space-y-3 border-t border-[#F0F4F4] p-4">

                <div class="flex items-center gap-3 rounded-2xl bg-[#F8FAFA] p-3">
                    <div
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-[#08BDB5] to-[#087F83] text-sm font-bold leading-none text-white">
                        {{ $adminInitial }}
                    </div>

                    <div class="flex min-w-0 flex-col justify-center gap-0.5">
                        <span class="block truncate text-sm font-bold leading-tight text-[#182B30]">
                            {{ $adminName }}
                        </span>
                        <span class="block text-[11px] font-medium leading-tight text-[#89999C]">
                            Administrator
                        </span>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit"
                        class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-full border border-[#E7ECEC] bg-white px-4 py-2.5 text-xs font-semibold text-[#6B7D82] transition hover:border-[#F5C6C6] hover:bg-[#FDECEC] hover:text-[#D44D4D]">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <polyline points="16 17 21 12 16 7" />
                            <line x1="21" x2="9" y1="12" y2="12" />
                        </svg>
                        <span>Keluar dari akun</span>
                    </button>
                </form>

            </div>

        </aside>

        {{-- MAIN COLUMN --}}
        <div class="flex min-w-0 flex-1 flex-col p-4 sm:p-5 lg:p-6">

            {{-- TOP HEADER BAR --}}
            <header
                class="mb-6 flex items-center justify-between gap-4 rounded-3xl border border-[#E7ECEC] bg-white px-4 py-3.5 sm:px-6">

                <div class="flex min-w-0 items-center gap-3">
                    <button type="button" id="admin-sidebar-open" aria-label="Buka menu"
                        class="flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-full border border-[#E7ECEC] bg-[#F8FAFA] text-[#52666A] transition hover:bg-white hover:text-[#087F83] lg:hidden">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <line x1="4" x2="20" y1="6" y2="6" />
                            <line x1="4" x2="20" y1="12" y2="12" />
                            <line x1="4" x2="20" y1="18" y2="18" />
                        </svg>
                    </button>

                    <div class="flex min-w-0 flex-col justify-center gap-0.5">
                        <span class="block text-[11px] font-medium leading-tight text-[#89999C]">
                            Gradexia <span class="mx-1 text-[#CBD5D6]">/</span> Admin Center
                        </span>
                        <h2 class="truncate text-base font-bold leading-tight text-[#182B30]">
                            @yield('page-heading', $defaultHeading)
                        </h2>
                    </div>
                </div>

                <div class="flex shrink-0 items-center gap-2.5 sm:gap-3">
                    <div
                        class="hidden items-center gap-2 rounded-full border border-[#E7ECEC] bg-[#F8FAFA] px-4 py-2 text-xs font-medium text-[#52666A] sm:inline-flex">
                        <svg class="h-3.5 w-3.5 shrink-0 text-[#087F83]" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <polyline points="12 6 12 12 16 14" />
                        </svg>
                        <span>{{ now()->translatedFormat('d F Y') }}</span>
                    </div>

                    <div class="flex items-center gap-2.5 rounded-full border border-[#E7ECEC] bg-white p-1 md:pr-4">
                        <div
                            class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#E8F8F6] text-xs font-bold leading-none text-[#087F83]">
                            {{ $adminInitial }}
                        </div>

                        <div class="hidden min-w-0 flex-col justify-center gap-0.5 text-left md:flex">
                            <span class="block max-w-[140px] truncate text-xs font-bold leading-tight text-[#182B30]">
                                {{ $adminName }}
                            </span>
                            <span class="block text-[10px] font-medium leading-tight text-[#89999C]">
                                Administrator
                            </span>
                        </div>
                    </div>
                </div>

            </header>

            {{-- CONTENT --}}
            <main class="min-w-0 flex-1">
                <div class="mx-auto w-full max-w-7xl">
                    @yield('content')
                </div>
            </main>

            {{-- FOOTER --}}
            <footer
                class="mt-8 flex flex-col items-center justify-between gap-2 border-t border-[#E7ECEC] pt-5 text-xs text-[#89999C] sm:flex-row">
                <span>&copy; {{ date('Y') }} Gradexia. All rights reserved.</span>
                <span class="font-medium text-[#6B7D82]">Admin Center</span>
            </footer>

        </div>

    </div>

    <script>
        (() => {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('admin-sidebar-backdrop');
            const openBtn = document.getElementById('admin-sidebar-open');
            const closeBtn = document.getElementById('admin-sidebar-close');

            if (!sidebar || !backdrop) return;

            const toggleSidebar = (open) => {
                sidebar.classList.toggle('-translate-x-full', !open);
                backdrop.classList.toggle('hidden', !open);
            };

            openBtn?.addEventListener('click', () => toggleSidebar(true));
            closeBtn?.addEventListener('click', () => toggleSidebar(false));
            backdrop.addEventListener('click', () => toggleSidebar(false));

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') toggleSidebar(false);
            });
        })();
    </script>

</body>

</html>