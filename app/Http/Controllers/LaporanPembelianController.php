<?php

namespace App\Http\Controllers;

use App\Models\TransaksiPembelian;
use App\Models\DetailPembelian;
use App\Models\BarangServis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaporanPembelianController extends Controller
{
    public function index(Request $request)
    {
        $tgl_awal = $request->tgl_awal ?? Carbon::now()->subDays(30)->format('Y-m-d');
        $tgl_akhir = $request->tgl_akhir ?? Carbon::now()->format('Y-m-d');

        // Kita filter menggunakan kolom 'tanggal' sesuai database Anda
        $transaksi = TransaksiPembelian::with(['user', 'supplier'])
            ->whereBetween(DB::raw('DATE(tanggal)'), [$tgl_awal, $tgl_akhir])
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('laporan.pembelian', compact('transaksi', 'tgl_awal', 'tgl_akhir'));
    }

    public function detail($id)
    {
        // Tidak perlu with('barangServis') karena nama_barang sudah ada di tabel detail_pembelian
        $detail = DetailPembelian::where('id_transaksi_pembelian', $id)->get();
        return response()->json($detail);
    }

    public function batal($id)
    {
        if (Auth::user()->role !== 'admin') {
            return back()->with('error', 'Hanya Admin yang dapat membatalkan transaksi.');
        }

        $transaksi = TransaksiPembelian::with('detailPembelian')->findOrFail($id);
        
        if (isset($transaksi->status) && $transaksi->status === 'dibatalkan') {
            return back()->with('error', 'Transaksi sudah dibatalkan sebelumnya.');
        }

        // [BARU] Transaksi lebih dari 7 hari (1 minggu) tidak bisa dibatalkan lagi
        if (Carbon::now()->gt(Carbon::parse($transaksi->created_at)->addDays(7))) {
            return back()->with('error', 'Transaksi sudah lebih dari 7 hari dan tidak bisa dibatalkan lagi.');
        }

        DB::beginTransaction();
        try {
            // ========================================================
            // 1. VALIDASI KEAMANAN STOK (PENCEGAHAN STOK NEGATIF)
            // ========================================================
            foreach ($transaksi->detailPembelian as $item) {
                $barang = BarangServis::find($item->id_barang);
                
                if ($barang) {
                    // Jika stok saat ini LEBIH KECIL dari qty yang mau dibatalkan (dikurangi)
                    if ($barang->stok < $item->qty) {
                        DB::rollback(); // Hentikan proses
                        return back()->with('error', 'GAGAL DIBATALKAN: Stok barang "' . $barang->nama . '" saat ini (' . $barang->stok . ') kurang dari jumlah kulakan (' . $item->qty . '). Barang ini kemungkinan sudah terjual.');
                    }
                }
            }

            // ========================================================
            // 2. JIKA LOLOS VALIDASI, EKSEKUSI PEMBATALAN
            // ========================================================
            $transaksi->update([
                'status' => 'dibatalkan'
            ]);

            foreach ($transaksi->detailPembelian as $item) {
                BarangServis::where('id', $item->id_barang)->decrement('stok', $item->qty);
            }

            DB::commit();
            return back()->with('success', 'Transaksi Pembelian dibatalkan. Stok barang telah dikurangi kembali dengan aman.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan sistem saat membatalkan: ' . $e->getMessage());
        }
    }

    public function pdf(Request $request)
    {
        $tgl_awal = $request->tgl_awal;
        $tgl_akhir = $request->tgl_akhir;

        $transaksi = TransaksiPembelian::with(['user', 'supplier', 'detailPembelian'])
            ->whereBetween(DB::raw('DATE(tanggal)'), [$tgl_awal, $tgl_akhir])
            ->orderBy('tanggal', 'asc')->get();

        return view('laporan.pembelian-pdf', compact('transaksi', 'tgl_awal', 'tgl_akhir'));
    }

    public function csv(Request $request)
    {
        $tgl_awal = $request->tgl_awal;
        $tgl_akhir = $request->tgl_akhir;

        $transaksi = TransaksiPembelian::with(['user', 'supplier', 'detailPembelian'])
            ->whereBetween(DB::raw('DATE(tanggal)'), [$tgl_awal, $tgl_akhir])
            ->orderBy('tanggal', 'asc')->get();

        $fileName = "Lap_Pembelian_Rinci_{$tgl_awal}_sd_{$tgl_akhir}.csv";
        $headers = [
            "Content-type" => "text/csv", "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma" => "no-cache", "Cache-Control" => "must-revalidate, post-check=0, pre-check=0", "Expires" => "0"
        ];

        $callback = function() use($transaksi) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Tanggal', 'No. Transaksi', 'Status', 'Supplier', 'Admin', 'Nama Barang', 'Qty Masuk', 'Harga Modal', 'Subtotal']);

            foreach ($transaksi as $t) {
                foreach ($t->detailPembelian as $d) {
                    fputcsv($file, [
                        Carbon::parse($t->tanggal)->format('Y-m-d H:i'),
                        $t->kode_transaksi,
                        $t->status ?? 'selesai',
                        // PERBAIKAN: Mengubah nama_supplier menjadi nama
                        $t->supplier->nama ?? 'Tanpa Supplier',
                        $t->user->nama ?? 'Sistem',
                        $d->nama_barang,
                        $d->qty,
                        $d->harga_modal,
                        $d->subtotal
                    ]);
                }
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}