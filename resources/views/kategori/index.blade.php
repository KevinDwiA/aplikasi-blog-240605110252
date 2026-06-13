@extends('layouts.app')

@section('title', 'Kelola Kategori')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="admin-page-title">Data Kategori</h2>
    <a href="{{ route('kategori.create') }}" class="btn btn-tambah">+ Tambah Kategori</a>
</div>

<div class="page-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="px-3 py-2">Nama Kategori</th>
                    <th class="px-3 py-2">Keterangan</th>
                    <th class="px-3 py-2 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategori as $item)
                    <tr>
                        <td class="px-3 py-2 fw-semibold">{{ $item->nama_kategori }}</td>
                        <td class="px-3 py-2">{{ $item->keterangan }}</td>
                        <td class="px-3 py-2 text-end">
                            <a href="{{ route('kategori.edit', $item->id) }}" class="btn btn-sm btn-edit">Edit</a>
                            <form action="{{ route('kategori.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-hapus-tabel" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted py-4">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
