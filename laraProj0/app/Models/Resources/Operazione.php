<?php

namespace App\Models\Resources;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Operazione extends Model
{
    protected $table = 'operazioni';
    protected $primaryKey = 'cod_operazione';
    public $timestamps = false;

}
