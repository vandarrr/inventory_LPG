<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('non_subsidi_transaksis', function (Blueprint $table) {
            $table->id();

            $table->string('nomor_transaksi', 50)->unique();

            $table->foreignId('non_subsidi_produk_id')
                ->constrained('non_subsidi_produks')
                ->restrictOnDelete();

            $table->enum('jenis_transaksi', ['masuk', 'keluar']);

            $table->date('tanggal_transaksi');

            $table->unsignedInteger('jumlah');

            $table->string('pihak_nama', 150)->nullable();
            $table->string('pihak_kontak', 30)->nullable();

            $table->string('referensi', 100)->nullable();

            $table->text('keterangan')->nullable();

            $table->string('dokumentasi')->nullable();

            $table->timestamps();

            $table->index(
    ['jenis_transaksi', 'tanggal_transaksi'],
    'ns_transaksi_jenis_tanggal_idx'
);

$table->index(
    ['non_subsidi_produk_id', 'tanggal_transaksi'],
    'ns_transaksi_produk_tanggal_idx'
);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('non_subsidi_transaksis');
    }
};