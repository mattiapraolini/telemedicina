<?php

namespace App\Models\Resources;

use Illuminate\Database\Eloquent\Model;

class Amministratore extends Model
{
    protected $table = 'amministratori';
    protected $primaryKey = 'cod_amministratore';
    public $timestamps = false;

    public function userAmm(){
        return $this->hasOne(User::class, 'id_utente', 'id');
    }
}
