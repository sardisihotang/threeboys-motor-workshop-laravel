@extends('layouts.app')
@section('title', 'Edit Data')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: calc(100vh - 120px);">
    <div class="card shadow-sm border-0 rounded-4 w-100" style="max-width: 850px;">
        <div class="card-body p-4">
            <div class="d-flex align-items-center gap-2 mb-4">
                <div class="bg-warning bg-opacity-10 p-2 rounded-3 text-warning">
                    <i class="bi bi-pencil-square fs-5"></i>
                </div>
                <h6 class="fw-bold mb-0">Edit Master Barang & Servis</h6>
            </div>
            
            <form action="{{ route('barang-servis.update', $item->id) }}" method="POST">
                @csrf @method('PUT')
                
                <div class="row mb-4 bg-light p-3 rounded-3 border">
                    <div class="col-md-6">
                        <label class="form-label text-dark fw-bold mb-2">Tipe Data <span class="text-danger">*</span></label>
                        <select name="tipe" id="tipe" class="form-select form-select-sm rounded-3 py-2 border-warning" required>
                            <option value="barang" {{ old('tipe', $item->tipe) == 'barang' ? 'selected' : '' }}>Barang (Sparepart/Oli)</option>
                            <option value="servis" {{ old('tipe', $item->tipe) == 'servis' ? 'selected' : '' }}>Servis (Layanan Jasa)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-dark fw-bold mb-2">Status Item <span class="text-danger">*</span></label>
                        <select name="status" class="form-select form-select-sm rounded-3 py-2" required>
                            <option value="aktif" {{ old('status', $item->status) == 'aktif' ? 'selected' : '' }}>Aktif (Tersedia)</option>
                            <option value="nonaktif" {{ old('status', $item->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif (Tidak Dijual)</option>
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-8" id="col_nama">
                        <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Nama Item <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control form-control-sm rounded-3 py-2" value="{{ old('nama', $item->nama) }}" required>
                    </div>
                    <div class="col-md-4" id="col_barcode" style="display: none;">
                        <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Barcode (Opsional)</label>
                        
                        <!-- Input Barcode dengan Tombol Kamera Scanner -->
                        <div class="input-group input-group-sm mb-1">
                            <input type="text" name="barcode" id="inputBarcode" class="form-control rounded-start-3 py-2 @error('barcode') is-invalid border-danger @enderror" value="{{ old('barcode', $item->barcode) }}" placeholder="Scan / Ketik manual">
                            <button class="btn btn-primary rounded-end-3 px-3" type="button" data-bs-toggle="modal" data-bs-target="#modalScanner" title="Scan Barcode Pakai Kamera">
                                <i class="bi bi-camera fs-6"></i>
                            </button>
                        </div>
                        
                        <!-- Pesan Error Bawaan Bootstrap -->
                        @error('barcode')
                            <div class="text-danger fw-bold mb-1 mt-1" style="font-size: 0.75rem;">{{ $message }}</div>
                        @enderror
                        <small class="text-muted" style="font-size: 0.7rem;">Kosongkan untuk dibuat otomatis (TB-XXXXXX).</small>
                    </div>
                </div>

                <div id="grup_barang" style="display: none;">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Satuan <span class="text-danger">*</span></label>
                            <select name="satuan" id="satuan" class="form-select form-select-sm rounded-3 py-2">
                                <option value="">-- Pilih --</option>
                                <option value="Pcs" {{ old('satuan', $item->satuan) == 'Pcs' ? 'selected' : '' }}>Pcs</option>
                                <option value="Botol" {{ old('satuan', $item->satuan) == 'Botol' ? 'selected' : '' }}>Botol</option>
                                <option value="Set" {{ old('satuan', $item->satuan) == 'Set' ? 'selected' : '' }}>Set</option>
                                <option value="Liter" {{ old('satuan', $item->satuan) == 'Liter' ? 'selected' : '' }}>Liter</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Stok Akhir <span class="text-danger">*</span></label>
                            <input type="number" name="stok" id="stok" class="form-control form-control-sm rounded-3 py-2" value="{{ old('stok', $item->stok) }}" min="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Batas Stok Minimum <span class="text-danger">*</span></label>
                            <input type="number" name="stok_minimum" id="stok_minimum" class="form-control form-control-sm rounded-3 py-2" value="{{ old('stok_minimum', $item->stok_minimum) }}" min="0">
                        </div>
                    </div>
                </div>

                <hr class="text-muted mt-4">
                <h6 class="fw-bold text-success mb-3" style="font-size: 0.85rem;"><i class="bi bi-tag"></i> Harga & Komisi</h6>
                
                <div class="row mb-1">
                    <div class="col-md-6 mb-3" id="col_harga_modal" style="display: none;">
                        <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Harga Modal (Rp) <span class="text-danger">*</span></label>
                        <input type="text" name="harga_modal" id="harga_modal" class="form-control form-control-sm rounded-3 py-2 rupiah-input hitung-profit" value="{{ old('harga_modal', $item->harga_modal ? number_format($item->harga_modal, 0, ',', '.') : '') }}">
                    </div>
                    <div class="col-md-6 mb-3" id="col_harga_jual">
                        <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Harga Jual (Rp) <span class="text-danger">*</span></label>
                        <input type="text" name="harga_jual" id="harga_jual" class="form-control form-control-sm rounded-3 py-2 rupiah-input hitung-profit" value="{{ old('harga_jual', number_format($item->harga_jual, 0, ',', '.')) }}" required>
                        <div id="profit_msg" class="mt-1" style="font-size: 0.75rem;"></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Jenis Komisi Mekanik</label>
                        <select name="jenis_komisi_mekanik" id="jenis_komisi_mekanik" class="form-select form-select-sm rounded-3 py-2">
                            <option value="">-- Tidak Ada Komisi --</option>
                            <option value="nominal" {{ old('jenis_komisi_mekanik', $item->jenis_komisi_mekanik) == 'nominal' ? 'selected' : '' }}>Nominal (Rp)</option>
                            <option value="persen" {{ old('jenis_komisi_mekanik', $item->jenis_komisi_mekanik) == 'persen' ? 'selected' : '' }}>Persentase (%)</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Nilai Komisi</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light text-muted fw-bold" id="addon_komisi">-</span>
                            <input type="text" name="nilai_komisi_mekanik" id="nilai_komisi_mekanik" class="form-control py-2" 
                                   value="{{ old('nilai_komisi_mekanik', $item->jenis_komisi_mekanik == 'nominal' ? number_format($item->nilai_komisi_mekanik, 0, ',', '.') : $item->nilai_komisi_mekanik) }}" disabled>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('barang-servis.index') }}" class="btn btn-sm btn-danger px-3 py-2 rounded-3 shadow-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                    <button type="submit" id="btn_submit" class="btn btn-sm btn-primary px-4 py-2 rounded-3 shadow-sm"><i class="bi bi-check2-circle me-1"></i>Perbarui Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================= MODAL SCANNER KAMERA ================= -->
<div class="modal fade" id="modalScanner" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-header bg-dark text-white rounded-top-4">
                <h5 class="modal-title fw-bold"><i class="bi bi-upc-scan me-2"></i>Scan Barcode Kamera</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 text-center bg-black position-relative" style="min-height: 300px;">
                <!-- Target div untuk kamera -->
                <div id="reader" style="width: 100%; border-radius: 0 0 16px 16px; overflow: hidden;"></div>
            </div>
            <div class="modal-footer justify-content-center bg-dark text-white rounded-bottom-4 border-0">
                <small><i class="bi bi-info-circle me-1"></i>Arahkan kamera ke barcode barang untuk mengganti barcode saat ini.</small>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<!-- LIBRARY HTML5-QRCODE UNTUK KAMERA HP -->
<script src="https://unpkg.com/html5-qrcode"></script>

<script>
    $(document).ready(function() {
        // =======================================================
        // LOGIKA KAMERA SCANNER (HTML5-QRCODE)
        // =======================================================
        let html5QrCode;

        $('#modalScanner').on('shown.bs.modal', function () {
            html5QrCode = new Html5Qrcode("reader");
            
            // Konfigurasi kamera belakang (environment)
            const config = { fps: 10, qrbox: { width: 250, height: 150 } };
            
            html5QrCode.start({ facingMode: "environment" }, config, 
                // Jika berhasil scan
                (decodedText, decodedResult) => {
                    // Mainkan getaran di HP jika didukung
                    if (navigator.vibrate) navigator.vibrate(100);
                    
                    // Tutup modal kamera
                    $('#modalScanner').modal('hide');
                    
                    // Masukkan hasil ke input barcode
                    $('#inputBarcode').val(decodedText).removeClass('is-invalid');
                    
                    // Notifikasi Sukses
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'Barcode berhasil di-scan!',
                        showConfirmButton: false,
                        timer: 1500
                    });
                },
                // Jika error/sedang mencari
                (errorMessage) => { }
            ).catch((err) => {
                Swal.fire({ icon: 'error', title: 'Kamera Gagal', text: 'Pastikan Anda memberikan izin akses kamera ke browser Anda.' });
                $('#modalScanner').modal('hide');
            });
        });

        // Matikan kamera saat modal ditutup agar tidak boros baterai
        $('#modalScanner').on('hidden.bs.modal', function () {
            if (html5QrCode) {
                html5QrCode.stop().then(() => {
                    html5QrCode.clear();
                }).catch((err) => {
                    console.log("Failed to clear html5Qrcode");
                });
            }
        });


        // =======================================================
        // LOGIKA FORM BAWAAN
        // =======================================================
        function toggleTipe() {
            let tipe = $('#tipe').val();
            if (tipe === 'barang') {
                $('#col_barcode, #grup_barang, #col_harga_modal').show();
                $('#col_nama').removeClass('col-md-12').addClass('col-md-8');
                $('#col_harga_jual').removeClass('col-md-12').addClass('col-md-6');
                $('#satuan, #harga_modal, #stok, #stok_minimum').attr('required', true);
            } else if (tipe === 'servis') {
                $('#col_barcode, #grup_barang, #col_harga_modal').hide();
                $('#col_nama').removeClass('col-md-8').addClass('col-md-12');
                $('#col_harga_jual').removeClass('col-md-6').addClass('col-md-12');
                $('#satuan, #harga_modal, #stok, #stok_minimum').removeAttr('required');
                $('#harga_modal').val(''); 
            } else {
                $('#col_barcode, #grup_barang, #col_harga_modal').hide();
            }
            hitungProfit();
        }
        $('#tipe').change(toggleTipe);
        toggleTipe();

        $(document).on('keyup', '.rupiah-input', function() {
            let val = $(this).val().replace(/[^0-9]/g, '');
            $(this).val(val ? new Intl.NumberFormat('id-ID').format(val) : '');
        });

        function hitungProfit() {
            let tipe = $('#tipe').val();
            let modal = parseInt($('#harga_modal').val().replace(/[^0-9]/g, '')) || 0;
            let jual = parseInt($('#harga_jual').val().replace(/[^0-9]/g, '')) || 0;
            let profitMsg = $('#profit_msg');
            let btnSubmit = $('#btn_submit');

            if (tipe === 'servis') modal = 0; 

            if (tipe === 'barang' && modal > 0 && jual > 0 && modal >= jual) {
                profitMsg.html('<span class="text-danger fw-bold"><i class="bi bi-exclamation-triangle"></i> Harga Jual harus lebih besar dari Harga Modal!</span>');
                btnSubmit.prop('disabled', true);
            } else if (jual > 0) {
                let profit = jual - modal;
                let persen = modal > 0 ? ((profit / modal) * 100).toFixed(1) : 100;
                if(tipe === 'servis') persen = 100;
                profitMsg.html(`<span class="text-success fw-bold"><i class="bi bi-check-circle"></i> Untung: Rp ${new Intl.NumberFormat('id-ID').format(profit)} (${persen}%)</span>`);
                btnSubmit.prop('disabled', false);
            } else {
                profitMsg.html('');
                btnSubmit.prop('disabled', false);
            }
        }
        $('.hitung-profit').on('keyup change', hitungProfit);

        function formatKomisiUI() {
            let jenis = $('#jenis_komisi_mekanik').val();
            let inputNilai = $('#nilai_komisi_mekanik');
            let addon = $('#addon_komisi');

            if (jenis === 'nominal') {
                addon.text('Rp');
                inputNilai.prop('disabled', false).addClass('rupiah-input').attr('placeholder', 'Contoh: 10.000');
                let val = inputNilai.val().replace(/[^0-9]/g, '');
                inputNilai.val(val ? new Intl.NumberFormat('id-ID').format(val) : '');
            } else if (jenis === 'persen') {
                addon.text('%');
                inputNilai.prop('disabled', false).removeClass('rupiah-input').attr('placeholder', 'Max: 100');
                let val = inputNilai.val().replace(/[^0-9]/g, '');
                if (val > 100) val = 100;
                inputNilai.val(val);
            } else {
                addon.text('-');
                inputNilai.prop('disabled', true).removeClass('rupiah-input').val('');
            }
        }

        $('#jenis_komisi_mekanik').on('change', function() {
            $('#nilai_komisi_mekanik').val(''); 
            formatKomisiUI();
        });

        $('#nilai_komisi_mekanik').on('keyup', function() {
            if ($('#jenis_komisi_mekanik').val() === 'persen') {
                let val = parseInt($(this).val().replace(/[^0-9]/g, '')) || 0;
                if (val > 100) $(this).val(100);
                else $(this).val(val ? val : '');
            }
        });

        formatKomisiUI();

        @if($errors->any())
            let errorHtml = `
                <div class="text-start text-danger" style="font-size: 0.95rem; background-color: #fff5f5; padding: 15px; border-radius: 8px; border: 1px solid #f5c2c7;">
                    <ul class="mb-0 ps-3" style="line-height: 1.6;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            `;
            Swal.fire({ 
                icon: 'error', 
                title: 'Gagal Disimpan!', 
                html: errorHtml, 
                confirmButtonColor: '#dc3545', 
                customClass: { popup: 'rounded-4' } 
            });
        @endif
    });
</script>
@endpush
@endsection