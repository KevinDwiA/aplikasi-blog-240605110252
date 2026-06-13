@extends('pengunjung.layout')

@section('title', 'Beranda - Sistem Manajemen Blog')

@section('content')
<div class="public-grid">
    <div class="article-list">
        @forelse($artikel as $item)
            <article class="article-card">
                <div class="article-image-wrap">
                    <img src="{{ asset('uploads_artikel/' . $item->gambar) }}" alt="{{ $item->judul }}" class="article-image">
                </div>
                <div class="article-body">
                    <span class="category-pill">{{ $item->kategori->nama_kategori ?? 'Tanpa Kategori' }}</span>
                    <h2>{{ $item->judul }}</h2>
                    <div class="author-row">
                        <span class="author-avatar">{{ strtoupper(substr($item->penulis->nama_depan ?? 'A', 0, 1)) }}</span>
                        <span>{{ $item->penulis->nama_depan ?? '' }} {{ $item->penulis->nama_belakang ?? '' }}</span>
                        <span class="dot-separator">•</span>
                        <span>{{ preg_replace('/^([^|]+).*$/', '$1', $item->hari_tanggal) }}</span>
                    </div>
                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($item->isi), 190) }}</p>
                    <a href="{{ route('pengunjung.detail', $item->id) }}" class="read-more-btn">Baca Selengkapnya →</a>
                </div>
            </article>
        @empty
            <div class="empty-state">
                <h2>Belum ada artikel</h2>
                <p class="mb-0 text-muted">Silakan tambahkan artikel melalui halaman CMS terlebih dahulu.</p>
            </div>
        @endforelse
    </div>

    <div>
        <aside class="sidebar-widget sticky-lg-top">
            <h2>Kategori Artikel</h2>
            <a href="{{ route('pengunjung.beranda') }}" class="category-link {{ !$kategoriAktif ? 'active' : '' }}">
                <span>Semua Artikel</span>
                <strong>{{ $kategori->sum('artikel_count') }}</strong>
            </a>
            @foreach($kategori as $item)
                <a href="{{ route('pengunjung.kategori', $item->id) }}" class="category-link {{ $kategoriAktif && $kategoriAktif->id == $item->id ? 'active' : '' }}">
                    <span>{{ $item->nama_kategori }}</span>
                    <strong>{{ $item->artikel_count }}</strong>
                </a>
            @endforeach
        </aside>
    </div>
</div>
@endsection
