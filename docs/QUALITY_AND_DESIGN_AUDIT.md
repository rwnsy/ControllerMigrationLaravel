# QUALITY AND DESIGN AUDIT — Audit Menyeluruh Sebelum Redesign

Tanggal Audit: 2026-11-30
Branch: `redesign/product-refinement`

---

## 1. Masalah Branding & Identitas Produk

1. **Nama aplikasi tidak konsisten:** Di `.env` tertulis `APP_NAME="SSO Login APP"`, di `welcome.blade.php` tertulis `Laravel` dengan tautan dokumentasi Laravel default, sedangkan di `layouts/app.blade.php` tertulis `Buku`.
2. **Halaman utama (`/`) masih template instalasi Laravel 8:** Ketika pengguna membuka root URL `/`, yang muncul adalah logo merah Laravel, Laracasts, Laravel News, dan Sponsor berbahasa Inggris—sama sekali tidak mencerminkan aplikasi pengelolaan buku.

---

## 2. Masalah UI/UX & Pola "Template / AI-Generated Look"

1. **Warna Bootstrap default yang mencolok:**
   - Penggunaan `.badge.bg-info.text-dark` (biru muda cyan `#0dcaf0`) pada setiap kartu buku dan baris tabel.
   - Penggunaan tombol `.btn-warning` (kuning menyala) dan `.btn-danger` (merah menyala) berdampingan pada setiap baris tabel dan setiap kartu buku, sehingga warna tombol aksi lebih mendominasi mata daripada judul buku dan sampulnya.
2. **Rasio sampul buku terpotong lanskap (`height: 220px; object-fit: cover`):**
   - Sampul buku umumnya berformat potret (`3:4`). Memaksa gambar sampul ke kotak lanskap `220px` memotong bagian atas dan bawah sampul buku.
3. **Penggunaan `card shadow-sm` untuk setiap elemen kecil:**
   - Statistik di halaman `/buku` dipecah menjadi 4 `card shadow-sm` terpisah di atas daftar kartu buku yang juga `card shadow-sm`, menciptakan tumpukan kotak bayangan yang padat.
4. **Formulir terlalu melebar di layar desktop:**
   - Pada `buku/create`, `buku/edit`, `gallery/create`, `gallery/edit`, dan `users/create`, elemen `<input>` membentang `100%` selebar kontainer `1140px`, sehingga sulit dipindai mata.
5. **Dashboard belum menampilkan ringkasan nyata koleksi:**
   - `home.blade.php` hanya menampilkan kartu ucapan selamat datang dan langsung mengulang grid buku tanpa ringkasan jumlah buku/kategori/foto galeri yang nyata dari database.

---

## 3. Masalah Copywriting

1. **Campuran istilah dan judul yang kaku:**
   - `"Katalog List Buku"` pada `list_buku.blade.php` (redundan antara *Katalog* dan *List*). Diperbaiki menjadi `"Katalog Buku"`.
   - `"Notifikasi Pendaftaran Pengguna Baru"` dan kalimat panjang di dashboard admin dapat dibuat lebih ringkas dan jelas tanpa menghilangkan informasi yang diuji.
   - Halaman `/` (`welcome.blade.php`) masih berbahasa Inggris bawaan framework.

---

## 4. Masalah Kualitas Kode (Evaluasi dengan Prinsip Ponytail)

| # | Lokasi | Masalah Kode | Solusi Ponytail (Smallest Complete Change) |
|---|---|---|---|
| **C-01** | `home.blade.php`, `buku/index.blade.php` (2x), `buku/list_buku.blade.php`, `buku/detail_buku.blade.php` | Blok `@php $adaSampul = $buku->sampul && (Storage::disk('public')->exists(...) \|\| file_exists(...)); @endphp` **diduplikasi 5 kali** di 4 berkas Blade. | Tambahkan 1 accessor `getSampulUrlAttribute(): ?string` pada model `App\Models\Buku`. Di seluruh Blade cukup `@if ($buku->sampul_url)`. Menghapus 5 blok `@php` di view. |
| **C-02** | `app/Http/Controllers/BukuController.php` & `database/seeders/BukuSeeder.php` | Method `generateUniqueSlug()` di `BukuController` dan loop slug di `BukuSeeder` menduplikasi logika `Buku::makeUniqueSlug()` yang sudah ada di model `Buku`. | Panggil `Buku::makeUniqueSlug()` dari `BukuController`, dan biarkan `BukuSeeder` mengandalkan hook `Buku::booted()` saat `Buku::create()`. Menghapus ~35 baris kode duplikat. |
| **C-03** | `resources/views/buku/*`, `gallery/*`, `home.blade.php` | Inline CSS berulang (`style="height: 220px; object-fit: cover;"`, `style="height: 160px; object-fit: cover;"`, `style="min-width: 320px;"`). | Pindahkan ke class CSS semantik pada `public/css/editorial.css` (`.ed-cover-frame`, `.ed-gallery-thumb`, `.ed-notif-menu`). |
| **C-04** | `app/Http/Controllers/HomeController.php` | Mengambil `$bukus = Buku::latest()->get()` tanpa jumlah foto galeri dan tanpa ringkasan nyata koleksi. | Gunakan query `COUNT()` langsung di database dan batasi tampilan koleksi terbaru di dashboard menjadi 8 buku (`take(8)`). |

