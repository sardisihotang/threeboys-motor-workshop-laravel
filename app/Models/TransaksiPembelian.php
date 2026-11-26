<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiPembelian extends Model
{
    protected $table = 'transaksi_pembelian';
    protected $guarded = ['id'];

    public function supplier() {
        return $this->belongsTo(Supplier::class, 'id_supplier');
    }
    
    public function user() {
        return $this->belongsTo(User::class, 'id_user');
    }
    
    public function detailPembelian() {
        return $this->hasMany(DetailPembelian::class, 'id_transaksi_pembelian');
    }
}