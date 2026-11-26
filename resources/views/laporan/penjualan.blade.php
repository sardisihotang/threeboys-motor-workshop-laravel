@extends('layouts.app')
@section('title', 'Laporan Penjualan')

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
        <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-journal-text me-2"></i>Laporan Penjualan</h5>
        <small class="text-muted">Riwayat transaksi, pencetakan ulang, dan pembatalan.</small>
    </div>
</div>

<!-- Filter & Export -->
<div class="card shadow-sm border-0 rounded-4 mb-3">
    <div class="card-body p-3">
        <form action="{{ route('laporan.penjualan') }}" method="GET" class="row align-items-end g-2">
            <div class="col-12 col-md-3">
                <label class="form-label text-muted fw-semibold" style="font-size: 0.75rem;">Mulai Tanggal</label>
                <input type="date" name="tgl_awal" class="form-control form-control-sm" value="{{ $tgl_awal }}" required>
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label text-muted fw-semibold" style="font-size: 0.75rem;">Sampai Tanggal</label>
                <input type="date" name="tgl_akhir" class="form-control form-control-sm" value="{{ $tgl_akhir }}" required>
            </div>
            <div class="col-12 col-md-2 mt-3 mt-md-0">
                <button type="submit" class="btn btn-sm btn-primary w-100 fw-bold"><i class="bi bi-search me-1"></i> Tampilkan</button>
            </div>

            <div class="col-12 col-md-4 mt-3 mt-md-0 d-flex gap-2 justify-content-md-end">
                <a href="{{ route('laporan.penjualan.csv', ['tgl_awal'=>$tgl_awal, 'tgl_akhir'=>$tgl_akhir]) }}" id="btnCsv" class="btn btn-sm btn-success fw-bold flex-grow-1 flex-md-grow-0 text-center">
                    <i class="bi bi-filetype-csv me-1"></i> CSV/Excel
                </a>
                <a href="{{ route('laporan.penjualan.pdf', ['tgl_awal'=>$tgl_awal, 'tgl_akhir'=>$tgl_akhir]) }}" target="_blank" class="btn btn-sm btn-danger fw-bold flex-grow-1 flex-md-grow-0 text-center">
                    <i class="bi bi-file-earmark-pdf me-1"></i> PDF
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Data -->
<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-3">
        <div class="table-responsive">
            <table id="tableLaporan" class="table table-hover table-sm align-middle" style="font-size: 0.8rem; width:100%">
                <thead class="table-light">
                    <tr>
                        <th width="5%" style="min-width: 40px;">No</th>
                        <th width="12%" style="min-width: 120px;">Tanggal</th>
                        <th width="15%" style="min-width: 130px;">No. Nota</th>
                        <th width="15%" style="min-width: 150px;">Pelanggan</th>
                        <th width="15%" style="min-width: 120px;">Kasir</th>
                        <th width="15%" class="text-end" style="min-width: 120px;">Total (Rp)</th>
                        <th width="8%" class="text-center" style="min-width: 100px;">Status</th>
                        <th width="15%" class="text-center" style="min-width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $totalSemua = 0; @endphp
                    @foreach($transaksi as $t)
                        @if($t->status !== 'dibatalkan')
                            @php $totalSemua += $t->total; @endphp
                        @endif
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ \Carbon\Carbon::parse($t->created_at)->format('d-m-Y H:i') }}</td>
                        <td class="fw-bold text-primary">{{ $t->kode_transaksi }}</td>
                        <td>{{ $t->pelanggan->nama ?? 'Umum' }}</td>
                        <td>{{ $t->userKasir->nama ?? 'Sistem' }}</td>
                        <td class="text-end fw-bold {{ $t->status == 'dibatalkan' ? 'text-decoration-line-through text-muted' : 'text-success' }}">
                            {{ number_format($t->total, 0, ',', '.') }}
                        </td>
                        <td class="text-center">
                            @if($t->status == 'selesai')
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Selesai</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">Dibatalkan</span>
                            @endif
                        </td>
                        <td class="text-center">
                            {{-- [BARU] Transaksi hanya bisa dibatalkan maksimal 3 hari (72 jam) sejak dibuat --}}
                            @php
                                $masihBisaBatal = now()->lte(\Carbon\Carbon::parse($t->created_at)->addDays(3));
                            @endphp
                            <div class="d-flex justify-content-center gap-1">
                                <button type="button" class="btn btn-sm btn-info text-white rounded-3 py-1 px-2 btn-detail"
                                    data-id="{{ $t->id }}"
                                    data-nota="{{ $t->kode_transaksi }}"
                                    data-status="{{ $t->status }}"
                                    title="Lihat Rincian"><i class="bi bi-eye"></i></button>

                                @if($t->status == 'selesai')
                                    <a href="{{ route('penjualan.struk', $t->id) }}" target="_blank" class="btn btn-sm btn-secondary rounded-3 py-1 px-2" title="Cetak Ulang Struk"><i class="bi bi-printer"></i></a>

                                    @if(Auth::user()->role == 'admin' && $masihBisaBatal)
                                        <button type="button" class="btn btn-sm btn-danger rounded-3 py-1 px-2 btn-batal" data-id="{{ $t->id }}" title="Batalkan Transaksi"><i class="bi bi-x-circle"></i></button>
                                    @endif
                                @else
                                    <button type="button" class="btn btn-sm btn-secondary rounded-3 py-1 px-2 opacity-50" disabled title="Tidak bisa cetak struk (Transaksi Batal)"><i class="bi bi-printer"></i></button>
                                @endif
                            </div>
                            {{-- [DIPERBAIKI] Form batal per baris DIHAPUS dari sini.
                                 Diganti satu form global (#formBatalGlobal) di bawah tabel. --}}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <th></th><th></th><th></th><th></th>
                        <th class="text-end py-2">TOTAL BERSIH:</th>
                        <th class="text-end py-2 text-success fs-6 fw-bold">Rp {{ number_format($totalSemua, 0, ',', '.') }}</th>
                        <th></th><th></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

@if(Auth::user()->role == 'admin')
{{-- [DIPERBAIKI] Satu form pembatalan global, berada di luar tabel sehingga tidak ikut
     hilang dari DOM saat DataTables berpindah halaman / pencarian. --}}
<form id="formBatalGlobal" method="POST" class="d-none">
    @csrf
</form>
@endif

<!-- Modal Detail Rincian -->
<div class="modal fade" id="modalDetail" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold">Rincian Transaksi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-sm table-bordered" style="font-size: 0.8rem; min-width: 500px;">
                        <thead class="table-light">
                            <tr>
                                <th>Item</th>
                                <th>Tipe</th>
                                <th class="text-center">Mekanik</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Harga</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody id="isiDetail"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        $('#tableLaporan').DataTable({
            responsive: false,
            lengthMenu: [10, 25, 50],
            language: { search: "", searchPlaceholder: "Cari nota/nama...", lengthMenu: "_MENU_ baris" }
        });

        @if(session('success')) Swal.fire({ icon: 'success', text: @json(session('success')), timer: 2000, showConfirmButton: false, customClass: { popup: 'rounded-4' } }); @endif
        @if(session('error')) Swal.fire({ icon: 'error', text: @json(session('error')), customClass: { popup: 'rounded-4' } }); @endif

        // [DIPERBAIKI] Event delegation: dipasang di tbody, sehingga tombol Detail
        // dan Batal berfungsi di SEMUA halaman DataTables (baris 11 ke atas juga).
        $('#tableLaporan tbody').on('click', '.btn-detail', function() {
            let id = $(this).data('id');
            let nota = $(this).data('nota');
            let status = $(this).data('status');

            let badgeStatus = status === 'dibatalkan'
                ? '<span class="badge bg-danger ms-2 fs-6">DIBATALKAN</span>'
                : '<span class="badge bg-success ms-2 fs-6">SELESAI</span>';

            $('#modalDetail .modal-title').html('<i class="bi bi-receipt me-2"></i>Rincian ' + nota + badgeStatus);
            $('#isiDetail').html('<tr><td colspan="6" class="text-center text-muted py-3">Memuat data rincian...</td></tr>');
            $('#modalDetail').modal('show');

            $.get("{{ url('laporan/penjualan/detail') }}/" + id, function(data) {
                let html = '';
                const formatRp = (angka) => new Intl.NumberFormat('id-ID').format(angka);

                data.forEach(item => {
                    let badge = item.tipe == 'barang' ? '<span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2">Barang</span>' : '<span class="badge bg-info-subtle text-info border border-info-subtle px-2">Servis</span>';
                    let meka = item.mekanik ? item.mekanik.nama : '-';
                    let qty = item.tipe == 'servis' ? '-' : item.qty;
                    let classCoret = status === 'dibatalkan' ? 'text-decoration-line-through text-muted' : 'text-success fw-bold';

                    html += `<tr>
                        <td class="fw-bold">${item.nama_item}</td>
                        <td>${badge}</td>
                        <td class="text-center">${meka}</td>
                        <td class="text-center">${qty}</td>
                        <td class="text-end">Rp ${formatRp(item.harga_satuan)}</td>
                        <td class="text-end ${classCoret}">Rp ${formatRp(item.subtotal)}</td>
                    </tr>`;
                });
                $('#isiDetail').html(html);
            }).fail(function() {
                $('#isiDetail').html('<tr><td colspan="6" class="text-center text-danger py-3">Gagal memuat rincian transaksi.</td></tr>');
            });
        });

        @if(Auth::user()->role == 'admin')
        var urlBatalTemplate = "{{ route('laporan.penjualan.batal', ':id') }}";

        $('#tableLaporan tbody').on('click', '.btn-batal', function() {
            let id = $(this).data('id');
            let url = urlBatalTemplate.replace(':id', id);

            Swal.fire({
                title: 'Batalkan Transaksi?',
                html: "Status akan diubah menjadi batal, dan <b>stok barang akan dikembalikan</b>. Data tidak bisa di-ulangi!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Batalkan!',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-4' }
            }).then((result) => {
                if (result.isConfirmed) { $('#formBatalGlobal').attr('action', url).submit(); }
            });
        });
        @endif

        $('#btnCsv').click(function(e) {
            e.preventDefault();
            let url = $(this).attr('href');

            Swal.fire({
                title: 'Unduh Excel/CSV?',
                text: "Mengekspor laporan penjualan beserta rincian itemnya.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="bi bi-download me-1"></i> Ya, Unduh',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-4' }
            }).then((result) => {
                if (result.isConfirmed) { window.location.href = url; }
            });
        });
    });
</script>
@endpush
@endsection