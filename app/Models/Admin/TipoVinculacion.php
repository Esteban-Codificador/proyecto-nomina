<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class TipoVinculacion extends Model
{
    protected $table = 'tipos_vinculacion';

    protected $fillable = ['nombre'];
}
