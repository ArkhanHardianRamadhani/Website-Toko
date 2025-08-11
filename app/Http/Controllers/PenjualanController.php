<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Pembeli;
use App\Models\User;
use App\Models\Barang; // Import model Barang (sebelumnya Produk)
use App\Models\DetailPenjualan; // Import model DetailPenjualan
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf; // Import facade PDF
use Carbon\Carbon; // Import Carbon untuk manipulasi tanggal
use Illuminate\Support\Facades\DB; // Import DB facade untuk transaksi

class PenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     * Menampilkan daftar penjualan dengan fitur pencarian dan total harga.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Penjualan::with(['user', 'pembeli']);

        // --- Logika Pencarian ---

        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $tanggalAwal = Carbon::parse($request->input('tanggal_awal'))->startOfDay();
            $tanggalAkhir = Carbon::parse($request->input('tanggal_akhir'))->endOfDay();
            $query->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir]);
        }

        if ($request->filled('nama_pembeli')) {
            $namaPembeli = $request->input('nama_pembeli');
            $query->whereHas('pembeli', function ($q) use ($namaPembeli) {
                $q->where('nama', 'like', '%' . $namaPembeli . '%');
            });
        }

        // --- Implementasi Pagination ---
        // Ganti ->get() menjadi ->paginate(5)
        // Ini akan mengambil 5 item per halaman dan menyediakan data pagination yang diperlukan
        $penjualans = $query->latest('tanggal')->paginate(5); // <--- PERUBAHAN DI SINI

        // Menghitung total keseluruhan dari semua penjualan yang telah difilter (opsional, bisa juga dihitung dari semua data tanpa pagination)
        // Jika Anda ingin total keseluruhan dari SEMUA data (tanpa memandang pagination),
        // Anda harus menghitungnya SEBELUM memanggil paginate().
        // Namun, jika Anda ingin total hanya dari data yang ditampilkan di halaman saat ini,
        // maka kode di bawah ini sudah benar.

        // Untuk mendapatkan total dari SEMUA data (bukan hanya yang dipaginate),
        // Anda bisa membuat query terpisah untuk menghitung total sebelum pagination:
        $totalKeseluruhanPenjualan = $query->sum('total'); // <--- Gunakan $query (tanpa paginate) untuk total semua data

        // Mengembalikan view 'penjualan.index' dengan data penjualan dan total
        return view('penjualan.index', compact('penjualans', 'totalKeseluruhanPenjualan'));
    }

    /**
     * Show the form for creating a new resource.
     * Menampilkan form untuk membuat penjualan baru.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // Mengambil semua data pembeli, user (kasir), dan barang
        // Data ini akan digunakan untuk mengisi dropdown atau daftar pilihan di form
        $pembelis = Pembeli::all();
        $users = User::all(); // Anda mungkin ingin memfilter user berdasarkan role (misal: hanya kasir)
        $barangs = Barang::all(); // Mengambil semua barang yang tersedia

        // Mengembalikan view 'penjualan.create' dengan data yang diperlukan
        return view('penjualan.create', compact('pembelis', 'users', 'barangs'));
    }

    /**
     * Store a newly created resource in storage.
     * Menyimpan data penjualan baru ke database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'pembeli_id' => 'required|exists:pembelis,id',
            'tanggal' => 'required|date',
            'barangs' => 'required|array|min:1',
            'barangs.*.id' => 'required|exists:barangs,id',
            'barangs.*.jumlah' => 'required|integer|min:1',
        ]);

        // Menggunakan transaksi database untuk memastikan semua operasi (penjualan, detail, stok)
        // berhasil atau tidak sama sekali (rollback jika ada error)
        try {
            DB::beginTransaction(); // Memulai transaksi database

            $totalTransaksi = 0;
            $detailPenjualanData = [];

            foreach ($request->input('barangs') as $item) {
                $barang = Barang::find($item['id']);

                if (!$barang) {
                    DB::rollBack(); // Rollback transaksi jika barang tidak ditemukan
                    return redirect()->back()->withInput()->withErrors(['barang' => 'Barang dengan ID ' . $item['id'] . ' tidak ditemukan.']);
                }

                if ($barang->stok < $item['jumlah']) {
                    DB::rollBack(); // Rollback transaksi jika stok tidak mencukupi
                    return redirect()->back()->withInput()->withErrors(['stok' => 'Stok ' . $barang->nama . ' tidak mencukupi. Tersedia: ' . $barang->stok . ', Diminta: ' . $item['jumlah']]);
                }

                $hargaSatuan = $barang->harga;
                $subtotal = $hargaSatuan * $item['jumlah'];
                $totalTransaksi += $subtotal;

                $detailPenjualanData[] = [
                    'barang_id' => $barang->id,
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $hargaSatuan,
                    'subtotal' => $subtotal,
                ];

                // Kurangi stok barang
                $barang->decrement('stok', $item['jumlah']); // Mengurangi stok secara otomatis
            }

            $penjualan = Penjualan::create([
                'user_id' => $request->user_id,
                'pembeli_id' => $request->pembeli_id,
                'tanggal' => $request->tanggal,
                'total' => $totalTransaksi,
            ]);

            // Menggunakan createMany untuk menyimpan multiple detail sekaligus lebih efisien
            $penjualan->detailPenjualans()->createMany($detailPenjualanData);

            DB::commit(); // Commit transaksi jika semua operasi berhasil

            return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil ditambahkan dan stok barang diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack(); // Rollback transaksi jika terjadi exception
            return redirect()->back()->withInput()->withErrors(['error' => 'Terjadi kesalahan saat menambahkan penjualan: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     * Menampilkan detail penjualan tertentu.
     *
     * @param  \App\Models\Penjualan  $penjualan (Route Model Binding)
     * @return \Illuminate\Http\Response
     */
    public function show(Penjualan $penjualan)
    {
        // Menggunakan Route Model Binding, Laravel otomatis mencari Penjualan berdasarkan ID
        // Memuat relasi 'user', 'pembeli', dan 'detailPenjualans.barang' (nested eager loading)
        $penjualan->load(['user', 'pembeli', 'detailPenjualans.barang']);

        // Menghitung ulang total dari detail penjualan untuk memastikan akurasi
        $totalDariDetail = $penjualan->detailPenjualans->sum('subtotal');

        // Mengembalikan view 'penjualan.show' dengan data penjualan dan total dari detail
        return view('penjualan.show', compact('penjualan', 'totalDariDetail'));
    }

    /**
     * Show the form for editing the specified resource.
     * Menampilkan form untuk mengedit penjualan.
     *
     * @param  \App\Models\Penjualan  $penjualan (Route Model Binding)
     * @return \Illuminate\Http\Response
     */
    public function edit(Penjualan $penjualan)
    {
        // Memuat relasi detail penjualan dan barang terkait untuk ditampilkan di form edit
        $penjualan->load('detailPenjualans.barang');

        // Mengambil data pembeli, user, dan barang untuk dropdown di form
        $pembelis = Pembeli::all();
        $users = User::all();
        $barangs = Barang::all();

        // Mengembalikan view 'penjualan.edit' dengan data yang diperlukan
        return view('penjualan.edit', compact('penjualan', 'pembelis', 'users', 'barangs'));
    }

    /**
     * Update the specified resource in storage.
     * Memperbarui data penjualan yang ada di database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Penjualan  $penjualan (Route Model Binding)
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Penjualan $penjualan)
    {
        // --- Validasi Data Input ---
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'pembeli_id' => 'required|exists:pembelis,id',
            'tanggal' => 'required|date',
            'barangs' => 'required|array|min:1',
            'barangs.*.id' => 'required|exists:barangs,id',
            'barangs.*.jumlah' => 'required|integer|min:1',
        ]);

        // --- Proses Update Detail Penjualan ---
        // 1. Hapus semua detail penjualan lama untuk transaksi ini
        // Ini adalah cara sederhana untuk update: hapus semua yang lama, lalu tambahkan yang baru
        // Pertimbangkan logika penyesuaian stok jika Anda mengelola stok barang
        $penjualan->detailPenjualans()->delete();

        // 2. Hitung total harga transaksi yang baru dan siapkan data detail baru
        $totalTransaksiBaru = 0;
        $detailPenjualanData = [];

        foreach ($request->input('barangs') as $item) {
            $barang = Barang::find($item['id']);
            if ($barang) {
                $subtotal = $barang->harga * $item['jumlah'];
                $totalTransaksiBaru += $subtotal;

                $detailPenjualanData[] = [
                    'barang_id' => $barang->id,
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $barang->harga, // Simpan harga satuan saat ini
                    'subtotal' => $subtotal,
                ];
                // Opsional: Sesuaikan stok barang (misal: kembalikan stok lama, kurangi stok baru)
            }
        }

        // --- Update Data Penjualan Utama ---
        $penjualan->update([
            'user_id' => $request->user_id,
            'pembeli_id' => $request->pembeli_id,
            'tanggal' => $request->tanggal,
            'total' => $totalTransaksiBaru, // Update total dengan nilai baru
        ]);

        // --- Simpan Detail Penjualan Baru ---
        foreach ($detailPenjualanData as $detail) {
            $penjualan->detailPenjualans()->create($detail);
        }

        // Redirect ke halaman index penjualan dengan pesan sukses
        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     * Menghapus penjualan dari database.
     *
     * @param  \App\Models\Penjualan  $penjualan (Route Model Binding)
     * @return \Illuminate\Http\Response
     */
    public function destroy(Penjualan $penjualan)
    {
        // Opsional: Jika Anda mengelola stok, tambahkan kembali stok barang yang terjual
        /*
        foreach ($penjualan->detailPenjualans as $detail) {
            $barang = Barang::find($detail->barang_id);
            if ($barang) {
                $barang->increment('stok', $detail->jumlah);
            }
        }
        */

        // Menghapus record penjualan. Karena onDelete('cascade') di migrasi,
        // semua detail penjualan terkait juga akan otomatis terhapus.
        $penjualan->delete();

        // Redirect ke halaman index penjualan dengan pesan sukses
        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil dihapus.');
    }

    /**
     * Mencetak laporan penjualan keseluruhan dalam format PDF.
     * Metode ini tidak termasuk dalam resource route standar, perlu route terpisah.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function cetakKeseluruhanPdf(Request $request)
    {
        $query = Penjualan::with(['user', 'pembeli']);

        // Terapkan filter yang sama seperti di method index
        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $tanggalAwal = Carbon::parse($request->input('tanggal_awal'))->startOfDay();
            $tanggalAkhir = Carbon::parse($request->input('tanggal_akhir'))->endOfDay();
            $query->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir]);
        }

        if ($request->filled('nama_pembeli')) {
            $namaPembeli = $request->input('nama_pembeli');
            $query->whereHas('pembeli', function ($q) use ($namaPembeli) {
                $q->where('nama', 'like', '%' . $namaPembeli . '%');
            });
        }

        $penjualans = $query->latest('tanggal')->get();
        $totalKeseluruhanPenjualan = $penjualans->sum('total');

        // Data yang akan dikirim ke view PDF
        $data = [
            'penjualans' => $penjualans,
            'totalKeseluruhanPenjualan' => $totalKeseluruhanPenjualan,
            'tanggal_awal' => $request->input('tanggal_awal'),
            'tanggal_akhir' => $request->input('tanggal_akhir'),
            'nama_pembeli_filter' => $request->input('nama_pembeli'),
        ];

        // Load view 'penjualan.laporan_keseluruhan_pdf' dan generate PDF
        $pdf = Pdf::loadView('penjualan.laporan_keseluruhan_pdf', $data);

        // Unduh file PDF dengan nama yang dinamis
        return $pdf->download('laporan_penjualan_keseluruhan_' . Carbon::now()->format('Ymd_His') . '.pdf');
    }

    /**
     * Mencetak laporan detail penjualan tertentu dalam format PDF.
     * Metode ini juga tidak termasuk dalam resource route standar, perlu route terpisah.
     *
     * @param  \App\Models\Penjualan  $penjualan (Route Model Binding)
     * @return \Illuminate\Http\Response
     */
    public function cetakDetailPdf(Penjualan $penjualan)
    {
        // Muat relasi user, pembeli, dan detail penjualan (beserta barang)
        $penjualan->load(['user', 'pembeli', 'detailPenjualans.barang']);

        // Hitung total dari detail penjualan untuk akurasi laporan
        $totalDariDetail = $penjualan->detailPenjualans->sum('subtotal');

        $data = [
            'penjualan' => $penjualan,
            'totalDariDetail' => $totalDariDetail,
        ];

        // Load view 'penjualan.laporan_detail_pdf' dan generate PDF
        $pdf = Pdf::loadView('penjualan.laporan_detail_pdf', $data);

        // Unduh file PDF dengan nama yang dinamis
        return $pdf->download('laporan_detail_penjualan_' . $penjualan->id . '_' . Carbon::now()->format('Ymd_His') . '.pdf');
    }
}