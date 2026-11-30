# BAB XIII IMPLEMENTATION PLAN — Login SSO Google, Email, Notification & Queue

Tanggal Audit & Perencanaan: 2026-11-25
Proyek: **EloquentModel** (Laravel Framework `8.83.29`, PHP `8.1.10`, MySQL `8.0.30` — Laragon)

---

## 1. Hasil Audit Proyek Awal

Sebelum menulis kode implementasi BAB XIII, dilakukan pemeriksaan menyeluruh terhadap kondisi proyek `EloquentModel`:

| Komponen | Kondisi Saat Ini | Tindakan untuk BAB XIII |
|---|---|---|
| **Framework & PHP** | `laravel/framework` **v8.83.29**, PHP **8.1.10**, MySQL **8.0.30** | Dipertahankan tanpa upgrade. Seluruh kode Mailable (`build()`), Notification, Job, dan Migration ditulis menggunakan API Laravel 8. |
| **Laravel Socialite** | `laravel/socialite` **v5.31.0** sudah tercatat di `composer.json` dan `composer.lock` | Kompatibel dengan Laravel 8.83.29 dan PHP 8.1. Tidak perlu mengubah versi paket. |
| **Konfigurasi Google (`config/services.php` & `.env`)** | `config/services.php` sudah memiliki entri `'google'` (`client_id`, `client_secret`, `redirect` -> `GOOGLE_REDIRECT_URI`). `.env` sudah memiliki variabel `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, dan `GOOGLE_REDIRECT_URI`. | Dipertahankan tanpa menimpa kredensial di `.env`. Tambahkan variabel placeholder kosong `GOOGLE_*` dan konfigurasi Mailpit/Queue pada `.env.example`. |
| **Model `User` & Sistem Role** | Tabel `users` menggunakan kolom **`level`** (`'admin'` / `'user'`) dari Pertemuan 10, dengan `App\Http\Middleware\Admin` memeriksa `$request->user()->level === 'admin'`. Di `User.php` terdapat `'role'` di `$fillable` yang belum memiliki kolom di DB. | Manfaatkan kolom **`level`** yang sudah ada (jangan membuat kolom `role` duplikat). Bersihkan `'role'` dari `$fillable` dan sediakan accessor opsional `getRoleAttribute()` -> `$this->level` untuk kompatibilitas. |
| **Migration Kolom Google pada `users`** | Berkas `2026_11_23_031107_tambah_kolom_google_ke_users_table.php` sudah ada dan berstatus `Ran` (Batch 2), namun ketika diperiksa dengan `DESCRIBE users`, kolom `google_id` dan `avatar` **belum terbentuk** di tabel `users`, serta `password` masih `NOT NULL`. Selain itu `down()` merujuk kolom `role` yang tidak ada dan `->change()` tanpa `doctrine/dbal`. | Perbaiki isi `up()` dan `down()` pada berkas migration tersebut (tanpa membuat file duplikat) agar menambahkan `google_id` (`nullable()->unique()`), `avatar` (`nullable()`), dan membuat `password` `nullable` menggunakan SQL MySQL yang kompatibel tanpa bergantung pada `doctrine/dbal`, lalu terapkan ulang batch migration tersebut. |
| **Migration `notifications`** | Berkas `2026_11_23_033030_create_notifications_table.php` sudah ada dan tabel `notifications` sudah terbentuk di database. | Dipertahankan apa adanya (tidak membuat migration duplikat). |
| **Migration `jobs` & `failed_jobs`** | Tabel `failed_jobs` sudah ada (`2019_08_19_000000_create_failed_jobs_table.php`). Tabel **`jobs` belum tersedia**. | Buat migration `create_jobs_table` menggunakan struktur standar Laravel 8 (`php artisan queue:table`) dan jalankan `php artisan migrate`. |
| **Authentication & Route Login** | Laravel UI (`Auth::routes(['register' => false, 'reset' => false])`) di `routes/web.php` dan `resources/views/auth/login.blade.php` sudah berjalan. | Pertahankan login email & password. Tambahkan tombol **Login dengan Google** pada `auth/login.blade.php` serta route `/auth/google/redirect` dan `/auth/google/callback` dengan middleware `guest`. |
| **Layout Navbar & Dashboard** | `resources/views/layouts/app.blade.php` (Bootstrap 5.1.3) dan `HomeController@index` (`resources/views/home.blade.php`) sudah berjalan. | Tambahkan dropdown/badge notifikasi `unreadNotifications` khusus admin beserta tombol **Tandai Semua Dibaca** (`POST /notifications/baca-semua`) di navbar dan daftar notifikasi pengguna baru di dashboard admin. |
| **Mailpit (`127.0.0.1:1025` & `http://localhost:8025`)** | Konfigurasi `config/mail.php` siap untuk SMTP, namun binary `mailpit.exe` belum aktif pada port `1025`/`8025`. | Konfigurasikan `.env` & `.env.example` ke `127.0.0.1:1025`, periksa ketersediaan Mailpit, sediakan instruksi jelas jika binary belum terpasang, dan jangan mengklaim email tampil di Mailpit tanpa bukti koneksi nyata ke port `1025`/`8025`. |

