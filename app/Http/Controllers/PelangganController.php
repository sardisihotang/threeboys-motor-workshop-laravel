<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Helpers\GenerateKode;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    /**
     * Samakan format nomor HP: 0812..., 62812..., +62812... dianggap nomor yang sama.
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
        $pelanggan = Pelanggan::orderBy('id', 'desc')->get();
        return view('pelanggan.index', compact('pelanggan'));
    }

    public function create()
    {
        return view('pelanggan.create');
    }

    public function store(Request $request)
    {
        // Normalisasi nomor HP sebelum dicek
        $request->merge(['nomor_hp' => $this->normalisasiHp($request->nomor_hp)]);

        // Cek: apakah nomor ini milik pelanggan yang sudah dihapus (soft delete)?
        $terhapus = Pelanggan::onlyTrashed()->where('nomor_hp', $request->nomor_hp)->first();
        if ($terhapus) {
            return redirect()->back()->withInput()->with('pelanggan_terhapus', [
                'id'      => $terhapus->id,
                'nama'    => $terhapus->nama,
                'kode'    => $terhapus->kode_pelanggan,
                'tanggal' => $terhapus->deleted_at->format('d M Y'),
            ]);
        }

        $request->validate([
            'nama' => 'required|string|max:100',
            'nomor_hp' => 'required|numeric|digits_between:10,15|unique:pelanggan,nomor_hp',
            'alamat' => 'nullable|string', // Alamat opsional
        ], [
            'nomor_hp.unique' => 'Nomor HP ini sudah terdaftar pada pelanggan lain.',
            'nomor_hp.numeric' => 'Nomor HP hanya boleh berisi angka.',
        ]);

        Pelanggan::create([
            'kode_pelanggan' => GenerateKode::pelanggan(),
            'nama' => ucwords(strtolower($request->nama)),
            'nomor_hp' => $request->nomor_hp,
            'alamat' => $request->alamat ?? '' // Alamat opsional
        ]);

        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        // Normalisasi nomor HP sebelum dicek
        $request->merge(['nomor_hp' => $this->normalisasiHp($request->nomor_hp)]);

        // Jika nomor baru ternyata milik pelanggan yang sudah dihapus, beri pesan yang jelas
        $terhapus = Pelanggan::onlyTrashed()
            ->where('nomor_hp', $request->nomor_hp)
            ->where('id', '!=', $pelanggan->id)
            ->first();
        if ($terhapus) {
            return redirect()->back()->withInput()->withErrors([
                'nomor_hp' => 'Nomor HP ini milik pelanggan yang sudah dihapus (' . $terhapus->nama . '). Pulihkan lewat menu Tambah Data, atau gunakan nomor lain.'
            ]);
        }

        $request->validate([
            'nama' => 'required|string|max:100',
            'nomor_hp' => 'required|numeric|digits_between:10,15|unique:pelanggan,nomor_hp,' . $pelanggan->id,
            'alamat' => 'nullable|string',
        ]);

        $pelanggan->update([
            'nama' => ucwords(strtolower($request->nama)),
            'nomor_hp' => $request->nomor_hp,
            'alamat' => $request->alamat ?? ''
        ]);

        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->delete();
        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil dihapus!');
    }

    /**
     * Pulihkan pelanggan yang sudah dihapus (soft delete).
     */
    public function restore($id)
    {
        $pelanggan = Pelanggan::onlyTrashed()->findOrFail($id);
        $pelanggan->restore();

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil dipulihkan!');
    }
}