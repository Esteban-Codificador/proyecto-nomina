<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class HoraMes extends Model
{
    protected $table = 'horas_mes';

    protected $fillable = ['nombre', 'horas', 'activo'];

    protected function casts(): array
    {
        return ['activo' => 'boolean'];
    }
}
