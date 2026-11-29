@component('mail::message')
# Halo, {{ $user->name }}

Akun Anda baru saja digunakan untuk masuk ke **Kolofon** ({{ config('app.name', 'EloquentModel') }}).

@component('mail::panel')
- **Nama:** {{ $user->name }}
- **Email:** {{ $user->email }}
- **Waktu Login:** {{ $loginTime }}
- **Alamat IP:** {{ $ipAddress }}
@endcomponent

@component('mail::button', ['url' => $dashboardUrl])
Buka Dashboard
@endcomponent

Salam,<br>
Kolofon
@endcomponent
