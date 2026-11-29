@extends('layouts.app')

@section('title', 'Edit Foto Galeri')

@section('content')
<div class="ed-form-container">
    <div class="ed-page-header">
        <h1 class="ed-page-title">Edit Foto Galeri</h1>
        <p class="ed-page-subtitle">Perbarui keterangan atau ganti berkas gambar.</p>
    </div>

    <div class="ed-panel p-4">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('gallery.update', $gallery->id) }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="buku_id" class="form-label">Buku Pemilik Foto</label>
                @php $selectedBuku = old('buku_id', $gallery->buku_id); @endphp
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
                       value="{{ old('title', $gallery->title) }}" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi Foto</label>
                <textarea name="description" id="description" rows="3"
                          class="form-control @error('description') is-invalid @enderror">{{ old('description', $gallery->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="picture" class="form-label">File Gambar</label>
                @if ($gallery->picture)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $gallery->picture) }}"
                             alt="{{ $gallery->title }}"
                             width="150" class="rounded border">
                    </div>
                @endif
                <input type="file" name="picture" id="picture"
                       class="form-control @error('picture') is-invalid @enderror"
                       accept=".jpg,.jpeg,.png,.webp">
                <small class="text-muted d-block mt-1">Kosongkan jika tidak ingin mengganti gambar.</small>
                @error('picture')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2 pt-2 border-top">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('gallery.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
