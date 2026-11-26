<?php

namespace App\Imports;

use App\Models\BarangServis;
use App\Helpers\GenerateKode;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class BarangServisImport implements ToCollection, WithHeadingRow
{
    public $berhasil = 0;
    public $gagal = 0;
    public $pesan_gagal = [];

    public function collection(Collection $rows): void
    {
        foreach ($rows as $index => $row) {
            if (empty($row['nama_item'])) { continue; }

            $namaItem = ucwords(strtolower(trim($row['nama_item'])));
            $barcodeMentah = $row['barcode'] ?? '';
            // Excel sering menyimpan barcode angka panjang sebagai bilangan (mis. 8.99E+12). Ubah ke teks utuh.
            if (is_float($barcodeMentah) || is_int($barcodeMentah)) {
                $barcodeMentah = number_format($barcodeMentah, 0, '', '');
            }
            // Buang spasi tepi dan karakter kontrol
            $barcode = trim(preg_replace('/[\x00-\x1F\x7F]/', '', (string) $barcodeMentah));
            $autoBarcode = strtoupper(trim($row['auto_barcode_yt'])); 
            $tipe = 'barang'; 
            
            $cekNama = BarangServis::where('nama', $namaItem)->first();
            if ($cekNama) {
                $this->gagal++;
                $this->pesan_gagal[] = "- <b>$namaItem</b> : Nama item sudah ada di sistem.";
                continue; 
            }

            // LOGIKA BARU: Buat Barcode Acak 6 Digit (Sangat Ringan)
            if ($autoBarcode === 'Y' || $barcode === '') {
                do {
                    $barcode = 'TB-' . mt_rand(100000, 999999);
                } while (BarangServis::where('barcode', $barcode)->exists());
            }

            if (!empty($barcode)) {
                if (mb_strlen($barcode) > 50) {
                    $this->gagal++;
                    $this->pesan_gagal[] = "- <b>$namaItem</b> : Barcode terlalu panjang (" . mb_strlen($barcode) . " karakter, maksimal 50).";
                    continue;
                }

                $cekBarcode = BarangServis::where('barcode', $barcode)->first();
                if ($cekBarcode) {
                    $this->gagal++;
                    $this->pesan_gagal[] = "- <b>$namaItem</b> : Barcode ($barcode) sudah terpakai.";
                    continue;
                }
            }

            $jenisKomisi = strtolower(trim($row['jenis_komisi']));
            $nilaiKomisi = floatval($row['nilai_komisi']);
            
            if (in_array($jenisKomisi, ['persen', 'nominal']) && $nilaiKomisi <= 0) {
                $this->gagal++;
                $this->pesan_gagal[] = "- <b>$namaItem</b> : Jenis komisi dipilih, tapi nilainya 0/kosong.";
                continue;
            }

            if ($jenisKomisi === 'persen' && $nilaiKomisi > 100) {
                $this->gagal++;
                $this->pesan_gagal[] = "- <b>$namaItem</b> : Komisi persen tidak boleh melebihi 100%.";
                continue;
            }

            $hargaModal = floatval($row['harga_modal'] ?? 0);
            $hargaJual = floatval($row['harga_jual'] ?? 0);

            if ($hargaModal > 0 && $hargaJual > 0 && $hargaModal >= $hargaJual) {
                $this->gagal++;
                $this->pesan_gagal[] = "- <b>$namaItem</b> : Harga Jual harus lebih besar dari Harga Modal.";
                continue;
            }

            BarangServis::create([
                'kode' => GenerateKode::barang(),
                'tipe' => $tipe,
                'nama' => $namaItem,
                'satuan' => trim($row['satuan']),
                'barcode' => empty($barcode) ? null : $barcode,
                'harga_modal' => $hargaModal,
                'harga_jual' => $hargaJual,
                'stok' => intval($row['stok_awal'] ?? 0),
                'stok_minimum' => intval($row['stok_minimum'] ?? 0),
                // SOLUSI ERROR NULL: Paksa ke 'nominal' dan 0 jika kosong
                'jenis_komisi_mekanik' => in_array($jenisKomisi, ['persen', 'nominal']) ? $jenisKomisi : 'nominal',
                'nilai_komisi_mekanik' => $nilaiKomisi > 0 ? $nilaiKomisi : 0,
                'status' => 'aktif'
            ]);

            $this->berhasil++;
        }
    }
}