# IMPLEMENTATION PLAN

Prinsip: bangun **bertahap mengikuti urutan pertemuan**, satu fase = satu commit (tanpa push). Setiap fase selesai hanya jika tesnya **dijalankan dan lulus**. Tidak ada klaim "berhasil" tanpa bukti keluaran tes. Fase 1 dimulai **setelah** Anda menyetujui dokumen ini dan menjawab keputusan di §2.

## 1. Ringkasan fase

```mermaid
flowchart LR
    F0["F0 Persiapan"] --> F1["F1 P6 Model"] --> F2["F2 P7/P8 CRUD"] --> F3["F3 P9 Auth"] --> F4["F4 P10 Level"] --> F5["F5 P11 Sampul"] --> F6["F6 P12 Gallery SEO"] --> F7["F7 Audit akhir"]
```

| Fase | Pertemuan | Hasil | Pengujian utama |
|---|---|---|---|
| **F0** | P5 + lingkungan | Dependensi terpasang, DB siap, baseline P5 berjalan, screenshot PDF diperiksa | `php artisan migrate`, `GET /posts` 200 |
| **F1** | P6 | `books`, `Buku`, `BukuSeeder`, `/buku` (tabel, urut, filter penulis, statistik, cari judul) | Feature test index, filter, statistik, cari |
| **F2** | P7 (rekonstruksi) + P8 | CRUD buku, format, datepicker, flash, validasi ID, pagination, `/buku/search` | Feature test CRUD, validasi, pagination, search |
| **F3** | P9 | Laravel UI, login/logout, `/home`, register/reset nonaktif, layout Bootstrap | Test login, redirect guest, 404 register |
| **F4** | P10 | `users.level`, `Admin`, CRUD users, grup route, navbar | Test matriks admin/user (403) |
| **F5** | P11 | `sampul`, `kategori`, storage link, edit/hapus file, Card + Tabel, dashboard koleksi | Test upload (Storage fake), validasi, hapus file |
| **F6** | P12 | `posts` gallery, `GalleryController`, Lightbox2, `buku_seo`, relasi, `/list-buku`, `/detail-buku/{slug}` | Test gallery, slug unik, relasi, 404 slug |
| **F7** | — | Regresi menyeluruh, audit fitur vs laporan, dokumentasi akhir | `php artisan test` penuh + pemeriksaan manual di browser |

## 2. Prasyarat dan keputusan (blokir)

Fase **F0** tidak butuh keputusan, **kecuali D-09** (lokasi). Keputusan sisanya perlu dijawab sebelum fase terkait:

| Sebelum fase | Keputusan |
|---|---|
| F0 | D-09 lokasi aplikasi; D-08 nama DB |
| F1–F2 | D-06 penomoran; konfirmasi rekonstruksi P7 (G-01) |
| F3 | D-05 seeder akun; D-10 `laravel/ui` dev atau require |
| F4 | D-02 akses CRUD buku |
| F5 | D-03, D-04 |
| F6 | D-01 tabel `posts`; D-07 akses publik; D-11 hapus file galeri saat buku dihapus |

Jika Anda tidak menjawab, saya memakai **rekomendasi** di `REFERENCE_AUDIT.md` §7 dan mencatatnya.

## 3. Detail fase

### F0 — Persiapan (P5 dan lingkungan)
1. (D-09) Pindahkan clone ke root `EloquentModel/` atau pakai subfolder. `resource/` dan `docs/` tidak ikut ke git (`.gitignore`).
2. `composer install` (PHP 8.1.10). Verifikasi `php artisan --version` = 8.83.29.
3. `.env` dari `.env.example`; `DB_DATABASE=eloquentmodel`; `key:generate`; buat DB `eloquentmodel` dan `eloquentmodel_test`.
4. `php artisan migrate`; `GET /posts` menampilkan "Posts".
5. Ekstrak dan lihat gambar PDF (`pdfimages`) untuk memverifikasi UI Card/Tabel/navbar/dashboard (menutup sebagian G-05).
6. Siapkan `phpunit.xml` (DB tes MySQL) dan tes smoke pertama.
- **Selesai bila:** migrate sukses, `/posts` 200, `php artisan test` hijau.

