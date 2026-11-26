<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPenjualan extends Model
{
    protected $table = 'detail_penjualan';
    protected $guarded = ['id'];

    public function transaksiPenjualan() {
        return $this->belongsTo(TransaksiPenjualan::class, 'id_transaksi_penjualan');
    }
    public function barangServis() {
        return $this->belongsTo(BarangServis::class, 'id_barang_servis');
    }
    public function mekanik() {
        return $this->belongsTo(Mekanik::class, 'id_mekanik');
    }
    public function penggajianMekanik() {
        return $this->belongsTo(PenggajianMekanik::class, 'id_penggajian');
    }
}