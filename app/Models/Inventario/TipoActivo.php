<?php

namespace App\Models\Inventario;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoActivo extends Model
{
    protected $table = 'tipos_activo';
    protected $fillable = ['nombre'];
    public function clasificaciones(): HasMany { return $this->hasMany(ClasificacionActivo::class, 'tipo_activo_id'); }
}
