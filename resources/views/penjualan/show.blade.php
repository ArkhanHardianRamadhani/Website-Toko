@extends('layouts.app')

@section('title', 'Detail Penjualan')

@section('content')
<div class="card m-5">
    <div class="card-header">
        <h4 class="fw-bold mb-0 fs-3">Detail Penjualan #{{ $penjualan->id }}</h4>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <p><strong>Tanggal Penjualan:</strong> {{ \Carbon\Carbon::parse($penjualan->tanggal)->format('d F Y') }}</p>
                <p><strong>Kasir:</strong> {{ $penjualan->user->name ?? '-' }}</p>
                <p><strong>Total Penjualan:</strong> <span class="fw-bold">Rp {{ number_format($penjualan->total, 2, ',', '.') }}</span></p>
            </div>
            <div class="col-md-6">
                <p><strong>Pembeli:</strong> {{ $penjualan->pembeli->nama ?? '-' }}</p>
                <p><strong>No. Telepon Pembeli:</strong> {{ $penjualan->pembeli->telepon ?? '-' }}</p>
                <p><strong>Alamat Pembeli:</strong> {{ $penjualan->pembeli->alamat ?? '-' }}</p>
            </div>
        </div>

        <h5 class="mt-4 mb-3">Detail Barang yang Dibeli:</h5>
        @if ($penjualan->detailPenjualans->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="thead-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Jumlah</th>
                            <th>Harga Satuan</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($penjualan->detailPenjualans as $detail)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $detail->barang->nama ?? '-' }}</td>
                                <td>{{ $detail->jumlah }}</td>
                                <td>Rp {{ number_format($detail->harga_satuan, 2, ',', '.') }}</td>
                                <td>Rp {{ number_format($detail->subtotal, 2, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" class="text-end fw-bold">Total Transaksi (dari detail):</td>
                            <td class="fw-bold">Rp {{ number_format($totalDariDetail, 2, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @else
            <p class="text-center">Tidak ada detail barang untuk penjualan ini.</p>
        @endif

        <div class="d-flex justify-content-end mt-4">
            <a href="{{ route('penjualan.index') }}" class="btn btn-secondary me-2">Kembali</a>
            <a href="{{ route('penjualan.cetak_detail_pdf', $penjualan->id) }}" target="_blank" class="btn btn-info">Cetak PDF</a>
        </div>
    </div>
</div>
@endsection