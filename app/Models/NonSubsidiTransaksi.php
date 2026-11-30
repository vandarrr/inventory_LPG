<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NonSubsidiTransaksi extends Model
{
    protected $table = 'non_subsidi_transaksis';

    protected $fillable = [
        'nomor_transaksi',
        'non_subsidi_produk_id',
        'non_subsidi_permintaan_id',
        'submission_token',
        'jenis_transaksi',
        'tanggal_transaksi',
        'jumlah',
        'pihak_nama',
        'pihak_kontak',
        'referensi',
        'keterangan',
        'dokumentasi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_transaksi' => 'date',
            'jumlah' => 'integer',
        ];
    }

    /**
     * Relasi ke produk LPG Non-Subsidi.
     */
    public function produk(): BelongsTo
    {
        return $this->belongsTo(
            NonSubsidiProduk::class,
            'non_subsidi_produk_id'
        );
    }

    /**
     * Relasi ke permintaan pelanggan.
     * Bernilai null untuk transaksi barang keluar manual.
     */
    public function permintaan(): BelongsTo
    {
        return $this->belongsTo(
            NonSubsidiPermintaan::class,
            'non_subsidi_permintaan_id'
        );
    }
}
