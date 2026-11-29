@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')
<div class="ed-form-container">
    <div class="ed-page-header">
        <h1 class="ed-page-title">Tambah Buku</h1>
        <p class="ed-page-subtitle">Catat judul baru ke dalam daftar koleksi buku.</p>
    </div>

    <div class="ed-panel p-4">
        <form method="POST" action="{{ route('buku.store') }}" enctype="multipart/form-data" novalidate>
            @csrf
            @include('buku._form')
        </form>
    </div>
</div>
@endsection
