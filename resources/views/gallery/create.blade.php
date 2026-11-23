@extends('layouts.app')

@section('title', 'Unggah Foto Galeri')

@section('content')
<h3 class="fw-bold mb-3">Unggah Foto Galeri</h3>

<div class="card shadow-sm">
    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('gallery.store') }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf

            <div class="mb-3">
                <label for="buku_id" class="form-label">Buku Pemilik Foto</label>
                <select name="buku_id" id="buku_id" class="form-select @error('buku_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Buku --</option>
                    @foreach ($books as $buku)
                        <option value="{{ $buku->id }}" {{ (string) old('buku_id') === (string) $buku->id ? 'selected' : '' }}>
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
                       value="{{ old('title') }}" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi Foto</label>
                <textarea name="description" id="description" rows="3"
                          class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="picture" class="form-label">File Gambar</label>
                <input type="file" name="picture" id="picture"
                       class="form-control @error('picture') is-invalid @enderror"
                       accept=".jpg,.jpeg,.png,.webp" required>
                <small class="text-muted d-block mt-1">Format JPG, JPEG, PNG, atau WEBP (maks. 2 MB).</small>
                @error('picture')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Unggah ke Galeri</button>
            <a href="{{ route('gallery.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
