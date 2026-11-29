@extends('layouts.app')

@section('title', 'Unggah Foto Galeri')

@section('content')
<div class="ed-form-container">
    <div class="ed-page-header">
        <h1 class="ed-page-title">Unggah Foto Galeri</h1>
    </div>

    <div class="ed-panel p-4">
        <form action="{{ route('gallery.store') }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @include('gallery._form')
        </form>
    </div>
</div>
@endsection
