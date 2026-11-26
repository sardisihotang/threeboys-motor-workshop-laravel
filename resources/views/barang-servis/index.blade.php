@extends('layouts.app')
@section('title', 'Barang & Servis')

@section('content')
<style>
    /* CSS Responsif untuk DataTables */
    .dataTables_wrapper .dataTables_filter input { 
        min-width: 150px;
        max-width: 100%;
        border-radius: 6px; 
    }
    @media (min-width: 768px) {
        .dataTables_wrapper .dataTables_filter input { 
            min-width: 300px !important; 
        }
    }
    .dataTables_wrapper .row {
        margin-bottom: 10px;
    }

    /* Sembunyikan tabel sampai DataTables selesai inisialisasi.
       Pakai visibility + height 0 (bukan display:none) agar lebar kolom tetap terhitung benar. */
    .dt-loading {
        visibility: hidden;
        height: 0;
        overflow: hidden;
    }
</style>

<!-- Jika JavaScript dimatikan, tabel tetap ditampilkan -->
<noscript>
    <style>.dt-loading { visibility: visible !important; height: auto !important; overflow: visible !important; } #dtLoader { display: none !important; }</style>
</noscript>

<!-- Header & Grup Tombol Responsif -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h5 class="mb-0 fw-bold text-dark">Data Barang & Servis</h5>
        <small class="text-muted">Master data stok barang dan layanan jasa bengkel</small>
    </div>
    
    <!-- SEMBUNYIKAN SEMUA TOMBOL TAMBAH & EXPORT DARI KASIR -->
    @if(Auth::user()->role === 'admin')
    <div class="d-flex flex-wrap gap-2">
        <!-- TOMBOL PANDUAN EXCEL -->
        <button type="button" class="btn btn-sm btn-info text-white rounded-3 shadow-sm px-3 py-2 flex-grow-1 flex-md-grow-0" data-bs-toggle="modal" data-bs-target="#modalPanduan">
            <i class="bi bi-journal-text me-1"></i> <span class="d-none d-sm-inline">Panduan</span>
        </button>

        <!-- TOMBOL PDF -->
        <button id="btnPdf" class="btn btn-sm btn-danger rounded-3 shadow-sm px-3 py-2 flex-grow-1 flex-md-grow-0">
            <i class="bi bi-file-earmark-pdf me-1"></i> <span class="d-none d-sm-inline">PDF</span>
        </button>

        <!-- TOMBOL IMPORT EXCEL -->
        <button type="button" class="btn btn-sm btn-success rounded-3 shadow-sm px-3 py-2 flex-grow-1 flex-md-grow-0" data-bs-toggle="modal" data-bs-target="#modalImport">
            <i class="bi bi-file-earmark-excel me-1"></i> <span class="d-none d-sm-inline">Import</span>
        </button>

        <!-- DROPDOWN EXPORT EXCEL -->
        <div class="dropdown flex-grow-1 flex-md-grow-0">
            <button class="btn btn-sm btn-secondary dropdown-toggle rounded-3 shadow-sm px-3 py-2 w-100" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-download me-1"></i> <span class="d-none d-sm-inline">Export</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                <li><a class="dropdown-item btn-export py-2" href="{{ route('barang-servis.export', ['mode' => 'lengkap']) }}" data-judul="Export Data Lengkap?" data-teks="Mengunduh data barang secara lengkap. Stok akan diatur ke 0."><i class="bi bi-check-all me-2 text-primary"></i>Data Lengkap (Stok 0)</a></li>
                <li><a class="dropdown-item btn-export py-2" href="{{ route('barang-servis.export', ['mode' => 'template']) }}" data-judul="Export Data Cabang?" data-teks="Semua harga, stok, dan nilai komisi akan dikosongkan (diatur ke 0)."><i class="bi bi-copy me-2 text-warning"></i>Template Cabang Baru</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item btn-export py-2" href="{{ route('barang-servis.export', ['mode' => 'kosong']) }}" data-judul="Download Template Kosong?" data-teks="Mengunduh format Excel murni tanpa daftar barang di dalamnya."><i class="bi bi-file-earmark me-2 text-secondary"></i>Template Excel Kosong</a></li>
            </ul>
        </div>

        <a href="{{ route('barang-servis.create') }}" class="btn btn-sm btn-primary rounded-3 shadow-sm px-3 py-2 flex-grow-1 flex-md-grow-0 text-center">
            <i class="bi bi-plus-lg me-1"></i>Tambah
        </a>
    </div>
    @endif
