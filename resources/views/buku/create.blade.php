@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')
    <h3 class="fw-bold mb-3">Tambah Buku</h3>
    <div class="card shadow-sm"><div class="card-body">
        <form method="POST" action="{{ route('buku.store') }}" enctype="multipart/form-data" novalidate>
            @csrf
            @include('buku._form')
        </form>
    </div></div>
@endsection
