<?php

namespace Database\Seeders;

use App\Models\Buku;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('id_ID');

        $katalog = [
            ['judul' => 'Laskar Pelangi', 'penulis' => 'Andrea Hirata', 'kategori' => 'Fiksi', 'tgl' => '2005-09-01'],
            ['judul' => 'Sang Pemimpi', 'penulis' => 'Andrea Hirata', 'kategori' => 'Fiksi', 'tgl' => '2006-07-15'],
            ['judul' => 'Edensor', 'penulis' => 'Andrea Hirata', 'kategori' => 'Fiksi', 'tgl' => '2007-05-20'],
            ['judul' => 'Padang Bulan', 'penulis' => 'Andrea Hirata', 'kategori' => 'Fiksi', 'tgl' => '2010-06-10'],
            ['judul' => 'Supernova: Ksatria, Puteri, dan Bintang Jatuh', 'penulis' => 'Dewi Lestari', 'kategori' => 'Fiksi', 'tgl' => '2001-02-14'],
            ['judul' => 'Filosofi Kopi: Kumpulan Cerita dan Prosa', 'penulis' => 'Dewi Lestari', 'kategori' => 'Nonfiksi', 'tgl' => '2006-04-12'],
            ['judul' => 'Perahu Kertas', 'penulis' => 'Dewi Lestari', 'kategori' => 'Fiksi', 'tgl' => '2009-08-18'],
            ['judul' => 'Aroma Karsa', 'penulis' => 'Dewi Lestari', 'kategori' => 'Fiksi', 'tgl' => '2018-03-16'],
            ['judul' => 'Hafalan Shalat Delisa', 'penulis' => 'Tere Liye', 'kategori' => 'Fiksi', 'tgl' => '2005-11-10'],
            ['judul' => 'Negeri Para Bedebah', 'penulis' => 'Tere Liye', 'kategori' => 'Fiksi', 'tgl' => '2012-07-04'],
            ['judul' => 'Rindu', 'penulis' => 'Tere Liye', 'kategori' => 'Fiksi', 'tgl' => '2014-10-01'],
            ['judul' => 'Catatan Tentang Kehidupan dan Literasi', 'penulis' => 'Tere Liye', 'kategori' => 'Nonfiksi', 'tgl' => '2019-01-22'],
            ['judul' => 'Bumi Manusia', 'penulis' => 'Pramoedya Ananta Toer', 'kategori' => 'Fiksi', 'tgl' => '1980-08-25'],
            ['judul' => 'Anak Semua Bangsa', 'penulis' => 'Pramoedya Ananta Toer', 'kategori' => 'Fiksi', 'tgl' => '1981-04-10'],
            ['judul' => 'Jejak Langkah', 'penulis' => 'Pramoedya Ananta Toer', 'kategori' => 'Fiksi', 'tgl' => '1985-03-05'],
            ['judul' => 'Nyanyi Sunyi Seorang Bisu', 'penulis' => 'Pramoedya Ananta Toer', 'kategori' => 'Nonfiksi', 'tgl' => '1995-06-15'],
            ['judul' => 'Ayat-Ayat Cinta', 'penulis' => 'Habiburrahman El Shirazy', 'kategori' => 'Fiksi', 'tgl' => '2004-12-01'],
            ['judul' => 'Ketika Cinta Bertasbih', 'penulis' => 'Habiburrahman El Shirazy', 'kategori' => 'Fiksi', 'tgl' => '2007-09-12'],
            ['judul' => 'Dalam Mihrab Cinta', 'penulis' => 'Habiburrahman El Shirazy', 'kategori' => 'Fiksi', 'tgl' => '2010-03-21'],
            ['judul' => 'Catatan Perjalanan Sastra Pesantren', 'penulis' => 'Habiburrahman El Shirazy', 'kategori' => 'Nonfiksi', 'tgl' => '2016-05-09'],
        ];

        foreach ($katalog as $item) {
            Buku::create([
                'judul' => $item['judul'],
                'penulis' => $item['penulis'],
                'kategori' => $item['kategori'],
                'harga' => $faker->numberBetween(10000, 100000),
                'tgl_terbit' => $item['tgl'],
            ]);
        }
    }
}
