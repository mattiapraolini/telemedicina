<?php

namespace App\Models\Resources;

use Illuminate\Database\Eloquent\Model;

class Evento extends Model
{
    protected $table = 'eventi';
    protected $primaryKey = 'cod_evento';
    public $timestamps = false;

    protected $fillable = [
        'orario',
        'nome_disturbo',
        'durata',
        'intensita'
    ];

    public function pazEve(){
        return $this->hasOne(DisturboPaziente::class, 'cod_disturbo_paziente', 'cod_disturbo_paziente');
    }
}
