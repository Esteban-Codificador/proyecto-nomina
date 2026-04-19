<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Departamento extends Model
{
    protected $fillable = ['nombre', 'codigo_pila', 'codigo_ftech'];

    public function ciudades(): HasMany
    {
        return $this->hasMany(Ciudad::class);
    }
}