---

## 2. Rencana Tahapan Implementasi

### Tahap 1 — Perbaikan Migration (`users`, `notifications`, `jobs`) & Model `User`
1. Perbaiki `database/migrations/2026_11_23_031107_tambah_kolom_google_ke_users_table.php`:
   - `up()`: tambahkan `google_id` (`string`, `nullable`, `unique`, `after('email')`), `avatar` (`string`, `nullable`, `after('google_id')`), dan ubah `password` menjadi `nullable`.
   - `down()`: hapus unique index & kolom `google_id`, `avatar`.
2. Buat migration `database/migrations/2026_11_25_000001_create_jobs_table.php` untuk antrean database (`QUEUE_CONNECTION=database`).
3. Jalankan migration dan verifikasi dengan `DESCRIBE users` dan `DESCRIBE jobs` tanpa menghapus data buku dan user yang sudah ada di database development `eloquentmodel`.
4. Perbarui `app/Models/User.php` (`$fillable` mencakup `google_id`, `avatar`, `email_verified_at`, `level`).

### Tahap 2 — Fitur 1 & 2: Login SSO Google (`GoogleController`) & Pembatasan Email Kampus (`@mail.ugm.ac.id`)
1. Buat `app/Http/Controllers/Auth/GoogleController.php` (atau `app/Http/Controllers/GoogleController.php` dengan alias route yang rapi):
   - `redirect()`: memanggil `Socialite::driver('google')->with(['hd' => 'mail.ugm.ac.id'])->redirect()`.
   - `callback(Request $request)`:
     - Tangani pembatalan / kegagalan OAuth dari Google (`try / catch`) → kembalikan ke `route('login')` dengan flash message error.
     - Ambil profil pengguna dari `Socialite::driver('google')->user()`.
     - **Validasi keamanan domain email (case-insensitive):** pastikan email berakhiran `@mail.ugm.ac.id` (`Str::endsWith(Str::lower($email), '@mail.ugm.ac.id')`). Jika tidak valid, tolak login, jangan buat akun, jangan kirim email apa pun, kembalikan ke `route('login')` dengan pesan error bahwa hanya email UGM (`@mail.ugm.ac.id`) yang diperbolehkan.
     - Cari user berdasarkan `google_id` atau `email`.
     - Jika belum ada (`$isNewUser = true`): buat user baru dengan `name`, `email`, `google_id`, `avatar`, `level = 'user'`, `email_verified_at = now()`, `password = null`.
     - Jika sudah ada (`$isNewUser = false`): perbarui `google_id`, `avatar`, dan `email_verified_at` (jika sebelumnya null) tanpa mengubah `level` atau `password` lama.
     - Login-kan user (`Auth::login($user)`), regenerasi session (`$request->session()->regenerate()`).
     - Jika `$isNewUser`: kirim `SelamatDatangMail` (via Queue) ke user baru dan kirim `UserBaruNotification` (via Queue, channel `mail` + `database`) ke seluruh user dengan `level === 'admin'`.
     - Untuk setiap login yang berhasil (baik user baru maupun user lama, serta login form biasa bila relevan, dengan guard anti-duplikasi callback): kirim `LoginBaruMail` (via Queue) memuat nama, email, waktu login aktual, dan alamat IP (`$request->ip()`).
     - Redirect ke `route('home')` (`/home`).

### Tahap 3 — Fitur 3, 5, 9: Mailable (`SelamatDatangMail` Markdown & `LoginBaruMail`)
1. Buat `app/Mail/SelamatDatangMail.php` yang mengimplementasikan `ShouldQueue` dan menggunakan metode `build()` (Laravel 8 API) dengan `->markdown('emails.selamat_datang')`.
2. Buat template Markdown Mailable `resources/views/emails/selamat_datang.blade.php` menggunakan komponen `@component('mail::message')` dan `@component('mail::button', ['url' => route('home')])`, memuat:
   - Nama pengguna
   - Alamat email pengguna
   - Informasi bahwa pengguna berhasil mendaftar menggunakan Google
   - Ucapan selamat datang
   - Tombol menuju Dashboard
