<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gejala extends Model
{
    protected $table = 'gejala';
    protected $primaryKey = 'id_gejala';

    protected $fillable = [
        'kode_gejala',
        'nama_gejala',
        'deskripsi',
    ];

    public function ruleDetails()
    {
        return $this->hasMany(RuleDetail::class, 'id_gejala', 'id_gejala');
    }

    public function konsultasiDetails()
    {
        return $this->hasMany(KonsultasiDetail::class, 'id_gejala', 'id_gejala');
    }
}