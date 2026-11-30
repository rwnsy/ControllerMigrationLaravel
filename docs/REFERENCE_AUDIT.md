# REFERENCE AUDIT — Hasil Pemeriksaan Materi dan Laporan

Tanggal audit: 2026-11-23 · Status: **analisis saja, belum ada implementasi fitur**.

## 1. Sumber yang diperiksa

| # | Sumber | Status baca |
|---|---|---|
| 1 | `resource/*Pertemuan5*.pdf` — Controller & Migration | Teks dibaca penuh |
| 2 | `resource/*Pertemuan6*.pdf` — Eloquent: Model | Teks dibaca penuh |
| 3 | **Pertemuan 7** | **Tidak ada di folder** (lihat G-01) |
| 4 | `resource/*Pertemuan8*(1).pdf` — Format, Flash, Validasi, Pagination, Search | Teks dibaca penuh |
| 5 | `resource/*Pertemuan9*.pdf` — Authentication (Laravel UI), Bootstrap | Teks dibaca penuh |
| 6 | `resource/*Pertemuan10*.pdf` — Middleware, level, CRUD Users | Teks dibaca penuh |
| 7 | `resource/*Pertemuan11*.pdf` — File upload sampul, kategori, Card/Tabel | Teks dibaca penuh |
| 8 | `resource/*Pertemuan12*.pdf` — Gallery, Lightbox2, SEO slug | Teks dibaca penuh |
| 9 | Clone `ControllerMigrationLaravel/` (1 commit, remote `rwnsy/ControllerMigrationLaravel`) | Struktur, `composer.json`, `composer.lock`, route, controller, migration dibaca |

**Batasan jujur audit ini:**
- Yang dibaca adalah **teks** PDF (diekstrak dengan `pdftotext`). **Gambar/screenshot di dalam PDF belum dilihat.** Semua klaim tentang tampilan (Card, Tabel, navbar, dashboard) berasal dari narasi laporan, bukan dari screenshot. Pelaksanaan awal Fase 0 mencakup ekstraksi dan pemeriksaan gambar.
- Tidak ada folder "materi dosen" atau "catatan struktur database" terpisah. Instruksi dosen hanya muncul tidak langsung (mis. "instruksi soal meminta query persis…", "panduan praktikum"). Kolom tabel dan kebutuhan diambil dari **laporan**.
- Hasil ekstraksi teks berisi artefak LaTeX (spasi di dalam kutip seperti `'judul '`, `session('success ')`, `route('buku.search ')`). Artefak ini **diabaikan**, bukan dianggap bagian dari kode asli.

Teks hasil ekstraksi tersimpan di `resource/txt/` (pembersihan: `clean_*.txt`).

## 2. Legenda bukti

- **[K]** Ada potongan kode di laporan.
- **[N]** Hanya narasi atau penjelasan, tanpa kode.
- **[0]** Tidak ada bukti implementasi. Tidak boleh dibuat tanpa persetujuan.

## 3. Kronologi fitur per laporan

| Pertemuan | Fitur | Bukti utama |
|---|---|---|
| 5 | `PostController --resource`, `Route::resource('posts')`, view `posts.blade.php`, migration `posts` (title, content) | [K] — cocok dengan isi clone |
| 6 | Tabel `books`, model `Buku`, `BukuSeeder` (20 data), `/buku`, view tabel, urut `tgl_terbit` desc + `limit(5)`, filter penulis, statistik (count/sum/max/min), pencarian judul (`cari`) | [K] |
| 7 | *(tidak ada laporan)* | [0] |
| 8 | Format Rupiah/tanggal, datepicker `type="date"`, flash `success`, validasi + pesan Indonesia, pagination (`paginate(5)`+`withQueryString`), halaman `/buku/search` (judul ATAU penulis) | [K] |
| 9 | Laravel UI `^3.4` (`ui bootstrap --auth`), `Auth::routes(['register'=>false,'reset'=>false])`, `HomeController` + `auth`, `@auth/@guest`, layout `layouts.app`, Bootstrap 5.1.3 + Laravel Mix | [K] |
| 10 | Kolom `users.level`, `UserController` resource, middleware `Admin`, alias `admin`, grup route, proteksi navbar, 403 | [K] |
| 11 | Kolom `sampul`, upload ke disk `public` folder `sampul-buku`, `storage:link`, edit/ganti/hapus file, kolom `kategori` (Fiksi/Nonfiksi), tampilan Card + Tabel (tab), koleksi buku di dashboard | [K] untuk upload, [N] untuk tab Card/Tabel |
| 12 | Model `Post` + migration (gallery), `GalleryController`, Lightbox2, edit/delete foto, kolom `buku_seo`, relasi `hasMany`/`belongsTo`, `/list-buku`, `/detail-buku/{title}` | [K] |

