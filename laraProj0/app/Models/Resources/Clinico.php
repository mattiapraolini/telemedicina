<?php

namespace App\Models\Resources;

use Illuminate\Database\Eloquent\Model;

class Clinico extends Model {

    protected $table = 'clinici';
    protected $primaryKey = 'cod_clinico';
    public $timestamps = false;

    public function userCli(){
        return $this->hasOne(User::class, 'id_utente', 'id');
    }
}
