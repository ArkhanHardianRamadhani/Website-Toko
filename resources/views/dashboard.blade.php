@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container">
  <h3 class="fw-bold mb-4 fs-3">Dashboard</h3>

  {{-- Welcome Message --}}
  <div class="alert alert-info">
    Selamat datang, <strong>{{ auth()->user()->name }}</strong>! 🎉
  </div>

  {{-- Ringkasan Data --}}
  <div class="row">
    {{-- Kategori --}}
    <div class="col-md-3 mb-4">
      <div class="card shadow border-start border-primary border-4">
        <div class="card-body">
          <h6 class="text-primary">Total Kategori</h6>
          <h4 class="fw-bold">{{ $kategoriCount }}</h4>
        </div>
      </div>
    </div>

    {{-- Barang --}}
    <div class="col-md-3 mb-4">
      <div class="card shadow border-start border-success border-4">
        <div class="card-body">
          <h6 class="text-success">Total Barang</h6>
          <h4 class="fw-bold">{{ $barangCount }}</h4>
        </div>
      </div>
    </div>

    {{-- Penjualan --}}
    <div class="col-md-3 mb-4">
      <div class="card shadow border-start border-warning border-4">
        <div class="card-body">
          <h6 class="text-warning">Total Penjualan</h6>
          <h4 class="fw-bold">{{ $penjualanCount }}</h4>
        </div>
      </div>
    </div>

    {{-- Pembelian --}}
    <div class="col-md-3 mb-4">
      <div class="card shadow border-start border-danger border-4">
        <div class="card-body">
          <h6 class="text-danger">Total Pembelian</h6>
          <h4 class="fw-bold">{{ $pembelianCount }}</h4>
        </div>
      </div>
    </div>
  </div>

  {{-- Grafik Transaksi --}}
<div class="card mb-5">
    <div class="card-body">
      <h5 class="card-title">Grafik Transaksi Pembelian & Penjualan per Bulan</h5>
      <canvas id="transaksiChart" height="80"></canvas>
    </div>
  </div>
  
  @push('scripts')
    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('transaksiChart').getContext('2d');
        const transaksiChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($labels) !!},
            datasets: [
            {
                label: 'Pembelian',
                data: {!! json_encode($pembelianData) !!},
                backgroundColor: 'rgba(255, 99, 132, 0.7)'
            },
            {
                label: 'Penjualan',
                data: {!! json_encode($penjualanData) !!},
                backgroundColor: 'rgba(54, 162, 235, 0.7)'
            }
            ]
        },
        options: {
            responsive: true,
            scales: {
            y: {
                beginAtZero: true
            }
            }
        }
        });
    </script>
    @endpush
</div>
@endsection
