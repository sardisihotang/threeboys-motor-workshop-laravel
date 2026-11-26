<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Stok Barang</title>
    <style>
        @page { size: A4 portrait; margin: 0; }
        body { font-family: sans-serif; font-size: 11px; color: #111; line-height: 1.2; padding: 15mm; }
        
        .info-header { text-align: center; color: #111; margin-bottom: 20px; }
        .info-header h3 { margin: 0; font-size: 15px; text-transform: uppercase; }
        .info-header p { margin: 5px 0 0 0; font-size: 11px; color: #444; }
        
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #555; padding: 5px; text-align: left; vertical-align: middle; }
        th { background-color: #eaeaea; text-align: center; font-weight: bold; font-size: 10px; text-transform: uppercase; }
        
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        
        .status-habis { color: #dc3545; font-weight: bold; }
        .status-menipis { color: #d39e00; font-weight: bold; }
        .status-aman { color: #28a745; }
    </style>
</head>
<body>

    <div class="info-header">
        <h3>LAPORAN STOK BARANG {{ $globalBengkel->nama_bengkel ?? 'NAMA BENGKEL' }}</h3>
        <p>
            Kategori Filter: <strong>{{ strtoupper($statusFilter) }}</strong><br>
            Dicetak pada: {{ \Carbon\Carbon::now()->translatedFormat('d F Y - H:i') }} WIB
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 15%;">Kode / Barcode</th>
                <th style="width: 25%;">Nama Barang</th>
                <th style="width: 13%;">H. Modal (Rp)</th>
                <th style="width: 13%;">H. Jual (Rp)</th>
                <th style="width: 8%;">Stok</th>
                <th style="width: 8%;">Status</th>
                <th style="width: 13%;">Nilai Aset (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($barang as $index => $b)
                @php $nilaiAsetBarang = $b->stok * $b->harga_modal; @endphp
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>
                    <strong>{{ $b->kode }}</strong><br>
                    <span style="font-size:9px; color:#555;">{{ $b->barcode }}</span>
                </td>
                <td><strong>{{ $b->nama }}</strong></td>
                <td class="text-right">{{ number_format($b->harga_modal, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($b->harga_jual, 0, ',', '.') }}</td>
                <td class="text-center" style="font-size: 13px;"><strong>{{ $b->stok }}</strong></td>
                <td class="text-center">
                    @if($b->stok <= 0)
                        <span class="status-habis">HABIS</span>
                    @elseif($b->stok <= $b->stok_minimum)
                        <span class="status-menipis">MENIPIS</span>
                    @else
                        <span class="status-aman">Aman</span>
                    @endif
                </td>
                <td class="text-right">{{ number_format($nilaiAsetBarang, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="7" class="text-right" style="font-size: 12px; padding:8px;">TOTAL ESTIMASI NILAI ASET (DATA TAMPIL):</th>
                <th class="text-right" style="font-size: 12px; padding:8px;">Rp {{ number_format($totalAset, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>
    
    <script> 
        window.onload = function() { window.print(); }; 
        window.onafterprint = function() { window.close(); }; 
    </script>
</body>
</html>