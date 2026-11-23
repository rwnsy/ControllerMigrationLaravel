# FINAL AUDIT — Hasil Pemeriksaan Menyeluruh Proyek EloquentModel

Tanggal audit: 2026-11-23 · Framework: **Laravel Framework 8.83.29** · PHP: **8.1.10 (Laragon)** · MySQL: **8.0.30 (Laragon)** · Hasil suite tes otomatis: **86 passed, 0 failed (5.43s)**.

---

## 1. Ringkasan Eksekutif

Seluruh fitur dari **Pertemuan 5 hingga Pertemuan 12** yang tercantum dalam `docs/PROJECT_REQUIREMENTS.md` dan laporan praktikum telah selesai dibangun secara bertahap (Tahap 1 s.d. Tahap 5), diverifikasi melalui **86 pengujian otomatis PHPUnit** pada database MySQL nyata (`eloquentmodel_test`), serta diuji melalui **permintaan HTTP & multipart nyata** (`curl.exe` / `Invoke-WebRequest`) dengan proteksi CSRF dan session aktif terhadap server lokal.

---

## 2. Matriks Pencocokan Fitur (`PROJECT_REQUIREMENTS.md` vs Implementasi & Pengujian)

| ID | Kebutuhan Fitur | Berkas Implementasi Utama | Status | Bukti Pengujian Nyata |
|---|---|---|---|---|
| **FR-1.1** | `PostController` & route `/posts` (P5) | `app/Http/Controllers/PostController.php`, `resources/views/posts.blade.php` | **Berhasil** | `BukuTest::test_route_posts_peninggalan_p5_tetap_ada` |
| **FR-1.2** | Migration awal `posts` (P5) | `database/migrations/2026_09_14_014147_post_migration.php` | **Berhasil** | `php artisan migrate:status` (Batch 1) |
| **FR-2.1** | Tabel `books` (`id, judul, penulis, harga, tgl_terbit, timestamps`) | `database/migrations/2026_11_23_000001_book_migration.php` | **Berhasil** | `DESCRIBE books` di MySQL `eloquentmodel` |
| **FR-2.2** | Model `Buku` (`$table='books'`, `$fillable`, `$casts tgl_terbit => date`) | `app/Models/Buku.php` | **Berhasil** | `BukuTest::test_model_memakai_tabel_books_dan_cast_tanggal` |
| **FR-2.3** | `BukuSeeder` 20 data buku dengan 5 penulis tetap & Faker | `database/seeders/BukuSeeder.php`, `DatabaseSeeder.php` | **Berhasil** | `BukuTest::test_seeder_membuat_20_buku_dengan_penulis_dari_daftar_tetap` |
| **FR-2.4–2.8** | Daftar buku `/buku`, filter penulis, statistik (`count, sum, max, min`), pencarian judul (`cari`), `@forelse/@empty` | `app/Http/Controllers/BukuController.php@index`, `resources/views/buku/index.blade.php` | **Berhasil** | `BukuTest` (statistik, filter penulis, cari judul, kosong) + uji HTTP nyata |
| **FR-3.1–3.5** | CRUD buku (`create, store, edit, update, destroy`), format Rupiah & `d-m-Y`, datepicker `type="date"`, flash message `success`, validasi Bahasa Indonesia | `BukuController.php`, `resources/views/buku/{create,edit,_form}.blade.php` | **Berhasil** | `BukuTest` (CRUD, validasi kosong/angka/negatif/tanggal/max, flash) + uji HTTP nyata (CSRF 419 tanpa token) |
| **FR-3.6–3.8** | Pagination 5 per halaman (`withQueryString`), `/buku/search` (`judul` ATAU `penulis`), route `buku.index` bernama | `BukuController.php@search`, `resources/views/buku/search.blade.php`, `AppServiceProvider.php` | **Berhasil** | `BukuTest` (pagination 5, nomor urut berlanjut, search judul/penulis) |
| **FR-4.1–4.6** | Laravel UI `^3.4` (`v3.4.0`), Bootstrap 5.1.3 via Mix, `Auth::routes(['register'=>false,'reset'=>false])`, login/logout, Remember Me, `/home`, layout `layouts.app` | `routes/web.php`, `resources/views/auth/login.blade.php`, `layouts/app.blade.php`, `public/css/app.css`, `public/js/app.js` | **Berhasil** | `AuthTest` (11 tes: redirect guest, login, logout, remember cookie, 404 register & reset) + uji HTTP nyata |
| **FR-5.1–5.8** | Kolom `users.level` (default `user`), middleware `Admin` (403 Forbidden), alias `admin` di `Kernel.php`, CRUD `UserController` (hash password, tolak hapus diri sendiri), proteksi navbar | `database/migrations/*_add_level_to_users_table.php`, `app/Http/Middleware/Admin.php`, `app/Http/Controllers/UserController.php`, `resources/views/users/*` | **Berhasil** | `AksesTest` (16 tes: matriks admin vs user 403, eskalasi level ditolak, CRUD users, tolak hapus diri sendiri) + uji HTTP nyata |
| **FR-6.1–6.9** | Kolom `sampul` & `kategori` (`Fiksi`/`Nonfiksi`), `storage:link`, upload ke `sampul-buku` (disk `public`), ganti/hapus file fisik, tab Card & Tabel, koleksi buku di Dashboard | `database/migrations/*_add_sampul_*`, `*_add_kategori_*`, `BukuController.php`, `HomeController.php`, `buku/index.blade.php`, `home.blade.php` | **Berhasil** | `SampulKategoriTest` (10 tes dengan `Storage::fake('public')`) + uji HTTP multipart nyata (`GET /storage/sampul-buku/...` HTTP 200) |
| **FR-7.1–7.8** | Skema `posts` untuk Gallery + FK `buku_id` (`constrained('books')->onDelete('cascade')`), model `Post`, relasi `Buku::photos()` & `Post::buku()`, `GalleryController` (upload, edit, delete di `posts_image`), Lightbox2 di `public/dist/` | `database/migrations/*_alter_posts_*`, `*_add_buku_id_*`, `app/Models/Post.php`, `GalleryController.php`, `resources/views/gallery/*`, `public/dist/*` | **Berhasil** | `GalleryTest` (11 tes: relasi, akses user 200 index / 403 CRUD, upload, ganti, hapus, cascade hapus file fisik) + uji HTTP nyata |
| **FR-7.9–7.11** | Kolom `buku_seo`, pembuatan slug unik (`generateUniqueSlug`), backfill slug buku lama, `/list-buku` (`listBuku`), `/detail-buku/{title}` (`galbuku`), Lightbox `data-lightbox="galeri-buku"`, isolasi foto per buku | `database/migrations/*_add_buku_seo_*`, `BukuController.php`, `resources/views/buku/{list_buku,detail_buku}.blade.php` | **Berhasil** | `SeoDetailBukuTest` (9 tes: slug otomatis, slug duplikat `-1`/`-2`, fallback simbol, update ignoreId, backfill/seeder, filter list-buku, isolasi foto detail, 404 slug tak ada) + uji HTTP nyata |

