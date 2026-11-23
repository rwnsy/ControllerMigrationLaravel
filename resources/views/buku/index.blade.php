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

    <div class="col-12">
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Harga</th>
                            <th>Tanggal Terbit</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data_buku as $buku)
                            <tr>
                                <td>{{ $no + $loop->iteration }}</td>
                                <td>{{ $buku->judul }}</td>
                                <td>{{ $buku->penulis }}</td>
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
                                <td colspan="6" class="text-center">Buku tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12">
        {{ $data_buku->links() }}
    </div>
</div>
@endsection
