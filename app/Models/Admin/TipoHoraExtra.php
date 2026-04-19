<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class TipoHoraExtra extends Model
{
    protected $table = 'tipos_hora_extra';

    protected $fillable = ['nombre', 'porcentaje_recargo'];

    protected function casts(): array
    {
        return ['porcentaje_recargo' => 'decimal:4'];
    }
}
