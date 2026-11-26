@extends('layouts.app')
@section('title', 'Akun Saya')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-10 col-lg-8">
        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <!-- Padding disesuaikan: p-3 di HP, p-4 di PC -->
            <div class="card-body p-3 p-md-4">
                <h5 class="fw-bold mb-4 text-dark"><i class="bi bi-person-circle text-primary me-2"></i> Pengaturan Akun Anda</h5>
                
                <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    
                    <div class="row align-items-center mb-4 g-3 flex-column flex-sm-row">
                        <div class="col-auto text-center text-sm-start">
                            @if($user->foto_profil)
                                <img src="{{ asset('storage/' . $user->foto_profil) }}" alt="Foto" width="80" height="80" class="rounded-circle border shadow-sm" style="object-fit: cover;">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->nama) }}&background=4f46e5&color=fff" alt="Foto" width="80" height="80" class="rounded-circle shadow-sm">
                            @endif
                        </div>
                        <div class="col text-center text-sm-start">
                            <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Ganti Foto Profil</label>
                            <input type="file" name="foto_profil" class="form-control form-control-sm" accept="image/*">
                            <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Maksimal 2MB. (Format: JPG, PNG)</small>
                        </div>
                    </div>

                    <div class="row mb-3 g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Nama (Read-only)</label>
                            <input type="text" class="form-control bg-light" value="{{ $user->nama }}" disabled>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Username <span class="text-danger">*</span> <small>(Yang Akan Digunakan Untuk Login)</small></label>
                            <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username', $user->username) }}" required>
                            @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row mb-3 g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Nomor HP <span class="text-danger">*</span></label>
                            <input type="text" name="nomor_hp" class="form-control @error('nomor_hp') is-invalid @enderror" value="{{ old('nomor_hp', $user->nomor_hp) }}" required oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                            @error('nomor_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Alamat (Opsional)</label>
                            <textarea name="alamat" class="form-control" rows="1">{{ old('alamat', $user->alamat) }}</textarea>
                        </div>
                    </div>

                    <hr class="text-muted my-4 opacity-25">
                    <h6 class="fw-bold mb-2 text-warning"><i class="bi bi-shield-lock me-2"></i> Ganti Password (Opsional)</h6>
                    <small class="text-muted d-block mb-3" style="font-size: 0.8rem;">Kosongkan bagian ini jika Anda tidak ingin mengubah password login Anda.</small>

                    <div class="row g-3">
                        <!-- Password Lama -->
                        <div class="col-12 col-md-4">
                            <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Password Lama</label>
                            <div class="input-group">
                                <input type="password" name="password_lama" id="passLama" class="form-control" placeholder="****">
                                <button class="btn btn-outline-secondary border" type="button" onclick="togglePassword('passLama', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Password Baru -->
                        <div class="col-12 col-md-4">
                            <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Password Baru</label>
                            <div class="input-group">
                                <input type="password" name="password_baru" id="passBaru" class="form-control" placeholder="****">
                                <button class="btn btn-outline-secondary border" type="button" onclick="togglePassword('passBaru', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Konfirmasi Password Baru -->
                        <div class="col-12 col-md-4">
                            <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Konfirmasi Password Baru</label>
                            <div class="input-group">
                                <input type="password" name="password_baru_confirmation" id="passKonfirmasi" class="form-control" placeholder="****">
                                <button class="btn btn-outline-secondary border" type="button" onclick="togglePassword('passKonfirmasi', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Responsif: d-grid di HP, rata kanan di Laptop -->
                    <div class="d-grid d-md-flex justify-content-md-end mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 shadow-sm fw-bold">
                            <i class="bi bi-save me-1"></i> PERBARUI PROFIL
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // FUNGSI UNTUK MENGUBAH ICON MATA DAN TYPE PASSWORD
    function togglePassword(inputId, buttonElement) {
        const input = document.getElementById(inputId);
        const icon = buttonElement.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }

    $(document).ready(function() {
        @if(session('success')) Swal.fire({ icon: 'success', title: 'Berhasil!', text: '{{ session("success") }}', timer: 2000, showConfirmButton: false, customClass: { popup: 'rounded-4' } }); @endif
        @if(session('info')) Swal.fire({ icon: 'info', title: 'Info', text: '{{ session("info") }}', timer: 2000, showConfirmButton: false, customClass: { popup: 'rounded-4' } }); @endif
        @if(session('error')) Swal.fire({ icon: 'error', title: 'Gagal!', text: '{{ session("error") }}', customClass: { popup: 'rounded-4' } }); @endif
        @if($errors->any()) Swal.fire({ icon: 'error', title: 'Gagal!', text: @json($errors->first()), customClass: { popup: 'rounded-4' } }); @endif
    });
</script>
@endpush
@endsection