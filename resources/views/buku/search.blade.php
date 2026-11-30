@extends('layouts.app')

@section('title', 'Pencarian Buku')

@section('content')
<div class="ed-page-header d-flex justify-content-between align-items-end flex-wrap gap-3">
    <div>
        <h1 class="ed-page-title">Pencarian Buku</h1>
        @if ($kata_kunci)
            <p class="ed-page-subtitle">Kata kunci: &ldquo;{{ $kata_kunci }}&rdquo;</p>
        @endif
    </div>
    <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary">&larr; Daftar Buku</a>
</div>

<form action="{{ route('buku.search') }}" method="GET" class="row g-2 align-items-center mb-4">
    <div class="col-md-8">
        <input type="text" class="form-control" name="cari" placeholder="Cari judul atau penulis buku" value="{{ $kata_kunci }}">
    </div>
    <div class="col-md-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary">Cari</button>
        <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="ed-panel overflow-hidden">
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
                        <td class="text-muted">{{ $no + $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $buku->judul }}</td>
                        <td>{{ $buku->penulis }}</td>
                        <td class="ed-book-price text-nowrap">{{ 'Rp ' . number_format($buku->harga, 0, ',', '.') }}</td>
                        <td class="text-nowrap">{{ $buku->tgl_terbit->format('d-m-Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Data buku tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">{{ $data_buku->links() }}</div>
@endsection
