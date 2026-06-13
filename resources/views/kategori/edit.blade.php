@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="fw-semibold mb-0">Edit Kategori</h6>
    <a href="{{ route('kategori.index') }}" class="btn btn-sm btn-light">Kembali</a>
</div>

<div class="page-card p-4">
    <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('kategori.form')
        <button type="submit" class="btn btn-success">Perbarui</button>
    </form>
</div>
@endsection
