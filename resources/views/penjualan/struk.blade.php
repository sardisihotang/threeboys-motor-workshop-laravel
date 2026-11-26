<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk - {{ $transaksi->kode_transaksi }}</title>
    <style>
        /* Reset dan Pengaturan Kertas Thermal 58mm */
        @page { margin: 0; size: 58mm auto; }
        
        body { 
            /* Menggunakan Monospace agar sejajar rapi di printer kasir */
            font-family: 'Courier New', Courier, monospace; 
            font-size: 11px; 
            line-height: 1.1; 
            color: #000;
            background: #fff;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            font-weight: 600; 
            -webkit-font-smoothing: none; 
        }

        /* Container utama yang membatasi lebar cetakan */
        .ticket {
            width: 58mm; 
            max-width: 58mm;
            padding: 0 1mm; 
        }

        /* Tipografi */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .font-bold { font-weight: 900; } 
        
        .title { 
            font-size: 14px; 
            font-weight: 900; 
            text-transform: uppercase; 
            margin-bottom: 0px; 
        }
        
        .address { 
            font-size: 10px; 
            font-weight: normal; 
            margin-bottom: 2px; 
        }

        .divider { 
            border-top: 1px dashed #000; 
            margin: 2px 0; 
        }

        .flex-between { 
            display: flex; 
            justify-content: space-between; 
        }

        .table-total { width: 100%; border-collapse: collapse; margin-top: 1px; }
        .table-total td { vertical-align: middle; padding: 0px; } 
        
        ::-webkit-scrollbar { display: none; }
    </style>