### F1 — Eloquent: Model (P6)
Migration `books`; model `Buku`; `BukuSeeder` dan `DatabaseSeeder`; `BukuController@index`; route `/buku`; view `buku/index` (tabel, `@forelse`); filter penulis; statistik; cari judul; urutan `tgl_terbit` desc.
- Catatan: P6 memakai `limit(5)`; pada F2 diganti `paginate(5)` (evolusi P8). Commit F1 mengikuti P6 agar riwayat setia ke materi.
- **Tes:** seeder menghasilkan 20; filter penulis; statistik benar; cari sebagian judul; hasil kosong menampilkan "Buku tidak ditemukan."

### F2 — CRUD dan fitur pelengkap (P7 rekonstruksi, P8)
`create/store/edit/update/destroy` + view; `Route::resource('buku')` (dengan `buku.index`); format Rupiah dan `d-m-Y`; `type="date"`; flash `success`; `$aturan`/`$pesan` Indonesia; pagination 5 + `withQueryString`; `/buku/search` (judul ATAU penulis) sebelum resource; `buku.search` view; nomor urut (D-06).
- **Tes:** CRUD happy path; setiap aturan validasi (judul kosong, harga negatif/bukan angka, tanggal tidak valid) + pesan Indonesia; flash 3 jenis; halaman 2 pagination mempertahankan `cari`/`penulis`; search match di judul dan penulis.

### F3 — Authentication (P9)
`composer require laravel/ui:^3.4`; `ui bootstrap --auth`; `npm install` + `npm run dev` (Node 18); `Auth::routes(['register'=>false,'reset'=>false])`; hapus link lupa password; `HomeController` + `auth`; `layouts.app` (navbar `@auth/@guest`); terapkan layout ke index/create/edit/search; kustomisasi login dan home.
- **Tes:** guest `/home` → redirect `/login`; kredensial salah → error; login benar → `/home`; logout; `/register` dan `/password/reset` → 404; "Ingat Saya" ada.

### F4 — Middleware dan level (P10)
Migration `level`; `UserController` + view `users.*`; `Admin` + alias; grup route; `User::$fillable`; navbar "Manajemen User"; `UserSeeder` (D-05).
- **Tes:** matriks P10 Tabel 3.1 (admin 200; user 403 pada `/users`); guest ke `/users` → login; validasi user (email unik, password min 6, level `in`); update tanpa password tidak mengubah hash; tidak bisa menghapus diri sendiri; navbar hanya untuk admin.

### F5 — Upload sampul, kategori, Card/Tabel, dashboard (P11)
Migration `sampul`, `kategori`; `storage:link`; update `$fillable`; form `multipart`; `store/update/destroy` menangani file; validasi file; placeholder; tab Card/Tabel; `HomeController` memuat `Buku::latest()`; Card dashboard.
- **Tes (dengan `Storage::fake('public')`):** upload valid tersimpan di `sampul-buku/`; tipe/ukuran tidak valid ditolak; ganti sampul menghapus lama; update tanpa file mempertahankan sampul; hapus buku menghapus file; `kategori` default dan validasi `in:`; dashboard menampilkan buku. **Pemeriksaan manual:** `public/storage` link aktif dan gambar tampil di browser.

### F6 — Gallery, Lightbox2, SEO (P12)
`posts` sesuai D-01; `buku_id` FK; `Post` dan relasi; `GalleryController` (+ view `gallery.index/create/edit`); route gallery; Lightbox2 ke `public/dist/` (pin versi); `buku_seo` + `generateUniqueSlug` + backfill + seeder; `listBuku`, `galbuku` + view `list_buku`, `detail_buku`; menu Gallery.
- **Tes:** hanya admin untuk create/store/edit/update/destroy gallery, user login boleh `index`; upload valid/tidak valid; ganti/hapus menghapus berkas; `buku->photos` dan `post->buku`; cascade hapus buku; slug unik (`judul` kembar → `-1`); update judul memakai `ignoreId`; `/detail-buku/{slug}` 200 dan slug tak ada 404; `/list-buku` filter `cari` dan `kategori`; HTML memuat `data-lightbox`. **Manual:** Lightbox benar-benar terbuka di browser.

