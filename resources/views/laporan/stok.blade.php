@extends('layouts.app')
@section('title', 'Laporan Stok Barang')

@section('content')
<style>
    /* Perbaikan Khusus DataTables di Layar HP */
    @media (max-width: 767.98px) {
        .dataTables_wrapper .dataTables_filter { text-align: left !important; margin-top: 10px; }
        .dataTables_wrapper .dataTables_filter input { width: 100% !important; margin-left: 0 !important; display: block; margin-top: 5px; }
        .dataTables_wrapper .dataTables_length { text-align: left !important; }
        .dataTables_paginate { font-size: 0.8rem; margin-top: 10px; }
    }
</style>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-2">
    <div>
        <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-box-seam me-2"></i>Laporan Stok Barang</h5>
        <small class="text-muted">Pantau ketersediaan barang dan nilai aset gudang Anda.</small>
    </div>
</div>

<!-- Tiga Kartu Ringkasan (Dashboard Mini) -->
<div class="row mb-4 g-3">
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm rounded-4 bg-primary text-white h-100">
            <div class="card-body p-3 p-md-4">
                <h6 class="text-white-50 mb-1" style="font-size: 0.8rem;">Total Nilai Aset Barang</h6>
                <h3 class="fw-bold mb-0">Rp {{ number_format($totalAset, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="card border-0 shadow-sm rounded-4 bg-warning text-dark h-100">
            <div class="card-body p-3 p-md-4">
                <h6 class="text-dark-50 mb-1" style="font-size: 0.8rem;">Stok Menipis <span class="d-none d-md-inline">(Butuh Kulakan)</span></h6>
                <h3 class="fw-bold mb-0">{{ $stokMenipis }} <small class="fs-6 fw-normal">Item</small></h3>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="card border-0 shadow-sm rounded-4 bg-danger text-white h-100">
            <div class="card-body p-3 p-md-4">
                <h6 class="text-white-50 mb-1" style="font-size: 0.8rem;">Stok Habis <span class="d-none d-md-inline">(Kosong)</span></h6>
                <h3 class="fw-bold mb-0">{{ $stokHabis }} <small class="fs-6 fw-normal">Item</small></h3>
            </div>
        </div>
    </div>
</div>

<!-- Filter & Export -->
<div class="card shadow-sm border-0 rounded-4 mb-3">
    <div class="card-body p-3">
        <form action="{{ route('laporan.stok') }}" method="GET" class="row align-items-end g-2">
            <div class="col-12 col-md-4">
                <label class="form-label text-muted fw-semibold" style="font-size: 0.75rem;">Filter Kondisi Stok</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="semua" {{ $statusFilter == 'semua' ? 'selected' : '' }}>Tampilkan Semua</option>
                    <option value="aman" {{ $statusFilter == 'aman' ? 'selected' : '' }}>Stok Aman</option>
                    <option value="menipis" {{ $statusFilter == 'menipis' ? 'selected' : '' }}>Stok Menipis / Kurang</option>
                    <option value="habis" {{ $statusFilter == 'habis' ? 'selected' : '' }}>Stok Habis</option>
                </select>
            </div>
            <div class="col-12 col-md-2 mt-2 mt-md-0">
                <button type="submit" class="btn btn-sm btn-primary w-100 fw-bold"><i class="bi bi-search me-1"></i> Filter</button>
            </div>
            <div class="col-12 col-md-6 mt-3 mt-md-0 d-flex justify-content-md-end">
                <a href="{{ route('laporan.stok.pdf', ['status' => $statusFilter]) }}" target="_blank" class="btn btn-sm btn-danger fw-bold px-3 w-100 w-md-auto text-center">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Unduh Laporan PDF
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Data -->
<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-3">
        <div class="table-responsive">
            <table id="tableStok" class="table table-hover table-sm align-middle" style="font-size: 0.85rem; width:100%">
                <thead class="table-light">
                    <tr>
                        <th width="5%" class="text-center" style="min-width: 40px;">No</th>
                        <th width="15%" style="min-width: 120px;">Kode/Barcode</th>
                        <th width="25%" style="min-width: 150px;">Nama Barang</th>
                        <th width="12%" class="text-end" style="min-width: 100px;">Harga Modal</th>
                        <th width="12%" class="text-end" style="min-width: 100px;">Harga Jual</th>
                        <th width="8%" class="text-center" style="min-width: 80px;">Stok</th>
                        <th width="10%" class="text-center" style="min-width: 90px;">Status</th>
                        <th width="13%" class="text-end" style="min-width: 120px;">Nilai Aset</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($barang as $b)
                        @php $nilaiAsetBarang = $b->stok * $b->harga_modal; @endphp
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>
                            <div class="fw-bold text-primary">{{ $b->kode }}</div>
                            @if($b->barcode) <small class="text-muted"><i class="bi bi-upc-scan"></i> {{ $b->barcode }}</small> @endif
                        </td>
                        <td class="fw-bold">{{ $b->nama }}</td>
                        <td class="text-end">Rp {{ number_format($b->harga_modal, 0, ',', '.') }}</td>
                        <td class="text-end text-success">Rp {{ number_format($b->harga_jual, 0, ',', '.') }}</td>
                        <td class="text-center fw-bold fs-6">{{ $b->stok }} <small class="fw-normal text-muted">{{ $b->satuan }}</small></td>
                        <td class="text-center">
                            @if($b->stok <= 0)
                                <span class="badge bg-danger rounded-pill px-3">Habis</span>
                            @elseif($b->stok <= $b->stok_minimum)
                                <span class="badge bg-warning text-dark rounded-pill px-3">Menipis</span>
                            @else
                                <span class="badge bg-success rounded-pill px-3">Aman</span>
                            @endif
                        </td>
                        <td class="text-end fw-bold text-secondary">Rp {{ number_format($nilaiAsetBarang, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        $('#tableStok').DataTable({
            responsive: false,
            lengthMenu: [15, 50, 100],
            language: { search: "", searchPlaceholder: "Cari nama atau kode barang...", lengthMenu: "Tampil _MENU_ baris" }
        });
    });
</script>
@endpush
@endsection