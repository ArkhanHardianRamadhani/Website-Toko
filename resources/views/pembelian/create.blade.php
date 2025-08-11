@extends('layouts.app')

@section('title', 'Tambah Pembelian')

@section('content')
<div class="card m-5">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h4 class="fw-bold mb-0 fs-3">Tambah Pembelian</h4>
    <a href="{{ route('pembelian.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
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

    <form action="{{ route('pembelian.store') }}" method="POST">
      @csrf
      <div class="mb-3">
        <label for="barang_id" class="form-label">Pilih Barang</label>
        <select name="barang_id" class="form-select" required>
          <option value="" disabled selected>-- Pilih Barang --</option>
          @foreach ($barangs as $barang)
            <option value="{{ $barang->id }}" {{ old('barang_id') == $barang->id ? 'selected' : '' }}>
              {{ $barang->nama }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="mb-3">
        <label for="supplier_id" class="form-label">Pilih Supplier</label>
        <select name="supplier_id" class="form-select" required>
          <option value="" disabled selected>-- Pilih Supplier --</option>
          @foreach ($suppliers as $supplier)
            <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
              {{ $supplier->nama }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="mb-3">
        <label for="jumlah" class="form-label">Jumlah</label>
        <input type="number" name="jumlah" value="{{ old('jumlah') }}" class="form-control" min="1" required>
      </div>

      <div class="mb-3">
        <label for="tanggal" class="form-label">Tanggal Pembelian</label>
        <input type="date" name="tanggal" value="{{ old('tanggal') }}" class="form-control" required>
      </div>

      <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
  </div>
</div>
@endsection
