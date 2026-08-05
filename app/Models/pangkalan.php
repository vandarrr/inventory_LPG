<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class pangkalan extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_pangkalan',
        'nama_pangkalan',
        'pemilik',
        'alamat',
        'kelurahan',
        'kecamatan',
        'kota',
        'no_hp',
        'email',
        'kuota_3kg',
        'kuota_55kg',
        'kuota_12kg',
        'status',
    ];
}