### F7 — Audit akhir
1. `php artisan test` penuh, simpan keluaran.
2. Matriks fitur (REQUIREMENTS) → status: lulus tes / diuji manual / belum.
3. Telusuri daftar [0] dan konflik; pastikan semua keputusan tercatat.
4. Pembaruan `docs/` (status akhir, keputusan nyata) + README singkat cara menjalankan di Laragon.

## 4. Strategi pengujian

| Lapisan | Alat | Cakupan |
|---|---|---|
| Feature test | PHPUnit 9.5 + `RefreshDatabase` (MySQL `eloquentmodel_test`) | Route, middleware, validasi, CRUD, upload (`Storage::fake`) |
| Unit test | PHPUnit | `generateUniqueSlug`, relasi model, format |
| Manual di browser | Laragon (`eloquentmodel.test`) | Tampilan Card/Tabel, Lightbox, tab, datepicker, `storage:link` — tidak terjangkau PHPUnit |

Aturan pelaporan: tiap fase dilaporkan dengan perintah yang dijalankan, jumlah tes lulus/gagal, dan daftar langkah manual yang **belum** dilakukan. Fitur visual tanpa pengecekan browser dilabeli "tes otomatis lulus, tampilan belum diverifikasi".

## 5. Risiko

| Risiko | Mitigasi |
|---|---|
| P7 hilang, CRUD direkonstruksi | Ditandai jelas; minta materi/laporan P7 bila ada |
| Node 24 vs Laravel Mix 6 | Pakai Node 18 Laragon; uji `npm run dev` di F3 |
| `pdo_sqlite` tidak ada | DB tes MySQL terpisah |
| Konflik `posts` | D-01 sebelum F6 |
| Lightbox2 versi tak diketahui | Pin versi dan catat di `TECH_STACK.md` |
| Screenshot PDF belum dilihat | F0 langkah 5 |
| Berkas yatim galeri saat buku dihapus | D-11 |
| `laravel/ui` di `--dev` | D-10 |

---

## 6. Status dan keputusan Tahap 1 (F0 + F1 + F2)

Dikerjakan 2026-11-23. Hasil: `php artisan test` → **28 lulus**, ditambah pemeriksaan HTTP nyata (CSRF aktif) terhadap server dev.

| Keputusan | Isi | Alasan |
|---|---|---|
| D-09 | Isi clone dipindah ke root `EloquentModel/`; `resource/` masuk `.gitignore`. | Auto virtual host Laragon. |
| D-08 | DB `eloquentmodel` (dev) dan `eloquentmodel_test` (tes), keduanya `utf8mb4_unicode_ci`. | Rekomendasi audit. |
| D-06 | Nomor urut berlanjut antar halaman (` + $loop->iteration`) di index dan search. | Maksud `` di P8. |
| T-11 | `Route::resource('buku')->except(['show'])`. | `show` tidak ada di laporan. |
| T-12 | `Paginator::useBootstrap()` di `AppServiceProvider`. | `links()` bawaan Laravel 8 memakai markup Tailwind. |
| T-13 | Layout sementara `layouts/plain.blade.php` tanpa Bootstrap. | Bootstrap + `layouts.app` baru masuk di P9 (F3). |
| T-14 | View search memformat harga/tanggal (P8 Listing 3.20 menampilkan nilai mentah). | Konsisten dengan fitur format P8. |
| T-15 | Statistik di-cast `(int)` agar tabel kosong menampilkan `Rp 0`. | `number_format(null)` deprecated di PHP 8.1. |
| T-16 | `BukuFactory` ditambahkan (untuk tes). | Tidak ada di laporan; hanya pendukung tes. |

Belum dikerjakan: Bootstrap/auth (F3), level/users (F4), sampul/kategori (F5), gallery/SEO (F6). Tampilan **belum diperiksa di browser** (hanya HTML via HTTP).

---

## 7. Status dan keputusan Tahap 2 (F3 + F4: Authentication, Level, Middleware Admin)

Dikerjakan 2026-11-23. Hasil: `php artisan test` → **56 lulus** (28 BukuTest + 11 AuthTest + 16 AksesTest + 1 ExampleTest), ditambah pemeriksaan HTTP nyata (CSRF aktif) untuk skenario Guest, User biasa (403), dan Admin (200).

