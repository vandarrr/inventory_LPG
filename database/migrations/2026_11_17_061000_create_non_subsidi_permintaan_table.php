<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('non_subsidi_permintaan', function (Blueprint $table) {
            $table->id();

            $table->string('nomor_permintaan', 50)->unique();

            $table->foreignId('non_subsidi_produk_id')
                ->constrained('non_subsidi_produks')
                ->restrictOnDelete();

            $table->date('tanggal_permintaan');

            $table->string('nama_pelanggan', 150);
            $table->string('kontak_pelanggan', 30)->nullable();

            $table->unsignedInteger('jumlah_diminta');
            $table->unsignedInteger('jumlah_terpenuhi')->default(0);

            $table->enum('status', [
                'menunggu',
                'sebagian',
                'terpenuhi',
                'dibatalkan',
            ])->default('menunggu');

            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->index(
    ['status', 'tanggal_permintaan'],
    'ns_permintaan_status_tanggal_idx'
);

$table->index(
    ['non_subsidi_produk_id', 'tanggal_permintaan'],
    'ns_permintaan_produk_tanggal_idx'
);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('non_subsidi_permintaan');
    }
};