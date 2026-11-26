@extends('layouts.app')
@section('title', 'Edit Supplier')

@section('content')
<!-- Container untuk menengahkan form di layar -->
<div class="d-flex justify-content-center align-items-center" style="min-height: calc(100vh - 120px);">
    <div class="card shadow-sm border-0 rounded-4 w-100" style="max-width: 600px;">
        <!-- Padding diringkas untuk HP, luas di Laptop (p-3 p-md-4) -->
        <div class="card-body p-3 p-md-4">
            <div class="d-flex align-items-center gap-2 mb-4">
                <div class="bg-warning bg-opacity-10 p-2 rounded-3 text-warning">
                    <i class="bi bi-pencil-square fs-5"></i>
                </div>
                <h6 class="fw-bold mb-0">Edit Data Supplier</h6>
            </div>
            
            <form action="{{ route('supplier.update', $supplier->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Nama Agen / Supplier <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control form-control-sm rounded-3 py-2 @error('nama') is-invalid @enderror" value="{{ old('nama', $supplier->nama) }}" required autofocus>
                    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Nomor Telepon <span class="text-danger">*</span></label>
                    <input type="text" name="nomor_hp" class="form-control form-control-sm rounded-3 py-2 @error('nomor_hp') is-invalid @enderror" value="{{ old('nomor_hp', $supplier->nomor_hp) }}" required oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                    @error('nomor_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Alamat Lengkap <span class="text-danger">*</span></label>
                    <textarea name="alamat" class="form-control form-control-sm rounded-3" rows="3" required>{{ old('alamat', $supplier->alamat) }}</textarea>
                </div>

                <!-- Grup Tombol Aksi (Tumpuk di HP, Berbaris ke kanan di Laptop) -->
                <div class="d-grid gap-2 d-sm-flex justify-content-sm-end mt-4">
                    <a href="{{ route('supplier.index') }}" class="btn btn-sm btn-danger px-3 py-2 rounded-3 shadow-sm text-center">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                    <button type="reset" class="btn btn-sm btn-warning px-3 py-2 rounded-3 shadow-sm">
                        <i class="bi bi-arrow-clockwise me-1"></i>Reset
                    </button>
                    <button type="submit" class="btn btn-sm btn-primary px-4 py-2 rounded-3 shadow-sm">
                        <i class="bi bi-check2-circle me-1"></i>Perbarui Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    @if($errors->any())
        Swal.fire({
            icon: 'error', title: 'Update Gagal!', text: 'Periksa kembali data yang Anda masukkan.',
            showConfirmButton: true, confirmButtonColor: '#4f46e5', customClass: { popup: 'rounded-4' }
        });
    @endif
</script>
@endpush
@endsection