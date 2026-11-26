@extends('layouts.app')
@section('title', 'Tambah Pelanggan')

@section('content')
<!-- Container untuk menengahkan form di layar -->
<div class="d-flex justify-content-center align-items-center" style="min-height: calc(100vh - 120px);">
    <div class="card shadow-sm border-0 rounded-4 w-100" style="max-width: 600px;">
        <!-- Padding diringkas untuk HP, luas di Laptop (p-3 p-md-4) -->
        <div class="card-body p-3 p-md-4">
            <div class="d-flex align-items-center gap-2 mb-4">
                <div class="bg-primary bg-opacity-10 p-2 rounded-3 text-primary">
                    <i class="bi bi-person-plus fs-5"></i>
                </div>
                <h6 class="fw-bold mb-0">Form Tambah Pelanggan</h6>
            </div>
            
            <form action="{{ route('pelanggan.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control form-control-sm rounded-3 py-2 @error('nama') is-invalid @enderror" value="{{ old('nama') }}" placeholder="Contoh: Budi Santoso" required autofocus>
                    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Nomor HP <span class="text-danger">*</span></label>
                    <input type="text" name="nomor_hp" class="form-control form-control-sm rounded-3 py-2 @error('nomor_hp') is-invalid @enderror" value="{{ old('nomor_hp') }}" placeholder="08..." required oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                    <small class="text-muted" style="font-size: 0.7rem;">Hanya angka, maksimal 15 digit.</small>
                    @error('nomor_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Alamat Lengkap (Opsional)</label>
                    <textarea name="alamat" class="form-control form-control-sm rounded-3" rows="3" placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>
                    @error('alamat') <div class="invalid-feedback text-danger" style="font-size: 0.875em;">{{ $message }}</div> @enderror
                </div>

                <!-- Grup Tombol Aksi (Tumpuk di HP, Berbaris ke kanan di Laptop) -->
                <div class="d-grid gap-2 d-sm-flex justify-content-sm-end mt-4">
                    <a href="{{ route('pelanggan.index') }}" class="btn btn-sm btn-danger px-3 py-2 rounded-3 shadow-sm">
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
    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Gagal Menyimpan!',
            text: 'Silakan periksa kembali form isian Anda.',
            showConfirmButton: true,
            confirmButtonColor: '#4f46e5',
            customClass: { popup: 'rounded-4' }
        });
    @endif

        @if(session('pelanggan_terhapus'))
        @php $pt = session('pelanggan_terhapus'); @endphp
        Swal.fire({
            icon: 'question',
            title: 'Nomor HP Pernah Terdaftar',
            html: 'Nomor ini pernah dipakai oleh <b>' + @json(e($pt['nama'])) + '</b> (' + @json(e($pt['kode'])) + '), dihapus pada ' + @json($pt['tanggal']) + '.<br>Pulihkan data lama?',
            showCancelButton: true,
            confirmButtonText: 'Ya, Pulihkan',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#4f46e5',
            cancelButtonColor: '#6c757d',
            customClass: { popup: 'rounded-4' }
        }).then((result) => {
            if (result.isConfirmed) {
                var f = document.createElement('form');
                f.method = 'POST';
                f.action = "{{ route('pelanggan.restore', $pt['id']) }}";
                f.style.display = 'none';
                var t = document.createElement('input');
                t.type = 'hidden'; t.name = '_token'; t.value = "{{ csrf_token() }}";
                f.appendChild(t);
                document.body.appendChild(f);
                f.submit();
            }
        });
    @endif
</script>
@endpush
@endsection