# TECH STACK

Status verifikasi: **V** = diperiksa langsung di mesin/berkas · **L** = dari laporan · **A** = asumsi (harus diverifikasi).

## 1. Yang diketahui dari proyek lama

| Komponen | Nilai | Sumber |
|---|---|---|
| Laravel | **8.83.29** | V — `composer.lock` clone |
| PHP (constraint) | `^7.3\|^8.0` | V — `composer.json` clone |
| Sanctum / Tinker / CORS / Guzzle | 2.15.1 / 2.11.1 / 2.2.0 / 7.15.5 | V — `composer.lock` |
| Laravel UI | `^3.4` (`composer require laravel/ui:^3.4 --dev`) | L — P9 Listing 3.1 |
| Scaffolding | `php artisan ui bootstrap --auth` | L — P9 Listing 3.2 |
| Bootstrap | **5.1.3** | L — P9 §3.2.3 |
| Build aset | Laravel Mix (`laravel-mix ^6.0.6`; `npm run dev`) | V (`package.json`) + L (P9) |
| Database | MySQL (`DB_CONNECTION=mysql`, host 127.0.0.1, port 3306, user `root`, password kosong) | L — P5 |
| Lightbox | Lightbox2 (berkas `lightbox.min.css`, `lightbox-plus-jquery.min.js` di `public/dist/`) | L — P12; versi **A** |
| Faker | `fakerphp/faker ^1.9.1` (di clone) | V |
| Penyimpanan berkas | Disk `public` + `php artisan storage:link` | L — P11 |
| Server dev | Laragon; laporan juga memakai `php artisan serve` (`http://localhost:8000`) | L — P9 |
| Versi PHP/MySQL/Node proyek lama | **Tidak tercatat** | — |

## 2. Lingkungan lokal saat ini (Laragon)

| Komponen | Terpasang | Status |
|---|---|---|
| PHP | 8.1.10 (ZTS, VS16 x64), satu-satunya versi di Laragon | V |
| Ekstensi PHP | curl, exif, fileinfo, gd, intl, mbstring, openssl, pdo_mysql, zip. **`pdo_sqlite` tidak aktif.** | V |
| MySQL | 8.0.30 (`mysqld` berjalan) | V |
| Apache | 2.4.54 (`httpd` berjalan) | V |
| Composer | 2.10.3 | V |
| Node | global **v24.20.0**; Laragon menyediakan `node-v18` | V |
| npm | 11.19.0 (global) | V |
| Git | tersedia | V |

## 3. Keputusan teknis

| ID | Keputusan | Alasan |
|---|---|---|
| T-01 | **Laravel tetap 8.83.29** (`^8.75`, terkunci oleh `composer.lock`). Tidak naik versi. | Kebutuhan Anda dan proyek lama. |
| T-02 | **PHP 8.1.10** (Laragon). Laravel 8.83.x mendukung PHP 8.1. Constraint `^7.3\|^8.0` sudah mencakup. | Kompatibel. Satu-satunya PHP yang tersedia. Verifikasi dengan `composer install` dan tes di Fase 0. |
| T-03 | **MySQL 8.0.30**, charset `utf8mb4`. | Sesuai laporan (MySQL). |
| T-04 | **`laravel/ui:^3.4`**. Pasang sebagai dev (sesuai P9) atau require biasa. | `Auth::routes()` dipakai di rute produksi. Pemasangan `--dev` sesuai laporan, tetapi di deploy tanpa dev dependency `Auth::routes()` akan gagal. **Keputusan D-10: ikuti laporan (`--dev`) lalu catat risikonya**. Usulan: gunakan require biasa. |
| T-05 | **Bootstrap 5.1.3 via Laravel Mix 6**. Jalankan `npm` dengan **Node 18** (dari Laragon), bukan Node 24. | Laravel Mix 6 / webpack 5 era Node 14–18. Kompatibilitas dengan Node 24 **belum diuji**. |
| T-06 | **Lightbox2** ditempatkan manual di `public/dist/` (bukan npm), mengikuti P12. Versi dipin saat unduh dan dicatat di sini. | Sesuai laporan. |
| T-07 | **Pengujian**: PHPUnit 9.5 (sudah di `require-dev`). Karena `pdo_sqlite` tidak aktif, tes memakai **database MySQL terpisah `eloquentmodel_test`** dengan `RefreshDatabase`. Jangan mengaktifkan `pdo_sqlite` tanpa persetujuan. | Mengubah `php.ini` Laragon di luar cakupan. |
| T-08 | Validasi dengan pesan Bahasa Indonesia, flash key `success` dan `error`. | P8, P10. |
| T-09 | Sintaks route array `[Controller::class,'method']`. `RouteServiceProvider::$namespace` tidak diaktifkan. | C-05 di `REFERENCE_AUDIT.md`. |
| T-10 | Locale: tetap `en` kecuali ada bukti `config/app.php` diubah. Pesan Indonesia lewat parameter `validate()`, bukan `lang/id`. | P8 memakai `$pesan` manual. |

## 4. Paket yang akan dipasang (hanya yang punya dasar)

| Paket | Fase | Dasar |
|---|---|---|
| `laravel/ui ^3.4` | 3 (P9) | P9 |
| `bootstrap ^5.1.3`, `@popperjs/core`, `sass`, `sass-loader` (dibawa `ui bootstrap`) | 3 | P9 |
| Lightbox2 (berkas statis) | 6 (P12) | P12 |

Tidak ada paket lain (mis. Intervention Image, Spatie, Livewire, Breeze) yang akan dipasang. Tidak ada dasarnya.

## 5. Perintah Laragon yang diharapkan

```powershell
cd d:\system\laragon\laragon\www\EloquentModel
composer install
copy .env.example .env     # lalu isi DB_DATABASE, APP_URL
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
# aset (Node 18 Laragon)
npm install ; npm run dev
php artisan test
```

URL lokal yang direncanakan: `http://eloquentmodel.test` (auto virtual host Laragon, bergantung D-09) atau `php artisan serve`.
