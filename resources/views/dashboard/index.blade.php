@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: calc(100vh - 160px);">
    <div class="page-card p-4 p-md-5 text-center" style="max-width: 520px; width: 100%;">
        <div class="mb-3">
            <div class="mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 66px; height: 66px; border-radius: 50%; background: #e8f5e9; color: #2e7d32; font-size: 28px; font-weight: 700;">B</div>
            <h5 class="fw-semibold mb-1">Selamat datang, <span style="color:#2e7d32;">{{ $nama_lengkap }}</span></h5>
            <p class="text-muted small mb-0">Silakan pilih menu di sebelah kiri untuk mulai mengelola konten blog.</p>
        </div>
        <hr>
        <div class="text-start small">
            <strong>Waktu login:</strong>
            <span class="text-muted">{{ $waktu_login }}</span>
        </div>
    </div>
</div>
@endsection
