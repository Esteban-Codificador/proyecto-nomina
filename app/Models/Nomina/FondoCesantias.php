<?php

namespace App\Models\Nomina;

use Illuminate\Database\Eloquent\Model;

class FondoCesantias extends Model
{
    protected $table = 'fondos_cesantias';
    protected $fillable = ['nombre', 'nit', 'digito_verificacion', 'tercero_contable', 'codigo_ftech', 'codigo_pila'];
}
