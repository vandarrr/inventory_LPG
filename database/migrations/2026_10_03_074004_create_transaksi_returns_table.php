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
        Schema::create('transaksi_returns', function (Blueprint $table) {
            $table->id();

            $table->string('nomor_transaksi')->unique();

            $table->date('tanggal_transaksi');

            $table->enum('jenis_transaksi', [
                'masuk',
                'keluar',
            ]);

            /*
             * Untuk transaksi masuk:
             * sumber = supir.
             *
             * Untuk transaksi keluar:
             * tujuan = pangkalan.
             *
             * Pangkalan hanya diisi ketika transaksi keluar.
             */
            $table->foreignId('pangkalan_id')
                ->nullable()
                ->constrained('pangkalans')
                ->nullOnDelete();

            $table->string('supir');

            $table->string('kontak');

            /*
             * Nomor referensi/surat jalan jika ada.
             */
            $table->string('nomor_referensi')->nullable();

            $table->unsignedInteger('jumlah');

            $table->text('keterangan')->nullable();

            /*
             * Dokumentasi foto transaksi.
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
        Schema::dropIfExists('transaksi_returns');
    }
};