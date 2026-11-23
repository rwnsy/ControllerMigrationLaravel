@extends('layouts.app')

@section('title', $buku->judul)

@section('content')
<div class="mb-3">
    <a href="{{ route('buku.list') }}" class="btn btn-sm btn-outline-secondary">&larr; Kembali ke List Buku</a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row g-4">
            <div class="col-md-4 col-lg-3">
                @php
                    $adaSampul = $buku->sampul && (
                        \Illuminate\Support\Facades\Storage::disk('public')->exists($buku->sampul)
                        || file_exists(public_path('storage/' . $buku->sampul))
                    );
                @endphp
                @if ($adaSampul)
                    <a href="{{ asset('storage/' . $buku->sampul) }}"
                       data-lightbox="sampul-utama"
                       data-title="Sampul: {{ $buku->judul }}">
                        <img src="{{ asset('storage/' . $buku->sampul) }}"
                             alt="{{ $buku->judul }}"
                             class="img-fluid rounded shadow-sm w-100"
                             style="max-height: 320px; object-fit: cover;">
                    </a>
                @else
                    <div class="bg-light rounded d-flex flex-column align-items-center justify-content-center text-muted"
                         style="height: 260px;">
                        <small>Tidak ada sampul</small>
                    </div>
                @endif
            </div>
            <div class="col-md-8 col-lg-9">
                <span class="badge bg-info text-dark mb-2">{{ $buku->kategori ?? 'Fiksi' }}</span>
                <h3 class="fw-bold mb-2">{{ $buku->judul }}</h3>
                <table class="table table-sm table-borderless w-auto">
                    <tr>
                        <th class="ps-0 pe-3 text-muted">Penulis</th>
                        <td>{{ $buku->penulis }}</td>
                    </tr>
                    <tr>
                        <th class="ps-0 pe-3 text-muted">Harga</th>
                        <td class="fw-bold">{{ 'Rp ' . number_format($buku->harga, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th class="ps-0 pe-3 text-muted">Tanggal Terbit</th>
                        <td>{{ $buku->tgl_terbit->format('d-m-Y') }}</td>
                    </tr>
                    <tr>
                        <th class="ps-0 pe-3 text-muted">Slug SEO</th>
                        <td><code>{{ $buku->buku_seo }}</code></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Galeri Foto Terkait Buku dengan Lightbox2 (P12 Kode 3.28) --}}
<h4 class="fw-bold mb-3">Galeri Foto Buku</h4>
<div class="row g-3">
    @forelse ($buku->photos as $photo)
        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div class="card h-100 border shadow-sm overflow-hidden">
                <a href="{{ asset('storage/' . $photo->picture) }}"
                   data-lightbox="galeri-buku"
                   data-title="{{ $photo->title }} - {{ $buku->judul }}">
                    <img src="{{ asset('storage/' . $photo->picture) }}"
                         alt="{{ $photo->title }}"
                         class="w-100"
                         style="height: 140px; object-fit: cover;">
                </a>
                <div class="card-body p-2">
                    <small class="fw-semibold d-block">{{ $photo->title }}</small>
                    @if ($photo->description)
                        <small class="text-muted d-block">{{ $photo->description }}</small>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-light text-center border">Belum ada foto galeri untuk buku ini.</div>
        </div>
    @endforelse
</div>
@endsection
