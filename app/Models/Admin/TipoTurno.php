<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class TipoTurno extends Model
{
    protected $table = 'tipos_turno';

    protected $fillable = ['nombre'];
}
