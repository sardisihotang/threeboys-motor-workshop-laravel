@extends('layouts.app')
@section('title', 'Data Pengguna')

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

<div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-3">
    <div>
        <h5 class="mb-0 fw-bold text-dark">Data Pengguna Sistem</h5>
        <small class="text-muted">Manajemen hak akses Admin dan Kasir</small>
    </div>
    <!-- Dibungkus d-grid agar tombol otomatis melar penuh di HP, tapi normal di PC -->
    <div class="d-grid d-sm-flex justify-content-sm-end w-100 w-sm-auto">
        <a href="{{ route('pengguna.create') }}" class="btn btn-sm btn-primary rounded-3 shadow-sm px-3 py-2">
            <i class="bi bi-plus-lg me-1"></i>Tambah Pengguna
        </a>
    </div>
</div>

<!-- Catatan Khusus untuk Admin -->
<div class="alert alert-primary bg-primary-subtle border-primary border-start border-4 rounded-3 p-3 mb-4 shadow-sm d-flex flex-column flex-md-row align-items-md-center gap-3" style="font-size: 0.85rem;">
    <i class="bi bi-info-circle-fill fs-3 text-primary d-none d-md-block"></i>
    <div>
        <strong class="text-dark"><i class="bi bi-info-circle-fill text-primary d-md-none me-1"></i>Informasi Reset Akun:</strong> Jika Anda mereset akun, sistem akan mengembalikan hak akses menjadi <b>Kasir</b>.<br>
        Format Bawaan <i class="bi bi-arrow-right"></i> Username: <span class="badge bg-white text-dark border px-2 py-1 mt-1 mt-md-0">usernamebaru_[KodeUser]</span> | Password: <span class="badge bg-white text-dark border px-2 py-1 mt-1 mt-md-0">passwordbaru123</span>
        <div class="mt-2 text-secondary">
            <i class="bi bi-lightbulb-fill text-warning"></i>
            <b>Contoh:</b> Jika Anda mereset akun dengan kode <b>USR-0002</b>, maka username barunya otomatis menjadi <b>usernamebaru_USR-0002</b>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-3">
        <!-- table-responsive agar tabel bisa digeser menyamping di layar kecil -->
        <div class="table-responsive">
            <table id="tablePengguna" class="table table-hover table-sm align-middle mb-0" style="font-size: 0.85rem; width:100%">
                <thead class="table-light text-muted">
                    <tr>
                        <th class="px-3 py-2 text-center" style="min-width: 40px;">No.</th>
                        <th class="py-2 text-center" style="min-width: 50px;">Foto</th>
                        <th class="py-2" style="min-width: 90px;">Kode</th>
                        <th class="py-2" style="min-width: 150px;">Pengguna</th>
                        <th class="py-2" style="min-width: 120px;">No. HP</th>
                        <th class="py-2 text-center" style="min-width: 80px;">Role</th>
                        <th class="py-2 text-center" style="min-width: 170px;">Status</th>
                        <th class="px-3 py-2 text-center" style="min-width: 130px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pengguna as $u)
                    <tr>
                        <td class="px-3 text-center">{{ $loop->iteration }}</td>
                        <td class="text-center">
                            @if($u->foto_profil)
                                <img src="{{ asset('storage/' . $u->foto_profil) }}" alt="Foto" width="35" height="35" class="rounded-circle" style="object-fit: cover; border: 1px solid #dee2e6;">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($u->nama) }}&background=4f46e5&color=fff" alt="User" width="35" height="35" class="rounded-circle">
                            @endif
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $u->kode_user }}</span></td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $u->nama }}</div>
                            <small class="text-muted">@ {{ $u->username }}</small>
                        </td>
                        <td>{{ $u->nomor_hp ?? '-' }}</td>
                        <td class="text-center">
                            @if($u->role == 'admin')
                                <span class="badge bg-primary rounded-pill px-3">Admin</span>
                            @else
                                <span class="badge bg-info text-dark rounded-pill px-3">Kasir</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-3">
                                <div class="form-check mb-0">
                                    <input class="form-check-input status-radio" type="radio" name="status_{{ $u->id }}" id="aktif_{{ $u->id }}" value="aktif" data-id="{{ $u->id }}" {{ $u->status == 'aktif' ? 'checked' : '' }} {{ Auth::id() == $u->id ? 'disabled' : '' }}>
                                    <label class="form-check-label" for="aktif_{{ $u->id }}">Aktif</label>
                                </div>
                                <div class="form-check mb-0">
                                    <input class="form-check-input status-radio" type="radio" name="status_{{ $u->id }}" id="nonaktif_{{ $u->id }}" value="nonaktif" data-id="{{ $u->id }}" {{ $u->status == 'nonaktif' ? 'checked' : '' }} {{ Auth::id() == $u->id ? 'disabled' : '' }}>
                                    <label class="form-check-label" for="nonaktif_{{ $u->id }}">Nonaktif</label>
                                </div>
                            </div>
                        </td>
                        <td class="px-3 text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <!-- 1. Tombol Reset -->
                                @if(Auth::id() != $u->id)
                                    <button type="button" class="btn btn-sm btn-info text-white rounded-3 py-1 px-2 shadow-sm btn-reset"
                                            data-id="{{ $u->id }}" data-bs-toggle="tooltip" title="Reset Username & Password">
                                        <i class="bi bi-arrow-counterclockwise fs-6"></i>
                                    </button>
                                @else
                                    <button type="button" class="btn btn-sm btn-secondary text-white rounded-3 py-1 px-2 shadow-sm opacity-50" disabled data-bs-toggle="tooltip" title="Tidak bisa mereset akun sendiri">
                                        <i class="bi bi-arrow-counterclockwise fs-6"></i>
                                    </button>
                                @endif

                                <!-- 2. Tombol Edit (Selalu Aktif) -->
                                <a href="{{ route('pengguna.edit', $u->id) }}" class="btn btn-sm btn-warning text-dark rounded-3 py-1 px-2 shadow-sm" title="Edit Data">
                                    <i class="bi bi-pencil-square fs-6"></i>
                                </a>

                                <!-- 3. Tombol Hapus -->
                                @if(Auth::id() != $u->id)
                                    <button type="button" class="btn btn-sm btn-danger text-white rounded-3 py-1 px-2 shadow-sm btn-delete" data-id="{{ $u->id }}" title="Hapus Akun">
                                        <i class="bi bi-trash3 fs-6"></i>
                                    </button>
                                @else
                                    <button type="button" class="btn btn-sm btn-secondary text-white rounded-3 py-1 px-2 shadow-sm opacity-50" disabled data-bs-toggle="tooltip" title="Tidak bisa menghapus akun sendiri">
                                        <i class="bi bi-trash3 fs-6"></i>
                                    </button>
                                @endif
                            </div>
                            {{-- [DIPERBAIKI] Form reset & hapus per baris DIHAPUS dari sini.
                                 Diganti form global (#formResetGlobal & #formDeleteGlobal) di bawah tabel. --}}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- [DIPERBAIKI] Form global, berada di luar tabel sehingga tidak ikut hilang dari DOM
     saat DataTables berpindah halaman / pencarian. --}}
<form id="formResetGlobal" method="POST" class="d-none">
    @csrf
</form>
<form id="formDeleteGlobal" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>

@push('scripts')
<script>
    $(document).ready(function() {
        // [DIPERBAIKI] Tooltip dengan delegasi (selector), jadi tooltip juga aktif
        // pada baris di halaman 2 dst yang baru masuk ke DOM saat berpindah halaman.
        new bootstrap.Tooltip(document.body, { selector: '[data-bs-toggle="tooltip"]' });

        var tabel = $('#tablePengguna').DataTable({
            responsive: false, // Dimatikan agar native table-responsive berfungsi di HP
            columnDefs: [{ orderable: false, searchable: false, targets: 6 }],
            lengthMenu: [10, 15, 20],
            language: { search: "", searchPlaceholder: "Cari pengguna...", lengthMenu: "Tampil _MENU_ data", info: "Menampilkan _START_ - _END_ dari _TOTAL_ data", paginate: { first: "«", last: "»", next: "›", previous: "‹" } }
        });

        @if(session('success')) Swal.fire({ icon: 'success', title: 'Berhasil!', text: @json(session('success')), showConfirmButton: true, confirmButtonColor: '#4f46e5', customClass: { popup: 'rounded-4' } }); @endif
        @if(session('error')) Swal.fire({ icon: 'error', title: 'Ditolak!', text: @json(session('error')), confirmButtonColor: '#4f46e5', customClass: { popup: 'rounded-4' } }); @endif

        // Ubah status langsung dari tabel (radio button)
        var urlStatusTemplate = "{{ route('pengguna.status', ':id') }}";

        $('#tablePengguna').on('change', '.status-radio', function() {
            var radio = $(this);
            var id = radio.data('id');
            var status = radio.val();

            $.ajax({
                url: urlStatusTemplate.replace(':id', id),
                type: 'POST',
                data: { _token: '{{ csrf_token() }}', _method: 'PATCH', status: status }
            }).done(function() {
                Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Status diperbarui', showConfirmButton: false, timer: 1200 });
            }).fail(function() {
                var sebelumnya = (status === 'aktif') ? 'nonaktif' : 'aktif';
                $('input[name="status_' + id + '"][value="' + sebelumnya + '"]').prop('checked', true);
                Swal.fire({ icon: 'error', title: 'Gagal!', text: 'Status tidak dapat diubah.', confirmButtonColor: '#4f46e5', customClass: { popup: 'rounded-4' } });
            });
        });

        var urlResetTemplate  = "{{ route('pengguna.reset', ':id') }}";
        var urlHapusTemplate  = "{{ route('pengguna.destroy', ':id') }}";

        // [DIPERBAIKI] Event delegation: dipasang di #tablePengguna (selalu ada),
        // sehingga tombol Reset & Hapus berfungsi di SEMUA halaman DataTables.
        $('#tablePengguna').on('click', '.btn-reset', function() {
            let id = $(this).data('id');
            let url = urlResetTemplate.replace(':id', id);

            Swal.fire({
                title: 'Reset Akun Ini?', text: "Username dan Password akan diubah ke default!", icon: 'info',
                showCancelButton: true, confirmButtonColor: '#0dcaf0', cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Reset!', cancelButtonText: 'Batal', customClass: { popup: 'rounded-4' }
            }).then((result) => {
                if (result.isConfirmed) { $('#formResetGlobal').attr('action', url).submit(); }
            });
        });

        $('#tablePengguna').on('click', '.btn-delete', function() {
            let id = $(this).data('id');
            let url = urlHapusTemplate.replace(':id', id);

            Swal.fire({
                title: 'Hapus Data?', text: "Akun akan dihapus. Bisa dipulihkan dengan menambahkan ulang nomor HP atau username yang sama.", icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#dc3545', cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!', cancelButtonText: 'Batal', customClass: { popup: 'rounded-4' }
            }).then((result) => {
                if (result.isConfirmed) { $('#formDeleteGlobal').attr('action', url).submit(); }
            });
        });
    });
</script>
@endpush
@endsection