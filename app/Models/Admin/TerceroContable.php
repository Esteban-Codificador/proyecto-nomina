<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TerceroContable extends Model
{
    protected $fillable = ['nombre', 'nit', 'clasificacion_id'];

    public function clasificacion(): BelongsTo
    {
        return $this->belongsTo(TerceroContableClasificacion::class, 'clasificacion_id');
    }
}