## 4. Temuan: konflik antar sumber

| ID | Konflik | Sumber | Dampak | Usulan (perlu keputusan) |
|---|---|---|---|---|
| **C-01** | Tabel `posts` dibuat dua kali dengan skema berbeda: P5 `title, content` (content NOT NULL); P12 `create('posts')` dengan `title, description, picture`. Clone sudah memuat migration P5 (`2026_09_14_014147_post_migration.php`). | P5 §3.2, P12 Kode 3.2, clone | `migrate` gagal ("table already exists") jika keduanya `create`. Tidak ada bukti bagaimana proyek lama menyelesaikannya. | **Keputusan D-01** (lihat §7). |
| **C-02** | Hak akses CRUD buku: P10 menyatakan route buku untuk **semua user login**; P11 menyebut "admin menambahkan data buku"; P12 membatasi CRUD gallery ke admin. | P10 §3.2.3 dan Tabel 3.1, P11 §2.1, P12 Kode 3.9 | Menentukan middleware pada `buku.*`. | Ikuti P10 (kode + tabel uji). Kata "admin" di P11 dianggap narasi. **D-02**. |
| **C-03** | P6: pencarian hanya `judul` di `/buku`. P8: pencarian `judul OR penulis` di `/buku/search`. | P6 §3.2.5, P8 Kode 3.18 | Dua perilaku berbeda. | Bukan konflik ganda: P8 menambah halaman search; index tetap membawa `cari` (judul). Pertahankan keduanya. |
| **C-04** | P6: `limit(5)` tanpa paging. P8: `paginate(5)`. | P6 Kode §3.2.2, P8 Kode 3.7 | Versi akhir mengikuti P8. | Evolusi, bukan konflik. Implementasi akhir = `paginate(5)`. |
| **C-05** | Sintaks route P8: `'BukuController@search'` (string). P10 dan P12: array `[Controller::class,'m']`. | P8 Kode 3.17, P10 §3.2.3 | Pada Laravel 8 sintaks string butuh `$namespace` di `RouteServiceProvider` (di clone sudah dikomentari). | Pakai sintaks array (P10/P12). |
| **C-06** | Teori P9 menyebut `php artisan ui vue --auth`; praktik P9 memakai `ui bootstrap --auth`. | P9 §2.5 vs §3.1.1 | Pilihan scaffolding. | Ikuti praktik: `ui bootstrap --auth`. |
| **C-07** | Versi dokumentasi di daftar pustaka berbeda: P5 → 12.x; P6, P9, P10 → 10.x; P8, P12 → 8.x. | Bibliografi | Hanya referensi. Kode laporan (mis. `$request->user()`, `Route::resource`) kompatibel dengan Laravel 8; `composer.lock` clone = 8.83.29. | Abaikan sebagai penentu versi. Versi = Laravel 8.83.29. |
| **C-08** | Bootstrap: tampilan memakai kelas BS5 (`form-label`, `mb-3`, `form-select`), P11 pustaka menautkan docs 5.0, P9 menyatakan 5.1.3. | P9 §3.2.3, P11 | Versi minor. | Bootstrap `^5.1.3` sesuai P9. |
| **C-09** | Nomor urut tabel: P6 §3.1.8 menampilkan `$buku->id` (bukan `$loop->iteration`). P8 menghitung `$no = $batas*(currentPage-1)` namun `$no` **tidak ada** di `compact(...)`. View search P8 memakai `$loop->iteration`. | P6, P8 Kode 3.7 dan 3.20 | Penomoran tidak konsisten antar halaman. | **Keputusan D-06**. |
| **C-10** | Filter penulis: soal meminta `Buku::where('penulis',$nama)->get()`; implementasi memanggil `get()` setelah `orderByDesc+limit`. Laporan sendiri mengakui perbedaan. | P6 §3.2.3 | Fungsional sama. | Pakai pola P8 (query builder + paginate). Catat sebagai deviasi dari teks soal yang dilaporkan sendiri. |

