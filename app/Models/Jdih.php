<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jdih extends Model
{
    protected $table = 'jdih';

    protected $fillable = [
        'jenis_produk_hukum',
        'nomor_peraturan',
        'tahun',
        'tentang',
        'file'
    ];
}
