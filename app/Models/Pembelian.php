<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pembelian extends Model
{
    // Ubah nama tabel agar sesuai dengan nama di database
    protected $table = 'transaksi_pembelian';
    protected $guarded = ['id'];

    public function supplier() {
        return $this->belongsTo(Supplier::class, 'id_supplier');
    }

    public function detail() {
        return $this->hasMany(DetailPembelian::class, 'id_transaksi_pembelian');
    }
}