@extends('layouts.plain')

@section('title', 'Daftar Buku')
@section('heading', 'Daftar Buku')

@section('content')
    <div>
        <div class="statistik-item"><strong>Total Buku</strong> {{ $jumlah_buku }} buku</div>
        <div class="statistik-item"><strong>Total Harga</strong> {{ 'Rp ' . number_format($total_harga, 0, ',', '.') }}</div>
        <div class="statistik-item"><strong>Harga Tertinggi</strong> {{ 'Rp ' . number_format($harga_tertinggi, 0, ',', '.') }}</div>
        <div class="statistik-item"><strong>Harga Terendah</strong> {{ 'Rp ' . number_format($harga_terendah, 0, ',', '.') }}</div>
    </div>

    <form method="GET" action="{{ route('buku.index') }}">
        <label for="cari" style="display:inline">Cari judul:</label>
        <input type="text" id="cari" name="cari" value="{{ $kata_kunci }}" placeholder="Masukkan judul buku">

        <label for="penulis" style="display:inline">Penulis:</label>
        <select id="penulis" name="penulis" onchange="this.form.submit()">
            <option value="">Semua Penulis</option>
            @foreach ($daftar_penulis as $penulis)
                <option value="{{ $penulis }}" {{ $nama_penulis === $penulis ? 'selected' : '' }}>
                    {{ $penulis }}
                </option>
            @endforeach
        </select>

        <button type="submit">Cari</button>
        <a href="{{ route('buku.index') }}">Reset</a>
    </form>

    <p>
        <a href="{{ route('buku.create') }}">+ Tambah Buku</a> |
        <a href="{{ route('buku.search') }}">Pencarian judul/penulis</a>
    </p>

    <table>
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
                        <a href="{{ route('buku.edit', $buku->id) }}">Edit</a>
                        <form class="inline" method="POST" action="{{ route('buku.destroy', $buku->id) }}"
                              onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Buku tidak ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div>
        {{ $data_buku->links() }}
    </div>
@endsection