3. Buat `app/Mail/LoginBaruMail.php` yang mengimplementasikan `ShouldQueue` dan menggunakan metode `build()` (Laravel 8 API) dengan `->markdown('emails.login_baru')` (atau view Blade email), memuat:
   - Nama pengguna
   - Email pengguna
   - Waktu login aktual (`$loginTime`)
   - Alamat IP saat login (`$ipAddress`)
4. Pastikan `LoginController` (login email/password biasa) juga mengirimkan `LoginBaruMail` melalui Queue ketika pengguna berhasil login (`authenticated(Request $request, $user)`), sehingga baik login Google maupun login form memenuhi aturan *"Email ini dikirim setiap kali pengguna berhasil login"*.

### Tahap 4 — Fitur 4 & 8: `UserBaruNotification`, Badge Navbar, & Tombol `Tandai Semua Dibaca`
1. Buat `app/Notifications/UserBaruNotification.php` yang mengimplementasikan `ShouldQueue`:
   - `via($notifiable)`: `['mail', 'database']`
   - `toMail($notifiable)`: `MailMessage` berisi informasi pengguna baru (nama, email, pesan pendaftaran via Google).
   - `toArray($notifiable)` / `toDatabase($notifiable)`: menyimpan `user_id`, `name`, `email`, `message`, dan `registered_at`.
2. Tambahkan method `bacaSemua(Request $request)` pada `HomeController` (dan alias di `DashboardController` jika diperlukan):
   - Memastikan user yang login adalah `admin`.
   - Memanggil `auth()->user()->unreadNotifications->markAsRead()`.
   - Mengembalikan redirect dengan flash message `success` (`Semua notifikasi telah ditandai sudah dibaca.`).
3. Perbarui `resources/views/layouts/app.blade.php`:
   - Untuk user dengan `level === 'admin'`, tampilkan menu/dropdown Notifikasi di navbar dengan badge jumlah `auth()->user()->unreadNotifications->count()`, daftar ringkas notifikasi belum dibaca, serta form `POST` (`@csrf`) dengan tombol **Tandai Semua Dibaca**.
4. Perbarui `resources/views/home.blade.php`:
   - Tampilkan panel notifikasi pengguna baru pada dashboard admin beserta tombol **Tandai Semua Dibaca**.
5. Perbarui `resources/views/auth/login.blade.php`:
   - Tampilkan alert `session('error')` jika ada penolakan login Google (mis. non-UGM atau dibatalkan).
   - Tambahkan tombol **Login dengan Google** yang mengarah ke `route('google.redirect')`.

### Tahap 5 — Fitur 6 & 7: Konfigurasi Queue Database, Worker, & Mailpit
1. Atur `.env` dan `.env.example` untuk `QUEUE_CONNECTION=database` dan SMTP Mailpit (`127.0.0.1:1025`, `MAIL_FROM_ADDRESS=no-reply@eloquentmodel.test`).
2. Pastikan `phpunit.xml` tetap terisolasi pada database testing `eloquentmodel_test`.
3. Uji antrean nyata pada tabel `jobs` dan proses dengan `php artisan queue:work --once` / `--stop-when-empty`.
4. Periksa ketersediaan Mailpit pada port `1025` dan `8025`.

### Tahap 6 — Pengujian Otomatis & Dokumentasi Akhir
1. Buat `tests/Feature/Bab13GoogleSsoEmailQueueTest.php` yang menguji seluruh skenario A (Google SSO), B (Email), C (Notification), dan D (Queue) menggunakan mocking `Socialite::driver('google')` yang kompatibel dengan Laravel 8 & Socialite 5 (`Mail::fake()`, `Notification::fake()`, serta pengujian antrean database nyata di tabel `jobs`).
2. Jalankan seluruh suite pengujian (`php artisan test`) untuk memastikan 86 tes lama + seluruh tes baru BAB XIII lulus 100%.
3. Tulis kelima dokumen yang diminta:
   - `docs/BAB13_IMPLEMENTATION_PLAN.md`
   - `docs/BAB13_IMPLEMENTATION_REPORT.md`
   - `docs/BAB13_TEST_PLAN.md`
   - `docs/BAB13_TEST_RESULTS.md`
   - `docs/BAB13_LARAVEL8_COMPATIBILITY.md`
