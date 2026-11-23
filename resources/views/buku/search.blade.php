@extends('layouts.app')

@section('title', 'Pencarian Buku')

@section('content')
<h3 class="fw-bold mb-3">Pencarian Buku</h3>

<form action="{{ route('buku.search') }}" method="GET" class="row g-2 mb-3">
    <div class="col-md-6">
        <input type="text" class="form-control" name="cari" placeholder="Cari judul atau penulis buku" value="{{ $kata_kunci }}">
    </div>
    <div class="col-md-6">
        <button type="submit" class="btn btn-primary">Cari</button>
        <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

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
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Data buku tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $data_buku->links() }}</div>
@endsection
