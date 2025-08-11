<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Makanan',
            'Minuman',
            'Elektronik',
            'Alat Tulis',
            'Pakaian',
            'Kesehatan',
            'Perabotan',
            'Aksesoris',
        ];

        foreach ($data as $item) {
            Kategori::create(['nama' => $item]);
        }
    }
}
