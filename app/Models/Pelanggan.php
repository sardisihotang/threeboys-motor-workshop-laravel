<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pelanggan extends Model
{
    use SoftDeletes; // Mengaktifkan fitur hapus sementara[cite: 1]
    
    protected $table = 'pelanggan';
    protected $guarded = ['id'];

    public function transaksiPenjualan() {
        return $this->hasMany(TransaksiPenjualan::class, 'id_pelanggan');
    }
}