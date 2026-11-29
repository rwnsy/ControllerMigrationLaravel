# DESIGN SYSTEM — Editorial Book Archive

Tanggal: 2026-11-30
Produk: **Kolofon** (`EloquentModel`)
Pendekatan Visual: **Editorial · Clean · Refined · Functional · Content-Focused**

---

## 1. Filosofi Visual

Buku adalah objek cetak dengan tekstur kertas, tinta gelap, dan proporsi potret (3:4). Oleh karena itu, sistem desain **Kolofon** meninggalkan tampilan dashboard SaaS generik (latar abu-abu kebiruan dingin `#f8fafc`, biru neon `#0d6efd`, badge cyan menyala `bg-info`, dan tombol kuning-merah mencolok) dan menggantinya dengan estetika **katalog penerbitan / ruang baca editorial**:

- Latar halaman berwarna kertas hangat (*Warm Alabaster Paper* `#F7F5F0`).
- Permukaan kartu dan tabel berwarna kertas bersih (`#FFFFFF`) dengan garis batas tipis seperti garis kolofon cetak (`1px solid #E4DFD5`), bukan bayangan tebal (`shadow-lg`).
- Aksen utama berwarna **Tinta Merah Bata / Terracotta** (`#8C2D19`) dan **Tinta Arang Gelap** (`#1E1E1C`) yang memberikan kontras tinggi (WCAG AAA/AA) dan nuansa literasi klasik.
- Sampul buku ditampilkan dalam **rasio potret buku (3:4)** sehingga komposisi tipografi sampul tidak terpotong secara paksa.

---

## 2. Color Palette (Design Tokens)

Seluruh token didefinisikan pada `public/css/editorial.css` menggunakan CSS Custom Properties:

| Token | Nilai Hex | Penggunaan | Kontras |
|---|---|---|---|
| `--ed-bg` | `#F7F5F0` | Latar utama halaman (*Warm Paper*) | — |
| `--ed-surface` | `#FFFFFF` | Permukaan tabel, panel form, dan kartu buku | — |
| `--ed-surface-subtle` | `#EFECE4` | Latar placeholder sampul kosong & header tabel | — |
| `--ed-border` | `#E2DDD3` | Garis pemisah tipis (*hairline border*) | — |
| `--ed-border-strong` | `#C8C1B4` | Garis input form & hover kartu | — |
| `--ed-ink` | `#1C1B19` | Teks utama, judul buku, dan angka statistik | 15.8:1 di atas `#F7F5F0` |
| `--ed-ink-secondary` | `#57534E` | Nama penulis, label form, dan metadata sekunder | 7.1:1 di atas `#FFFFFF` |
| `--ed-ink-muted` | `#78716C` | Petunjuk input (*helper text*) & tanggal terbit | 4.6:1 di atas `#FFFFFF` |
| `--ed-accent` | `#8C2D19` | Warna brand utama (*Editorial Terracotta*), tombol utama, link aktif | 7.4:1 dengan teks putih |
| `--ed-accent-hover` | `#6E2212` | State hover/active tombol utama | 9.6:1 dengan teks putih |
| `--ed-cat-fiksi-bg` / `-fg` | `#F3E8E2` / `#7C2D12` | Pill kategori **Fiksi** (hangat, tenang, tidak mencolok) | 7.8:1 |
| `--ed-cat-nonfiksi-bg` / `-fg` | `#E6ECE8` / `#1E3A2F` | Pill kategori **Nonfiksi** (hijau sage tua editorial) | 8.9:1 |
| `--ed-success-bg` / `-fg` | `#ECF3EE` / `#1B4332` | Alert keberhasilan operasi CRUD | 9.4:1 |
| `--ed-danger-bg` / `-fg` | `#FDF2F0` / `#9B2226` | Alert validasi error & aksi hapus | 7.2:1 |

---

## 3. Typography

Maksimal **dua keluarga font** dengan pembagian peran yang tegas:

