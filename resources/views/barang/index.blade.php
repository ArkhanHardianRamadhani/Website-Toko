@extends('layouts.app')

@section('title', 'Barang')
@section('content')
<div class="card m-5">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h4 class="fw-bold mb-0 fs-3">Daftar Barang</h4>
    <a href="{{ route('barang.create') }}" class="btn btn-primary btn-sm">Tambah Barang</a>
  </div>

  <div class="card-body">
    {{-- Form Pencarian --}}
    <form method="GET" action="{{ route('barang.index') }}" class="row g-2 mb-3">
      <div class="col-md-4">
        <input type="text" name="cari" class="form-control" placeholder="Cari barang..." value="{{ request('cari') }}">
      </div>
      <div class="col-auto">
        <button type="submit" class="btn btn-success">Cari</button>
        <a href="{{ route('barang.index') }}" class="btn btn-secondary">Reset</a>
      </div>
    </form>

    {{-- Alert sukses --}}
    @if (session('success'))
      <div class="alert alert-success">
        {{ session('success') }}
      </div>
    @endif

    {{-- Tabel --}}
    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="thead-dark">
          <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Gambar</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($barangs as $barang)
            <tr>
              <td>{{ $loop->iteration + ($barangs->currentPage() - 1) * $barangs->perPage() }}</td>
              <td>{{ $barang->nama }}</td>
              <td>{{ $barang->kategori->nama ?? '-' }}</td>
              <td>Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
              <td>{{ $barang->stok }}</td>
              <td>
                @if ($barang->gambar)
                  <img src="{{ asset('storage/' . $barang->gambar) }}" alt="gambar" width="50">
                @else
                  <span class="text-muted">Tidak ada</span>
                @endif
              </td>
              <td>
                <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center">Belum ada data barang.</td>
            </tr>
          @endforelse
        </tbody>
      </table>

      <div class="mt-3">
        {{ $barangs->withQueryString()->links() }}
      </div>
    </div>
  </div>
</div>
@endsection
