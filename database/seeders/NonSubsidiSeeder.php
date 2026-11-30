<?php

namespace Database\Seeders;

use App\Models\NonSubsidiKriteria;
use App\Models\NonSubsidiProduk;
use Illuminate\Database\Seeder;

class NonSubsidiSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Produk LPG Non-Subsidi
        |--------------------------------------------------------------------------
        */

        $produks = [
            [
                'kode_produk' => 'NS-LPG-005',
                'nama_produk' => 'LPG Non-Subsidi 5 Kg',
                'ukuran_kg' => 5,
                'lead_time_hari' => 5,
                'deskripsi' => 'LPG Non-Subsidi ukuran 5 Kg',
            ],
            [
                'kode_produk' => 'NS-LPG-012',
                'nama_produk' => 'LPG Non-Subsidi 12 Kg',
                'ukuran_kg' => 12,
                'lead_time_hari' => 3,
                'deskripsi' => 'LPG Non-Subsidi ukuran 12 Kg',
            ],
            [
                'kode_produk' => 'NS-LPG-050',
                'nama_produk' => 'LPG Non-Subsidi 50 Kg',
                'ukuran_kg' => 50,
                'lead_time_hari' => 7,
                'deskripsi' => 'LPG Non-Subsidi ukuran 50 Kg',
            ],
        ];

        foreach ($produks as $produk) {
            NonSubsidiProduk::updateOrCreate(
                ['kode_produk' => $produk['kode_produk']],
                array_merge($produk, ['status' => true])
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Kriteria SAW - Sesuai Jurnal
        |--------------------------------------------------------------------------
        */

        $kriterias = [
            [
                'kode_kriteria' => 'C1',
                'nama_kriteria' => 'Stok Tersedia',
                'bobot' => 30,
                'atribut' => 'cost',
                'keterangan' => 'Jumlah stok LPG yang masih tersedia.',
            ],
            [
                'kode_kriteria' => 'C2',
                'nama_kriteria' => 'Permintaan',
                'bobot' => 25,
                'atribut' => 'benefit',
                'keterangan' => 'Total permintaan pelanggan dalam periode analisis.',
            ],
            [
                'kode_kriteria' => 'C3',
                'nama_kriteria' => 'Penjualan ',
                'bobot' => 25,
                'atribut' => 'benefit',
                'keterangan' => 'Total penjualan produk dalam periode analisis.',
            ],
            [
                'kode_kriteria' => 'C4',
                'nama_kriteria' => 'Lead Time',
                'bobot' => 20,
                'atribut' => 'benefit',
                'keterangan' => 'Waktu pengadaan produk dalam satuan hari.',
            ],
        ];

        foreach ($kriterias as $kriteria) {
            NonSubsidiKriteria::updateOrCreate(
                ['kode_kriteria' => $kriteria['kode_kriteria']],
                array_merge($kriteria, ['status' => true])
            );
        }
    }
}
