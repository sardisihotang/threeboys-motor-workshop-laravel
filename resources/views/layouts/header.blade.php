<nav class="navbar navbar-expand bg-white px-3 py-2 shadow-sm position-relative" style="border-bottom: 1px solid #f3f4f6; z-index: 1020;">
    <div class="d-flex align-items-center w-100">
        <button class="btn btn-sm btn-light d-lg-none me-2 border-0" id="btnToggle">
            <i class="bi bi-list fs-5"></i>
        </button>
        
        <h5 class="mb-0 fw-semibold">@yield('title')</h5>
        
        <div class="ms-auto d-flex align-items-center gap-2">
            <div class="text-end d-none d-sm-block">
                <div class="fw-semibold text-dark lh-1">{{ Auth::user()->nama }}</div>
                <small class="text-muted text-capitalize" style="font-size: 0.75rem;">{{ Auth::user()->role }}</small>
            </div>
            <div class="dropdown">
                <a href="#" class="d-block link-dark text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                    <!-- Cek Foto Profil Dinamis -->
                    @if(Auth::user()->foto_profil)
                        <img src="{{ asset('storage/' . Auth::user()->foto_profil) }}" alt="User" width="32" height="32" class="rounded-circle border" style="object-fit: cover;">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->nama) }}&background=4f46e5&color=fff" alt="User" width="32" height="32" class="rounded-circle">
                    @endif
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" style="font-size: 0.9rem;">
                    <li><a class="dropdown-item py-1" href="{{ route('profil.index') }}"><i class="bi bi-person me-2"></i>Profil</a></li>
                    <!-- Tambahkan Link ke Pengaturan Bengkel (Opsional, khusus Admin) -->
                    @if(Auth::user()->role == 'admin')
                        <li><a class="dropdown-item py-1" href="{{ route('pengaturan.bengkel') }}"><i class="bi bi-shop me-2"></i>Pengaturan Bengkel</a></li>
                    @endif
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger py-1"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>