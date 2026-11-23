@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">Dashboard</div>
        <div class="card-body">
            <p class="mb-1">Selamat datang, <strong>{{ auth()->user()->name }}</strong>.</p>
            <p class="text-muted mb-3">Anda masuk sebagai <strong>{{ auth()->user()->level }}</strong>.</p>
            <a href="{{ route('buku.index') }}" class="btn btn-primary">Kelola Buku</a>
            @if (auth()->user()->level === 'admin')
                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Manajemen User</a>
            @endif
        </div>
    </div>
@endsection
