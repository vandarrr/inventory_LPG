<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NonSubsidiProduk extends Model
{
    protected $table = 'non_subsidi_produks';

    protected $fillable = [
        'kode_produk',
        'nama_produk',
        'ukuran_kg',
        'lead_time_hari',
        'deskripsi',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'ukuran_kg' => 'integer',
            'lead_time_hari' => 'integer',
            'status' => 'boolean',
        ];
    }

    public function transaksis(): HasMany
    {
        return $this->hasMany(
            NonSubsidiTransaksi::class,
            'non_subsidi_produk_id'
        );
    }

    public function permintaans(): HasMany
    {
        return $this->hasMany(
            NonSubsidiPermintaan::class,
            'non_subsidi_produk_id'
        );
    }

    public function getTotalMasukAttribute(): int
    {
        return (int) $this->transaksis()
            ->where('jenis_transaksi', 'masuk')
            ->sum('jumlah');
    }

    public function getTotalKeluarAttribute(): int
    {
        return (int) $this->transaksis()
            ->where('jenis_transaksi', 'keluar')
            ->sum('jumlah');
    }

    public function getStokTersediaAttribute(): int
    {
        return $this->total_masuk - $this->total_keluar;
    }
}