1. **Font Heading & Judul Buku (`--ed-font-serif`):**
   `'Georgia', 'Iowan Old Style', 'Times New Roman', serif`
   - Digunakan pada: wordmark **Kolofon**, judul halaman (`h1`–`h4`), judul buku pada kartu/detail, dan angka statistik utama.
   - Memberikan karakter literasi dan membedakan judul karya dari elemen UI.
2. **Font Antarmuka & Data Tabel (`--ed-font-sans`):**
   `system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif`
   - Digunakan pada: navigasi, tabel data, input form, tombol, badge, harga (`font-variant-numeric: tabular-nums`), dan pesan validasi.

### Skala Tipografi
- **Judul Halaman (`h1` / `.ed-page-title`):** `1.625rem` (`26px`), `font-weight: 700`, `letter-spacing: -0.015em`, `line-height: 1.25`.
- **Judul Seksi (`h2` / `.ed-section-title`):** `1.2rem` (`19px`), `font-weight: 600`.
- **Judul Buku pada Kartu (`.ed-book-title`):** `1.05rem` (`16.8px`), serif, `font-weight: 600`, `line-height: 1.35`.
- **Teks Body & Tabel:** `0.9375rem` (`15px`), `line-height: 1.55`.
- **Metadata / Caption / Label:** `0.8125rem` (`13px`), `letter-spacing: 0.02em`.

---

## 4. Sistem Spacing & Layout

- **Lebar Kontainer Utama:** `max-width: 1140px` dengan padding horizontal `1.25rem` (mobile) hingga `2rem` (desktop).
- **Skala Spacing:** kelipatan `4px` / `8px` (`0.5rem`, `0.75rem`, `1rem`, `1.5rem`, `2rem`, `3rem`).
- **Radius Sudut:** kecil dan tajam (`4px` untuk input/tombol, `6px` untuk kartu dan panel). Tidak menggunakan `rounded-2xl` atau `rounded-pill` berlebihan kecuali pada indikator angka notifikasi.

---

## 5. Standar Komponen

1. **Navigation (`.ed-navbar`):**
   - Latar `#FFFFFF` dengan garis bawah `1px solid var(--ed-border)` tanpa drop-shadow kabur.
   - Wordmark **Kolofon** di kiri, tautan fungsi dengan indikator garis bawah tegas (`2px solid var(--ed-accent)`) saat aktif.
2. **Ledger Strip Statistik (`.ed-ledger`):**
   - Menggantikan 4 kartu `shadow-sm` terpisah dengan satu baris buku besar (*ledger bar*) bersekat garis vertikal tipis (`1px solid var(--ed-border)`).
   - Menampilkan label kecil huruf kapital (`TOTAL BUKU`, `TOTAL HARGA`, `HARGA TERTINGGI`, `HARGA TERENDAH`) dan nilai angka berformat tabular.
3. **Kartu Buku (`.ed-book-card`):**
   - Bingkai sampul dengan `aspect-ratio: 3 / 4` (dan fallback tinggi tetap untuk browser lama), latar `#EFECE4` untuk buku tanpa sampul dengan tipografi tenang *"Tidak ada sampul"*.
   - Aksi `Edit` dan `Hapus` tidak lagi menggunakan tombol kuning dan merah menyala berdampingan, melainkan tombol teks/outline halus (`.ed-btn-ghost` dan `.ed-btn-ghost-danger`) yang baru menegaskan warna saat di-hover/fokus.
4. **Tabel Pengelolaan Data (`.ed-table`):**
   - Header tabel dengan teks uppercase kecil (`0.75rem`, `letter-spacing: 0.05em`), baris berbatas halus, harga rata kanan/tabular, dan thumbnail sampul proporsional (`44px × 60px`).
5. **Formulir (`.ed-form-panel`):**
   - Lebar baca optimal (`max-width: 720px`) agar input tidak melebar berlebihan di layar desktop lebar.
   - Pengelompokan logis: Informasi Utama Buku (Judul, Penulis, Kategori) → Detail Terbitan (Harga, Tanggal Terbit) → Sampul Buku.
