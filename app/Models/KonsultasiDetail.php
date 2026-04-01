<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KonsultasiDetail extends Model
{
    protected $table = 'konsultasi_details';
    protected $primaryKey = 'id_konsultasi_detail';

    protected $fillable = [
        'id_konsultasi',
        'id_gejala',
        'cf_user',
    ];

    public function konsultasi()
    {
        return $this->belongsTo(Konsultasi::class, 'id_konsultasi', 'id_konsultasi');
    }

    public function gejala()
    {
        return $this->belongsTo(Gejala::class, 'id_gejala', 'id_gejala');
    }
}