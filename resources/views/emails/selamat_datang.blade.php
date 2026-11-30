@component('mail::message')
# Halo, {{ $user->name }}

Selamat datang di **Kolofon** ({{ config('app.name', 'EloquentModel') }}). Akun Anda telah terdaftar melalui login Google kampus.

@component('mail::panel')
- **Nama:** {{ $user->name }}
- **Email:** {{ $user->email }}
- **Pendaftaran:** Google (SSO UGM)
@endcomponent

Anda dapat langsung mengakses katalog dan daftar buku melalui tautan di bawah ini.

@component('mail::button', ['url' => $dashboardUrl])
Buka Dashboard
@endcomponent

Salam,<br>
Kolofon
@endcomponent
