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
    <input type="text" name="judul" id="judul" class="form-control" value="{{ old('judul', $buku->judul ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="penulis" class="form-label">Penulis</label>
    <input type="text" name="penulis" id="penulis" class="form-control" value="{{ old('penulis', $buku->penulis ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="harga" class="form-label">Harga</label>
    <input type="number" name="harga" id="harga" class="form-control" min="0" value="{{ old('harga', $buku->harga ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="tgl_terbit" class="form-label">Tanggal Terbit</label>
    <input type="date" name="tgl_terbit" id="tgl_terbit" class="form-control"
           value="{{ old('tgl_terbit', isset($buku) ? $buku->tgl_terbit->format('Y-m-d') : '') }}" required>
</div>

<button type="submit" class="btn btn-primary">Simpan</button>
<a href="{{ route('buku.index') }}" class="btn btn-secondary">Batal</a>
