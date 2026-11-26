@extends('layouts.app')
@section('title', 'Data Mekanik')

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

<div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
    <div>
        <h5 class="mb-0 fw-bold text-dark">Daftar Mekanik</h5>
        <small class="text-muted">Manajemen data teknisi/mekanik bengkel</small>
    </div>
    <!-- Dibungkus dengan d-grid untuk HP dan d-sm-flex untuk Laptop -->
    <div class="d-grid d-sm-flex justify-content-sm-end w-100 w-sm-auto">
        <a href="{{ route('mekanik.create') }}" class="btn btn-sm btn-primary rounded-3 shadow-sm px-3 py-2">
            <i class="bi bi-plus-lg me-1"></i>Tambah Data
        </a>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-3">
        <!-- Wrapper table-responsive agar tabel bisa digeser ke kanan di layar HP -->
        <div class="table-responsive">
            <table id="tableMekanik" class="table table-hover table-sm align-middle mb-0" style="font-size: 0.85rem; width:100%">
                <thead class="table-light text-muted">
                    <tr>
                        <th class="px-3 py-2 text-center" style="width: 40px; min-width: 40px;">No.</th>
                        <th class="py-2" style="min-width: 150px;">Nama Mekanik</th>
                        <th class="py-2" style="min-width: 120px;">No. HP</th>
                        <th class="py-2" style="min-width: 150px;">Jenis Gaji</th>
                        <th class="py-2 text-center" style="min-width: 100px;">Status</th>
                        <th class="py-2 text-center" style="min-width: 170px;">Ubah Status</th>
                        <th class="px-3 py-2 text-center" style="min-width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($mekanik as $m)
                    <tr>
                        <td class="px-3 text-center">{{ $loop->iteration }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $m->nama }}</div>
                            <small class="text-muted">{{ $m->kode_mekanik }}</small>
                        </td>
                        <td>{{ $m->nomor_hp }}</td>
                        <td>
                            @if($m->jenis_gaji == 'bulanan')
                                Bulanan <br> <small class="fw-bold text-success">Rp {{ number_format($m->nominal_gaji_bulanan, 0, ',', '.') }}</small>
                            @else
                                <span class="badge bg-info text-dark">Persenan Komisi</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($m->status == 'bekerja')
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Bekerja</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">Libur</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-3">
                                <div class="form-check mb-0">
                                    <input class="form-check-input status-radio" type="radio" name="status_{{ $m->id }}" id="bekerja_{{ $m->id }}" value="bekerja" data-id="{{ $m->id }}" {{ $m->status == 'bekerja' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="bekerja_{{ $m->id }}">Bekerja</label>
                                </div>
                                <div class="form-check mb-0">
                                    <input class="form-check-input status-radio" type="radio" name="status_{{ $m->id }}" id="libur_{{ $m->id }}" value="libur" data-id="{{ $m->id }}" {{ $m->status == 'libur' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="libur_{{ $m->id }}">Libur</label>
                                </div>
                            </div>
                        </td>
                        <td class="px-3 text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('mekanik.edit', $m->id) }}" class="btn btn-sm btn-warning text-dark rounded-3 py-1 px-2 shadow-sm" title="Edit">
                                    <i class="bi bi-pencil-square fs-6"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-danger text-white rounded-3 py-1 px-2 shadow-sm btn-delete" data-id="{{ $m->id }}" title="Hapus">
                                    <i class="bi bi-trash3 fs-6"></i>
                                </button>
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

{{-- [DIPERBAIKI] Satu form hapus global, berada di luar tabel sehingga tidak ikut
     hilang dari DOM saat DataTables berpindah halaman / pencarian. --}}
<form id="formDeleteGlobal" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>

@push('scripts')
<script>
    $(document).ready(function() {
        var tabel = $('#tableMekanik').DataTable({
            responsive: true,
            columnDefs: [{ orderable: false, searchable: false, targets: 5 }],
            lengthMenu: [10, 15, 20],
            language: { search: "", searchPlaceholder: "Cari data...", lengthMenu: "Tampil _MENU_ data", info: "Menampilkan _START_ - _END_ dari _TOTAL_ data", paginate: { first: "«", last: "»", next: "›", previous: "‹" } }
        });

        @if(session('success'))
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: @json(session('success')), showConfirmButton: false, timer: 2000, customClass: { popup: 'rounded-4' } });
        @endif

        @if(session('error'))
            Swal.fire({ icon: 'error', title: 'Gagal!', text: @json(session('error')), customClass: { popup: 'rounded-4' } });
        @endif

                // Ubah status langsung dari tabel (radio button)
        var urlStatusTemplate = "{{ route('mekanik.status', ':id') }}";

        $('#tableMekanik').on('change', '.status-radio', function() {
            var radio = $(this);
            var id = radio.data('id');
            var status = radio.val();
            var tr = radio.closest('tr');
            if (tr.hasClass('child')) { tr = tr.prev(); }

            $.ajax({
                url: urlStatusTemplate.replace(':id', id),
                type: 'POST',
                data: { _token: '{{ csrf_token() }}', _method: 'PATCH', status: status }
            }).done(function() {
                var badge = (status === 'bekerja')
                    ? '<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Bekerja</span>'
                    : '<span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">Libur</span>';
                tabel.cell(tabel.row(tr).index(), 4).data(badge);

                Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Status diperbarui', showConfirmButton: false, timer: 1200 });
            }).fail(function() {
                // Kembalikan pilihan radio jika gagal
                var sebelumnya = (status === 'bekerja') ? 'libur' : 'bekerja';
                $('input[name="status_' + id + '"][value="' + sebelumnya + '"]').prop('checked', true);
                Swal.fire({ icon: 'error', title: 'Gagal!', text: 'Status tidak dapat diubah.', customClass: { popup: 'rounded-4' } });
            });
        });

        var urlHapusTemplate = "{{ route('mekanik.destroy', ':id') }}";

        $('#tableMekanik').on('click', '.btn-delete', function() {
            let id = $(this).data('id');
            let url = urlHapusTemplate.replace(':id', id);

            Swal.fire({
                title: 'Hapus Data?', text: "Data akan dihapus dari daftar. Bisa dipulihkan dengan menambahkan ulang nomor HP yang sama.", 
                icon: 'warning', showCancelButton: true, confirmButtonColor: '#dc3545', cancelButtonColor: '#6c757d', confirmButtonText: 'Ya, Hapus!', 
                cancelButtonText: 'Batal', customClass: { popup: 'rounded-4' }
            }).then((result) => {
                if (result.isConfirmed) { $('#formDeleteGlobal').attr('action', url).submit(); }
            });
        });
    });
</script>
@endpush
@endsection