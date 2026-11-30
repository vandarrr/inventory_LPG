
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('non_subsidi_transaksis', function (Blueprint $table) {
            $table->foreignId('non_subsidi_permintaan_id')
                ->nullable()
                ->after('non_subsidi_produk_id')
                ->constrained('non_subsidi_permintaan')
                ->nullOnDelete();

            $table->string('submission_token', 64)
                ->nullable()
                ->unique()
                ->after('dokumentasi');
        });
    }

    public function down(): void
    {
        Schema::table('non_subsidi_transaksis', function (Blueprint $table) {
            $table->dropForeign(['non_subsidi_permintaan_id']);
            $table->dropColumn('non_subsidi_permintaan_id');
            $table->dropUnique(['submission_token']);
            $table->dropColumn('submission_token');
        });
    }
};
