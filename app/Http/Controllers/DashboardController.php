<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Supplier;
use App\Models\Pelanggan;
use App\Models\Mekanik;
use App\Models\BarangServis;
use App\Models\TransaksiPenjualan;
use App\Models\DetailPenjualan;
use App\Models\TransaksiPembelian;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // 1. FILTER TANGGAL (Default 30 hari terakhir)
        $defaultTgl1 = Carbon::today()->subDays(30)->format('Y-m-d');
        $defaultTgl2 = Carbon::today()->format('Y-m-d');

        $tgl1 = $request->get('tgl1', $defaultTgl1);
        $tgl2 = $request->get('tgl2', $defaultTgl2);
        $hariIni = Carbon::today()->format('Y-m-d');

        // 1b. FILTER MASING-MASING GRAFIK ZONA 4 (berdiri sendiri, tidak ikut filter utama)
        $ambilTanggal = function ($key, $default) use ($request) {
            $v = $request->get($key);
            if (is_string($v) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $v)) {
                try {
                    return Carbon::createFromFormat('Y-m-d', $v)->format('Y-m-d');
                } catch (\Exception $e) {
                    // abaikan, pakai default
                }
            }
            return $default;
        };
        $ambilBulan = function ($key, $default) use ($request) {
            $v = $request->get($key);
            if (is_string($v) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $v)) {
                return $v;
            }
            return $default;
        };

        // Donat Komposisi Laba
        $labaTgl1 = $ambilTanggal('laba_tgl1', $defaultTgl1);
        $labaTgl2 = $ambilTanggal('laba_tgl2', $defaultTgl2);
        if ($labaTgl1 > $labaTgl2) { [$labaTgl1, $labaTgl2] = [$labaTgl2, $labaTgl1]; }

        // Donat Pendapatan Mekanik
        $mekTgl1 = $ambilTanggal('mek_tgl1', $defaultTgl1);
        $mekTgl2 = $ambilTanggal('mek_tgl2', $defaultTgl2);
        if ($mekTgl1 > $mekTgl2) { [$mekTgl1, $mekTgl2] = [$mekTgl2, $mekTgl1]; }

        // Bar Gaji (Komisi) per Mekanik
        $gajiTgl1 = $ambilTanggal('gaji_tgl1', $defaultTgl1);
        $gajiTgl2 = $ambilTanggal('gaji_tgl2', $defaultTgl2);
        if ($gajiTgl1 > $gajiTgl2) { [$gajiTgl1, $gajiTgl2] = [$gajiTgl2, $gajiTgl1]; }

        // Omzet vs Belanja Supplier (per bulan, default 6 bulan terakhir termasuk bulan ini)
        $bln2 = $ambilBulan('bln2', Carbon::today()->format('Y-m'));
        $bln1 = $ambilBulan('bln1', Carbon::today()->startOfMonth()->subMonths(5)->format('Y-m'));
        if ($bln1 > $bln2) { [$bln1, $bln2] = [$bln2, $bln1]; }
        // Batasi maksimal 36 bulan supaya grafik tetap ringan & terbaca
        if (Carbon::parse($bln1 . '-01')->diffInMonths(Carbon::parse($bln2 . '-01')) > 35) {
            $bln1 = Carbon::parse($bln2 . '-01')->subMonths(35)->format('Y-m');
        }

        // 2. MASTER DATA
        $dataMaster = [
            'pengguna' => User::count(),
            'supplier' => Supplier::count(),
            'pelanggan' => Pelanggan::count(),
            'mekanik' => Mekanik::count(),
            'barang' => BarangServis::where('tipe', 'barang')->count(),
            'servis' => BarangServis::where('tipe', 'servis')->count(),
        ];

        // 3. STOK MENIPIS & HABIS
        $stokMenipis = BarangServis::where('tipe', 'barang')->whereColumn('stok', '<=', 'stok_minimum')->where('stok', '>', 0)->get();
        $stokHabis = BarangServis::where('tipe', 'barang')->where('stok', '<=', 0)->get();

        // 4. OMZET & KAS HARI INI
        $penjualanHariIni = TransaksiPenjualan::whereDate('tanggal', $hariIni)->where('status', 'selesai')->get();
        $omzetTotalHariIni = $penjualanHariIni->sum('total');
        $diskonHariIni = $penjualanHariIni->sum('diskon');

        $tunaiHariIni = 0;
        $transferHariIni = 0;
        foreach ($penjualanHariIni as $trx) {
            if (strtolower(trim($trx->metode_pembayaran)) == 'tunai') {
                $tunaiHariIni += $trx->total;
            } elseif (strtolower(trim($trx->metode_pembayaran)) == 'transfer') {
                $transferHariIni += $trx->total;
            }
        }

        $detailHariIni = DetailPenjualan::whereIn('id_transaksi_penjualan', $penjualanHariIni->pluck('id'))->get();
        $omzetBarangHariIni = $detailHariIni->where('tipe', 'barang')->sum('subtotal');
        $omzetServisHariIni = $detailHariIni->where('tipe', 'servis')->sum('subtotal');

        // 5. BARANG & SERVIS TERJUAL HARI INI (tanpa limit, semua yang laku hari ini)
        $idTrxHariIni = $penjualanHariIni->pluck('id');

        $barangLarisHariIni = DetailPenjualan::select('nama_item', DB::raw('SUM(qty) as total_qty'))
                                ->whereIn('id_transaksi_penjualan', $idTrxHariIni)
                                ->where('tipe', 'barang')
                                ->groupBy('nama_item')
                                ->orderByDesc('total_qty')
                                ->orderBy('nama_item')
                                ->get();

        $servisLarisHariIni = DetailPenjualan::select('nama_item', DB::raw('COUNT(id) as total_qty'))
                                ->whereIn('id_transaksi_penjualan', $idTrxHariIni)
                                ->where('tipe', 'servis')
                                ->groupBy('nama_item')
                                ->orderByDesc('total_qty')
                                ->orderBy('nama_item')
                                ->get();

        // 5b. TERLARIS 30 HARI TERAKHIR (maks. 20 baris, hanya transaksi 'selesai')
        $tgl30Awal = Carbon::today()->subDays(29)->format('Y-m-d'); // 30 hari termasuk hari ini

        $barangLaris30Hari = DB::table('detail_penjualan as d')
                                ->join('transaksi_penjualan as t', 'd.id_transaksi_penjualan', '=', 't.id')
                                ->select('d.nama_item', DB::raw('SUM(d.qty) as total_qty'))
                                ->where('t.status', 'selesai')
                                ->where('d.tipe', 'barang')
                                ->whereDate('t.tanggal', '>=', $tgl30Awal)
                                ->whereDate('t.tanggal', '<=', $hariIni)
                                ->groupBy('d.nama_item')
                                ->orderByDesc('total_qty')
                                ->orderBy('d.nama_item')
                                ->limit(20)->get();

        $servisTeratas30Hari = DB::table('detail_penjualan as d')
                                ->join('transaksi_penjualan as t', 'd.id_transaksi_penjualan', '=', 't.id')
                                ->select('d.nama_item', DB::raw('COUNT(d.id) as total_qty'))
                                ->where('t.status', 'selesai')
                                ->where('d.tipe', 'servis')
                                ->whereDate('t.tanggal', '>=', $tgl30Awal)
                                ->whereDate('t.tanggal', '<=', $hariIni)
                                ->groupBy('d.nama_item')
                                ->orderByDesc('total_qty')
                                ->orderBy('d.nama_item')
                                ->limit(20)->get();

        // 6. VARIABEL GLOBAL UNTUK ADMIN
        $omzetBarang = 0; $omzetServis = 0; $omzetGabungan = 0;
        $totalPengeluaran = 0; $totalLabaBarang = 0; $totalLabaServis = 0; $totalLabaGabungan = 0;
        $gajiBelumCair = 0;
        $komisiMekanik = 0; $diskonAdmin = 0;
        $labelsGrafik = []; $dataChartBarang = []; $dataChartServis = []; $dataChartOmzet = []; $dataChartLaba = [];

        // Variabel tambahan untuk Rata-rata
        $avgBarang = 0; $avgServis = 0; $avgOmzet = 0; $avgLaba = 0;

        // Variabel Zona 4
        $labaDonutBarang = 0; $labaDonutServis = 0;
        $labelsMekanik = []; $dataMekanik = []; $totalMekanik = 0;
        $labelsPerbandingan = []; $dataPerbandinganOmzet = []; $dataPerbandinganBelanja = [];
        $totalOmzetBulanan = 0; $totalBelanjaBulanan = 0;
        $labelsGaji = []; $dataGajiSudah = []; $dataGajiBelum = []; $totalGajiKomisi = 0;

        if (Auth::user()->role === 'admin') {
            // A. Pengeluaran (Belanja Supplier)
            $totalPengeluaran = TransaksiPembelian::whereDate('tanggal', '>=', $tgl1)->whereDate('tanggal', '<=', $tgl2)->where('status', 'selesai')->sum('total');

            // B. Gaji Mekanik Belum Cair
            $gajiBelumCair = DB::table('detail_penjualan')
                                ->join('transaksi_penjualan', 'detail_penjualan.id_transaksi_penjualan', '=', 'transaksi_penjualan.id')
                                ->join('mekanik', 'detail_penjualan.id_mekanik', '=', 'mekanik.id')
                                ->where('transaksi_penjualan.status', 'selesai')
                                ->where(function($q) {
                                    $q->whereNull('detail_penjualan.id_penggajian')
                                      ->orWhere('detail_penjualan.id_penggajian', 0)
                                      ->orWhere('detail_penjualan.id_penggajian', '');
                                })
                                ->where(function($q) {
                                    $q->where('mekanik.jenis_gaji', 'like', '%persen%')
                                      ->orWhere('mekanik.jenis_gaji', 'like', '%komisi%');
                                })
                                ->sum('detail_penjualan.nominal_komisi');

            // C. Penjualan & Laba
            $penjualanAdmin = TransaksiPenjualan::whereDate('tanggal', '>=', $tgl1)->whereDate('tanggal', '<=', $tgl2)->where('status', 'selesai')->get();
            $omzetGabungan = $penjualanAdmin->sum('total');
            $diskonAdmin = $penjualanAdmin->sum('diskon');

            $detailAdmin = DetailPenjualan::whereIn('id_transaksi_penjualan', $penjualanAdmin->pluck('id'))->get();
            $omzetBarang = $detailAdmin->where('tipe', 'barang')->sum('subtotal');
            $omzetServis = $detailAdmin->where('tipe', 'servis')->sum('subtotal');

            foreach ($detailAdmin as $d) {
                if ($d->tipe == 'barang') {
                    $totalLabaBarang += ($d->harga_satuan - $d->harga_modal) * $d->qty;
                } else {
                    $totalLabaServis += $d->subtotal;
                }
            }

            // Pengurangan Komisi Mekanik yang Dibayarkan
            $komisiMekanik = $detailAdmin->sum('nominal_komisi');
            $totalLabaGabungan = ($totalLabaBarang + $totalLabaServis) - $komisiMekanik - $diskonAdmin;

            // D. Hitung Rata-Rata Per Hari berdasarkan Filter
            $selisihHari = Carbon::parse($tgl1)->diffInDays(Carbon::parse($tgl2)) + 1; // +1 agar perhitungan akurat (misal 1 hari yang sama tetap dihitung 1)

            if ($selisihHari > 0) {
                $avgBarang = $omzetBarang / $selisihHari;
                $avgServis = $omzetServis / $selisihHari;
                $avgOmzet = $omzetGabungan / $selisihHari;
                $avgLaba = $totalLabaGabungan / $selisihHari;
            }

            // E. Data Grafik (Chart)
            $grafikData = DB::table('transaksi_penjualan as t')
                            ->join('detail_penjualan as d', 't.id', '=', 'd.id_transaksi_penjualan')
                            ->select(
                                DB::raw('DATE(t.tanggal) as tgl'),
                                DB::raw('SUM(CASE WHEN d.tipe = "barang" THEN d.subtotal ELSE 0 END) as omzet_barang'),
                                DB::raw('SUM(CASE WHEN d.tipe = "servis" THEN d.subtotal ELSE 0 END) as omzet_servis'),
                                DB::raw('SUM(CASE WHEN d.tipe = "barang" THEN (d.harga_satuan - d.harga_modal) * d.qty ELSE 0 END) as laba_barang'),
                                DB::raw('SUM(CASE WHEN d.tipe = "servis" THEN d.subtotal ELSE 0 END) as laba_servis'),
                                DB::raw('SUM(d.nominal_komisi) as komisi')
                            )
                            ->whereDate('t.tanggal', '>=', $tgl1)
                            ->whereDate('t.tanggal', '<=', $tgl2)
                            ->where('t.status', 'selesai')
                            ->groupBy('tgl')->orderBy('tgl', 'asc')->get();

            // Diskon per hari (dihitung terpisah agar tidak terhitung ganda akibat join ke detail)
            $diskonPerHari = TransaksiPenjualan::select(DB::raw('DATE(tanggal) as tgl'), DB::raw('SUM(diskon) as total'))
                                ->whereDate('tanggal', '>=', $tgl1)->whereDate('tanggal', '<=', $tgl2)
                                ->where('status', 'selesai')
                                ->groupBy('tgl')->pluck('total', 'tgl');

            foreach ($grafikData as $g) {
                $labelsGrafik[] = Carbon::parse($g->tgl)->format('d M');
                $dataChartBarang[] = $g->omzet_barang;
                $dataChartServis[] = $g->omzet_servis;
                $dataChartOmzet[] = $g->omzet_barang + $g->omzet_servis;
                // Laba bersih harian = laba barang + servis - komisi - diskon (sama rumusnya dengan kartu Total Laba Gabungan)
                $dataChartLaba[] = ($g->laba_barang + $g->laba_servis) - $g->komisi - (float) ($diskonPerHari[$g->tgl] ?? 0);
            }

            // F. ZONA 4 - Donat Komposisi Laba (filter sendiri: laba_tgl1 s/d laba_tgl2)
            $labaDonut = DB::table('detail_penjualan as d')
                            ->join('transaksi_penjualan as t', 'd.id_transaksi_penjualan', '=', 't.id')
                            ->selectRaw("COALESCE(SUM(CASE WHEN d.tipe = 'barang' THEN (d.harga_satuan - d.harga_modal) * d.qty ELSE 0 END), 0) as laba_barang")
                            ->selectRaw("COALESCE(SUM(CASE WHEN d.tipe = 'servis' THEN d.subtotal ELSE 0 END), 0) as laba_servis")
                            ->where('t.status', 'selesai')
                            ->whereDate('t.tanggal', '>=', $labaTgl1)
                            ->whereDate('t.tanggal', '<=', $labaTgl2)
                            ->first();
            $labaDonutBarang = max(0, (float) ($labaDonut->laba_barang ?? 0));
            $labaDonutServis = max(0, (float) ($labaDonut->laba_servis ?? 0));

            // G. ZONA 4 - Donat Pendapatan per Mekanik (filter sendiri: mek_tgl1 s/d mek_tgl2)
            // Kolom nama mekanik dicari otomatis (nama / nama_mekanik) agar aman jika struktur tabel berbeda.
            $kolomNamaMekanik = collect(['nama', 'nama_mekanik'])->first(function ($kolom) {
                return Schema::hasColumn('mekanik', $kolom);
            });

            $mekanikQuery = DB::table('detail_penjualan as d')
                            ->join('transaksi_penjualan as t', 'd.id_transaksi_penjualan', '=', 't.id')
                            ->join('mekanik as m', 'd.id_mekanik', '=', 'm.id')
                            ->where('t.status', 'selesai')
                            ->whereNotNull('d.id_mekanik')
                            ->where('d.id_mekanik', '>', 0)
                            ->whereDate('t.tanggal', '>=', $mekTgl1)
                            ->whereDate('t.tanggal', '<=', $mekTgl2);

            if ($kolomNamaMekanik) {
                $mekanikQuery->select('m.id', DB::raw("m.`{$kolomNamaMekanik}` as nama_mekanik"), DB::raw('SUM(d.subtotal) as total'))
                             ->groupBy('m.id', "m.{$kolomNamaMekanik}");
            } else {
                $mekanikQuery->select('m.id', DB::raw("CONCAT('Mekanik #', m.id) as nama_mekanik"), DB::raw('SUM(d.subtotal) as total'))
                             ->groupBy('m.id');
            }

            $mekanikData = $mekanikQuery->orderByDesc('total')->get();

            foreach ($mekanikData as $m) {
                if ((float) $m->total > 0) {
                    $labelsMekanik[] = $m->nama_mekanik ?: ('Mekanik #' . $m->id);
                    $dataMekanik[] = (float) $m->total;
                }
            }
                        // Penjualan tanpa mekanik (mis. barang dibawa pulang pelanggan) -> irisan abu-abu "Tanpa Mekanik"
            $tanpaMekanik = (float) DB::table('detail_penjualan as d')
                            ->join('transaksi_penjualan as t', 'd.id_transaksi_penjualan', '=', 't.id')
                            ->where('t.status', 'selesai')
                            ->where(function ($q) {
                                $q->whereNull('d.id_mekanik')->orWhere('d.id_mekanik', 0);
                            })
                            ->whereDate('t.tanggal', '>=', $mekTgl1)
                            ->whereDate('t.tanggal', '<=', $mekTgl2)
                            ->sum('d.subtotal');

            if ($tanpaMekanik > 0) {
                $labelsMekanik[] = 'Tanpa Mekanik';
                $dataMekanik[] = $tanpaMekanik;
            }
            $totalMekanik = array_sum($dataMekanik);

            // H. ZONA 4 - Omzet vs Belanja Supplier PER BULAN (filter sendiri: bln1 s/d bln2)
            $awalBulan = Carbon::parse($bln1 . '-01')->startOfMonth();
            $akhirBulan = Carbon::parse($bln2 . '-01')->endOfMonth();

            $omzetPerBulan = TransaksiPenjualan::select(DB::raw("DATE_FORMAT(tanggal, '%Y-%m') as bulan"), DB::raw('SUM(total) as total'))
                                ->whereDate('tanggal', '>=', $awalBulan->format('Y-m-d'))
                                ->whereDate('tanggal', '<=', $akhirBulan->format('Y-m-d'))
                                ->where('status', 'selesai')
                                ->groupBy('bulan')->pluck('total', 'bulan');

            $belanjaPerBulan = TransaksiPembelian::select(DB::raw("DATE_FORMAT(tanggal, '%Y-%m') as bulan"), DB::raw('SUM(total) as total'))
                                ->whereDate('tanggal', '>=', $awalBulan->format('Y-m-d'))
                                ->whereDate('tanggal', '<=', $akhirBulan->format('Y-m-d'))
                                ->where('status', 'selesai')
                                ->groupBy('bulan')->pluck('total', 'bulan');

            for ($c = $awalBulan->copy(); $c->lte($akhirBulan); $c->addMonthNoOverflow()) {
                $key = $c->format('Y-m');
                $labelsPerbandingan[] = $c->translatedFormat('M Y');
                $dataPerbandinganOmzet[] = (float) ($omzetPerBulan[$key] ?? 0);
                $dataPerbandinganBelanja[] = (float) ($belanjaPerBulan[$key] ?? 0);
            }
            $totalOmzetBulanan = array_sum($dataPerbandinganOmzet);
            $totalBelanjaBulanan = array_sum($dataPerbandinganBelanja);

            
            // I. ZONA 4 - Gaji (Komisi) per Mekanik: sudah cair vs belum cair (filter sendiri: gaji_tgl1 s/d gaji_tgl2)
            $namaSelectGaji = $kolomNamaMekanik ? "m.`{$kolomNamaMekanik}`" : "CONCAT('Mekanik #', m.id)";

            $gajiQuery = DB::table('detail_penjualan as d')
                            ->join('transaksi_penjualan as t', 'd.id_transaksi_penjualan', '=', 't.id')
                            ->join('mekanik as m', 'd.id_mekanik', '=', 'm.id')
                            ->selectRaw("m.id as id_mekanik, {$namaSelectGaji} as nama_mekanik,
                                COALESCE(SUM(d.nominal_komisi), 0) as total_komisi,
                                COALESCE(SUM(CASE WHEN d.id_penggajian IS NULL OR d.id_penggajian = 0 OR d.id_penggajian = '' THEN d.nominal_komisi ELSE 0 END), 0) as belum_cair")
                            ->where('t.status', 'selesai')
                            ->whereNotNull('d.id_mekanik')
                            ->where('d.id_mekanik', '>', 0)
                            ->whereDate('t.tanggal', '>=', $gajiTgl1)
                            ->whereDate('t.tanggal', '<=', $gajiTgl2);

            if ($kolomNamaMekanik) {
                $gajiQuery->groupBy('m.id', "m.{$kolomNamaMekanik}");
            } else {
                $gajiQuery->groupBy('m.id');
            }

            foreach ($gajiQuery->orderByDesc('total_komisi')->get() as $gj) {
                $totalKomisiMek = (float) $gj->total_komisi;
                if ($totalKomisiMek > 0) {
                    $belumCairMek = min($totalKomisiMek, (float) $gj->belum_cair);
                    $labelsGaji[] = $gj->nama_mekanik ?: ('Mekanik #' . $gj->id_mekanik);
                    $dataGajiBelum[] = $belumCairMek;
                    $dataGajiSudah[] = $totalKomisiMek - $belumCairMek;
                }
            }
            $totalGajiKomisi = array_sum($dataGajiSudah) + array_sum($dataGajiBelum);
        }

        return view('dashboard.index', compact(
            'tgl1', 'tgl2', 'hariIni', 'dataMaster', 'stokMenipis', 'stokHabis',
            'omzetTotalHariIni', 'diskonHariIni', 'omzetBarangHariIni', 'omzetServisHariIni', 'tunaiHariIni', 'transferHariIni',
            'barangLarisHariIni', 'servisLarisHariIni', 'barangLaris30Hari', 'servisTeratas30Hari', 'gajiBelumCair',
            'omzetBarang', 'omzetServis', 'omzetGabungan', 'totalPengeluaran',
            'totalLabaBarang', 'totalLabaServis', 'totalLabaGabungan', 'komisiMekanik', 'diskonAdmin',
            'labelsGrafik', 'dataChartBarang', 'dataChartServis', 'dataChartOmzet', 'dataChartLaba',
            'avgBarang', 'avgServis', 'avgOmzet', 'avgLaba',
            // Zona 4
            'labaTgl1', 'labaTgl2', 'labaDonutBarang', 'labaDonutServis',
            'mekTgl1', 'mekTgl2', 'labelsMekanik', 'dataMekanik', 'totalMekanik',
            'bln1', 'bln2', 'labelsPerbandingan', 'dataPerbandinganOmzet', 'dataPerbandinganBelanja',
            'totalOmzetBulanan', 'totalBelanjaBulanan',
            'gajiTgl1', 'gajiTgl2', 'labelsGaji', 'dataGajiSudah', 'dataGajiBelum', 'totalGajiKomisi'
        ));
    }
}