<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NonSubsidiKriteria extends Model
{
    protected $table = 'non_subsidi_kriterias';

    protected $fillable = [
        'kode_kriteria',
        'nama_kriteria',
        'bobot',
        'atribut',
        'keterangan',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'bobot' => 'decimal:2',
            'status' => 'boolean',
        ];
    }
}