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
    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $user->name ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
           value="{{ old('email', $user->email ?? '') }}" required>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-7">
        <label for="password" class="form-label">Password</label>
        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror"
               autocomplete="new-password" {{ isset($user) ? '' : 'required' }}>
        @isset($user)
            <small class="text-muted d-block mt-1">Kosongkan jika tidak ingin mengganti password.</small>
        @endisset
    </div>
    <div class="col-md-5">
        <label for="level" class="form-label">Level Akses</label>
        <select name="level" id="level" class="form-select @error('level') is-invalid @enderror" required>
            @foreach (['user', 'admin'] as $lv)
                <option value="{{ $lv }}" {{ old('level', $user->level ?? 'user') === $lv ? 'selected' : '' }}>{{ $lv }}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="d-flex gap-2 pt-2 border-top">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
</div>
