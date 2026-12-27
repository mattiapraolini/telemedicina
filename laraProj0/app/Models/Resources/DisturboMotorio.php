<?php

namespace App\Models\Resources;

use Illuminate\Database\Eloquent\Model;

class DisturboMotorio extends Model
{
    protected $table = 'disturbi_motori';
    protected $primaryKey = 'cod_disturbo_motorio';
    public $timestamps = false;
}
