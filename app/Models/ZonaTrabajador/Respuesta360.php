<?php

namespace App\Models\ZonaTrabajador;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Respuesta360 extends Model
{
    protected $table = 'respuestas_360';
    protected $fillable = ['respuesta', 'evaluacion_360_id', 'pregunta_360_id'];

    public function evaluacion(): BelongsTo { return $this->belongsTo(Evaluacion360::class, 'evaluacion_360_id'); }
    public function pregunta(): BelongsTo { return $this->belongsTo(Pregunta360::class, 'pregunta_360_id'); }
}
