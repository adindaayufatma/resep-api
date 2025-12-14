<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resep extends Model
{
    protected $fillable = [
        'nama_resep',
        'deskripsi',
        'bahan',
        'langkah',
        'kategori',
        'waktu_masak'
    ];
}
