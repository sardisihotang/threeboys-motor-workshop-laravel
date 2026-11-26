<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Helpers\GenerateKode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class PenggunaController extends Controller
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
        $pengguna = User::orderBy('id', 'desc')->get();
        return view('pengguna.index', compact('pengguna'));
    }

    public function create()
    {
        return view('pengguna.create');
    }

    public function store(Request $request)
    {
        // Normalisasi nomor HP sebelum dicek
        $request->merge(['nomor_hp' => $this->normalisasiHp($request->nomor_hp)]);

        // Cek: apakah nomor HP atau username ini milik akun yang sudah dihapus (soft delete)?
        $terhapus = User::onlyTrashed()->where('nomor_hp', $request->nomor_hp)->first();
        $cocok = 'Nomor HP';
        if (!$terhapus && $request->filled('username')) {
            $terhapus = User::onlyTrashed()->where('username', $request->username)->first();
            $cocok = 'Username';
        }
        if ($terhapus) {
            return redirect()->back()->withInput()->with('pengguna_terhapus', [
                'id'       => $terhapus->id,
                'nama'     => $terhapus->nama,
                'kode'     => $terhapus->kode_user,
                'cocok'    => $cocok,
                'tanggal'  => $terhapus->deleted_at->format('d M Y'),
            ]);
        }

        $request->validate([
            'nama' => 'required|string|max:50',
            'username' => 'required|string|max:255|unique:users,username',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,kasir',
            'nomor_hp' => 'required|numeric|digits_between:10,15|unique:users,nomor_hp',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'username.unique' => 'Username ini sudah digunakan.',
            'nomor_hp.unique' => 'Nomor HP ini sudah terdaftar pada pengguna lain.',
            'nomor_hp.numeric' => 'Nomor HP hanya boleh berisi angka.',
            'foto_profil.image' => 'File harus berupa gambar.',
            'foto_profil.max' => 'Ukuran foto maksimal 2MB.',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto_profil')) {
            $fotoPath = $request->file('foto_profil')->store('profiles', 'public');
        }

        User::create([
            'kode_user' => GenerateKode::pengguna(),
            'nama' => ucwords(strtolower($request->nama)),
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'password_default' => $request->password,
            'role' => $request->role,
            'nomor_hp' => $request->nomor_hp,
            'alamat' => $request->alamat,
            'foto_profil' => $fotoPath,
            'status' => 'aktif',
        ]);

        return redirect()->route('pengguna.index')->with('success', 'Data pengguna berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $pengguna = User::findOrFail($id);
        return view('pengguna.edit', compact('pengguna'));
    }

    public function update(Request $request, $id)
    {
        $pengguna = User::findOrFail($id);

        // Normalisasi nomor HP sebelum dicek
        $request->merge(['nomor_hp' => $this->normalisasiHp($request->nomor_hp)]);

        // Jika nomor HP baru ternyata milik akun yang sudah dihapus, beri pesan yang jelas
        $hpTerhapus = User::onlyTrashed()
            ->where('nomor_hp', $request->nomor_hp)
            ->where('id', '!=', $pengguna->id)
            ->first();
        if ($hpTerhapus) {
            return redirect()->back()->withInput()->withErrors([
                'nomor_hp' => 'Nomor HP ini milik akun yang sudah dihapus (' . $hpTerhapus->nama . '). Pulihkan lewat menu Tambah Pengguna, atau gunakan nomor lain.'
            ]);
        }

        $request->validate([
            'nama' => 'required|string|max:50',
            'role' => 'required|in:admin,kasir',
            'nomor_hp' => 'required|numeric|digits_between:10,15|unique:users,nomor_hp,' . $pengguna->id,
            'alamat' => 'nullable|string',
        ]);

        // PROTEKSI EDIT DIRI SENDIRI: role dipaksa tetap Admin
        $roleSimpan = $request->role;
        if (Auth::id() == $pengguna->id) {
            $roleSimpan = 'admin';
        }

        $pengguna->update([
            'nama' => ucwords(strtolower($request->nama)),
            'role' => $roleSimpan,
            'nomor_hp' => $request->nomor_hp,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('pengguna.index')->with('success', 'Data pengguna berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pengguna = User::findOrFail($id);

        if (Auth::id() == $pengguna->id) {
            return redirect()->route('pengguna.index')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri!');
        }

        $pengguna->delete();
        return redirect()->route('pengguna.index')->with('success', 'Data pengguna berhasil dihapus!');
    }

    public function reset($id)
    {
        $pengguna = User::findOrFail($id);

        if (Auth::id() == $pengguna->id) {
            return redirect()->route('pengguna.index')->with('error', 'Anda tidak dapat mereset akun Anda sendiri!');
        }

        $usernameBaru = 'usernamebaru_' . $pengguna->kode_user;
        $passwordBaru = 'passwordbaru123';

        $pengguna->update([
            'username' => $usernameBaru,
            'password' => Hash::make($passwordBaru),
            'password_default' => $passwordBaru,
            'role' => 'kasir'
        ]);

        return redirect()->route('pengguna.index')->with('success', "Akun berhasil direset! Username menjadi: $usernameBaru");
    }

    /**
     * Pulihkan akun yang sudah dihapus (soft delete).
     * Demi keamanan: password direset, role dikembalikan ke Kasir, status Aktif.
     */
    public function restore($id)
    {
        $pengguna = User::onlyTrashed()->findOrFail($id);
        $pengguna->restore();

        $passwordBaru = 'passwordbaru123';
        $pengguna->update([
            'password' => Hash::make($passwordBaru),
            'password_default' => $passwordBaru,
            'role' => 'kasir',
            'status' => 'aktif',
        ]);

        return redirect()->route('pengguna.index')
            ->with('success', 'Akun berhasil dipulihkan! Username: ' . $pengguna->username . ', Password: ' . $passwordBaru . ', Role: Kasir.');
    }

    /**
     * Ubah status aktif/nonaktif langsung dari halaman index.
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $pengguna = User::findOrFail($id);

        if (Auth::id() == $pengguna->id) {
            return response()->json(['success' => false, 'message' => 'Anda tidak dapat mengubah status akun sendiri.'], 403);
        }

        $pengguna->update(['status' => $request->status]);

        return response()->json(['success' => true, 'status' => $pengguna->status]);
    }
}