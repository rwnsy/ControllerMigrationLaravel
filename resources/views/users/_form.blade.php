@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="mb-3">
    <label for="name" class="form-label">Nama</label>
    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $user->name ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $user->email ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="password" class="form-label">Password</label>
    <input type="password" name="password" id="password" class="form-control" autocomplete="new-password"
           {{ isset($user) ? '' : 'required' }}>
    @isset($user)
        <small class="text-muted">Kosongkan jika tidak ingin mengganti password.</small>
    @endisset
</div>

<div class="mb-3">
    <label for="level" class="form-label">Level</label>
    <select name="level" id="level" class="form-select" required>
        @foreach (['user', 'admin'] as $lv)
            <option value="{{ $lv }}" {{ old('level', $user->level ?? 'user') === $lv ? 'selected' : '' }}>{{ $lv }}</option>
        @endforeach
    </select>
</div>

<button type="submit" class="btn btn-primary">Simpan</button>
<a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
