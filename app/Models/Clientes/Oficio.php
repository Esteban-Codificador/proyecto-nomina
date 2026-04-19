<?php

namespace App\Models\Clientes;

use Illuminate\Database\Eloquent\Model;

class Oficio extends Model
{
    protected $fillable = ['nombre', 'codigo_pila'];
}
