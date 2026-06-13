<div class="mb-3">
    <label for="judul" class="form-label">Judul Artikel</label>
    <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" value="{{ old('judul', $artikel->judul ?? '') }}">
    @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="id_kategori" class="form-label">Kategori</label>
    <select class="form-select @error('id_kategori') is-invalid @enderror" id="id_kategori" name="id_kategori">
        <option value="">Pilih kategori</option>
        @foreach($kategori as $item)
            <option value="{{ $item->id }}" @selected(old('id_kategori', $artikel->id_kategori ?? '') == $item->id)>{{ $item->nama_kategori }}</option>
        @endforeach
    </select>
    @error('id_kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="isi" class="form-label">Isi Artikel</label>
    <textarea class="form-control @error('isi') is-invalid @enderror" id="isi" name="isi" rows="8">{{ old('isi', $artikel->isi ?? '') }}</textarea>
    @error('isi')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-4">
    <label for="gambar" class="form-label">Gambar Artikel {{ isset($artikel) ? '(kosongkan jika tidak diganti)' : '' }}</label>
    @isset($artikel)
        <div class="mb-2"><img src="{{ asset('uploads_artikel/' . $artikel->gambar) }}" alt="Gambar" class="table-img"></div>
    @endisset
    <input type="file" class="form-control @error('gambar') is-invalid @enderror" id="gambar" name="gambar">
    @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
