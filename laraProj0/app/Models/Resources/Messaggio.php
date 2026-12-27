<?php

namespace App\Models\Resources;

use Illuminate\Database\Eloquent\Model;

class Messaggio extends Model
{
    protected $table = 'messaggi';
    protected $primaryKey = 'cod_messaggio';
    public $timestamps = false;

    public function pazMes(){
        return $this->hasOne(Paziente::class, 'cod_paziente', 'cod_paziente');
    }
    public function cliMes(){
        return $this->hasOne(Clinico::class, 'cod_clinico', 'cod_clinico');
    }
}
