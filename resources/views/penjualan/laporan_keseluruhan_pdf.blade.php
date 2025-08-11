<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan Keseluruhan</title>
    <style>
        /* Gaya CSS untuk PDF */
        body { font-family: sans-serif; font-size: 10pt; margin: 30px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; padding: 0; font-size: 18pt; }
        .header h2 { margin: 5px 0 15px 0; padding: 0; font-size: 14pt; color: #555; }
        .filter-info { margin-bottom: 10px; font-size: 9pt; background-color: #f2f2f2; padding: 8px; border-radius: 4px; }
        .filter-info p { margin: 2px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #e9ecef; font-weight: bold; }
        .total-row td { font-weight: bold; background-color: #f0f0f0; }
        .footer { margin-top: 30px; text-align: center; font-size: 8pt; color: #777; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Penjualan Keseluruhan TokoIn</h1>
        <h2>Dicetak pada {{ \Carbon\Carbon::now()->format('d F Y H:i:s') }}</h2>
    </div>

    @if ($tanggal_awal || $tanggal_akhir || $nama_pembeli_filter)
        <div class="filter-info">
            <p><strong>Filter Yang Digunakan:</strong></p>
            @if ($tanggal_awal && $tanggal_akhir)
                <p>Tanggal: {{ \Carbon\Carbon::parse($tanggal_awal)->format('d-m-Y') }} s/d {{ \Carbon\Carbon::parse($tanggal_akhir)->format('d-m-Y') }}</p>
            @elseif ($tanggal_awal)
                 <p>Tanggal Awal: {{ \Carbon\Carbon::parse($tanggal_awal)->format('d-m-Y') }}</p>
            @elseif ($tanggal_akhir)
                 <p>Tanggal Akhir: {{ \Carbon\Carbon::parse($tanggal_akhir)->format('d-m-Y') }}</p>
            @endif
            @if ($nama_pembeli_filter)
                <p>Nama Pembeli: {{ $nama_pembeli_filter }}</p>
            @endif
        </div>
    @else
        <div class="filter-info">
            <p><strong>Tidak ada filter tanggal atau nama pembeli yang diterapkan.</strong></p>
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Pembeli</th>
                <th>Kasir</th>
                <th>Total Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($penjualans as $penjualan)
                <tr>
                    <td>{{ $penjualan->id }}</td>
                    <td>{{ \Carbon\Carbon::parse($penjualan->tanggal)->format('d-m-Y') }}</td>
                    <td>{{ $penjualan->pembeli->nama ?? '-' }}</td>
                    <td>{{ $penjualan->user->name ?? '-' }}</td>
                    <td>Rp {{ number_format($penjualan->total, 2, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Tidak ada data penjualan yang ditemukan dengan filter ini.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="4" style="text-align: right;"><strong>Total Keseluruhan Penjualan:</strong></td>
                <td><strong>Rp {{ number_format($totalKeseluruhanPenjualan, 2, ',', '.') }}</strong></td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        Halaman ini dibuat otomatis oleh sistem TokoIn.
    </div>
</body>
</html>