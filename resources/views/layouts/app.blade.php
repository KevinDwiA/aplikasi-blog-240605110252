<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'CMS Blog')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/app-blog.css') }}" rel="stylesheet">
</head>
<body>
    <header class="cms-header">
        <div class="logo-box">
            <i class="fa-regular fa-window-maximize"></i>
        </div>
        <div class="header-text">
            <span class="judul-header">Sistem Manajemen Blog (CMS)</span>
            <span class="subtitle-header">Blog Keren</span>
        </div>
    </header>

    <div class="cms-shell d-flex">
        <aside class="sidebar">
            <div class="sidebar-label">Menu Utama</div>
            <a href="{{ route('penulis.index') }}" class="nav-item {{ request()->routeIs('penulis.*') ? 'active' : '' }}">
                <i class="fa-regular fa-user"></i>
                <span>Kelola Penulis</span>
            </a>
            <a href="{{ route('artikel.index') }}" class="nav-item {{ request()->routeIs('artikel.*') ? 'active' : '' }}">
                <i class="fa-regular fa-file-lines"></i>
                <span>Kelola Artikel</span>
            </a>
            <a href="{{ route('kategori.index') }}" class="nav-item {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                <i class="fa-regular fa-folder"></i>
                <span>Kelola Kategori</span>
            </a>

            <form action="{{ route('logout') }}" method="POST" class="mt-4">
                @csrf
                <button type="submit" class="btn btn-outline-secondary btn-sm w-100">Keluar</button>
            </form>
        </aside>

        <main class="content-area">
            @if(session('sukses'))
                <div class="alert alert-success">{{ session('sukses') }}</div>
            @endif
            @if(session('gagal'))
                <div class="alert alert-danger">{{ session('gagal') }}</div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
