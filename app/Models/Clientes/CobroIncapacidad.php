<?php

namespace App\Models\Clientes;

use App\Models\Admin\Eps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CobroIncapacidad extends Model
{
    protected $table = 'cobros_incapacidad';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'fecha_radicado_transcripcion' => 'date', 'fecha_respuesta_transcripcion' => 'date',
            'fecha_radicado_cobro' => 'date', 'fecha_respuesta_cobro' => 'date',
            'fecha_entidad_paga' => 'date',
            'inc_transcrita' => 'boolean', 'prorroga_cobro' => 'boolean', 'mayor_180' => 'boolean',
            'valor_empresa_cubre' => 'decimal:2', 'valor_entidad_cubre' => 'decimal:2',
            'valor_entidad_reconoce' => 'decimal:2', 'valor_pago_entidad' => 'decimal:2',
        ];
    }

    public function novedad(): BelongsTo { return $this->belongsTo(Novedad::class); }
    public function eps(): BelongsTo { return $this->belongsTo(Eps::class); }
    public function asociado(): BelongsTo { return $this->belongsTo(Asociado::class); }
    public function contratoAsociado(): BelongsTo { return $this->belongsTo(ContratoAsociado::class, 'contrato_asociado_id'); }
    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function diagnostico(): BelongsTo { return $this->belongsTo(Diagnostico::class); }
}
