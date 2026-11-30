<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Akun awal (keputusan D-05: tidak ada di laporan; registrasi dinonaktifkan sehingga
 * akun pertama harus berasal dari seeder). Password dapat diatur lewat .env.
 */
class UserSeeder extends Seeder
{
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'admin@example.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make(env('SEED_ADMIN_PASSWORD', 'password')),
                'level' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@example.test'],
            [
                'name' => 'Pengguna Biasa',
                'password' => Hash::make(env('SEED_USER_PASSWORD', 'password')),
                'level' => 'user',
            ]
        );
    }
}
