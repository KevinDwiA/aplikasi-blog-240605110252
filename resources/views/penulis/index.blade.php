@extends('layouts.app')

@section('title', 'Kelola Penulis')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="admin-page-title">Data Penulis</h2>
    <a href="{{ route('penulis.create') }}" class="btn btn-tambah">+ Tambah Penulis</a>
</div>

<div class="page-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="px-3 py-2">Foto</th>
                    <th class="px-3 py-2">Nama</th>
                    <th class="px-3 py-2">Username</th>
                    <th class="px-3 py-2">Password</th>
                    <th class="px-3 py-2 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($penulis as $item)
                    <tr>
                        <td class="px-3 py-2"><img src="{{ asset('uploads_penulis/' . $item->foto) }}" alt="Foto" class="avatar-circle"></td>
                        <td class="px-3 py-2 fw-semibold">{{ $item->nama_depan }} {{ $item->nama_belakang }}</td>
                        <td class="px-3 py-2"><span class="username-badge">{{ $item->user_name }}</span></td>
                        <td class="px-3 py-2 text-muted small">{{ \Illuminate\Support\Str::limit($item->password, 12) }}</td>
                        <td class="px-3 py-2 text-end">
                            <a href="{{ route('penulis.edit', $item->id) }}" class="btn btn-sm btn-edit">Edit</a>
                            <form action="{{ route('penulis.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus penulis ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-hapus-tabel" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada penulis.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
