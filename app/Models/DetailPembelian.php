<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPembelian extends Model
{
    protected $table = 'detail_pembelian';
    protected $guarded = ['id'];
    
    public $timestamps = true; 

    public function barangServis() {
        return $this->belongsTo(BarangServis::class, 'id_barang');
    }

    // Relasi balik ke TransaksiPembelian
    public function transaksiPembelian() {
        return $this->belongsTo(TransaksiPembelian::class, 'id_transaksi_pembelian');
    }
}