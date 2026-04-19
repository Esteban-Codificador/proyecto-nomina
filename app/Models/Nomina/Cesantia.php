<?php

namespace App\Models\Nomina;

use App\Models\Admin\FormaPago;
use App\Models\Clientes\Asociado;
use App\Models\Clientes\ContratoAsociado;
use App\Models\Clientes\EmpresaCliente;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cesantia extends Model
{
    protected $table = 'cesantias';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'date', 'fecha_final' => 'date', 'fecha_inicio_contrato' => 'date',
            'pagada' => 'boolean', 'verificado' => 'boolean', 'visible' => 'boolean',
        ];
    }

    public function asociado(): BelongsTo { return $this->belongsTo(Asociado::class); }
    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function periodoCesantias(): BelongsTo { return $this->belongsTo(PeriodoCesantias::class); }
    public function subNomina(): BelongsTo { return $this->belongsTo(SubNomina::class, 'sub_nomina_id'); }
    public function contratoAsociado(): BelongsTo { return $this->belongsTo(ContratoAsociado::class, 'contrato_asociado_id'); }
    public function liquidacion(): BelongsTo { return $this->belongsTo(Liquidacion::class); }
    public function fondoCesantias(): BelongsTo { return $this->belongsTo(FondoCesantias::class); }
    public function formaPago(): BelongsTo { return $this->belongsTo(FormaPago::class, 'forma_pago_id'); }
}
