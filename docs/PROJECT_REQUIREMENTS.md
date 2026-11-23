# PROJECT REQUIREMENTS

Proyek: **EloquentModel** — aplikasi pengelolaan data buku (Laravel 8, praktikum PPW2 Pertemuan 5–12).
Legenda bukti: **[K]** ada kode di laporan · **[N]** hanya narasi · **[0]** tidak ada bukti (butuh keputusan). Sumber `Pn` = laporan Pertemuan n. Rincian konflik dan celah: `REFERENCE_AUDIT.md`.

## 1. Kebutuhan fungsional

### FR-1 Fondasi (P5)
| ID | Kebutuhan | Bukti |
|---|---|---|
| FR-1.1 | `PostController` resource, `Route::resource('posts', PostController::class)`, view `posts` (judul "Posts"). Sudah ada di clone. | [K] P5 |
| FR-1.2 | Migration `posts` (P5: `title`, `text content`, timestamps), dengan `down()` `dropIfExists`. | [K] P5, bentrok P12 → D-01 |

### FR-2 Model, seeder, daftar buku (P6)
| ID | Kebutuhan | Bukti |
|---|---|---|
| FR-2.1 | Tabel `books`: `id, judul, penulis, harga(int), tgl_terbit(date), timestamps`. | [K] P6 |
| FR-2.2 | Model `Buku` (`$table='books'`, `$fillable`, `$casts tgl_terbit => date`). | [K] P6 |
| FR-2.3 | `BukuSeeder` 20 data (Faker; penulis dari 5 nama tetap; harga 10.000–100.000; `sentence(3)`; `date()`), dipanggil dari `DatabaseSeeder`. | [K] P6 |
| FR-2.4 | `GET /buku` → `BukuController@index`, view `buku.index`. | [K] P6 |
| FR-2.5 | Filter penulis (dropdown "Semua Penulis", `onchange` submit, `selected` dipertahankan, daftar `distinct` urut). | [K] P6 |
| FR-2.6 | Statistik: total buku, total harga, harga tertinggi, harga terendah (Rupiah). | [K] P6 |
| FR-2.7 | Pencarian judul (`cari`, LIKE, nilai dipertahankan, pesan "Buku tidak ditemukan."). | [K] P6 |
| FR-2.8 | Tampilan kosong (`@forelse/@empty`). | [K] P6 |

### FR-3 Pelengkap CRUD (P7 gap, P8)
| ID | Kebutuhan | Bukti |
|---|---|---|
| FR-3.1 | CRUD buku dasar: `create`, `store`, `edit`, `update`, `destroy`, view `buku.create`, `buku.edit`; `Route::resource('buku')`. | [K] sebagian P8; dasar P7 **[0]** (rekonstruksi) |
| FR-3.2 | Format harga `Rp 123.000` dan tanggal `d-m-Y`. | [K] P8 |
| FR-3.3 | Datepicker HTML `type="date"` (nama `tgl_terbit`) di create dan edit. | [K] P8 |
| FR-3.4 | Flash message `success` untuk tambah ("Data buku berhasil ditambahkan."), ubah ("Data buku berhasil diperbarui."), hapus ("Data buku berhasil dihapus.") dan tampil di index. | [K] P8 |
| FR-3.5 | Validasi: `judul` dan `penulis` `required\|string\|max:255`; `harga` `required\|numeric\|min:0`; `tgl_terbit` `required\|date`; pesan Indonesia (P8 Listing 3.14); daftar error di form. | [K] P8 |
| FR-3.6 | Pagination 5 per halaman, `withQueryString()`, `links()`. | [K] P8 |
| FR-3.7 | `GET /buku/search` (`buku.search`): kata kunci `cari` pada `judul` ATAU `penulis`, urut `id desc`, `paginate(5)`, `appends`, view `buku.search` (form, tombol Cari, link Reset ke `buku.index`). | [K] P8 |
| FR-3.8 | Route `buku.index` harus bernama (agar link Reset bekerja). | [K] P8 |

### FR-4 Authentication (P9)
| ID | Kebutuhan | Bukti |
|---|---|---|
| FR-4.1 | Laravel UI `^3.4`, `ui bootstrap --auth`, `npm install && npm run dev`. | [K] |
| FR-4.2 | `Auth::routes(['register'=>false,'reset'=>false])`. `/register` dan `/password/reset` → 404. | [K] |
| FR-4.3 | Login (email+password, error kredensial, "Ingat Saya" dipertahankan, tanpa link lupa password), logout via POST. | [K] |
| FR-4.4 | Dashboard `/home` (`HomeController`, middleware `auth`, route bernama `home`). Redirect login → `/home`. | [K] |
| FR-4.5 | Layout `layouts.app` dengan navbar `@auth/@guest`, aset `css/app.css` + `js/app.js` dari Mix. | [K] |
| FR-4.6 | Seluruh halaman (daftar, tambah, edit, cari, login, dashboard) berbasis Bootstrap (navbar, card, tabel, tombol, pagination). | [K]/[N] |