</head>
<body>

    <div class="ticket">
        <!-- HEADER -->
        <div class="text-center">
            <div class="title">{{ $globalBengkel->nama_bengkel ?? 'NAMA BENGKEL' }}</div>
            <div class="address">{{ $globalBengkel->alamat ?? 'Alamat belum diatur' }}</div>
        </div>
        
        <div class="divider"></div>
        
        <!-- INFO TRANSAKSI -->
        <table style="width: 100%; font-size: 10px;">
            <tr>
                <td style="width: 35%; padding: 0;">Nota</td>
                <td style="width: 5%; padding: 0;">:</td>
                <td style="padding: 0;">{{ $transaksi->kode_transaksi }}</td>
            </tr>
            <tr>
                <td style="padding: 0;">Tanggal</td>
                <td style="padding: 0;">:</td>
                <td style="padding: 0;">{{ \Carbon\Carbon::parse($transaksi->created_at)->format('d/m/Y H:i') }} WIB</td>
            </tr>
            <tr>
                <td style="padding: 0;">Kasir</td>
                <td style="padding: 0;">:</td>
                <td style="padding: 0;">{{ $transaksi->userKasir->nama ?? 'Sistem' }}</td>
            </tr>
            @if(!empty($namaMekanik))
            <tr>
                <td style="vertical-align: top; padding: 0;">Mekanik</td>
                <td style="vertical-align: top; padding: 0;">:</td>
                <td style="padding: 0;">{{ $namaMekanik }}</td>
            </tr>
            @endif
        </table>

        <div class="divider"></div>

        <!-- ITEM LIST -->
        @foreach($transaksi->detailPenjualan as $item)
        <div style="margin-bottom: 2px;"> 
            <div class="font-bold">{{ $item->nama_item }}</div>
            <div class="flex-between">
                <div>
                    {{ $item->tipe == 'servis' ? '-' : $item->qty }} x {{ number_format($item->harga_satuan, 0, ',', '.') }}
                </div>
                <div class="text-right">
                    {{ number_format($item->subtotal, 0, ',', '.') }}
                </div>
            </div>
        </div>
        @endforeach

        <div class="divider"></div>

        <!-- TOTALS -->
        <table class="table-total">
            <tr>
                <td class="text-left">Subtotal</td>
                <td class="text-right">{{ number_format($transaksi->subtotal, 0, ',', '.') }}</td>
            </tr>
            
            @if($transaksi->diskon > 0)
            <tr>
                <td class="text-left">Diskon</td>
                <td class="text-right">-{{ number_format($transaksi->diskon, 0, ',', '.') }}</td>
            </tr>
            @endif
            
            <tr>
                <td class="text-left font-bold" style="font-size: 12px; padding-top: 2px;">Total</td>
                <td class="text-right font-bold" style="font-size: 12px; padding-top: 2px;">
                    {{ number_format($transaksi->total, 0, ',', '.') }}
                </td>
            </tr>
        </table>

        <div class="divider"></div>

        <table class="table-total">
            <tr>
                <td class="text-left">Metode Bayar</td>
                <td class="text-right">{{ strtoupper($transaksi->metode_pembayaran) }}</td>
            </tr>
            <tr>
                <td class="text-left">Bayar</td>
                <td class="text-right">{{ number_format($transaksi->jumlah_bayar, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="text-left">Kembalian</td>
                <td class="text-right">{{ number_format($transaksi->kembalian, 0, ',', '.') }}</td>
            </tr>
        </table>

        <div class="divider"></div>

        <!-- FOOTER -->
        <div class="text-center" style="margin-top: 4px;"> 
            <div class="font-bold">TERIMA KASIH</div>
            <div style="font-size: 9px; margin-top: 1px;">Barang yang sudah dibeli<br>tidak dapat dikembalikan.</div>
        </div>
    </div>

    <script>
        window.onload = function() {
            let ua = navigator.userAgent.toLowerCase();
            let isAndroid = ua.indexOf("android") > -1;

            if (isAndroid) {
                function padLeft(text, length) { return text.toString().padStart(length, ' '); }
                function padRight(text, length) { return text.toString().padEnd(length, ' '); }
                function formatLine(label, value, totalWidth = 32) {
                    let valueStr = value.toString();
                    let labelPart = padRight(label, totalWidth - valueStr.length);
                    return labelPart + valueStr;
                }
                
                // Mengembalikan fungsi spasi otomatis (centerText)
                function centerText(text, width = 32) {
                    if (text.length >= width) return text;
                    let padding = Math.floor((width - text.length) / 2);
                    return ' '.repeat(padding) + text;
                }
                
                function makeLine(char = "-", length = 32) { return char.repeat(length); }

                let strukContent = 
                    centerText("{{ strtoupper($globalBengkel->nama_bengkel ?? 'NAMA BENGKEL') }}") + "\n" +
                    centerText("{{ $globalBengkel->alamat ?? 'Alamat belum diatur' }}") + "\n" +
                    makeLine("-") + "\n" +
                    formatLine("Nota:", "{{ $transaksi->kode_transaksi }}") + "\n" +
                    formatLine("Tgl :", "{{ \Carbon\Carbon::parse($transaksi->created_at)->format('d/m/Y H:i') }} WIB") + "\n" +
                    formatLine("Ksr :", "{{ $transaksi->userKasir->nama ?? 'Sistem' }}") + "\n";
                    
                @if(!empty($namaMekanik))
                    strukContent += formatLine("Mek :", "{{ $namaMekanik }}") + "\n";
                @endif
                
                strukContent += makeLine("-") + "\n";

                @foreach($transaksi->detailPenjualan as $item)
                    let nama{{ $loop->index }} = "{{ $item->nama_item }}";
                    let qty{{ $loop->index }} = "{{ $item->tipe == 'servis' ? '-' : $item->qty }}";
                    let hrg{{ $loop->index }} = "{{ number_format($item->harga_satuan, 0, ',', '.') }}";
                    let sub{{ $loop->index }} = "{{ number_format($item->subtotal, 0, ',', '.') }}";

                    strukContent += nama{{ $loop->index }} + "\n";
                    strukContent += "  " + qty{{ $loop->index }} + " x " + padRight(hrg{{ $loop->index }}, 10) + padLeft(sub{{ $loop->index }}, 14) + "\n";
                @endforeach
                
                strukContent += makeLine("-") + "\n";
                strukContent += formatLine("Subtotal:", "{{ number_format($transaksi->subtotal, 0, ',', '.') }}") + "\n";
                
                @if($transaksi->diskon > 0)
                strukContent += formatLine("Diskon:", "-{{ number_format($transaksi->diskon, 0, ',', '.') }}") + "\n";
                @endif
                
                strukContent += 
                    formatLine("TOTAL:", "{{ number_format($transaksi->total, 0, ',', '.') }}") + "\n" +
                    makeLine("-") + "\n" +
                    formatLine("Metode Bayar:", "{{ strtoupper($transaksi->metode_pembayaran) }}") + "\n" +
                    formatLine("Bayar:", "{{ number_format($transaksi->jumlah_bayar, 0, ',', '.') }}") + "\n" +
                    formatLine("Kembalian:", "{{ number_format($transaksi->kembalian, 0, ',', '.') }}") + "\n" +
                    makeLine("-") + "\n" +
                    centerText("TERIMA KASIH") + "\n" +
                    centerText("Barang yang sudah dibeli") + "\n" +
                    centerText("tidak dapat dikembalikan."); 

                let encodedContent = encodeURIComponent(strukContent);
                let intentUrl = "intent:" + encodedContent + "#Intent;scheme=rawbt;package=ru.a402d.rawbtprinter;S.browser_fallback_url=https%3A%2F%2Fplay.google.com%2Fstore%2Fapps%2Fdetails%3Fid%3Dru.a402d.rawbtprinter;end;";
                
                window.location.href = intentUrl;
                setTimeout(function() { window.close(); }, 2500);
            } else {
                setTimeout(function() { window.print(); }, 300);
                window.onafterprint = function() { window.close(); };
            }
        };
    </script>
</body>
</html>