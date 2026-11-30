
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Menambahkan lead time pada setiap produk.
        Schema::table('non_subsidi_produks', function (Blueprint $table) {
            $table->unsignedInteger('lead_time_hari')
                ->default(0)
                ->after('ukuran_kg');
        });

        // Nilai lead time awal mengikuti jurnal.
        DB::table('non_subsidi_produks')
            ->where('ukuran_kg', 5)
            ->update(['lead_time_hari' => 5]);

        DB::table('non_subsidi_produks')
            ->where('ukuran_kg', 12)
            ->update(['lead_time_hari' => 3]);

        DB::table('non_subsidi_produks')
            ->where('ukuran_kg', 50)
            ->update(['lead_time_hari' => 7]);

        // Memperbarui empat kriteria SAW.
        $kriteria = [
            'C1' => [
                'nama_kriteria' => 'Stok Tersedia',
                'bobot' => 30,
                'atribut' => 'cost',
            ],
            'C2' => [
                'nama_kriteria' => 'Permintaan Bulanan',
                'bobot' => 25,
                'atribut' => 'benefit',
            ],
            'C3' => [
                'nama_kriteria' => 'Penjualan Bulanan',
                'bobot' => 25,
                'atribut' => 'benefit',
            ],
            'C4' => [
                'nama_kriteria' => 'Lead Time',
                'bobot' => 20,
                'atribut' => 'benefit',
            ],
        ];

        foreach ($kriteria as $kode => $data) {
            DB::table('non_subsidi_kriterias')
                ->where('kode_kriteria', $kode)
                ->update($data);
        }
    }

    public function down(): void
    {
        // Mengembalikan kriteria awal sebelum migrasi ini.
        $kriteriaLama = [
            'C1' => [
                'nama_kriteria' => 'Tingkat Penjualan',
                'bobot' => 35,
                'atribut' => 'benefit',
            ],
            'C2' => [
                'nama_kriteria' => 'Permintaan Pelanggan',
                'bobot' => 25,
                'atribut' => 'benefit',
            ],
            'C3' => [
                'nama_kriteria' => 'Stok Tersedia',
                'bobot' => 25,
                'atribut' => 'cost',
            ],
            'C4' => [
                'nama_kriteria' => 'Stok Tidak Bergerak',
                'bobot' => 15,
                'atribut' => 'cost',
            ],
        ];

        foreach ($kriteriaLama as $kode => $data) {
            DB::table('non_subsidi_kriterias')
                ->where('kode_kriteria', $kode)
                ->update($data);
        }

        Schema::table('non_subsidi_produks', function (Blueprint $table) {
            $table->dropColumn('lead_time_hari');
        });
    }
};
