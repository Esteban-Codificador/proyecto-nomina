<?php

namespace App\Models\Inventario;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubclasificacionActivo extends Model
{
    protected $table = 'subclasificaciones_activos';
    protected $fillable = ['nombre', 'clasificacion_activo_id'];
    public function clasificacion(): BelongsTo { return $this->belongsTo(ClasificacionActivo::class, 'clasificacion_activo_id'); }
}
