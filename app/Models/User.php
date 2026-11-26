<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use SoftDeletes;
    protected $guarded = ['id'];

    public function transaksiPenjualan() {
        return $this->hasMany(TransaksiPenjualan::class, 'id_user');
    }
    public function transaksiPembatalan() {
        return $this->hasMany(TransaksiPenjualan::class, 'id_user_pembatalan');
    }
    public function transaksiPembelian() {
        return $this->hasMany(TransaksiPembelian::class, 'id_user');
    }
    public function penggajianMekanik() {
        return $this->hasMany(PenggajianMekanik::class, 'id_user');
    }
}