<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Dashboard') - Gradexia</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="admin-body">

    <div class="admin-wrapper">

        {{-- SIDEBAR --}}
        <aside class="admin-sidebar">

            <div class="admin-brand">
                <a href="{{ route('admin.dashboard') }}" class="admin-logo">
                    <img src="{{asset('img/Logo.png')}}" alt="">
                </a>
                <p>ADMINISTRATION PANEL</p>
            </div>

            <div class="admin-nav-label">MENU UTAMA</div>

            <nav class="admin-nav">

                <a href="{{ route('admin.dashboard') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="admin-nav-icon">⌂</span>
                    <span>Dashboard</span>
                </a>

            </nav>

            <div class="admin-nav-label">MANAJEMEN</div>

            <nav class="admin-nav">

                <a href="{{ route('admin.verifications.index') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.verifications.*') ? 'active' : '' }}">
                    <span class="admin-nav-icon">✓</span>
                    <span>Verifikasi Mahasiswa</span>
                </a>

                <a href="#" class="admin-nav-link">
                    <span class="admin-nav-icon">♙</span>
                    <span>Pengguna</span>
                </a>

            </nav>

            <div class="admin-sidebar-bottom">

                <div class="admin-profile">
                    <div class="admin-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <div class="admin-profile-info">
                        <p>{{ auth()->user()->name }}</p>
                        <span>Administrator</span>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="admin-logout">
                        <span>↪</span>
                        Keluar dari akun
                    </button>
                </form>

            </div>

        </aside>


        {{-- MAIN CONTENT --}}
        <main class="admin-main">

            <header class="admin-header">

                <div>
                    <p class="admin-breadcrumb">
                        Gradexia <span>/</span> Administration
                    </p>

                    <h2>@yield('page-heading', 'Dashboard')</h2>
                </div>

                <div class="admin-header-right">
                    <div class="admin-date">
                        <span>◷</span>
                        {{ now()->translatedFormat('d F Y') }}
                    </div>

                    <div class="admin-header-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                </div>

            </header>

            <section class="admin-content">
                @yield('content')
            </section>

            <footer class="admin-footer">
                <p>© {{ date('Y') }} Gradexia. All rights reserved.</p>
                <p>Administration Panel</p>
            </footer>

        </main>

    </div>

</body>

</html>