### FR-5 Middleware dan hak akses (P10)
| ID | Kebutuhan | Bukti |
|---|---|---|
| FR-5.1 | Kolom `users.level` string default `user`; nilai `admin` atau `user`. | [K] |
| FR-5.2 | `UserController` resource (`users`), field `name,email,password,level`; password di-hash; `index` paginate(10) urut `id desc`. | [K] |
| FR-5.3 | Validasi user: `email unique` (update mengabaikan diri sendiri), `password` `required\|min:6` (store) / `nullable\|min:6` (update), `level in:admin,user`; pesan Indonesia (P10). | [K] |
| FR-5.4 | Hapus diri sendiri ditolak (flash `error`). | [K] |
| FR-5.5 | Middleware `Admin` (`$request->user()->level==='admin'` atau `abort(403,'Anda tidak memiliki akses.')`), alias `'admin'` di `Kernel`. | [K] |
| FR-5.6 | Grup route: `auth` membungkus `/home`, `buku.search`, `resource buku`; `admin` membungkus `resource users`. | [K] |
| FR-5.7 | Navbar: menu "Manajemen User" hanya untuk admin. | [K] |
| FR-5.8 | Matriks uji P10 Tabel 3.1: admin dan user bisa login dan membuka buku; hanya admin akses `/users`; user mendapat 403. | [K] |

### FR-6 Upload sampul, kategori, Card/Tabel, dashboard (P11)
| ID | Kebutuhan | Bukti |
|---|---|---|
| FR-6.1 | Kolom `books.sampul` string nullable. | [K] |
| FR-6.2 | `php artisan storage:link`; simpan di disk `public`, folder `sampul-buku`. | [K] |
| FR-6.3 | Validasi `sampul`: `nullable\|image\|mimes:jpg,jpeg,png,webp\|max:2048`. Form `enctype=multipart/form-data`. | [K] |
| FR-6.4 | Edit: tampilkan sampul lama, upload opsional; saat upload baru, hapus file lama. | [K] |
| FR-6.5 | Hapus buku juga menghapus file sampul. | [K] |
| FR-6.6 | Kolom `books.kategori` string default `Fiksi` nullable; pilihan `Fiksi`/`Nonfiksi`; validasi `nullable\|in:Fiksi,Nonfiksi`; `store` memakai `?? 'Fiksi'`. | [K] |
| FR-6.7 | Placeholder "Tidak ada sampul" bila file tidak ada. | [K] |
| FR-6.8 | Daftar buku punya dua tampilan: **Card** (grid responsif: sampul, kategori, judul, penulis, harga, aksi) dan **Tabel**, berpindah lewat tab Bootstrap. | [N] |
| FR-6.9 | Dashboard menampilkan koleksi buku (`Buku::latest()->get()`) dalam Card (sampul/placeholder, kategori, judul, penulis, harga). | [K] |

