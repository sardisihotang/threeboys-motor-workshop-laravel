@extends('layouts.app')
@section('title', 'Penggajian & Evaluasi Mekanik')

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

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-wallet2 me-2"></i>Penggajian & Evaluasi Mekanik</h5>
        <small class="text-muted">Kelola pencairan komisi dan arsipkan riwayat evaluasi servis.</small>
    </div>
</div>

<!-- TABEL 1: DAFTAR MEKANIK -->
<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
        <h6 class="fw-bold"><i class="bi bi-person-lines-fill text-primary me-2"></i>Aktivitas Servis & Pencairan</h6>
    </div>
    <div class="card-body p-3">
        <div class="table-responsive">
            <table id="tableGaji" class="table table-hover table-sm align-middle" style="font-size: 0.85rem; width:100%">
                <thead class="table-light">
                    <tr>
                        <th width="5%" class="text-center" style="min-width: 40px;">No</th>
                        <th width="20%" style="min-width: 150px;">Nama Mekanik</th>
                        <th width="15%" class="text-center" style="min-width: 120px;">Sistem Gaji</th>
                        <th width="15%" class="text-center" style="min-width: 120px;">Belum Direkap</th>
                        <th width="20%" class="text-end" style="min-width: 180px;">Simulasi / Tagihan Komisi</th>
                        <th width="25%" class="text-center" style="min-width: 160px;">Aksi / Rincian</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($mekanik as $m)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="fw-bold">{{ $m->nama }}<br><small class="text-muted fw-normal"><i class="bi bi-whatsapp"></i> {{ $m->nomor_hp ?? '-' }}</small></td>
                        <td class="text-center">
                            @if($m->is_persen)
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2">Persenan</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2">Bulanan</span>
                            @endif
                        </td>
                        <td class="text-center fw-bold {{ $m->jumlah_servis > 0 ? 'text-danger' : 'text-muted' }}">{{ $m->jumlah_servis }} <small class="fw-normal">Item</small></td>

                        <td class="text-end fw-bold">
                            @if($m->is_persen)
                                <span class="{{ $m->simulasi_komisi > 0 ? 'text-success fs-6' : 'text-muted' }}">Rp {{ number_format($m->simulasi_komisi, 0, ',', '.') }}</span>
                            @else
                                <span class="text-muted fw-normal fst-italic" style="font-size: 0.75rem;">(Gaji Tetap)</span>
                            @endif
                        </td>

                        <td class="text-center">
                            <div class="d-flex flex-wrap justify-content-center gap-1">
                                <!-- Tombol Rincian -->
                                <button type="button" class="btn btn-sm btn-info text-white rounded-3 py-1 px-2 btn-rincian"
                                    data-id="{{ $m->id }}" data-nama="{{ $m->nama }}" data-gaji="{{ $m->label_gaji }}" title="Lihat Aktivitas">
                                    <i class="bi bi-list-check"></i> Rincian
                                </button>

                                <!-- Tombol Proses (Cairkan / Arsipkan) -->
                                @if($m->jumlah_servis > 0)
                                    @if($m->is_persen)
                                        <button type="button" class="btn btn-sm btn-success rounded-3 py-1 px-2 btn-buka-proses"
                                            data-id="{{ $m->id }}" data-nama="{{ $m->nama }}" data-jenis="cairkan">
                                            <i class="bi bi-cash-coin me-1"></i> Cairkan
                                        </button>
                                    @else
                                        <button type="button" class="btn btn-sm btn-warning text-dark fw-semibold rounded-3 py-1 px-2 btn-buka-proses"
                                            data-id="{{ $m->id }}" data-nama="{{ $m->nama }}" data-jenis="arsipkan">
                                            <i class="bi bi-archive-fill me-1"></i> Arsipkan
                                        </button>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- TABEL 2: RIWAYAT PENCAIRAN & EVALUASI (SEMUA MEKANIK) -->
