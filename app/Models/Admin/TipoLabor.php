<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class TipoLabor extends Model
{
    protected $table = 'tipos_labor';

    protected $fillable = ['nombre'];
}
