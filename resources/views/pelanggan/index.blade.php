@extends('layouts.app')
@section('title', 'Data Pelanggan')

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

<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
    <div>
        <h5 class="mb-0 fw-bold text-dark">Daftar Pelanggan</h5>
    </div>
    <!-- Dibungkus dengan d-grid agar melar di HP, tapi normal di Laptop -->
    <div class="d-grid d-sm-block">
        <a href="{{ route('pelanggan.create') }}" class="btn btn-sm btn-primary rounded-3 shadow-sm px-3 py-2">
            <i class="bi bi-plus-lg me-1"></i>Tambah Data
        </a>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-3">
        <!-- Wrapper table-responsive agar tabel tidak tumpah di layar HP -->
        <div class="table-responsive">
            <table id="tablePelanggan" class="table table-hover table-sm align-middle mb-0" style="font-size: 0.85rem; width:100%">
                <thead class="table-light text-muted">
                    <tr>
                        <th class="px-3 py-2 text-center" style="width: 40px; min-width: 40px;">No.</th>
                        <th class="py-2" style="min-width: 100px;">Kode</th>
                        <th class="py-2" style="min-width: 150px;">Nama Pelanggan</th>
                        <th class="py-2" style="min-width: 120px;">No. HP</th>
                        <th class="py-2" style="min-width: 200px;">Alamat</th>
                        <th class="px-3 py-2 text-center" style="min-width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pelanggan as $p)
                    <tr>
                        <td class="px-3 text-center">{{ $loop->iteration }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $p->kode_pelanggan }}</span></td>
                        <td class="fw-semibold text-dark">{{ $p->nama }}</td>
                        <td>{{ $p->nomor_hp }}</td>
                        <td class="text-truncate" style="max-width: 200px;">{{ $p->alamat }}</td>
                        <td class="px-3 text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('pelanggan.edit', $p->id) }}" class="btn btn-sm btn-warning text-dark rounded-3 py-1 px-2 shadow-sm" title="Edit">
                                    <i class="bi bi-pencil-square fs-6"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-danger text-white rounded-3 py-1 px-2 shadow-sm btn-delete" data-id="{{ $p->id }}" title="Hapus">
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
        $('#tablePelanggan').DataTable({
            responsive: true,
            lengthMenu: [10, 15, 20],
            language: {
                search: "",
                searchPlaceholder: "Cari data...",
                lengthMenu: "Tampil _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                paginate: { first: "«", last: "»", next: "›", previous: "‹" }
            }
        });

        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: @json(session('success')),
                showConfirmButton: false,
                timer: 2000,
                customClass: { popup: 'rounded-4' }
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: @json(session('error')),
                customClass: { popup: 'rounded-4' }
            });
        @endif

        // [DIPERBAIKI] Event delegation: dipasang di #tablePelanggan (selalu ada),
        // sehingga tombol hapus berfungsi di SEMUA halaman DataTables, juga untuk
        // tombol yang dipindah ke baris child saat mode responsive aktif di HP.
        var urlHapusTemplate = "{{ route('pelanggan.destroy', ':id') }}";

        $('#tablePelanggan').on('click', '.btn-delete', function() {
            let id = $(this).data('id');
            let url = urlHapusTemplate.replace(':id', id);

            Swal.fire({
                title: 'Hapus Data?',
                text: "Data akan dihapus dari daftar. Bisa dipulihkan dengan menambahkan ulang nomor HP yang sama.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-4' }
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#formDeleteGlobal').attr('action', url).submit();
                }
            });
        });
    });
</script>
@endpush
@endsection