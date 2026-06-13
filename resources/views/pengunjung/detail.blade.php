@extends('pengunjung.layout')

@section('title', $artikel->judul . ' - Sistem Manajemen Blog')

@section('content')
<div class="breadcrumb-line">
    <a href="{{ route('pengunjung.beranda') }}">Beranda</a>
    <span>/</span>
    <a href="{{ route('pengunjung.kategori', $artikel->id_kategori) }}">{{ $artikel->kategori->nama_kategori ?? 'Kategori' }}</a>
    <span>/</span>
    <strong>{{ $artikel->judul }}</strong>
</div>

<div class="public-grid">
    <div class="article-list">
        <article class="detail-card">
            <img src="{{ asset('uploads_artikel/' . $artikel->gambar) }}" alt="{{ $artikel->judul }}" class="detail-image">
            <span class="category-pill">{{ $artikel->kategori->nama_kategori ?? 'Tanpa Kategori' }}</span>
            <h1>{{ $artikel->judul }}</h1>
            <div class="author-row">
                <span class="author-avatar">{{ strtoupper(substr($artikel->penulis->nama_depan ?? 'A', 0, 1)) }}</span>
                <span>{{ $artikel->penulis->nama_depan ?? '' }} {{ $artikel->penulis->nama_belakang ?? '' }}</span>
                <span class="dot-separator">•</span>
                <span>{{ preg_replace('/^([^|]+).*$/', '$1', $artikel->hari_tanggal) }}</span>
            </div>
            <div class="article-content">{!! nl2br(e($artikel->isi)) !!}</div>
        </article>
    </div>

    <div>
        <aside class="sidebar-widget sticky-lg-top">
            <h2>Artikel Terkait</h2>
            @forelse($artikelTerkait as $item)
                <a href="{{ route('pengunjung.detail', $item->id) }}" class="related-link">
                    <img src="{{ asset('uploads_artikel/' . $item->gambar) }}" alt="{{ $item->judul }}">
                    <span>
                        <span class="related-title">{{ $item->judul }}</span>
                        <span class="related-date">{{ preg_replace('/^([^|]+).*$/', '$1', $item->hari_tanggal) }}</span>
                    </span>
                </a>
            @empty
                <p class="text-muted small mb-0">Belum ada artikel lain dalam kategori yang sama.</p>
            @endforelse
            <a href="{{ route('pengunjung.beranda') }}" class="read-more-btn w-100 text-center mt-4">Kembali ke Beranda</a>
        </aside>
    </div>
</div>
@endsection
