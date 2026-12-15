<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Piutang extends Model
{
    protected $fillable = [
        'peminjam_id',
        'nominal_piutang',
        'tanggal_meminjam',
        'jatuh_tempo',
        'sisa_piutang',
        'status',
        'keterangan'
    ];

    public function peminjam()
    {
        return $this->belongsTo(Peminjam::class);
    }
}
