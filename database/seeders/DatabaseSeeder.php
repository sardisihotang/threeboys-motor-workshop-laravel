<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\BarangServis;
use App\Models\PengaturanBengkel;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data Pengaturan Bengkel
        PengaturanBengkel::create([
            'nama_bengkel' => 'Nama Bengkel',
            'alamat' => 'Alamat Bengkel',
            'nomor_hp' => '081234567890'
        ]);

        // 2. Data Akun Admin Default
        User::create([
            'kode_user' => 'USR-0001', // Sesuai format dokumen[cite: 1]
            'nama' => 'Sihotang',
            'username' => 'admin',
            'password' => Hash::make('admin123'), // Disimpan ter-hash[cite: 1]
            'password_default' => 'admin123',
            'role' => 'admin', // Hak akses penuh[cite: 1]
            'status' => 'aktif',
        ]);

        // 3. Data Dummy Barang
        BarangServis::create([
            'kode' => 'BRG-00000001', // Sesuai format dokumen[cite: 1]
            'tipe' => 'barang',
            'nama' => 'Oli Yamalube Sport 1L',
            'satuan' => 'botol',
            'barcode' => '8991234567890',
            'harga_modal' => 45000,
            'harga_jual' => 55000,
            'stok' => 24,
            'stok_minimum' => 5,
            'jenis_komisi_mekanik' => 'nominal',
            'nilai_komisi_mekanik' => 2000,
            'status' => 'aktif'
        ]);

        // 3. Data Dummy Servis
        BarangServis::create([
            'kode' => 'SRV-00000001', // Sesuai format dokumen[cite: 1]
            'tipe' => 'servis',
            'nama' => 'Servis Ringan / Injeksi',
            'satuan' => null, // Dikosongkan khusus servis[cite: 1]
            'barcode' => null,
            'harga_modal' => null, // Dikosongkan khusus servis[cite: 1]
            'harga_jual' => 45000,
            'stok' => null, // Dikosongkan khusus servis[cite: 1]
            'stok_minimum' => null,
            'jenis_komisi_mekanik' => 'persen',
            'nilai_komisi_mekanik' => 40, // Mekanik dapat 40% dari biaya servis
            'status' => 'aktif'
        ]);
    }
}