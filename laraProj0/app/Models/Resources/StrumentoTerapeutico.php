<?php

namespace App\Models\Resources;

use Illuminate\Database\Eloquent\Model;

class StrumentoTerapeutico extends Model
{
    protected $table = 'strumenti_terapeutici';
    protected $primaryKey = 'cod_strumento';
    public $timestamps = false; 
}
