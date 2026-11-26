@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<style>
    /* Premium Modern UI CSS */
    .modern-card { border-radius: 12px; border: 1px solid rgba(0,0,0,0.05); box-shadow: 0 4px 12px rgba(0,0,0,0.02); transition: all 0.3s ease; }
    .modern-card:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,0.06); }
    .icon-box { width: 42px; height: 42px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; }
    
    /* Soft Colors for Master Data */
    .bg-soft-success { background-color: #d1fae5; color: #059669; }
    .bg-soft-warning { background-color: #fffbeb; color: #d97706; }
    .bg-soft-danger { background-color: #fef2f2; color: #dc2626; }
    .bg-soft-info { background-color: #e0f2fe; color: #0284c7; }
    .bg-soft-primary { background-color: #eff6ff; color: #2563eb; }
    .bg-soft-dark { background-color: #f8fafc; color: #475569; }

    /* Elegant Gradients for Finance Cards */
    .grad-blue { background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); }
    .grad-purple { background: linear-gradient(135deg, #4c1d95 0%, #8b5cf6 100%); }
    .grad-pink { background: linear-gradient(135deg, #831843 0%, #ec4899 100%); }
    .grad-red { background: linear-gradient(135deg, #7f1d1d 0%, #ef4444 100%); }
    .grad-orange { background: linear-gradient(135deg, #78350f 0%, #f59e0b 100%); }
    .grad-green { background: linear-gradient(135deg, #064e3b 0%, #10b981 100%); }

    /* Typography & Utilities */
    .text-xs { font-size: 0.72rem !important; }
    .text-sm { font-size: 0.85rem !important; }
    .glass-panel { background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(8px); border-radius: 8px; border: 1px solid rgba(255,255,255,0.25); }
    .watermark-icon { font-size: 4.5rem !important; right: -15px !important; bottom: -20px !important; opacity: 0.08; position: absolute; transform: rotate(-15deg); }
    
    .table-modern td, .table-modern th { border-top: 1px dashed #e2e8f0; vertical-align: middle; padding: 0.5rem 0.5rem; font-size: 0.8rem;}
    .table-modern thead th { border-bottom: 2px solid #e2e8f0; border-top: none; color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.7rem; letter-spacing: 0.5px;}

    /* Kotak list dengan scrollbar di sisi kanan + header tabel menempel */
    .scroll-list { max-height: 200px; overflow-y: scroll; scrollbar-width: thin; scrollbar-color: #cbd5e1 #f1f5f9; }
    .scroll-list::-webkit-scrollbar { width: 6px; }
    .scroll-list::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 10px; }
    .scroll-list::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    .scroll-list::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    .scroll-list thead th { position: sticky; top: 0; z-index: 2; background: #f8fafc; box-shadow: 0 2px 0 #e2e8f0; }

    /* Kotak Peringatan Stok: di layar lebar (laptop/tablet landscape) tingginya mengikuti kotak Kas & Omzet di sebelahnya */
    @media (min-width: 992px) {
        .stok-card { display: flex; flex-direction: column; }
        .stok-card .stok-body { flex: 1 1 auto; position: relative; min-height: 200px; }
        .stok-card .stok-scroll { position: absolute; top: 0; right: 0; bottom: 0; left: 0; max-height: none; }
    }

    /* Ikon info (i) + popup penjelasan grafik */
    .info-wrap { position: relative; display: inline-block; }
    .info-btn { background: none; border: 0; padding: 2px 6px; color: #94a3b8; font-size: 1.05rem; line-height: 1; cursor: pointer; border-radius: 50%; transition: color 0.2s ease; }
    .info-btn:hover, .info-btn:focus-visible, .info-wrap.open .info-btn { color: #2563eb; outline: none; }
    .info-pop { display: none; position: absolute; right: 0; bottom: calc(100% + 10px); width: 310px; max-width: calc(100vw - 48px); background: #1e293b; color: #f1f5f9; border-radius: 10px; padding: 12px 14px; font-size: 0.78rem; line-height: 1.55; text-align: left; box-shadow: 0 10px 30px rgba(0,0,0,0.25); z-index: 50; }
    .info-pop::after { content: ""; position: absolute; right: 12px; bottom: -6px; width: 12px; height: 12px; background: #1e293b; transform: rotate(45deg); }
    .info-pop strong { display: block; color: #7dd3fc; font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.4px; margin-bottom: 2px; }
    .info-pop p { margin: 0 0 8px 0; }
    .info-pop p:last-child { margin-bottom: 0; }
    .info-wrap.open .info-pop { display: block; }
    @media (hover: hover) { .info-wrap:hover .info-pop { display: block; } }

    /* Filter kecil di dalam kotak grafik Zona 4 */
    .chart-filter .form-control { font-size: 0.75rem; font-weight: 600; padding: 0.25rem 0.5rem; min-width: 0; }
    .chart-filter .btn { font-size: 0.75rem; font-weight: 700; padding: 0.25rem 0.75rem; }

    /* RESPONSIVE MOBILE FIXES */
    @media (max-width: 767.98px) {
        .icon-box { width: 34px; height: 34px; font-size: 1rem; border-radius: 8px; }
        .master-value { font-size: 1.1rem !important; }
        .watermark-icon { font-size: 3.5rem !important; right: -10px !important; bottom: -15px !important; }
        .finance-value { font-size: 1.5rem !important; }
        .glass-panel { font-size: 0.65rem !important; padding: 0.2rem 0.5rem !important; margin-top: 0.25rem !important; }
    }
</style>

<!-- HEADER -->
<div class="mb-4 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-end border-bottom pb-2 gap-2">
    <div>
        <h4 class="m-0 text-dark fw-bold" style="letter-spacing: -0.5px;">Dashboard System</h4>
        <p class="text-muted mb-0 fs-7">Ringkasan performa dan aktivitas bengkel secara *real-time*.</p>
    </div>
    <span class="badge bg-white text-dark border shadow-sm px-3 py-2 text-sm fw-semibold"><i class="bi bi-calendar-event text-primary me-1"></i> {{ \Carbon\Carbon::parse($hariIni)->translatedFormat('l, d F Y') }}</span>
</div>

<!-- ========================================== -->
<!-- 1. MASTER DATA WIDGETS (Semua Role) -->
<!-- ========================================== -->
<div class="row g-2 g-md-3 mb-4">
    <div class="col-6 col-lg-2">
        <a href="{{ Auth::user()->role === 'admin' ? route('supplier.index') : '#' }}" class="text-decoration-none">
            <div class="card modern-card h-100">
                <div class="card-body d-flex align-items-center p-2 p-md-3">
                    <div class="icon-box bg-soft-success me-2 me-md-3"><i class="bi bi-truck"></i></div>
                    <div>
                        <h4 class="mb-0 fw-bolder text-dark lh-1 master-value">{{ $dataMaster['supplier'] }}</h4>
                        <small class="text-muted fw-bold text-uppercase text-xs d-block text-truncate">Supplier</small>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-lg-2">
        <a href="{{ route('pelanggan.index') ?? '#' }}" class="text-decoration-none">
            <div class="card modern-card h-100">
                <div class="card-body d-flex align-items-center p-2 p-md-3">
                    <div class="icon-box bg-soft-warning me-2 me-md-3"><i class="bi bi-people"></i></div>
                    <div>
                        <h4 class="mb-0 fw-bolder text-dark lh-1 master-value">{{ $dataMaster['pelanggan'] }}</h4>
                        <small class="text-muted fw-bold text-uppercase text-xs d-block text-truncate">Customer</small>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-lg-2">
        <a href="{{ route('barang-servis.index') ?? '#' }}" class="text-decoration-none">
            <div class="card modern-card h-100">
                <div class="card-body d-flex align-items-center p-2 p-md-3">
                    <div class="icon-box bg-soft-danger me-2 me-md-3"><i class="bi bi-box-seam"></i></div>
                    <div>
                        <h4 class="mb-0 fw-bolder text-dark lh-1 master-value">{{ $dataMaster['barang'] }}</h4>
                        <small class="text-muted fw-bold text-uppercase text-xs d-block text-truncate">Item Barang</small>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-lg-2">
        <a href="{{ route('barang-servis.index') ?? '#' }}" class="text-decoration-none">
            <div class="card modern-card h-100">
                <div class="card-body d-flex align-items-center p-2 p-md-3">
                    <div class="icon-box bg-soft-primary me-2 me-md-3"><i class="bi bi-tools"></i></div>
                    <div>
                        <h4 class="mb-0 fw-bolder text-dark lh-1 master-value">{{ $dataMaster['servis'] }}</h4>
                        <small class="text-muted fw-bold text-uppercase text-xs d-block text-truncate">Jenis Servis</small>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-lg-2">
        <a href="{{ Auth::user()->role === 'admin' ? route('penggajian.index') : '#' }}" class="text-decoration-none">
            <div class="card modern-card h-100">
                <div class="card-body d-flex align-items-center p-2 p-md-3">
                    <div class="icon-box bg-soft-dark me-2 me-md-3"><i class="bi bi-person-gear"></i></div>
                    <div>
                        <h4 class="mb-0 fw-bolder text-dark lh-1 master-value">{{ $dataMaster['mekanik'] }}</h4>
                        <small class="text-muted fw-bold text-uppercase text-xs d-block text-truncate">Mekanik</small>
                    </div>
                </div>
            </div>
        </a>
    </div>
    @if(Auth::user()->role === 'admin')
    <div class="col-6 col-lg-2">
        <a href="{{ route('pengguna.index') ?? '#' }}" class="text-decoration-none">
            <div class="card modern-card h-100">
                <div class="card-body d-flex align-items-center p-2 p-md-3">
                    <div class="icon-box bg-soft-info me-2 me-md-3"><i class="bi bi-shield-lock"></i></div>
                    <div>
                        <h4 class="mb-0 fw-bolder text-dark lh-1 master-value">{{ $dataMaster['pengguna'] }}</h4>
                        <small class="text-muted fw-bold text-uppercase text-xs d-block text-truncate">Admin User</small>
                    </div>
                </div>
            </div>
        </a>
    </div>
    @endif
</div>

<!-- ========================================== -->
<!-- 2. INFO OPERASIONAL HARI INI -->
<!-- ========================================== -->
<div class="row g-3 g-md-4 mb-4">
    <!-- Peringatan Stok -->
    <div class="col-lg-6">
        <div class="card modern-card h-100 border-top-0 stok-card" style="border-top: 4px solid #ef4444 !important;">
            <div class="card-header bg-white border-bottom-0 py-3 d-flex justify-content-between align-items-center">
                <h6 class="card-title text-dark fw-bold mb-0 text-sm"><i class="bi bi-exclamation-octagon text-danger me-1"></i> Peringatan Stok</h6>
                <!-- TAUTAN DINAMIS CEK GUDANG -->
                <a href="{{ Auth::user()->role === 'admin' ? route('laporan.stok') : route('barang-servis.index') }}" class="btn btn-sm btn-outline-danger rounded-pill px-2 px-md-3 fw-bold text-xs">Cek Gudang</a>
            </div>
            <div class="card-body p-0 stok-body">
                <div class="table-responsive scroll-list stok-scroll">
                    <table class="table table-modern mb-0">
                        <tbody>
                            @forelse($stokHabis as $sh)
                            <tr>
                                <td class='ps-3 ps-md-4 text-danger fw-bold'><i class='bi bi-circle-fill me-2' style='font-size:5px;'></i> {{ $sh->nama }}</td>
                                <td class='text-end pe-3 pe-md-4'><span class='badge bg-danger px-2 py-1 rounded-pill'>Habis (0)</span></td>
                            </tr>
                            @empty
                            @endforelse

                            @forelse($stokMenipis as $sm)
                            <tr>
                                <td class='ps-3 ps-md-4 text-dark fw-semibold'><i class='bi bi-circle-fill text-warning me-2' style='font-size:5px;'></i> {{ $sm->nama }}</td>
                                <td class='text-end pe-3 pe-md-4'><span class='badge bg-warning text-dark px-2 py-1 rounded-pill'>Sisa: {{ $sm->stok }}</span></td>
                            </tr>
                            @empty
                                @if($stokHabis->isEmpty())
                                <tr><td colspan='2' class='text-center py-5 text-muted'><i class='bi bi-check-circle-fill text-success fs-2 mb-2 d-block'></i><span class="fw-bold">Stok gudang aman</span></td></tr>
                                @endif
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Omzet Hari Ini -->
    <div class="col-lg-6">
        <div class="card modern-card h-100 border-top-0" style="border-top: 4px solid rgb(45, 176, 133) !important;">
            <div class="card-header bg-white border-bottom-0 py-3 d-flex justify-content-between align-items-center">
                <h6 class="card-title fw-bold mb-0 text-dark text-sm"><i class="bi bi-wallet2 text-success me-1"></i> Kas & Omzet Hari Ini</h6>
            </div>
            <div class="card-body py-1 px-3 px-md-4">
                <div class="row align-items-center mb-3">
                    <div class="col-12 col-md-7 border-md-end border-bottom border-md-bottom-0 text-center text-md-start pb-3 pb-md-0 mb-3 mb-md-0">
                        <small class="text-muted fw-bold text-xs text-uppercase mb-1 d-block">TOTAL PENDAPATAN KOTOR</small>
                        <h2 class="text-success fw-bolder mb-0 finance-value" style="letter-spacing: -1px;">Rp {{ number_format($omzetTotalHariIni, 0, ',', '.') }}</h2>
                    </div>
                    <div class="col-12 col-md-5 ps-md-4 text-center text-md-start">
                        <div class="row">
                            <div class="col-6 col-md-12 mb-md-3">
                                <p class="text-muted text-uppercase mb-1 text-xs fw-bold"><i class="bi bi-cash text-success me-1"></i> Uang Laci</p>
                                <span class="text-dark fw-bolder text-sm">Rp {{ number_format($tunaiHariIni, 0, ',', '.') }}</span>
                            </div>
                            <div class="col-6 col-md-12">
                                <p class="text-muted text-uppercase mb-1 text-xs fw-bold"><i class="bi bi-bank text-primary me-1"></i> Rekening</p>
                                <span class="text-dark fw-bolder text-sm">Rp {{ number_format($transferHariIni, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row text-center border-top pt-3 bg-light rounded-3 p-2 mx-0">
                    <div class="col-6 border-end">
                        <p class="text-muted text-uppercase mb-1 fw-bold text-xs">Penjualan Barang</p>
                        <span class="text-dark fw-bolder text-sm">Rp {{ number_format($omzetBarangHariIni, 0, ',', '.') }}</span>
                    </div>
                    <div class="col-6">
                        <p class="text-muted text-uppercase mb-1 fw-bold text-xs">Jasa Servis</p>
                        <span class="text-dark fw-bolder text-sm">Rp {{ number_format($omzetServisHariIni, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        
            <!-- Total diskon hari ini -->
            <div class="d-flex justify-content-between align-items-center gap-2 mt-2 px-3 py-2 rounded-3" style="background-color: #fffbeb;">
                <span class="text-muted text-uppercase fw-bold text-xs"><i class="bi bi-tag-fill text-warning me-1"></i> Total Diskon Diterapkan Hari Ini</span>
                <span class="text-danger fw-bolder text-sm text-nowrap">- Rp {{ number_format($diskonHariIni, 0, ',', '.') }}</span>
            </div>

            <!-- Keterangan cara membaca angka -->
            <div class="text-muted text-xs lh-base mt-3 mb-3 px-1">
                <div class="fw-bold text-uppercase mb-1"><i class="bi bi-info-circle me-1"></i> Cara membaca angka di kotak ini</div>
                <ul class="mb-0 ps-3">
                    <li><strong>Total Pendapatan Kotor</strong> adalah uang yang benar-benar dibayar pelanggan hari ini, <strong>sudah dipotong diskon</strong>. Hanya nota yang berstatus selesai yang dihitung.</li>
                    <li><strong>Uang Laci</strong> adalah nota yang dibayar tunai, dan <strong>Rekening</strong> adalah nota yang dibayar transfer. Keduanya dijumlahkan sama dengan Total Pendapatan Kotor.</li>
                    <li><strong>Penjualan Barang</strong> dan <strong>Jasa Servis</strong> adalah harga item <strong>sebelum diskon</strong>.</li>
                    <li>Karena itu: <strong>Barang + Servis − Diskon = Total Pendapatan Kotor</strong>.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Terjual Hari Ini -->
<div class="row g-3 g-md-4 mb-4">
    <div class="col-lg-6">
        <div class="card modern-card h-100">
            <div class="card-header bg-white py-3 border-bottom-0">
                <h6 class="fw-bold mb-0 text-sm"><i class="bi bi-fire text-danger me-1"></i> Barang Terjual Hari Ini</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive scroll-list">
                    <table class="table table-modern mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-3 ps-md-4" width="10%">#</th>
                                <th>Nama Barang</th>
                                <th class="text-end pe-3 pe-md-4" width="25%">Terjual</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($barangLarisHariIni as $b)
                            <tr>
                                <td class='ps-3 ps-md-4 text-muted fw-bold'>{{ $loop->iteration }}</td>
                                <td class='fw-bold text-dark text-truncate' style="max-width: 150px;" title="{{ $b->nama_item }}">{{ $b->nama_item }}</td>
                                <td class='text-end pe-3 pe-md-4'><span class='badge bg-soft-info text-dark rounded-pill px-2 px-md-3'>{{ number_format($b->total_qty, 0) }} pcs</span></td>
                            </tr>
                            @empty
                            <tr><td colspan='3' class='text-center py-4 text-muted fw-semibold'>Belum ada transaksi hari ini</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card modern-card h-100">
            <div class="card-header bg-white py-3 border-bottom-0">
                <h6 class="fw-bold mb-0 text-sm"><i class="bi bi-star-fill text-warning me-1"></i> Servis Hari Ini</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive scroll-list">
                    <table class="table table-modern mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-3 ps-md-4" width="10%">#</th>
                                <th>Nama Servis</th>
                                <th class="text-end pe-3 pe-md-4" width="25%">Digunakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($servisLarisHariIni as $s)
                            <tr>
                                <td class='ps-3 ps-md-4 text-muted fw-bold'>{{ $loop->iteration }}</td>
                                <td class='fw-bold text-dark text-truncate' style="max-width: 150px;" title="{{ $s->nama_item }}">{{ $s->nama_item }}</td>
                                <td class='text-end pe-3 pe-md-4'><span class='badge bg-soft-primary text-primary rounded-pill px-2 px-md-3'>{{ number_format($s->total_qty, 0) }} kali</span></td>
                            </tr>
                            @empty
                            <tr><td colspan='3' class='text-center py-4 text-muted fw-semibold'>Belum ada servis hari ini</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Terlaris 30 Hari Terakhir -->
<div class="row g-3 g-md-4 mb-4">
    <div class="col-lg-6">
        <div class="card modern-card h-100">
            <div class="card-header bg-white py-3 border-bottom-0">
                <h6 class="fw-bold mb-0 text-sm"><i class="bi bi-trophy-fill text-danger me-1"></i> Barang Terlaris (30 Hari Terakhir)</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive scroll-list">
                    <table class="table table-modern mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-3 ps-md-4" width="10%">#</th>
                                <th>Nama Barang</th>
                                <th class="text-end pe-3 pe-md-4" width="25%">Terjual</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($barangLaris30Hari as $b)
                            <tr>
                                <td class='ps-3 ps-md-4 text-muted fw-bold'>{{ $loop->iteration }}</td>
                                <td class='fw-bold text-dark text-truncate' style="max-width: 150px;" title="{{ $b->nama_item }}">{{ $b->nama_item }}</td>
                                <td class='text-end pe-3 pe-md-4'><span class='badge bg-soft-info text-dark rounded-pill px-2 px-md-3'>{{ number_format($b->total_qty, 0) }} pcs</span></td>
                            </tr>
                            @empty
                            <tr><td colspan='3' class='text-center py-4 text-muted fw-semibold'>Belum ada transaksi barang dalam 30 hari terakhir</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card modern-card h-100">
            <div class="card-header bg-white py-3 border-bottom-0">
                <h6 class="fw-bold mb-0 text-sm"><i class="bi bi-award-fill text-warning me-1"></i> Servis Teratas (30 Hari Terakhir)</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive scroll-list">
                    <table class="table table-modern mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-3 ps-md-4" width="10%">#</th>
                                <th>Nama Servis</th>
                                <th class="text-end pe-3 pe-md-4" width="25%">Digunakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($servisTeratas30Hari as $s)
                            <tr>
                                <td class='ps-3 ps-md-4 text-muted fw-bold'>{{ $loop->iteration }}</td>
                                <td class='fw-bold text-dark text-truncate' style="max-width: 150px;" title="{{ $s->nama_item }}">{{ $s->nama_item }}</td>
                                <td class='text-end pe-3 pe-md-4'><span class='badge bg-soft-primary text-primary rounded-pill px-2 px-md-3'>{{ number_format($s->total_qty, 0) }} kali</span></td>
                            </tr>
                            @empty
                            <tr><td colspan='3' class='text-center py-4 text-muted fw-semibold'>Belum ada servis dalam 30 hari terakhir</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@if(Auth::user()->role === 'admin')
<hr class="my-4 text-muted opacity-25">

<!-- ========================================================= -->
<!-- LAPORAN FINANSIAL & FILTER (KHUSUS ADMIN) -->
<!-- ========================================================= -->

<!-- FILTER PERIODE GLOBAL -->
<div class="card modern-card mt-4 mb-4 bg-white border border-light shadow-sm">
    <div class="card-body py-3 px-3 px-md-4">
        <form method="get" action="{{ route('dashboard') }}" class="row g-2 align-items-center m-0">
            <div class="col-12 col-md-3 text-center text-md-start mb-2 mb-md-0">
                <span class="fw-bolder text-primary fs-6"><i class="bi bi-funnel-fill me-1"></i> FILTER PERIODE</span>
            </div>
            <div class="col-12 col-md-3">
                <div class="input-group">
                    <span class="input-group-text bg-light border-0 text-sm fw-bold text-muted">Dari</span>
                    <input type="date" name="tgl1" value="{{ $tgl1 }}" class="form-control border-light bg-light text-sm fw-semibold">
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="input-group">
                    <span class="input-group-text bg-light border-0 text-sm fw-bold text-muted">S/d</span>
                    <input type="date" name="tgl2" value="{{ $tgl2 }}" class="form-control border-light bg-light text-sm fw-semibold">
                </div>
            </div>
            <div class="col-12 col-md-3">
                <button type="submit" class="btn btn-primary w-100 rounded-3 shadow-sm fw-bold"><i class="bi bi-search me-1"></i> Terapkan</button>
            </div>
        </form>
    </div>
</div>

<!-- ZONA 1: OMZET KOTOR -->
<h6 class="text-uppercase fw-bolder text-muted mb-2 text-sm" style="letter-spacing: 0.5px;"><i class="bi bi-arrow-up-circle-fill text-success me-1"></i>1. Arus Penjualan (Pendapatan Kotor)</h6>
<div class="row g-2 g-md-3 mb-4">
    <div class="col-lg-4">
        <div class="card modern-card h-100 grad-blue text-white">
            <div class="card-body p-3 p-xl-4 position-relative overflow-hidden">
                <i class="bi bi-box2 position-absolute watermark-icon"></i>
                <p class="text-uppercase mb-1 fw-bold text-xs text-white-50" style="letter-spacing: 1px;">Penjualan Barang</p>
                <h3 class="fw-bolder mb-0 finance-value">Rp {{ number_format($omzetBarang, 0, ',', '.') }}</h3>
                <div class="glass-panel px-2 py-1 mt-2 mt-lg-3 d-inline-block text-xs fw-semibold">{{ date('d M Y', strtotime($tgl1)) }} - {{ date('d M Y', strtotime($tgl2)) }}</div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card modern-card h-100 grad-purple text-white">
            <div class="card-body p-3 p-xl-4 position-relative overflow-hidden">
                <i class="bi bi-wrench-adjustable position-absolute watermark-icon"></i>
                <p class="text-uppercase mb-1 fw-bold text-xs text-white-50" style="letter-spacing: 1px;">Jasa Servis</p>
                <h3 class="fw-bolder mb-0 finance-value">Rp {{ number_format($omzetServis, 0, ',', '.') }}</h3>
                <div class="glass-panel px-2 py-1 mt-2 mt-lg-3 d-inline-block text-xs fw-semibold">{{ date('d M Y', strtotime($tgl1)) }} - {{ date('d M Y', strtotime($tgl2)) }}</div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card modern-card h-100 grad-pink text-white">
            <div class="card-body p-3 p-xl-4 position-relative overflow-hidden">
                <i class="bi bi-wallet2 position-absolute watermark-icon"></i>
                <p class="text-uppercase mb-1 fw-bold text-xs text-white-50" style="letter-spacing: 1px;">Omzet Gabungan</p>
                <h3 class="fw-bolder mb-0 finance-value">Rp {{ number_format($omzetGabungan, 0, ',', '.') }}</h3>
                <div class="glass-panel px-2 py-1 mt-2 mt-lg-3 d-inline-block text-xs fw-semibold">{{ date('d M Y', strtotime($tgl1)) }} - {{ date('d M Y', strtotime($tgl2)) }}</div>
            </div>
        </div>
    </div>
</div>

<!-- ZONA 2: PENGELUARAN (Termasuk Gaji) -->
<h6 class="text-uppercase fw-bolder text-muted mt-4 mb-2 text-sm" style="letter-spacing: 0.5px;"><i class="bi bi-arrow-down-circle-fill text-danger me-1"></i>2. Arus Keluar (Hutang & Belanja Modal)</h6>
<div class="row g-2 g-md-3 mb-4">
    <div class="col-lg-4">
        <div class="card modern-card h-100 grad-red text-white">
            <div class="card-body p-3 p-xl-4 position-relative overflow-hidden">
                <i class="bi bi-cart-x position-absolute watermark-icon"></i>
                <p class="text-uppercase mb-1 fw-bold text-xs text-white-50" style="letter-spacing: 1px;">Belanja Supplier</p>
                <h3 class="fw-bolder mb-0 finance-value">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h3>
                <div class="glass-panel px-2 py-1 mt-2 mt-lg-3 d-inline-block text-xs fw-semibold">{{ date('d M Y', strtotime($tgl1)) }} - {{ date('d M Y', strtotime($tgl2)) }}</div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <a href="{{ route('penggajian.index') ?? '#' }}" class="text-decoration-none">
            <div class="card modern-card h-100 grad-orange text-white">
                <div class="card-body p-3 p-xl-4 position-relative overflow-hidden">
                    <i class="bi bi-person-lines-fill position-absolute watermark-icon"></i>
                    <p class="text-uppercase mb-1 fw-bold text-xs text-white-50" style="letter-spacing: 1px;">Gaji Mekanik Belum Cair</p>
                    <h3 class="fw-bolder mb-0 finance-value">Rp {{ number_format($gajiBelumCair, 0, ',', '.') }}</h3>
                    <div class="glass-panel px-2 py-1 mt-2 mt-lg-3 d-inline-block text-xs fw-semibold text-white">Hutang Komisi Aktif <i class="bi bi-arrow-right ms-1"></i></div>
                </div>
            </div>
        </a>
    </div>
</div>

<!-- ZONA 3: LABA BERSIH -->
<h6 class="text-uppercase fw-bolder text-muted mt-4 mb-2 text-sm" style="letter-spacing: 0.5px;"><i class="bi bi-gem text-success me-1"></i>3. Hasil Akhir (Laba Bersih)</h6>
<div class="row g-2 g-md-3 mb-5">
    <div class="col-lg-4">
        <div class="card modern-card h-100 grad-green text-white" style="opacity: 0.85;">
            <div class="card-body p-3 p-xl-4 position-relative overflow-hidden">
                <i class="bi bi-box-seam position-absolute watermark-icon"></i>
                <p class="text-uppercase mb-1 fw-bold text-xs text-white-50" style="letter-spacing: 1px;">Laba Penjualan Barang</p>
                <h3 class="fw-bolder mb-0 finance-value">Rp {{ number_format($totalLabaBarang, 0, ',', '.') }}</h3>
                <div class="glass-panel px-2 py-1 mt-2 mt-lg-3 d-inline-block text-xs fw-semibold">{{ date('d M Y', strtotime($tgl1)) }} - {{ date('d M Y', strtotime($tgl2)) }}</div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card modern-card h-100 grad-green text-white" style="opacity: 0.95;">
            <div class="card-body p-3 p-xl-4 position-relative overflow-hidden">
                <i class="bi bi-tools position-absolute watermark-icon"></i>
                <p class="text-uppercase mb-1 fw-bold text-xs text-white-50" style="letter-spacing: 1px;">Laba Jasa Servis</p>
                <h3 class="fw-bolder mb-0 finance-value">Rp {{ number_format($totalLabaServis, 0, ',', '.') }}</h3>
                <div class="glass-panel px-2 py-1 mt-2 mt-lg-3 d-inline-block text-xs fw-semibold">{{ date('d M Y', strtotime($tgl1)) }} - {{ date('d M Y', strtotime($tgl2)) }}</div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card modern-card h-100 grad-green text-white">
            <div class="card-body p-3 p-xl-4 position-relative overflow-hidden">
                <i class="bi bi-piggy-bank position-absolute watermark-icon"></i>
                <p class="text-uppercase mb-1 fw-bold text-xs text-white-50" style="letter-spacing: 1px;">Total Laba Gabungan</p>
                <h3 class="fw-bolder mb-0 finance-value">Rp {{ number_format($totalLabaGabungan, 0, ',', '.') }}</h3>
                <div class="glass-panel px-2 py-1 mt-2 mt-lg-3 d-inline-block text-xs fw-semibold">{{ date('d M Y', strtotime($tgl1)) }} - {{ date('d M Y', strtotime($tgl2)) }}</div>
                <div class="text-xs text-white-50 mt-2 position-relative">Laba barang + servis - komisi mekanik (Rp {{ number_format($komisiMekanik, 0, ',', '.') }}) - diskon (Rp {{ number_format($diskonAdmin, 0, ',', '.') }})</div>
            </div>
        </div>
    </div>
</div>

<hr class="mb-4 text-muted opacity-25">

<!-- CHARTS SECTION MODERN (DENGAN RATA-RATA) -->
<div class="row g-3 g-md-4">
    <!-- Sales Chart (BAR) -->
    <div class="col-lg-6">
        <div class="card modern-card h-100">
            <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                <h6 class="card-title mb-0 fw-bolder text-dark text-sm">Tren Penjualan Barang</h6>
                <span class="badge bg-soft-info text-primary fw-bold text-xs" title="Rata-rata penjualan barang per hari">Rp {{ number_format($avgBarang, 0, ',', '.') }} / hari</span>
            </div>
            <div class="card-body pt-0 pb-3 px-3">
                <div style="position: relative; height:200px; width:100%;">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
            <div class="card-footer bg-white border-0 pt-0 pb-2 px-3 d-flex justify-content-end">
                <div class="info-wrap">
                    <button type="button" class="info-btn" aria-label="Penjelasan grafik" aria-expanded="false"><i class="bi bi-info-circle"></i></button>
                    <div class="info-pop" role="tooltip">
                        <p><strong>Data dari mana?</strong>Dari semua nota penjualan yang sudah selesai. Bagian yang diambil hanya penjualan barang (sparepart), lalu dijumlahkan per hari sesuai Filter Periode di atas.</p>
                        <p><strong>Gunanya apa?</strong>Untuk melihat hari mana barang paling laku dan hari mana sepi. Batang yang tinggi berarti penjualan barang hari itu banyak. Angka di pojok kanan atas adalah rata-rata penjualan barang per hari.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Services Chart (BAR) -->
    <div class="col-lg-6">
        <div class="card modern-card h-100">
            <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                <h6 class="card-title mb-0 fw-bolder text-dark text-sm">Tren Jasa Servis</h6>
                <span class="badge bg-soft-primary text-primary fw-bold text-xs" title="Rata-rata pendapatan servis per hari">Rp {{ number_format($avgServis, 0, ',', '.') }} / hari</span>
            </div>
            <div class="card-body pt-0 pb-3 px-3">
                <div style="position: relative; height:200px; width:100%;">
                    <canvas id="servicesChart"></canvas>
                </div>
            </div>
            <div class="card-footer bg-white border-0 pt-0 pb-2 px-3 d-flex justify-content-end">
                <div class="info-wrap">
                    <button type="button" class="info-btn" aria-label="Penjelasan grafik" aria-expanded="false"><i class="bi bi-info-circle"></i></button>
                    <div class="info-pop" role="tooltip">
                        <p><strong>Data dari mana?</strong>Dari semua nota penjualan yang sudah selesai. Bagian yang diambil hanya uang jasa servis (ongkos kerja), lalu dijumlahkan per hari sesuai Filter Periode di atas.</p>
                        <p><strong>Gunanya apa?</strong>Untuk melihat hari mana bengkel paling ramai servis. Batang yang tinggi berarti pendapatan servis hari itu besar. Angka di pojok kanan atas adalah rata-rata pendapatan servis per hari.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Combined Omzet Chart (LINE) -->
    <div class="col-lg-6">
        <div class="card modern-card h-100">
            <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                <h6 class="card-title mb-0 fw-bolder text-dark text-sm">Pendapatan Kotor (Barang + Jasa)</h6>
                <span class="badge bg-soft-danger text-danger fw-bold text-xs" title="Rata-rata total pendapatan kotor per hari">Rp {{ number_format($avgOmzet, 0, ',', '.') }} / hari</span>
            </div>
            <div class="card-body pt-0 pb-3 px-3">
                <div style="position: relative; height:200px; width:100%;">
                    <canvas id="combinedOmzetChart"></canvas>
                </div>
            </div>
            <div class="card-footer bg-white border-0 pt-0 pb-2 px-3 d-flex justify-content-end">
                <div class="info-wrap">
                    <button type="button" class="info-btn" aria-label="Penjelasan grafik" aria-expanded="false"><i class="bi bi-info-circle"></i></button>
                    <div class="info-pop" role="tooltip">
                        <p><strong>Data dari mana?</strong>Gabungan penjualan barang dan jasa servis dari nota yang sudah selesai, dijumlahkan per hari sesuai Filter Periode di atas.</p>
                        <p><strong>Gunanya apa?</strong>Untuk melihat total uang yang masuk dari pelanggan tiap hari. Angka ini masih kotor, artinya belum dikurangi modal barang, upah mekanik, dan diskon. Garis naik berarti usaha sedang ramai.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Profit Chart (LINE) -->
    <div class="col-lg-6">
        <div class="card modern-card h-100">
            <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                <h6 class="card-title mb-0 fw-bolder text-dark text-sm">Laba Bersih Keseluruhan</h6>
                <span class="badge bg-soft-success text-success fw-bold text-xs" title="Rata-rata laba bersih per hari">Rp {{ number_format($avgLaba, 0, ',', '.') }} / hari</span>
            </div>
            <div class="card-body pt-0 pb-3 px-3">
                <div style="position: relative; height:200px; width:100%;">
                    <canvas id="profitChart"></canvas>
                </div>
            </div>
            <div class="card-footer bg-white border-0 pt-0 pb-2 px-3 d-flex justify-content-end">
                <div class="info-wrap">
                    <button type="button" class="info-btn" aria-label="Penjelasan grafik" aria-expanded="false"><i class="bi bi-info-circle"></i></button>
                    <div class="info-pop" role="tooltip">
                        <p><strong>Data dari mana?</strong>Dihitung per hari dari nota yang sudah selesai: untung barang (harga jual dikurangi harga modal) ditambah uang jasa servis, lalu dikurangi komisi mekanik dan diskon.</p>
                        <p><strong>Gunanya apa?</strong>Untuk melihat uang yang benar-benar tersisa sebagai keuntungan tiap hari. Kalau garis turun ke bawah angka nol, berarti hari itu untungnya habis oleh komisi atau diskon.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<hr class="my-4 text-muted opacity-25">

<!-- ZONA 4: ANALISIS KOMPOSISI LABA & MODAL (setiap grafik punya filter sendiri) -->
<h6 id="zona4" class="text-uppercase fw-bolder text-muted mb-2 text-sm" style="letter-spacing: 0.5px; scroll-margin-top: 80px;"><i class="bi bi-pie-chart-fill text-primary me-1"></i>4. Analisis Presentase Laba & Belanja Modal</h6>
<div class="row g-3 g-md-4 mb-4">

    <!-- Bar ganda: Omzet vs Belanja Supplier (PER BULAN) -->
    <div class="col-lg-6">
        <div class="card modern-card h-100">
            <div class="card-header bg-white py-3 border-0">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h6 class="card-title mb-0 fw-bolder text-dark text-sm">Omzet vs Belanja Supplier (per Bulan)</h6>
                    @php $rasioBelanja = $totalOmzetBulanan > 0 ? ($totalBelanjaBulanan / $totalOmzetBulanan) * 100 : 0; @endphp
                    <span class="badge bg-soft-warning fw-bold text-xs text-nowrap" title="Total belanja supplier dibanding total omzet pada rentang bulan yang dipilih">Belanja = {{ number_format($rasioBelanja, 1, ',', '.') }}% omzet</span>
                </div>
                <form method="get" action="{{ route('dashboard') }}#zona4" class="chart-filter row g-2 align-items-center mt-1">
                    @foreach(request()->except(['bln1', 'bln2']) as $k => $v)
                        @if(is_scalar($v))<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif
                    @endforeach
                    <div class="col-12 col-sm-5">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light border-0 text-xs fw-bold text-muted">Dari</span>
                            <input type="month" name="bln1" value="{{ $bln1 }}" pattern="\d{4}-\d{2}" placeholder="YYYY-MM" class="form-control border-light bg-light" aria-label="Dari bulan">
                        </div>
                    </div>
                    <div class="col-12 col-sm-5">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light border-0 text-xs fw-bold text-muted">S/d</span>
                            <input type="month" name="bln2" value="{{ $bln2 }}" pattern="\d{4}-\d{2}" placeholder="YYYY-MM" class="form-control border-light bg-light" aria-label="Sampai bulan">
                        </div>
                    </div>
                    <div class="col-12 col-sm-2">
                        <button type="submit" class="btn btn-primary btn-sm rounded-3 w-100 px-2 text-nowrap"><i class="bi bi-search me-1"></i>Terapkan</button>
                    </div>
                </form>
            </div>
            <div class="card-body pt-0 pb-3 px-3">
                <div style="overflow-x: auto; overflow-y: hidden; -webkit-overflow-scrolling: touch;">
                    <div style="position: relative; height: 260px; width: 100%; min-width: {{ count($labelsPerbandingan) * 48 }}px;">
                        <canvas id="omzetVsBelanjaChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white border-0 pt-0 pb-2 px-3 d-flex justify-content-end">
                <div class="info-wrap">
                    <button type="button" class="info-btn" aria-label="Penjelasan grafik" aria-expanded="false"><i class="bi bi-info-circle"></i></button>
                    <div class="info-pop" role="tooltip">
                        <p><strong>Data dari mana?</strong>Batang pertama adalah total uang masuk dari penjualan (nota selesai) tiap bulan. Batang kedua adalah total uang yang dipakai belanja stok ke supplier (pembelian selesai) di bulan yang sama. Rentang bulan bisa Anda atur di kotak ini.</p>
                        <p><strong>Gunanya apa?</strong>Untuk mengecek apakah belanja stok sebanding dengan penjualan. Kalau batang belanja terus lebih tinggi dari omzet, bisa jadi stok menumpuk atau modal tertahan di gudang. Kalau belanja terlalu kecil, stok berisiko cepat habis.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Donat: Laba Barang vs Servis -->
    <div class="col-lg-6">
        <div class="card modern-card h-100">
            <div class="card-header bg-white py-3 border-0">
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <h6 class="card-title mb-0 fw-bolder text-dark text-sm">Presentase Laba (Barang vs Servis)</h6>
                    <span class="badge bg-soft-success fw-bold text-xs" title="Total laba barang + servis pada periode di bawah">Rp {{ number_format($labaDonutBarang + $labaDonutServis, 0, ',', '.') }}</span>
                </div>
                <form method="get" action="{{ route('dashboard') }}#zona4" class="chart-filter d-flex flex-wrap align-items-center gap-1 mt-2">
                    @foreach(request()->except(['laba_tgl1', 'laba_tgl2']) as $k => $v)
                        @if(is_scalar($v))<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif
                    @endforeach
                    <input type="date" name="laba_tgl1" value="{{ $labaTgl1 }}" class="form-control flex-grow-1" style="width:auto;" aria-label="Dari tanggal">
                    <span class="text-muted text-xs fw-bold">s/d</span>
                    <input type="date" name="laba_tgl2" value="{{ $labaTgl2 }}" class="form-control flex-grow-1" style="width:auto;" aria-label="Sampai tanggal">
                    <button type="submit" class="btn btn-primary rounded-3"><i class="bi bi-search me-1"></i>Terapkan</button>
                </form>
            </div>
            <div class="card-body pt-0 pb-3 px-3">
                @if($labaDonutBarang + $labaDonutServis > 0)
                <div style="position: relative; height:240px; width:100%;">
                    <canvas id="labaDonutChart"></canvas>
                </div>
                @else
                <div class="d-flex align-items-center justify-content-center text-muted fw-semibold text-sm" style="height:240px;">Belum ada data laba pada periode ini</div>
                @endif
            </div>
            <div class="card-footer bg-white border-0 pt-0 pb-2 px-3 d-flex justify-content-end">
                <div class="info-wrap">
                    <button type="button" class="info-btn" aria-label="Penjelasan grafik" aria-expanded="false"><i class="bi bi-info-circle"></i></button>
                    <div class="info-pop" role="tooltip">
                        <p><strong>Data dari mana?</strong>Dari nota penjualan yang sudah selesai pada tanggal yang Anda pilih di kotak ini (tidak ikut Filter Periode di atas). Untung barang = harga jual dikurangi harga modal. Untung servis = seluruh uang jasa, karena servis tidak ada modalnya.</p>
                        <p><strong>Gunanya apa?</strong>Untuk tahu keuntungan bengkel lebih banyak datang dari jualan barang atau dari jasa servis. Bagian yang lebih besar adalah sumber untung utama. Angka ini belum dikurangi komisi mekanik dan diskon.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Donat: Pendapatan per Mekanik -->
    <div class="col-lg-6">
        <div class="card modern-card h-100">
            <div class="card-header bg-white py-3 border-0">
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <h6 class="card-title mb-0 fw-bolder text-dark text-sm">Hasil Penjualan per Mekanik dan Tanpa Mekanik</h6>
                    <span class="badge bg-soft-primary fw-bold text-xs" title="Total pendapatan dari pekerjaan semua mekanik pada periode di bawah">Rp {{ number_format($totalMekanik, 0, ',', '.') }}</span>
                </div>
                <form method="get" action="{{ route('dashboard') }}#zona4" class="chart-filter d-flex flex-wrap align-items-center gap-1 mt-2">
                    @foreach(request()->except(['mek_tgl1', 'mek_tgl2']) as $k => $v)
                        @if(is_scalar($v))<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif
                    @endforeach
                    <input type="date" name="mek_tgl1" value="{{ $mekTgl1 }}" class="form-control flex-grow-1" style="width:auto;" aria-label="Dari tanggal">
                    <span class="text-muted text-xs fw-bold">s/d</span>
                    <input type="date" name="mek_tgl2" value="{{ $mekTgl2 }}" class="form-control flex-grow-1" style="width:auto;" aria-label="Sampai tanggal">
                    <button type="submit" class="btn btn-primary rounded-3"><i class="bi bi-search me-1"></i>Terapkan</button>
                </form>
            </div>
            <div class="card-body pt-0 pb-3 px-3">
                @if(count($dataMekanik) > 0)
                <div style="position: relative; height:240px; width:100%;">
                    <canvas id="mekanikDonutChart"></canvas>
                </div>
                @else
                <div class="d-flex align-items-center justify-content-center text-muted fw-semibold text-sm text-center px-3" style="height:240px;">Belum ada pekerjaan mekanik pada periode ini</div>
                @endif
            </div>
            <div class="card-footer bg-white border-0 pt-0 pb-2 px-3 d-flex justify-content-end">
                <div class="info-wrap">
                    <button type="button" class="info-btn" aria-label="Penjelasan grafik" aria-expanded="false"><i class="bi bi-info-circle"></i></button>
                    <div class="info-pop" role="tooltip">
                        <p><strong>Data dari mana?</strong>Dari nota penjualan yang sudah selesai pada tanggal yang Anda pilih di kotak ini. Setiap pekerjaan yang dicatat atas nama seorang mekanik dijumlahkan nilai uangnya, lalu dikelompokkan per mekanik.</p>
                        <p><strong>Gunanya apa?</strong>Untuk membandingkan siapa mekanik yang paling banyak menghasilkan uang bagi bengkel. Potongan yang lebih besar berarti kontribusi pendapatannya lebih besar. Berguna untuk menilai kinerja dan membagi beban kerja.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    
    <!-- Bar bertumpuk: Gaji (Komisi) per Mekanik -->
    <div class="col-lg-6">
        <div class="card modern-card h-100">
            <div class="card-header bg-white py-3 border-0">
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <h6 class="card-title mb-0 fw-bolder text-dark text-sm">Gaji (Komisi) per Mekanik</h6>
                    <span class="badge bg-soft-warning fw-bold text-xs" title="Total komisi semua mekanik pada periode di bawah">Rp {{ number_format($totalGajiKomisi, 0, ',', '.') }}</span>
                </div>
                <form method="get" action="{{ route('dashboard') }}#zona4" class="chart-filter d-flex flex-wrap align-items-center gap-1 mt-2">
                    @foreach(request()->except(['gaji_tgl1', 'gaji_tgl2']) as $k => $v)
                        @if(is_scalar($v))<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif
                    @endforeach
                    <input type="date" name="gaji_tgl1" value="{{ $gajiTgl1 }}" class="form-control flex-grow-1" style="width:auto;" aria-label="Dari tanggal">
                    <span class="text-muted text-xs fw-bold">s/d</span>
                    <input type="date" name="gaji_tgl2" value="{{ $gajiTgl2 }}" class="form-control flex-grow-1" style="width:auto;" aria-label="Sampai tanggal">
                    <button type="submit" class="btn btn-primary rounded-3"><i class="bi bi-search me-1"></i>Terapkan</button>
                </form>
            </div>
            <div class="card-body pt-0 pb-3 px-3">
                @if(count($labelsGaji) > 0)
                <div style="position: relative; height: {{ max(260, count($labelsGaji) * 42 + 90) }}px; width:100%;">
                    <canvas id="gajiMekanikChart"></canvas>
                </div>
                @else
                <div class="d-flex align-items-center justify-content-center text-muted fw-semibold text-sm text-center px-3" style="height:260px;">Belum ada komisi mekanik pada periode ini</div>
                @endif
            </div>
            <div class="card-footer bg-white border-0 pt-0 pb-2 px-3 d-flex justify-content-end">
                <div class="info-wrap">
                    <button type="button" class="info-btn" aria-label="Penjelasan grafik" aria-expanded="false"><i class="bi bi-info-circle"></i></button>
                    <div class="info-pop" role="tooltip">
                        <p><strong>Data dari mana?</strong>Dari nota penjualan yang sudah selesai pada tanggal yang Anda pilih di kotak ini. Setiap pekerjaan yang dicatat atas nama mekanik punya nominal komisi. Komisi itu dijumlahkan per mekanik. Hijau berarti sudah dibayarkan lewat penggajian, oranye berarti belum dibayarkan.</p>
                        <p><strong>Gunanya apa?</strong>Untuk membandingkan penghasilan komisi tiap mekanik dan melihat siapa yang masih punya gaji tertunggak. Batang oranye yang panjang berarti ada hutang komisi yang perlu segera dicairkan.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

@push('scripts')
@if(Auth::user()->role === 'admin')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    Chart.defaults.font.family = "'Nunito', 'Segoe UI', 'Roboto', 'Helvetica Neue', sans-serif";
    Chart.defaults.font.size = 10;
    Chart.defaults.color = '#94a3b8';

    const commonOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#1e293b', titleColor: '#f8fafc', bodyColor: '#f1f5f9',
                borderColor: '#334155', borderWidth: 1, padding: 12, displayColors: false, cornerRadius: 8,
                callbacks: { label: function(c) { return 'Rp ' + Number(c.raw).toLocaleString('id-ID'); } }
            }
        },
        scales: {
            x: { grid: { display: false }, ticks: { maxTicksLimit: 7, font: { weight: 600 } } },
            y: {
                grid: { color: '#f1f5f9', borderDash: [4] },
                border: { display: false },
                ticks: {
                    maxTicksLimit: 5, padding: 8, font: { weight: 600 },
                    callback: function(value) {
                        if(value >= 1000000) return 'Rp ' + (value / 1000000).toFixed(1) + 'M';
                        if(value >= 1000) return 'Rp ' + (value / 1000).toFixed(0) + 'K';
                        return 'Rp ' + value;
                    }
                }
            }
        }
    };

    let labels = {!! json_encode($labelsGrafik) !!};

    new Chart(document.getElementById('salesChart'), {
        type: 'bar',
        data: {
            labels: labels, 
            datasets: [{ label: 'Penjualan Barang', data: {!! json_encode($dataChartBarang) !!}, backgroundColor: '#0ea5e9', borderRadius: 4, barPercentage: 0.6 }]
        }, options: commonOptions
    });

    new Chart(document.getElementById('servicesChart'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{ label: 'Jasa Servis', data: {!! json_encode($dataChartServis) !!}, backgroundColor: '#8b5cf6', borderRadius: 4, barPercentage: 0.6 }]
        }, options: commonOptions
    });

    new Chart(document.getElementById('combinedOmzetChart'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{ label: 'Pendapatan Kotor', data: {!! json_encode($dataChartOmzet) !!}, borderColor: '#ec4899', backgroundColor: 'rgba(236, 72, 153, 0.1)', fill: true, tension: 0.4, pointRadius: 3, pointBackgroundColor: '#ec4899', borderWidth: 2 }]
        }, options: commonOptions
    });

    new Chart(document.getElementById('profitChart'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{ label: 'Laba Bersih', data: {!! json_encode($dataChartLaba) !!}, borderColor: '#10b981', backgroundColor: 'rgba(16, 185, 129, 0.1)', fill: true, tension: 0.4, pointRadius: 3, pointBackgroundColor: '#10b981', borderWidth: 2 }]
        }, options: commonOptions
    });

    // ===== Opsi bersama untuk grafik donat =====
    const donutOptions = {
        responsive: true, maintainAspectRatio: false, cutout: '65%',
        plugins: {
            legend: { display: true, position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 14, font: { weight: 600 } } },
            tooltip: {
                backgroundColor: '#1e293b', titleColor: '#f8fafc', bodyColor: '#f1f5f9',
                borderColor: '#334155', borderWidth: 1, padding: 12, cornerRadius: 8,
                callbacks: {
                    label: function(c) {
                        const total = c.dataset.data.reduce((a, b) => a + b, 0);
                        const pct = total > 0 ? (c.raw / total * 100).toFixed(1) : 0;
                        return c.label + ': Rp ' + Number(c.raw).toLocaleString('id-ID') + ' (' + pct + '%)';
                    }
                }
            }
        } 
    };

    // ===== Donat: Presentase Laba Barang vs Servis =====
    const donutEl = document.getElementById('labaDonutChart');
    if (donutEl) {
        new Chart(donutEl, {
            type: 'doughnut',
            data: {
                labels: ['Laba Barang', 'Laba Servis'],
                datasets: [{ data: [{{ (float) $labaDonutBarang }}, {{ (float) $labaDonutServis }}], backgroundColor: ['#0ea5e9', '#8b5cf6'], borderColor: '#ffffff', borderWidth: 3, hoverOffset: 6 }]
            },
            options: donutOptions
        });
    }

    // ===== Donat: Pendapatan per Mekanik =====
    const mekanikEl = document.getElementById('mekanikDonutChart');
    if (mekanikEl) {
        const palet = ['#2563eb', '#f59e0b', '#10b981', '#ec4899', '#8b5cf6', '#ef4444', '#0ea5e9', '#84cc16', '#f97316', '#14b8a6'];
        const namaMekanik = {!! json_encode($labelsMekanik) !!};
        const nilaiMekanik = {!! json_encode($dataMekanik) !!};
        new Chart(mekanikEl, {
            type: 'doughnut',
            data: {
                labels: namaMekanik,
                datasets: [{ data: nilaiMekanik, backgroundColor: namaMekanik.map((n, i) => n === 'Tanpa Mekanik' ? '#94a3b8' : palet[i % palet.length]), borderColor: '#ffffff', borderWidth: 3, hoverOffset: 6 }]
            },
            options: donutOptions
        });
    }

    // ===== Bar ganda: Omzet vs Belanja Supplier (per bulan) =====
    const dualOptions = {
        ...commonOptions,
        interaction: { mode: 'index', intersect: false },
        plugins: {
            ...commonOptions.plugins,
            legend: { display: true, position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 16, font: { weight: 600 } } },
            tooltip: {
                ...commonOptions.plugins.tooltip,
                displayColors: true,
                callbacks: { label: function(c) { return c.dataset.label + ': Rp ' + Number(c.raw).toLocaleString('id-ID'); } }
            }
        },
        scales: {
            ...commonOptions.scales,
            x: { grid: { display: false }, ticks: { maxTicksLimit: 12, font: { weight: 600 } } }
        }
    };

    new Chart(document.getElementById('omzetVsBelanjaChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($labelsPerbandingan) !!},
            datasets: [
                { label: 'Omzet Penjualan', data: {!! json_encode($dataPerbandinganOmzet) !!}, backgroundColor: '#2db085', borderRadius: 4, barPercentage: 0.7, categoryPercentage: 0.7 },
                { label: 'Belanja Supplier', data: {!! json_encode($dataPerbandinganBelanja) !!}, backgroundColor: '#d83b3b', borderRadius: 4, barPercentage: 0.7, categoryPercentage: 0.7 }
            ]
        },
        options: dualOptions
    });

    
    // ===== Bar bertumpuk horizontal: Gaji (Komisi) per Mekanik =====
    const gajiEl = document.getElementById('gajiMekanikChart');
    if (gajiEl) {
        const rupiahSingkat = function(v) {
            if (v >= 1000000) return 'Rp ' + (v / 1000000).toFixed(1) + 'M';
            if (v >= 1000) return 'Rp ' + (v / 1000).toFixed(0) + 'K';
            return 'Rp ' + v;
        };
        new Chart(gajiEl, {
            type: 'bar',
            data: {
                labels: {!! json_encode($labelsGaji) !!},
                datasets: [
                    { label: 'Sudah Cair', data: {!! json_encode($dataGajiSudah) !!}, backgroundColor: '#10b981', borderRadius: 4, barPercentage: 0.65 },
                    { label: 'Belum Cair', data: {!! json_encode($dataGajiBelum) !!}, backgroundColor: '#f59e0b', borderRadius: 4, barPercentage: 0.65 }
                ]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: true, position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 16, font: { weight: 600 } } },
                    tooltip: {
                        backgroundColor: '#1e293b', titleColor: '#f8fafc', bodyColor: '#f1f5f9',
                        borderColor: '#334155', borderWidth: 1, padding: 12, cornerRadius: 8, displayColors: true,
                        callbacks: {
                            label: function(c) { return c.dataset.label + ': Rp ' + Number(c.raw).toLocaleString('id-ID'); },
                            footer: function(items) {
                                const total = items.reduce(function(a, i) { return a + Number(i.raw); }, 0);
                                return 'Total: Rp ' + total.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        stacked: true,
                        grid: { color: '#f1f5f9', borderDash: [4] },
                        border: { display: false },
                        ticks: { maxTicksLimit: 5, padding: 8, font: { weight: 600 }, callback: rupiahSingkat }
                    },
                    y: { stacked: true, grid: { display: false }, ticks: { font: { weight: 600 } } }
                }
            }
        });
    }
});
</script>
<script>
// ===== Popup ikon (i): hover di komputer, klik/ketuk di HP & tablet =====
document.addEventListener('click', function(e) {
    const btn = e.target.closest('.info-btn');
    const aktif = btn ? btn.closest('.info-wrap') : null;
    document.querySelectorAll('.info-wrap.open').forEach(function(w) {
        if (w !== aktif) { w.classList.remove('open'); w.querySelector('.info-btn').setAttribute('aria-expanded', 'false'); }
    });
    if (aktif) {
        const buka = aktif.classList.toggle('open');
        btn.setAttribute('aria-expanded', buka ? 'true' : 'false');
    }
});
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.info-wrap.open').forEach(function(w) { w.classList.remove('open'); });
    }
});
</script>
@endif
@endpush
@endsection