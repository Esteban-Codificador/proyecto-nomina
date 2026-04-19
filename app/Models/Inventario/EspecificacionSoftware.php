<?php

namespace App\Models\Inventario;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EspecificacionSoftware extends Model
{
    protected $table = 'especificaciones_software';
    protected $fillable = ['software', 'tipo', 'version', 'serie', 'arquitectura', 'licencia', 'observaciones', 'activo_fijo_id'];
    public function activoFijo(): BelongsTo { return $this->belongsTo(ActivoFijo::class); }
}
