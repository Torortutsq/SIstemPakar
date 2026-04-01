<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RuleDetail extends Model
{
    protected $table = 'rule_details';
    protected $primaryKey = 'id_rule_detail';

    protected $fillable = [
        'id_rule',
        'id_gejala',
        'cf_pakar',
    ];

    public function rule()
    {
        return $this->belongsTo(Rule::class, 'id_rule', 'id_rule');
    }

    public function gejala()
    {
        return $this->belongsTo(Gejala::class, 'id_gejala', 'id_gejala');
    }
}