---

## 3. Audit Route dan Middleware

Hasil verifikasi `php artisan route:list`:

| URI | Method | Nama Route | Controller@Method | Middleware | Status Audit |
|---|---|---|---|---|---|
| `/` | GET | — | Closure (`welcome`) | `web` | Sesuai clone awal |
| `/posts` | GET | — | `PostController@index` | `web` | Sesuai P5 |
| `/list-buku` | GET | `buku.list` | `BukuController@listBuku` | `web` | Sesuai P12 §3.2.3 (D-07) |
| `/detail-buku/{title}` | GET | `galeri.buku` | `BukuController@galbuku` | `web` | Sesuai P12 Kode 3.26 (D-07) |
| `/login` | GET, POST | `login` | `Auth\LoginController` | `web, guest` | Sesuai P9 |
| `/logout` | POST | `logout` | `Auth\LoginController@logout` | `web` | Sesuai P9 |
| `/register`, `/password/reset` | — | — | *(dinonaktifkan)* | — | Mengembalikan **404 Not Found** (P9 Listing 3.10) |
| `/home` | GET | `home` | `HomeController@index` | `web, auth` | Sesuai P9 & P11 |
| `/buku/search` | GET | `buku.search` | `BukuController@search` | `web, auth` | Didaftarkan sebelum `resource('buku')` (P8 & P10) |
| `/buku`, `/buku/create`, `/buku/{buku}/edit`, `/buku/{buku}` | GET, POST, PUT, DELETE | `buku.*` | `BukuController` | `web, auth` | Sesuai P8, P10, P11 |
| `/gallery` | GET | `gallery.index` | `GalleryController@index` | `web, auth` | Semua user login dapat melihat Gallery (P12 Kode 3.9) |
| `/gallery/create`, `/gallery`, `/gallery/{gallery}/edit`, `/gallery/{gallery}` | GET, POST, PUT, DELETE | `gallery.*` | `GalleryController` | `web, auth, admin` | Hanya admin (P12 Kode 3.9) |
| `/users`, `/users/create`, `/users/{user}/edit`, `/users/{user}` | GET, POST, PUT, DELETE | `users.*` | `UserController` | `web, auth, admin` | Hanya admin (P10 §3.2.3) |

