@extends('layouts.app')

@section('title', 'Pembeli')
@section('content')
<div class="card m-5">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h4 class="fw-bold mb-0 fs-3">Daftar Pembeli</h4>
    <a href="{{ route('pembeli.create') }}" class="btn btn-primary btn-sm">Tambah Pembeli</a>
  </div>

  <div class="card-body">
    @if (session('success'))
      <div class="alert alert-success">
        {{ session('success') }}
      </div>
    @endif

    {{-- Search --}}
    <form action="{{ route('pembeli.index') }}" method="GET" class="row g-2 mb-3">
      <div class="col-md-4">
        <input type="text" name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Cari pembeli...">
      </div>
      <div class="col-auto">
        <button type="submit" class="btn btn-success">Cari</button>
        <a href="{{ route('pembeli.index') }}" class="btn btn-secondary">Reset</a>
      </div>
    </form>

    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="thead-dark">
            <tr>
              <th>No</th>
              <th>Nama</th>
              <th>Alamat</th>
              <th>Telepon</th>
              <th>Jenis Kelamin</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($pembelis as $pembeli)
              <tr>
                <td>{{ $loop->iteration + ($pembelis->currentPage() - 1) * $pembelis->perPage() }}</td>
                <td>{{ $pembeli->nama }}</td>
                <td>{{ $pembeli->alamat }}</td>
                <td>{{ $pembeli->telepon }}</td>
                <td>{{ $pembeli->jenis_kelamin }}</td>
                <td>
                    <a href="{{ route('pembeli.edit', $pembeli->id) }}" class="btn btn-warning btn-sm">Edit</a>
                  
                    <form action="{{ route('pembeli.destroy', $pembeli->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                  </td>                  
              </tr>
            @empty
              <tr><td colspan="6" class="text-center">Belum ada data pembeli.</td></tr>
            @endforelse
          </tbody>
          
      </table>

      <div class="mt-3">
        {{ $pembelis->links() }}
      </div>
    </div>
  </div>
</div>
@endsection
