<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login CMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app-blog.css') }}" rel="stylesheet">
</head>
<body>
    <div class="container login-wrap">
        <div class="page-card login-card p-4 p-md-5">
            <p class="section-kicker">CMS Blog</p>
            <h1 class="h4 fw-bold mb-2">Login Penulis</h1>
            <p class="text-muted mb-4">Masuk untuk mengelola artikel, penulis, dan kategori.</p>

            @if(session('sukses'))
                <div class="alert alert-success">{{ session('sukses') }}</div>
            @endif
            @if(session('gagal'))
                <div class="alert alert-danger">{{ session('gagal') }}</div>
            @endif

            <form action="{{ route('login.proses') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="user_name" class="form-label">Username</label>
                    <input type="text" class="form-control @error('user_name') is-invalid @enderror" id="user_name" name="user_name" value="{{ old('user_name') }}">
                    @error('user_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button class="btn btn-success w-100" type="submit">Login</button>
            </form>

            <p class="text-muted small mt-3 mb-0">Akun demo: admin / password</p>
        </div>
    </div>
</body>
</html>
