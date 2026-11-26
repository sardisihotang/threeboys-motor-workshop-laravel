<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenggajianMekanikDetail extends Model
{
    protected $table = 'penggajian_mekanik_detail';
    protected $guarded = ['id'];

    public function penggajianMekanik() {
        return $this->belongsTo(PenggajianMekanik::class, 'id_penggajian');
    }
    public function detailPenjualan() {
        return $this->belongsTo(DetailPenjualan::class, 'id_detail_penjualan');
    }
}