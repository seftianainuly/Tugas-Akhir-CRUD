<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Medika</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <a class="brand" href="{{ route('dashboard') }}">
                <span class="brand-mark" aria-hidden="true">+</span>
                <span class="brand-name">Manajemen<br>Data Dokter</span>
            </a>

            <p class="nav-label">Menu utama</p>
            <nav aria-label="Navigasi utama">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <span aria-hidden="true">⌂</span><span class="nav-text">Dashboard</span>
                </a>
                <a class="nav-link {{ request()->routeIs('doctors.*') ? 'active' : '' }}" href="{{ route('doctors.index') }}">
                    <span aria-hidden="true">✚</span><span class="nav-text">Data Dokter</span>
                </a>
            </nav>

            <div class="sidebar-note">
                Kelola informasi dokter dengan praktis dan teratur.
            </div>
        </aside>

        <div class="main-area">
            <header class="topbar">
                <p class="topbar-title">Aplikasi Manajemen Data Dokter</p>
                <div class="user-area">
                    <span>{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="logout-button" type="submit">Keluar</button>
                    </form>
                </div>
            </header>

            <main class="page-content">
                @if (session('status'))
                    <div class="alert" role="status">{{ session('status') }}</div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
