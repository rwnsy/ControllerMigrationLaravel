@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-row">
    <label for="judul">Judul</label>
    <input type="text" name="judul" id="judul" value="{{ old('judul', $buku->judul ?? '') }}" required>
</div>

<div class="form-row">
    <label for="penulis">Penulis</label>
    <input type="text" name="penulis" id="penulis" value="{{ old('penulis', $buku->penulis ?? '') }}" required>
</div>

<div class="form-row">
    <label for="harga">Harga</label>
    <input type="number" name="harga" id="harga" min="0" value="{{ old('harga', $buku->harga ?? '') }}" required>
</div>

<div class="form-row">
    <label for="tgl_terbit">Tanggal Terbit</label>
    <input type="date" name="tgl_terbit" id="tgl_terbit"
           value="{{ old('tgl_terbit', isset($buku) ? $buku->tgl_terbit->format('Y-m-d') : '') }}" required>
</div>

<button type="submit">Simpan</button>
<a href="{{ route('buku.index') }}">Batal</a>
