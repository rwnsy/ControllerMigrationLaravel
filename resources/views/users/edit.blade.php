@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="ed-form-container">
    <div class="ed-page-header">
        <h1 class="ed-page-title">Edit User</h1>
        <p class="ed-page-subtitle">Perbarui informasi akun atau level akses pengguna.</p>
    </div>

    <div class="ed-panel p-4">
        <form method="POST" action="{{ route('users.update', $user->id) }}" novalidate>
            @csrf
            @method('PUT')
            @include('users._form')
        </form>
    </div>
</div>
@endsection
