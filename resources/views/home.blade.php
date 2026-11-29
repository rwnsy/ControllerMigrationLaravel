@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="ed-page-header d-flex justify-content-between align-items-end flex-wrap gap-3">
        <div>
            <h1 class="ed-page-title">Dashboard</h1>
            <p class="ed-page-subtitle">
                {{ auth()->user()->name }}
                <span class="ed-badge {{ auth()->user()->level === 'admin' ? 'ed-badge-admin' : 'ed-badge-user' }} ms-1">{{ auth()->user()->level }}</span>
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('buku.create') }}" class="btn btn-primary">+ Tambah Buku</a>
            <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary">Kelola Buku</a>
            @if (auth()->user()->level === 'admin')
                <a href="{{ route('gallery.create') }}" class="btn btn-outline-secondary">Unggah Foto</a>
                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Manajemen User</a>
            @endif
        </div>
    </div>

    @isset($ringkasan)
        <div class="ed-ledger mb-4">
            <div class="ed-ledger-item">
                <span class="ed-ledger-label">Total Koleksi</span>
                <span class="ed-ledger-value">{{ $ringkasan['total_buku'] }} judul</span>
            </div>
            <div class="ed-ledger-item">
                <span class="ed-ledger-label">Kategori Fiksi</span>
                <span class="ed-ledger-value">{{ $ringkasan['total_fiksi'] }} judul</span>
            </div>
            <div class="ed-ledger-item">
                <span class="ed-ledger-label">Kategori Nonfiksi</span>
                <span class="ed-ledger-value">{{ $ringkasan['total_nonfiksi'] }} judul</span>
            </div>
            <div class="ed-ledger-item">
                <span class="ed-ledger-label">Foto Galeri</span>
                <span class="ed-ledger-value">{{ $ringkasan['total_foto'] }} foto</span>
            </div>
        </div>
    @endisset

    {{-- Panel Notifikasi Pengguna Baru khusus Admin (BAB XIII Fitur 4 & 8) --}}
    @if (auth()->user()->level === 'admin')
        @php
            $unreadNotifications = auth()->user()->unreadNotifications;
            $allNotifications = auth()->user()->notifications()->take(10)->get();
        @endphp
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>
                    Notifikasi Pendaftaran Pengguna
                    <span class="badge {{ $unreadNotifications->count() > 0 ? 'bg-danger' : 'bg-secondary' }} ms-1">
                        {{ $unreadNotifications->count() }} belum dibaca
                    </span>
                </span>
                @if ($unreadNotifications->count() > 0)
                    <form action="{{ route('notifikasi.baca-semua') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-primary">
                            Tandai Semua Dibaca
                        </button>
                    </form>
                @endif
            </div>
            <div class="card-body py-2">
                @forelse ($allNotifications as $notification)
                    <div class="d-flex justify-content-between align-items-start border-bottom py-2 {{ is_null($notification->read_at) ? 'px-2 rounded' : '' }}"
                         style="{{ is_null($notification->read_at) ? 'background-color: var(--ed-surface-subtle);' : '' }}">
                        <div>
                            <div class="fw-semibold">
                                {{ $notification->data['name'] ?? 'Pengguna Baru' }}
                                <span class="text-muted fw-normal">({{ $notification->data['email'] ?? '-' }})</span>
                                @if (is_null($notification->read_at))
                                    <span class="ed-badge ed-badge-admin ms-1">Baru</span>
                                @endif
                            </div>
                            <div class="small text-secondary">
                                {{ $notification->data['message'] ?? 'Akun baru terdaftar melalui Google.' }}
                            </div>
                        </div>
                        <small class="text-muted">
                            {{ $notification->data['registered_at'] ?? $notification->created_at->format('d-m-Y H:i') }}
                        </small>
                    </div>
                @empty
                    <p class="text-muted small my-2">Belum ada notifikasi pendaftaran pengguna baru.</p>
                @endforelse
            </div>
        </div>
    @endif

    {{-- Koleksi Buku Terbaru pada Dashboard (P11 §3.2.3) --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="ed-serif fw-bold h5 mb-0">Koleksi Buku</h2>
        <a href="{{ route('buku.list') }}" class="small">Lihat semua di Katalog &rarr;</a>
    </div>

    <div class="row g-3">
        @forelse ($bukus ?? [] as $buku)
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
                        <h3 class="ed-book-title">{{ $buku->judul }}</h3>
                        <p class="ed-book-author mb-2">{{ $buku->penulis }}</p>
                        @if ($buku->buku_seo)
                            <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                                <a href="{{ route('galeri.buku', $buku->buku_seo) }}" class="small">Detail</a>
                                <a href="{{ route('buku.edit', $buku->id) }}" class="small text-secondary">Edit</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="ed-panel p-4 text-center text-muted">Belum ada koleksi buku.</div>
            </div>
        @endforelse
    </div>
@endsection
