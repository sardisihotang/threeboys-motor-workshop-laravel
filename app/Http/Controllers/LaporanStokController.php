<?php

namespace App\Http\Controllers;

use App\Models\BarangServis;
use Illuminate\Http\Request;

class LaporanStokController extends Controller
{
    public function index(Request $request)
    {
        $statusFilter = $request->status ?? 'semua';

        // 1. Kalkulasi Data Global untuk Kartu Dashboard
        $semuaBarang = BarangServis::where('tipe', 'barang')->get();
        $totalAset = 0;
        $stokHabis = 0;
        $stokMenipis = 0;

        foreach ($semuaBarang as $b) {
            $totalAset += ($b->stok * $b->harga_modal);
            if ($b->stok <= 0) {
                $stokHabis++;
            } elseif ($b->stok <= $b->stok_minimum) {
                $stokMenipis++;
            }
        }

        // 2. Query Data untuk Tabel Berdasarkan Filter
        $query = BarangServis::where('tipe', 'barang');
        
        if ($statusFilter == 'habis') {
            $query->where('stok', '<=', 0);
        } elseif ($statusFilter == 'menipis') {
            $query->where('stok', '>', 0)->whereColumn('stok', '<=', 'stok_minimum');
        } elseif ($statusFilter == 'aman') {
            $query->whereColumn('stok', '>', 'stok_minimum');
        }
        
        $barang = $query->orderBy('nama', 'asc')->get();

        return view('laporan.stok', compact('barang', 'totalAset', 'stokHabis', 'stokMenipis', 'statusFilter'));
    }

    public function pdf(Request $request)
    {
        $statusFilter = $request->status ?? 'semua';

        $query = BarangServis::where('tipe', 'barang');
        
        if ($statusFilter == 'habis') {
            $query->where('stok', '<=', 0);
        } elseif ($statusFilter == 'menipis') {
            $query->where('stok', '>', 0)->whereColumn('stok', '<=', 'stok_minimum');
        } elseif ($statusFilter == 'aman') {
            $query->whereColumn('stok', '>', 'stok_minimum');
        }
        
        $barang = $query->orderBy('nama', 'asc')->get();

        // Total aset khusus data yang difilter saja di PDF
        $totalAset = 0;
        foreach ($barang as $b) {
            $totalAset += ($b->stok * $b->harga_modal);
        }

        return view('laporan.stok-pdf', compact('barang', 'totalAset', 'statusFilter'));
    }
}