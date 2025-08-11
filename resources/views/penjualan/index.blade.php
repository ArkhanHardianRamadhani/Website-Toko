@extends('layouts.app')

@section('title', 'Penjualan')

@section('content')
<div class="card m-5">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="fw-bold mb-0 fs-3">Daftar Penjualan</h4>
        <div class="d-flex gap-2"> {{-- Menggunakan flexbox dan gap untuk jarak --}}
            <a href="{{ route('penjualan.cetak_keseluruhan_pdf', request()->query()) }}" target="_blank" class="btn btn-danger btn-sm">Cetak Keseluruhan PDF</a>
            <a href="{{ route('penjualan.create') }}" class="btn btn-primary btn-sm">Tambah Penjualan</a>
        </div>
    </div>

    <div class="card-body">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Search and Filter Form --}}
        <form action="{{ route('penjualan.index') }}" method="GET" class="row g-2 mb-3 align-items-end">
            <div class="col-md-3">
                <label for="tanggal_awal" class="form-label mb-0">Tanggal Awal:</label>
                <input type="date" name="tanggal_awal" id="tanggal_awal" value="{{ request('tanggal_awal') }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label for="tanggal_akhir" class="form-label mb-0">Tanggal Akhir:</label>
                <input type="date" name="tanggal_akhir" id="tanggal_akhir" value="{{ request('tanggal_akhir') }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label for="nama_pembeli" class="form-label mb-0">Nama Pembeli:</label>
                <input type="text" name="nama_pembeli" id="nama_pembeli" value="{{ request('nama_pembeli') }}" class="form-control" placeholder="Cari nama pembeli...">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-success">Cari</button>
                <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="thead-dark">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Pembeli</th>
                        <th>Kasir</th>
                        <th>Total Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($penjualans as $penjualan)
                        <tr>
                            <td>{{ $loop->iteration + ($penjualans->currentPage() - 1) * $penjualans->perPage() }}</td>
                            <td>{{ \Carbon\Carbon::parse($penjualan->tanggal)->format('d-m-Y') }}</td>
                            <td>{{ $penjualan->pembeli->nama ?? '-' }}</td>
                            <td>{{ $penjualan->user->name ?? '-' }}</td>
                            <td>Rp {{ number_format($penjualan->total, 2, ',', '.') }}</td>
                            <td>
                                <a href="{{ route('penjualan.show', $penjualan->id) }}" class="btn btn-info btn-sm">Detail</a>
                                <a href="{{ route('penjualan.cetak_detail_pdf', $penjualan->id) }}" target="_blank" class="btn btn-secondary btn-sm">Cetak PDF</a>
                                <form action="{{ route('penjualan.destroy', $penjualan->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus penjualan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada data penjualan.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" class="text-end fw-bold">Total Keseluruhan Penjualan :</td>
                        <td class="fw-bold">Rp {{ number_format($totalKeseluruhanPenjualan, 2, ',', '.') }}</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>

            {{-- Pagination Links --}}
            <div class="mt-3">
                {{ $penjualans->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>
@endsection