## 5. Temuan: informasi hilang atau belum punya bukti ([0])

| ID | Hal yang tidak punya bukti | Sumber petunjuk | Tindakan |
|---|---|---|---|
| **G-01** | **Seluruh Pertemuan 7.** CRUD dasar buku (view `create/edit`, isi `store/update/destroy` awal, route `resource('buku')`) tidak punya laporan. P8 hanya menunjukkan potongan `store/update/destroy` (flash) dan menyebut `create.blade.php`/`edit.blade.php` ada. | P8 §3.1.2, §3.2.1 | Direkonstruksi minimal dari potongan P8/P11 + pola Laravel standar. Tandai sebagai **rekonstruksi**. Mohon tambahkan laporan/materi P7 jika ada. |
| G-02 | Nama berkas migration `books` (laporan hanya menyebut "class BookMigration"). | P6 §3.1.1 | Nama bebas (mis. `*_book_migration.php`). Tidak mempengaruhi fungsi. |
| G-03 | Cara pembuatan akun admin pertama. Registrasi dinonaktifkan; level default `user`. Tidak ada `UserSeeder`/kredensial di laporan. | P9 §3.1.4, P10 | Perlu seeder akun admin dan user (asumsi). **D-05**. |
| G-04 | Isi `pesanValidasi()` untuk `kategori` dan `sampul`. Hanya pesan judul/penulis/harga/tgl_terbit (P8). | P8 Kode 3.14, P11 Kode 3.8 | Pesan kategori/sampul ditulis sendiri dalam gaya yang sama. Tandai sebagai tambahan. |
| G-05 | Kode tab Card/Tabel (Bootstrap nav-tabs). | P11 §3.2.2 hanya narasi | Direkonstruksi dari narasi dan screenshot (bila ada). |
| G-06 | Filter kategori pada UI. Hanya `listBuku()` yang membaca `kategori` (P12 Kode 3.24). Tidak ada dropdown di laporan. Tidak ada filter kategori di `/buku`. | P12 §3.2.3 | Implementasikan di `/list-buku` (ada bukti). Filter di `/buku` = **[0]**, tanya pengguna. **D-03**. |
| G-07 | Statistik di dashboard. Statistik hanya pada halaman daftar buku (P6/P8). Dashboard `/home` hanya menampilkan koleksi buku (P11). | P6, P11 | Statistik tetap di `/buku`. Statistik di `/home` = **[0]**. **D-04**. |
| G-08 | Middleware route `/list-buku` dan `/detail-buku/{title}` (publik atau `auth`?). Nama route `/list-buku` juga tidak disebut. | P12 Kode 3.24–3.26 | **D-07**. |
| G-09 | Method `show` pada `Route::resource('gallery')->except(['index'])`: route `gallery.show` terdaftar, tetapi isinya tidak dibahas. Begitu juga `edit` view, validasi `update` gallery. | P12 Kode 3.9, 3.16 | `show` dibiarkan tak terpakai atau dialihkan. Validasi update disamakan dengan `store` (picture opsional). |
| G-10 | `$fillable` pada `User` untuk `level` (agar `User::create` P10 berjalan). | P10 Kode `store` | Wajib ditambahkan. Inferensi, bukan kode laporan. |
| G-11 | Tampilan flash `error` (dipakai `UserController::destroy`). P8 hanya menampilkan `success`. | P10 | Layout menampilkan `success` dan `error`. |
| G-12 | Isi layout `layouts.app`, `home.blade.php`, `login.blade.php`, navbar lengkap. | P9, P10, P12 (potongan) | Dibuat dari scaffolding Laravel UI + potongan laporan. |
| G-13 | Versi Lightbox2 dan daftar berkas `public/dist/`. | P12 §3.1.6 | Asumsi: Lightbox2 2.11.x dari GitHub `lokesh/lightbox2`. **Verifikasi saat instalasi.** |
| G-14 | Nama database proyek lama (P5: `controllermigration`). Nama database proyek akhir tidak disebut. | P5 | **D-08**. |
| G-15 | Versi PHP, MySQL, Node proyek lama. Hanya `composer.lock` (Laravel 8.83.29) dan `composer.json` (`php ^7.3\|^8.0`) yang tersedia. | clone | Lihat `TECH_STACK.md`. |
| G-16 | Nasib `/posts`, `PostController`, `posts.blade.php` (P5) setelah P12. | clone, P12 | **D-01**. |
| G-17 | Isi `resources/views/welcome` dan rute `/` sesudah login ada. | clone (`welcome`) | Dipertahankan sebagai default. |
| G-18 | Pengujian otomatis. Laporan tidak memuat PHPUnit; hanya pengujian manual (P9, P10, P11, P12). | — | Tes otomatis dibuat baru sesuai permintaan Anda. |

