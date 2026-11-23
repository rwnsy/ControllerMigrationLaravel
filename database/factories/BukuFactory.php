<?php

namespace Database\Factories;

use App\Models\Buku;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class BukuFactory extends Factory
{
    protected $model = Buku::class;

    public function definition()
    {
        $judul = $this->faker->sentence(3);

        return [
            'judul' => $judul,
            'buku_seo' => Str::slug($judul) . '-' . $this->faker->unique()->numberBetween(1, 999999),
            'penulis' => $this->faker->randomElement([
                'Andrea Hirata', 'Dewi Lestari', 'Tere Liye',
                'Pramoedya Ananta Toer', 'Habiburrahman El Shirazy',
            ]),
            'kategori' => $this->faker->randomElement(['Fiksi', 'Nonfiksi']),
            'harga' => $this->faker->numberBetween(10000, 100000),
            'tgl_terbit' => $this->faker->date(),
            'sampul' => null,
        ];
    }
}
