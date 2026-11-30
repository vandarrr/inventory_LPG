<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->decimal('berat_bersih', 8, 2)->default(3);
            $table->string('jenis_produk')->default('Gas LPG');
            $table->string('kemasan')->default('Tabung');
            $table->string('satuan')->default('Tabung');
            $table->unsignedBigInteger('harga_produk')->nullable();
            $table->string('jenis_harga')->nullable();
            $table->string('status')->default('aktif');
        });
    }

    public function down(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->dropColumn([
                'berat_bersih',
                'jenis_produk',
                'kemasan',
                'satuan',
                'harga_produk',
                'jenis_harga',
                'status',
            ]);
        });
    }
};