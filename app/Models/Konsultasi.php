<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Konsultasi extends Model
{
    protected $table = 'konsultasi';
    protected $primaryKey = 'id_konsultasi';

    protected $fillable = [
        'id_user',
        'tanggal_konsultasi',
        'catatan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function konsultasiDetails()
    {
        return $this->hasMany(KonsultasiDetail::class, 'id_konsultasi', 'id_konsultasi');
    }

    public function hasilDiagnosa()
    {
        return $this->hasMany(HasilDiagnosa::class, 'id_konsultasi', 'id_konsultasi');
    }
}