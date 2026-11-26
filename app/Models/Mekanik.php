<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mekanik extends Model
{
    use SoftDeletes;
    protected $table = 'mekanik';
    protected $guarded = ['id'];

    public function transaksiPenjualanGlobal() {
        return $this->hasMany(TransaksiPenjualan::class, 'id_mekanik_global');
    }
    public function detailPenjualan() {
        return $this->hasMany(DetailPenjualan::class, 'id_mekanik');
    }
    public function penggajianMekanik() {
        return $this->hasMany(PenggajianMekanik::class, 'id_mekanik');
    }
}