<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        Produk::updateOrCreate(
            ['nama_produk' => 'LPG 3 Kg'],
            [
                'kategori_produk_id' => null,
                'deskripsi_produk' => 'Produk Gas LPG Subsidi ukuran 3 Kg.',
                'berat_bersih' => 3,
                'jenis_produk' => 'Gas LPG',
                'kemasan' => 'Tabung',
                'satuan' => 'Tabung',
                'harga_produk' => null,
                'jenis_harga' => null,
                'status' => 'aktif',
            ]
        );
    }
}