---

## 4. Audit Database, Migration, dan Relasi

Seluruh 12 berkas migration berjalan berurutan tanpa konflik pada `php artisan migrate:fresh --seed`:

1. **Tabel `users`:** memiliki kolom `level VARCHAR(255) NOT NULL DEFAULT 'user'`. Seeder `UserSeeder` membuat 2 akun awal (`admin@example.test` dengan `level='admin'` dan `user@example.test` dengan `level='user'`).
2. **Tabel `books`:** memiliki kolom `id`, `judul`, `buku_seo` (`nullable`, setelah `judul`), `penulis`, `harga` (`int`), `tgl_terbit` (`date`), `created_at`, `updated_at`, `sampul` (`nullable`), `kategori` (`nullable`, default `'Fiksi'`). Seeder `BukuSeeder` menghasilkan 20 buku lengkap dengan `buku_seo` unik.
3. **Tabel `posts`:** diadaptasi dari migration P5 melalui `2026_11_23_000005_alter_posts_table_for_gallery.php` dan `2026_11_23_000006_add_buku_id_to_posts_table.php` sehingga memiliki kolom `id`, `buku_id` (`BIGINT UNSIGNED NULL`, FK `posts_buku_id_foreign` → `books(id)` `ON DELETE CASCADE`), `title`, `description` (`TEXT NULL`), `picture` (`VARCHAR(255) NULL`), `created_at`, `updated_at`.
4. **Relasi Eloquent:**
   - `Buku::photos()` → `$this->hasMany(Post::class, 'buku_id')`
   - `Post::buku()` → `$this->belongsTo(Buku::class, 'buku_id')`

---

## 5. Audit Validasi dan Keamanan File Upload

- **Proteksi CSRF:** seluruh form `POST`, `PUT`, dan `DELETE` menyertakan `@csrf`; permintaan `POST /buku` tanpa token CSRF terverifikasi ditolak dengan **HTTP 419**.
- **Validasi Upload Sampul Buku (`BukuController`):**
  - Aturan: `'sampul' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'` (maks. 2 MB).
  - Penyimpanan: `$request->file('sampul')->store('sampul-buku', 'public')` menggunakan nama berkas hash acak dari Laravel (`Storage`), sehingga mencegah serangan *path traversal* atau eksekusi nama file berbahaya.
  - Pembersihan file: file sampul lama dihapus saat diganti pada `update()`, dan file sampul beserta seluruh file foto galeri terkait (`posts_image/...`) dihapus dari disk `public` saat buku dihapus pada `destroy()`.
- **Validasi Upload Foto Galeri (`GalleryController`):**
  - Aturan `store`: `'buku_id' => 'required|exists:books,id'`, `'title' => 'required|string|max:255'`, `'picture' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048'`.
  - Aturan `update`: sama dengan `store`, dengan `'picture' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'`.
  - Pembersihan file: file gambar lama di `posts_image/` dihapus dari disk `public` saat diganti pada `update()` atau saat foto dihapus pada `destroy()`.

---

## 6. Temuan Audit yang Telah Diperbaiki

Selama proses audit ini, ditemukan dan diperbaiki 4 hal berikut:

