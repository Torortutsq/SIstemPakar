<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rule extends Model
{
    protected $table = 'rules';
    protected $primaryKey = 'id_rule';

    protected $fillable = [
        'id_penyakit',
        'nama_rule',
        'keterangan',
    ];

    public function penyakit()
    {
        return $this->belongsTo(Penyakit::class, 'id_penyakit', 'id_penyakit');
    }

    public function ruleDetails()
    {
        return $this->hasMany(RuleDetail::class, 'id_rule', 'id_rule');
    }
}