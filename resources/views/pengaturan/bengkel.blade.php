@extends('layouts.app')
@section('title', 'Profil Bengkel')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-10 col-lg-8">
        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div class="card-body p-3 p-md-4">
                <h5 class="fw-bold mb-4 text-dark"><i class="bi bi-shop text-primary me-2"></i> Pengaturan Informasi Bengkel</h5>
                
                <form action="{{ route('pengaturan.bengkel.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    
                    <div class="row mb-3">
                        <div class="col-12">
                            <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Nama Bengkel <span class="text-danger">*</span></label>
                            <input type="text" name="nama_bengkel" class="form-control fw-bold" value="{{ $pengaturan->nama_bengkel ?? '' }}" required>
                        </div>
                    </div>

                    <div class="row mb-3 g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Nomor Telepon/HP <span class="text-danger">*</span></label>
                            <input type="text" name="nomor_hp" class="form-control" value="{{ $pengaturan->nomor_hp ?? '' }}" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Alamat Lengkap <span class="text-danger">*</span></label>
                            <textarea name="alamat" class="form-control" rows="2" required>{{ $pengaturan->alamat ?? '' }}</textarea>
                        </div>
                    </div>

                    <hr class="text-muted my-4 opacity-25">
                    <h6 class="fw-bold mb-3 text-dark"><i class="bi bi-image text-info me-2"></i> Identitas Visual</h6>

                    <div class="row g-3">
                        <!-- KOLOM LOGO -->
                        <div class="col-12 col-md-6">
                            <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Logo Bengkel (Struk & Laporan)</label>
                            <input type="file" name="logo" class="form-control" accept="image/*">
                            <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Format: PNG, JPG (Max 2MB)</small>
                            
                            @if(isset($pengaturan->logo) && $pengaturan->logo)
                                <div class="mt-2 d-flex align-items-center gap-2">
                                    <div class="p-2 bg-light rounded d-inline-block border">
                                        <img src="{{ asset($pengaturan->logo) }}" height="50" class="rounded" alt="Logo">
                                    </div>
                                    <!-- Tombol Hapus Logo -->
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-gambar" data-tipe="logo" data-form="formHapusLogo" title="Hapus Logo">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </div>
                            @endif
                        </div>

                        <!-- KOLOM FAVICON -->
                        <div class="col-12 col-md-6">
                            <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Favicon (Ikon Website)</label>
                            <input type="file" name="favicon" class="form-control" accept="image/png, image/x-icon">
                            <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Rekomendasi rasio kotak 1:1 (PNG/ICO)</small>
                            
                            @if(isset($pengaturan->favicon) && $pengaturan->favicon)
                                <div class="mt-2 d-flex align-items-center gap-2">
                                    <div class="p-2 bg-light rounded d-inline-block border">
                                        <img src="{{ asset($pengaturan->favicon) }}" height="35" class="rounded" alt="Favicon">
                                    </div>
                                    <!-- Tombol Hapus Favicon -->
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-gambar" data-tipe="favicon" data-form="formHapusFavicon" title="Hapus Favicon">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="d-grid d-md-flex justify-content-md-end mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-primary px-4 py-2 py-md-2 rounded-3 shadow-sm fw-bold">
                            <i class="bi bi-save me-1"></i> SIMPAN PENGATURAN
                        </button>
                    </div>
                </form>

                <!-- Form Hapus Gambar Tersembunyi -->
                <form id="formHapusLogo" action="{{ route('pengaturan.bengkel.hapus-gambar', 'logo') }}" method="POST" class="d-none">@csrf</form>
                <form id="formHapusFavicon" action="{{ route('pengaturan.bengkel.hapus-gambar', 'favicon') }}" method="POST" class="d-none">@csrf</form>

            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        @if(session('success')) Swal.fire({ icon: 'success', title: 'Berhasil!', text: '{{ session("success") }}', timer: 2000, showConfirmButton: false, customClass: { popup: 'rounded-4' } }); @endif
        @if($errors->any()) Swal.fire({ icon: 'error', title: 'Gagal Menyimpan!', text: 'Periksa kembali inputan Anda dan pastikan ukuran foto tidak kebesaran.', customClass: { popup: 'rounded-4' } }); @endif

        // Konfirmasi Hapus Gambar menggunakan SweetAlert
        $('.btn-hapus-gambar').click(function() {
            let formId = $(this).data('form');
            let tipe = $(this).data('tipe');
            
            Swal.fire({
                title: 'Hapus ' + tipe + '?',
                text: "Gambar akan dihapus permanen dan diganti dengan inisial nama bengkel.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-4' }
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#' + formId).submit();
                }
            });
        });
    });
</script>
@endpush
@endsection