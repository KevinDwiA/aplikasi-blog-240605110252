@extends('layouts.app')

@section('title', 'Kelola Artikel')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="admin-page-title">Data Artikel</h2>
    <a href="{{ route('artikel.create') }}" class="btn btn-tambah">+ Tambah Artikel</a>
</div>

<div class="page-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="px-3 py-2">Gambar</th>
                    <th class="px-3 py-2">Judul</th>
                    <th class="px-3 py-2">Kategori</th>
                    <th class="px-3 py-2">Penulis</th>
                    <th class="px-3 py-2">Tanggal</th>
                    <th class="px-3 py-2 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($artikel as $item)
                    <tr>
                        <td class="px-3 py-2"><img src="{{ asset('uploads_artikel/' . $item->gambar) }}" alt="Gambar" class="table-img"></td>
                        <td class="px-3 py-2 fw-semibold">{{ $item->judul }}</td>
                        <td class="px-3 py-2"><span class="username-badge">{{ $item->kategori->nama_kategori ?? '-' }}</span></td>
                        <td class="px-3 py-2">{{ $item->penulis->nama_depan ?? '' }} {{ $item->penulis->nama_belakang ?? '' }}</td>
                        <td class="px-3 py-2">{{ $item->hari_tanggal }}</td>
                        <td class="px-3 py-2 text-end">
                            <a href="{{ route('artikel.edit', $item->id) }}" class="btn btn-sm btn-edit">Edit</a>
                            <form action="{{ route('artikel.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus artikel ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-hapus-tabel" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada artikel.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