## 6. Ringkasan cakupan fitur yang Anda minta

| Fitur (daftar Anda) | Bukti | Catatan |
|---|---|---|
| CRUD buku | P8 [K] (sebagian), P11 [K], **P7 [0]** | Direkonstruksi (G-01) |
| Pencarian dan pagination | P6, P8 [K] | OK |
| Filter kategori | P12 [K] di `/list-buku` | G-06 |
| Authentication | P9 [K] | OK |
| Middleware, hak akses admin/user | P10 [K] | OK |
| Upload/edit/hapus sampul | P11 [K] | OK |
| Dashboard dan statistik | Dashboard P9/P11, statistik P6/P8 | G-07 |
| Tampilan Card dan Table | P11 [N] | G-05 |
| Gallery upload/edit/delete | P12 [K] | OK (G-09) |
| Lightbox2 | P12 [K] | G-13 |
| Relasi One-to-Many Buku–Post | P12 [K] | C-01 |
| SEO `buku_seo` | P12 [K] | Backfill slug buku lama: narasi saja |
| Halaman List Buku | P12 [K] | G-08 |
| Detail Buku via slug | P12 [K] | G-08 |

Fitur tambahan dari laporan yang tidak ada di daftar Anda, tetapi **tidak boleh hilang**: seeder 20 buku, filter penulis, statistik, format Rupiah/tanggal, datepicker, flash message, validasi Bahasa Indonesia, CRUD Users, proteksi `403`, `/posts` (P5).

## 7. Keputusan yang diperlukan dari Anda

| ID | Pertanyaan | Rekomendasi |
|---|---|---|
| **D-01** | Tabel `posts` (C-01): bagaimana? (a) migration P5 diubah menjadi `title, description, picture` + `buku_id` (gabung satu), (b) pertahankan migration P5 lalu migration baru `ALTER` (hapus `content`, tambah `description`, `picture`, `buku_id`), (c) nama tabel lain. | **(b)**: riwayat P5 tetap utuh, skema akhir = P12. `/posts` dipertahankan tetapi tidak dipakai. |
| **D-02** | CRUD buku boleh semua user login (P10), atau admin saja? | Ikuti P10: semua user login. |
| **D-03** | Tambahkan filter kategori di `/buku` juga? | Tidak, kecuali Anda minta ([0]). |
| **D-04** | Tampilkan statistik di dashboard juga? | Tidak ([0]). Statistik tetap di `/buku`. |
| **D-05** | Seeder admin/user: email dan password? | `admin@example.test` / `user@example.test`, password diset lewat `.env`/seeder. |
| **D-06** | Nomor urut tabel: `$loop->iteration` biasa, atau berlanjut antar halaman (`$no`)? | Berlanjut antar halaman (maksud P8). |
| **D-07** | `/list-buku` dan `/detail-buku/{title}`: publik atau login? | Publik (halaman katalog SEO). Tanya jika Anda ingin sebaliknya. |
| **D-08** | Nama database. | `eloquentmodel` (dev), `eloquentmodel_test` (tes). |
| **D-10** | `laravel/ui` dipasang `--dev` (sesuai P9) atau require biasa? `Auth::routes()` dipakai di produksi. | Require biasa; `--dev` hanya jika Anda ingin persis laporan. |
| **D-11** | Hapus file foto galeri saat buku dihapus? Laporan hanya menghapus sampul, sedangkan `cascade` hanya menghapus record. | Ya (penyesuaian kecil, konsisten dengan niat P12). |
| **D-09** | Lokasi aplikasi. Clone berada di subfolder `ControllerMigrationLaravel/` dengan `.git` sendiri. Laragon memakai `www/<folder>/public` untuk auto virtual host. | Pindahkan isi clone ke root `EloquentModel/` (agar `eloquentmodel.test` jalan), `resource/` dan `docs/` tetap, tambahkan `resource/` ke `.gitignore`. |
