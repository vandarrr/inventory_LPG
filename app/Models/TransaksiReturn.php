<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransaksiReturn extends Model
{
    use HasFactory;

    protected $table = 'transaksi_returns';

    protected $fillable = [
        'nomor_transaksi',
        'tanggal_transaksi',
        'jenis_transaksi',
        'pangkalan_id',
        'supir',
        'kontak',
        'nomor_referensi',
        'jumlah',
        'keterangan',
        'dokumentasi',
    ];

    protected $casts = [
        'tanggal_transaksi' => 'date',
        'jumlah' => 'integer',
    ];

    /**
     * Relasi ke data pangkalan.
     *
     * Return masuk:
     * pangkalan_id = NULL
     *
     * Return keluar:
     * pangkalan_id = pangkalan tujuan.
     */
    public function pangkalan(): BelongsTo
    {
        return $this->belongsTo(pangkalan::class, 'pangkalan_id');
    }

    /**
     * Scope untuk transaksi masuk.
     */
    public function scopeMasuk($query)
    {
        return $query->where('jenis_transaksi', 'masuk');
    }

    /**
     * Scope untuk transaksi keluar.
     */
    public function scopeKeluar($query)
    {
        return $query->where('jenis_transaksi', 'keluar');
    }
}