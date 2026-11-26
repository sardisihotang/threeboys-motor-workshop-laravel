<footer class="bg-white text-center py-3 border-top mt-auto text-muted">
    <small class="fw-medium">
        &copy; 
        @php
            // Ambil tahun dari tanggal profil bengkel dibuat. Jika kosong, gunakan tahun server saat ini.
            $startYear = isset($globalBengkel->created_at) ? $globalBengkel->created_at->format('Y') : date('Y');
            $currentYear = date('Y');
        @endphp
        
        {{ $startYear == $currentYear ? $startYear : $startYear . ' - ' . $currentYear }} 
        
        <strong>{{ $globalBengkel->nama_bengkel ?? 'Bengkel Motor Threeboys' }}</strong>. 
        Sistem Manajemen Kasir Terpadu & Profesional.
    </small>
</footer>