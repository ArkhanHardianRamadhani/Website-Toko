@extends('layouts.app')

@section('title', 'Edit Pembeli')
@section('content')
<div class="card m-5">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h4 class="fw-bold mb-0 fs-3">Edit Pembeli</h4>
    <a href="{{ route('pembeli.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
  </div>

  <div class="card-body">
    {{-- Validasi Error --}}
    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('pembeli.update', $pembeli->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
          <label for="nama" class="form-label">Nama</label>
          <input type="text" name="nama" class="form-control" value="{{ $pembeli->nama }}" required>
        </div>
        <div class="mb-3">
          <label for="alamat" class="form-label">Alamat</label>
          <input type="text" name="alamat" class="form-control" value="{{ $pembeli->alamat }}" required>
        </div>
        <div class="mb-3">
          <label for="telepon" class="form-label">Telepon</label>
          <input type="text" name="telepon" class="form-control" value="{{ $pembeli->telepon }}" required>
        </div>
        <div class="mb-3">
          <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
          <select name="jenis_kelamin" class="form-select" required>
            <option value="Laki-laki" {{ $pembeli->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
            <option value="Perempuan" {{ $pembeli->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
          </select>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
      </form>      
  </div>
</div>
@endsection
