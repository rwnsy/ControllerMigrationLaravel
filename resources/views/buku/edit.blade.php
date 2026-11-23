@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')
    <h3 class="fw-bold mb-3">Edit Buku</h3>
    <div class="card shadow-sm"><div class="card-body">
        <form method="POST" action="{{ route('buku.update', $buku->id) }}" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')
            @include('buku._form')
        </form>
    </div></div>
@endsection
