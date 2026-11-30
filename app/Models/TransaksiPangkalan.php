<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransaksiPangkalan extends Model
{
    use HasFactory;

    protected $table = 'transaksi_pangkalans';

    protected $fillable = [
        'nomor_transaksi',
        'tanggal_transaksi',
        'jenis_transaksi',
        'pangkalan_id',
        'supir',
        'kontak',
        'nomor_surat_jalan',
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
     * Untuk transaksi masuk, pangkalan_id bernilai NULL.
     * Untuk transaksi keluar, pangkalan_id berisi pangkalan tujuan.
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