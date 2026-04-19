<?php

namespace App\Models\Nomina;

use App\Models\Clientes\ContratoAsociado;
use App\Models\Clientes\EmpresaCliente;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HoraExtraRecargo extends Model
{
    protected $table = 'horas_extras_recargos';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'fecha_creacion' => 'datetime', 'fecha_realizadas' => 'date', 'verificado' => 'boolean',
        ];
    }

    public function contratoAsociado(): BelongsTo { return $this->belongsTo(ContratoAsociado::class, 'contrato_asociado_id'); }
    public function subNomina(): BelongsTo { return $this->belongsTo(SubNomina::class, 'sub_nomina_id'); }
    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function sabanaSubmensual(): BelongsTo { return $this->belongsTo(SabanaSubmensual::class, 'sabana_submensual_id'); }
}
