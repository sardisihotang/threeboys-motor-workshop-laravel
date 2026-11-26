<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiPenjualan extends Model
{
    protected $table = 'transaksi_penjualan';
    protected $guarded = ['id'];

    public function pelanggan() {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }
    public function mekanikGlobal() {
        return $this->belongsTo(Mekanik::class, 'id_mekanik_global');
    }
    public function userKasir() {
        return $this->belongsTo(User::class, 'id_user');
    }
    public function userPembatalan() {
        return $this->belongsTo(User::class, 'id_user_pembatalan');
    }
    public function detailPenjualan() {
        return $this->hasMany(DetailPenjualan::class, 'id_transaksi_penjualan');
    }
}