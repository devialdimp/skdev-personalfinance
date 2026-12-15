<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hutang extends Model
{
    protected $fillable = [
        'nama_pinjaman',
        'jenis',
        'nominal_hutang',
        'cicilan',
        'tanggal_pinjam',
        'jatuh_tempo',
        'sisa_hutang',
        'status',
    ];
}
