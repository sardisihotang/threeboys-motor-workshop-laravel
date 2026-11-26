<?php

namespace App\Http\Controllers;

use App\Models\BarangServis;
use App\Helpers\GenerateKode;
use Illuminate\Http\Request;
use Picqer\Barcode\BarcodeGeneratorPNG;
use App\Exports\BarangServisExport;
use App\Imports\BarangServisImport;
use Maatwebsite\Excel\Facades\Excel;

class BarangServisController extends Controller
{
    public function index()
    {
        $items = BarangServis::orderBy('id', 'desc')->get();
        return view('barang-servis.index', compact('items'));
    }

    public function create()
    {
        return view('barang-servis.create');
    }

    public function store(Request $request)
    {
        $bersihkanRupiah = ['harga_modal', 'harga_jual', 'nilai_komisi_mekanik'];
        foreach ($bersihkanRupiah as $field) {
            if ($request->filled($field)) {
                $request->merge([$field => str_replace('.', '', $request->$field)]);
            }
        }

        $request->validate([
            'tipe' => 'required|in:barang,servis',
            'nama' => 'required|string|max:150',
            'harga_jual' => 'required|numeric|min:0',
            'jenis_komisi_mekanik' => 'nullable|in:persen,nominal',
            'nilai_komisi_mekanik' => 'nullable|numeric|min:0',
            
            'satuan' => 'nullable|required_if:tipe,barang|string|max:50',
            'harga_modal' => 'nullable|required_if:tipe,barang|numeric|min:0',
            'stok' => 'nullable|required_if:tipe,barang|numeric|min:0',
            'stok_minimum' => 'nullable|required_if:tipe,barang|numeric|min:0',
        ]);

        $kodeBaru = $request->tipe == 'barang' ? GenerateKode::barang() : GenerateKode::servis();
        $barcodeAkhir = null;

        if ($request->tipe == 'barang') {
            // Buang karakter kontrol yang kadang ikut terkirim scanner (Enter/Tab)
            $request->merge(['barcode' => preg_replace('/[\x00-\x1F\x7F]/', '', (string) $request->barcode) ?: null]);

            if ($request->filled('barcode')) {
                $request->validate([
                    'barcode' => ['nullable', 'string', 'max:50', 'unique:barang_servis,barcode']
                ], [
                    'barcode.unique' => 'Barcode ini sudah dipakai oleh barang lain!',
                    'barcode.max' => 'Barcode terlalu panjang (maksimal 50 karakter).',
                ]);
                $barcodeAkhir = $request->barcode;
            } else {
                // Barcode dikosongkan: buat otomatis
                do {
                    $barcodeAkhir = 'TB-' . mt_rand(100000, 999999);
                } while (BarangServis::withTrashed()->where('barcode', $barcodeAkhir)->exists());
            }
        }

        BarangServis::create([
            'kode' => $kodeBaru,
            'tipe' => $request->tipe,
            'nama' => ucwords(strtolower($request->nama)),
            'satuan' => $request->tipe == 'barang' ? $request->satuan : null,
            'barcode' => $barcodeAkhir,
            'harga_modal' => $request->tipe == 'barang' ? $request->harga_modal : 0,
            'harga_jual' => $request->harga_jual,
            'stok' => $request->tipe == 'barang' ? $request->stok : null,
            'stok_minimum' => $request->tipe == 'barang' ? $request->stok_minimum : null,
            // SOLUSI ERROR NULL: Jika kosong, otomatis jadikan Nominal 0
            'jenis_komisi_mekanik' => $request->jenis_komisi_mekanik ?: 'nominal',
            'nilai_komisi_mekanik' => $request->nilai_komisi_mekanik ?: 0,
            'status' => 'aktif'
        ]);

        return redirect()->route('barang-servis.index')->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $item = BarangServis::findOrFail($id);
        return view('barang-servis.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = BarangServis::findOrFail($id);

        $bersihkanRupiah = ['harga_modal', 'harga_jual', 'nilai_komisi_mekanik'];
        foreach ($bersihkanRupiah as $field) {
            if ($request->filled($field)) {
                $request->merge([$field => str_replace('.', '', $request->$field)]);
            }
        }

        $request->validate([
            'tipe' => 'required|in:barang,servis',
            'nama' => 'required|string|max:150',
            'harga_jual' => 'required|numeric|min:0',
            'jenis_komisi_mekanik' => 'nullable|in:persen,nominal',
            'nilai_komisi_mekanik' => 'nullable|numeric|min:0',
            'status' => 'required|in:aktif,nonaktif',
            
            'satuan' => 'nullable|required_if:tipe,barang|string|max:50',
            'harga_modal' => 'nullable|required_if:tipe,barang|numeric|min:0',
            'stok' => 'nullable|required_if:tipe,barang|numeric|min:0',
            'stok_minimum' => 'nullable|required_if:tipe,barang|numeric|min:0',
        ]);

        $barcodeAkhir = $item->barcode; 

        if ($request->tipe == 'barang') {
            // Buang karakter kontrol yang kadang ikut terkirim scanner (Enter/Tab)
            $request->merge(['barcode' => preg_replace('/[\x00-\x1F\x7F]/', '', (string) $request->barcode) ?: null]);

            if ($request->filled('barcode')) {
                $request->validate([
                    'barcode' => ['nullable', 'string', 'max:50', 'unique:barang_servis,barcode,' . $item->id]
                ], [
                    'barcode.unique' => 'Barcode ini sudah dipakai oleh barang lain!',
                    'barcode.max' => 'Barcode terlalu panjang (maksimal 50 karakter).',
                ]);
                $barcodeAkhir = $request->barcode;
            } else {
                // Barcode dikosongkan: buat otomatis
                do {
                    $barcodeAkhir = 'TB-' . mt_rand(100000, 999999);
                } while (BarangServis::withTrashed()->where('barcode', $barcodeAkhir)->exists());
            }
        } else {
            $barcodeAkhir = null;
        }

        $item->update([
            'tipe' => $request->tipe,
            'nama' => ucwords(strtolower($request->nama)),
            'satuan' => $request->tipe == 'barang' ? $request->satuan : null,
            'barcode' => $barcodeAkhir,
            'harga_modal' => $request->tipe == 'barang' ? $request->harga_modal : 0,
            'harga_jual' => $request->harga_jual,
            'stok' => $request->tipe == 'barang' ? $request->stok : null,
            'stok_minimum' => $request->tipe == 'barang' ? $request->stok_minimum : null,
            // SOLUSI ERROR NULL: Jika kosong, otomatis jadikan Nominal 0
            'jenis_komisi_mekanik' => $request->jenis_komisi_mekanik ?: 'nominal',
            'nilai_komisi_mekanik' => $request->nilai_komisi_mekanik ?: 0,
            'status' => $request->status
        ]);

        return redirect()->route('barang-servis.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $item = BarangServis::findOrFail($id);
        $item->barcode = null; // lepaskan barcode agar bisa dipakai barang lain
        $item->save();
        $item->delete();
        return redirect()->route('barang-servis.index')->with('success', 'Data berhasil dihapus!');
    }

    public function exportPdf(Request $request)
    {
        $tipe = $request->query('tipe'); 
        
        $query = BarangServis::orderBy('nama', 'asc');
        if ($tipe === 'Barang' || $tipe === 'Servis') {
            $query->where('tipe', strtolower($tipe));
        }
        $items = $query->get();

        return view('barang-servis.pdf', compact('items', 'tipe'));
    }

    public function printBarcode($id)
    {
        $item = BarangServis::findOrFail($id);

        if (!$item->barcode) {
            return back()->with('error', 'Barang ini tidak memiliki barcode untuk dicetak.');
        }

        // Batas aman label 40 mm
        if (mb_strlen($item->barcode) > 18) {
            return back()->with('error', 'Barcode terlalu panjang (' . mb_strlen($item->barcode) . ' karakter) untuk dicetak di label 40 mm. Gunakan barcode asli di kemasan barang.');
        }

        try {
            $generator = new BarcodeGeneratorPNG();
            $barcodeGambar = base64_encode($generator->getBarcode($item->barcode, $generator::TYPE_CODE_128, 2, 60));
        } catch (\Exception $e) {
            return back()->with('error', 'Barcode ini mengandung karakter yang tidak bisa dicetak sebagai barcode batang.');
        }

        return view('barang-servis.print-barcode', compact('item', 'barcodeGambar'));
    }

    public function exportExcel(Request $request)
    {
        $mode = $request->query('mode', 'lengkap');
        
        if ($mode == 'template') {
            $namaFile = 'Template_Data_Cabang_Nol.xlsx';
        } elseif ($mode == 'kosong') {
            $namaFile = 'Template_Barang_Kosong.xlsx';
        } else {
            $namaFile = 'Export_Barang_Lengkap.xlsx';
        }
        
        return Excel::download(new BarangServisExport($mode), $namaFile);
    }

    public function importExcel(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls,csv|max:5120'
        ]);

        try {
            $import = new BarangServisImport();
            Excel::import($import, $request->file('file_excel'));

            $pesanHTML = "<b>Berhasil:</b> {$import->berhasil} data.<br>";
            $pesanHTML .= "<b>Dilewati/Gagal:</b> {$import->gagal} data.<br><br>";
            
            if ($import->gagal > 0) {
                $pesanHTML .= "<div style='text-align:left; max-height:150px; overflow-y:auto; font-size:13px; background:#f8d7da; padding:10px; border-radius:5px;'>";
                $pesanHTML .= implode("<br>", $import->pesan_gagal);
                $pesanHTML .= "</div>";
            }

            return back()->with('import_info', $pesanHTML);

        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan sistem saat membaca Excel: ' . $e->getMessage());
        }
    }
}