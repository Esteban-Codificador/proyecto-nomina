<?php

namespace App\Models\Nomina;

use Illuminate\Database\Eloquent\Model;

class LiquidacionEstado extends Model
{
    protected $table = 'liquidaciones_estados';
    protected $fillable = ['nombre'];
}
