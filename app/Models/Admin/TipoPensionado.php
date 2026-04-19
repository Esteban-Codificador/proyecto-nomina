<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class TipoPensionado extends Model
{
    protected $table = 'tipos_pensionado';

    protected $fillable = ['nombre'];
}
