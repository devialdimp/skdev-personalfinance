<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjam extends Model
{
    protected $fillable = [
        'nama_peminjam',
        'nohp_peminjam',
        'alamat'
    ];

    public function piutangs()
    {
        return $this->hasMany(Piutang::class);
    }
}
