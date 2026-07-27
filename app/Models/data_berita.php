<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class data_berita extends Model
{
    protected $fillable = [
        'judulBerita',
        'gambarBerita',
        'isiBerita',
        'author',
        'tanggalTerbit',
    ];
}
