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
    <label for="buku_id" class="form-label">Buku Pemilik Foto</label>
    @php $selectedBuku = old('buku_id', $gallery->buku_id ?? ''); @endphp
    <select name="buku_id" id="buku_id" class="form-select @error('buku_id') is-invalid @enderror" required>
        <option value="">-- Pilih Buku --</option>
        @foreach ($books as $buku)
            <option value="{{ $buku->id }}" {{ (string) $selectedBuku === (string) $buku->id ? 'selected' : '' }}>
                {{ $buku->judul }}
            </option>
        @endforeach
    </select>
    @error('buku_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="title" class="form-label">Judul Foto</label>
    <input type="text" name="title" id="title"
           class="form-control @error('title') is-invalid @enderror"
           value="{{ old('title', $gallery->title ?? '') }}" required>
    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">Deskripsi Foto</label>
    <textarea name="description" id="description" rows="3"
              class="form-control @error('description') is-invalid @enderror">{{ old('description', $gallery->description ?? '') }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label for="picture" class="form-label">File Gambar</label>
    @if (isset($gallery) && $gallery->picture)
        <div class="mb-2">
            <img src="{{ asset('storage/' . $gallery->picture) }}"
                 alt="{{ $gallery->title }}"
                 width="150" class="rounded border">
        </div>
    @endif
    <input type="file" name="picture" id="picture"
           class="form-control @error('picture') is-invalid @enderror"
           accept=".jpg,.jpeg,.png,.webp" {{ isset($gallery) ? '' : 'required' }}>
    <small class="text-muted d-block mt-1">
        @isset($gallery)
            Kosongkan jika tidak ingin mengganti gambar.
        @else
            Format JPG, JPEG, PNG, atau WEBP (maks. 2 MB).
        @endisset
    </small>
    @error('picture')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex gap-2 pt-2 border-top">
    <button type="submit" class="btn btn-primary">{{ isset($gallery) ? 'Simpan Perubahan' : 'Unggah ke Galeri' }}</button>
    <a href="{{ route('gallery.index') }}" class="btn btn-secondary">Batal</a>
</div>
