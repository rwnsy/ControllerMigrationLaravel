@extends('layouts.app')

@section('title', 'Manajemen User')

@section('content')
    <div class="ed-page-header d-flex justify-content-between align-items-end flex-wrap gap-3">
        <div>
            <h1 class="ed-page-title">Manajemen User</h1>
            <p class="ed-page-subtitle">Daftar akun pengelola dan hak aksesnya.</p>
        </div>
        <a href="{{ route('users.create') }}" class="btn btn-primary">+ Tambah User</a>
    </div>

    <div class="ed-panel overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Level</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td class="text-muted">{{ $users->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="ed-badge {{ $user->level === 'admin' ? 'ed-badge-admin' : 'ed-badge-user' }}">{{ $user->level }}</span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm ed-action-edit">Edit</a>
                                    <form class="d-inline" method="POST" action="{{ route('users.destroy', $user->id) }}"
                                          onsubmit="return confirm('Hapus akun pengguna ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm ed-action-delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada pengguna.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $users->links() }}</div>
@endsection
