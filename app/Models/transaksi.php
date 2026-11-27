<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksis';

    protected $fillable = [
        'pelanggan_id',
        'paket_id',
        'tanggal_transaksi',
        'berat',
        'harga',
        'total_harga',
        'status_bayar',
    ];

    protected $casts = [
        'tanggal_transaksi' => 'date',
        'berat' => 'integer',
        'harga' => 'integer',
        'total_harga' => 'integer',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function paket()
    {
        return $this->belongsTo(Paket::class);
    }
}
