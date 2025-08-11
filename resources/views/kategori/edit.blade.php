@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
<div class="card m-5">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h4 class="fw-bold mb-0 fs-3">Edit Kategori</h4>
    <a href="{{ route('kategori.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
  </div>

  <div class="card-body">
    {{-- Alert error (validasi) --}}
    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    {{-- Form Edit --}}
    <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label for="nama" class="form-label fw-bold">Nama Kategori</label>
        <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama', $kategori->nama) }}" required>
      </div>

      <button type="submit" class="btn btn-primary">Update</button>
    </form>
  </div>
</div>
@endsection
