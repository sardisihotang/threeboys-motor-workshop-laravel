<?php

namespace App\Http\Controllers;

use App\Models\TransaksiPenjualan;
use App\Models\DetailPenjualan;
use App\Models\BarangServis;
use App\Models\Pelanggan;
use App\Models\Mekanik;
use App\Helpers\GenerateKode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    public function index()
    {
        $kodeNota = GenerateKode::penjualan();
        // Menggunakan status 'bekerja' sesuai tabel Anda
        $mekanik = Mekanik::where('status', 'bekerja')->orderBy('nama', 'asc')->get();
        $servis = BarangServis::where('tipe', 'servis')->where('status', 'aktif')->orderBy('nama', 'asc')->get();
        
        return view('penjualan.index', compact('kodeNota', 'mekanik', 'servis'));
    }

    public function cariBarang(Request $request)
    {
        $keyword = $request->q;
        $barang = BarangServis::where('tipe', 'barang')
            ->where('status', 'aktif')
            ->where(function($query) use ($keyword) {
                $query->where('kode', 'like', "%$keyword%")
                      ->orWhere('barcode', 'like', "%$keyword%")
                      ->orWhere('nama', 'like', "%$keyword%");
            })->get();
        return response()->json($barang);
    }

    public function cariPelanggan(Request $request)
    {
        $keyword = $request->q;
        $pelanggan = Pelanggan::where('nama', 'like', "%$keyword%")
                              ->orWhere('nomor_hp', 'like', "%$keyword%")
                              ->get();
        return response()->json($pelanggan);
    }

    public function store(Request $request)
    {
        $request->validate([
            'cart' => 'required|json',
            'metode_pembayaran' => 'required|in:Tunai,Transfer',
            'jumlah_bayar' => 'required'
        ]);

        $cart = json_decode($request->cart, true);
        if(empty($cart)) return back()->with('error', 'Keranjang masih kosong!');

        $diskon = (int) str_replace('.', '', $request->diskon ?? 0);
        $jumlahBayar = (int) str_replace('.', '', $request->jumlah_bayar);

        DB::beginTransaction();
        try {
            $subtotalGlobal = 0;

            $transaksi = TransaksiPenjualan::create([
                'kode_transaksi' => GenerateKode::penjualan(),
                'tanggal' => Carbon::now(),
                'id_pelanggan' => $request->id_pelanggan ?: null,
                'id_mekanik_global' => $request->id_mekanik_global ?: null,
                'id_user' => Auth::id(),
                'subtotal' => 0, 
                'diskon' => $diskon,
                'total' => 0,    
                'metode_pembayaran' => $request->metode_pembayaran,
                'jumlah_bayar' => $jumlahBayar,
                'kembalian' => 0,
                'status' => 'selesai',
                'dicetak_struk' => 0 
            ]);

            // 2. Looping Keranjang
            foreach ($cart as $item) {
                $subtotalBaris = $item['harga'] * $item['qty'];
                $subtotalGlobal += $subtotalBaris;

                $idMekanikBaris = !empty($item['id_mekanik']) ? $item['id_mekanik'] : ($request->id_mekanik_global ?: null);
                
                $nominalKomisi = 0;
                $jenis_komisi = null;
                $nilai_komisi = 0;

                $barangDB = BarangServis::find($item['id']);
                if ($barangDB) {
                    $jenis_komisi = trim(strtolower((string)$barangDB->jenis_komisi_mekanik));
                    $nilai_komisi = floatval($barangDB->nilai_komisi_mekanik);
                }

                // HITUNG KOMISI UNTUK SEMUA MEKANIK (Untuk evaluasi / KPI mekanik bulanan)
                if (!empty($idMekanikBaris)) {
                    if (str_contains($jenis_komisi, 'nominal') || str_contains($jenis_komisi, 'tetap')) {
                        $nominalKomisi = $nilai_komisi * intval($item['qty']);
                    } elseif (str_contains($jenis_komisi, 'persen')) {
                        $nominalKomisi = ($subtotalBaris * $nilai_komisi) / 100;
                    }
                }

                DetailPenjualan::create([
                    'id_transaksi_penjualan' => $transaksi->id,
                    'id_barang_servis' => $item['id'],
                    'tipe' => $item['tipe'],
                    'nama_item' => $item['nama'],
                    'harga_satuan' => $item['harga'],
                    'harga_modal' => $item['harga_modal'] ?? 0,
                    'qty' => $item['qty'],
                    'subtotal' => $subtotalBaris,
                    'id_mekanik' => empty($idMekanikBaris) ? null : $idMekanikBaris,
                    'jenis_komisi_mekanik' => $jenis_komisi,
                    'nilai_komisi_mekanik' => $nilai_komisi,
                    'nominal_komisi' => $nominalKomisi,
                ]);

                if ($item['tipe'] == 'barang') {
                    BarangServis::where('id', $item['id'])->decrement('stok', $item['qty']);
                }
            }

            $totalAkhir = $subtotalGlobal - $diskon;
            $transaksi->update([
                'subtotal' => $subtotalGlobal,
                'total' => $totalAkhir,
                'kembalian' => $jumlahBayar - $totalAkhir
            ]);

            DB::commit();
            
            return redirect()->route('penjualan.index')->with([
                'success' => 'Transaksi Penjualan Berhasil Disimpan!',
                'print_id' => $transaksi->id
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    public function struk($id)
    {
        $transaksi = TransaksiPenjualan::with(['userKasir', 'detailPenjualan.mekanik'])->findOrFail($id);
        if ($transaksi->dicetak_struk == 0) { $transaksi->update(['dicetak_struk' => 1]); }
        
        $mekaniks = [];
        foreach ($transaksi->detailPenjualan as $detail) {
            if ($detail->mekanik) { $mekaniks[] = $detail->mekanik->nama; }
        }
        $namaMekanik = implode(', ', array_unique($mekaniks));
        
        return view('penjualan.struk', compact('transaksi', 'namaMekanik'));
    }
}