<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transaksi_pangkalans', function (Blueprint $table) {
            $table->id();

            $table->string('nomor_transaksi')->unique();

            $table->date('tanggal_transaksi');

            $table->enum('jenis_transaksi', [
                'masuk',
                'keluar',
            ]);

            /*
             * Hanya digunakan ketika transaksi keluar.
             * Untuk transaksi masuk nilainya NULL.
             */
            $table->foreignId('pangkalan_id')
                ->nullable()
                ->constrained('pangkalans')
                ->nullOnDelete();

            $table->string('supir');

            $table->string('kontak');

            /*
             * Nomor surat jalan dari pengiriman.
             */
            $table->string('nomor_surat_jalan')->nullable();

            /*
             * Karena saat ini produk hanya LPG 3 Kg,
             * kita belum membutuhkan product_id di transaksi.
             */
            $table->unsignedInteger('jumlah');

            $table->text('keterangan')->nullable();

            /*
             * Menyimpan lokasi file dokumentasi.
             */
            $table->string('dokumentasi')->nullable();

            $table->timestamps();

            $table->index('tanggal_transaksi');
            $table->index('jenis_transaksi');
            $table->index('supir');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_pangkalans');
    }
};