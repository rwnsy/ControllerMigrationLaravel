@extends('layouts.plain')

@section('title', 'Tambah Buku')
@section('heading', 'Tambah Buku')

@section('content')
    <form method="POST" action="{{ route('buku.store') }}" novalidate>
        @csrf
        @include('buku._form')
    </form>
@endsection
