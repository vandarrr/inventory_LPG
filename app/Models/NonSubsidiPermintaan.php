<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NonSubsidiPermintaan extends Model
{
    protected $table = 'non_subsidi_permintaan';

    protected $fillable = [
        'nomor_permintaan',
        'non_subsidi_produk_id',
        'tanggal_permintaan',
        'nama_pelanggan',
        'kontak_pelanggan',
        'jumlah_diminta',
        'jumlah_terpenuhi',
        'status',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_permintaan' => 'date',
            'jumlah_diminta' => 'integer',
            'jumlah_terpenuhi' => 'integer',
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
     * Relasi ke seluruh transaksi barang keluar
     * yang berasal dari pemenuhan permintaan ini.
     */
    public function transaksis(): HasMany
    {
        return $this->hasMany(
            NonSubsidiTransaksi::class,
            'non_subsidi_permintaan_id'
        );
    }

    /**
     * Menghitung sisa permintaan.
     */
    public function getSisaPermintaanAttribute(): int
    {
        return max(
            0,
            $this->jumlah_diminta - $this->jumlah_terpenuhi
        );
    }
}
