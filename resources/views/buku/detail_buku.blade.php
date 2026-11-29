@extends('layouts.app')

@section('title', $buku->judul)

@section('content')
<div class="mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
    <a href="{{ route('buku.list') }}" class="btn btn-sm btn-outline-secondary">&larr; Kembali ke Katalog</a>
    @auth
        <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-sm ed-action-edit">Edit Buku</a>
    @endauth
</div>

<div class="ed-panel p-4 mb-4">
    <div class="row g-4">
        <div class="col-md-4 col-lg-3">
            <div class="ed-cover-frame rounded border">
                @if ($buku->sampul_url)
                    <a href="{{ $buku->sampul_url }}"
                       data-lightbox="sampul-utama"
                       data-title="Sampul: {{ $buku->judul }}"
                       class="w-100 h-100 d-block">
                        <img src="{{ $buku->sampul_url }}" alt="{{ $buku->judul }}">
                    </a>
                @else
                    <div class="ed-typographic-cover">
                        <div class="ed-typographic-cover-inner">
                            <div>
                                <div class="ed-typographic-title">{{ $buku->judul }}</div>
                                <div class="ed-typographic-author">{{ $buku->penulis }}</div>
                            </div>
                            <span class="ed-typographic-note">Tidak ada sampul</span>
                        </div>
                    </div>
                @endif
            </div>
        </div>
        <div class="col-md-8 col-lg-9">
            <span class="ed-badge {{ ($buku->kategori ?? 'Fiksi') === 'Nonfiksi' ? 'ed-badge-nonfiksi' : 'ed-badge-fiksi' }} mb-2">
                {{ $buku->kategori ?? 'Fiksi' }}
            </span>
            <h1 class="ed-page-title mb-1">{{ $buku->judul }}</h1>
            <p class="text-secondary mb-4">{{ $buku->penulis }}</p>

            <table class="table table-sm ed-meta-table w-auto">
                <tr>
                    <th class="ps-0 pe-4 text-muted fw-normal">Penulis</th>
                    <td>{{ $buku->penulis }}</td>
                </tr>
                <tr>
                    <th class="ps-0 pe-4 text-muted fw-normal">Harga</th>
                    <td class="ed-book-price">{{ 'Rp ' . number_format($buku->harga, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th class="ps-0 pe-4 text-muted fw-normal">Tanggal Terbit</th>
                    <td>{{ $buku->tgl_terbit->format('d-m-Y') }}</td>
                </tr>
                <tr>
                    <th class="ps-0 pe-4 text-muted fw-normal">Alamat Katalog</th>
                    <td><code>/detail-buku/{{ $buku->buku_seo }}</code></td>
                </tr>
            </table>
        </div>
    </div>
</div>

{{-- Galeri Foto Terkait Buku dengan Lightbox2 (P12 Kode 3.28) --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="ed-serif fw-bold h5 mb-0">Galeri Foto Buku ({{ $buku->photos->count() }})</h2>
    @if (auth()->check() && auth()->user()->level === 'admin')
        <a href="{{ route('gallery.create') }}" class="btn btn-sm btn-outline-primary">+ Tambah Foto</a>
    @endif
</div>

<div class="row g-3">
    @forelse ($buku->photos as $photo)
        <div class="col-6 col-sm-4 col-md-3">
            <div class="ed-book-card">
                <a href="{{ asset('storage/' . $photo->picture) }}"
                   data-lightbox="galeri-buku"
                   data-title="{{ $photo->title }} - {{ $buku->judul }}">
                    <img src="{{ asset('storage/' . $photo->picture) }}"
                         alt="{{ $photo->title }}"
                         class="ed-gallery-thumb">
                </a>
                <div class="card-body p-2">
                    <small class="fw-semibold d-block text-dark">{{ $photo->title }}</small>
                    @if ($photo->description)
                        <small class="text-muted d-block">{{ $photo->description }}</small>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="ed-panel p-4 text-center text-muted">Belum ada foto galeri untuk buku ini.</div>
        </div>
    @endforelse
</div>
@endsection
