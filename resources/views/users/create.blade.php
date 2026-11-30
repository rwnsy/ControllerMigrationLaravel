@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
<div class="ed-form-container">
    <div class="ed-page-header">
        <h1 class="ed-page-title">Tambah User</h1>
    </div>

    <div class="ed-panel p-4">
        <form method="POST" action="{{ route('users.store') }}" novalidate>
            @csrf
            @include('users._form')
        </form>
    </div>
</div>
@endsection
