@extends('layouts.app')

@section('title', 'Katalog Buku')

@section('content')
<div class="ed-page-header d-flex justify-content-between align-items-center flex-wrap gap-3">
    <h1 class="ed-page-title mb-0">Katalog Buku</h1>
    <span class="text-muted small">{{ $data_buku->total() }} judul</span>
</div>

{{-- Form Pencarian Judul dan Filter Kategori tanpa box berlebih (P12 Kode 3.24) --}}
<form method="GET" action="{{ route('buku.list') }}" class="row g-2 align-items-center mb-4">
    <div class="col-sm-6 col-md-5">
        <input type="text" name="cari" class="form-control"
               placeholder="Cari judul buku..." value="{{ $kata_kunci }}">
    </div>
    <div class="col-sm-6 col-md-4">
        <select name="kategori" class="form-select" onchange="this.form.submit()">
            <option value="">Semua Kategori</option>
            <option value="Fiksi" {{ $kategori === 'Fiksi' ? 'selected' : '' }}>Fiksi</option>
            <option value="Nonfiksi" {{ $kategori === 'Nonfiksi' ? 'selected' : '' }}>Nonfiksi</option>
        </select>
    </div>
    <div class="col-12 col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary">Cari</button>
        <a href="{{ route('buku.list') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

{{-- Grid Kartu Buku dengan Tautan Slug SEO (P12 Kode 3.25) --}}
<div class="row g-3">
    @forelse ($data_buku as $buku)
        <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="ed-book-card">
                <div class="ed-cover-frame">
                    @if ($buku->sampul_url)
                        <img src="{{ $buku->sampul_url }}" alt="{{ $buku->judul }}">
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
                <div class="card-body d-flex flex-column p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="ed-badge {{ ($buku->kategori ?? 'Fiksi') === 'Nonfiksi' ? 'ed-badge-nonfiksi' : 'ed-badge-fiksi' }}">
                            {{ $buku->kategori ?? 'Fiksi' }}
                        </span>
                        <span class="ed-book-price">{{ 'Rp ' . number_format($buku->harga, 0, ',', '.') }}</span>
                    </div>
                    <h2 class="ed-book-title">
                        <a href="{{ route('galeri.buku', $buku->buku_seo) }}" class="text-dark text-decoration-none">{{ $buku->judul }}</a>
                    </h2>
                    <p class="ed-book-author mb-3">{{ $buku->penulis }}</p>
                    <div class="mt-auto">
                        <a href="{{ route('galeri.buku', $buku->buku_seo) }}"
                           class="btn btn-sm btn-outline-primary w-100">
                            Lihat Detail dan Galeri
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="ed-panel p-4 text-center text-muted">Buku tidak ditemukan.</div>
        </div>
    @endforelse
</div>

<div class="d-flex justify-content-center mt-4">
    {{ $data_buku->links() }}
</div>
@endsection
