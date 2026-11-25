@component('mail::message')
# Halo, {{ $user->name }}!

Kami mendeteksi aktivitas **login baru** pada akun **{{ config('app.name', 'EloquentModel') }}** Anda.

@component('mail::panel')
**Detail Aktivitas Login:**
- **Nama Pengguna:** {{ $user->name }}
- **Alamat Email:** {{ $user->email }}
- **Waktu Login:** {{ $loginTime }}
- **Alamat IP:** {{ $ipAddress }}
@endcomponent

Apabila aktivitas login ini memang dilakukan oleh Anda, Anda dapat mengabaikan email pemberitahuan ini.

@component('mail::button', ['url' => $dashboardUrl])
Menuju Dashboard
@endcomponent

Salam,<br>
{{ config('app.name', 'EloquentModel') }}
@endcomponent
