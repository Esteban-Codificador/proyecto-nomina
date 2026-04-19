<?php

namespace App\Models\Compras;

use Illuminate\Database\Eloquent\Model;

class TipoProducto extends Model
{
    protected $table = 'tipos_producto';
    protected $fillable = ['nombre', 'unidad_medida'];
}
