<?php

namespace Database\Seeders;

use App\Models\Buku;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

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
            Buku::create([
                'judul' => $faker->sentence(3),
                'penulis' => $faker->randomElement($penulis),
                'harga' => $faker->numberBetween(10000, 100000),
                'tgl_terbit' => $faker->date(),
            ]);
        }
    }
}
