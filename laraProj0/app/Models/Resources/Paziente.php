<?php

namespace App\Models\Resources;

use Illuminate\Database\Eloquent\Model;


class Paziente extends Model {

    protected $table = 'pazienti';
    protected $primaryKey = 'cod_paziente';
    public $timestamps = false;

    // Realazione One-To-One con Category
    public function clinPaz() {
        return $this->hasOne(Clinico::class, 'cod_clinico', 'cod_clinico');
    }
    public function userPaz(){
        return $this->hasOne(User::class, 'id_utente', 'id');
    }
}