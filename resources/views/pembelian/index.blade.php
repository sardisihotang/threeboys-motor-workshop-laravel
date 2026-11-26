@extends('layouts.app')
@section('title', 'Kasir Belanja Barang')

@section('content')
<div class="row g-3 align-items-start">
    
    <!-- ================= KIRI (LEBAR): PRODUK & KERANJANG ================= -->
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 rounded-4 mb-3">
            <div class="card-body p-3">
                
                <!-- 1. Form Pencarian dengan Tombol Kamera (Z-Index Diperbaiki) -->
                <div class="input-group mb-3 position-relative" style="z-index: 20;">
                    <span class="input-group-text bg-light text-primary"><i class="bi bi-upc-scan fs-5"></i></span>
                    <input type="text" id="cariBarang" class="form-control form-control-lg" placeholder="Scan Barcode atau Ketik Nama/Kode..." autocomplete="off" autofocus>
                    
                    <!-- Tombol Scan Kamera -->
                    <button class="btn btn-primary px-3" type="button" data-bs-toggle="modal" data-bs-target="#modalScanner" title="Scan pakai Kamera HP">
                        <i class="bi bi-camera fs-5"></i>
                    </button>
                    
                    <!-- Dropdown Hasil (Z-Index disesuaikan) -->
                    <ul id="hasilPencarian" class="list-group position-absolute w-100 shadow-lg" style="top: 100%; display: none; max-height: 250px; overflow-y: auto; z-index: 30;"></ul>
                </div>

                <!-- Input Tersembunyi untuk Data Barang Sementara -->
                <input type="hidden" id="id_barang">
                <input type="hidden" id="kode_barang">
                <input type="hidden" id="barcode_barang">
                <input type="hidden" id="nama_barang">

                <!-- 2. Form Sejajar: Stok, Modal, Jual, Qty -->
                <div class="row g-2 mb-3 align-items-start">
                    <div class="col-md-3">
                        <label class="form-label text-muted fw-semibold mb-1" style="font-size: 0.75rem;">Stok Saat Ini</label>
                        <!-- [DIPERBAIKI] Ditambah fw-bold text-primary (biru) -->
                        <input type="text" id="txtStok" class="form-control bg-light fw-bold text-primary text-center" value="-" readonly disabled>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-muted fw-semibold mb-1" style="font-size: 0.75rem;">Harga Modal (Rp)</label>
                        <!-- [DIPERBAIKI] Ditambah fw-bold text-danger (merah) -->
                        <input type="text" id="inputModal" class="form-control fw-bold text-danger rupiah-input hitung-profit" placeholder="0" disabled>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-muted fw-semibold mb-1" style="font-size: 0.75rem;">Harga Jual (Rp)</label>
                        <!-- [DIPERBAIKI] Ditambah fw-bold text-success (hijau) -->
                        <input type="text" id="inputJual" class="form-control fw-bold text-success rupiah-input hitung-profit" placeholder="0" disabled>
                        <div id="msgProfit" class="mt-1" style="font-size: 0.7rem;"></div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-muted fw-semibold mb-1" style="font-size: 0.75rem;">Qty (Masuk)</label>
                        <input type="number" id="inputQty" class="form-control text-center fw-bold" placeholder="0" min="1" disabled>
                    </div>
                </div>

                <!-- 3. Tombol Tambah Keranjang -->
                <button type="button" id="btnTambahKeranjang" class="btn btn-primary w-100 fw-bold rounded-3 shadow-sm py-2 mb-4" disabled>
                    <i class="bi bi-cart-plus me-1"></i>TAMBAH KE KERANJANG
                </button>

                <!-- 4. Tabel Keranjang -->
                <h6 class="fw-bold text-dark mb-2"><i class="bi bi-cart3 me-1"></i> Daftar Keranjang Belanja</h6>
                <div class="table-responsive border rounded-3" style="min-height: 250px; max-height: 350px; overflow-y: auto;">
                    <table class="table table-hover table-sm align-middle mb-0" style="font-size: 0.8rem;">
                        <thead class="table-light sticky-top" style="z-index: 10;">
                            <tr>
                                <th width="5%" class="text-center">No</th>
                                <th width="15%">Barcode</th>
                                <th width="20%">Nama Barang</th>
                                <th width="15%" class="text-end">H. Modal</th>
                                <th width="15%" class="text-end">H. Jual</th>
                                <th width="10%" class="text-center">Qty</th>
                                <th width="15%" class="text-end">Subtotal</th>
                                <th width="5%" class="text-center"><i class="bi bi-trash"></i></th>
                            </tr>
                        </thead>
                        <tbody id="cartTable">
                            <!-- Isi Keranjang via JS -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= KANAN (KECIL): TOTAL & SUBMIT ================= -->
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 rounded-4 sticky-top" style="top: 15px; z-index: 1;">
            <div class="card-body p-3">
                
                <form id="formTransaksi" action="{{ route('pembelian.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="cart" id="inputCart">

                    <!-- No Nota & Tanggal Sejajar -->
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label text-muted fw-semibold mb-1" style="font-size: 0.75rem;">No. Transaksi</label>
                            <input type="text" class="form-control form-control-sm bg-light fw-bold text-primary" value="{{ $kodeNota }}" readonly>
                        </div>
                        <div class="col-6">
                            <label class="form-label text-muted fw-semibold mb-1" style="font-size: 0.75rem;">Tanggal Transaksi</label>
                            <input type="date" name="tanggal" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" max="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>

                    <!-- Pilih Supplier -->
                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold mb-1" style="font-size: 0.75rem;">Supplier <span class="text-danger">*</span></label>
                        <select name="id_supplier" id="supplier" class="form-select form-select-sm" required>
                            <option value="">-- Wajib Pilih Supplier --</option>
                            @foreach ($supplier as $s)
                                <option value="{{ $s->id }}">{{ $s->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <hr class="text-muted">

                    <!-- Total Keseluruhan (Besar) -->
                    <div class="text-end mb-4">
                        <span class="text-muted fw-bold" style="font-size: 0.85rem;">TOTAL KESELURUHAN:</span>
                        <h1 class="fw-bold text-danger mb-0 mt-1" style="font-size: 2.2rem; letter-spacing: -1px;" id="txtTotal">Rp 0</h1>
                    </div>

                    <!-- Tombol Simpan -->
                    <button type="button" id="btnSimpan" class="btn btn-success w-100 py-3 rounded-3 shadow-sm fw-bold fs-6">
                        <i class="bi bi-check-circle me-2"></i>SIMPAN TRANSAKSI
                    </button>

                </form>
            </div>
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
                <small><i class="bi bi-info-circle me-1"></i>Arahkan kamera ke barcode barang.</small>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<!-- LIBRARY HTML5-QRCODE UNTUK KAMERA HP -->
<script src="https://unpkg.com/html5-qrcode"></script>

<script>
    $(document).ready(function() {
        // Fokus otomatis saat halaman pertama kali dibuka
        setTimeout(function() { $('#cariBarang').focus(); }, 100);

        // Ambil data keranjang dari Local Storage
        let cart = JSON.parse(localStorage.getItem('cartPembelian')) || [];
        const formatRp = (angka) => new Intl.NumberFormat('id-ID').format(angka);

        @if(session('success'))
            localStorage.removeItem('cartPembelian');
            cart = [];
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: '{{ session("success") }}', showConfirmButton: false, timer: 2500 });
        @endif

        @if(session('error')) Swal.fire({ icon: 'error', title: 'Gagal!', text: '{{ session("error") }}' }); @endif

        // Format Ketikan Rupiah
        $(document).on('keyup', '.rupiah-input', function() {
            let val = $(this).val().replace(/[^0-9]/g, '');$(this).val(val ? formatRp(val) : '');
        });

        // =======================================================
        // LOGIKA KAMERA SCANNER (HTML5-QRCODE)
        // =======================================================
        let html5QrCode;

        $('#modalScanner').on('shown.bs.modal', function () {
            html5QrCode = new Html5Qrcode("reader");
            
            const config = { fps: 10, qrbox: { width: 250, height: 150 } };
            
            html5QrCode.start({ facingMode: "environment" }, config, 
                (decodedText, decodedResult) => {
                    if (navigator.vibrate) navigator.vibrate(100);
                    
                    $('#modalScanner').modal('hide');
                    
                    $('#cariBarang').val(decodedText);
                    prosesScanBarang(decodedText);
                },
                (errorMessage) => { }
            ).catch((err) => {
                Swal.fire({ icon: 'error', title: 'Kamera Gagal', text: 'Pastikan Anda memberikan izin akses kamera ke browser Anda.' });
                $('#modalScanner').modal('hide');
            });
        });

        $('#modalScanner').on('hidden.bs.modal', function () {
            if (html5QrCode) {
                html5QrCode.stop().then(() => {
                    html5QrCode.clear();
                }).catch((err) => {
                    console.log("Failed to clear html5Qrcode");
                });
            }
            setTimeout(function() { $('#cariBarang').focus(); }, 100);
        });

        // =======================================================
        // FUNGSI TARIK BARANG (DARI KAMERA / ALAT SCAN / ENTER)
        // =======================================================
        function prosesScanBarang(val) {
            $.get("{{ route('api.cari-barang') }}", { q: val }, function(data) {
                $('#hasilPencarian').hide();
                if (data.length > 0) {
                    let b = data.find(item => item.barcode === val || item.kode === val);
                    if (!b) b = data[0]; 

                    // Isi Form Kiri
                    $('#id_barang').val(b.id);
                    $('#kode_barang').val(b.kode);
                    $('#barcode_barang').val(b.barcode ? b.barcode : '-');
                    $('#nama_barang').val(b.nama);
                    
                    $('#txtStok').val(b.stok);
                    $('#inputModal').val(formatRp(b.harga_modal)).prop('disabled', false);
                    $('#inputJual').val(formatRp(b.harga_jual)).prop('disabled', false);
                    $('#inputQty').val(1).prop('disabled', false);
                    
                    $('#cariBarang').val(b.nama);
                    $('#btnTambahKeranjang').prop('disabled', false);

                    hitungProfitBelanja(); 

                    // Kursor langsung fokus ke QTY
                    $('#inputQty').focus().select();
                } else {
                    Swal.fire({ icon: 'error', title: 'Tidak Ditemukan', text: 'Barcode tidak ada di database!', timer: 1500, showConfirmButton: false });
                    $('#cariBarang').val('').focus();
                }
            });
        }

        $('#cariBarang').on('keypress', function(e) {
            if (e.which == 13) {
                e.preventDefault(); 
                let val = $(this).val().trim();
                if (val === '') return;
                prosesScanBarang(val);
            }
        });


        // 1. Render Tabel Keranjang & Kalkulasi Total
        function renderCart() {
            let tbody = $('#cartTable');
            tbody.empty();
            let total = 0;

            localStorage.setItem('cartPembelian', JSON.stringify(cart));

            if (cart.length === 0) {
                tbody.append(`
                    <tr id="rowKosong">
                        <td colspan="8" class="text-center text-muted py-5">
                            <i class="bi bi-cart-x text-secondary" style="font-size: 3rem; opacity: 0.3;"></i>
                            <h6 class="mt-2">Keranjang masih kosong</h6>
                            <small>Silakan cari dan tambahkan barang.</small>
                        </td>
                    </tr>
                `);
                $('#txtTotal').text('Rp 0');
                return;
            }

            cart.forEach((item, index) => {
                let sub = item.harga_modal * item.qty;
                total += sub;
                let displayBarcode = (item.barcode_barang && item.barcode_barang !== 'null' && item.barcode_barang !== '-') ? item.barcode_barang : '-';

                tbody.append(`
                    <tr>
                        <td class="text-center">${index + 1}</td>
                        <td class="fw-semibold text-primary">${displayBarcode}</td>
                        <td class="fw-bold">${item.nama_barang}</td>
                        <td class="text-end fw-bold text-danger">Rp ${formatRp(item.harga_modal)}</td>
                        <td class="text-end fw-bold text-success">Rp ${formatRp(item.harga_jual)}</td>
                        <td class="text-center fw-bold">${item.qty}</td>
                        <td class="text-end fw-bold text-dark">Rp ${formatRp(sub)}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-light text-danger hapus-item border" data-index="${index}" title="Hapus dari keranjang">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </td>
                    </tr>
                `);
            });
            
            $('#txtTotal').text('Rp ' + formatRp(total));
        }
        renderCart(); 

        // 2. Pencarian Barang (Ketik Manual)
        $('#cariBarang').on('keyup', function(e) {
            if(e.which == 13) return; // Abaikan enter

            let val = $(this).val();
            let hasil = $('#hasilPencarian');
            if (val.length < 2) { hasil.hide(); return; }

            $.get("{{ route('api.cari-barang') }}", { q: val }, function(data) {
                hasil.empty();
                if (data.length > 0) {
                    data.forEach(b => {
                        let barcodeData = b.barcode ? b.barcode : '-';
                        hasil.append(`<button type="button" class="list-group-item list-group-item-action pilih-barang py-2" 
                            data-id="${b.id}" data-kode="${b.kode}" data-barcode="${barcodeData}" data-nama="${b.nama}" data-modal="${b.harga_modal}" data-jual="${b.harga_jual}" data-stok="${b.stok}">
                            <div class="fw-bold text-primary">${b.nama}</div>
                            <small class="text-muted">Modal: <b class="text-danger">Rp ${formatRp(b.harga_modal)}</b> | Jual: <b class="text-success">Rp ${formatRp(b.harga_jual)}</b> | Stok: <b class="text-dark">${b.stok}</b></small>
                        </button>`);
                    });
                    hasil.show();
                } else {
                    hasil.append('<li class="list-group-item text-muted text-center py-3">Barang tidak ditemukan</li>');
                    hasil.show();
                }
            });
        });

        // Sembunyikan dropdown pencarian jika klik di luar form
        $(document).click(function(e) { if(!$(e.target).closest('#cariBarang, #hasilPencarian').length) $('#hasilPencarian').hide(); });

        // 3. Saat Barang di Klik dari Hasil Pencarian (Manual)
        $(document).on('click', '.pilih-barang', function() {$('#id_barang').val($(this).data('id'));$('#kode_barang').val($(this).data('kode'));$('#barcode_barang').val($(this).data('barcode'));$('#nama_barang').val($(this).data('nama'));$('#txtStok').val($(this).data('stok'));$('#inputModal').val(formatRp($(this).data('modal'))).prop('disabled', false);$('#inputJual').val(formatRp($(this).data('jual'))).prop('disabled', false);$('#inputQty').val(1).prop('disabled', false);
            
            $('#cariBarang').val($(this).data('nama'));$('#hasilPencarian').hide();
            $('#btnTambahKeranjang').prop('disabled', false);

            hitungProfitBelanja(); 
            $('#inputQty').focus().select(); 
        });

        // 4. Hitung Profit (Proteksi Harga Jual < Modal)
        function hitungProfitBelanja() {
            let modal = parseInt($('#inputModal').val().replace(/[^0-9]/g, '')) || 0;
            let jual = parseInt($('#inputJual').val().replace(/[^0-9]/g, '')) || 0;
            let btnTambah = $('#btnTambahKeranjang');
            let msg = $('#msgProfit');

            if (modal > 0 && jual > 0 && modal >= jual) {
                msg.html('<span class="text-danger fw-bold"><i class="bi bi-x-circle"></i> Rugi! Jual harus lebih besar.</span>');
                btnTambah.prop('disabled', true);
            } else if (jual > 0) {
                let profit = jual - modal;
                let persen = modal > 0 ? ((profit / modal) * 100).toFixed(1) : 100;
                msg.html(`<span class="text-success fw-bold"><i class="bi bi-check-circle"></i> Untung: Rp ${formatRp(profit)} (${persen}%)</span>`);
                btnTambah.prop('disabled', false);
            } else {
                msg.html('');
            }
        }
        $('.hitung-profit').on('keyup change', hitungProfitBelanja);

        // 5. Eksekusi Tambah ke Keranjang
        $('#btnTambahKeranjang').click(function() {
            let id = $('#id_barang').val();
            let qty = parseInt($('#inputQty').val());
            let modal = parseInt($('#inputModal').val().replace(/[^0-9]/g, '')) || 0;
            let jual = parseInt($('#inputJual').val().replace(/[^0-9]/g, '')) || 0;

            if (!id) return;
            if (!qty || qty < 1) {
                Swal.fire({ icon: 'warning', text: 'Jumlah Qty minimal 1' }); return;
            }

            let ada = cart.findIndex(c => c.id_barang == id);
            if (ada > -1) {
                Swal.fire({
                    icon: 'error',
                    title: 'Barang Sudah Ada!',
                    text: 'Silakan hapus terlebih dahulu barang tersebut dari keranjang di bawah jika ingin mengubah jumlah atau harganya.',
                    confirmButtonColor: '#d33'
                });
                return;
            }

            // Masukkan ke array keranjang
            cart.push({
                id_barang: id,
                kode_barang: $('#kode_barang').val(),
                barcode_barang: $('#barcode_barang').val(), 
                nama_barang: $('#nama_barang').val(),
                harga_modal: modal,
                harga_jual: jual,
                qty: qty
            });
            
            // Reset form kiri
            $('#id_barang, #kode_barang, #barcode_barang, #nama_barang, #cariBarang').val('');
            $('#txtStok').val('-');
            $('#inputModal, #inputJual, #inputQty').val('').prop('disabled', true);
            $('#msgProfit').html('');
            $(this).prop('disabled', true);
            
            renderCart();

            setTimeout(function() {
                $('#cariBarang').focus();
            }, 100);
        });

        // 6. Hapus Item dari Keranjang
        $(document).on('click', '.hapus-item', function() {
            cart.splice($(this).data('index'), 1);
            renderCart();
        });

        // 7. Simpan Transaksi Akhir
        $('#btnSimpan').click(function() {
            if (cart.length === 0) {
                Swal.fire({ icon: 'error', title: 'Keranjang Kosong!', text: 'Silakan masukkan barang terlebih dahulu.' });
                return;
            }
            if ($('#supplier').val() === '') {
                Swal.fire({ icon: 'warning', title: 'Pilih Supplier!', text: 'Supplier belum dipilih.' });
                $('#supplier').focus();
                return;
            }

            let btn = $(this);
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...');

            $('#inputCart').val(JSON.stringify(cart));
            $('#formTransaksi').submit();
        });

    });
</script>
@endpush
@endsection