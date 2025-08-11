<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Barang; // Import model Barang
use App\Models\Supplier; // Import model Supplier

class Pembelian extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'pembelians'; // Menentukan nama tabel jika berbeda dari nama model dalam bentuk jamak

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'barang_id',
        'supplier_id',
        'jumlah',
        'tanggal',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'tanggal' => 'date', // Mengubah kolom tanggal menjadi objek Carbon Date
    ];

    /**
     * Get the barang that owns the pembelian.
     */
    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    /**
     * Get the supplier that owns the pembelian.
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}

