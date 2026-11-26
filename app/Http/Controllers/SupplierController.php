<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Helpers\GenerateKode;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    /**
     * Samakan format nomor: 0812..., 62812..., +62812... dianggap nomor yang sama.
     */
    private function normalisasiHp($hp)
    {
        $hp = preg_replace('/[^0-9]/', '', (string) $hp);
        if (str_starts_with($hp, '62')) {
            $hp = '0' . substr($hp, 2);
        }
        return $hp;
    }

    public function index()
    {
        $supplier = Supplier::orderBy('id', 'desc')->get();
        return view('supplier.index', compact('supplier'));
    }

    public function create()
    {
        return view('supplier.create');
    }

    public function store(Request $request)
    {
        // Normalisasi nomor sebelum dicek
        $request->merge(['nomor_hp' => $this->normalisasiHp($request->nomor_hp)]);

        // Cek: apakah nomor ini milik supplier yang sudah dihapus (soft delete)?
        $terhapus = Supplier::onlyTrashed()->where('nomor_hp', $request->nomor_hp)->first();
        if ($terhapus) {
            return redirect()->back()->withInput()->with('supplier_terhapus', [
                'id'      => $terhapus->id,
                'nama'    => $terhapus->nama,
                'kode'    => $terhapus->kode_supplier,
                'tanggal' => $terhapus->deleted_at->format('d M Y'),
            ]);
        }

        $request->validate([
            'nama' => 'required|string|max:100',
            'nomor_hp' => 'required|numeric|digits_between:10,15|unique:suppliers,nomor_hp',
            'alamat' => 'required|string',
        ], [
            'nomor_hp.unique' => 'Nomor telepon ini sudah terdaftar pada supplier lain.',
            'nomor_hp.numeric' => 'Nomor telepon hanya boleh berisi angka.',
            'alamat.required' => 'Alamat wajib diisi.'
        ]);

        Supplier::create([
            'kode_supplier' => GenerateKode::supplier(), // Generate otomatis: SUP-00000001
            'nama' => ucwords(strtolower($request->nama)),
            'nomor_hp' => $request->nomor_hp,
            'alamat' => $request->alamat,
            'status' => 'aktif'
        ]);

        return redirect()->route('supplier.index')->with('success', 'Data supplier berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $supplier = Supplier::findOrFail($id);
        return view('supplier.edit', compact('supplier'));
    }

    public function update(Request $request, $id)
    {
        $supplier = Supplier::findOrFail($id);

        // Normalisasi nomor sebelum dicek
        $request->merge(['nomor_hp' => $this->normalisasiHp($request->nomor_hp)]);

        // Jika nomor baru ternyata milik supplier yang sudah dihapus, beri pesan yang jelas
        $terhapus = Supplier::onlyTrashed()
            ->where('nomor_hp', $request->nomor_hp)
            ->where('id', '!=', $supplier->id)
            ->first();
        if ($terhapus) {
            return redirect()->back()->withInput()->withErrors([
                'nomor_hp' => 'Nomor ini milik supplier yang sudah dihapus (' . $terhapus->nama . '). Pulihkan lewat menu Tambah Data, atau gunakan nomor lain.'
            ]);
        }

        $request->validate([
            'nama' => 'required|string|max:100',
            'nomor_hp' => 'required|numeric|digits_between:10,15|unique:suppliers,nomor_hp,' . $supplier->id,
            'alamat' => 'required|string',
        ]);

        $supplier->update([
            'nama' => ucwords(strtolower($request->nama)),
            'nomor_hp' => $request->nomor_hp,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('supplier.index')->with('success', 'Data supplier berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $supplier = Supplier::findOrFail($id);
        $supplier->delete();
        return redirect()->route('supplier.index')->with('success', 'Data supplier berhasil dihapus!');
    }

    /**
     * Pulihkan supplier yang sudah dihapus (soft delete).
     */
    public function restore($id)
    {
        $supplier = Supplier::onlyTrashed()->findOrFail($id);
        $supplier->restore();

        return redirect()->route('supplier.index')
            ->with('success', 'Data supplier berhasil dipulihkan!');
    }
}