<?php

namespace App\Models\Turnos;

use App\Models\Clientes\Asociado;
use App\Models\Clientes\ContratoAsociado;
use App\Models\Clientes\EmpresaCliente;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImportarTurno extends Model
{
    protected $table = 'importar_turnos';

    protected $fillable = [
        'fecha_inicio_real', 'fecha_salida_real', 'observaciones',
        'estado', 'estado_importacion', 'contrato_asociado_id',
        'asociado_id', 'empresa_cliente_id', 'archivo_turno_id',
    ];

    protected function casts(): array
    {
        return [
            'fecha_inicio_real' => 'datetime',
            'fecha_salida_real' => 'datetime',
        ];
    }

    public function contratoAsociado(): BelongsTo { return $this->belongsTo(ContratoAsociado::class, 'contrato_asociado_id'); }
    public function asociado(): BelongsTo { return $this->belongsTo(Asociado::class); }
    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function archivoTurno(): BelongsTo { return $this->belongsTo(ArchivoTurno::class, 'archivo_turno_id'); }
}
