# BRAND GUIDELINES — Kolofon

Tanggal: 2026-11-30
Repository Teknis: `EloquentModel` · Identitas Produk: **Kolofon**

---

## 1. Tujuan dan Pengguna Aplikasi

Aplikasi ini adalah sistem pencatatan katalog buku dan dokumentasi visual (sampul serta foto fisik buku) untuk lingkungan akademik/kampus (terintegrasi dengan SSO Google `@mail.ugm.ac.id`).

Dua kelompok pengguna utama:
1. **Pengelola Koleksi (Pengguna Terdaftar & Pustakawan/Admin):** mencatat data buku baru, memperbarui harga dan tanggal terbit, mengunggah sampul, mendokumentasikan foto fisik buku ke galeri, serta mengelola akses pengguna.
2. **Pembaca / Penelusur Katalog:** menelusuri daftar buku berdasarkan judul, penulis, atau kategori (`Fiksi` dan `Nonfiksi`), serta melihat detail terbitan dan dokumentasi foto buku melalui URL yang bersih (`/detail-buku/{slug}`).

---

## 2. Eksplorasi & Pemilihan Nama Produk

Untuk menghilangkan kesan proyek latihan generik (*"Data Buku"*, *"SSO Login APP"*, atau nama SaaS tiruan seperti *BookHub* / *SmartLibrary*), dievaluasi tiga alternatif nama yang berakar pada dunia perbukuan dan pengarsipan:

| Alternatif | Makna & Asosiasi | Evaluasi |
|---|---|---|
| **1. Kolofon** | Dalam dunia penerbitan dan perbukuan, *kolofon* adalah catatan identitas di bagian buku yang memuat metadata krusial terbitan: judul, penulis, tanggal cetak/terbit, dan keterangan fisik buku. | **Terpilih.** Paling akurat menggambarkan fungsi aplikasi (pencatatan metadata buku, tanggal terbit, sampul, dan dokumentasi fisik), singkat, mudah diingat, dan memiliki wibawa editorial. |
| **2. Pustaka Kalpa** | *Kalpa* bermakna rentang waktu panjang; menyiratkan arsip pustaka yang bertahan lama. | Terdengar puitis, tetapi kurang langsung menjelaskan fungsi pencatatan metadata buku. |
| **3. Rak Aksara** | Menggambarkan rak penyimpanan karya tulis secara lugas. | Cukup hangat, namun terasa lebih cocok untuk toko buku ritel dibanding katalog dan arsip dokumentasi buku. |

### Identitas Terpilih
- **Nama Produk:** **Kolofon**
- **Descriptor:** *Katalog & Arsip Buku*
- **Tagline:** *"Catatan koleksi, sampul, dan dokumentasi buku."*
- **Wordmark Tipografis:** Ditampilkan dengan huruf serif editorial (`Georgia` / `Iowan Old Style`) berukuran tegas dengan sub-label kecil (`KATALOG BUKU`) tanpa ikon klip-art atau logo dekoratif berlebihan.

---

## 3. Karakter Produk & Komunikasi (Tone of Voice)

1. **Lugas dan Membumi:** Berbicara seperti pustakawan atau editor buku yang rapi—langsung menyebutkan fungsi tanpa basa-basi pemasaran.
2. **Bebas Slogan AI:** Tidak menggunakan kalimat seperti *"Kelola koleksi buku Anda dengan mudah dan efisien"* atau *"Selamat datang di platform digital kami"*.
3. **Konsisten Berbahasa Indonesia:** Istilah navigasi, label formulir, tombol aksi, dan pesan status menggunakan Bahasa Indonesia yang natural (dengan tetap mempertahankan istilah teknis/kontrak yang diuji pada sistem seperti `Dashboard`, `Gallery`, `Login`, `Logout`, `Tampilan Card`, `Tampilan Tabel`).

### Prinsip Penulisan Antarmuka (Copywriting Rules)
- **Judul Halaman:** Maksimal 2–3 kata benda yang jelas (`Daftar Buku`, `Katalog Buku`, `Tambah Buku`, `Edit Buku`, `Gallery Foto`, `Manajemen User`).
- **Tombol Aksi:** Kata kerja aktif dan spesifik (`Simpan Buku`, `Simpan Perubahan`, `Unggah ke Galeri`, `Cari`, `Reset`, `Lihat Detail dan Galeri`).
- **Pesan Kosong (Empty State):** Menyatakan fakta secara tenang tanpa tanda seru berlebihan (`Buku tidak ditemukan.`, `Belum Ada Foto di Galeri`).
- **Pesan Validasi & Status:** Menyebutkan apa yang kurang dan bagaimana memperbaikinya (`Judul buku wajib diisi.`, `Ukuran foto sampul maksimal 2 MB.`).
