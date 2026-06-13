<div class="row g-3">
    <div class="col-md-6">
        <label for="nama_depan" class="form-label">Nama Depan</label>
        <input type="text" class="form-control @error('nama_depan') is-invalid @enderror" id="nama_depan" name="nama_depan" value="{{ old('nama_depan', $penulis->nama_depan ?? '') }}">
        @error('nama_depan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="nama_belakang" class="form-label">Nama Belakang</label>
        <input type="text" class="form-control @error('nama_belakang') is-invalid @enderror" id="nama_belakang" name="nama_belakang" value="{{ old('nama_belakang', $penulis->nama_belakang ?? '') }}">
        @error('nama_belakang')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="user_name" class="form-label">Username</label>
        <input type="text" class="form-control @error('user_name') is-invalid @enderror" id="user_name" name="user_name" value="{{ old('user_name', $penulis->user_name ?? '') }}">
        @error('user_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="password" class="form-label">Password {{ isset($penulis) ? '(kosongkan jika tidak diganti)' : '' }}</label>
        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password">
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12 mb-4">
        <label for="foto" class="form-label">Foto Profil</label>
        @isset($penulis)
            <div class="mb-2"><img src="{{ asset('uploads_penulis/' . $penulis->foto) }}" alt="Foto" class="avatar-circle"></div>
        @endisset
        <input type="file" class="form-control @error('foto') is-invalid @enderror" id="foto" name="foto">
        @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
