<?php

namespace App\Http\Controllers;

use App\Models\PengaturanBengkel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File; 

class PengaturanBengkelController extends Controller
{
    public function index()
    {
        $pengaturan = PengaturanBengkel::first() ?? PengaturanBengkel::create([
            'nama_bengkel' => 'Nama Bengkel',
            'alamat' => 'Alamat Bengkel',
            'nomor_hp' => '081234567890'
        ]);

        return view('pengaturan.bengkel', compact('pengaturan'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama_bengkel' => 'required|string|max:100',
            'alamat' => 'required|string',
            'nomor_hp' => 'required|numeric',
            'logo' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'favicon' => 'nullable|image|mimes:png,ico|max:1024',
        ]);

        $pengaturan = PengaturanBengkel::first();
        
        $data = [
            'nama_bengkel' => $request->nama_bengkel,
            'alamat' => $request->alamat,
            'nomor_hp' => $request->nomor_hp,
        ];

        $destinationPath = public_path('uploads/pengaturan');

        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true);
        }

        if ($request->hasFile('logo')) {
            if ($pengaturan->logo && File::exists(public_path($pengaturan->logo))) {
                File::delete(public_path($pengaturan->logo));
            }
            $file = $request->file('logo');
            $fileName = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationPath, $fileName);
            $data['logo'] = 'uploads/pengaturan/' . $fileName; 
        }

        if ($request->hasFile('favicon')) {
            if ($pengaturan->favicon && File::exists(public_path($pengaturan->favicon))) {
                File::delete(public_path($pengaturan->favicon));
            }
            $file = $request->file('favicon');
            $fileName = 'favicon_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationPath, $fileName);
            $data['favicon'] = 'uploads/pengaturan/' . $fileName; 
        }

        $pengaturan->update($data);
        return back()->with('success', 'Profil Bengkel berhasil diperbarui!');
    }

    // ---> FUNGSI BARU UNTUK MENGHAPUS GAMBAR <---
    public function hapusGambar($tipe)
    {
        $pengaturan = PengaturanBengkel::first();
        if (!$pengaturan) return back()->with('error', 'Data tidak ditemukan.');

        if ($tipe === 'logo' && $pengaturan->logo) {
            if (File::exists(public_path($pengaturan->logo))) {
                File::delete(public_path($pengaturan->logo)); // Hapus file fisik
            }
            $pengaturan->update(['logo' => null]); // Kosongkan database
            return back()->with('success', 'Logo berhasil dihapus dan kembali ke inisial default!');
        }

        if ($tipe === 'favicon' && $pengaturan->favicon) {
            if (File::exists(public_path($pengaturan->favicon))) {
                File::delete(public_path($pengaturan->favicon));
            }
            $pengaturan->update(['favicon' => null]);
            return back()->with('success', 'Favicon berhasil dihapus dan kembali ke inisial default!');
        }

        return back();
    }
}