| # | Temuan | Perbaikan yang Diterapkan | Status |
|---|---|---|---|
| **F-01** | Apabila sebuah record `Buku` dibuat langsung via `Buku::create([...])` tanpa melalui `BukuController::store()` (misalnya lewat Tinker atau kode eksternal), kolom `buku_seo` dapat bernilai `null` dan memicu `UrlGenerationException` ketika `route('galeri.buku', $buku->buku_seo)` dipanggil di `/list-buku`. | Menambahkan hook `static::creating` dan `Buku::makeUniqueSlug()` pada `app/Models/Buku.php` agar setiap record `Buku` yang dibuat tanpa `buku_seo` otomatis mendapatkan slug unik, sambil tetap mempertahankan `generateUniqueSlug()` di `BukuController`. | **Selesai & Diuji** (`SeoDetailBukuTest`) |
| **F-02** | Pada `BukuController@galbuku($title)`, pemanggilan `Buku::with('photos')` tanpa filter berpotensi menampilkan elemen `<img>` rusak di halaman Detail Buku apabila terdapat record `Post` milik buku tersebut yang kolom `picture`-nya `null` atau kosong. | Menambahkan filter `whereNotNull('picture')->where('picture', '!=', '')->orderBy('id', 'desc')` pada eager loading `photos` di `BukuController@galbuku()`. | **Selesai & Diuji** (`SeoDetailBukuTest`) |
| **F-03** | Pemeriksaan screenshot asli laporan Pertemuan 12 (`Gambar 3.3` & `Gambar 3.6`) menunjukkan item menu navbar menampilkan `Dashboard`, `Daftar Buku`, `Katalog`, `Gallery`, `Tambah Buku`, dan `Manajemen User`. | Menyelaraskan item menu pada `resources/views/layouts/app.blade.php` dengan struktur navigasi pada screenshot laporan. | **Selesai & Diuji** |
| **F-04** | Saat proses kompilasi aset Bootstrap 5 dengan Laravel Mix 6 (`npm run dev`), `webpack@5.113.0` terbaru menghapus modul internal `webpack/lib/SizeFormatHelpers` yang dibutuhkan `laravel-mix@6.0.49`. | Mengunci `webpack@5.89.0` pada `devDependencies` di `package.json` dan mengompilasi dengan Node 18 Laragon sehingga `public/css/app.css` dan `public/js/app.js` terbangun bersih. | **Selesai & Diuji** |

---

## 7. Fitur yang Belum Selesai / Batasan Verifikasi

- **Fitur yang belum selesai:** **Tidak ada.** Seluruh fitur pada `docs/PROJECT_REQUIREMENTS.md` (Pertemuan 5 s.d. Pertemuan 12) telah diimplementasikan lengkap.
- **Batasan verifikasi (perlu pengecekan visual oleh pengguna di browser Laragon):**
  - Pengujian otomatis PHPUnit dan uji HTTP `curl.exe` memverifikasi status HTTP, struktur HTML, atribut `data-lightbox`, keberadaan berkas CSS/JS/gambar di `public/storage` dan `public/dist`, serta logika database.
  - Interaksi visual JavaScript di browser—seperti animasi pop-up overlay **Lightbox2** saat gambar diklik, perpindahan tab **Tampilan Card / Tampilan Tabel** secara klik visual, dan tampilan kalender native `input[type="date"]`—dapat Anda periksa langsung melalui browser di Laragon (`http://eloquentmodel.test` atau `php artisan serve` di `http://127.0.0.1:8000`).

---

## 8. Rekapitulasi Pengujian Otomatis

Perintah: `php artisan test`

- `Tests\Unit\ExampleTest`: **1 passed**
- `Tests\Feature\ExampleTest`: **1 passed**
- `Tests\Feature\BukuTest`: **26 passed** (Seeder 20 buku, cast tanggal, format Rupiah & `d-m-Y`, statistik `count/sum/max/min`, filter penulis, cari judul, pagination 5, nomor urut berlanjut, CRUD buku, validasi Bahasa Indonesia, flash message, `/buku/search`, `/posts`, CSRF token)
- `Tests\Feature\AuthTest`: **11 passed** (Redirect guest, halaman login, login valid/invalid, logout, Remember Me cookie, `/register` & `/password/reset` 404, `UserSeeder` admin & user)
- `Tests\Feature\AksesTest`: **16 passed** (Matriks akses admin vs user 403 pada seluruh endpoint `/users`, pencegahan eskalasi level, proteksi navbar `Manajemen User`, CRUD users, hashing password, tolak hapus diri sendiri)
- `Tests\Feature\SampulKategoriTest`: **10 passed** (Upload sampul `sampul-buku/`, default & validasi kategori `Fiksi`/`Nonfiksi`, validasi tipe & ukuran file 2 MB, ganti sampul menghapus file lama, hapus buku menghapus file sampul, tab Card & Tabel, koleksi buku Dashboard)
- `Tests\Feature\GalleryTest`: **11 passed** (Relasi One-to-Many `Buku::photos` & `Post::buku`, akses guest/user/admin pada `/gallery`, filter `picture` tidak kosong, atribut & aset Lightbox2, upload/edit/delete foto galeri di `posts_image/`, cascade hapus buku membersihkan file fisik galeri)
- `Tests\Feature\SeoDetailBukuTest`: **9 passed** (Slug otomatis `buku_seo`, slug duplikat `-1`/`-2`, fallback simbol, update `ignoreId`, seeder & model fallback slug unik, `/list-buku` filter & paginasi 12, `/detail-buku/{title}` isolasi foto milik buku terpilih + Lightbox2, 404 untuk slug yang tidak ditemukan)

**Total: 86 passed (0 failed), waktu eksekusi 5.43 detik.**
