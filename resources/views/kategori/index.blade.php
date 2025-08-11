@extends('layouts.app')

@section('title', 'Kategori')
@section('content')
<div class="card m-5">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h4 class="fw-bold mb-0 fs-3">Daftar Kategori</h4>
    <a href="{{ route('kategori.create') }}" class="btn btn-primary btn-sm">Tambah Kategori</a>
  </div>

  <div class="card-body">
    {{-- Alert sukses --}}
    @if (session('success'))
      <div class="alert alert-success">
        {{ session('success') }}
      </div>
    @endif

    {{-- Search --}}
    <form action="{{ route('kategori.index') }}" method="GET" class="row g-2 mb-3">
      <div class="col-md-4">
        <input type="text" name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Cari kategori...">
      </div>
      <div class="col-auto">
        <button type="submit" class="btn btn-success">Cari</button>
        <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Reset</a>
      </div>
    </form>

    {{-- Tabel --}}
    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="thead-dark">
          <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($kategoris as $kategori)
            <tr>
              <td>{{ $loop->iteration + ($kategoris->currentPage() - 1) * $kategoris->perPage() }}</td>
              <td>{{ $kategori->nama }}</td>
              <td>
                <a href="{{ route('kategori.edit', $kategori->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('kategori.destroy', $kategori->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="3" class="text-center">Belum ada data kategori.</td>
            </tr>
          @endforelse
        </tbody>
      </table>

      <div class="mt-3">
        {{ $kategoris->appends(['cari' => request('cari')])->links() }}
      </div>
    </div>
  </div>
</div>
@endsection
