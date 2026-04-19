<?php

namespace App\Models\Nomina;

use App\Models\Clientes\ContratoAsociado;
use App\Models\Clientes\EmpresaCliente;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SabanaMensual extends Model
{
    protected $table = 'sabanas_mensual';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'date', 'fecha_final' => 'date',
            'salario_integral' => 'boolean', 'pila_ingreso' => 'boolean', 'pila_retiro' => 'boolean',
        ];
    }

    public function contratoAsociado(): BelongsTo { return $this->belongsTo(ContratoAsociado::class, 'contrato_asociado_id'); }
    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function nominaMes(): BelongsTo { return $this->belongsTo(NominaMes::class, 'nomina_mes_id'); }
}
