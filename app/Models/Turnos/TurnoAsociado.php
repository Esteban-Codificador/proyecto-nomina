<?php

namespace App\Models\Turnos;

use App\Models\Clientes\Asociado;
use App\Models\Clientes\ContratoAsociado;
use App\Models\Clientes\EmpresaCliente;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TurnoAsociado extends Model
{
    protected $table = 'turnos_asociado';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'datetime', 'fecha_salida' => 'datetime',
            'fecha_inicio_real' => 'datetime', 'fecha_salida_real' => 'datetime',
            'fecha_creacion' => 'datetime',
            'asistio' => 'boolean',
            'hora_nocturna' => 'decimal:2', 'hora_diurna' => 'decimal:2',
            'hora_nocturna_festiva' => 'decimal:2', 'hora_diurna_festiva' => 'decimal:2',
            'total_horas' => 'decimal:2',
        ];
    }

    public function asociado(): BelongsTo { return $this->belongsTo(Asociado::class); }
    public function contratoAsociado(): BelongsTo { return $this->belongsTo(ContratoAsociado::class, 'contrato_asociado_id'); }
    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function turnoMasivo(): BelongsTo { return $this->belongsTo(TurnoMasivo::class); }
    public function asociadoCubrir(): BelongsTo { return $this->belongsTo(Asociado::class, 'asociado_cubrir_id'); }
}
