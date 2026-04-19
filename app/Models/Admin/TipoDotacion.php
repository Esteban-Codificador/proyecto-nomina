<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class TipoDotacion extends Model
{
    protected $table = 'tipos_dotacion';

    protected $fillable = ['nombre', 'unidad'];
}
