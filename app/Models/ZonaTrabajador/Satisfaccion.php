<?php

namespace App\Models\ZonaTrabajador;

use App\Models\Clientes\Asociado;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Satisfaccion extends Model
{
    protected $table = 'satisfaccion';
    protected $fillable = ['p1', 'p2', 'p3', 'p4', 'p5', 'asociado_id', 'periodo_encuesta_id'];

    public function asociado(): BelongsTo { return $this->belongsTo(Asociado::class); }
    public function periodoEncuesta(): BelongsTo { return $this->belongsTo(PeriodoEncuesta::class); }
}
