@extends('layouts.app')
@section('title', 'Kasir Penjualan')

@section('content')
<style>
    .dataTables_wrapper .dataTables_filter input { min-width: 150px; max-width: 100%; border-radius: 6px; }
    @media (min-width: 768px) { .dataTables_wrapper .dataTables_filter input { min-width: 300px !important; } }
</style>

<div class="row g-3 align-items-start">
    
    <!-- ================= KIRI (LEBAR): INPUT BARANG & SERVIS ================= -->
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 rounded-4 mb-3">
            <div class="card-body p-3">
                
                <ul class="nav nav-pills mb-4 d-flex gap-2" id="pills-tab" role="tablist">
                    <li class="nav-item flex-fill" role="presentation">
                        <button class="nav-link active w-100 fw-bold border border-primary py-2" data-bs-toggle="pill" data-bs-target="#tab-barang" type="button">
                            <i class="bi bi-box me-1"></i> INPUT BARANG
                        </button>
                    </li>
                    <li class="nav-item flex-fill" role="presentation">
                        <button class="nav-link w-100 fw-bold border border-info py-2" data-bs-toggle="pill" data-bs-target="#tab-servis" type="button">
                            <i class="bi bi-wrench me-1"></i> INPUT SERVIS
                        </button>
                    </li>
                </ul>

                <div class="tab-content border-bottom pb-4 mb-3">
                    <!-- TAB BARANG -->
                    <div class="tab-pane fade show active" id="tab-barang">
                        
                        <!-- Form Pencarian dengan Tombol Kamera Scanner (Z-Index diperbaiki) -->
                        <div class="input-group mb-3 position-relative" style="z-index: 20;">
                            <span class="input-group-text bg-light text-primary"><i class="bi bi-upc-scan fs-5"></i></span>
                            <input type="text" id="cariBarang" class="form-control form-control-lg" placeholder="Scan Barcode / Ketik Nama Barang..." autocomplete="off" autofocus>
                            
                            <!-- Tombol Scan Kamera -->
                            <button class="btn btn-primary px-3" type="button" data-bs-toggle="modal" data-bs-target="#modalScanner" title="Scan pakai Kamera HP">
                                <i class="bi bi-camera fs-5"></i>
                            </button>

                            <!-- Hasil pencarian tetap di atas (z-index tinggi) -->
                            <ul id="hasilPencarian" class="list-group position-absolute w-100 shadow-lg" style="top: 100%; display: none; max-height: 250px; overflow-y: auto; z-index: 30;"></ul>
                        </div>

                        <!-- Hiden Input Tambahan: b_stok_db untuk menyimpan stok asli database -->
                        <input type="hidden" id="b_id"><input type="hidden" id="b_kode"><input type="hidden" id="b_nama">
                        <input type="hidden" id="b_jenis_komisi"><input type="hidden" id="b_nilai_komisi">
                        <input type="hidden" id="b_stok_db"> 

                        <div class="row g-2 mb-3 align-items-end justify-content-between">
                            <div class="col-md-3">
                                <label class="form-label text-muted" style="font-size: 0.75rem;">Stok Tersedia</label>
                                <input type="text" id="b_stok" class="form-control fw-bold text-center bg-light text-primary" value="-" disabled>
                            </div>

                            <!-- KOLOM HARGA MODAL HANYA UNTUK ADMIN -->
                            @if(Auth::user()->role === 'admin')
                            <div class="col-md-3">
                                <label class="form-label text-muted" style="font-size: 0.75rem;">Harga Modal (Rp)</label>
                                <input type="text" id="b_modal_tampil" class="form-control rupiah-input fw-bold bg-light text-danger opacity-75" disabled>
                                <!-- Nilai murni disembunyikan agar kalkulasi Javascript tidak error -->
                                <input type="hidden" id="b_modal">
                            </div>
                            @else
                                <!-- Jika Kasir, tetap simpan harga modal di hidden input untuk perhitungan database -->
                                <input type="hidden" id="b_modal">
                            @endif

                            <div class="{{ Auth::user()->role === 'admin' ? 'col-md-3' : 'col-md-4' }}">
                                <label class="form-label text-success fw-bolder" style="font-size: 0.75rem;">Harga Jual (Rp)</label>
                                <!-- Harga Jual diberi warna teks sukses (hijau) agar sangat menonjol -->
                                <input type="text" id="b_harga" class="form-control rupiah-input fw-bolder bg-white text-success border-success" disabled>
                            </div>
                            
                            <div class="{{ Auth::user()->role === 'admin' ? 'col-md-3' : 'col-md-5' }}">
                                <label class="form-label text-muted" style="font-size: 0.75rem;">Qty (Jumlah)</label>
                                <input type="text" id="b_qty" class="form-control text-center number-only" placeholder="0" disabled>
                            </div>
                        </div>
                        
                        <button type="button" id="btnTambahBarang" class="btn btn-primary w-100 fw-bold py-2 mt-1 shadow-sm" disabled>
                            <i class="bi bi-cart-plus fs-5 me-2"></i> TAMBAH BARANG KE KERANJANG
                        </button>
                    </div>

                    <!-- TAB SERVIS -->
                    <div class="tab-pane fade" id="tab-servis">
                        <div class="row g-2 mb-3 align-items-end">
                            <div class="col-md-6">
                                <label class="form-label text-muted" style="font-size: 0.75rem;">Pilih Servis</label>
                                <select id="s_select" class="form-select form-select-lg border-info fw-bold">
                                    <option value="" class="fw-normal">-- Pilih Jenis Servis --</option>
                                    @foreach($servis as $s)
                                        <option value="{{ $s->id }}" data-kode="{{ $s->kode }}" data-nama="{{ $s->nama }}" data-harga="{{ $s->harga_jual }}" data-jeniskomisi="{{ $s->jenis_komisi_mekanik }}" data-nilaikomisi="{{ $s->nilai_komisi_mekanik }}">
                                            {{ $s->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-success fw-bolder" style="font-size: 0.75rem;">Masukkan Harga Servis (Rp) <span class="text-danger">*</span></label>
                                <!-- Teks pada input servis juga dihijaukan -->
                                <input type="text" id="s_harga" class="form-control form-control-lg rupiah-input fw-bolder text-success border-success" placeholder="0" disabled>
                            </div>
                        </div>
                        
                        <button type="button" id="btnTambahServis" class="btn btn-info text-white w-100 fw-bold py-2 mt-1 shadow-sm" disabled>
                            <i class="bi bi-tools fs-5 me-2"></i> TAMBAH SERVIS KE KERANJANG
                        </button>
                    </div>
                </div>

                <h6 class="fw-bold text-dark mb-2"><i class="bi bi-cart3 me-1"></i> Keranjang Transaksi</h6>
                <div class="table-responsive border rounded-3 bg-light" style="max-height: 400px; overflow-y: auto;">
                    <table class="table table-hover table-sm align-middle mb-0 bg-white" style="font-size: 0.8rem;">
                        <thead class="table-light sticky-top shadow-sm" style="z-index: 10;">
                            <tr>
                                <th width="5%" class="text-center">No</th>
                                <th width="35%">Nama Barang / Servis</th>
                                <th width="15%" class="text-end">Harga Jual</th>
                                <th width="10%" class="text-center">Qty</th>
                                <th width="20%" class="text-end">Subtotal</th>
                                <th width="5%" class="text-center"><i class="bi bi-trash"></i></th>
                            </tr>
                        </thead>
                        <tbody id="cartTable"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= KANAN (KECIL): PEMBAYARAN & GLOBAL ================= -->
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 rounded-4 sticky-top" style="top: 15px; z-index: 1;">
            <div class="card-body p-3">
                
                <form id="formTransaksi" action="{{ route('penjualan.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="cart" id="inputCart">

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label text-muted" style="font-size: 0.75rem;">No. Transaksi</label>
                            <input type="text" class="form-control form-control-sm bg-light fw-bold text-primary" value="{{ $kodeNota }}" readonly>
                        </div>
                        <div class="col-6">
                            <label class="form-label text-muted" style="font-size: 0.75rem;">Tanggal</label>
                            <input type="text" class="form-control form-control-sm bg-light" value="{{ date('d-M-Y') }}" readonly>
                        </div>
                    </div>

                    <!-- Z-Index form pelanggan diperbaiki agar tidak menembus sidebar -->
                    <div class="mb-3 position-relative" style="z-index: 10;">
                        <label class="form-label text-muted mb-1" style="font-size: 0.75rem;">Pelanggan</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light"><i class="bi bi-person-bounding-box"></i></span>
                            <input type="text" id="cariPelanggan" class="form-control bg-white" placeholder="Umum / Non-Member" autocomplete="off">
                            <button type="button" class="btn btn-outline-secondary" id="btnBatalPelanggan" title="Reset ke Umum"><i class="bi bi-x-lg"></i></button>
                        </div>
                        <input type="hidden" name="id_pelanggan" id="id_pelanggan">
                        <!-- Z-Index list pencarian dibuat cukup tinggi agar tidak tertutup elemen bawahnya -->
                        <ul id="hasilPelanggan" class="list-group position-absolute w-100 shadow" style="top: 100%; display: none; max-height: 200px; overflow-y: auto; z-index: 20;"></ul>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted" style="font-size: 0.75rem;">Mekanik Global</label>
                        <select name="id_mekanik_global" id="mekanik_global" class="form-select form-select-sm border-primary">
                            <option value="">-- Tanpa Mekanik Khusus --</option>
                            @foreach($mekanik as $m)
                                <option value="{{ $m->id }}">{{ $m->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted" style="font-size: 0.75rem;">Diskon (Rp)</label>
                        <input type="text" name="diskon" id="inputDiskon" class="form-control form-control-sm rupiah-input text-danger text-end fw-bold" placeholder="0">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted mb-1" style="font-size: 0.75rem;">Metode Bayar</label>
                        <div class="d-flex gap-2">
                            <input type="radio" class="btn-check" name="metode_pembayaran" id="btnTunai" value="Tunai" autocomplete="off" checked>
                            <label class="btn btn-outline-success w-100 fw-bold py-1 rounded-3" for="btnTunai"><i class="bi bi-cash"></i> Tunai</label>

                            <input type="radio" class="btn-check" name="metode_pembayaran" id="btnTransfer" value="Transfer" autocomplete="off">
                            <label class="btn btn-outline-info w-100 fw-bold py-1 rounded-3" for="btnTransfer"><i class="bi bi-credit-card"></i> Transfer</label>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label text-muted" style="font-size: 0.75rem;">Jumlah Bayar (Rp) <span class="text-danger">*</span></label>
                        <input type="text" name="jumlah_bayar" id="inputBayar" class="form-control form-control-lg rupiah-input text-end fw-bold border-success" placeholder="0" required>
                        <div class="mt-2 text-end fw-bold" id="infoKembalian" style="font-size: 0.85rem;">Kembalian: Rp 0</div>
                    </div>

                    <hr class="text-muted">

                    <div class="text-end mb-4">
                        <span class="text-muted fw-bold" style="font-size: 0.8rem;">TOTAL TAGIHAN:</span>
                        <h1 class="fw-bold text-success mb-0 mt-1" style="font-size: 2.2rem; letter-spacing: -1px;" id="txtTotal">Rp 0</h1>
                    </div>

                    <button type="button" id="btnSimpan" class="btn btn-success w-100 py-3 rounded-3 shadow-sm fw-bold fs-6">
                        <i class="bi bi-printer me-2"></i>SIMPAN TRANSAKSI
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
                <div id="reader" style="width: 100%; border-radius: 0 0 16px 16px; overflow: hidden;"></div>
            </div>
            <div class="modal-footer justify-content-center bg-dark text-white rounded-bottom-4 border-0">
                <small><i class="bi bi-info-circle me-1"></i>Arahkan kamera ke barcode barang.</small>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/html5-qrcode"></script>

<script>
    $(document).ready(function() {
        let cart = JSON.parse(localStorage.getItem('cartPenjualan')) || [];
        let totalSubtotal = 0;
        let totalTagihanAkhir = 0;

        const formatRp = (angka) => new Intl.NumberFormat('id-ID').format(angka);
        const getAngka = (val) => parseInt(String(val).replace(/[^0-9-]/g, ''), 10) || 0;

        const getQtyInCart = (id) => {
            let item = cart.find(c => c.id == id && c.tipe == 'barang');
            return item ? item.qty : 0;
        };

        @if(session('print_id'))
            localStorage.removeItem('cartPenjualan'); cart = [];
            Swal.fire({
                icon: 'success', title: 'Transaksi Selesai!', text: 'Ingin mencetak struk sekarang?',
                showCancelButton: true, confirmButtonText: '<i class="bi bi-printer"></i> Ya, Cetak', cancelButtonText: 'Nanti'
            }).then((result) => {
                if (result.isConfirmed) { window.open("{{ route('penjualan.struk', session('print_id')) }}", '_blank'); }
            });
        @elseif(session('success'))
            localStorage.removeItem('cartPenjualan'); cart = [];
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: '{{ session("success") }}', timer: 2000, showConfirmButton: false });
        @endif
        @if(session('error')) Swal.fire({ icon: 'error', title: 'Gagal!', text: '{{ session("error") }}' }); @endif

        let mekaOpts = '<option value="">-- Ikut Global --</option>';
        @foreach($mekanik as $m)
            mekaOpts += `<option value="{{ $m->id }}">{{ $m->nama }}</option>`;
        @endforeach

        // =======================================================
        // LOGIKA KAMERA SCANNER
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
                    prosesScanLangsungMasuk(decodedText);
                },
                (errorMessage) => { }
            ).catch((err) => {
                Swal.fire({ icon: 'error', title: 'Kamera Gagal', text: 'Pastikan browser diizinkan mengakses kamera.' });
                $('#modalScanner').modal('hide');
            });
        });

        $('#modalScanner').on('hidden.bs.modal', function () {
            if (html5QrCode) {
                html5QrCode.stop().then(() => { html5QrCode.clear(); }).catch((err) => { });
            }
            setTimeout(function() { $('#cariBarang').focus(); }, 100);
        });

        // FUNGSI BARU: SCAN/CARI -> MENGISI FORM DAN FOKUS KE QTY
        function prosesScanLangsungMasuk(val) {
            $.get("{{ route('api.cari-barang-jual') }}", { q: val }, function(data) {
                $('#hasilPencarian').hide();
                if (data.length > 0) {
                    let b = data.find(item => item.barcode === val || item.kode === val);
                    if (!b) b = data[0]; 

                    let qtyKeranjang = getQtyInCart(b.id);
                    let sisaStok = b.stok - qtyKeranjang;

                    // Mengisi form input persis seperti saat diklik dari daftar
                    $('#b_id').val(b.id); 
                    $('#b_kode').val(b.kode); 
                    $('#b_nama').val(b.nama);
                    
                    $('#b_modal').val(b.harga_modal); 
                    @if(Auth::user()->role === 'admin')
                        $('#b_modal_tampil').val(formatRp(b.harga_modal));
                    @endif

                    $('#b_jenis_komisi').val(b.jenis_komisi_mekanik); 
                    $('#b_nilai_komisi').val(b.nilai_komisi_mekanik);
                    $('#b_stok_db').val(b.stok); 
                    $('#b_stok').val(sisaStok); 
                    $('#b_harga').val(formatRp(b.harga_jual));
                    $('#cariBarang').val(b.nama);
                    
                    if (sisaStok > 0) {
                        $('#b_qty').val(1).prop('disabled', false).focus().select();
                        $('#btnTambahBarang').prop('disabled', false);
                    } else {
                        $('#b_qty').val(0).prop('disabled', true);
                        $('#btnTambahBarang').prop('disabled', true);
                        Swal.fire({ icon: 'error', title: 'Stok Habis', text: 'Sisa stok barang ini sudah habis masuk di keranjang Anda.' });
                    }
                } else {
                    Swal.fire({ icon: 'error', title: 'Tidak Ditemukan', text: 'Barcode tidak ada di sistem!', timer: 1500, showConfirmButton: false });
                    $('#cariBarang').val('').focus();
                }
            });
        }

        $('#cariBarang').on('keypress', function(e) {
            if (e.which == 13) {
                e.preventDefault(); 
                let val = $(this).val().trim();
                if (val === '') return;
                prosesScanLangsungMasuk(val);
            }
        });

        // TAMBAHAN: Tekan Enter di Qty otomatis Tambah ke Keranjang
        $('#b_qty').on('keypress', function(e) {
            if (e.which == 13) { // 13 adalah kode tombol Enter
                e.preventDefault();
                $('#btnTambahBarang').click();
            }
        });

        // =======================================================
        // LOGIKA KERANJANG DAN FORM
        // =======================================================
        function renderCart() {
            let tbody = $('#cartTable');
            tbody.empty();
            totalSubtotal = 0;
            localStorage.setItem('cartPenjualan', JSON.stringify(cart));

            if (cart.length === 0) {
                tbody.append('<tr id="rowKosong"><td colspan="6" class="text-center text-muted py-5"><i class="bi bi-cart-x text-secondary" style="font-size: 3rem; opacity: 0.3;"></i><h6 class="mt-2">Keranjang Kosong</h6></td></tr>');
                kalkulasiTotal();
                return;
            }

            cart.forEach((item, index) => {
                let sub = item.harga * item.qty;
                totalSubtotal += sub;
                
                let mSel = $(`<select class="form-select form-select-sm mt-1 set-mekanik-baris border-secondary" data-index="${index}" style="font-size: 0.7rem;">${mekaOpts}</select>`);
                mSel.val(item.id_mekanik);

                let badgeTipe = item.tipe == 'barang' ? '<span class="badge bg-primary-subtle text-primary border border-primary-subtle">Barang</span>' : '<span class="badge bg-info-subtle text-info border border-info-subtle">Servis</span>';
                let displayQty = item.tipe === 'servis' ? '-' : item.qty;

                tbody.append(`
                    <tr>
                        <td class="text-center">${index + 1}</td>
                        <td>
                            ${badgeTipe} <span class="fw-bold">${item.nama}</span> <br> <small class="text-muted">${item.kode}</small>
                            ${mSel.prop('outerHTML')}
                        </td>
                        <td class="text-end">Rp ${formatRp(item.harga)}</td>
                        <td class="text-center fw-bold">${displayQty}</td>
                        <td class="text-end fw-bold text-success">Rp ${formatRp(sub)}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-light text-danger hapus-item border" data-index="${index}"><i class="bi bi-trash3"></i></button>
                        </td>
                    </tr>
                `);
            });
            kalkulasiTotal();
        }

        function kalkulasiTotal() {
            let diskon = getAngka($('#inputDiskon').val());
            totalTagihanAkhir = totalSubtotal - diskon;
            if(totalTagihanAkhir < 0) totalTagihanAkhir = 0;

            $('#txtTotal').text('Rp ' + formatRp(totalTagihanAkhir));

            if ($('input[name="metode_pembayaran"]:checked').val() === 'Transfer') {
                $('#inputBayar').val(formatRp(totalTagihanAkhir));
            }

            let bayar = getAngka($('#inputBayar').val());
            let kembalian = bayar - totalTagihanAkhir;
            let info = $('#infoKembalian');

            if (bayar > 0 || $('input[name="metode_pembayaran"]:checked').val() === 'Transfer') {
                if (kembalian < 0) {
                    info.html(`Kurang Bayar: <span class="text-danger">Rp ${formatRp(kembalian)}</span>`);
                } else {
                    info.html(`Kembalian: <span class="text-success">Rp ${formatRp(kembalian)}</span>`);
                }
            } else {
                info.html('Kembalian: Rp 0');
            }
        }
        
        $('#inputDiskon, #inputBayar').on('keyup change', kalkulasiTotal);

        $('input[name="metode_pembayaran"]').change(function() {
            if ($(this).val() === 'Transfer') {$('#inputBayar').val(formatRp(totalTagihanAkhir)).prop('readonly', true);
            } else {
                $('#inputBayar').val('').prop('readonly', false);
            }
            kalkulasiTotal();
        });

        $('#mekanik_global').change(function() {
            let val = $(this).val();
            cart.forEach(item => { item.id_mekanik = val; });
            renderCart();
        });

        $(document).on('change', '.set-mekanik-baris', function() {
            cart[$(this).data('index')].id_mekanik =$(this).val();
            localStorage.setItem('cartPenjualan', JSON.stringify(cart));
            $('#mekanik_global').val(''); 
        });

        $(document).on('keyup', '.rupiah-input, .number-only', function() {
            let val = $(this).val().replace(/[^0-9]/g, '');
            if (val) {
                val = parseInt(val, 10).toString(); 
                if($(this).hasClass('rupiah-input')) {$(this).val(formatRp(val));
                } else {
                    $(this).val(val); 
                }
            } else {
                $(this).val('');
            }
        });

        // --- CARI PELANGGAN ---
        $('#cariPelanggan').on('keyup', function() {
            let val = $(this).val();
            let hasil = $('#hasilPelanggan');
            if (val.length < 2) { hasil.hide(); return; }

            $.get("{{ route('api.cari-pelanggan') }}", { q: val }, function(data) {
                hasil.empty();
                if (data.length > 0) {
                    data.forEach(p => {
                        hasil.append(`<button type="button" class="list-group-item list-group-item-action pilih-pelanggan py-2" data-id="${p.id}" data-nama="${p.nama}" data-hp="${p.nomor_hp}">
                            <div class="fw-bold text-dark">${p.nama}</div><small class="text-muted"><i class="bi bi-telephone"></i> ${p.nomor_hp}</small>
                        </button>`);
                    });
                    hasil.show();
                } else {
                    hasil.append('<li class="list-group-item text-muted py-2 text-center">Pelanggan tidak ditemukan</li>');
                    hasil.show();
                }
            });
        });

        $(document).on('click', '.pilih-pelanggan', function() {
            $('#id_pelanggan').val($(this).data('id'));
            $('#cariPelanggan').val($(this).data('nama') + ' - ' + $(this).data('hp'));$('#hasilPelanggan').hide();
        });

        $('#btnBatalPelanggan').click(function() {
            $('#id_pelanggan').val('');
            $('#cariPelanggan').val('').focus();
        });

        // =========================================================
        // PENCARIAN MANUAL (KETIK)
        // =========================================================
        setTimeout(function() { $('#cariBarang').focus(); }, 100);

        $('#cariBarang').on('keyup', function(e) {
            if(e.which == 13) return; 

            let val = $(this).val();
            let hasil = $('#hasilPencarian');
            if (val.length < 2) { hasil.hide(); return; }

            $.get("{{ route('api.cari-barang-jual') }}", { q: val }, function(data) {
                hasil.empty();
                if (data.length > 0) {
                    data.forEach(b => {
                        let qtyKeranjang = getQtyInCart(b.id);
                        let sisaStok = b.stok - qtyKeranjang;
                        let warnaStok = sisaStok > 0 ? 'primary' : 'danger';

                        let infoModal = '';
                        @if(Auth::user()->role === 'admin')
                            infoModal = ` | <span class="text-danger opacity-75">Modal: Rp ${formatRp(b.harga_modal)}</span>`;
                        @endif

                        hasil.append(`<button type="button" class="list-group-item list-group-item-action pilih-barang py-2" 
                            data-id="${b.id}" data-kode="${b.kode}" data-nama="${b.nama}" data-modal="${b.harga_modal}" data-jual="${b.harga_jual}" 
                            data-stokdb="${b.stok}" data-stoksisa="${sisaStok}" data-jkomisi="${b.jenis_komisi_mekanik}" data-nkomisi="${b.nilai_komisi_mekanik}">
                            <div class="fw-bold fs-6 text-dark">${b.nama}</div> 
                            <small class="text-muted">Stok: <b class="text-${warnaStok}">${sisaStok}</b> ${infoModal} | Jual: <b class="text-success fs-6">Rp ${formatRp(b.harga_jual)}</b></small>
                        </button>`);
                    });
                    hasil.show();
                } else {
                    hasil.append('<li class="list-group-item text-muted text-center py-2">Barang tidak ditemukan</li>');
                    hasil.show();
                }
            });
        });

        $(document).click(function(e) { 
            if(!$(e.target).closest('#cariBarang, #hasilPencarian').length) $('#hasilPencarian').hide(); 
            if(!$(e.target).closest('#cariPelanggan, #hasilPelanggan').length) $('#hasilPelanggan').hide();
        });

        // KLIK BARANG DARI DAFTAR (Set Form Kiri & Sisa Stok)
        $(document).on('click', '.pilih-barang', function() {
            let sisa = $(this).data('stoksisa');
            
            $('#b_id').val($(this).data('id')); 
            $('#b_kode').val($(this).data('kode')); 
            $('#b_nama').val($(this).data('nama'));
            
            $('#b_modal').val($(this).data('modal')); 
            @if(Auth::user()->role === 'admin')
                $('#b_modal_tampil').val(formatRp($(this).data('modal')));
            @endif

            $('#b_jenis_komisi').val($(this).data('jkomisi'));$('#b_nilai_komisi').val($(this).data('nkomisi'));$('#b_stok_db').val($(this).data('stokdb'));$('#b_stok').val(sisa); 
            $('#b_harga').val(formatRp($(this).data('jual')));$('#cariBarang').val($(this).data('nama'));$('#hasilPencarian').hide();
            
            if (sisa > 0) {
                $('#b_qty').val(1).prop('disabled', false).focus().select();
                $('#btnTambahBarang').prop('disabled', false);
            } else {
                $('#b_qty').val(0).prop('disabled', true);
                $('#btnTambahBarang').prop('disabled', true);
                Swal.fire({ icon: 'error', title: 'Stok Habis', text: 'Sisa stok barang ini sudah habis masuk di keranjang Anda.' });
            }
        });

        // KLIK TOMBOL "TAMBAH BARANG"
        $('#btnTambahBarang').click(function() {
            let id = $('#b_id').val();
            let qty = parseInt($('#b_qty').val());
            
            if (!id) return;
            if (!qty || qty < 1) { Swal.fire({ icon: 'warning', text: 'Qty minimal 1' }); return; }

            let b = {
                id: id, kode: $('#b_kode').val(), nama: $('#b_nama').val(),
                harga_jual: getAngka($('#b_harga').val()), harga_modal: $('#b_modal').val(),
                stok: parseInt($('#b_stok_db').val()), 
                jenis_komisi_mekanik: $('#b_jenis_komisi').val(), nilai_komisi_mekanik: $('#b_nilai_komisi').val()
            };

            let sukses = prosesTambahKeKeranjang(b, qty);
            
            if (sukses) {
                $('#b_id, #b_kode, #b_nama, #cariBarang, #b_stok_db').val(''); 
                $('#b_stok, #b_harga, #b_modal, #b_modal_tampil, #b_qty').val('').prop('disabled', true);
                $(this).prop('disabled', true);
                setTimeout(function() { $('#cariBarang').focus(); }, 100);
            }
        });

        // FUNGSI INTI: MENAMBAHKAN BARANG KE KERANJANG
        function prosesTambahKeKeranjang(b, qtyTambah) {
            let stok = parseInt(b.stok);
            let adaIndex = cart.findIndex(c => c.id == b.id && c.tipe == 'barang');
            
            if (adaIndex > -1) {
                let totalQtyBaru = cart[adaIndex].qty + qtyTambah;
                if (totalQtyBaru > stok) {
                    let sisaBisaDitambah = stok - cart[adaIndex].qty;
                    Swal.fire({ icon: 'error', text: `Stok tidak mencukupi! Anda hanya bisa menambah ${sisaBisaDitambah} lagi.` });
                    return false;
                }
                cart[adaIndex].qty = totalQtyBaru;
            } else {
                if (qtyTambah > stok) { 
                    Swal.fire({ icon: 'error', text: 'Stok barang di gudang tidak mencukupi!' }); 
                    return false; 
                }
                cart.push({
                    id: b.id, tipe: 'barang', kode: b.kode, nama: b.nama,
                    harga: parseInt(b.harga_jual) || parseInt(b.harga), 
                    harga_modal: b.harga_modal, qty: qtyTambah,
                    id_mekanik: $('#mekanik_global').val(), jenis_komisi: b.jenis_komisi_mekanik, nilai_komisi: b.nilai_komisi_mekanik
                });
            }
            renderCart();
            return true;
        }

        // --- INPUT SERVIS ---
        $('#s_select').change(function() {
            let opt = $(this).find(':selected');
            if ($(this).val() !== '') {
                let h = opt.data('harga');
                $('#s_harga').attr('placeholder', 'Saran: ' + formatRp(h)).val('').prop('disabled', false).focus();
                $('#btnTambahServis').prop('disabled', false);
            } else {
                $('#s_harga').attr('placeholder', '0').val('').prop('disabled', true);
                $('#btnTambahServis').prop('disabled', true);
            }
        });

        $('#btnTambahServis').click(function() {
            let opt = $('#s_select').find(':selected');
            let id = opt.val(); 
            
            let hargaText = $('#s_harga').val();
            let harga = hargaText === '' ? 0 : getAngka(hargaText);
            
            if (!id) return;

            if (harga <= 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Harga Servis Kosong!',
                    text: 'Harap ketik nominal harga servis terlebih dahulu (tidak boleh Rp 0).',
                });
                $('#s_harga').focus(); 
                return; 
            }

            let adaIndex = cart.findIndex(c => c.id == id && c.tipe == 'servis');
            if (adaIndex > -1) {
                Swal.fire({ 
                    icon: 'error', 
                    title: 'Servis Sudah Ada!', 
                    text: 'Layanan servis ini sudah ada di keranjang. Jika ingin mengubah harganya, silakan hapus terlebih dahulu dari keranjang lalu tambahkan ulang.' 
                });
                return;
            }

            cart.push({
                id: id, tipe: 'servis', kode: opt.data('kode'), nama: opt.data('nama'),
                harga: harga, harga_modal: 0, qty: 1,
                id_mekanik: $('#mekanik_global').val(), jenis_komisi: opt.data('jeniskomisi'), nilai_komisi: opt.data('nilaikomisi')
            });

            $('#s_select').val(''); $('#s_harga').val('').prop('disabled', true).attr('placeholder', '0');
            $(this).prop('disabled', true);
            renderCart();
        });

        // --- HAPUS ITEM ---
        $(document).on('click', '.hapus-item', function() {
            cart.splice($(this).data('index'), 1);
            renderCart();
        });

        // --- SIMPAN TRANSAKSI ---
        $('#btnSimpan').click(function() {
            if (cart.length === 0) { Swal.fire({ icon: 'error', text: 'Keranjang kosong!' }); return; }
            
            let bayar = getAngka($('#inputBayar').val());
            if ($('#inputBayar').val() === '') { 
                Swal.fire({ icon: 'warning', text: 'Masukkan Jumlah Bayar Pelanggan!' }); 
                $('#inputBayar').focus(); return; 
            }
            if (bayar < totalTagihanAkhir) {
                Swal.fire({ icon: 'error', text: 'Uang bayar kurang dari total tagihan!' }); 
                return; 
            }

            let btn = $(this);
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Memproses...');

            $('#inputCart').val(JSON.stringify(cart));
            $('#formTransaksi').submit();
        });
        
        renderCart(); 
    });
</script>
@endpush
@endsection