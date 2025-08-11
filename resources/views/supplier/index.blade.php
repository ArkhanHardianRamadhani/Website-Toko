@extends('layouts.app')

@section('title', 'Supplier')
@section('content')
<div class="card m-5">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h4 class="fw-bold mb-0 fs-3">Daftar Supplier</h4>
    <a href="{{ route('supplier.create') }}" class="btn btn-primary btn-sm">Tambah Supplier</a>
  </div>

  <div class="card-body">
    @if (session('success'))
      <div class="alert alert-success">
        {{ session('success') }}
      </div>
    @endif

    {{-- Form Search --}}
    <form action="{{ route('supplier.index') }}" method="GET" class="row g-2 mb-3">
      <div class="col-md-4">
        <input type="text" name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Cari supplier...">
      </div>
      <div class="col-auto">
        <button type="submit" class="btn btn-success">Cari</button>
        <a href="{{ route('supplier.index') }}" class="btn btn-secondary">Reset</a>
      </div>
    </form>

    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="thead-dark">
          <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Kode Pos</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($suppliers as $supplier)
            <tr>
              <td>{{ $loop->iteration + ($suppliers->currentPage() - 1) * $suppliers->perPage() }}</td>
              <td>{{ $supplier->nama }}</td>
              <td>{{ $supplier->alamat }}</td>
              <td>{{ $supplier->kode_pos }}</td>
              <td>
                <a href="{{ route('supplier.edit', $supplier->id) }}" class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('supplier.destroy', $supplier->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-center">Belum ada data supplier.</td></tr>
          @endforelse
        </tbody>
      </table>

      <div class="mt-3">
        {{ $suppliers->appends(['cari' => request('cari')])->links() }}
      </div>
    </div>
  </div>
</div>
@endsection
