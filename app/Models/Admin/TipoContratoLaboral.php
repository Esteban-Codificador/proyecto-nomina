<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class TipoContratoLaboral extends Model
{
    protected $table = 'tipos_contrato_laboral';

    protected $fillable = ['nombre'];
}
