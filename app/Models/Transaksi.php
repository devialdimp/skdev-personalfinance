<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'jenis_transaksi',
        'kategori_transaksi',
        'peminjam_id',
        'piutang_id',
        'hutang_id',
        'keterangan',
        'tanggal_transaksi',
        'nominal'
    ];


    public function peminjam()
    {
        return $this->belongsTo(Piutang::class, 'peminjam_id');
    }

    public function hutang()
    {
        return $this->belongsTo(Hutang::class, 'hutang_id');
    }

    public function piutang()
    {
        return $this->belongsTo(Piutang::class, 'piutang_id');
    }
}
