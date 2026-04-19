<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class OperadorPila extends Model
{
    protected $table = 'operadores_pila';

    protected $fillable = ['nombre', 'url_login'];
}
