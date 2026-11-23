@extends('layouts.app')

@section('title', 'List Buku')

@section('content')
<div class="row g-3">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h3 class="fw-bold mb-0">Katalog List Buku</h3>
    </div>

    {{-- Form Pencarian Judul dan Filter Kategori (P12 Kode 3.24) --}}
    <div class="col-12">
        <form method="GET" action="{{ route('buku.list') }}" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="cari" class="form-control"
                       placeholder="Cari judul buku..." value="{{ $kata_kunci }}">
            </div>
            <div class="col-md-4">
                <select name="kategori" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    <option value="Fiksi" {{ $kategori === 'Fiksi' ? 'selected' : '' }}>Fiksi</option>
                    <option value="Nonfiksi" {{ $kategori === 'Nonfiksi' ? 'selected' : '' }}>Nonfiksi</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary">Cari</button>
                <a href="{{ route('buku.list') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>

    {{-- Grid Kartu Buku dengan Tautan Slug SEO (P12 Kode 3.25) --}}
    <div class="col-12">
        <div class="row g-3">
            @forelse ($data_buku as $buku)
                @php
                    $adaSampul = $buku->sampul && (
                        \Illuminate\Support\Facades\Storage::disk('public')->exists($buku->sampul)
                        || file_exists(public_path('storage/' . $buku->sampul))
                    );
                @endphp
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="card h-100 shadow-sm">
                        @if ($adaSampul)
                            <img src="{{ asset('storage/' . $buku->sampul) }}"
                                 class="card-img-top"
                                 alt="{{ $buku->judul }}"
                                 style="height: 220px; object-fit: cover;">
                        @else
                            <div class="bg-light d-flex flex-column align-items-center justify-content-center text-muted"
                                 style="height: 220px;">
                                <small>Tidak ada sampul</small>
                            </div>
                        @endif
                        <div class="card-body d-flex flex-column">
                            <div class="mb-2">
                                <span class="badge bg-info text-dark">{{ $buku->kategori ?? 'Fiksi' }}</span>
                            </div>
                            <h6 class="card-title mb-1">{{ $buku->judul }}</h6>
                            <p class="text-muted small mb-1">{{ $buku->penulis }}</p>
                            <p class="fw-bold mb-3">{{ 'Rp ' . number_format($buku->harga, 0, ',', '.') }}</p>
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
                    <div class="alert alert-light text-center border">Buku tidak ditemukan.</div>
                </div>
            @endforelse
        </div>
    </div>

    <div class="col-12 d-flex justify-content-center mt-3">
        {{ $data_buku->links() }}
    </div>
</div>
@endsection
