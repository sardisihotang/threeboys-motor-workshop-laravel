<nav class="sidebar">
    <div class="sidebar-brand">
        <!-- Pengecekan Logo Bengkel Dinamis (Logo Diperbesar menjadi width/height 45) -->
        @if(isset($globalBengkel) && $globalBengkel->logo)
            <img src="{{ asset($globalBengkel->logo) }}" alt="Logo" width="45" height="45" class="rounded-circle shadow-sm" style="object-fit: cover; border: 1px solid #e5e7eb;">
        @else
            <i class="bi bi-wrench-adjustable-circle text-primary fs-2"></i>
        @endif
        <span class="text-truncate">{{ $globalBengkel->nama_bengkel ?? 'Threeboys POS' }}</span>
    </div>
    
    <div class="sidebar-menu-wrapper">
        <ul class="sidebar-menu">
            <li>
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid"></i> Dashboard
                </a>
            </li>
            
            <li class="mt-3 mb-1 px-2 text-uppercase text-muted" style="font-size: 0.7rem; font-weight: 700; letter-spacing: 0.5px;">Transaksi</li>
            <li>
                <a href="{{ route('penjualan.index') }}" class="{{ request()->routeIs('penjualan.*') ? 'active' : '' }}">
                    <i class="bi bi-pc-display"></i> Kasir Penjualan
                </a>
            </li>
            
            <!-- HANYA ADMIN -->
            @if(Auth::user()->role === 'admin')
            <li>
                <a href="{{ route('pembelian.index') }}" class="{{ request()->routeIs('pembelian.*') ? 'active' : '' }}">
                    <i class="bi bi-cart-plus"></i> Belanja Restock
                </a>
            </li>
            @endif

            <li class="mt-3 mb-1 px-2 text-uppercase text-muted" style="font-size: 0.7rem; font-weight: 700; letter-spacing: 0.5px;">Data Master</li>
            <!-- BISA ADMIN & KASIR -->
            <li>
                <a href="{{ route('barang-servis.index') }}" class="{{ request()->routeIs('barang-servis.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i> Barang & Servis
                </a>
            </li>
            <li>
                <a href="{{ route('pelanggan.index') }}" class="{{ request()->routeIs('pelanggan.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Pelanggan
                </a>
            </li>
            
            <!-- HANYA ADMIN -->
            @if(Auth::user()->role === 'admin')
            <li>
                <a href="{{ route('supplier.index') }}" class="{{ request()->routeIs('supplier.*') ? 'active' : '' }}">
                    <i class="bi bi-truck"></i> Supplier
                </a>
            </li>
            <li>
                <a href="{{ route('mekanik.index') }}" class="{{ request()->routeIs('mekanik.*') ? 'active' : '' }}">
                    <i class="bi bi-person-gear"></i> Mekanik
                </a>
            </li>
            @endif

            <li class="mt-3 mb-1 px-2 text-uppercase text-muted" style="font-size: 0.7rem; font-weight: 700; letter-spacing: 0.5px;">Manajemen</li>
            <!-- HANYA ADMIN -->
            @if(Auth::user()->role === 'admin')
            <li>
                <a href="{{ route('penggajian.index') }}" class="{{ request()->routeIs('penggajian*') ? 'active' : '' }}">
                    <i class="bi bi-wallet2"></i> Penggajian Mekanik
                </a>
            </li>
            <li>
                <a href="{{ route('laporan.pembelian') }}" class="{{ request()->routeIs('laporan.pembelian*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-text"></i> Laporan Pembelian
                </a>
            </li>
            @endif
            
            <!-- BISA ADMIN & KASIR -->
            <li>
                <a href="{{ route('laporan.penjualan') }}" class="{{ request()->routeIs('laporan.penjualan*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-text"></i> Laporan Penjualan
                </a>
            </li>
            
            <!-- HANYA ADMIN -->
            @if(Auth::user()->role === 'admin')
            <li>
                <a href="{{ route('laporan.stok') }}" class="{{ request()->routeIs('laporan.stok*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-text"></i> Laporan Stok
                </a>
            </li>
            <li>
                <a href="{{ route('pengguna.index') }}" class="{{ request()->routeIs('pengguna.*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge"></i> Pengguna Sistem
                </a>
            </li>
            @endif

            <hr class="text-secondary opacity-25 mx-2 my-3">
            
            <li class="mt-2 mb-1 px-2 text-uppercase text-muted" style="font-size: 0.7rem; font-weight: 700; letter-spacing: 0.5px;">Pengaturan</li>
            <!-- HANYA ADMIN -->
            @if(Auth::user()->role === 'admin')
            <li>
                <a href="{{ route('pengaturan.bengkel') }}" class="{{ request()->routeIs('pengaturan.bengkel') ? 'active' : '' }}">
                    <i class="bi bi-shop"></i> Profil Bengkel
                </a>
            </li>
            @endif
            <!-- Profil bisa diakses semua -->
            <li>
                <a href="{{ route('profil.index') }}" class="{{ request()->routeIs('profil.*') ? 'active' : '' }}">
                    <i class="bi bi-person-circle"></i> Akun Saya
                </a>
            </li>
        </ul>
    </div>
</nav>