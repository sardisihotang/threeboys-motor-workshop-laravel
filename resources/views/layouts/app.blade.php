<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - {{ $globalBengkel->nama_bengkel ?? 'Threeboys' }}</title>

    <!-- Favicon Dinamis (SUDAH DIPERBAIKI TANPA 'storage/') -->
    @if(isset($globalBengkel) && $globalBengkel->favicon)
        <link rel="icon" type="image/x-icon" href="{{ asset($globalBengkel->favicon) }}">
    @else
        <!-- Fallback Favicon (Bawaan) -->
        <link rel="icon" type="image/x-icon" href="https://ui-avatars.com/api/?name=TB&background=4f46e5&color=fff&rounded=true">
    @endif
    
    <!-- Google Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- CSS DataTables & SweetAlert2 -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <!-- Custom Global Styles -->
    <style>
        :root { 
            --primary: #4f46e5; 
            --sidebar-width: 230px; 
        }

        html { font-size: 12px; } 
        
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #f3f4f6; 
            color: #1f2937;
            overflow-x: hidden; 
        }
        
        /* ================= SIDEBAR STYLING ================= */
        .sidebar { 
            width: var(--sidebar-width); 
            height: 100vh; 
            position: fixed; 
            background: #ffffff; 
            border-right: 1px solid #e5e7eb; 
            /* [DIPERBAIKI] Di bawah modal backdrop Bootstrap (1050) agar popup selalu di depan */
            z-index: 1030;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
            display: flex;
            flex-direction: column;
        }
        /* CSS Logo Dirapatkan ke Kiri sudah diterapkan di sini (justify-content: flex-start; gap: 0.5rem) */
        .sidebar-brand { 
            font-size: 1rem; font-weight: 700; padding: 1.25rem 1rem; 
            color: #111827; display: flex; align-items: center; justify-content: flex-start; gap: 0.5rem; 
            border-bottom: 1px solid #f3f4f6; 
        }
        
        /* Tombol Close Sidebar Khusus Mobile */
        .btn-close-sidebar {
            display: none;
            background: none; border: none; font-size: 1.5rem; color: #6b7280;
        }

        /* Area Menu Scrollable */
        .sidebar-menu-wrapper {
            flex-grow: 1; overflow-y: auto; padding: 1rem 0.75rem;
        }
        .sidebar-menu-wrapper::-webkit-scrollbar { width: 4px; }
        .sidebar-menu-wrapper::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }

        .sidebar-menu { list-style: none; margin: 0; padding: 0; }
        
        /* Desain Tombol Sidebar Modern */
        .sidebar-menu li a { 
            display: flex; align-items: center; gap: 0.75rem; 
            padding: 0.6rem 1rem; color: #4b5563; text-decoration: none; 
            border-radius: 0.5rem; margin-bottom: 0.35rem; font-weight: 600; 
            font-size: 0.85rem; border: 1px solid transparent;
            transition: all 0.2s ease-in-out; 
        }
        .sidebar-menu li a:hover { 
            background: #f8fafc; border-color: #e2e8f0; color: var(--primary);
            transform: translateY(-1px); box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }
        .sidebar-menu li a.active { 
            background: var(--primary); color: #ffffff; 
            box-shadow: 0 4px 8px rgba(79, 70, 229, 0.3); border-color: var(--primary);
        }
        .sidebar-menu li a i { font-size: 1.15rem; }
        
        /* ================= MAIN WRAPPER & OTHERS ================= */
        .main-wrapper { 
            margin-left: var(--sidebar-width); 
            min-height: 100vh; display: flex; flex-direction: column; 
            transition: margin-left 0.3s ease; 
        }
        
        /* Overlay Transparan (Background hitam saat sidebar terbuka di HP) */
        .sidebar-overlay {
            position: fixed; top: 0; left: 0; width: 100vw; height: 100vh;
            background: rgba(0,0,0,0.5); 
            /* [DIPERBAIKI] Di atas navbar (1020), di bawah sidebar (1030) dan modal (1050) */
            z-index: 1025; 
            display: none;
            opacity: 0; transition: opacity 0.3s ease;
        }
        
        .card { border: none; border-radius: 0.5rem; box-shadow: 0 1px 2px rgba(0,0,0,0.05); }

        .dataTables_wrapper .dataTables_filter input { border-radius: 6px; padding: 4px 10px; border: 1px solid #dee2e6; }
        .dataTables_wrapper .dataTables_length select { border-radius: 6px; padding: 4px 30px 4px 10px; }
        table.dataTable.table-sm > thead > tr > th { padding-bottom: 10px; border-bottom: 2px solid #e2e8f0; }

        /* ================= [BARU] LAYER MODAL & ALERT ================= */
        /*
           Urutan layer (kecil -> besar):
           1020 : Navbar atas
           1025 : Overlay sidebar (mobile)
           1030 : Sidebar
           1050 : Modal backdrop Bootstrap
           1055 : Modal Bootstrap
           1060+: SweetAlert2 (dinaikkan di bawah ini agar paling depan)
        */
        .modal-backdrop { z-index: 2000 !important; }
        .modal { z-index: 2010 !important; }
        .swal2-container { z-index: 3000 !important; }
        
        /* Pastikan dropdown/tooltip/popover juga tidak tertutup */
        .tooltip { z-index: 3100; }
        .popover { z-index: 3050; }
        
        /* ================= RESPONSIVE FIX ================= */
        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            /* Saat Sidebar muncul di HP */
            .sidebar.show { transform: translateX(0); box-shadow: 4px 0 25px rgba(0,0,0,0.15); }
            .btn-close-sidebar { display: block; } /* Munculkan tombol silang */
            
            .main-wrapper { margin-left: 0; }
            
            /* Tampilkan Overlay Gelap saat terbuka */
            .sidebar-overlay.show { display: block; opacity: 1; }
        }
    </style>
</head>
<body>

    <!-- Overlay Khusus Mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    @include('layouts.sidebar')

    <div class="main-wrapper">
        @include('layouts.header')
        
        <div class="p-3 flex-grow-1"> <!-- Dikembalikan ke p-3 agar compact -->
            @yield('content')
        </div>
        
        @include('layouts.footer')
    </div>

    <!-- Core JavaScript & Libraries -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Sidebar Mobile Toggle Script -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const btnToggle = document.getElementById('btnToggle');
            const sidebar = document.querySelector('.sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            function toggleSidebar() {
                sidebar.classList.toggle('show');
                overlay.classList.toggle('show');
            }

            if(btnToggle) {
                btnToggle.addEventListener('click', toggleSidebar);
            }
            if(overlay) {
                overlay.addEventListener('click', toggleSidebar);
            }
        });
    </script>

    @stack('scripts')
</body>
</html>