@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="card shadow-sm mb-4">
        <div class="card-header">Dashboard</div>
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <p class="mb-1">Selamat datang, <strong>{{ auth()->user()->name }}</strong>.</p>
                <p class="text-muted mb-0">Anda masuk sebagai <strong>{{ auth()->user()->level }}</strong>.</p>
            </div>
            <div>
                <a href="{{ route('buku.index') }}" class="btn btn-primary">Kelola Buku</a>
                @if (auth()->user()->level === 'admin')
                    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Manajemen User</a>
                @endif
            </div>
        </div>
    </div>

    {{-- Panel Notifikasi Pengguna Baru khusus Admin (BAB XIII Fitur 4 & 8) --}}
    @if (auth()->user()->level === 'admin')
        @php
            $unreadNotifications = auth()->user()->unreadNotifications;
            $allNotifications = auth()->user()->notifications()->take(10)->get();
        @endphp
        <div class="card shadow-sm mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>
                    Notifikasi Pendaftaran Pengguna Baru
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
            <div class="card-body">
                @forelse ($allNotifications as $notification)
                    <div class="d-flex justify-content-between align-items-start border-bottom py-2 {{ is_null($notification->read_at) ? 'bg-light px-2 rounded' : '' }}">
                        <div>
                            <div class="fw-semibold">
                                {{ $notification->data['name'] ?? 'Pengguna Baru' }}
                                <span class="text-muted fw-normal">({{ $notification->data['email'] ?? '-' }})</span>
                                @if (is_null($notification->read_at))
                                    <span class="badge bg-warning text-dark ms-1">Baru</span>
                                @endif
                            </div>
                            <div class="small text-secondary">
                                {{ $notification->data['message'] ?? 'Terdapat pengguna baru yang mendaftar melalui Google.' }}
                            </div>
                        </div>
                        <small class="text-muted">
                            {{ $notification->data['registered_at'] ?? $notification->created_at->format('d-m-Y H:i') }}
                        </small>
                    </div>
                @empty
                    <p class="text-muted mb-0">Belum ada notifikasi pendaftaran pengguna baru.</p>
                @endforelse
            </div>
        </div>
    @endif

    {{-- Koleksi Buku pada Dashboard (P11 §3.2.3) --}}
    <h4 class="fw-bold mb-3">Koleksi Buku</h4>
    <div class="row g-3">
        @forelse ($bukus ?? [] as $buku)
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
                    <div class="card-body">
                        <span class="badge bg-info text-dark mb-2">{{ $buku->kategori ?? 'Fiksi' }}</span>
                        <h6 class="card-title mb-1">{{ $buku->judul }}</h6>
                        <p class="text-muted small mb-1">{{ $buku->penulis }}</p>
                        <p class="fw-bold mb-0">{{ 'Rp ' . number_format($buku->harga, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-light text-center border">Belum ada koleksi buku.</div>
            </div>
        @endforelse
    </div>
@endsection
