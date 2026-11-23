<?php

namespace Database\Seeders;

use App\Models\Buku;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BukuSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();

        $penulis = [
            'Andrea Hirata',
            'Dewi Lestari',
            'Tere Liye',
            'Pramoedya Ananta Toer',
            'Habiburrahman El Shirazy',
        ];

        for ($i = 0; $i < 20; $i++) {
            $judul = $faker->sentence(3);
            $baseSlug = Str::slug($judul) ?: 'buku';
            $slug = $baseSlug;
            $counter = 1;
            while (Buku::where('buku_seo', $slug)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }

            $buku = new Buku([
                'judul' => $judul,
                'penulis' => $faker->randomElement($penulis),
                'harga' => $faker->numberBetween(10000, 100000),
                'tgl_terbit' => $faker->date(),
            ]);
            $buku->buku_seo = $slug;
            $buku->save();
        }
    }
}
