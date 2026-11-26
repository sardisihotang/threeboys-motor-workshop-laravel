<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use SoftDeletes;
    protected $table = 'suppliers'; // Sesuai nama tabel database
    protected $guarded = ['id'];

    public function transaksiPembelian() {
        return $this->hasMany(TransaksiPembelian::class, 'id_supplier');
    }
}

// app/Models/Pelanggan.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pelanggan extends Model
{
    use SoftDeletes;
    protected $table = 'pelanggan';
    protected $guarded = ['id'];

    public function transaksiPenjualan() {
        return $this->hasMany(TransaksiPenjualan::class, 'id_pelanggan');
    }
}