---

## 5. Temuan Critical Review (Iterasi 2 — Evaluasi Kritis Pasca-Redesign)

Hasil critique menyeluruh sebagai Senior Product Designer & Senior Software Engineer menggunakan prinsip **Ponytail**:

| Prioritas | ID | Lokasi | Temuan Kritis | Perbaikan yang Diterapkan |
|---|---|---|---|---|
| **CRITICAL** | **CR-01** | `app/Http/Controllers/HomeController.php` & `resources/views/home.blade.php` | `HomeController@index` memuat seluruh tabel `books` ke memori PHP (`Buku::latest()->get()`) untuk menghitung kategori dengan `Collection::where()->count()` dan merender seluruh buku di `/home` tanpa batas, sehingga menduplikasi `/list-buku` dan membebani memori saat jumlah buku membesar. | Mengganti perhitungan koleksi di memori dengan query SQL `COUNT()` langsung (`Buku::count()`, `Buku::where('kategori', ...)->count()`) dan membatasi tampilan dashboard ke 8 buku terbaru (`latest('id')->take(8)->get()`). |
| **HIGH** | **CR-02** | `resources/views/buku/index.blade.php`, `home.blade.php`, `buku/list_buku.blade.php`, `buku/detail_buku.blade.php` | Halaman `/buku` adalah halaman pengelolaan CRUD, tetapi tab default yang aktif adalah `Tampilan Card` yang menampilkan deretan kotak abu-abu kosong 260px (`Tidak ada sampul`) untuk buku tanpa file sampul. | Menjadikan **`Tampilan Tabel`** sebagai tab aktif default pada `/buku`, menambahkan `text-nowrap` pada kolom harga/tanggal/aksi, serta mengganti kotak kosong pada Card view dengan **sampul tipografis** (`.ed-typographic-cover`) yang menampilkan judul serif, penulis, garis punggung buku, dan keterangan `Tidak ada sampul`. |
| **HIGH** | **CR-03** | `app/Http/Controllers/DashboardController.php` & `resources/views/gallery/{create,edit}.blade.php` | `DashboardController` hanya berisi class kosong yang meng-extend `HomeController` (melanggar aturan Ponytail: *no thin wrappers*). Selain itu, `gallery/create.blade.php` dan `gallery/edit.blade.php` menduplikasi ~50 baris form field yang identik. | Menghapus `DashboardController.php` dan mengarahkan route `notifikasi.baca-semua` langsung ke `HomeController@bacaSemua`. Mengekstrak partial `resources/views/gallery/_form.blade.php`. |
| **MEDIUM** | **CR-04** | Seluruh `resources/views/**` | Setiap halaman memiliki subjudul penjelas bergaya template AI di bawah `<h1>` (misal *"Tambah Buku — Catat judul baru ke dalam daftar koleksi buku"*), dan bar pencarian/filter dibungkus `.ed-panel` di bawah `.ed-ledger` (*box-on-box clutter*). | Menghapus subjudul deklaratif yang hanya mengulang judul halaman (menyisakan konteks dinamis seperti judul buku/akun yang sedang diedit atau jumlah total judul), serta melepas wrapper `.ed-panel` dari bar filter di `/buku`, `/list-buku`, dan `/buku/search`. |
| **MEDIUM** | **CR-05** | `resources/views/gallery/index.blade.php`, `buku/detail_buku.blade.php`, `welcome.blade.php` | Grid galeri 6 kolom (`col-lg-2`) membuat kartu galeri terlalu sempit (~140px) sehingga tombol `Edit` dan `Hapus` berdesakan. Selain itu, class `border-start-lg` pada `welcome.blade.php` bukan class valid Bootstrap 5. | Mengubah grid galeri menjadi 4 kolom proporsional (`col-6 col-md-4 col-lg-3`), mengganti `border-start-lg` dengan `.ed-welcome-aside` pada `public/css/editorial.css`, dan menyesuaikan warna `<code>` agar selaras dengan palet kertas hangat. |
| **LOW** | **CR-06** | `database/seeders/BukuSeeder.php` | Seeder menghasilkan kalimat Latin acak (`"Et id."`, `"Nihil repudiandae tempore."`) yang dipasangkan dengan penulis sastra Indonesia serta tidak mengisi kolom `kategori`, sehingga `Kategori Nonfiksi` selalu `0 judul`. | Memperbarui `BukuSeeder` dengan 20 judul buku Indonesia nyata dari ke-5 penulis wajib dengan distribusi kategori `Fiksi` (16 judul) dan `Nonfiksi` (4 judul). |
