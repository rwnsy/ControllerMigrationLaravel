@extends('layouts.app')

@section('title', 'Gallery')

@section('content')
<div class="ed-page-header d-flex justify-content-between align-items-end flex-wrap gap-3">
    <div>
        <h1 class="ed-page-title">Gallery Foto Buku</h1>
        <p class="ed-page-subtitle">Dokumentasi foto fisik dan halaman buku.</p>
    </div>
    @if (auth()->user()->level === 'admin')
        <a href="{{ route('gallery.create') }}" class="btn btn-primary">+ Tambah Foto</a>
    @endif
</div>

<div class="row g-3">
    @forelse ($galleries as $gallery)
        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div class="ed-book-card">
                <a href="{{ asset('storage/' . $gallery->picture) }}"
                   data-lightbox="gallery"
                   data-title="{{ $gallery->title }} - Buku: {{ $gallery->buku->judul ?? '-' }}">
                    <img src="{{ asset('storage/' . $gallery->picture) }}"
                         class="ed-gallery-thumb"
                         alt="{{ $gallery->title }}">
                </a>
                <div class="card-body p-2 d-flex flex-column flex-grow-1">
                    <h2 class="h6 fw-semibold mb-1 text-dark" style="font-size: 0.9rem;">{{ $gallery->title }}</h2>
                    <small class="text-muted d-block mb-1">{{ $gallery->buku->judul ?? '-' }}</small>
                    @if ($gallery->description)
                        <p class="small text-secondary mb-2">{{ $gallery->description }}</p>
                    @endif

                    @if (auth()->user()->level === 'admin')
                        <div class="mt-auto pt-2 border-top d-flex gap-1">
                            <a href="{{ route('gallery.edit', $gallery->id) }}" class="btn btn-sm ed-action-edit">Edit</a>
                            <form class="d-inline" method="POST" action="{{ route('gallery.destroy', $gallery->id) }}"
                                  onsubmit="return confirm('Hapus foto ini dari galeri?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm ed-action-delete">Hapus</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="ed-panel py-5 text-center text-muted">
                <h2 class="h6 mb-0">Belum Ada Foto di Galeri</h2>
            </div>
        </div>
    @endforelse
</div>

<div class="d-flex justify-content-center mt-4">
    {{ $galleries->links() }}
</div>
@endsection
