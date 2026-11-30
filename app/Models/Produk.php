<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $fillable = [
        'nama_produk',
        'deskripsi_produk',
        'kategori_produk_id',
        'berat_bersih',
        'jenis_produk',
        'kemasan',
        'satuan',
        'harga_produk',
        'jenis_harga',
        'status',
    ];

    // Relasi lama dipertahankan untuk kompatibilitas.
    public function kategori()
    {
        return $this->belongsTo(KategoriProduk::class, 'kategori_produk_id');
    }

    public function varian()
    {
        return $this->hasMany(VarianProduk::class);
    }
}