<?php

namespace App\Models\Inventario;

use Illuminate\Database\Eloquent\Model;

class EstadoActivo extends Model
{
    protected $table = 'estados_activos';
    protected $fillable = ['nombre'];
}
