@extends('layouts.app')
@section('title', 'Tambah Mekanik')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: calc(100vh - 120px);">
    <div class="card shadow-sm border-0 rounded-4 w-100" style="max-width: 600px;">
        <!-- Padding disesuaikan untuk HP -->
        <div class="card-body p-3 p-md-4">
            <div class="d-flex align-items-center gap-2 mb-4">
                <div class="bg-primary bg-opacity-10 p-2 rounded-3 text-primary">
                    <i class="bi bi-person-gear fs-5"></i>
                </div>
                <h6 class="fw-bold mb-0">Form Tambah Mekanik</h6>
            </div>
            
            <form action="{{ route('mekanik.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Nama Mekanik <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control form-control-sm rounded-3 py-2 @error('nama') is-invalid @enderror" value="{{ old('nama') }}" placeholder="Contoh: Budi Santoso" required autofocus>
                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Nomor HP <span class="text-danger">*</span></label>
                        <input type="text" name="nomor_hp" class="form-control form-control-sm rounded-3 py-2 @error('nomor_hp') is-invalid @enderror" value="{{ old('nomor_hp') }}" placeholder="08..." required oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                        @error('nomor_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Jenis Gaji <span class="text-danger">*</span></label>
                    <select name="jenis_gaji" id="jenis_gaji" class="form-select form-select-sm rounded-3 py-2 @error('jenis_gaji') is-invalid @enderror" required>
                        <option value="">-- Pilih Jenis Gaji --</option>
                        <option value="persenan" {{ old('jenis_gaji') == 'persenan' ? 'selected' : '' }}>Persenan Komisi</option>
                        <option value="bulanan" {{ old('jenis_gaji') == 'bulanan' ? 'selected' : '' }}>Gaji Bulanan</option>
                    </select>
                    @error('jenis_gaji') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3" id="grup_gaji_bulanan" style="display: none;">
                    <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Nominal Gaji Bulanan (Rp) <span class="text-danger">*</span></label>
                    <input type="text" name="nominal_gaji_bulanan" id="nominal_gaji_bulanan" class="form-control form-control-sm rounded-3 py-2 rupiah-input @error('nominal_gaji_bulanan') is-invalid @enderror" value="{{ old('nominal_gaji_bulanan') }}" placeholder="Contoh: 2.500.000">
                    <small class="text-muted" style="font-size: 0.7rem;">Format otomatis titik pemisah ribuan.</small>
                    @error('nominal_gaji_bulanan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Alamat (Opsional)</label>
                    <textarea name="alamat" class="form-control form-control-sm rounded-3" rows="2" placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>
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
                        <i class="bi bi-save me-1"></i>Simpan Data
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

        // Format Rupiah Otomatis saat mengetik
        $(document).on('keyup', '.rupiah-input', function() {
            let val = $(this).val().replace(/[^0-9]/g, '');
            if (val) {
                $(this).val(new Intl.NumberFormat('id-ID').format(val));
            } else {
                $(this).val('');
            }
        });

        @if($errors->any())
            Swal.fire({ icon: 'error', title: 'Gagal!', text: 'Periksa kembali form isian.', confirmButtonColor: '#4f46e5', customClass: { popup: 'rounded-4' } });
        @endif

                @if(session('mekanik_terhapus'))
            @php $mt = session('mekanik_terhapus'); @endphp
            Swal.fire({
                icon: 'question',
                title: 'Nomor HP Pernah Terdaftar',
                html: 'Nomor ini pernah dipakai oleh <b>' + @json(e($mt['nama'])) + '</b> (' + @json(e($mt['kode'])) + '), dihapus pada ' + @json($mt['tanggal']) + '.<br>Pulihkan data lama?',
                showCancelButton: true,
                confirmButtonText: 'Ya, Pulihkan',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#6c757d',
                customClass: { popup: 'rounded-4' }
            }).then((result) => {
                if (result.isConfirmed) {
                    $('<form method="POST" action="{{ route('mekanik.restore', $mt['id']) }}" class="d-none">' +
                        '<input type="hidden" name="_token" value="{{ csrf_token() }}">' +
                      '</form>').appendTo('body').submit();
                }
            });
        @endif
    });
</script>
@endpush
@endsection