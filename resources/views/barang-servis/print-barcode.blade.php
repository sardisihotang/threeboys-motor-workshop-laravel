<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Print Barcode - {{ $item->nama }}</title>
    <style>
        /* Ukuran kertas PASTI sesuai label Clabel 221B (40mm x 30mm) */
        @page { 
            margin: 0; 
            size: 40mm 30mm; 
        }
        
        * { box-sizing: border-box; }

        body { 
            font-family: Arial, sans-serif; 
            text-align: center; 
            margin: 0; 
            padding: 1.5mm 2mm; /* Sedikit jarak di tepi agar tidak terpotong */
            background: #fff; 
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 40mm;
            height: 30mm;
            overflow: hidden; /* Mencegah munculnya halaman kedua yang kosong */
        }

        /* 1. Barcode Batang (Elastis dan Otomatis) */
        .barcode-container {
            width: 100%;
            flex-grow: 1; /* Biarkan barcode mengisi ruang kosong yang ada */
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin-bottom: 0; /* PERBAIKAN: Dibuat 0 agar rapat dengan angka di bawahnya */
        }

        .barcode-img { 
            width: 100%; /* Memaksa batang merenggang selebar kertas jika panjang */
            height: 100%; /* Mengisi kontainer */
            max-width: 36mm; /* Batas aman lebar */
            max-height: 12mm; /* Batas aman tinggi agar teks di bawah muat */
            object-fit: contain; /* Memastikan gambar tidak gepeng rusak */
            display: block;
        }

        /* 2. Kode Barang (TIDAK BOLD, LEBIH KECIL) */
        .kode-item { 
            font-size: 8.5px; /* PERBAIKAN: Dikecilkan sedikit */
            letter-spacing: 1px; /* Sedikit direnggangkan agar terbaca scanner */
            font-weight: normal; /* Sesuai request: Tidak dibold */
            color: #000;
            line-height: 1;
            margin-top: 1px; /* Rapat ke atas (ke batang barcode) */
            margin-bottom: 2.5mm; /* PERBAIKAN: Berjarak ke bawah (ke nama barang) */
            width: 100%;
            white-space: nowrap;
            overflow: hidden;
        }

        /* 3. Nama Barang (DI BOLD, LEBIH MENONJOL) */
        .nama-item { 
            font-size: 9.5px; /* PERBAIKAN: Sedikit dibesarkan */
            font-weight: 900; /* PERBAIKAN: Ketebalan maksimal / sangat bold */
            color: #000; 
            line-height: 1.1;
            width: 100%;
            
            /* Trik CSS: Maksimal 2 baris lalu titik-titik (...) */
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>
</head>
<body>

    <!-- 1. Gambar Garis-Garis Barcode (Elastis) -->
    <div class="barcode-container">
        <img src="data:image/png;base64,{{ $barcodeGambar }}" class="barcode-img" alt="Barcode">
    </div>

    <!-- 2. Kode Barcode/Kode Barang (Tidak Bold) -->
    <div class="kode-item">{{ $item->barcode ?? $item->kode }}</div>

    <!-- 3. Nama Barang (Di-bold, Max 2 Baris) -->
    <div class="nama-item">{{ $item->nama }}</div>

    <script>
        // Otomatis Print saat layar terbuka
        window.onload = function() { 
            setTimeout(function() {
                window.print(); 
            }, 500); // Beri jeda setengah detik agar gambar barcode selesai dirender browser
        };
        
        // Opsional: Tutup tab otomatis setelah menu print ditutup
        // (Diberi komentar karena di beberapa browser tablet, menutup tab otomatis kadang membuat aplikasi RawBT batal memproses).
        // Jika Anda ingin web kembali ke halaman sebelumnya otomatis, hilangkan tanda // di bawah ini:
        // window.onafterprint = function() { window.close(); };
    </script>
</body>
</html>