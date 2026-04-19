<?php

namespace App\Models\Inventario;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClasificacionActivo extends Model
{
    protected $table = 'clasificaciones_activos';
    protected $fillable = ['nombre', 'tipo_activo_id'];
    public function tipoActivo(): BelongsTo { return $this->belongsTo(TipoActivo::class); }
    public function subclasificaciones(): HasMany { return $this->hasMany(SubclasificacionActivo::class, 'clasificacion_activo_id'); }
}
