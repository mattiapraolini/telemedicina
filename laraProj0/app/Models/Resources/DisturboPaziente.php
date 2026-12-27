<?php

namespace App\Models\Resources;

use Illuminate\Database\Eloquent\Model;

class DisturboPaziente extends Model
{
    protected $table = 'disturbi_paziente';
    protected $primaryKey = 'cod_disturbo_paziente';
    public $timestamps = false; 

    public function pazDis(){
        return $this->hasOne(Paziente::class, 'cod_paziente', 'cod_paziente');
    }
    public function disMotoDis(){
        return $this->hasOne(DisturboMotorio::class, 'cod_disturbo_motorio', 'cod_disturbo_motorio');
    }
    
}
