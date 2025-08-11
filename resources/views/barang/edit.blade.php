@extends('layouts.app')

@section('title', 'Edit Barang')
@section('content')
<div class="card m-5">
  <div class="card-header">
    <h4 class="fw-bold mb-0 fs-3">Edit Barang</h4>
  </div>

  <div class="card-body">
    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label for="nama" class="form-label">Nama Barang</label>
        <input type="text" name="nama" class="form-control" value="{{ old('nama', $barang->nama) }}" required>
      </div>

      <div class="mb-3">
        <label for="kategori_id" class="form-label">Kategori</label>
        <select name="kategori_id" class="form-select" required>
          @foreach ($kategoris as $kategori)
            <option value="{{ $kategori->id }}" {{ $barang->kategori_id == $kategori->id ? 'selected' : '' }}>
              {{ $kategori->nama }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="mb-3">
        <label for="harga" class="form-label">Harga</label>
        <input type="number" name="harga" class="form-control" value="{{ old('harga', $barang->harga) }}" required>
      </div>

      <div class="mb-3">
        <label for="gambar" class="form-label">Ganti Gambar (Opsional)</label>
        <input type="file" name="gambar" class="form-control">
        @if ($barang->gambar)
          <small class="text-muted d-block mt-1">Gambar saat ini: <br>
            <img src="{{ asset('storage/' . $barang->gambar) }}" alt="gambar" width="50">
          </small>
        @endif
      </div>

      <div class="d-flex justify-content-end">
        <a href="{{ route('barang.index') }}" class="btn btn-secondary me-2">Kembali</a>
        <button type="submit" class="btn btn-primary">Update</button>
      </div>
    </form>
  </div>
</div>
@endsection
