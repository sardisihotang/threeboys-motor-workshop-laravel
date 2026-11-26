<?php

namespace App\Helpers;
use App\Models\User;
use App\Models\Pelanggan;
use App\Models\Supplier;
use App\Models\Mekanik;
use App\Models\BarangServis;
use App\Models\Pembelian;
use App\Models\TransaksiPenjualan;
use Carbon\Carbon;

class GenerateKode
{
    // 1. Reset Tiap Bulan (Format: PJ-YYYYMMDD-000000)
    public static function transaksiPenjualan()
    {
        $date = Carbon::now();
        $dateStr = $date->format('Ymd'); // Contoh: 20260813
        
        // Cari transaksi terakhir di bulan dan tahun yang sama
        $latest = TransaksiPenjualan::whereYear('tanggal', $date->year)
                                    ->whereMonth('tanggal', $date->month)
                                    ->orderBy('id', 'desc')
                                    ->first();

        if (!$latest) {
            $urut = 1;
        } else {
            // Ambil 6 digit terakhir dari kode (contoh dari PJ-20260813-000001)
            $lastUrut = (int) substr($latest->kode_transaksi, -6);
            $urut = $lastUrut + 1;
        }

        // Gabungkan menjadi string utuh dengan padding angka 0
        return 'PJ-' . $dateStr . '-' . str_pad($urut, 6, '0', STR_PAD_LEFT);
    }

    public static function pengguna()
    {
        $latest = User::withTrashed()->orderBy('id', 'desc')->first();
        if (!$latest) {
            $urut = 1;
        } else {
            $lastUrut = (int) substr($latest->kode_user, -4);
            $urut = $lastUrut + 1;
        }
        return 'USR-' . str_pad($urut, 4, '0', STR_PAD_LEFT);
    }

    // 2. Reset Tiap Tahun (Format: PEL-YYYYMM-00000)
    public static function pelanggan()
    {
        $date = Carbon::now();
        $monthStr = $date->format('Ym'); // Contoh: 202608

        // Sesuai dokumen: nomor urut direset tiap tahun, bukan tiap bulan
        $latest = Pelanggan::withTrashed()->whereYear('created_at', $date->year)
                   ->orderBy('id', 'desc')
                   ->first();

        if (!$latest) {
            $urut = 1;
        } else {
            $lastUrut = (int) substr($latest->kode_pelanggan, -5);
            $urut = $lastUrut + 1;
        }

        return 'PEL-' . $monthStr . '-' . str_pad($urut, 5, '0', STR_PAD_LEFT);
    }

    public static function supplier()
    {
        $latest = Supplier::withTrashed()->orderBy('id', 'desc')->first();
        if (!$latest) {
            $urut = 1;
        } else {
            $lastUrut = (int) substr($latest->kode_supplier, -8);
            $urut = $lastUrut + 1;
        }
        return 'SUP-' . str_pad($urut, 8, '0', STR_PAD_LEFT);
    }

    public static function mekanik()
    {
        $latest = Mekanik::withTrashed()->orderBy('id', 'desc')->first();
        if (!$latest) {
            $urut = 1;
        } else {
            $lastUrut = (int) substr($latest->kode_mekanik, -8);
            $urut = $lastUrut + 1;
        }
        return 'MKN-' . str_pad($urut, 8, '0', STR_PAD_LEFT);
    }

    public static function barang()
    {
        $latest = BarangServis::withTrashed()->where('tipe', 'barang')->orderBy('id', 'desc')->first();
        if (!$latest) {
            $urut = 1;
        } else {
            $lastUrut = (int) substr($latest->kode, -8);
            $urut = $lastUrut + 1;
        }
        return 'BRG-' . str_pad($urut, 8, '0', STR_PAD_LEFT);
    }

    public static function servis()
    {
        $latest = BarangServis::withTrashed()->where('tipe', 'servis')->orderBy('id', 'desc')->first();
        if (!$latest) {
            $urut = 1;
        } else {
            $lastUrut = (int) substr($latest->kode, -8);
            $urut = $lastUrut + 1;
        }
        return 'SRV-' . str_pad($urut, 8, '0', STR_PAD_LEFT);
    }

    public static function pembelian()
    {
        $date = \Carbon\Carbon::now();
        $dateStr = $date->format('Ymd'); 
        
        // Cari urutan hari ini
        $latest = Pembelian::whereDate('tanggal', $date)->orderBy('id', 'desc')->first();

        if (!$latest) {
            $urut = 1;
        } else {
            // Ambil 6 digit terakhir dari kode_transaksi
            $lastUrut = (int) substr($latest->kode_transaksi, -6);
            $urut = $lastUrut + 1;
        }

        return 'PB-' . $dateStr . '-' . str_pad($urut, 6, '0', STR_PAD_LEFT);
    }
    public static function penjualan()
    {
        $date = \Carbon\Carbon::now();
        $dateStr = $date->format('Ymd'); 
        
        $latest = \App\Models\TransaksiPenjualan::whereDate('tanggal', $date)->orderBy('id', 'desc')->first();

        if (!$latest) {
            $urut = 1;
        } else {
            $lastUrut = (int) substr($latest->kode_transaksi, -6);
            $urut = $lastUrut + 1;
        }

        return 'INV-' . $dateStr . '-' . str_pad($urut, 6, '0', STR_PAD_LEFT);
    }
}