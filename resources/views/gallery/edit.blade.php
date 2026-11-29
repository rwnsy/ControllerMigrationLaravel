@extends('layouts.app')

@section('title', 'Edit Foto Galeri')

@section('content')
<div class="ed-form-container">
    <div class="ed-page-header">
        <h1 class="ed-page-title">Edit Foto Galeri</h1>
        <p class="ed-page-subtitle">{{ $gallery->title }}</p>
    </div>

    <div class="ed-panel p-4">
        <form action="{{ route('gallery.update', $gallery->id) }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')
            @include('gallery._form')
        </form>
    </div>
</div>
@endsection
