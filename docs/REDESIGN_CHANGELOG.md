# REDESIGN CHANGELOG — Kolofon Product Redesign & Code Refinement

Tanggal: 2026-11-30
Branch: `redesign/product-refinement`
Pendekatan: **Ponytail (Smallest Complete Change) + Editorial Book Archive Design System**

---

## 1. Ringkasan Perubahan Produk & Branding

- **Identitas Produk Baru:** **Kolofon** (*Katalog & Arsip Buku*) dengan tagline *"Catatan koleksi, sampul, dan dokumentasi buku."*
- **Wordmark Tipografis:** Diterapkan pada navbar (`layouts/app.blade.php`), halaman pembuka (`welcome.blade.php`), dan footer tanpa mengubah nama folder teknis (`EloquentModel`), nama tabel, kolom database, atau route aplikasi.

---

## 2. Perubahan Sistem Desain (`public/css/editorial.css`)

Menambahkan satu stylesheet ringan berbasis CSS Custom Properties (`public/css/editorial.css`) di atas Bootstrap 5.1.3 tanpa menambah dependensi npm baru:

- **Palet Warna Editorial:** Latar kertas hangat (`--ed-bg: #F7F5F0`), permukaan kartu/tabel putih bersih (`--ed-surface: #FFFFFF`) dengan garis batas tipis (`--ed-border: #E2DDD3`), tinta gelap (`--ed-ink: #1C1B19`), serta aksen merah bata / terracotta (`--ed-accent: #8C2D19`).
- **Tipografi Dua Keluarga Font:** Serif editorial (`Georgia` / `Iowan Old Style`) untuk wordmark, judul halaman, judul buku, dan angka ringkasan; sans-serif sistem untuk navigasi, tabel, input, dan angka harga tabular (`font-variant-numeric: tabular-nums`).
- **Perbaikan Komponen:**
  - Mengganti 4 kartu `shadow-sm` statistik dengan **Ledger Strip** (`.ed-ledger`) bersekat garis tipis.
  - Mengubah bingkai sampul buku menjadi **rasio potret 3:4** (`.ed-cover-frame`) agar sampul buku tidak terpotong lanskap.
  - Mengganti badge kategori cyan mencolok (`bg-info`) dengan pill editorial `.ed-badge-fiksi` dan `.ed-badge-nonfiksi`.
  - Mengganti tombol aksi kuning/merah menyala (`btn-warning`/`btn-danger`) pada setiap baris tabel dan kartu dengan tombol outline tenang (`.ed-action-edit` dan `.ed-action-delete`).
  - Menyembunyikan pseudo-element `::picker-icon` Chromium pada `.form-select` agar tidak muncul segitiga ganda di bawah teks pilihan.

---

## 3. Perubahan Desain & Copywriting per Halaman

