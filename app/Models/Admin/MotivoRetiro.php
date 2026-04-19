<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class MotivoRetiro extends Model
{
    protected $table = 'motivos_retiro';

    protected $fillable = ['nombre'];
}