| Keputusan | Isi | Alasan |
|---|---|---|
| D-02 | Route `/buku` dan `/buku/search` dibungkus middleware `auth` (semua user login); `/users` dibungkus `auth` + `admin`. | Sesuai kode P10 §3.2.3 dan matriks uji P10 Tabel 3.1. |
| D-05 | `UserSeeder` membuat `admin@example.test` (level `admin`) dan `user@example.test` (level `user`), password default `password` (dapat diubah lewat `SEED_ADMIN_PASSWORD` / `SEED_USER_PASSWORD` di `.env`). | Registrasi publik dinonaktifkan (`register => false`), sehingga akun pertama harus berasal dari seeder. |
| D-10 | `laravel/ui:^3.4` dipasang di `require` utama (bukan `--dev`). | `Auth::routes()` dan trait `AuthenticatesUsers` dipakai di runtime utama. |
| T-17 | `webpack@5.89.0` dan `resolve-url-loader@^5.0.0` dikunci di `devDependencies`, kompilasi dijalankan dengan Node 18 Laragon. | `webpack@5.113.0` terbaru menghapus `webpack/lib/SizeFormatHelpers` yang masih di-require oleh `laravel-mix@6.0.49`. |
| T-18 | `Route::resource('users', UserController::class)->except(['show'])`. | Method `show` tidak digunakan di laporan P10. |
| T-19 | Seluruh halaman buku (index, create, edit, search) beralih ke `layouts.app` berbasis Bootstrap 5.1.3; `layouts/plain.blade.php` dihapus. | Sesuai P9 §3.2.1 dan §3.2.3. |

---

## 8. Status dan keputusan Tahap 3 (F5: Upload Sampul, Kategori, Card/Tabel, Dashboard)

Dikerjakan 2026-11-23. Hasil: `php artisan test` → **66 lulus** (termasuk 10 tes di `SampulKategoriTest` dengan `Storage::fake('public')`), ditambah uji HTTP multipart nyata (upload PNG, akses `/storage/sampul-buku/...` HTTP 200 melalui symlink `public/storage`, ganti sampul menghapus file lama, dan hapus buku menghapus file sampul).

| Keputusan | Isi | Alasan |
|---|---|---|
| D-03 | Filter kategori di `/buku` tidak ditambahkan pada tahap ini; kategori dipilih pada form create/edit dan ditampilkan sebagai badge pada Card, Tabel, dan Dashboard (filter kategori akan ada di `/list-buku` pada Tahap 4 sesuai P12). | Mengikuti bukti laporan P11 & P12 tanpa menambah fitur tanpa dasar. |
| D-04 | Statistik buku (Total Buku, Total Harga, Harga Tertinggi, Harga Terendah) tetap ditampilkan di halaman `/buku`, sedangkan Dashboard (`/home`) menampilkan Koleksi Buku terbaru (`Buku::latest()->get()`) dalam Bootstrap Card. | Sesuai laporan P6, P8, dan P11 §3.2.3. |
| G-04 | Pesan validasi Bahasa Indonesia ditambahkan untuk `kategori.in`, `sampul.image`, `sampul.mimes`, dan `sampul.max` di `BukuController::pesanValidasi()`. | Konsisten dengan pesan validasi Bahasa Indonesia P8 dan Gambar 3.3 P11. |
| G-05 | Perpindahan tampilan Card dan Tabel di `resources/views/buku/index.blade.php` diimplementasikan menggunakan Bootstrap 5 `nav-tabs` (`#tab-card` dan `#tab-table`). | Sesuai narasi P11 §3.2.2 ("Perpindahan tampilan dilakukan menggunakan tab navigasi Bootstrap"). |
| T-20 | Pengecekan keberadaan sampul di view menggunakan `Storage::disk('public')->exists(->sampul) || file_exists(public_path('storage/' . ->sampul))`. | Memastikan gambar tampil baik saat diuji dengan `Storage::fake('public')` maupun saat diakses melalui symlink `public/storage` di browser. |

---

## 9. Status dan keputusan Tahap 4 (F6 Bagian 1: Gallery, Relasi Buku-Post, Lightbox2)

