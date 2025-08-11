@extends('layouts.app')

@section('title', 'Tambah Supplier')
@section('content')
<div class="card m-5">
  <div class="card-header">
    <h4 class="fw-bold mb-0 fs-3">Tambah Supplier</h4>
  </div>

  <div class="card-body">
    {{-- Tampilkan error validasi --}}
    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    {{-- Form tambah supplier --}}
    <form action="{{ route('supplier.store') }}" method="POST">
      @csrf
      <div class="mb-3">
        <label for="nama" class="form-label">Nama</label>
        <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama') }}" required>
      </div>

      <div class="mb-3">
        <label for="alamat" class="form-label">Alamat</label>
        <input type="text" name="alamat" class="form-control" value="{{ old('alamat') }}" required>
      </div>

      <div class="mb-3">
        <label for="kode_pos" class="form-label">Kode Pos</label>
        <input type="text" class="form-control" id="kode_pos" name="kode_pos" value="{{ old('kode_pos') }}" required>
      </div>

      <button type="submit" class="btn btn-primary">Simpan</button>
      <a href="{{ route('supplier.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</div>
@endsection
