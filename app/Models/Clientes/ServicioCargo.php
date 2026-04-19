<?php

namespace App\Models\Clientes;

use App\Models\Admin\TipoTurno;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServicioCargo extends Model
{
    protected $table = 'servicios_cargo';

    protected $fillable = [
        'hora_inicio_dia', 'personas_turno_dia', 'horas_por_turno_dia',
        'hora_inicio_noche', 'personas_turno_noche', 'horas_por_turno_noche',
        'personas_total', 'servicio_id', 'cargo_asociado_id', 'tipo_turno_id',
    ];

    public function servicio(): BelongsTo { return $this->belongsTo(Servicio::class); }
    public function cargoAsociado(): BelongsTo { return $this->belongsTo(CargoAsociado::class); }
    public function tipoTurno(): BelongsTo { return $this->belongsTo(TipoTurno::class); }
}
