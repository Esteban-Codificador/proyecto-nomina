<?php

namespace App\Models\Inventario;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EspecificacionTecnica extends Model
{
    protected $table = 'especificaciones_tecnicas';
    protected $fillable = ['valor', 'activo_fijo_id', 'campo_especifico_id'];
    public function activoFijo(): BelongsTo { return $this->belongsTo(ActivoFijo::class); }
}
