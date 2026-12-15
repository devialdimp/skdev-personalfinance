<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tabungan extends Model
{
    protected $fillable = [
        'nama_tabungan',
        'target',
        'saldo',
        'tanggal_mulai',
        'keterangan'
    ];
}
