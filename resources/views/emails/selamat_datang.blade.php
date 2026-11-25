@component('mail::message')
# Selamat Datang, {{ $user->name }}!

Terima kasih telah bergabung di **{{ config('app.name', 'EloquentModel') }}**.
Akun Anda telah **berhasil didaftarkan menggunakan layanan Single Sign-On (SSO) Google**.

@component('mail::panel')
**Informasi Akun Anda:**
- **Nama Pengguna:** {{ $user->name }}
- **Alamat Email:** {{ $user->email }}
- **Metode Pendaftaran:** Login dengan Google (SSO UGM)
@endcomponent

Selamat datang di aplikasi pengelolaan data buku **{{ config('app.name', 'EloquentModel') }}**. Anda kini dapat mengakses dashboard dan menjelajahi koleksi buku menggunakan akun Google kampus Anda.

@component('mail::button', ['url' => $dashboardUrl])
Buka Dashboard
@endcomponent

Terima kasih,<br>
{{ config('app.name', 'EloquentModel') }}
@endcomponent
