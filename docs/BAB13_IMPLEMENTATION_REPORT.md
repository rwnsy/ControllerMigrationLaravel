# BAB XIII IMPLEMENTATION REPORT — Login SSO Google, Email, Notification & Queue

Tanggal Implementasi: 2026-11-25
Proyek: **EloquentModel** (Laravel Framework `8.83.29`, PHP `8.1.10`, MySQL `8.0.30` — Laragon)

---

## 1. Dependensi yang Dipasang & Versi

| Paket | Versi Terpasang (`composer.lock`) | Fungsi |
|---|---|---|
| `laravel/framework` | **v8.83.29** | Core framework (dipertahankan sesuai ketentuan proyek) |
| `laravel/socialite` | **v5.31.0** (`^5.31`) | Autentikasi OAuth 2.0 untuk Google Single Sign-On |
| `laravel/ui` | **v3.4.0** (`^3.4`) | Scaffolding autentikasi email/password & Bootstrap 5 |
| `guzzlehttp/guzzle` | **7.15.5** (`^7.0.1`) | HTTP client untuk pertukaran token OAuth Socialite |

---

## 2. Perubahan Migration & Skema Database

Seluruh migration diterapkan tanpa menghapus atau mereset data development di database `eloquentmodel`:

1. **`database/migrations/2026_11_23_031107_tambah_kolom_google_ke_users_table.php`**
   - Menambahkan kolom `google_id` (`VARCHAR(255) NULL UNIQUE`) setelah kolom `email`.
   - Menambahkan kolom `avatar` (`VARCHAR(255) NULL`) setelah kolom `google_id`.
   - Mengubah kolom `password` menjadi `VARCHAR(255) NULL` (`ALTER TABLE users MODIFY password VARCHAR(255) NULL`) agar akun yang dibuat melalui SSO Google tidak wajib memiliki password lokal, sedangkan akun lama dengan email & password tetap berjalan normal.
   - Memanfaatkan kolom **`level`** (`'admin'` / `'user'`) yang sudah ada sejak Pertemuan 10 tanpa membuat kolom `role` duplikat.
2. **`database/migrations/2026_11_23_033030_create_notifications_table.php`**
   - Membuat tabel `notifications` (`id` UUID primary key, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `timestamps`) untuk menyimpan notifikasi database admin.
3. **`database/migrations/2026_11_25_000001_create_jobs_table.php`**
   - Membuat tabel `jobs` (`id`, `queue`, `payload`, `attempts`, `reserved_at`, `available_at`, `created_at`) untuk mendukung driver antrean `QUEUE_CONNECTION=database`.
   - Tabel `failed_jobs` sudah tersedia melalui `2019_08_19_000000_create_failed_jobs_table.php`.

---

## 3. Konfigurasi Google OAuth & Mailpit

- **`config/services.php`**:
  ```php
  'google' => [
      'client_id' => env('GOOGLE_CLIENT_ID'),
      'client_secret' => env('GOOGLE_CLIENT_SECRET'),
      'redirect' => env('GOOGLE_REDIRECT_URI'),
  ],
  ```
- **`.env` & `.env.example`**:
  - Variabel OAuth: `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, dan `GOOGLE_REDIRECT_URI` dibaca dari `.env` (tidak pernah ditulis secara hardcode di source code, dan `.env` masuk ke `.gitignore`).
  - Konfigurasi Queue: `QUEUE_CONNECTION=database`.
  - Konfigurasi Mailpit SMTP:
    ```dotenv
    MAIL_MAILER=smtp
    MAIL_HOST=127.0.0.1
    MAIL_PORT=1025
    MAIL_USERNAME=null
    MAIL_PASSWORD=null
    MAIL_ENCRYPTION=null
    MAIL_FROM_ADDRESS=no-reply@eloquentmodel.test
    MAIL_FROM_NAME="${APP_NAME}"
    ```
  - Antarmuka web Mailpit aktif dan terverifikasi pada **`http://localhost:8025`**.

---

## 4. Implementasi Fitur BAB XIII

