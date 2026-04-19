<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class InstitucionEducativa extends Model
{
    protected $table = 'instituciones_educativas';

    protected $fillable = ['nombre', 'tipo_entidad'];
}
