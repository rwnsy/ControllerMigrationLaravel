@extends('layouts.app')

@section('title', 'Gallery')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">Gallery Foto Buku</h3>
    @if (auth()->user()->level === 'admin')
        <a href="{{ route('gallery.create') }}" class="btn btn-primary">+ Tambah Foto</a>
    @endif
</div>

<div class="row g-3">
    @forelse ($galleries as $gallery)
        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div class="card h-100 shadow-sm border-0 overflow-hidden d-flex flex-column">
                <a href="{{ asset('storage/' . $gallery->picture) }}"
                   data-lightbox="gallery"
                   data-title="{{ $gallery->title }} - Buku: {{ $gallery->buku->judul ?? '-' }}">
                    <img src="{{ asset('storage/' . $gallery->picture) }}"
                         class="card-img-top"
                         alt="{{ $gallery->title }}"
                         style="height: 160px; object-fit: cover;">
                </a>
                <div class="card-body p-2 d-flex flex-column flex-grow-1">
                    <h6 class="mb-1">{{ $gallery->title }}</h6>
                    <small class="text-muted d-block mb-1">{{ $gallery->buku->judul ?? '-' }}</small>
                    @if ($gallery->description)
                        <p class="small text-secondary mb-2">{{ $gallery->description }}</p>
                    @endif

                    @if (auth()->user()->level === 'admin')
                        <div class="mt-auto pt-2 d-flex gap-1">
                            <a href="{{ route('gallery.edit', $gallery->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form class="d-inline" method="POST" action="{{ route('gallery.destroy', $gallery->id) }}"
                                  onsubmit="return confirm('Yakin ingin menghapus foto galeri ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5 text-muted">
            <h6>Belum Ada Foto di Galeri</h6>
        </div>
    @endforelse
</div>

<div class="d-flex justify-content-center mt-4">
    {{ $galleries->links() }}
</div>
@endsection