### FR-7 Gallery, Lightbox, SEO (P12)
| ID | Kebutuhan | Bukti |
|---|---|---|
| FR-7.1 | Model `Post` dan tabel `posts`: `buku_id` (FK nullable → `books`, `cascade`, setelah `id`), `title`, `description` text nullable, `picture` nullable. `$fillable = buku_id,title,description,picture`. | [K], konflik P5 → D-01 |
| FR-7.2 | `GalleryController` resource. `index`: `Post::with('buku')` hanya yang `picture` terisi, `id desc`, `paginate(30)`. | [K] |
| FR-7.3 | Route: `GET /gallery` (`gallery.index`) untuk user login; sisanya `resource('gallery')->except(['index'])` hanya admin. | [K] |
| FR-7.4 | Create: dropdown buku (`orderBy judul`), judul, deskripsi, file; validasi `buku_id required\|exists:books,id`, `title required\|max:255`, `description nullable`, `picture required\|image\|mimes:jpg,jpeg,png,webp\|max:2048`; simpan di `posts_image` (disk public). | [K] |
| FR-7.5 | Edit: ubah judul, deskripsi, buku pemilik, ganti gambar (hapus lama); tampilkan gambar lama. Delete: hapus record dan file. | [K]/[N] |
| FR-7.6 | Grid Card (`col-6 col-sm-4 col-md-3 col-lg-2`), menu "Gallery" aktif pada `gallery*`, pagination, pesan "Belum Ada Foto di Galeri". | [K] |
| FR-7.7 | Lightbox2 di `public/dist/` (`lightbox.min.css`, `lightbox-plus-jquery.min.js`), `data-lightbox="gallery"` dan `data-title="Judul - Buku: …"`. | [K] |
| FR-7.8 | Relasi: `Buku::photos()` `hasMany(Post::class,'buku_id')`; `Post::buku()` `belongsTo(Buku::class,'buku_id')`. | [K] |
| FR-7.9 | Kolom `books.buku_seo` string nullable, setelah `judul`; slug via `Str::slug`, unik dengan sufiks `-1`, `-2`…, default `buku`; dibuat di `store`, diperbarui di `update`; **backfill** untuk buku lama. | [K], backfill [N] |
| FR-7.10 | `GET /list-buku` → `BukuController@listBuku`: `cari` (judul), `kategori`, `orderBy id desc`, `paginate(12)->withQueryString()`, view `buku.list_buku`; tautan detail memakai `route('galeri.buku', $buku->buku_seo)`. | [K] |
| FR-7.11 | `GET /detail-buku/{title}` (`galeri.buku`) → `BukuController@galbuku`: `Buku::with('photos')->where('buku_seo',$title)->firstOrFail()`, view `buku.detail_buku` (info buku, sampul, foto galeri dengan `data-lightbox="galeri-buku"`). Slug tidak ada → 404. | [K] |

## 2. Kebutuhan non-fungsional

| ID | Kebutuhan |
|---|---|
| NFR-1 | Laravel 8.83.29, PHP 8.1 (Laragon), MySQL, Bootstrap 5, Eloquent. Lihat `TECH_STACK.md`. |
| NFR-2 | Struktur Laravel standar. Nama domain tetap Indonesia (`Buku`, `judul`, …) seperti laporan. Tidak ada refactor ke nama Inggris. |
| NFR-3 | Setiap fitur punya tes otomatis (Feature test) dan daftar pemeriksaan manual. Fitur dilaporkan "berhasil" hanya setelah tes dijalankan. |
| NFR-4 | Satu fase = satu commit terpisah, berurutan sesuai pertemuan. |
| NFR-5 | Setiap keputusan penting dicatat di `docs/` (bagian Keputusan). |
| NFR-6 | Tidak ada tabel, kolom, atau route di luar yang tercantum, kecuali disetujui (lihat tabel [0]). |
| NFR-7 | Keamanan dasar bawaan Laravel: CSRF, hashing, validasi sisi server, pembatasan akses di route (bukan hanya navbar). |

## 3. Daftar route target (dari laporan)

| Method | URI | Nama | Middleware | Controller | Sumber |
|---|---|---|---|---|---|
| GET | `/` | — | — | closure `welcome` | clone |
| resource | `/posts` | `posts.*` | — | `PostController` | P5 |
| GET/POST | `/login`, `/logout` | `login`, `logout` | — | `Auth\LoginController` | P9 |
| GET | `/home` | `home` | auth | `HomeController@index` | P9, P10 |
| GET | `/buku/search` | `buku.search` | auth | `BukuController@search` | P8, P10 |
| resource | `/buku` | `buku.*` | auth | `BukuController` | P5/P8, P10 |
| resource | `/users` | `users.*` | auth, admin | `UserController` | P10 |
| GET | `/gallery` | `gallery.index` | auth | `GalleryController@index` | P12 |
| resource except index | `/gallery` | `gallery.*` | auth, admin | `GalleryController` | P12 |
| GET | `/list-buku` | *(tidak disebut; usulan `buku.list`)* | **[0] D-07** | `BukuController@listBuku` | P12 |
| GET | `/detail-buku/{title}` | `galeri.buku` | **[0] D-07** | `BukuController@galbuku` | P12 |

> `/buku/search` harus didaftarkan **sebelum** `resource('buku')` agar tidak tertangkap `buku.show`.

## 4. Item [0] yang tidak akan dibuat tanpa persetujuan

Seeder admin/user (D-05), filter kategori di `/buku` (D-03), statistik di dashboard (D-04), unique index pada `buku_seo`, kolom/tabel tambahan apa pun, halaman `gallery.show`, registrasi publik, reset password.
