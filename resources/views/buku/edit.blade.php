@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')
<div class="ed-form-container">
    <div class="ed-page-header">
        <h1 class="ed-page-title">Edit Buku</h1>
        <p class="ed-page-subtitle">{{ $buku->judul }}</p>
    </div>

    <div class="ed-panel p-4">
        <form method="POST" action="{{ route('buku.update', $buku->id) }}" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')
            @include('buku._form')
        </form>
    </div>
</div>
@endsection
