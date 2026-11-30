<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Administrator
        User::updateOrCreate(
            ['email' => env('USER_EMAIL', 'admin@admin.com')],
            [
                'name' => env('USER_NAME', 'Administrator'),
                'password' => Hash::make(
                    env('USER_PASSWORD', 'admin321')
                ),
            ]
        );

        // Produk LPG 3 Kg
        $this->call(ProdukSeeder::class);

        // Produk dan kriteria LPG Non-Subsidi
        $this->call(NonSubsidiSeeder::class);
    }
}
