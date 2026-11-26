<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pembelian</title>
    <style>
        @page { size: A4 portrait; margin: 0; }
        body { font-family: sans-serif; font-size: 11px; color: #111; line-height: 1.2; padding: 15mm; }
        
        .info-header { text-align: center; color: #111; margin-bottom: 20px; }
        .info-header h3 { margin: 0; font-size: 14px; text-transform: uppercase; }
        .info-header p { margin: 5px 0 0 0; font-size: 11px; color: #444; }
        
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #777; padding: 4px; text-align: left; }
        th { background-color: #eaeaea; text-align: center; font-weight: bold; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .rincian-item { font-size: 10px; margin: 0; padding-left: 15px; color: #333; }
    </style>
</head>
<body>

    <!-- Judul digabung jadi satu baris -->
    <div class="info-header">
        <h3>LAPORAN PEMBELIAN TRANSAKSI {{ $globalBengkel->nama_bengkel ?? 'NAMA BENGKEL' }}</h3>
        <p>Periode: {{ \Carbon\Carbon::parse($tgl_awal)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($tgl_akhir)->format('d/m/Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 15%;">Waktu</th>
                <th style="width: 20%;">No. Transaksi</th>
                <th style="width: 20%;">Supplier</th>
                <th style="width: 15%;">Admin</th>
                <th style="width: 10%;">Status</th>
                <th style="width: 15%;">Total Nota</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach($transaksi as $index => $t)
                @php $statusAktif = $t->status ?? 'selesai'; @endphp
                @if($statusAktif !== 'dibatalkan') @php $total += $t->total; @endphp @endif
            
            <tr style="background-color: #fcfcfc;">
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($t->tanggal)->format('d/m/y H:i') }}</td>
                <td><strong>{{ $t->kode_transaksi }}</strong></td>
                <td>{{ $t->supplier->nama_supplier ?? 'Tanpa Supplier' }}</td>
                <td>{{ $t->user->nama ?? 'Sistem' }}</td>
                <td class="text-center">{{ strtoupper($statusAktif) }}</td>
                <td class="text-right"><strong>{{ number_format($t->total, 0, ',', '.') }}</strong></td>
            </tr>
            <tr>
                <td></td>
                <td colspan="6" style="padding: 2px 8px;">
                    <ul class="rincian-item">
                        @foreach($t->detailPembelian as $d)
                            <li>[+] {{ $d->nama_barang }} &nbsp;({{ $d->qty }}x @ {{ number_format($d->harga_modal, 0, ',', '.') }}) = Rp {{ number_format($d->subtotal, 0, ',', '.') }}</li>
                        @endforeach
                    </ul>
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="6" class="text-right">TOTAL PENGELUARAN (TIDAK TERMASUK BATAL):</th>
                <th class="text-right" style="font-size: 12px;">Rp {{ number_format($total, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>
    
    <script> 
        window.onload = function() { window.print(); }; 
        window.onafterprint = function() { window.close(); }; 
    </script>
</body>
</html>