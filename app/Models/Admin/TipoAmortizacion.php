<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class TipoAmortizacion extends Model
{
    protected $table = 'tipos_amortizacion';

    protected $fillable = ['nombre'];
}
