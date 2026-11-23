@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
    <h3 class="fw-bold mb-3">Tambah User</h3>
    <div class="card shadow-sm"><div class="card-body">
        <form method="POST" action="{{ route('users.store') }}" novalidate>
            @csrf
            @include('users._form')
        </form>
    </div></div>
@endsection
