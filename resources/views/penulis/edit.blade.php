@extends('layouts.app')

@section('title', 'Edit Penulis')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="fw-semibold mb-0">Edit Penulis</h6>
    <a href="{{ route('penulis.index') }}" class="btn btn-sm btn-light">Kembali</a>
</div>

<div class="page-card p-4">
    <form action="{{ route('penulis.update', $penulis->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('penulis.form')
        <button type="submit" class="btn btn-success">Perbarui</button>
    </form>
</div>
@endsection
