# BAB XIII TEST RESULTS — Hasil Pengujian Nyata

Tanggal Eksekusi: 2026-11-25
Lingkungan: Windows (Laragon), PHP `8.1.10`, MySQL `8.0.30`, Laravel Framework `8.83.29`, Mailpit `v1.31.0` (`127.0.0.1:1025` / `http://localhost:8025`).

---

## 1. Hasil Pengujian Otomatis PHPUnit (`php artisan test`)

Seluruh pengujian otomatis dijalankan terhadap database MySQL terpisah **`eloquentmodel_test`** tanpa mengubah data pada database development `eloquentmodel`.

- **Perintah:** `php artisan test`
- **Total Suite:** **101 passed, 0 failed** (waktu eksekusi: `8.42s`)
  - **86 tes** fitur Pertemuan 5 s.d. Pertemuan 12 (`BukuTest`, `AuthTest`, `AksesTest`, `SampulKategoriTest`, `GalleryTest`, `SeoDetailBukuTest`, `ExampleTest`): **86 passed** (tidak ada regresi).
  - **15 tes** fitur BAB XIII (`Tests\Feature\Bab13GoogleSsoEmailQueueTest`): **15 passed**.

### Rincian Hasil `Bab13GoogleSsoEmailQueueTest`:

| # | Nama Test Method | Kategori | Status |
|---|---|---|---|
| 1 | `test_halaman_login_menampilkan_tombol_login_dengan_google_dan_tetap_mempertahankan_form_email_password` | Google SSO & UI | **PASS** |
| 2 | `test_redirect_google_mengarahkan_ke_halaman_oauth_google_dengan_parameter_hd_mail_ugm_ac_id` | Google SSO (`hd`) | **PASS** |
| 3 | `test_login_google_dengan_email_ugm_baru_berhasil_membuat_user_dan_regenerasi_session` | Google SSO | **PASS** |
| 4 | `test_login_google_dengan_email_ugm_huruf_besar_kecil_berhasil_case_insensitive` | Domain Validation | **PASS** |
| 5 | `test_login_google_dengan_email_non_ugm_ditolak_tanpa_membuat_akun_dan_tanpa_email` | Domain Validation | **PASS** |
| 6 | `test_user_lama_dapat_login_kembali_tanpa_duplikasi_akun` | Google SSO | **PASS** |
| 7 | `test_login_google_dibatalkan_atau_callback_gagal_dikembalikan_ke_login_tanpa_mengirim_email` | Error Handling | **PASS** |
| 8 | `test_user_baru_menerima_selamat_datang_mail_markdown_dan_login_baru_mail_via_queue` | Markdown Mailable | **PASS** |
| 9 | `test_user_lama_yang_login_kembali_tidak_menerima_selamat_datang_mail_tetapi_menerima_login_baru_mail` | Email Rules | **PASS** |
| 10 | `test_login_baru_mail_memuat_nama_email_waktu_login_dan_ip_pengguna` | LoginBaruMail | **PASS** |
| 11 | `test_admin_menerima_notifikasi_pengguna_baru_sedangkan_user_biasa_tidak` | Notification | **PASS** |
| 12 | `test_notifikasi_database_tampil_badge_di_navbar_dan_tombol_tandai_semua_dibaca_berfungsi` | Navbar & Mark Read | **PASS** |
| 13 | `test_job_tersimpan_di_tabel_jobs_dan_diproses_oleh_queue_worker_tanpa_mengirim_email_sinkron` | Database Queue | **PASS** |
| 14 | `test_callback_ganda_dengan_authorization_code_sama_tidak_mengirim_email_login_ganda` | Anti-Duplicate | **PASS** |
| 15 | `test_job_gagal_dapat_diperiksa_melalui_tabel_failed_jobs` | Failed Jobs | **PASS** |

---

## 2. Hasil Pengujian Integrasi Nyata: Database Queue Worker & Mailpit (`http://localhost:8025`)

Pengujian dilakukan langsung terhadap tabel `jobs` pada MySQL, worker `php artisan queue:work --stop-when-empty --tries=1`, dan server SMTP Mailpit (`127.0.0.1:1025` / API `http://127.0.0.1:8025/api/v1/messages`):

1. **Saat Job Diantrekan (Sebelum Worker Dijalankan):**
   - Jumlah baris di tabel `jobs`: **`4`** (`SelamatDatangMail`, `UserBaruNotification` channel `mail`, `UserBaruNotification` channel `database`, `LoginBaruMail`).
   - Status Mailpit (`GET http://127.0.0.1:8025/api/v1/info`): `Messages: 0, Unread: 0` (membuktikan pengiriman tidak dilakukan secara sinkron saat proses login).
2. **Eksekusi Queue Worker (`php artisan queue:work --stop-when-empty --tries=1`):**
   ```text
   [2026-11-25 12:25:53][1] Processing: App\Mail\SelamatDatangMail
   [2026-11-25 12:25:53][1] Processed:  App\Mail\SelamatDatangMail
   [2026-11-25 12:25:53][2] Processing: App\Notifications\UserBaruNotification
   [2026-11-25 12:25:53][2] Processed:  App\Notifications\UserBaruNotification
   [2026-11-25 12:25:53][3] Processing: App\Notifications\UserBaruNotification
   [2026-11-25 12:25:53][3] Processed:  App\Notifications\UserBaruNotification
   [2026-11-25 12:25:53][4] Processing: App\Mail\LoginBaruMail
   [2026-11-25 12:25:53][4] Processed:  App\Mail\LoginBaruMail
   ```
3. **Setelah Worker Selesai:**
   - `Jobs remaining: 0 | Failed jobs: 0 | Admin unread notifications: 1`
   - Verifikasi API Mailpit (`GET http://127.0.0.1:8025/api/v1/messages`):
     - **Total messages in Mailpit: `3`**
     - `Subject: Selamat Datang di SSO Login APP | To: ridho.demo@mail.ugm.ac.id | From: no-reply@eloquentmodel.test`
     - `Subject: Notifikasi Admin: Pengguna Baru Mendaftar via Google | To: admin@example.test | From: no-reply@eloquentmodel.test`
     - `Subject: Informasi Login Baru - SSO Login APP | To: ridho.demo@mail.ugm.ac.id | From: no-reply@eloquentmodel.test`
