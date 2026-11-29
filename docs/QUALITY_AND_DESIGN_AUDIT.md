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
| **C-04** | `app/Http/Controllers/HomeController.php` | Mengambil `$bukus = Buku::latest()->get()` tanpa jumlah foto galeri dan tanpa ringkasan nyata koleksi. | Gunakan `Buku::withCount(['photos' => ...])->latest('id')->get()` dan kirimkan statistik nyata dari database ke dashboard. |
