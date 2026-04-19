<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class TablaUpc extends Model
{
    protected $table = 'tabla_upc';

    protected $fillable = [
        'grupo', 'limite_inferior', 'limite_superior',
        'zona_normal', 'zona_especial', 'zona_urbana', 'genero',
    ];

    protected function casts(): array
    {
        return [
            'limite_inferior' => 'decimal:2',
            'limite_superior' => 'decimal:2',
            'zona_normal' => 'decimal:2',
            'zona_especial' => 'decimal:2',
            'zona_urbana' => 'decimal:2',
        ];
    }
}
