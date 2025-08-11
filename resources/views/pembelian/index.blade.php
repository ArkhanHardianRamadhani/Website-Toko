@extends('layouts.app')

@section('title', 'Pembelian')

@section('content')
<div class="card m-5">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h4 class="fw-bold mb-0 fs-3">Daftar Pembelian</h4>
    <a href="{{ route('pembelian.create') }}" class="btn btn-primary btn-sm">Tambah Pembelian</a>
  </div>

  <div class="card-body">
    @if (session('success'))
      <div class="alert alert-success">
        {{ session('success') }}
      </div>
    @endif

    {{-- Search --}}
    <form action="{{ route('pembelian.index') }}" method="GET" class="row g-2 mb-3">
      <div class="col-md-4">
        <input type="text" name="barang_nama" value="{{ request('barang_nama') }}" class="form-control" placeholder="Cari nama barang...">
      </div>
      <div class="col-md-3">
        <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="form-control">
      </div>
      <div class="col-auto">
        <button type="submit" class="btn btn-success">Cari</button>
        <a href="{{ route('pembelian.index') }}" class="btn btn-secondary">Reset</a>
      </div>
    </form>

    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="thead-dark">
          <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Supplier</th>
            <th>Jumlah</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($pembelians as $pembelian)
            <tr>
              <td>{{ $loop->iteration + ($pembelians->currentPage() - 1) * $pembelians->perPage() }}</td>
              <td>{{ $pembelian->barang->nama ?? '-' }}</td>
              <td>{{ $pembelian->supplier->nama ?? '-' }}</td>
              <td>{{ $pembelian->jumlah }}</td>
              <td>{{ $pembelian->tanggal->format('Y-m-d') }}</td>
              <td>
                @if ($pembelian->status === 'selesai')
                  <span class="badge bg-success">Selesai</span>
                @else
                  <span class="badge bg-warning text-dark">Pending</span>
                @endif
              </td>
              <td>
                @if ($pembelian->status === 'pending')
                  <form action="{{ route('pembelian.selesaikan', $pembelian->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success btn-sm"
                      onclick="return confirm('Selesaikan pembelian ini dan tambahkan stok barang?')">
                      Selesaikan
                    </button>
                  </form>
                @endif

                <form action="{{ route('pembelian.destroy', $pembelian->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="7" class="text-center">Belum ada data pembelian.</td></tr>
          @endforelse
        </tbody>
      </table>

      <div class="mt-3">
        {{ $pembelians->withQueryString()->links() }}
      </div>
    </div>
  </div>
</div>
@endsection
