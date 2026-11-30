# BAB XIII TEST PLAN — Rencana Pengujian Otomatis dan Manual

Proyek: **EloquentModel** (Laravel `8.83.29`, PHP `8.1.10`, MySQL `8.0.30`)
Database Testing Otomatis: `eloquentmodel_test` (terpisah dari database development `eloquentmodel`)

---

## 1. Rencana Pengujian Otomatis (PHPUnit — `tests/Feature/Bab13GoogleSsoEmailQueueTest.php`)

### A. Skenario Google SSO & Pembatasan Domain Kampus (`@mail.ugm.ac.id`)
| ID Tes | Skenario | Kondisi Awal | Ekspektasi Hasil |
|---|---|---|---|
| **TC-A01** | Tampilan halaman login | Guest mengakses `GET /login` | Form login email/password tetap ada, tombol **Login dengan Google** (`route('google.redirect')`) dan informasi `@mail.ugm.ac.id` tampil. |
| **TC-A02** | Redirect OAuth Google dengan parameter `hd` | Guest mengakses `GET /auth/google` | HTTP 302 redirect ke `accounts.google.com` dengan query string `hd=mail.ugm.ac.id`. |
| **TC-A03** | Pendaftaran otomatis user UGM baru & regenerasi session | Email `ridho.ridwansyah@mail.ugm.ac.id` belum ada di DB | Record baru dibuat di `users` (`level='user'`, `google_id` terisi, `password=null`, `email_verified_at` terisi), user login, session ID berubah (diregenerasi), redirect ke `/home`. |
| **TC-A04** | Validasi domain UGM *case-insensitive* | Email `Mahasiswa.Uji@MAIL.UGM.AC.ID` | Validasi domain lolos, email disimpan dalam huruf kecil, user berhasil login. |
| **TC-A05** | Penolakan email non-UGM | Email `pengguna@gmail.com`, `mahasiswa@ugm.ac.id`, `palsu@fake.mail.ugm.ac.id` | Ditolak sebelum membuat akun, user tetap `guest`, tidak ada email/notifikasi dikirim, redirect ke `/login` dengan pesan error. |
| **TC-A06** | Login ulang user lama tanpa duplikasi | User `lama@mail.ugm.ac.id` sudah ada di DB | Tidak ada user baru dibuat (`User::count()` tetap), `google_id` & `avatar` diperbarui, user berhasil login. |
| **TC-A07** | Pembatalan login atau kegagalan callback OAuth | Callback menerima `?error=access_denied` atau exception OAuth | User tetap `guest`, tidak ada email dikirim, redirect ke `/login` dengan pesan error. |

### B. Skenario Email (`SelamatDatangMail` Markdown & `LoginBaruMail`)
| ID Tes | Skenario | Kondisi Awal | Ekspektasi Hasil |
|---|---|---|---|
| **TC-B01** | Pengiriman `SelamatDatangMail` (Markdown) untuk user baru | User baru login pertama kali via Google | `SelamatDatangMail` masuk antrean (`Mail::assertQueued`), HTML hasil render Markdown memuat nama, email, informasi Google, ucapan selamat datang, dan tombol dashboard. |
| **TC-B02** | User lama tidak menerima `SelamatDatangMail` | User lama login kembali via Google | `SelamatDatangMail` **tidak** diantrekan (`Mail::assertNotQueued`), hanya `LoginBaruMail` yang diantrekan. |
| **TC-B03** | Pengiriman & isi `LoginBaruMail` | User berhasil login dari IP `203.0.113.45` | `LoginBaruMail` masuk antrean dan memuat nama, email, waktu login aktual, serta IP `203.0.113.45`. |
| **TC-B04** | Pencegahan email ganda pada callback duplikat | Callback dipanggil ulang dengan `code` OAuth yang sama | `LoginBaruMail` hanya dikirim 1 kali. |

