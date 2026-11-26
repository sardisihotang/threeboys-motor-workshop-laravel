<?php

namespace App\Http\Controllers;

use App\Models\TransaksiPembelian; // PENTING: Gunakan TransaksiPembelian, bukan Pembelian
use App\Models\DetailPembelian;
use App\Models\Supplier;
use App\Models\BarangServis;
use App\Helpers\GenerateKode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PembelianController extends Controller
{
    public function index()
    {
        $supplier = Supplier::where('status', 'aktif')->orderBy('nama', 'asc')->get();
        $kodeNota = GenerateKode::pembelian(); 
        return view('pembelian.index', compact('supplier', 'kodeNota'));
    }

    public function cariBarang(Request $request)
    {
        $keyword = $request->q;
        $barang = BarangServis::where('tipe', 'barang')
            ->where(function($query) use ($keyword) {
                $query->where('kode', 'like', "%$keyword%")
                      ->orWhere('barcode', 'like', "%$keyword%")
                      ->orWhere('nama', 'like', "%$keyword%");
            })->get();
        
        return response()->json($barang);
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date|before_or_equal:today',
            'id_supplier' => 'required|exists:suppliers,id',
            'cart' => 'required|json'
        ]);

        $cart = json_decode($request->cart, true);
        if(empty($cart)) {
            return back()->with('error', 'Keranjang belanja masih kosong!');
        }

        DB::beginTransaction();
        try {
            $totalBelanja = 0;

            // 1. Buat Header Transaksi
            $pembelian = TransaksiPembelian::create([
                'kode_transaksi' => GenerateKode::pembelian(),
                'tanggal' => $request->tanggal . ' ' . Carbon::now()->format('H:i:s'),
                'id_supplier' => $request->id_supplier,
                'id_user' => Auth::id(),
                'total' => 0,
                'status' => 'selesai' // <--- PASTIKAN MENYIMPAN STATUS INI
            ]);

            foreach ($cart as $item) {
                $subtotal = $item['harga_modal'] * $item['qty'];
                $totalBelanja += $subtotal;

                // 2. Simpan Detail
                DetailPembelian::create([
                    'id_transaksi_pembelian' => $pembelian->id,
                    'id_barang' => $item['id_barang'],
                    'nama_barang' => $item['nama_barang'],
                    'harga_modal' => $item['harga_modal'],
                    'qty' => $item['qty'],
                    'subtotal' => $subtotal
                ]);

                // 3. Update Master Barang
                $barang = BarangServis::find($item['id_barang']);
                if ($barang) {
                    $barang->increment('stok', $item['qty']);
                    $barang->update([
                        'harga_modal' => $item['harga_modal'],
                        'harga_jual' => $item['harga_jual'] 
                    ]);
                }
            }

            $pembelian->update(['total' => $totalBelanja]);

            DB::commit();
            return redirect()->route('pembelian.index')->with('success', 'Transaksi belanja berhasil! Stok dan harga master telah diperbarui.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }
}