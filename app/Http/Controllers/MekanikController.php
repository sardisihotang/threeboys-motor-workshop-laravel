<?php

namespace App\Http\Controllers;

use App\Models\Mekanik;
use App\Helpers\GenerateKode;
use Illuminate\Http\Request;

class MekanikController extends Controller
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
        $mekanik = Mekanik::orderBy('id', 'desc')->get();
        return view('mekanik.index', compact('mekanik'));
    }

    public function create()
    {
        return view('mekanik.create');
    }

    public function store(Request $request)
    {
        // Bersihkan titik agar terbaca sebagai angka murni oleh validator & database
        if ($request->filled('nominal_gaji_bulanan')) {
            $request->merge([
                'nominal_gaji_bulanan' => str_replace('.', '', $request->nominal_gaji_bulanan)
            ]);
        }

        // Normalisasi nomor HP sebelum dicek
        $request->merge(['nomor_hp' => $this->normalisasiHp($request->nomor_hp)]);

        // Cek: apakah nomor ini milik mekanik yang sudah dihapus (soft delete)?
        $terhapus = Mekanik::onlyTrashed()->where('nomor_hp', $request->nomor_hp)->first();
        if ($terhapus) {
            return redirect()->back()->withInput()->with('mekanik_terhapus', [
                'id'      => $terhapus->id,
                'nama'    => $terhapus->nama,
                'kode'    => $terhapus->kode_mekanik,
                'tanggal' => $terhapus->deleted_at->format('d M Y'),
            ]);
        }

        $request->validate([
            'nama' => 'required|string|max:100',
            'nomor_hp' => 'required|numeric|digits_between:10,15|unique:mekanik,nomor_hp',
            'alamat' => 'nullable|string',
            'jenis_gaji' => 'required|in:bulanan,persenan',
            'nominal_gaji_bulanan' => 'nullable|required_if:jenis_gaji,bulanan|numeric|min:0',
        ], [
            'nomor_hp.unique' => 'Nomor HP sudah digunakan oleh mekanik lain.',
            'nominal_gaji_bulanan.required_if' => 'Nominal gaji wajib diisi jika jenis gaji bulanan.'
        ]);

        Mekanik::create([
            'kode_mekanik' => GenerateKode::mekanik(),
            'nama' => ucwords(strtolower($request->nama)),
            'nomor_hp' => $request->nomor_hp,
            'alamat' => $request->alamat,
            'jenis_gaji' => $request->jenis_gaji,
            'nominal_gaji_bulanan' => $request->jenis_gaji == 'bulanan' ? $request->nominal_gaji_bulanan : null,
            'status' => 'bekerja',
        ]);

        return redirect()->route('mekanik.index')->with('success', 'Data mekanik berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $mekanik = Mekanik::findOrFail($id);
        return view('mekanik.edit', compact('mekanik'));
    }

    public function update(Request $request, $id)
    {
        $mekanik = Mekanik::findOrFail($id);

        // Bersihkan titik sebelum validasi
        if ($request->filled('nominal_gaji_bulanan')) {
            $request->merge([
                'nominal_gaji_bulanan' => str_replace('.', '', $request->nominal_gaji_bulanan)
            ]);
        }

        // Normalisasi nomor HP sebelum dicek
        $request->merge(['nomor_hp' => $this->normalisasiHp($request->nomor_hp)]);

        // Jika nomor baru ternyata milik mekanik yang sudah dihapus, beri pesan yang jelas
        $terhapus = Mekanik::onlyTrashed()
            ->where('nomor_hp', $request->nomor_hp)
            ->where('id', '!=', $mekanik->id)
            ->first();
        if ($terhapus) {
            return redirect()->back()->withInput()->withErrors([
                'nomor_hp' => 'Nomor HP ini milik mekanik yang sudah dihapus (' . $terhapus->nama . '). Pulihkan lewat menu Tambah Data, atau gunakan nomor lain.'
            ]);
        }

        $request->validate([
            'nama' => 'required|string|max:100',
            'nomor_hp' => 'required|numeric|digits_between:10,15|unique:mekanik,nomor_hp,' . $mekanik->id,
            'alamat' => 'nullable|string',
            'jenis_gaji' => 'required|in:bulanan,persenan',
            'nominal_gaji_bulanan' => 'nullable|required_if:jenis_gaji,bulanan|numeric|min:0',
        ]);

        $mekanik->update([
            'nama' => ucwords(strtolower($request->nama)),
            'nomor_hp' => $request->nomor_hp,
            'alamat' => $request->alamat,
            'jenis_gaji' => $request->jenis_gaji,
            'nominal_gaji_bulanan' => $request->jenis_gaji == 'bulanan' ? $request->nominal_gaji_bulanan : null,
        ]);

        return redirect()->route('mekanik.index')->with('success', 'Data mekanik berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $mekanik = Mekanik::findOrFail($id);
        $mekanik->delete();
        return redirect()->route('mekanik.index')->with('success', 'Data mekanik berhasil dihapus!');
    }

        /**
     * Pulihkan mekanik yang sudah dihapus (soft delete).
     */
    public function restore($id)
    {
        $mekanik = Mekanik::onlyTrashed()->findOrFail($id);
        $mekanik->restore();
        $mekanik->update(['status' => 'bekerja']);

        return redirect()->route('mekanik.index')
            ->with('success', 'Data mekanik berhasil dipulihkan!');
    }

        /**
     * Ubah status bekerja/libur langsung dari halaman index.
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:bekerja,libur',
        ]);

        $mekanik = Mekanik::findOrFail($id);
        $mekanik->update(['status' => $request->status]);

        return response()->json(['success' => true, 'status' => $mekanik->status]);
    }
}