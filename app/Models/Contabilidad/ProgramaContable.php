<?php

namespace App\Models\Contabilidad;

use Illuminate\Database\Eloquent\Model;

class ProgramaContable extends Model
{
    protected $table = 'programas_contables';
    protected $fillable = ['nombre', 'ejecutable'];
}
