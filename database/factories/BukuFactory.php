<?php

namespace Database\Factories;

use App\Models\Buku;
use Illuminate\Database\Eloquent\Factories\Factory;

class BukuFactory extends Factory
{
    protected $model = Buku::class;

    public function definition()
    {
        return [
            'judul' => $this->faker->sentence(3),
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