### C. Skenario Notification Admin & Badge Navbar
| ID Tes | Skenario | Kondisi Awal | Ekspektasi Hasil |
|---|---|---|---|
| **TC-C01** | Pengiriman `UserBaruNotification` hanya ke Admin | Ada 2 akun `admin` dan 1 akun `user` biasa; user baru mendaftar via Google | `UserBaruNotification` (channel `mail` & `database`, `ShouldQueue`) dikirim ke kedua `admin`, dan **tidak** dikirim ke `user` biasa. |
| **TC-C02** | Tampilan badge `unreadNotifications` & tombol `Tandai Semua Dibaca` | Admin memiliki 1 notifikasi belum dibaca di tabel `notifications` | Navbar menampilkan badge `#navbar-notif-badge` berisi `1`; user biasa ditolak **403** pada `POST /notifikasi/baca-semua`; saat admin menekan `Tandai Semua Dibaca`, jumlah unread menjadi `0`, badge menjadi `0`, dan pesan sukses tampil. |

### D. Skenario Queue Database & Worker
| ID Tes | Skenario | Kondisi Awal | Ekspektasi Hasil |
|---|---|---|---|
| **TC-D01** | Penyimpanan Job di tabel `jobs` & pemrosesan oleh `queue:work` | `queue.default = database` | Saat user baru login via Google, job tersimpan di tabel `jobs` (tidak dikirim sinkron); setelah `php artisan queue:work --stop-when-empty` dijalankan, tabel `jobs` menjadi `0` dan notifikasi tersimpan di tabel `notifications`. |
| **TC-D02** | Pemeriksaan Job gagal pada `failed_jobs` | Terdapat job gagal di tabel `failed_jobs` | Perintah `php artisan queue:failed` menampilkan UUID dan informasi job yang gagal. |

---

## 2. Langkah Pengujian Manual (End-to-End di Laragon)

1. **Persiapan Kredensial & Layanan:**
   - Pastikan MySQL berjalan di Laragon.
   - Pastikan Mailpit berjalan pada SMTP `127.0.0.1:1025` dan Web UI `http://localhost:8025`.
   - Pastikan `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, dan `GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback` sudah terisi di `.env`.
2. **Menjalankan Server Aplikasi & Queue Worker:**
   - Terminal 1 (Server Web):
     ```powershell
     php artisan serve
     ```
   - Terminal 2 (Queue Worker):
     ```powershell
     php artisan queue:work
     ```
3. **Uji Login dengan Email Non-UGM:**
   - Buka `http://localhost:8000/login`, klik **Login dengan Google**.
   - Pilih akun Google pribadi (`@gmail.com`).
   - Pastikan sistem menolak login, mengembalikan ke `/login`, dan menampilkan pesan merah: *"Akses ditolak. Hanya email UGM (@mail.ugm.ac.id) yang diperbolehkan untuk login."*
4. **Uji Login dengan Email Kampus UGM (`@mail.ugm.ac.id`):**
   - Klik **Login dengan Google**, pilih akun `@mail.ugm.ac.id`.
   - Pastikan berhasil masuk ke `/home`.
   - Periksa Terminal 2 (`php artisan queue:work`): pastikan terlihat log pemrosesan `SelamatDatangMail`, `UserBaruNotification`, dan `LoginBaruMail`.
5. **Verifikasi Email di Mailpit:**
   - Buka `http://localhost:8025`.
   - Pastikan terdapat 3 email yang masuk:
     1. **Selamat Datang di ...** (Markdown Mailable untuk pengguna baru).
     2. **Notifikasi Admin: Pengguna Baru Mendaftar via Google** (dikirim ke `admin@example.test`).
     3. **Informasi Login Baru - ...** (memuat nama, email, waktu login, dan alamat IP).
6. **Verifikasi Notifikasi Database & Badge Navbar Admin:**
   - Logout dari akun mahasiswa, lalu login menggunakan akun Admin (`admin@example.test` / `password`).
   - Periksa navbar kanan atas: menu **Notifikasi** menampilkan badge merah berisi angka jumlah notifikasi belum dibaca.
   - Periksa halaman Dashboard (`/home`): kartu **Notifikasi Pendaftaran Pengguna Baru** menampilkan nama dan email pengguna Google yang baru mendaftar.
   - Klik tombol **Tandai Semua Dibaca**: pastikan muncul pesan hijau *"Semua notifikasi berhasil ditandai sudah dibaca."* dan angka pada badge navbar berubah menjadi `0`.