Dikerjakan 2026-11-23. Hasil: `php artisan test` → **77 lulus** (termasuk 11 tes di `GalleryTest`), ditambah uji HTTP multipart nyata untuk aset Lightbox2 (HTTP 200), pembatasan akses user biasa (`GET /gallery` 200, `GET /gallery/create` 403), serta upload/edit/delete foto galeri oleh admin.

| Keputusan | Isi | Alasan |
|---|---|---|
| D-01 | Migration `2026_09_14_014147_post_migration.php` (P5) tetap dipertahankan; ditambahkan migration `2026_11_23_000005_alter_posts_table_for_gallery.php` (menghapus `content`, menambahkan `description` dan `picture`) serta `2026_11_23_000006_add_buku_id_to_posts_table.php` (`foreignId('buku_id')->nullable()->after('id')->constrained('books')->onDelete('cascade')`). | Riwayat migration P5 tidak rusak dan skema akhir sama persis dengan P12 Kode 3.2 & 3.3. |
| D-11 | `BukuController::destroy()` menghapus file fisik foto galeri (`posts_image/...`) milik buku tersebut sebelum `->delete()` memicu `onDelete('cascade')`. | Sesuai catatan P12 §3.1.1 ("Penghapusan file fisik pada Storage tetap perlu ditangani melalui kode aplikasi"). |
| G-09 | `Route::resource('gallery', GalleryController::class)->except(['index', 'show'])` di dalam grup middleware `admin`, sedangkan `GET /gallery` (`gallery.index`) berada di grup `auth`. | Semua user login dapat melihat Gallery, sedangkan tambah/edit/hapus foto hanya untuk admin (P12 Kode 3.9). |
| G-13 | Lightbox2 v2.11.4 dipasang di `public/dist/` (`css/lightbox.min.css`, `js/lightbox-plus-jquery.min.js`, `images/{close.png,loading.gif,next.png,prev.png}`) dan dimuat di `layouts/app.blade.php`. | Sesuai P12 §3.1.6 Kode 3.14 & 3.15. |

---

## 10. Status dan keputusan Tahap 5 (F6 Bagian 2 & F7: SEO `buku_seo`, List Buku, Detail Buku, Lightbox Detail)

Dikerjakan 2026-11-23. Hasil: `php artisan test` → **85 lulus** (termasuk 8 tes di `SeoDetailBukuTest`), ditambah uji HTTP nyata untuk slug duplikat (`uji-seo-kembar` & `uji-seo-kembar-1`), halaman `/list-buku`, isolasi foto galeri milik buku terpilih pada `/detail-buku/{title}` dengan `data-lightbox="galeri-buku"`, serta respons **404 Not Found** untuk slug yang tidak ditemukan.

| Keputusan | Isi | Alasan |
|---|---|---|
| Backfill `buku_seo` | Migration `2026_11_23_000007_add_buku_seo_to_books_table.php` menambahkan kolom `buku_seo` (`nullable()->after('judul')`) lalu langsung mengisi slug unik untuk seluruh record `books` lama yang belum memiliki `buku_seo`; `BukuSeeder` juga mengisi `buku_seo` unik saat seeding. | Sesuai P12 §3.2.1 ("Data buku lama juga perlu diisi slug agar dapat diakses melalui halaman detail. Pengisian dilakukan setelah kolom tersedia dengan memastikan setiap slug tidak digunakan oleh buku lain"). |
| `generateUniqueSlug` | `BukuController::generateUniqueSlug(,  = null)` menggunakan `Str::slug()` (fallback `'buku'` bila kosong) dan menambahkan sufiks `-1`, `-2`, dst. bila slug sudah digunakan buku lain; dipanggil pada `store()` dan `update()`. | Sesuai P12 Kode 3.20 & 3.21. |
| D-07 | Route `GET /list-buku` (`buku.list` → `BukuController@listBuku`) dan `GET /detail-buku/{title}` (`galeri.buku` → `BukuController@galbuku`) dapat diakses oleh publik maupun pengguna yang sudah login, dan menu `List Buku` ditambahkan pada navbar `layouts/app.blade.php`. | Halaman katalog & detail berbasis SEO slug dirancang untuk menampilkan koleksi buku beserta galeri fotonya (P12 §3.2.3–3.2.5). |
