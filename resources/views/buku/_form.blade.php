@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="mb-3">
    <label for="judul" class="form-label">Judul</label>
    <input type="text" name="judul" id="judul" class="form-control @error('judul') is-invalid @enderror"
           value="{{ old('judul', $buku->judul ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="penulis" class="form-label">Penulis</label>
    <input type="text" name="penulis" id="penulis" class="form-control @error('penulis') is-invalid @enderror"
           value="{{ old('penulis', $buku->penulis ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="kategori" class="form-label">Kategori</label>
    <select name="kategori" id="kategori" class="form-select @error('kategori') is-invalid @enderror">
        @php $katAktif = old('kategori', $buku->kategori ?? 'Fiksi'); @endphp
        <option value="Fiksi" {{ $katAktif === 'Fiksi' ? 'selected' : '' }}>Fiksi</option>
        <option value="Nonfiksi" {{ $katAktif === 'Nonfiksi' ? 'selected' : '' }}>Nonfiksi</option>
    </select>
</div>

<div class="mb-3">
    <label for="harga" class="form-label">Harga</label>
    <input type="number" name="harga" id="harga" class="form-control @error('harga') is-invalid @enderror"
           min="0" value="{{ old('harga', $buku->harga ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="tgl_terbit" class="form-label">Tanggal Terbit</label>
    <input type="date" name="tgl_terbit" id="tgl_terbit" class="form-control @error('tgl_terbit') is-invalid @enderror"
           value="{{ old('tgl_terbit', isset($buku) ? $buku->tgl_terbit->format('Y-m-d') : '') }}" required>
</div>

<div class="mb-3">
    <label for="sampul" class="form-label">Foto Sampul Buku</label>
    @isset($buku)
        @if ($buku->sampul)
            <div class="mb-2">
                <img src="{{ asset('storage/' . $buku->sampul) }}"
                     alt="Sampul {{ $buku->judul }}"
                     width="120" class="img-thumbnail rounded">
            </div>
        @else
            <p class="text-muted small mb-2">Belum ada foto sampul.</p>
        @endif
    @endisset
    <input type="file" name="sampul" id="sampul"
           class="form-control @error('sampul') is-invalid @enderror"
           accept="image/jpeg,image/png,image/jpg,image/webp">
    <small class="text-muted d-block mt-1">
        @isset($buku)
            Kosongkan jika tidak ingin mengganti foto sampul.
        @else
            Format JPG, JPEG, PNG, WEBP (maks. 2 MB). Opsional.
        @endisset
    </small>
    @error('sampul')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>

<button type="submit" class="btn btn-primary">Simpan</button>
<a href="{{ route('buku.index') }}" class="btn btn-secondary">Batal</a>
