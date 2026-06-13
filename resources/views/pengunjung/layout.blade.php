<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sistem Manajemen Blog')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app-blog.css') }}" rel="stylesheet">
</head>
<body>
    <header class="public-header">
        <div class="public-container">
            <div class="public-nav">
                <a href="{{ route('pengunjung.beranda') }}" class="brand-link">
                    <span class="brand-title">Blog Kami</span>
                    <span class="brand-subtitle">Artikel terbaru seputar teknologi dan pemrograman</span>
                </a>
                <nav class="top-menu">
                    <a href="{{ route('pengunjung.beranda') }}">Beranda</a>
                    <a href="{{ route('pengunjung.beranda') }}">Artikel</a>
                    <a href="{{ route('pengunjung.beranda') }}">Kategori</a>
                    <a href="{{ route('login') }}">Tentang</a>
                </nav>
            </div>
        </div>
    </header>

    <main class="main-area">
        <div class="public-container">@yield('content')</div>
    </main>

    <footer class="site-footer">
        <div class="public-container">© 2026 Blog Kami. Seluruh hak cipta dilindungi.</div>
    </footer>
</body>
</html>
