@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('content')
<div class="ed-page-header d-flex justify-content-between align-items-center flex-wrap gap-3">
    <h1 class="ed-page-title mb-0">Daftar Buku</h1>
    <a href="{{ route('buku.create') }}" class="btn btn-primary">+ Tambah Buku</a>
</div>

{{-- Ringkasan Statistik Buku --}}
<div class="ed-ledger mb-4">
    <div class="ed-ledger-item statistik-item">
        <span class="ed-ledger-label">Total Buku</span>
        <strong class="ed-ledger-value">{{ $jumlah_buku }} buku</strong>
    </div>
    <div class="ed-ledger-item statistik-item">
        <span class="ed-ledger-label">Total Harga</span>
        <strong class="ed-ledger-value">{{ 'Rp ' . number_format($total_harga, 0, ',', '.') }}</strong>
    </div>
    <div class="ed-ledger-item statistik-item">
        <span class="ed-ledger-label">Harga Tertinggi</span>
        <strong class="ed-ledger-value">{{ 'Rp ' . number_format($harga_tertinggi, 0, ',', '.') }}</strong>
    </div>
    <div class="ed-ledger-item statistik-item">
        <span class="ed-ledger-label">Harga Terendah</span>
        <strong class="ed-ledger-value">{{ 'Rp ' . number_format($harga_terendah, 0, ',', '.') }}</strong>
    </div>
</div>

{{-- Filter & Pencarian tanpa wrapper card berlebih --}}
<form method="GET" action="{{ route('buku.index') }}" class="row g-2 align-items-center mb-4">
    <div class="col-sm-6 col-md-5">
        <label for="cari" class="form-label visually-hidden">Cari judul</label>
        <input type="text" class="form-control" id="cari" name="cari" value="{{ $kata_kunci }}" placeholder="Masukkan judul buku">
    </div>
    <div class="col-sm-6 col-md-4">
        <label for="penulis" class="form-label visually-hidden">Penulis</label>
        <select class="form-select" id="penulis" name="penulis" onchange="this.form.submit()">
            <option value="">Semua Penulis</option>
            @foreach ($daftar_penulis as $penulis)
                <option value="{{ $penulis }}" {{ $nama_penulis === $penulis ? 'selected' : '' }}>
                    {{ $penulis }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-12 col-md-3 d-flex align-items-center gap-2">
        <button type="submit" class="btn btn-primary">Cari</button>
        <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary">Reset</a>
        <a href="{{ route('buku.search') }}" class="small ms-auto text-secondary">Pencarian judul/penulis</a>
    </div>
</form>

{{-- Tab Navigasi Tampilan Tabel (default pengelolaan data) & Tampilan Card (P11 §3.2.2) --}}
<div>
    <ul class="nav nav-tabs" id="viewTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="tab-table-btn" data-bs-toggle="tab" data-bs-target="#tab-table"
                    type="button" role="tab" aria-controls="tab-table" aria-selected="true">
                Tampilan Tabel
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-card-btn" data-bs-toggle="tab" data-bs-target="#tab-card"
                    type="button" role="tab" aria-controls="tab-card" aria-selected="false">
                Tampilan Card
            </button>
        </li>
    </ul>

    <div class="tab-content pt-3" id="viewTabContent">
        {{-- Tampilan Tabel (Default untuk pengelolaan CRUD) --}}
        <div class="tab-pane fade show active" id="tab-table" role="tabpanel" aria-labelledby="tab-table-btn">
            <div class="ed-panel overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Sampul</th>
                                <th>Judul</th>
                                <th>Penulis</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Tanggal Terbit</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($data_buku as $buku)
                                <tr>
                                    <td class="text-muted">{{ $no + $loop->iteration }}</td>
                                    <td>
                                        @if ($buku->sampul_url)
                                            <img src="{{ $buku->sampul_url }}" alt="{{ $buku->judul }}" class="ed-table-thumb">
                                        @else
                                            <small class="text-muted">Tidak ada sampul</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($buku->buku_seo)
                                            <a href="{{ route('galeri.buku', $buku->buku_seo) }}" class="fw-semibold text-dark">{{ $buku->judul }}</a>
                                        @else
                                            <span class="fw-semibold">{{ $buku->judul }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $buku->penulis }}</td>
                                    <td>
                                        <span class="ed-badge {{ ($buku->kategori ?? 'Fiksi') === 'Nonfiksi' ? 'ed-badge-nonfiksi' : 'ed-badge-fiksi' }}">
                                            {{ $buku->kategori ?? 'Fiksi' }}
                                        </span>
                                    </td>
                                    <td class="ed-book-price text-nowrap">{{ 'Rp ' . number_format($buku->harga, 0, ',', '.') }}</td>
                                    <td class="text-nowrap">{{ $buku->tgl_terbit->format('d-m-Y') }}</td>
                                    <td class="text-end text-nowrap">
                                        <div class="d-inline-flex gap-1">
                                            <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-sm ed-action-edit">Edit</a>
                                            <form class="d-inline" method="POST" action="{{ route('buku.destroy', $buku->id) }}"
                                                  onsubmit="return confirm('Hapus buku ini dari daftar?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm ed-action-delete">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">Buku tidak ditemukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Tampilan Card --}}
        <div class="tab-pane fade" id="tab-card" role="tabpanel" aria-labelledby="tab-card-btn">
            <div class="row g-3">
                @forelse ($data_buku as $buku)
                    <div class="col-sm-6 col-md-4">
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
                                <h2 class="ed-book-title">{{ $buku->judul }}</h2>
                                <p class="ed-book-author mb-1">{{ $buku->penulis }}</p>
                                <small class="text-muted mb-3">Terbit {{ $buku->tgl_terbit->format('d-m-Y') }}</small>
                                <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center gap-2">
                                    @if ($buku->buku_seo)
                                        <a href="{{ route('galeri.buku', $buku->buku_seo) }}" class="small">Detail</a>
                                    @else
                                        <span></span>
                                    @endif
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-sm ed-action-edit">Edit</a>
                                        <form class="d-inline" method="POST" action="{{ route('buku.destroy', $buku->id) }}"
                                              onsubmit="return confirm('Hapus buku ini dari daftar?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm ed-action-delete">Hapus</button>
                                        </form>
                                    </div>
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
        </div>
    </div>
</div>

<div class="mt-4">
    {{ $data_buku->links() }}
</div>
@endsection
