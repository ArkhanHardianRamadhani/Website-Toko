@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
<div class="card m-5">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h4 class="fw-bold mb-0 fs-3">Tambah Kategori</h4>
    <a href="{{ route('kategori.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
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

    {{-- Form tambah kategori --}}
    <form action="{{ route('kategori.store') }}" method="POST">
      @csrf
      <div class="mb-3">
        <label for="nama" class="form-label">Nama Kategori</label>
        <input type="text" name="nama" id="nama" class="form-control" placeholder="Masukkan nama kategori" required>
      </div>

      <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
  </div>
</div>
@endsection