| Halaman / View | Perubahan Utama |
|---|---|
| `resources/views/welcome.blade.php` | Menggantikan halaman instalasi default Laravel 8 berbahasa Inggris dengan halaman pengantar katalog **Kolofon** yang langsung menyediakan akses ke Katalog Buku dan Login Pengelola. |
| `resources/views/layouts/app.blade.php` | Navbar editorial (`navbar-expand-lg`, `white-space: nowrap`), wordmark **Kolofon \| KATALOG BUKU**, dropdown notifikasi admin, dan footer ringkas. |
| `resources/views/auth/login.blade.php` | Panel login terfokus (`max-width: 440px`) dengan tombol **Masuk** dan **Login dengan Google** (`@mail.ugm.ac.id`) tanpa dekorasi marketing berlebihan. |
| `resources/views/home.blade.php` | Menampilkan 4 statistik nyata dari database (`Total Koleksi`, `Kategori Fiksi`, `Kategori Nonfiksi`, `Foto Galeri`), panel notifikasi pendaftaran pengguna untuk admin, dan grid koleksi buku dengan tautan cepat `Detail` & `Edit`. |
| `resources/views/buku/index.blade.php` | Header halaman ringkas, ledger strip 4 statistik, panel pencarian & filter penulis satu baris, serta tab `Tampilan Card` (rasio sampul 3:4) dan `Tampilan Tabel` (thumbnail sampul 44×60px). |
| `resources/views/buku/{create,edit,_form}.blade.php` | Lebar formulir optimal (`max-width: 700px`), pengelompokan field 2 kolom untuk Penulis/Kategori dan Harga/Tanggal Terbit. |
| `resources/views/buku/search.blade.php` | Halaman pencarian judul/penulis yang bersih dengan tautan kembali ke Daftar Buku. |
| `resources/views/buku/list_buku.blade.php` | Memperbaiki judul redundan *"Katalog List Buku"* menjadi *"Katalog Buku"*, grid kartu rasio 3:4 dengan tombol `Lihat Detail dan Galeri`. |
| `resources/views/buku/detail_buku.blade.php` | Tata letak kolofon buku dengan sampul utama ber-Lightbox, tabel metadata `.ed-meta-table` berlatar transparan, dan galeri foto buku (`data-lightbox="galeri-buku"`). |
| `resources/views/gallery/{index,create,edit}.blade.php` | Grid foto galeri proporsional (`aspect-ratio: 4/3`) dan form unggah/edit galeri dengan lebar baca terukur. |
| `resources/views/users/{index,create,edit,_form}.blade.php` | Tabel manajemen pengguna dengan badge level `.ed-badge-admin` / `.ed-badge-user` dan form akun 2 kolom. |
| `resources/views/emails/{selamat_datang,login_baru}.blade.php` | Merapikan copywriting email agar ringkas dan natural sambil mempertahankan seluruh data wajib (nama, email, metode Google, waktu login, alamat IP, dan tombol dashboard). |

---

## 4. Refactoring Kode (Prinsip Ponytail)

1. **`app/Models/Buku.php` — Accessor `getSampulUrlAttribute()`:**
   Menyatukan logika pemeriksaan keberadaan file sampul (`Storage::disk('public')->exists(...) || file_exists(...)`) ke satu accessor `$buku->sampul_url`, sehingga menghapus **5 blok `@php ... @endphp` duplikat** di 4 file Blade (`home.blade.php`, `buku/index.blade.php`, `buku/list_buku.blade.php`, `buku/detail_buku.blade.php`).
2. **`app/Http/Controllers/BukuController.php` & `database/seeders/BukuSeeder.php` — Deduplikasi Pembuatan Slug:**
   Menghapus method privat `generateUniqueSlug()` di `BukuController` dan loop slug manual di `BukuSeeder` (~35 baris kode duplikat), karena `Buku::makeUniqueSlug()` dan hook `Buku::booted()` sudah menangani pembuatan slug unik secara terpusat.
3. **`app/Http/Controllers/HomeController.php` — Statistik Nyata & `withCount('photos')`:**
   Menyediakan angka ringkasan nyata dari database untuk dashboard dan menghindari query N+1 pada perhitungan foto per buku.

---

## 5. Dependensi yang Ditambahkan atau Dihapus

- **Tidak ada dependensi Composer atau npm baru yang ditambahkan.** Seluruh redesign dan refactoring menggunakan paket yang sudah terpasang.

---

## 6. Hasil Pengujian Fungsional & Visual

1. **Suite Pengujian Otomatis (`php artisan test`):**
   - **101 passed, 0 failed** (`AksesTest`, `AuthTest`, `Bab13GoogleSsoEmailQueueTest`, `BukuTest`, `GalleryTest`, `SampulKategoriTest`, `SeoDetailBukuTest`, `ExampleTest`).
2. **Pengujian Visual & Responsif di Browser (`http://127.0.0.1:8000`):**
   - Diverifikasi langsung melalui browser pada viewport desktop (`1280×800`) dan tablet (`862×790`) mencakup halaman `/`, `/login`, `/home`, `/buku` (tab Card & tab Tabel), `/list-buku`, `/detail-buku/{slug}`, `/gallery`, dan `/users`.
   - Tiga temuan visual pada iterasi pertama (wrapping navbar pada lebar 862px, panah ganda `::picker-icon` pada `<select class="form-select">`, dan latar tabel metadata pada halaman Detail Buku) telah diperbaiki dan diverifikasi ulang di browser.
