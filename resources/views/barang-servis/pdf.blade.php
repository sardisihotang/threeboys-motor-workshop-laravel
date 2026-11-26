<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Barang & Servis - {{ $globalBengkel->nama_bengkel ?? 'Nama Bengkel' }}</title>
    <style>
        /* Mengatur ukuran kertas PDF default di browser */
        @page { size: A4 landscape; margin: 10mm; }
        
        body { font-family: sans-serif; font-size: 11px; color: #111; margin: 0; padding: 0; line-height: 1.2; }
        
        h2 { text-align: center; margin: 5px 0 2px 0; font-size: 16px; text-transform: uppercase; }
        .info-header { text-align: center; color: #444; font-size: 11px; margin-bottom: 10px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 5px; }
        th, td { border: 1px solid #777; padding: 3px 4px; text-align: left; vertical-align: top; }
        th { background-color: #eaeaea; text-align: center; font-weight: bold; }
        
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .barcode-text { font-size: 9px; color: #555; display: block; margin-top: 1px; }

        /* Sembunyikan elemen tertentu saat di-print jika diperlukan */
        @media print {
            body { -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body>

    <h2>{{ $globalBengkel->nama_bengkel ?? (\App\Models\PengaturanBengkel::first()->nama_bengkel ?? 'NAMA BENGKEL') }}</h2>
    
    <div class="info-header">
        <strong>LAPORAN MASTER DATA</strong><br>
        Kategori: 
        @if($tipe == 'Barang') Khusus Barang (Sparepart/Oli)
        @elseif($tipe == 'Servis') Khusus Layanan Servis
        @else Semua (Barang & Servis) @endif
        <br>
        Diunduh pada: {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }} WIB
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 16%;">Kode / Barcode</th>
                <th style="width: 32%;">Nama Item</th>
                <th style="width: 14%;">H. Modal (Rp)</th>
                <th style="width: 14%;">H. Jual (Rp)</th>
                <th style="width: 20%;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>
                    <strong>{{ $item->kode }}</strong>
                    @if($item->barcode) <span class="barcode-text">{{ $item->barcode }}</span> @endif
                </td>
                <td>{{ $item->nama }}</td>
                <td class="text-right">
                    {{ $item->tipe == 'barang' ? number_format($item->harga_modal, 0, ',', '.') : '-' }}
                </td>
                <td class="text-right">{{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                <td></td> 
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Script Ajaib untuk Auto-Print dan Auto-Close -->
    <script>
        window.onload = function() {
            // Munculkan dialog Print/Save PDF saat halaman selesai dimuat
            window.print();
        };
        
        window.onafterprint = function() {
            // Tutup tab otomatis setelah user klik "Save" atau "Cancel"
            window.close();
        };
    </script>
</body>
</html>