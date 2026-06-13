@extends('layouts.app')

@section('title', 'Tambah Artikel')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="fw-semibold mb-0">Tambah Artikel</h6>
    <a href="{{ route('artikel.index') }}" class="btn btn-sm btn-light">Kembali</a>
</div>

<div class="page-card p-4">
    <form action="{{ route('artikel.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('artikel.form')
        <button type="submit" class="btn btn-success">Simpan</button>
    </form>
</div>
@endsection