<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
        <h6 class="fw-bold"><i class="bi bi-clock-history text-success me-2"></i>Riwayat Penggajian & Evaluasi</h6>
    </div>
    <div class="card-body p-3">
        <div class="table-responsive">
            <table id="tableRiwayat" class="table table-striped table-sm align-middle" style="font-size: 0.8rem; width:100%">
                <thead>
                    <tr>
                        <th width="15%" style="min-width: 140px;">Waktu Rekap</th>
                        <th width="20%" style="min-width: 150px;">Nama Mekanik</th>
                        <th width="20%" style="min-width: 160px;">Periode Tanggal</th>
                        <th width="15%" class="text-end" style="min-width: 120px;">Nominal (Rp)</th>
                        <th width="25%" class="text-center" style="min-width: 160px;">Aksi / Kirim Ulang WA</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($riwayat as $r)
                    <tr>
                        {{-- [DIPERBAIKI] data-order berisi timestamp (angka) supaya pengurutan kolom ini
                             berdasarkan waktu sebenarnya, bukan berdasarkan teks "26 Okt 2026, 10:00". --}}
                        <td data-order="{{ \Carbon\Carbon::parse($r->tanggal_cair)->timestamp }}">{{ \Carbon\Carbon::parse($r->tanggal_cair)->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }}</td>
                        <td class="fw-bold">
                            {{ $r->nama }}
                            @if(str_contains(strtolower($r->jenis_gaji), 'persen') || str_contains(strtolower($r->jenis_gaji), 'komisi'))
                                <span class="badge bg-success ms-1" style="font-size: 0.6rem;">Cair</span>
                            @else
                                <span class="badge bg-warning text-dark ms-1" style="font-size: 0.6rem;">Arsip</span>
                            @endif
                        </td>
                        <td>{{ \Carbon\Carbon::parse($r->periode_awal)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($r->periode_akhir)->format('d/m/Y') }}</td>
                        <td class="text-end fw-bold {{ $r->total_komisi > 0 ? 'text-success' : 'text-muted' }}" data-order="{{ $r->total_komisi }}">
                            @if($r->total_komisi > 0)
                                Rp {{ number_format($r->total_komisi, 0, ',', '.') }}
                            @else
                                Rp 0
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex flex-wrap justify-content-center gap-1">
                                <button type="button" class="btn btn-sm btn-outline-info py-1 px-2 btn-riwayat-rincian" data-id="{{ $r->id }}" data-nama="{{ $r->nama }}">
                                    <i class="bi bi-eye"></i> Rincian
                                </button>
                                <a href="{{ route('penggajian.resend-wa', $r->id) }}" target="_blank" class="btn btn-sm btn-success py-1 px-2" title="Kirim Ulang Laporan ke WA">
                                    <i class="bi bi-whatsapp"></i> WA
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Rincian Aktivitas -->
<div class="modal fade" id="modalRincian" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold" id="judulModalRincian">Aktivitas Servis</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info py-2" style="font-size: 0.8rem;" id="infoRincian"></div>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered" style="font-size: 0.8rem; min-width: 500px;">
                        <thead class="table-light">
                            <tr>
                                <th>Waktu Transaksi</th>
                                <th>No. Nota</th>
                                <th>Nama Item/Servis</th>
                                <th class="text-end">Estimasi Komisi (Rp)</th>
                            </tr>
                        </thead>
                        <tbody id="isiRincian"></tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="3" class="text-end py-2">TOTAL ESTIMASI KOMISI:</th>
                                <th class="text-end py-2 text-success fs-6" id="totalRincianModal">Rp 0</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Form Proses (Cairkan / Arsipkan) -->
