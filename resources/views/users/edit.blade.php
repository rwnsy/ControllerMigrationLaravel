@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
    <h3 class="fw-bold mb-3">Edit User</h3>
    <div class="card shadow-sm"><div class="card-body">
        <form method="POST" action="{{ route('users.update', $user->id) }}" novalidate>
            @csrf
            @method('PUT')
            @include('users._form')
        </form>
    </div></div>
@endsection
