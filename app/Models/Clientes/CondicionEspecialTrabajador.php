<?php

namespace App\Models\Clientes;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CondicionEspecialTrabajador extends Model
{
    protected $table = 'condiciones_especiales_trabajador';

    protected $fillable = ['descripcion', 'asociado_id'];

    public function asociado(): BelongsTo { return $this->belongsTo(Asociado::class); }
}
