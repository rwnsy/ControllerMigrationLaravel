@extends('layouts.plain')

@section('title', 'Edit Buku')
@section('heading', 'Edit Buku')

@section('content')
    <form method="POST" action="{{ route('buku.update', $buku->id) }}" novalidate>
        @csrf
        @method('PUT')
        @include('buku._form')
    </form>
@endsection
