<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengaturanBengkelController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\MekanikController;
use App\Http\Controllers\BarangServisController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\LaporanPembelianController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\LaporanPenjualanController;
use App\Http\Controllers\LaporanStokController;
use App\Http\Controllers\PenggajianController;

// ==========================================
// JALAN PINTAS UNTUK MEMPERBAIKI GAMBAR (SYMLINK)
// ==========================================
Route::get('/buat-link', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('storage:link');
        return 'Sukses! Jembatan gambar berhasil dibuat. Silakan kembali ke aplikasi dan refresh halaman.';
    } catch (\Exception $e) {
        return 'Gagal membuat link: ' . $e->getMessage();
    }
});

// ==========================================
// ROUTE LOGIN & LOGOUT
// ==========================================
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// ROUTE UMUM (BISA DIAKSES ADMIN & KASIR)
// ==========================================
Route::middleware(['auth'])->group(function () {
    
    // Dashboard Utama
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil (Akun Saya)
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
    Route::put('/profil/update', [ProfilController::class, 'update'])->name('profil.update');

    // Master Pelanggan (Kasir boleh akses untuk input data pelanggan baru saat transaksi)
    Route::resource('pelanggan', PelangganController::class);
    Route::post('pelanggan/{id}/pulihkan', [PelangganController::class, 'restore'])->name('pelanggan.restore');

    // ==========================================
    // TRANSAKSI PENJUALAN (POS KASIR)
    // ==========================================
    Route::get('/api/cari-barang-jual', [PenjualanController::class, 'cariBarang'])->name('api.cari-barang-jual');
    Route::get('/api/cari-pelanggan', [PenjualanController::class, 'cariPelanggan'])->name('api.cari-pelanggan');
    Route::resource('penjualan', PenjualanController::class);
    Route::get('penjualan/{id}/struk', [PenjualanController::class, 'struk'])->name('penjualan.struk');

    // Laporan Penjualan (Kasir boleh lihat riwayat & cetak struk)
    Route::get('/laporan/penjualan', [LaporanPenjualanController::class, 'index'])->name('laporan.penjualan');
    Route::get('/laporan/penjualan/detail/{id}', [LaporanPenjualanController::class, 'detail'])->name('laporan.penjualan.detail');
    Route::get('/laporan/penjualan/pdf', [LaporanPenjualanController::class, 'pdf'])->name('laporan.penjualan.pdf');
    Route::get('/laporan/penjualan/csv', [LaporanPenjualanController::class, 'csv'])->name('laporan.penjualan.csv');

    // Kasir hanya boleh MELIHAT daftar barang dan PRINT barcode
    Route::get('barang-servis', [BarangServisController::class, 'index'])->name('barang-servis.index');
    Route::get('barang-servis/barcode/{id}', [BarangServisController::class, 'printBarcode'])->name('barang-servis.barcode');
});

// ==========================================
// ROUTE KHUSUS ADMIN (KASIR DIBLOKIR 100%)
// ==========================================
// Menggunakan alias middleware 'admin' yang baru kita buat
Route::middleware(['auth', 'admin'])->group(function () {

    // Pengaturan Bengkel & Manajemen User
    Route::get('/pengaturan-bengkel', [PengaturanBengkelController::class, 'index'])->name('pengaturan.bengkel');
    Route::put('/pengaturan-bengkel/update', [PengaturanBengkelController::class, 'update'])->name('pengaturan.bengkel.update');
    
    // Rute Tambahan untuk Menghapus Logo / Favicon
    Route::post('/pengaturan-bengkel/hapus-gambar/{tipe}', [PengaturanBengkelController::class, 'hapusGambar'])->name('pengaturan.bengkel.hapus-gambar');

    Route::resource('pengguna', PenggunaController::class);
    Route::post('pengguna/{id}/reset', [PenggunaController::class, 'reset'])->name('pengguna.reset');
    Route::post('pengguna/{id}/pulihkan', [PenggunaController::class, 'restore'])->name('pengguna.restore');
    Route::patch('pengguna/{id}/status', [PenggunaController::class, 'updateStatus'])->name('pengguna.status');

    // Pembatalan Penjualan (Hanya Admin yang bisa membatalkan transaksi yang sudah terjadi)
    Route::post('/laporan/penjualan/batal/{id}', [LaporanPenjualanController::class, 'batal'])->name('laporan.penjualan.batal');

    // Master Data Rahasia (Supplier & Mekanik)
    Route::resource('supplier', SupplierController::class);
    Route::post('supplier/{id}/pulihkan', [SupplierController::class, 'restore'])->name('supplier.restore');

    Route::resource('mekanik', MekanikController::class);
    Route::post('mekanik/{id}/pulihkan', [MekanikController::class, 'restore'])->name('mekanik.restore');
    Route::patch('mekanik/{id}/status', [MekanikController::class, 'updateStatus'])->name('mekanik.status');

    // Master Barang & Servis (Kasir tidak boleh ubah stok dan harga)
    Route::resource('barang-servis', BarangServisController::class)->except(['index']);
    Route::get('barang-servis-pdf', [BarangServisController::class, 'exportPdf'])->name('barang-servis.pdf');
    Route::get('barang-servis-export', [BarangServisController::class, 'exportExcel'])->name('barang-servis.export');
    Route::post('barang-servis-import', [BarangServisController::class, 'importExcel'])->name('barang-servis.import');
    
    // Laporan Stok (Masuk zona Admin karena memuat info Harga Modal)
    Route::get('/laporan/stok', [LaporanStokController::class, 'index'])->name('laporan.stok');
    Route::get('/laporan/stok/pdf', [LaporanStokController::class, 'pdf'])->name('laporan.stok.pdf');

    // Pembelian (Kulakan) & Laporan Pembelian (Mutlak zona Admin)
    Route::resource('pembelian', PembelianController::class);
    Route::get('/api/cari-barang', [PembelianController::class, 'cariBarang'])->name('api.cari-barang');
    Route::get('/laporan/pembelian', [LaporanPembelianController::class, 'index'])->name('laporan.pembelian');
    Route::get('/laporan/pembelian/detail/{id}', [LaporanPembelianController::class, 'detail'])->name('laporan.pembelian.detail');
    Route::post('/laporan/pembelian/batal/{id}', [LaporanPembelianController::class, 'batal'])->name('laporan.pembelian.batal');
    Route::get('/laporan/pembelian/pdf', [LaporanPembelianController::class, 'pdf'])->name('laporan.pembelian.pdf');
    Route::get('/laporan/pembelian/csv', [LaporanPembelianController::class, 'csv'])->name('laporan.pembelian.csv');

    // Penggajian Mekanik (Rahasia Keuangan)
    Route::get('/penggajian', [PenggajianController::class, 'index'])->name('penggajian.index');
    Route::get('/penggajian/rincian/{id}', [PenggajianController::class, 'rincian'])->name('penggajian.rincian');
    Route::get('/penggajian/cek-periode/{id}', [PenggajianController::class, 'cekPeriode'])->name('penggajian.cek-periode');
    Route::post('/penggajian/cairkan/{id}', [PenggajianController::class, 'cairkan'])->name('penggajian.cairkan');
    Route::get('/penggajian/riwayat-rincian/{id_penggajian}', [PenggajianController::class, 'rincianRiwayat'])->name('penggajian.riwayat-rincian');
    Route::get('/penggajian/resend-wa/{id_penggajian}', [PenggajianController::class, 'resendWa'])->name('penggajian.resend-wa');
});