<?php

namespace App\Http\Controllers;

use App\Models\Mekanik;
use App\Models\DetailPenjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PenggajianController extends Controller
{
    public function index()
    {
        $mekanik = Mekanik::orderBy('nama', 'asc')->get();
        
        foreach ($mekanik as $m) {
            $jenisGaji = strtolower(trim($m->jenis_gaji));
            $m->is_persen = str_contains($jenisGaji, 'persen') || str_contains($jenisGaji, 'komisi');
            $m->label_gaji = $m->is_persen ? 'Persenan' : 'Bulanan';
            
            // LOGIKA EMAS: Semua mekanik (Persen maupun Bulanan) akan terus menumpuk aktivitasnya
            // sampai admin menekan tombol Cairkan / Arsipkan.
            $queryAktivitas = DetailPenjualan::where('id_mekanik', $m->id)
                ->whereIn('id_transaksi_penjualan', function($query) {
                    $query->select('id')->from('transaksi_penjualan')->where('status', 'selesai');
                })
                ->where(function($q) {
                    $q->whereNull('id_penggajian')->orWhere('id_penggajian', 0)->orWhere('id_penggajian', '');
                });

            $m->simulasi_komisi = $queryAktivitas->sum('nominal_komisi');
            $m->jumlah_servis = $queryAktivitas->count();
        }

        // Riwayat sekarang ditampilkan untuk SEMUA mekanik
        $riwayat = DB::table('penggajian_mekanik')
            ->join('mekanik', 'penggajian_mekanik.id_mekanik', '=', 'mekanik.id')
            ->select('penggajian_mekanik.*', 'mekanik.nama', 'mekanik.jenis_gaji', 'mekanik.nomor_hp')
            ->orderBy('penggajian_mekanik.created_at', 'desc')->limit(50)->get();
        
        return view('penggajian.index', compact('mekanik', 'riwayat'));
    }

    public function rincian($id)
    {
        $detail = DB::table('detail_penjualan')
            ->join('transaksi_penjualan', 'detail_penjualan.id_transaksi_penjualan', '=', 'transaksi_penjualan.id')
            ->where('detail_penjualan.id_mekanik', $id)
            ->where('transaksi_penjualan.status', 'selesai')
            ->where(function($q) {
                $q->whereNull('detail_penjualan.id_penggajian')->orWhere('detail_penjualan.id_penggajian', 0)->orWhere('detail_penjualan.id_penggajian', '');
            })
            ->select('detail_penjualan.*', 'transaksi_penjualan.kode_transaksi', 'transaksi_penjualan.created_at as tgl_transaksi')
            ->orderBy('transaksi_penjualan.created_at', 'asc')->get();
            
        return response()->json($detail);
    }

    public function cekPeriode($id)
    {
        $minDate = DetailPenjualan::where('id_mekanik', $id)
            ->where(function($q) { $q->whereNull('id_penggajian')->orWhere('id_penggajian', 0)->orWhere('id_penggajian', ''); })
            ->min('created_at');

        $maxDate = DetailPenjualan::where('id_mekanik', $id)
            ->where(function($q) { $q->whereNull('id_penggajian')->orWhere('id_penggajian', 0)->orWhere('id_penggajian', ''); })
            ->max('created_at');

        return response()->json([
            'min' => $minDate ? Carbon::parse($minDate)->timezone('Asia/Jakarta')->format('Y-m-d') : Carbon::now('Asia/Jakarta')->format('Y-m-d'),
            'max' => $maxDate ? Carbon::parse($maxDate)->timezone('Asia/Jakarta')->format('Y-m-d') : Carbon::now('Asia/Jakarta')->format('Y-m-d')
        ]);
    }

    public function cairkan(Request $request, $id)
    {
        $request->validate(['tgl_awal' => 'required|date', 'tgl_akhir' => 'required|date']);

        $mekanik = Mekanik::findOrFail($id);
        
        DB::beginTransaction();
        try {
            $details = DetailPenjualan::where('id_mekanik', $id)
                ->where(function($q) { $q->whereNull('id_penggajian')->orWhere('id_penggajian', 0)->orWhere('id_penggajian', ''); })
                ->whereIn('id_transaksi_penjualan', function($query) { $query->select('id')->from('transaksi_penjualan')->where('status', 'selesai'); })
                ->whereBetween(DB::raw('DATE(created_at)'), [$request->tgl_awal, $request->tgl_akhir])
                ->lockForUpdate()->get();
                
            if ($details->isEmpty()) { return back()->with('error', 'Tidak ada aktivitas pada periode ini.'); }
            
            $totalKomisi = $details->sum('nominal_komisi');
            $waktuCair = Carbon::now('Asia/Jakarta');

            $idPenggajian = DB::table('penggajian_mekanik')->insertGetId([
                'id_mekanik' => $id,
                'periode_awal' => $request->tgl_awal,
                'periode_akhir' => $request->tgl_akhir,
                'total_komisi' => $totalKomisi,
                'tanggal_cair' => $waktuCair,
                'id_user' => Auth::id(),
                'terkirim_whatsapp' => ($request->kirim_wa == '1' ? 1 : 0),
                'created_at' => $waktuCair,
                'updated_at' => $waktuCair
            ]);

            $dataDetail = [];
            foreach ($details as $d) {
                $dataDetail[] = [
                    'id_penggajian' => $idPenggajian,
                    'id_detail_penjualan' => $d->id,
                    'nominal_komisi' => $d->nominal_komisi,
                    'created_at' => $waktuCair,
                    'updated_at' => $waktuCair
                ];
            }
            DB::table('penggajian_mekanik_detail')->insert($dataDetail);
            
            DetailPenjualan::whereIn('id', $details->pluck('id'))->update(['id_penggajian' => $idPenggajian]);

            DB::commit();

            if ($request->kirim_wa == '1' && $mekanik->nomor_hp) {
                return redirect()->route('penggajian.index')->with([
                    'success' => 'Berhasil diproses!',
                    'wa_link' => $this->generateWaLink($mekanik->nomor_hp, $mekanik->nama, $details, $totalKomisi, $request->tgl_awal, $request->tgl_akhir, $waktuCair)
                ]);
            }
            return back()->with('success', 'Berhasil diproses (Tanpa WA)!');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal memproses: ' . $e->getMessage());
        }
    }

    public function rincianRiwayat($id_penggajian)
    {
        // CARA 1: Cari lewat tabel relasi
        $detail = DB::table('penggajian_mekanik_detail')
            ->join('detail_penjualan', 'penggajian_mekanik_detail.id_detail_penjualan', '=', 'detail_penjualan.id')
            ->join('transaksi_penjualan', 'detail_penjualan.id_transaksi_penjualan', '=', 'transaksi_penjualan.id')
            ->where('penggajian_mekanik_detail.id_penggajian', $id_penggajian)
            ->select('detail_penjualan.*', 'transaksi_penjualan.kode_transaksi', 'transaksi_penjualan.created_at as tgl_transaksi')
            ->orderBy('transaksi_penjualan.created_at', 'asc')->get();

        // CARA 2: Cari langsung di tabel detail penjualan (Fall-back pertama)
        if ($detail->isEmpty()) {
            $detail = DB::table('detail_penjualan')
                ->join('transaksi_penjualan', 'detail_penjualan.id_transaksi_penjualan', '=', 'transaksi_penjualan.id')
                ->where('detail_penjualan.id_penggajian', $id_penggajian)
                ->select('detail_penjualan.*', 'transaksi_penjualan.kode_transaksi', 'transaksi_penjualan.created_at as tgl_transaksi')
                ->orderBy('transaksi_penjualan.created_at', 'asc')->get();
        }

        // CARA 3: Pencarian Pamungkas berdasarkan TANGGAL dan MEKANIK
        if ($detail->isEmpty()) {
            $riwayat = DB::table('penggajian_mekanik')->where('id', $id_penggajian)->first();
            
            if ($riwayat) {
                $detail = DB::table('detail_penjualan')
                    ->join('transaksi_penjualan', 'detail_penjualan.id_transaksi_penjualan', '=', 'transaksi_penjualan.id')
                    ->where('detail_penjualan.id_mekanik', $riwayat->id_mekanik)
                    ->where('transaksi_penjualan.status', 'selesai')
                    ->whereBetween(DB::raw('DATE(detail_penjualan.created_at)'), [$riwayat->periode_awal, $riwayat->periode_akhir])
                    ->select('detail_penjualan.*', 'transaksi_penjualan.kode_transaksi', 'transaksi_penjualan.created_at as tgl_transaksi')
                    ->orderBy('transaksi_penjualan.created_at', 'asc')->get();
            }
        }

        return response()->json($detail);
    }

    public function resendWa($id_penggajian)
    {
        $penggajian = DB::table('penggajian_mekanik')
            ->join('mekanik', 'penggajian_mekanik.id_mekanik', '=', 'mekanik.id')
            ->where('penggajian_mekanik.id', $id_penggajian)
            ->select('penggajian_mekanik.*', 'mekanik.nama', 'mekanik.nomor_hp')
            ->first();

        if (!$penggajian || !$penggajian->nomor_hp) { return back()->with('error', 'Gagal mengirim WA. Nomor HP tidak ditemukan.'); }

        $details = DB::table('penggajian_mekanik_detail')
            ->join('detail_penjualan', 'penggajian_mekanik_detail.id_detail_penjualan', '=', 'detail_penjualan.id')
            ->where('penggajian_mekanik_detail.id_penggajian', $id_penggajian)
            ->select('detail_penjualan.*')
            ->get();
            
        if ($details->isEmpty()) {
            $details = DB::table('detail_penjualan')->where('id_penggajian', $id_penggajian)->get();
        }

        if ($details->isEmpty()) {
            $details = DB::table('detail_penjualan')
                    ->where('id_mekanik', $penggajian->id_mekanik)
                    ->whereBetween(DB::raw('DATE(created_at)'), [$penggajian->periode_awal, $penggajian->periode_akhir])
                    ->get();
        }

        $link = $this->generateWaLink($penggajian->nomor_hp, $penggajian->nama, $details, $penggajian->total_komisi, $penggajian->periode_awal, $penggajian->periode_akhir, Carbon::parse($penggajian->tanggal_cair)->timezone('Asia/Jakarta'));

        DB::table('penggajian_mekanik')->where('id', $id_penggajian)->update(['terkirim_whatsapp' => 1]);

        return redirect()->away($link);
    }

    public function generateWaLink($hp, $nama, $details, $totalKomisi, $tglAwal, $tglAkhir, $waktuCair)
    {
        $phone = substr($hp, 0, 1) == '0' ? '62' . substr($hp, 1) : $hp;
        $rp = number_format($totalKomisi, 0, ',', '.');
        $aw = Carbon::parse($tglAwal)->format('d/m/Y');
        $ak = Carbon::parse($tglAkhir)->format('d/m/Y');
        $jam = $waktuCair->format('d M Y, H:i');
        
        $text = "Halo {$nama},\n";
        
        if ($totalKomisi > 0) {
            $text .= "Pencairan Gaji/Komisi Anda telah diproses.\n";
        } else {
            $text .= "Berikut adalah Laporan Evaluasi Aktivitas Servis Anda.\n";
        }

        $text .= "Waktu Rekap: $jam WIB\n";
        $text .= "Periode: $aw s/d $ak\n\n";
        
        // Memisahkan Non-Komisi dan Komisi
        $strNonKomisi = "";
        $strKomisi = "";

        foreach ($details as $d) {
            $nom = number_format($d->nominal_komisi, 0, ',', '.');
            if ($d->nominal_komisi > 0) {
                // Item Komisi (Kotak Hitam + Nominal)
                $strKomisi .= "▪️ {$d->nama_item} : Rp {$nom}\n";
            } else {
                // Item Non-Komisi (Kotak Putih, tanpa Nominal)
                $strNonKomisi .= "▫️ {$d->nama_item}\n";
            }
        }
        
        // Menyusun tampilan jika ada item Non-Komisi
        if ($strNonKomisi !== "") {
            $text .= "ITEM TERCATAT (NON-KOMISI):\n";
            $text .= $strNonKomisi;
            $text .= "\n";
        }

        // Menyusun tampilan jika ada item Komisi
        if ($strKomisi !== "") {
            $text .= "RINCIAN KOMISI:\n";
            $text .= $strKomisi;
            $text .= "\n";
        }
        
        $text .= "====================\n";
        if ($totalKomisi > 0) {
            $text .= "TOTAL DITERIMA: Rp {$rp}\n";
        } else {
            $text .= "CATATAN: Komisi Rp 0 (Gaji Pokok)\n";
        }
        $text .= "====================\n\n";
        $text .= "Terima kasih atas kerja keras luar biasa hari ini!\n";
        $text .= "Selamat beristirahat dan mari gass poll lagi besok..\n";
        
        return "https://wa.me/{$phone}?text=" . rawurlencode($text);
    }
}