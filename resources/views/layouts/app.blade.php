<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Katalog Buku') — Kolofon</title>

    <script src="{{ asset('js/app.js') }}" defer></script>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('dist/css/lightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/editorial.css') }}" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
    <div id="app" class="d-flex flex-column flex-grow-1">
        <nav class="navbar navbar-expand-lg navbar-light ed-navbar">
            <div class="container">
                <a class="navbar-brand ed-brand" href="{{ url('/') }}">
                    <span>Kolofon</span>
                    <span class="ed-brand-sub d-none d-sm-inline">Katalog Buku</span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Buka navigasi">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto">
                        @auth
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                                    Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('buku') || request()->is('buku/search*') || request()->is('buku/*/edit') ? 'active' : '' }}" href="{{ route('buku.index') }}">
                                    Daftar Buku
                                </a>
                            </li>
                        @endauth
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('list-buku*') || request()->is('detail-buku*') ? 'active' : '' }}" href="{{ route('buku.list') }}">
                                Katalog
                            </a>
                        </li>
                        @auth
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('gallery*') ? 'active' : '' }}" href="{{ route('gallery.index') }}">
                                    Gallery
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('buku.create') ? 'active' : '' }}" href="{{ route('buku.create') }}">
                                    Tambah Buku
                                </a>
                            </li>
                            @if (auth()->user()->level === 'admin')
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->is('users*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                                        Manajemen User
                                    </a>
                                </li>
                            @endif
                        @endauth
                    </ul>

                    <ul class="navbar-nav ms-auto align-items-md-center">
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Login</a>
                                </li>
                            @endif
                        @else
                            @if (auth()->user()->level === 'admin')
                                @php
                                    $unreadNotifications = auth()->user()->unreadNotifications;
                                    $unreadCount = $unreadNotifications->count();
                                @endphp
                                <li class="nav-item dropdown me-2">
                                    <a id="notifDropdown" class="nav-link dropdown-toggle d-flex align-items-center gap-1" href="#"
                                       role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <span>Notifikasi</span>
                                        <span class="badge rounded-pill {{ $unreadCount > 0 ? 'bg-danger' : 'bg-secondary' }}" id="navbar-notif-badge">{{ $unreadCount }}</span>
                                    </a>

                                    <div class="dropdown-menu dropdown-menu-end p-2 ed-notif-menu" aria-labelledby="notifDropdown">
                                        <div class="d-flex justify-content-between align-items-center px-2 py-1 border-bottom mb-2">
                                            <strong class="small">Notifikasi ({{ $unreadCount }})</strong>
                                            @if ($unreadCount > 0)
                                                <form action="{{ route('notifikasi.baca-semua') }}" method="POST" class="m-0">
                                                    @csrf
                                                    <button type="submit" class="btn btn-link btn-sm p-0 text-decoration-none">
                                                        Tandai Semua Dibaca
                                                    </button>
                                                </form>
                                            @endif
                                        </div>

                                        @forelse ($unreadNotifications->take(5) as $notification)
                                            <div class="px-2 py-1 border-bottom small">
                                                <div class="fw-semibold">{{ $notification->data['name'] ?? 'Pengguna Baru' }}</div>
                                                <div class="text-muted">{{ $notification->data['email'] ?? '' }}</div>
                                                <div class="text-secondary">{{ $notification->data['message'] ?? 'Akun baru melalui Google.' }}</div>
                                            </div>
                                        @empty
                                            <div class="px-2 py-2 text-center text-muted small">
                                                Belum ada notifikasi baru.
                                            </div>
                                        @endforelse
                                    </div>
                                </li>
                            @endif

                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#"
                                   role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    @if (Auth::user()->avatar)
                                        <img src="{{ Auth::user()->avatar }}" alt="" width="22" height="22" class="rounded-circle">
                                    @endif
                                    <span>{{ Auth::user()->name }} ({{ Auth::user()->level }})</span>
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        Logout
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4 flex-grow-1">
            <div class="container">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                @yield('content')
            </div>
        </main>

        <footer class="ed-footer">
            <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span><strong>Kolofon</strong> — Catatan koleksi, sampul, dan dokumentasi buku.</span>
                <span>Katalog Pustaka</span>
            </div>
        </footer>
    </div>

    <script src="{{ asset('dist/js/lightbox-plus-jquery.min.js') }}"></script>
</body>
</html>
