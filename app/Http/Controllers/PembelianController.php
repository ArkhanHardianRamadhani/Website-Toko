<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\Barang;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembelianController extends Controller
{
    public function index(Request $request)
    {
        $query = Pembelian::with(['barang', 'supplier']);

        if ($request->has('barang_nama') && !empty($request->barang_nama)) {
            $query->whereHas('barang', function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->barang_nama . '%'); // Pastikan nama kolomnya 'nama'
            });
        }

        if ($request->has('tanggal') && !empty($request->tanggal)) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        $pembelians = $query->latest()->paginate(5);

        return view('pembelian.index', compact('pembelians'));
    }

    public function create()
    {
        $barangs = Barang::all();
        $suppliers = Supplier::all();
        return view('pembelian.create', compact('barangs', 'suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date',
        ]);

        Pembelian::create([
            'barang_id' => $request->barang_id,
            'supplier_id' => $request->supplier_id,
            'jumlah' => $request->jumlah,
            'tanggal' => $request->tanggal,
            'status' => 'pending',
        ]);

        return redirect()->route('pembelian.index')->with('success', 'Pembelian berhasil ditambahkan dengan status pending.');
    }

    public function selesaikan(Pembelian $pembelian)
    {
        if ($pembelian->status === 'selesai') {
            return redirect()->back()->with('error', 'Pembelian ini sudah selesai dan stok sudah ditambahkan.');
        }

        try {
            DB::beginTransaction();

            $pembelian->status = 'selesai';
            $pembelian->save();

            $barang = Barang::find($pembelian->barang_id);
            if ($barang) {
                $barang->stok += $pembelian->jumlah;
                $barang->save();
            } else {
                throw new \Exception("Barang tidak ditemukan.");
            }

            DB::commit();
            return redirect()->back()->with('success', 'Pembelian berhasil diselesaikan dan stok barang ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menyelesaikan pembelian: ' . $e->getMessage());
        }
    }

    public function destroy(Pembelian $pembelian)
    {
        $pembelian->delete();
        return redirect()->back()->with('success', 'Pembelian berhasil dihapus.');
    }
}
