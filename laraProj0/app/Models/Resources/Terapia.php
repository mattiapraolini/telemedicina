<?php

namespace App\Models\Resources;

use Illuminate\Database\Eloquent\Model;

class Terapia extends Model
{
    protected $table = 'terapie';
    protected $primaryKey = 'cod_terapia';
    public $timestamps = false;

    public function strumTeraTera() {
        return $this->hasOne(StrumentoTerapeutico::class, 'cod_terapia', 'cod_terapia');
    }
    public function pazTera(){
        return $this->hasOne(Paziente::class, 'cod_paziente', 'cod_paziente');
    }
}
