<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('non_subsidi_kriterias', function (Blueprint $table) {
            $table->id();

            $table->string('kode_kriteria', 20)->unique();
            $table->string('nama_kriteria', 100);

            $table->decimal('bobot', 5, 2);

            $table->enum('atribut', ['benefit', 'cost']);

            $table->text('keterangan')->nullable();

            $table->boolean('status')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('non_subsidi_kriterias');
    }
};