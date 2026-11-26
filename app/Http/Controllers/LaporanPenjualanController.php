<?php

namespace App\Http\Controllers;

use App\Models\TransaksiPenjualan;
use App\Models\DetailPenjualan;
use App\Models\BarangServis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaporanPenjualanController extends Controller
{
    public function index(Request $request)
    {
        // Default filter: 30 hari terakhir
        $tgl_awal = $request->tgl_awal ?? Carbon::now()->subDays(30)->format('Y-m-d');
        $tgl_akhir = $request->tgl_akhir ?? Carbon::now()->format('Y-m-d');

        $transaksi = TransaksiPenjualan::with(['userKasir', 'pelanggan'])
            ->whereBetween(DB::raw('DATE(created_at)'), [$tgl_awal, $tgl_akhir])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('laporan.penjualan', compact('transaksi', 'tgl_awal', 'tgl_akhir'));
    }

    // Endpoint AJAX untuk melihat rincian di Modal
    public function detail($id)
    {
        $detail = DetailPenjualan::with('mekanik')->where('id_transaksi_penjualan', $id)->get();
        return response()->json($detail);
    }

    // Fitur Batal Khusus Admin
    public function batal($id)
    {
        if (Auth::user()->role !== 'admin') {
            return back()->with('error', 'Hanya Admin yang dapat membatalkan transaksi.');
        }

        $transaksi = TransaksiPenjualan::with('detailPenjualan')->findOrFail($id);
        
        if ($transaksi->status === 'dibatalkan') {
            return back()->with('error', 'Transaksi sudah dibatalkan sebelumnya.');
        }

        // [BARU] Transaksi lebih dari 3 hari tidak bisa dibatalkan lagi
        if (Carbon::now()->gt(Carbon::parse($transaksi->created_at)->addDays(3))) {
            return back()->with('error', 'Transaksi sudah lebih dari 3 hari dan tidak bisa dibatalkan lagi.');
        }

        DB::beginTransaction();
        try {
            // 1. Ubah status transaksi
            $transaksi->update([
                'status' => 'dibatalkan',
                'id_user_pembatalan' => Auth::id(),
                'waktu_pembatalan' => Carbon::now()
            ]);

            // 2. Kembalikan Stok Barang
            foreach ($transaksi->detailPenjualan as $item) {
                if ($item->tipe === 'barang') {
                    BarangServis::where('id', $item->id_barang_servis)->increment('stok', $item->qty);
                }
            }

            DB::commit();
            return back()->with('success', 'Transaksi berhasil dibatalkan. Stok barang telah dikembalikan.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal membatalkan: ' . $e->getMessage());
        }
    }

    // Export PDF
    public function pdf(Request $request)
    {
        $tgl_awal = $request->tgl_awal;
        $tgl_akhir = $request->tgl_akhir;

        // Tambahkan with('detailPenjualan') untuk memuat rincian
        $transaksi = TransaksiPenjualan::with(['userKasir', 'pelanggan', 'detailPenjualan'])
            ->whereBetween(DB::raw('DATE(created_at)'), [$tgl_awal, $tgl_akhir])
            ->orderBy('created_at', 'asc')->get();

        return view('laporan.penjualan-pdf', compact('transaksi', 'tgl_awal', 'tgl_akhir'));
    }

    // Export CSV/Excel
    public function csv(Request $request)
    {
        $tgl_awal = $request->tgl_awal;
        $tgl_akhir = $request->tgl_akhir;

        $transaksi = TransaksiPenjualan::with(['userKasir', 'pelanggan', 'detailPenjualan'])
            ->whereBetween(DB::raw('DATE(created_at)'), [$tgl_awal, $tgl_akhir])
            ->orderBy('created_at', 'asc')->get();

        $fileName = "Lap_Penjualan_Rinci_{$tgl_awal}_sd_{$tgl_akhir}.csv";
        $headers = [
            "Content-type" => "text/csv", "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma" => "no-cache", "Cache-Control" => "must-revalidate, post-check=0, pre-check=0", "Expires" => "0"
        ];

        $callback = function() use($transaksi) {
            $file = fopen('php://output', 'w');
            // Header CSV Disesuaikan untuk Detail
            fputcsv($file, ['Tanggal', 'No. Nota', 'Status', 'Pelanggan', 'Kasir', 'Tipe', 'Nama Item', 'Qty', 'Harga Satuan', 'Subtotal']);

            foreach ($transaksi as $t) {
                foreach ($t->detailPenjualan as $d) {
                    fputcsv($file, [
                        Carbon::parse($t->created_at)->format('Y-m-d H:i'),
                        $t->kode_transaksi,
                        $t->status,
                        $t->pelanggan->nama ?? 'Umum',
                        $t->userKasir->nama ?? 'Sistem',
                        $d->tipe,
                        $d->nama_item,
                        $d->tipe == 'servis' ? '-' : $d->qty,
                        $d->harga_satuan,
                        $d->subtotal
                    ]);
                }
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}