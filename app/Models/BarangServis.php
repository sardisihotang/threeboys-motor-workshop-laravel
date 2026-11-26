<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BarangServis extends Model
{
    use SoftDeletes;
    protected $table = 'barang_servis';
    protected $guarded = ['id'];

    public function detailPenjualan() {
        return $this->hasMany(DetailPenjualan::class, 'id_barang_servis');
    }
    public function detailPembelian() {
        return $this->hasMany(DetailPembelian::class, 'id_barang');
    }
}