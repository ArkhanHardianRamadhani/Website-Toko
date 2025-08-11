@extends('layouts.app')

@section('title', 'Tambah Penjualan')

@section('content')
<div class="card m-5">
    <div class="card-header">
        <h4 class="fw-bold mb-0 fs-3">Tambah Penjualan Baru</h4>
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

        <form action="{{ route('penjualan.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="user_id" class="form-label">Kasir:</label>
                <select name="user_id" id="user_id" class="form-select" required>
                    <option value="">Pilih Kasir</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="pembeli_id" class="form-label">Pembeli:</label>
                <select name="pembeli_id" id="pembeli_id" class="form-select" required>
                    <option value="">Pilih Pembeli</option>
                    @foreach ($pembelis as $pembeli)
                        <option value="{{ $pembeli->id }}" {{ old('pembeli_id') == $pembeli->id ? 'selected' : '' }}>{{ $pembeli->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal Penjualan:</label>
                <input type="date" name="tanggal" id="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
            </div>

            <h5 class="mt-4 mb-3">Detail Barang:</h5>
            <div id="barang-list">
                @if (old('barangs'))
                    @foreach (old('barangs') as $index => $old_barang)
                        <div class="row g-2 mb-2 align-items-end border p-2 rounded">
                            <div class="col-md-4">
                                <label class="form-label mb-0">Barang:</label>
                                <select name="barangs[{{ $index }}][id]" class="form-select" onchange="updateBarangInfo(this)" required>
                                    <option value="">Pilih Barang</option>
                                    @foreach ($barangs as $barang)
                                        <option value="{{ $barang->id }}"
                                                data-harga="{{ $barang->harga }}"
                                                {{ (isset($old_barang['id']) && $old_barang['id'] == $barang->id) ? 'selected' : '' }}>
                                            {{ $barang->nama }} (Stok: {{ $barang->stok }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label mb-0">Jumlah:</label>
                                <input type="number" name="barangs[{{ $index }}][jumlah]" class="form-control" value="{{ $old_barang['jumlah'] ?? 1 }}" min="1" oninput="calculateSubtotal(this)" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label mb-0">Harga Satuan:</label>
                                <input type="text" name="barangs[{{ $index }}][harga_satuan_display]" class="form-control" value="{{ number_format($barangs->firstWhere('id', (isset($old_barang['id']) ? $old_barang['id'] : null))->harga ?? 0, 2, ',', '.') }}" readonly>
                                <input type="hidden" name="barangs[{{ $index }}][harga_satuan]" value="{{ $barangs->firstWhere('id', (isset($old_barang['id']) ? $old_barang['id'] : null))->harga ?? 0 }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label mb-0">Subtotal:</label>
                                <input type="text" name="barangs[{{ $index }}][subtotal_display]" class="form-control" value="{{ number_format((($old_barang['jumlah'] ?? 0) * ($barangs->firstWhere('id', (isset($old_barang['id']) ? $old_barang['id'] : null))->harga ?? 0)), 2, ',', '.') }}" readonly>
                                <input type="hidden" name="barangs[{{ $index }}][subtotal]" value="{{ (($old_barang['jumlah'] ?? 0) * ($barangs->firstWhere('id', (isset($old_barang['id']) ? $old_barang['id'] : null))->harga ?? 0)) }}">
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="btn btn-danger w-90" onclick="removeBarang(this)">Hapus</button>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="row g-2 mb-2 align-items-end border p-2 rounded">
                        <div class="col-md-4">
                            <label class="form-label mb-0">Barang:</label>
                            <select name="barangs[0][id]" class="form-select" onchange="updateBarangInfo(this)" required>
                                <option value="">Pilih Barang</option>
                                @foreach ($barangs as $barang)
                                    <option value="{{ $barang->id }}" data-harga="{{ $barang->harga }}">{{ $barang->nama }} (Stok: {{ $barang->stok }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label mb-0">Jumlah:</label>
                            <input type="number" name="barangs[0][jumlah]" class="form-control" value="1" min="1" oninput="calculateSubtotal(this)" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label mb-0">Harga Satuan:</label>
                            <input type="text" name="barangs[0][harga_satuan_display]" class="form-control" value="0" readonly>
                            <input type="hidden" name="barangs[0][harga_satuan]" value="0">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label mb-0">Subtotal:</label>
                            <input type="text" name="barangs[0][subtotal_display]" class="form-control" value="0" readonly>
                            <input type="hidden" name="barangs[0][subtotal]" value="0">
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-danger w-90" onclick="removeBarang(this)">Hapus</button>
                        </div>
                    </div>
                @endif
            </div>
            <button type="button" id="add-barang-btn" class="btn btn-secondary btn-sm mt-3">Tambah Barang</button>

            <div class="d-flex justify-content-end mt-4">
                <button type="submit" class="btn btn-primary me-2">Simpan Penjualan</button>
                <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
    let barangIndex = {{ old('barangs') ? count(old('barangs')) : 1 }};
    const barangsData = @json($barangs); // Mengambil data barang dari PHP ke JavaScript

    document.getElementById('add-barang-btn').addEventListener('click', function() {
        const barangList = document.getElementById('barang-list');
        const newBarangRow = document.createElement('div');
        newBarangRow.classList.add('row', 'g-2', 'mb-2', 'align-items-end', 'border', 'p-2', 'rounded');
        newBarangRow.innerHTML = `
            <div class="col-md-4">
                <label class="form-label mb-0">Barang:</label>
                <select name="barangs[${barangIndex}][id]" class="form-select" onchange="updateBarangInfo(this)" required>
                    <option value="">Pilih Barang</option>
                    ${barangsData.map(barang => `<option value="${barang.id}" data-harga="${barang.harga}">${barang.nama} (Stok: ${barang.stok})</option>`).join('')}
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label mb-0">Jumlah:</label>
                <input type="number" name="barangs[${barangIndex}][jumlah]" class="form-control" value="1" min="1" oninput="calculateSubtotal(this)" required>
            </div>
            <div class="col-md-3">
                <label class="form-label mb-0">Harga Satuan:</label>
                <input type="text" name="barangs[${barangIndex}][harga_satuan_display]" class="form-control" value="0" readonly>
                <input type="hidden" name="barangs[${barangIndex}][harga_satuan]" value="0">
            </div>
            <div class="col-md-2">
                <label class="form-label mb-0">Subtotal:</label>
                <input type="text" name="barangs[${barangIndex}][subtotal_display]" class="form-control" value="0" readonly>
                <input type="hidden" name="barangs[${barangIndex}][subtotal]" value="0">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-danger w-90" onclick="removeBarang(this)">Hapus</button>
            </div>
        `;
        barangList.appendChild(newBarangRow);
        barangIndex++;
    });

    function removeBarang(button) {
        const barangList = document.getElementById('barang-list');
        if (barangList.children.length > 1) {
            button.closest('.row').remove();
        } else {
            alert('Minimal harus ada satu barang dalam penjualan.');
        }
    }

    function updateBarangInfo(selectElement) {
        const selectedOption = selectElement.options[selectElement.selectedIndex];
        const hargaSatuan = parseFloat(selectedOption.dataset.harga || 0);
        const itemRow = selectElement.closest('.row');
        const hargaSatuanDisplayInput = itemRow.querySelector('[name$="[harga_satuan_display]"]');
        const hargaSatuanHiddenInput = itemRow.querySelector('[name$="[harga_satuan]"]');
        const jumlahInput = itemRow.querySelector('[name$="[jumlah]"]');

        hargaSatuanDisplayInput.value = formatRupiah(hargaSatuan);
        hargaSatuanHiddenInput.value = hargaSatuan;
        calculateSubtotal(jumlahInput);
    }

    function calculateSubtotal(jumlahInput) {
        const itemRow = jumlahInput.closest('.row');
        const hargaSatuanHiddenInput = itemRow.querySelector('[name$="[harga_satuan]"]');
        const subtotalDisplayInput = itemRow.querySelector('[name$="[subtotal_display]"]');
        const subtotalHiddenInput = itemRow.querySelector('[name$="[subtotal]"]');

        const jumlah = parseInt(jumlahInput.value) || 0;
        const hargaSatuan = parseFloat(hargaSatuanHiddenInput.value) || 0;
        const subtotal = jumlah * hargaSatuan;

        subtotalDisplayInput.value = formatRupiah(subtotal);
        subtotalHiddenInput.value = subtotal;
    }

    function formatRupiah(angka) {
        var reverse = angka.toString().split('').reverse().join(''),
            ribuan = reverse.match(/\d{1,3}/g);
        ribuan = ribuan.join('.').split('').reverse().join('');
        return 'Rp ' + ribuan;
    }

    // Initialize subtotal and prices on page load for existing items (e.g., from old() values)
    document.querySelectorAll('#barang-list .row').forEach(row => {
        const selectElement = row.querySelector('select[name$="[id]"]');
        if (selectElement.value) { // Only if a barang is already selected
            updateBarangInfo(selectElement);
        }
    });
</script>
@endsection