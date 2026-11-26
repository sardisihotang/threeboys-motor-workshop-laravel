@extends('layouts.app')
@section('title', 'Edit Mekanik')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: calc(100vh - 120px);">
    <div class="card shadow-sm border-0 rounded-4 w-100" style="max-width: 600px;">
        <!-- Padding disesuaikan untuk HP -->
        <div class="card-body p-3 p-md-4">
            <div class="d-flex align-items-center gap-2 mb-4">
                <div class="bg-warning bg-opacity-10 p-2 rounded-3 text-warning">
                    <i class="bi bi-pencil-square fs-5"></i>
                </div>
                <h6 class="fw-bold mb-0">Edit Data Mekanik</h6>
            </div>
            
            <form action="{{ route('mekanik.update', $mekanik->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Nama Mekanik <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control form-control-sm rounded-3 py-2 @error('nama') is-invalid @enderror" value="{{ old('nama', $mekanik->nama) }}" required autofocus>
                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Nomor HP <span class="text-danger">*</span></label>
                        <input type="text" name="nomor_hp" class="form-control form-control-sm rounded-3 py-2 @error('nomor_hp') is-invalid @enderror" value="{{ old('nomor_hp', $mekanik->nomor_hp) }}" required oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                        @error('nomor_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="mb-3">
                        <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Jenis Gaji <span class="text-danger">*</span></label>
                        <select name="jenis_gaji" id="jenis_gaji" class="form-select form-select-sm rounded-3 py-2 @error('jenis_gaji') is-invalid @enderror" required>
                            <option value="persenan" {{ old('jenis_gaji', $mekanik->jenis_gaji) == 'persenan' ? 'selected' : '' }}>Persenan Komisi</option>
                            <option value="bulanan" {{ old('jenis_gaji', $mekanik->jenis_gaji) == 'bulanan' ? 'selected' : '' }}>Gaji Bulanan</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3" id="grup_gaji_bulanan" style="display: none;">
                    <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Nominal Gaji Bulanan (Rp) <span class="text-danger">*</span></label>
                    <input type="text" name="nominal_gaji_bulanan" id="nominal_gaji_bulanan" class="form-control form-control-sm rounded-3 py-2 rupiah-input @error('nominal_gaji_bulanan') is-invalid @enderror" value="{{ old('nominal_gaji_bulanan', $mekanik->nominal_gaji_bulanan ? number_format($mekanik->nominal_gaji_bulanan, 0, ',', '.') : '') }}">
                    @error('nominal_gaji_bulanan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Alamat (Opsional)</label>
                    <textarea name="alamat" class="form-control form-control-sm rounded-3" rows="2">{{ old('alamat', $mekanik->alamat) }}</textarea>
                </div>

                <!-- Grup Tombol Aksi (Tumpuk di HP, Berbaris di PC) -->
                <div class="d-grid gap-2 d-sm-flex justify-content-sm-end mt-4">
                    <a href="{{ route('mekanik.index') }}" class="btn btn-sm btn-danger px-3 py-2 rounded-3 shadow-sm text-center">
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
    $(document).ready(function() {
        function toggleGaji() {
            if ($('#jenis_gaji').val() === 'bulanan') {
                $('#grup_gaji_bulanan').slideDown();
                $('#nominal_gaji_bulanan').attr('required', true);
            } else {
                $('#grup_gaji_bulanan').slideUp();
                $('#nominal_gaji_bulanan').removeAttr('required').val('');
            }
        }
        $('#jenis_gaji').change(toggleGaji);
        toggleGaji();

        $(document).on('keyup', '.rupiah-input', function() {
            let val = $(this).val().replace(/[^0-9]/g, '');
            if (val) {
                $(this).val(new Intl.NumberFormat('id-ID').format(val));
            } else {
                $(this).val('');
            }
        });

        @if($errors->any())
            Swal.fire({ icon: 'error', title: 'Update Gagal!', text: 'Periksa kembali data form.', confirmButtonColor: '#4f46e5', customClass: { popup: 'rounded-4' } });
        @endif
    });
</script>
@endpush
@endsection