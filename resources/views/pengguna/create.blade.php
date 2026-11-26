@extends('layouts.app')
@section('title', 'Tambah Pengguna')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: calc(100vh - 120px);">
    <div class="card shadow-sm border-0 rounded-4 w-100" style="max-width: 650px;">
        <!-- Padding diringkas di HP, luas di Laptop -->
        <div class="card-body p-3 p-md-4">
            <div class="d-flex align-items-center gap-2 mb-4">
                <div class="bg-primary bg-opacity-10 p-2 rounded-3 text-primary">
                    <i class="bi bi-person-badge fs-5"></i>
                </div>
                <h6 class="fw-bold mb-0">Form Tambah Pengguna</h6>
            </div>
            
            <form action="{{ route('pengguna.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control form-control-sm rounded-3 py-2 @error('nama') is-invalid @enderror" value="{{ old('nama') }}" required autofocus>
                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Nomor HP <span class="text-danger">*</span></label>
                        <input type="text" name="nomor_hp" class="form-control form-control-sm rounded-3 py-2 @error('nomor_hp') is-invalid @enderror" value="{{ old('nomor_hp') }}" required oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                        @error('nomor_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Username <span class="text-danger">*</span></label>
                        <input type="text" name="username" class="form-control form-control-sm rounded-3 py-2 @error('username') is-invalid @enderror" value="{{ old('username') }}" required>
                        @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <!-- Form Password Baru dengan Ikon Mata -->
                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Password Login <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" name="password" id="inputPassword" class="form-control form-control-sm rounded-start-3 py-2 border-end-0 @error('password') is-invalid @enderror" required>
                            <button class="btn btn-outline-secondary border-start-0 rounded-end-3 bg-white border" type="button" onclick="togglePassword('inputPassword', this)" style="border-color: #dee2e6;">
                                <i class="bi bi-eye"></i>
                            </button>
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Role Akses <span class="text-danger">*</span></label>
                        <select name="role" class="form-select form-select-sm rounded-3 py-2 @error('role') is-invalid @enderror" required>
                            <option value="">-- Pilih Hak Akses --</option>
                            <option value="kasir" {{ old('role') == 'kasir' ? 'selected' : '' }}>Kasir (Akses Terbatas)</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrator (Akses Penuh)</option>
                        </select>
                        @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Foto Profil (Opsional)</label>
                        <input type="file" name="foto_profil" class="form-control form-control-sm rounded-3 py-2 @error('foto_profil') is-invalid @enderror" accept="image/*">
                        <small class="text-muted" style="font-size: 0.7rem;">Format: JPG, JPEG, PNG. Maks. 2MB.</small>
                        @error('foto_profil') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Alamat (Opsional)</label>
                    <textarea name="alamat" class="form-control form-control-sm rounded-3" rows="2">{{ old('alamat') }}</textarea>
                </div>

                <!-- Tombol Responsif: Tumpuk di HP, Menyamping Kanan di Laptop -->
                <div class="d-grid gap-2 d-sm-flex justify-content-sm-end mt-4">
                    <a href="{{ route('pengguna.index') }}" class="btn btn-sm btn-danger px-3 py-2 rounded-3 shadow-sm text-center"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                    <button type="reset" class="btn btn-sm btn-warning px-3 py-2 rounded-3 shadow-sm"><i class="bi bi-arrow-clockwise me-1"></i>Reset</button>
                    <button type="submit" class="btn btn-sm btn-primary px-4 py-2 rounded-3 shadow-sm"><i class="bi bi-save me-1"></i>Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Fungsi untuk Toggle Ikon Mata
    function togglePassword(inputId, buttonElement) {
        const input = document.getElementById(inputId);
        const icon = buttonElement.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }

    $(document).ready(function() {
        @if($errors->any())
            Swal.fire({ icon: 'error', title: 'Gagal!', text: 'Periksa kembali form isian.', confirmButtonColor: '#4f46e5', customClass: { popup: 'rounded-4' } });
        @endif

                @if(session('pengguna_terhapus'))
            @php $pt = session('pengguna_terhapus'); @endphp
            Swal.fire({
                icon: 'question',
                title: @json($pt['cocok'] . ' Pernah Terdaftar'),
                html: @json($pt['cocok']) + ' ini pernah dipakai oleh akun <b>' + @json(e($pt['nama'])) + '</b> (' + @json(e($pt['kode'])) + '), dihapus pada ' + @json($pt['tanggal']) + '.<br>Pulihkan akun lama?<br><small class="text-muted">Password akan direset ke <b>passwordbaru123</b> dan role menjadi <b>Kasir</b>.</small>',
                showCancelButton: true,
                confirmButtonText: 'Ya, Pulihkan',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#6c757d',
                customClass: { popup: 'rounded-4' }
            }).then((result) => {
                if (result.isConfirmed) {
                    $('<form method="POST" action="{{ route('pengguna.restore', $pt['id']) }}" class="d-none">' +
                        '<input type="hidden" name="_token" value="{{ csrf_token() }}">' +
                      '</form>').appendTo('body').submit();
                }
            });
        @endif
    });
</script>
@endpush
@endsection