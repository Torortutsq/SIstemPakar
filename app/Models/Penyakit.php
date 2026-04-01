<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penyakit extends Model
{
    protected $table = 'penyakit';
    protected $primaryKey = 'id_penyakit';

    protected $fillable = [
        'kode_penyakit',
        'nama_penyakit',
        'deskripsi',
        'solusi',
    ];

    public function rules()
    {
        return $this->hasMany(Rule::class, 'id_penyakit', 'id_penyakit');
    }

    public function hasilDiagnosa()
    {
        return $this->hasMany(HasilDiagnosa::class, 'id_penyakit', 'id_penyakit');
    }
}