<?php

namespace App\Models\Turnos;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FranjaHoraria extends Model
{
    protected $table = 'franjas_horarias';

    protected $fillable = ['dia', 'hora_inicio', 'hora_final', 'plantilla_horario_id'];

    public function plantillaHorario(): BelongsTo { return $this->belongsTo(PlantillaHorario::class); }
}
