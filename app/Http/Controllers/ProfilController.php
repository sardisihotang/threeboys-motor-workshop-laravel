<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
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
        $user = Auth::user();
        return view('pengaturan.profil', compact('user'));
    }

    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $request->merge(['nomor_hp' => $this->normalisasiHp($request->nomor_hp)]);

        // Username / nomor HP milik akun yang sudah dihapus
        if (User::onlyTrashed()->where('username', $request->username)->exists()) {
            return back()->withInput()->withErrors(['username' => 'Username ini pernah dipakai akun yang sudah dihapus. Gunakan username lain.']);
        }
        if (User::onlyTrashed()->where('nomor_hp', $request->nomor_hp)->exists()) {
            return back()->withInput()->withErrors(['nomor_hp' => 'Nomor HP ini pernah dipakai akun yang sudah dihapus. Gunakan nomor lain, atau minta Admin memulihkannya.']);
        }

        $request->validate([
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'nomor_hp' => 'required|numeric|digits_between:10,15|unique:users,nomor_hp,' . $user->id,
            'alamat' => 'nullable|string',
            'password_lama' => 'nullable|string',
            'password_baru' => 'nullable|string|min:6|confirmed',
            'foto_profil' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ], [
            'username.unique' => 'Username ini sudah digunakan.',
            'nomor_hp.unique' => 'Nomor HP ini sudah terdaftar pada pengguna lain.',
            'nomor_hp.numeric' => 'Nomor HP hanya boleh berisi angka.',
            'password_baru.min' => 'Password baru minimal 6 karakter.',
            'password_baru.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $data = [
            'username' => $request->username,
            'nomor_hp' => $request->nomor_hp,
            'alamat' => $request->alamat,
        ];

        // Ganti password: password lama dan baru harus diisi keduanya
        if ($request->filled('password_lama') || $request->filled('password_baru')) {
            if (!$request->filled('password_lama') || !$request->filled('password_baru')) {
                return back()->withInput()->with('error', 'Untuk mengganti password, isi Password Lama dan Password Baru.');
            }
            if (!Hash::check($request->password_lama, $user->password)) {
                return back()->withInput()->with('error', 'Password lama tidak sesuai!');
            }
            $data['password'] = Hash::make($request->password_baru);
        }

        // Ganti foto
        if ($request->hasFile('foto_profil')) {
            if ($user->foto_profil) { Storage::disk('public')->delete($user->foto_profil); }
            $data['foto_profil'] = $request->file('foto_profil')->store('profiles', 'public');
        }

        $user->update($data);

        return back()->with('success', 'Profil Anda berhasil diperbarui!');
    }
}