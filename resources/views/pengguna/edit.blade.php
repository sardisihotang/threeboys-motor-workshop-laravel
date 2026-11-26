@extends('layouts.app')
@section('title', 'Edit Pengguna')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: calc(100vh - 120px);">
    <div class="card shadow-sm border-0 rounded-4 w-100" style="max-width: 650px;">
        <!-- Padding diringkas di HP, luas di Laptop -->
        <div class="card-body p-3 p-md-4">
            <div class="d-flex align-items-center gap-2 mb-4">
                <div class="bg-warning bg-opacity-10 p-2 rounded-3 text-warning">
                    <i class="bi bi-pencil-square fs-5"></i>
                </div>
                <h6 class="fw-bold mb-0">Edit Data Pengguna</h6>
            </div>
            
            <form action="{{ route('pengguna.update', $pengguna->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="row">
                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control form-control-sm rounded-3 py-2 @error('nama') is-invalid @enderror" value="{{ old('nama', $pengguna->nama) }}" required autofocus>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Nomor HP <span class="text-danger">*</span></label>
                        <input type="text" name="nomor_hp" class="form-control form-control-sm rounded-3 py-2 @error('nomor_hp') is-invalid @enderror" value="{{ old('nomor_hp', $pengguna->nomor_hp) }}" required oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Role Akses <span class="text-danger">*</span></label>
                    <select name="role" class="form-select form-select-sm rounded-3 py-2" required {{ Auth::id() == $pengguna->id ? 'disabled' : '' }}>
                        <option value="kasir" {{ old('role', $pengguna->role) == 'kasir' ? 'selected' : '' }}>Kasir</option>
                        <option value="admin" {{ old('role', $pengguna->role) == 'admin' ? 'selected' : '' }}>Administrator</option>
                    </select>
                    @if(Auth::id() == $pengguna->id)
                        <input type="hidden" name="role" value="admin">
                        <small class="text-primary" style="font-size: 0.7rem;">* Anda tidak bisa mengubah role Anda sendiri.</small>
                    @endif
                </div>

                <div class="mb-4">
                    <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Alamat (Opsional)</label>
                    <textarea name="alamat" class="form-control form-control-sm rounded-3" rows="2">{{ old('alamat', $pengguna->alamat) }}</textarea>
                </div>

                <!-- Tombol Responsif -->
                <div class="d-grid gap-2 d-sm-flex justify-content-sm-end mt-4">
                    <a href="{{ route('pengguna.index') }}" class="btn btn-sm btn-danger px-3 py-2 rounded-3 shadow-sm text-center"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                    <button type="reset" class="btn btn-sm btn-warning px-3 py-2 rounded-3 shadow-sm"><i class="bi bi-arrow-clockwise me-1"></i>Reset</button>
                    <button type="submit" class="btn btn-sm btn-primary px-4 py-2 rounded-3 shadow-sm"><i class="bi bi-check2-circle me-1"></i>Perbarui Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        @if($errors->any())
            Swal.fire({ icon: 'error', title: 'Update Gagal!', text: 'Periksa kembali data form.', confirmButtonColor: '#4f46e5', customClass: { popup: 'rounded-4' } });
        @endif
    });
</script>
@endpush
@endsection