### Fitur 1 & 2 — Login SSO Google & Pembatasan Domain `@mail.ugm.ac.id`
- **Berkas:** `app/Http/Controllers/GoogleController.php`
- **`redirect()`**: mengarahkan pengguna ke halaman autentikasi Google dengan parameter petunjuk domain `Socialite::driver('google')->with(['hd' => 'mail.ugm.ac.id'])->redirect()`.
- **`callback(Request $request)`**:
  1. Menangani pembatalan (`?error=access_denied`) atau kegagalan pertukaran token OAuth (`try / catch`) dan mengembalikan pengguna ke halaman login dengan pesan error tanpa mengirim email.
  2. Mencegah pemrosesan callback ganda untuk authorization `code` yang sama dalam sesi yang sama (`last_google_oauth_code`).
  3. **Validasi keamanan domain email di sisi server (`isAllowedCampusEmail`)**: memeriksa format email dan memastikan bagian domain setelah `@` secara *case-insensitive* sama persis dengan `mail.ugm.ac.id` (`explode('@', Str::lower($email))[1] === 'mail.ugm.ac.id'`). Email non-UGM (mis. `@gmail.com`, `@ugm.ac.id`, atau `@fake.mail.ugm.ac.id`) ditolak sebelum pembuatan akun atau autentikasi.
  4. Mencari pengguna berdasarkan `google_id` atau `email` (*case-insensitive*). Jika belum ada (`$isNewUser = true`), membuat user baru dengan `level = 'user'`, `password = null`, dan `email_verified_at = now()`. Jika sudah ada, memperbarui `google_id` dan `avatar`.
  5. Mengautentikasi pengguna dengan `Auth::login($user)` dan meregenerasi session (`$request->session()->regenerate()`).

### Fitur 3 & 9 — Markdown Mailable `SelamatDatangMail` untuk Pengguna Baru
- **Berkas:** `app/Mail/SelamatDatangMail.php` & `resources/views/emails/selamat_datang.blade.php`
- Mengimplementasikan `ShouldQueue` dan menggunakan metode `build()` dengan `$this->markdown('emails.selamat_datang', [...])`.
- Hanya dikirim ketika `$isNewUser === true` melalui `Mail::to($user->email)->queue(new SelamatDatangMail($user))`.
- Template Markdown menggunakan `@component('mail::message')`, `@component('mail::panel')`, dan `@component('mail::button', ['url' => $dashboardUrl])`, memuat nama pengguna, alamat email, informasi pendaftaran via Google, ucapan selamat datang, dan tombol menuju Dashboard.

### Fitur 4 & 8 — `UserBaruNotification`, Badge Navbar, & Tombol `Tandai Semua Dibaca`
- **Berkas:** `app/Notifications/UserBaruNotification.php`, `app/Http/Controllers/HomeController.php`, `app/Http/Controllers/DashboardController.php`, `resources/views/layouts/app.blade.php`, dan `resources/views/home.blade.php`.
- `UserBaruNotification` mengimplementasikan `ShouldQueue` dan menggunakan dua channel: `['mail', 'database']`.
- Dikirim hanya kepada akun dengan `level === 'admin'` (`User::where('level', 'admin')->get()`).
- Pada navbar (`layouts/app.blade.php`), admin melihat dropdown **Notifikasi** dengan badge `#navbar-notif-badge` berisi `auth()->user()->unreadNotifications->count()` dan tombol **Tandai Semua Dibaca** (`POST /notifikasi/baca-semua` dengan `@csrf`).
- Pada dashboard (`home.blade.php`), admin melihat kartu **Notifikasi Pendaftaran Pengguna Baru** beserta daftar pengguna baru dan tombol **Tandai Semua Dibaca**.
- Method `bacaSemua(Request $request)` menandai seluruh `unreadNotifications` sebagai sudah dibaca (`markAsRead()`), membersihkan cache relasi pada model user, dan menampilkan flash message keberhasilan.

### Fitur 5 — `LoginBaruMail` melalui Queue untuk Setiap Login Berhasil
- **Berkas:** `app/Mail/LoginBaruMail.php`, `resources/views/emails/login_baru.blade.php`, `app/Http/Controllers/GoogleController.php`, dan `app/Http/Controllers/Auth/LoginController.php`.
- Mengimplementasikan `ShouldQueue` dan dikirim melalui `Mail::to($user->email)->queue(new LoginBaruMail($user, $loginTime, $ipAddress))` setiap kali login berhasil (baik melalui Google SSO maupun melalui form email & password).
- Memuat nama pengguna, alamat email, waktu login aktual (`d-m-Y H:i:s`), dan alamat IP dari `$request->ip()`.

---

## 5. Struktur Route & Middleware (`routes/web.php`)

| Method | URI | Nama Route | Controller@Method | Middleware |
|---|---|---|---|---|
| `GET` | `/auth/google` | `google.redirect` | `GoogleController@redirect` | `web, guest` |
| `GET` | `/auth/google/redirect` | `auth.google` | `GoogleController@redirect` | `web, guest` |
| `GET` | `/auth/google/callback` | `google.callback` | `GoogleController@callback` | `web, guest` |
| `GET` | `/login` | `login` | `Auth\LoginController@showLoginForm` | `web, guest` |
| `POST` | `/login` | — | `Auth\LoginController@login` | `web, guest` |
| `POST` | `/logout` | `logout` | `Auth\LoginController@logout` | `web` |
| `GET` | `/home` | `home` | `HomeController@index` | `web, auth` |
| `POST` | `/notifikasi/baca-semua` | `notifikasi.baca-semua` | `DashboardController@bacaSemua` | `web, auth, admin` |
