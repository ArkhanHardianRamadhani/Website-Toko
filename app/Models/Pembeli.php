<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembeli extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'alamat', 'telepon', 'jenis_kelamin'];

    public function penjualans()
    {
        return $this->hasMany(Penjualan::class, 'pembeli_id');
    }
}
