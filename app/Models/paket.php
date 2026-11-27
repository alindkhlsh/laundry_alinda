<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
   protected $fillable = ['nama_paket', 'satuan', 'harga', 'estimasi_hari'];

public function transaksis()
{
    return $this->hasMany(Transaksi::class);
}
}
