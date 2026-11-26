<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenggajianMekanik extends Model
{
    protected $table = 'penggajian_mekanik';
    protected $guarded = ['id'];

    public function mekanik() {
        return $this->belongsTo(Mekanik::class, 'id_mekanik');
    }
    public function user() {
        return $this->belongsTo(User::class, 'id_user');
    }
    public function detailPenjualan() {
        return $this->hasMany(DetailPenjualan::class, 'id_penggajian');
    }
    public function penggajianDetail() {
        return $this->hasMany(PenggajianMekanikDetail::class, 'id_penggajian');
    }
}