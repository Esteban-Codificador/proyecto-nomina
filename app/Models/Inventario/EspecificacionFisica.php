<?php

namespace App\Models\Inventario;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EspecificacionFisica extends Model
{
    protected $table = 'especificaciones_fisicas';
    protected $fillable = ['parte', 'marca', 'modelo', 'serie', 'activo_fijo_id'];
    public function activoFijo(): BelongsTo { return $this->belongsTo(ActivoFijo::class); }
}
