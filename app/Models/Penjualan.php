<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    protected $table = 'penjualans';

    protected $fillable = [
        'user_id',
        'pembeli_id',
        'tanggal',
        'total',
    ];

    /**
     * Relasi: Sebuah penjualan dimiliki oleh seorang user (kasir).
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi: Sebuah penjualan memiliki satu pembeli.
     */
    public function pembeli()
    {
        return $this->belongsTo(Pembeli::class, 'pembeli_id');
    }

    /**
     * Relasi: Sebuah penjualan memiliki banyak detail penjualan (item-item barang).
     */
    public function detailPenjualans()
    {
        return $this->hasMany(DetailPenjualan::class, 'penjualan_id');
    }
}