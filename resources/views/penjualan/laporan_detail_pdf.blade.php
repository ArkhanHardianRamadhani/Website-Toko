<!DOCTYPE html>
<html>
<head>
    <title>Detail Penjualan #{{ $penjualan->id }}</title>
    <style>
        /* Gaya CSS untuk PDF */
        body { font-family: sans-serif; font-size: 10pt; margin: 30px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; padding: 0; font-size: 18pt; }
        .header h3 { margin: 5px 0 15px 0; padding: 0; font-size: 12pt; color: #555; }
        .info-section { margin-bottom: 15px; border: 1px solid #eee; padding: 10px; background-color: #f9f9f9; border-radius: 4px; }
        .info-section p { margin: 2px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #e9ecef; font-weight: bold; }
        .total-info-detail { text-align: right; margin-top: 20px; font-size: 11pt; font-weight: bold; background-color: #f0f0f0; padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
        .footer { margin-top: 30px; text-align: center; font-size: 8pt; color: #777; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Detail Penjualan TokoIn</h1>
        <h3>Invoice #{{ $penjualan->id }}</h3>
    </div>

    <div class="info-section">
        <p><strong>Tanggal Penjualan:</strong> {{ \Carbon\Carbon::parse($penjualan->tanggal)->format('d F Y H:i:s') }}</p>
        <p><strong>Kasir:</strong> {{ $penjualan->user->name ?? '-' }}</p>
        <p><strong>Pembeli:</strong> {{ $penjualan->pembeli->nama ?? '-' }}</p>
        <p><strong>No. Telepon Pembeli:</strong> {{ $penjualan->pembeli->telepon ?? '-' }}</p>
        <p><strong>Alamat Pembeli:</strong> {{ $penjualan->pembeli->alamat ?? '-' }}</p>
        <p><strong>Total Penjualan (Tercatat):</strong> Rp {{ number_format($penjualan->total, 2, ',', '.') }}</p>
    </div>

    <h2>Detail Barang yang Dibeli</h2>
    @if ($penjualan->detailPenjualans->isNotEmpty())
        <table>
            <thead>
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
        </table>
        <div class="total-info-detail">
            <span><strong>Total Transaksi (Dihitung dari Detail):</strong></span>
            <span><strong>Rp {{ number_format($totalDariDetail, 2, ',', '.') }}</strong></span>
        </div>
    @else
        <p class="text-center">Tidak ada detail barang untuk penjualan ini.</p>
    @endif

    <div class="footer">
        Halaman ini dibuat otomatis oleh sistem TokoIn.
    </div>
</body>
</html>