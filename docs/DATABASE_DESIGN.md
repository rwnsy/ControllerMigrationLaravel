# DATABASE DESIGN

DBMS: MySQL 8.0.30 (Laragon), engine InnoDB, `utf8mb4`. Nama DB: `eloquentmodel` (dev) dan `eloquentmodel_test` (tes), sesuai usulan D-08. Proyek lama memakai `controllermigration` untuk P5 (nama final tidak tercatat).

Semua kolom di bawah **hanya** yang tercantum di laporan. Kolom bertanda ⚠ punya konflik atau asumsi.

## 1. ERD

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        timestamp email_verified_at
        string password
        string remember_token
        string level "default user (P10)"
        timestamps created_updated
    }
    BOOKS {
        bigint id PK
        string judul
        string buku_seo "nullable, after judul (P12)"
        string penulis
        int harga
        date tgl_terbit
        timestamps created_updated
        string sampul "nullable (P11)"
        string kategori "default Fiksi, nullable (P11)"
    }
    POSTS {
        bigint id PK
        bigint buku_id FK "nullable, cascade (P12)"
        string title
        text description "nullable (P12)"
        string picture "nullable (P12)"
        timestamps created_updated
    }
    BOOKS ||--o{ POSTS : "hasMany photos / belongsTo buku"
```

`users` tidak berelasi dengan `books`/`posts` di laporan mana pun. Tidak ada kolom `user_id`, dan tidak akan ditambahkan.

## 2. Tabel `users` (P9, P10)

| Kolom | Tipe | Catatan | Sumber |
|---|---|---|---|
| id, name, email (unique), email_verified_at, password, remember_token, timestamps | default Laravel 8 | Migration default sudah ada di clone (`2014_10_12_000000_create_users_table.php`); isi diverifikasi di Fase 0. | clone |
| `level` | `string`, default `'user'` | Migration `add_level_to_users_table --table=users`. `down()`: `dropColumn('level')`. | [K] P10 |

Model `User`: `level` harus masuk `$fillable` (G-10, inferensi dari `User::create([... 'level'])`).

## 3. Tabel `books` (P6, P11, P12)

Dibangun lewat migration terpisah per pertemuan (urutan kronologis laporan):

| Urutan | Migration | Isi `up()` | Sumber |
|---|---|---|---|
| 1 | `*_book_migration` (create `books`) | `id()`, `string('judul')`, `string('penulis')`, `integer('harga')`, `date('tgl_terbit')`, `timestamps()` | [K] P6 |
| 2 | `add_sampul_to_books_table` | `string('sampul')->nullable()` | [K] P11 |
| 3 | `add_kategori_to_books_table` (nama berkas tidak disebut) | `string('kategori')->default('Fiksi')->nullable()` | [K] P11 |
| 4 | `add_buku_seo_to_books_table` | `string('buku_seo')->nullable()->after('judul')` | [K] P12 |

Urutan kolom akhir: `id, judul, buku_seo, penulis, harga, tgl_terbit, created_at, updated_at, sampul, kategori`.

Model `Buku` (`app/Models/Buku.php`):
- `$table = 'books'`
- `$fillable = ['judul','penulis','kategori','harga','tgl_terbit','sampul']` (P11 Kode 3.4). `buku_seo` **tidak** ada di `$fillable` di laporan; laporan mengisinya lewat properti (`$buku->buku_seo = …`). Ikuti itu.
- `$casts = ['tgl_terbit' => 'date']`
- `photos()` → `hasMany(Post::class, 'buku_id')`

Aturan data:
- `kategori` ∈ {`Fiksi`, `Nonfiksi`} (validasi `in:`, bukan ENUM DB).
- `buku_seo`: slug unik dibuat di aplikasi (`generateUniqueSlug`). **Tidak ada unique index di laporan**, jadi tidak dibuat. Mengusulkan unique index butuh persetujuan.
- `harga`: integer (Rupiah penuh).
- `sampul`: path relatif di disk `public` (`sampul-buku/<hash>.<ext>`).

## 4. Tabel `posts` (P5 → P12) ⚠ konflik C-01

| Versi | Kolom | Sumber |
|---|---|---|
| P5 (ada di clone) | `id, title, content(text, NOT NULL), timestamps` | [K] |
| P12 (target) | `id, title, description(text nullable), picture(string nullable), timestamps`, lalu `buku_id` (foreignId nullable, after `id`, constrained `books`, onDelete cascade) | [K] |

P12 memakai `Schema::create('posts')`, sehingga tidak dapat berjalan di atas migration P5 tanpa menghapus tabel lebih dulu. Tidak ada bukti bagaimana proyek lama menyelesaikannya.

**Rekomendasi (menunggu D-01):** opsi (b)
1. Pertahankan migration P5 apa adanya (riwayat dan `/posts` tetap).
2. Migration baru `alter_posts_for_gallery`: `dropColumn('content')`, tambah `description`, `picture`.
3. Migration terpisah `add_buku_id_to_posts_table` (persis Kode 3.3 P12).

Model `Post`: `$fillable = ['buku_id','title','description','picture']` (P12 Kode 3.4), `buku()` → `belongsTo(Buku::class,'buku_id')`.

Catatan perilaku:
- `onDelete('cascade')` menghapus record foto saat buku dihapus, **tetapi tidak menghapus berkas**. P12 menyatakan penghapusan berkas "perlu ditangani melalui kode aplikasi", sementara kode `BukuController::destroy` di P11 hanya menghapus sampul. Ini **celah**: file galeri buku yang dihapus bisa yatim. Perbaikan (menghapus file foto di `BukuController::destroy`) adalah penyesuaian kecil yang konsisten dengan niat P12. Perlu persetujuan sebelum dibuat (D-11).
- `buku_id` nullable → foto lama tanpa buku muncul di `/gallery` dengan "-".

## 5. Tabel bawaan Laravel yang tetap ada

| Tabel | Asal | Catatan |
|---|---|---|
| `password_resets` | clone | Tidak dipakai (reset dinonaktifkan), tetap ada karena bawaan. |
| `failed_jobs` | clone | Bawaan. |
| `personal_access_tokens` | clone (Sanctum) | Bawaan, tidak dipakai laporan. |
| `migrations` | Laravel | Otomatis. |

Tidak ada tabel `sessions`/`cache`/`jobs`: `SESSION_DRIVER=file`, `CACHE_DRIVER=file`, `QUEUE_CONNECTION=sync` (dari `.env.example`).

## 6. Urutan migration (target)

| # | Berkas | Fase |
|---|---|---|
| 1–4 | users, password_resets, failed_jobs, personal_access_tokens (bawaan) | 0 |
| 5 | `2026_09_14_014147_post_migration` (clone, P5) | 0 |
| 6 | create `books` | 1 |
| 7 | add `level` to `users` | 4 |
| 8 | add `sampul` to `books` | 5 |
| 9 | add `kategori` to `books` | 5 |
| 10 | alter `posts` untuk gallery (D-01) | 6 |
| 11 | add `buku_id` to `posts` | 6 |
| 12 | add `buku_seo` to `books` (+ backfill slug buku yang sudah ada) | 6 |

> Timestamp nama berkas migration baru harus **lebih besar** dari `2026_09_14_014147` agar urutan terjaga. Migration `books` harus lebih awal dari migration `buku_id` (FK).

## 7. Seeder

| Seeder | Isi | Sumber |
|---|---|---|
| `BukuSeeder` | 20 baris `Buku::create` (Faker): `judul=sentence(3)`, `penulis=randomElement([Andrea Hirata, Dewi Lestari, Tere Liye, Pramoedya Ananta Toer, Habiburrahman El Shirazy])`, `harga=numberBetween(10000,100000)`, `tgl_terbit=date()` | [K] P6 |
| `DatabaseSeeder` | `$this->call(BukuSeeder::class)` | [K] P6 |
| `UserSeeder` (admin dan user) | **[0]** tidak ada di laporan; usulan D-05 | — |

Catatan: seeder dijalankan setelah migration `kategori` dan `buku_seo` ada, sehingga baris seed mendapat `kategori='Fiksi'` (default) dan `buku_seo` perlu diisi. Seeder harus mengisi `buku_seo` agar `/detail-buku/…` bisa dites. Penyesuaian kecil, tercatat sebagai keputusan teknis.