</div>

<!-- Laporan Hasil Import -->
@if(session('import_info'))
    <div class="alert alert-info alert-dismissible fade show rounded-4 shadow-sm" role="alert">
        <h6 class="alert-heading fw-bold mb-2"><i class="bi bi-info-circle-fill me-2"></i>Laporan Hasil Import:</h6>
        {!! session('import_info') !!}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-body p-3 p-md-4">
        <div class="row mb-3">
            <div class="col-12 col-md-4 col-lg-3">
                <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Filter Tipe Data:</label>
                <select id="filterTipe" class="form-select form-select-sm rounded-3">
                    <option value="">Semua (Barang & Servis)</option>
                    <option value="Barang">Hanya Barang</option>
                    <option value="Servis">Hanya Servis</option>
                </select>
            </div>
        </div>

        <!-- Spinner selama tabel disiapkan -->
        <div id="dtLoader" class="text-center text-muted py-5">
            <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
            <small>Memuat data...</small>
        </div>

        <div id="tableWrapper" class="w-100 dt-loading" style="border-radius: 8px;">
            <table id="tableItem" class="table table-hover table-sm align-middle mb-0" style="font-size: 0.85rem; width:100%">
                <thead class="table-light text-muted">
                    <tr>
                        <th class="px-3 py-2 text-center" style="width: 40px; min-width: 40px;">No.</th>
                        <th class="py-2" style="min-width: 130px;">Kode / Barcode</th>
                        <th class="py-2" style="min-width: 80px;">Tipe</th>
                        <th class="py-2" style="min-width: 150px;">Nama Item</th>
                        
                        <!-- Header Harga Modal Sembunyi dari Kasir -->
                        @if(Auth::user()->role === 'admin')
                            <th class="py-2 text-end" style="min-width: 100px;">Harga Modal</th>
                        @endif

                        <th class="py-2 text-end" style="min-width: 100px;">Harga Jual</th>
                        <th class="py-2 text-center" style="min-width: 80px;">Stok</th>
                        <th class="py-2 text-end" style="min-width: 110px;">Komisi</th>
                        <th class="px-3 py-2 text-center" style="width: 110px; min-width: 110px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $i)
                    <tr>
                        <td class="px-3 text-center">{{ $loop->iteration }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $i->kode }}</div>
                            @if($i->barcode) 
                                <small class="text-muted d-block text-truncate" style="max-width: 120px;"><i class="bi bi-upc-scan"></i> {{ $i->barcode }}</small> 
                            @endif
                        </td>
                        <td>
                            @if($i->tipe == 'barang')
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2">Barang</span>
                            @else
                                <span class="badge bg-info-subtle text-info border border-info-subtle px-2">Servis</span>
                            @endif
                        </td>
                        <td class="fw-semibold text-dark">{{ $i->nama }}</td>

                        <!-- Data Harga Modal Sembunyi dari Kasir -->
                        @if(Auth::user()->role === 'admin')
                            <td class="text-end">Rp {{ number_format($i->harga_modal, 0, ',', '.') }}</td>
                        @endif

                        <td class="text-end fw-bold text-success text-nowrap">Rp {{ number_format($i->harga_jual, 0, ',', '.') }}</td>
                        <td class="text-center">
                            @if($i->tipe == 'barang')
                                @if($i->stok <= $i->stok_minimum)
                                    <span class="badge bg-danger rounded-pill px-2 text-nowrap" data-bs-toggle="tooltip" title="Stok Menipis!">{{ $i->stok }} {{ $i->satuan }}</span>
                                @else
                                    <span class="badge bg-secondary rounded-pill px-2 text-nowrap">{{ $i->stok }} {{ $i->satuan }}</span>
                                @endif
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            @if($i->jenis_komisi_mekanik == 'nominal')
                                Rp {{ number_format($i->nilai_komisi_mekanik, 0, ',', '.') }}
                            @elseif($i->jenis_komisi_mekanik == 'persen')
                                {{ $i->nilai_komisi_mekanik }}%
                            @else
                                <span class="text-muted d-block text-center">-</span>
                            @endif
                        </td>
                        <td class="px-2 text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <!-- Print Barcode bisa diakses Kasir -->
                                @if($i->tipe == 'barang' && $i->barcode)
                                    <a href="{{ route('barang-servis.barcode', $i->id) }}" target="_blank" class="btn btn-sm btn-dark text-white rounded-3 py-1 px-2 shadow-sm" title="Print Barcode"><i class="bi bi-upc-scan"></i></a>
                                @endif
                                
                                <!-- Edit & Hapus HANYA Admin -->
                                @if(Auth::user()->role === 'admin')
                                    <a href="{{ route('barang-servis.edit', $i->id) }}" class="btn btn-sm btn-warning text-dark rounded-3 py-1 px-2 shadow-sm" title="Edit"><i class="bi bi-pencil-square"></i></a>
                                    <button type="button" class="btn btn-sm btn-danger text-white rounded-3 py-1 px-2 shadow-sm btn-delete" data-id="{{ $i->id }}" title="Hapus"><i class="bi bi-trash3"></i></button>
                                @endif
                            </div>
                            {{-- [DIPERBAIKI] Form hapus per baris DIHAPUS dari sini.
                                 Diganti satu form global (#formDeleteGlobal) di bawah tabel. --}}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@if(Auth::user()->role === 'admin')
{{-- [DIPERBAIKI] Satu form hapus global, berada di luar tabel sehingga tidak ikut
     hilang dari DOM saat DataTables berpindah halaman / filter. --}}
<form id="formDeleteGlobal" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>

<!-- MODAL PANDUAN EXCEL (HANYA ADMIN) -->
<div class="modal fade" id="modalPanduan" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header bg-info text-white rounded-top-4">
                <h5 class="modal-title fw-bold"><i class="bi bi-journal-text me-2"></i>Panduan Import Excel</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-3 p-md-4">
                <div class="alert alert-light border border-info mb-0" style="line-height: 1.7; font-size: 0.9rem;">
                    <strong>Peraturan Pengisian Data:</strong>
                    <ol class="mt-2 mb-0 ps-3">
                        <li class="mb-1"><strong>Khusus Barang:</strong> Fitur Export & Import ini hanya memproses Barang. Layanan Servis ditambahkan manual di web.</li>
                        <li class="mb-1"><strong>AUTO BARCODE:</strong> Pilih <b>"Y"</b> untuk barcode otomatis (TB-XXXX). Pilih <b>"T"</b> jika menggunakan barcode pabrik bawaan.</li>
                        <li class="mb-1"><strong>Anti Rugi:</strong> Harga Jual harus lebih tinggi daripada Harga Modal.</li>
                        <li class="mb-1"><strong>Format Angka:</strong> Harga dan Stok wajib diketik murni angka tanpa titik/koma (Contoh: <code>15000</code>).</li>
                        <li class="mb-1"><strong>Batas Komisi:</strong> Jika komisi <b>"persen"</b>, nilai maksimal adalah <b>100</b>.</li>
                        <li class="mb-1"><strong>Drop-down List:</strong> Kolom Tipe, Satuan, dan Komisi memiliki *dropdown* di Excel. Dilarang mengetik huruf lain.</li>
                        <li><strong>Proteksi Duplikat:</strong> Baris yang Nama Barang atau Barcode-nya sudah ada akan otomatis dilewati (Skip).</li>
                    </ol>
                </div>
            </div>
            <div class="modal-footer border-top-0 bg-light rounded-bottom-4">
                <button type="button" class="btn btn-secondary px-4 w-100 w-sm-auto" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL IMPORT EXCEL (HANYA ADMIN) -->
<div class="modal fade" id="modalImport" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header bg-success text-white rounded-top-4">
                <h5 class="modal-title fw-bold"><i class="bi bi-file-earmark-excel me-2"></i>Import Excel</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('barang-servis.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-3 p-md-4">
                    <p class="text-muted" style="font-size: 0.85rem;">
                        Upload file Excel (.xlsx) untuk menambahkan data barang secara massal. Pastikan Anda telah mengikuti Panduan Excel agar data tidak ditolak oleh sistem.
                    </p>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih File Excel <span class="text-danger">*</span></label>
                        <input type="file" name="file_excel" class="form-control" accept=".xlsx, .xls, .csv" required>
                    </div>
                </div>
                <div class="modal-footer border-top-0 bg-light rounded-bottom-4">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success px-4" id="btnProsesImport"><i class="bi bi-cloud-arrow-up me-1"></i> Proses</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@push('scripts')
<script>
    $(document).ready(function() {
        var table = $('#tableItem').DataTable({
            responsive: false, 
            dom: "<'row mb-2'<'col-sm-12 col-md-6 d-flex align-items-center'l><'col-sm-12 col-md-6 text-md-end'f>>" +
                 "<'row dt-row'<'col-sm-12 table-responsive border-bottom'tr>>" +
                 "<'row mt-3'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            lengthMenu: [10, 15, 20],
            language: { search: "", searchPlaceholder: "Cari nama, kode...", lengthMenu: "Tampil _MENU_ data", info: "Hal _PAGE_ dari _PAGES_" },
            drawCallback: function () {
                if($(window).width() < 768) {
                    $('.dataTables_paginate').css('font-size', '0.8rem');
                    $('.dataTables_info').css('font-size', '0.8rem');
                }
            },
            initComplete: function () {
                $('#dtLoader').remove();
                $('#tableWrapper').removeClass('dt-loading');
            }
        });

        $('#filterTipe').on('change', function() {
            var val = $(this).val();
            table.column(2).search(val ? '^' + val + '$' : '', true, false).draw();
        });

        // Script Tombol Khusus Admin
        @if(Auth::user()->role === 'admin')
        $('#btnPdf').click(function(e) {
            e.preventDefault();
            let tipe = $('#filterTipe').val();
            let url = "{{ route('barang-servis.pdf') }}?tipe=" + tipe;
            window.open(url, '_blank'); 
        });

        $('.btn-export').click(function(e) {
            e.preventDefault();
            let url = $(this).attr('href');
            let judul = $(this).data('judul');
            let teks = $(this).data('teks');
            
            Swal.fire({
                title: judul, text: teks, icon: 'question', showCancelButton: true,
                confirmButtonColor: '#198754', cancelButtonColor: '#6c757d', confirmButtonText: 'Ya, Download',
                customClass: { popup: 'rounded-4' }
            }).then((result) => {
                if (result.isConfirmed) { window.location.href = url; }
            });
        });

        // [DIPERBAIKI] Event delegation: dipasang di tbody, jadi berlaku untuk
        // tombol hapus di SEMUA halaman DataTables (termasuk nomor 11, 12, dst).
        var urlHapusTemplate = "{{ route('barang-servis.destroy', ':id') }}";

        $('#tableItem tbody').on('click', '.btn-delete', function() {
            let id = $(this).data('id');
            let url = urlHapusTemplate.replace(':id', id);

            Swal.fire({
                title: 'Hapus Data?', text: "Data yang dihapus tidak bisa dikembalikan!", icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#dc3545', cancelButtonColor: '#6c757d', confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-4' }
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#formDeleteGlobal').attr('action', url).submit();
                }
            });
        });

        $('#btnProsesImport').click(function() {
            if ($('input[name="file_excel"]').val()) {
                $(this).prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Memproses...');
                $(this).closest('form').submit();
            }
        });
        @endif
    });
</script>
@endpush
@endsection