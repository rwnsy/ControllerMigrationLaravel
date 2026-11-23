@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('content')
<div class="row g-3">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h3 class="fw-bold mb-0">Daftar Buku</h3>
        <div>
            <a href="{{ route('buku.search') }}" class="btn btn-outline-secondary">Pencarian judul/penulis</a>
            <a href="{{ route('buku.create') }}" class="btn btn-primary">+ Tambah Buku</a>
        </div>
    </div>

    {{-- Statistik Buku --}}
    <div class="col-12">
        <div class="row g-2">
            <div class="col-md-3"><div class="card shadow-sm statistik-item"><div class="card-body py-2">
                <small class="text-muted d-block">Total Buku</small><strong>{{ $jumlah_buku }} buku</strong>
            </div></div></div>
            <div class="col-md-3"><div class="card shadow-sm statistik-item"><div class="card-body py-2">
                <small class="text-muted d-block">Total Harga</small><strong>{{ 'Rp ' . number_format($total_harga, 0, ',', '.') }}</strong>
            </div></div></div>
            <div class="col-md-3"><div class="card shadow-sm statistik-item"><div class="card-body py-2">
                <small class="text-muted d-block">Harga Tertinggi</small><strong>{{ 'Rp ' . number_format($harga_tertinggi, 0, ',', '.') }}</strong>
            </div></div></div>
            <div class="col-md-3"><div class="card shadow-sm statistik-item"><div class="card-body py-2">
                <small class="text-muted d-block">Harga Terendah</small><strong>{{ 'Rp ' . number_format($harga_terendah, 0, ',', '.') }}</strong>
            </div></div></div>
        </div>
    </div>

    {{-- Filter & Pencarian --}}
    <div class="col-12">
        <form method="GET" action="{{ route('buku.index') }}" class="row g-2">
            <div class="col-md-5">
                <label for="cari" class="form-label visually-hidden">Cari judul</label>
                <input type="text" class="form-control" id="cari" name="cari" value="{{ $kata_kunci }}" placeholder="Masukkan judul buku">
            </div>
            <div class="col-md-4">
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
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary">Cari</button>
                <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>

    {{-- Tab Navigasi Tampilan Card & Tabel (P11 §3.2.2) --}}
    <div class="col-12">
        <ul class="nav nav-tabs" id="viewTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="tab-card-btn" data-bs-toggle="tab" data-bs-target="#tab-card"
                        type="button" role="tab" aria-controls="tab-card" aria-selected="true">
                    Tampilan Card
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-table-btn" data-bs-toggle="tab" data-bs-target="#tab-table"
                        type="button" role="tab" aria-controls="tab-table" aria-selected="false">
                    Tampilan Tabel
                </button>
            </li>
        </ul>

        <div class="tab-content pt-3" id="viewTabContent">
            {{-- Tampilan Bootstrap Card --}}
            <div class="tab-pane fade show active" id="tab-card" role="tabpanel" aria-labelledby="tab-card-btn">
                <div class="row g-3">
                    @forelse ($data_buku as $buku)
                        @php
                            $adaSampul = $buku->sampul && (
                                \Illuminate\Support\Facades\Storage::disk('public')->exists($buku->sampul)
                                || file_exists(public_path('storage/' . $buku->sampul))
                            );
                        @endphp
                        <div class="col-sm-6 col-md-4">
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
                                    <h5 class="card-title mb-1">{{ $buku->judul }}</h5>
                                    <p class="text-muted small mb-1">{{ $buku->penulis }}</p>
                                    <p class="fw-bold mb-1">{{ 'Rp ' . number_format($buku->harga, 0, ',', '.') }}</p>
                                    <small class="text-muted mb-3">Terbit: {{ $buku->tgl_terbit->format('d-m-Y') }}</small>
                                    <div class="mt-auto d-flex gap-2">
                                        <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form class="d-inline" method="POST" action="{{ route('buku.destroy', $buku->id) }}"
                                              onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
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

            {{-- Tampilan Bootstrap Tabel --}}
            <div class="tab-pane fade" id="tab-table" role="tabpanel" aria-labelledby="tab-table-btn">
                <div class="card shadow-sm">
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
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($data_buku as $buku)
                                    @php
                                        $adaSampul = $buku->sampul && (
                                            \Illuminate\Support\Facades\Storage::disk('public')->exists($buku->sampul)
                                            || file_exists(public_path('storage/' . $buku->sampul))
                                        );
                                    @endphp
                                    <tr>
                                        <td>{{ $no + $loop->iteration }}</td>
                                        <td>
                                            @if ($adaSampul)
                                                <img src="{{ asset('storage/' . $buku->sampul) }}"
                                                     alt="{{ $buku->judul }}"
                                                     width="56" class="img-thumbnail rounded">
                                            @else
                                                <small class="text-muted">Tidak ada sampul</small>
                                            @endif
                                        </td>
                                        <td>{{ $buku->judul }}</td>
                                        <td>{{ $buku->penulis }}</td>
                                        <td><span class="badge bg-info text-dark">{{ $buku->kategori ?? 'Fiksi' }}</span></td>
                                        <td>{{ 'Rp ' . number_format($buku->harga, 0, ',', '.') }}</td>
                                        <td>{{ $buku->tgl_terbit->format('d-m-Y') }}</td>
                                        <td>
                                            <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                            <form class="d-inline" method="POST" action="{{ route('buku.destroy', $buku->id) }}"
                                                  onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">Buku tidak ditemukan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        {{ $data_buku->links() }}
    </div>
</div>
@endsection
