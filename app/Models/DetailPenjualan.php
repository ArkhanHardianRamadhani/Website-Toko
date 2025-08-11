<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPenjualan extends Model
{
    use HasFactory;

    protected $table = 'detail_penjualans';

    protected $fillable = [
        'penjualan_id',
        'barang_id', // Sesuai migrasi baru
        'jumlah',
        'harga_satuan',
        'subtotal',
    ];

    /**
     * Relasi: Sebuah detail penjualan dimiliki oleh sebuah penjualan.
     */
    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'penjualan_id');
    }

    /**
     * Relasi: Sebuah detail penjualan terkait dengan satu barang.
     */
    public function barang() // Menggunakan nama method 'barang' sesuai dengan 'barang_id'
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
}