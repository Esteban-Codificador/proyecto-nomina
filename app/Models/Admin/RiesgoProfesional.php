<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class RiesgoProfesional extends Model
{
    protected $table = 'riesgos_profesionales';

    protected $fillable = ['nivel', 'porcentaje'];

    protected function casts(): array
    {
        return [
            'porcentaje' => 'decimal:4',
        ];
    }
}
