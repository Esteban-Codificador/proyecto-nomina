<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    protected $fillable = ['nombre', 'empresa_cliente_id'];
}