<div class="modal fade" id="modalProses" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header rounded-top-4" id="headerModalProses">
                <h5 class="modal-title fw-bold" id="titleModalProses">Proses</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formProses" method="POST">
                @csrf
                <input type="hidden" name="kirim_wa" id="inputKirimWA" value="0">
                <div class="modal-body p-4">
                    <h6 class="fw-bold mb-1">Mekanik: <span class="text-primary" id="prosesNamaMekanik"></span></h6>
                    <p class="text-muted mb-3" style="font-size: 0.85rem;" id="prosesDescMekanik">Pilih rentang tanggal aktivitas yang ingin diproses.</p>

                    <div class="row g-2 mb-3">
                        <div class="col-12 col-sm-6">
                            <label class="form-label" style="font-size: 0.8rem;">Dari Tanggal</label>
                            <input type="date" name="tgl_awal" id="prosesTglAwal" class="form-control" required>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="form-label" style="font-size: 0.8rem;">Sampai Tanggal</label>
                            <input type="date" name="tgl_akhir" id="prosesTglAkhir" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light rounded-bottom-4 d-grid gap-2 d-sm-flex justify-content-sm-end">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" id="btnSubmitHanya">Proses</button>
                    <button type="button" class="btn btn-success" id="btnSubmitWA"><i class="bi bi-whatsapp"></i> Proses & WA</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Tabel mekanik: urut sesuai kiriman controller (nama A-Z), jadi tidak di-sort ulang.
        $('#tableGaji').DataTable({
            responsive: true,
            order: [],
            language: { search: "", searchPlaceholder: "Cari mekanik..." },
            paging: false,
            info: false
        });

        // [DIPERBAIKI] Riwayat: urutan default TERBARU -> TERLAMA.
        // Sebelumnya DataTables memakai urutan bawaan [[0, 'asc']] (kolom pertama ascending)
        // yang menimpa urutan "terbaru dulu" dari controller. Kolom 0 = Waktu Rekap, dan
        // nilai sortirnya diambil dari atribut data-order (timestamp) di tiap sel.
        $('#tableRiwayat').DataTable({
            responsive: true,
            order: [[0, 'desc']],
            language: { search: "", searchPlaceholder: "Cari riwayat..." },
            lengthMenu: [5, 10, 25]
        });

        @if(session('success')) Swal.fire({ icon: 'success', text: @json(session('success')), timer: 2000, showConfirmButton: false, customClass: { popup: 'rounded-4' } }); @endif
        @if(session('error')) Swal.fire({ icon: 'error', text: @json(session('error')), customClass: { popup: 'rounded-4' } }); @endif
        @if(session('wa_link')) window.open(@json(session('wa_link')), "_blank"); @endif

        // Delegasi event agar tombol tetap berfungsi walau DataTables difilter/dipindah halaman
        $(document).on('click', '.btn-rincian', function() {
            let id = $(this).data('id');
            let nama = $(this).data('nama');
            let gaji = $(this).data('gaji');

            $('#judulModalRincian').html('<i class="bi bi-tools me-2"></i>Aktivitas: ' + $('<div>').text(nama).html());
            $('#infoRincian').html('Menampilkan daftar servis yang <b>belum direkap / diarsipkan</b>.');

            $('#isiRincian').html('<tr><td colspan="4" class="text-center text-muted py-3">Memuat data...</td></tr>');
            $('#totalRincianModal').text('Rp 0');
            $('#modalRincian').modal('show');

            $.get("{{ url('penggajian/rincian') }}/" + id, function(data) { renderRincian(data); });
        });

        // Tombol Rincian Riwayat Sudah Direkap
        $(document).on('click', '.btn-riwayat-rincian', function() {
            let id = $(this).data('id');
            let nama = $(this).data('nama');

            $('#judulModalRincian').html('<i class="bi bi-clock-history me-2"></i>History Aktivitas: ' + $('<div>').text(nama).html());
            $('#infoRincian').html('Menampilkan daftar servis yang <b>sudah selesai direkap</b> pada riwayat ini.');
            $('#isiRincian').html('<tr><td colspan="4" class="text-center text-muted py-3">Memuat data...</td></tr>');
            $('#totalRincianModal').text('Rp 0');
            $('#modalRincian').modal('show');

            $.get("{{ url('penggajian/riwayat-rincian') }}/" + id, function(data) { renderRincian(data); });
        });

        function renderRincian(data) {
            let html = '';
            let total = 0;
            const formatRp = (angka) => new Intl.NumberFormat('id-ID').format(angka);

            if(data.length === 0) {
                html = '<tr><td colspan="4" class="text-center text-muted">Tidak ada data.</td></tr>';
            } else {
                data.forEach(item => {
                    let tgl = new Date(item.tgl_transaksi).toLocaleString('id-ID');
                    let komisiNum = parseFloat(item.nominal_komisi) || 0;
                    total += komisiNum;

                    html += `<tr>
                        <td>${tgl}</td>
                        <td><strong>${item.kode_transaksi}</strong></td>
                        <td class="text-wrap">${item.nama_item}</td>
                        <td class="text-end text-success fw-bold">Rp ${formatRp(komisiNum)}</td>
                    </tr>`;
                });
            }
            $('#isiRincian').html(html);
            $('#totalRincianModal').text('Rp ' + formatRp(total));
        }

        // Tombol Buka Form Dinamis (Cairkan / Arsipkan)
        $(document).on('click', '.btn-buka-proses', function() {
            let id = $(this).data('id');
            let nama = $(this).data('nama');
            let jenis = $(this).data('jenis'); // 'cairkan' atau 'arsipkan'

            $('#prosesNamaMekanik').text(nama);
            $('#formProses').attr('action', "{{ url('penggajian/cairkan') }}/" + id);

            if (jenis === 'arsipkan') {
                $('#titleModalProses').html('<i class="bi bi-archive-fill me-2"></i>Proses Arsip & Evaluasi');
                $('#headerModalProses').removeClass('bg-success text-white').addClass('bg-warning text-dark');
                $('#prosesDescMekanik').text('Pilih rentang tanggal untuk merekap evaluasi aktivitas mekanik bulanan ini ke Riwayat.');

                $('#btnSubmitHanya').text('Hanya Arsipkan').removeClass('btn-primary').addClass('btn-secondary');
                $('#btnSubmitWA').html('<i class="bi bi-whatsapp"></i> Arsipkan & WA').removeClass('btn-success').addClass('btn-warning text-dark fw-bold');
            } else {
                $('#titleModalProses').html('<i class="bi bi-cash-coin me-2"></i>Proses Pencairan');
                $('#headerModalProses').removeClass('bg-warning text-dark').addClass('bg-success text-white');
                $('#prosesDescMekanik').text('Pilih rentang tanggal aktivitas yang ingin dicairkan komisinya.');

                $('#btnSubmitHanya').text('Hanya Cairkan').removeClass('btn-secondary').addClass('btn-primary');
                $('#btnSubmitWA').html('<i class="bi bi-whatsapp"></i> Cairkan & WA').removeClass('btn-warning text-dark fw-bold').addClass('btn-success');
            }

            $.get("{{ url('penggajian/cek-periode') }}/" + id, function(data) {
                $('#prosesTglAwal').val(data.min);
                $('#prosesTglAkhir').val(data.max);
            });

            $('#modalProses').modal('show');
        });

        $('#btnSubmitHanya').click(function() { $('#inputKirimWA').val('0'); $('#formProses').submit(); });
        $('#btnSubmitWA').click(function() { $('#inputKirimWA').val('1'); $('#formProses').submit(); });
    });
</script>
@endpush
@endsection