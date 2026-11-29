@extends('layouts.app')

@section('title', 'Katalog & Arsip Buku')

@section('content')
<div class="py-4">
    <div class="ed-panel p-4 p-md-5 mb-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="ed-ledger-label mb-2">Katalog &amp; Arsip Buku</span>
                <h1 class="ed-serif fw-bold mb-3" style="font-size: 2.1rem;">Kolofon</h1>
                <p class="text-secondary mb-4" style="max-width: 580px; font-size: 1rem;">
                    Pencatatan data terbitan buku, harga, tanggal terbit, sampul, serta dokumentasi foto fisik buku dalam satu arsip yang rapi.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('buku.list') }}" class="btn btn-primary">Telusuri Katalog Buku</a>
                    @auth
                        <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary">Kelola Daftar Buku</a>
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-secondary">Masuk Pengelola</a>
                    @endauth
                </div>
            </div>
            <div class="col-lg-4 border-start-lg ps-lg-4">
                <div class="small text-secondary">
                    <div class="mb-2"><strong class="text-dark d-block">Katalog Terbuka</strong>Telusuri buku berdasarkan judul, penulis, atau kategori Fiksi dan Nonfiksi.</div>
                    <div class="mb-2"><strong class="text-dark d-block">Dokumentasi Fisik</strong>Setiap judul memiliki halaman detail berbasis slug beserta galeri foto buku.</div>
                    <div><strong class="text-dark d-block">Akses Kampus</strong>Mendukung akun pengelola dan Single Sign-On email UGM (<code>@mail.ugm.ac.id</code>).</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
