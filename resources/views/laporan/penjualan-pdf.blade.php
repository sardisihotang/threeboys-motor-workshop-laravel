<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan</title>
    <style>
        /* Margin 0 memaksa browser menyembunyikan header/footer tanggal bawaannya */
        @page { size: A4 portrait; margin: 0; }
        
        /* Kita beri jarak padding di body sebagai ganti margin kertas */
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

    <!-- Judul digabung jadi satu baris sesuai permintaan -->
    <div class="info-header">
        <h3>LAPORAN PENJUALAN TRANSAKSI {{ $globalBengkel->nama_bengkel ?? 'NAMA BENGKEL' }}</h3>
        <p>Periode: {{ \Carbon\Carbon::parse($tgl_awal)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($tgl_akhir)->format('d/m/Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 13%;">Waktu</th>
                <th style="width: 15%;">No. Nota</th>
                <th style="width: 15%;">Pelanggan</th>
                <th style="width: 15%;">Kasir</th>
                <th style="width: 12%;">Status</th>
                <th style="width: 14%;">Total Nota</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach($transaksi as $index => $t)
                @if($t->status !== 'dibatalkan') @php $total += $t->total; @endphp @endif
            
            <tr style="background-color: #fcfcfc;">
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($t->created_at)->format('d/m/y H:i') }}</td>
                <td><strong>{{ $t->kode_transaksi }}</strong></td>
                <td>{{ $t->pelanggan->nama ?? 'Umum' }}</td>
                <td>{{ $t->userKasir->nama ?? 'Sistem' }}</td>
                <td class="text-center">{{ strtoupper($t->status) }}</td>
                <td class="text-right"><strong>{{ number_format($t->total, 0, ',', '.') }}</strong></td>
            </tr>
            <tr>
                <td></td>
                <td colspan="6" style="padding: 2px 8px;">
                    <ul class="rincian-item">
                        @foreach($t->detailPenjualan as $d)
                            @php $qty = $d->tipe == 'servis' ? '' : $d->qty . 'x '; @endphp
                            <li>{{ $d->nama_item }} &nbsp;({{ $qty }}@ {{ number_format($d->harga_satuan, 0, ',', '.') }}) = Rp {{ number_format($d->subtotal, 0, ',', '.') }}</li>
                        @endforeach
                    </ul>
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="6" class="text-right">TOTAL PENDAPATAN (TIDAK TERMASUK BATAL):</th>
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