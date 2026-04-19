<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class TipoNovedad extends Model
{
    protected $table = 'tipos_novedad';

    protected $fillable = ['nombre'];
}
