@extends('layouts.plain')

@section('title', 'Pencarian Buku')
@section('heading', 'Pencarian Buku')

@section('content')
    <form action="{{ route('buku.search') }}" method="GET">
        <input type="text" name="cari" placeholder="Cari judul atau penulis buku" value="{{ $kata_kunci }}">
        <button type="submit">Cari</button>
        <a href="{{ route('buku.index') }}">Reset</a>
    </form>

    <table>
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
                    <td colspan="5">Data buku tidak ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $data_buku->links() }}
@endsection
