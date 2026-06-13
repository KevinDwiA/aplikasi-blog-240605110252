@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="fw-semibold mb-0">Tambah Kategori</h6>
    <a href="{{ route('kategori.index') }}" class="btn btn-sm btn-light">Kembali</a>
</div>

<div class="page-card p-4">
    <form action="{{ route('kategori.store') }}" method="POST">
        @csrf
        @include('kategori.form')
        <button type="submit" class="btn btn-success">Simpan</button>
    </form>
</div>
@endsection
