<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PembeliController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\PenjualanController;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Pembelian;
use App\Models\Penjualan;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::middleware(['auth'])->group(function () {
    Route::resource('barang', BarangController::class);
    Route::resource('kategori', KategoriController::class);
    Route::resource('supplier', SupplierController::class);
    Route::resource('pembeli', PembeliController::class);
    Route::resource('pembelian', PembelianController::class)->except(['show', 'edit', 'update']);Route::patch('pembelian/{pembelian}/selesaikan', [PembelianController::class, 'selesaikan'])->name('pembelian.selesaikan');
    Route::patch('pembelian/{pembelian}/selesaikan', [PembelianController::class, 'selesaikan'])->name('pembelian.selesaikan');
    Route::resource('penjualan', PenjualanController::class);
    Route::get('penjualan/cetak/keseluruhan', [PenjualanController::class, 'cetakKeseluruhanPdf'])->name('penjualan.cetak_keseluruhan_pdf');
    Route::get('penjualan/{penjualan}/cetak/detail', [PenjualanController::class, 'cetakDetailPdf'])->name('penjualan.cetak_detail_pdf');
});

Route::get('/dashboard', function () {
    $kategoriCount = Kategori::count();
    $barangCount = Barang::count();
    $penjualanCount = Penjualan::count();
    $pembelianCount = Pembelian::count();

    // Ambil data per bulan untuk pembelian
    $pembelian = Pembelian::selectRaw('MONTH(tanggal) as bulan, COUNT(*) as total')
        ->groupBy('bulan')
        ->orderBy('bulan')
        ->get()
        ->keyBy('bulan');

    // Ambil data per bulan untuk penjualan
    $penjualan = Penjualan::selectRaw('MONTH(tanggal) as bulan, COUNT(*) as total')
        ->groupBy('bulan')
        ->orderBy('bulan')
        ->get()
        ->keyBy('bulan');

    // Label bulan
    $labels = collect(range(1, 12))->map(function ($bulan) {
        return date('F', mktime(0, 0, 0, $bulan, 1));
    });

    // Data chart
    $pembelianData = $labels->keys()->map(fn ($i) => $pembelian[$i + 1]->total ?? 0);
    $penjualanData = $labels->keys()->map(fn ($i) => $penjualan[$i + 1]->total ?? 0);

    return view('dashboard', compact(
        'kategoriCount', 'barangCount', 'penjualanCount', 'pembelianCount',
        'labels', 'pembelianData', 'penjualanData'
    ));
})->middleware(['auth'])->name('dashboard');
