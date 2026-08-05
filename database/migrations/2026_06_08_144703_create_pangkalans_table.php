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
        Schema::create('pangkalans', function (Blueprint $table) {
    $table->id();

    $table->string('kode_pangkalan')->unique();
    $table->string('nama_pangkalan');
    $table->string('pemilik');

    $table->text('alamat');
    $table->string('kelurahan')->nullable();
    $table->string('kecamatan')->nullable();
    $table->string('kota')->nullable();

    $table->string('no_hp');
    $table->string('email')->nullable();

    $table->integer('kuota_3kg')->default(0);
    $table->integer('kuota_55kg')->default(0);
    $table->integer('kuota_12kg')->default(0);

    $table->enum('status', ['aktif', 'nonaktif'])
          ->default('aktif');

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pangkalans');
    }
};
