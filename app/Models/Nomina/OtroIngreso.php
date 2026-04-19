<?php

namespace App\Models\Nomina;

use App\Models\Admin\TipoIngreso;
use App\Models\Clientes\ContratoAsociado;
use App\Models\Clientes\EmpresaCliente;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OtroIngreso extends Model
{
    protected $table = 'otros_ingresos';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['pagado' => 'boolean', 'verificado' => 'boolean', 'ingreso_automatico' => 'boolean', 'automatico' => 'boolean'];
    }

    public function subNomina(): BelongsTo { return $this->belongsTo(SubNomina::class, 'sub_nomina_id'); }
    public function contratoAsociado(): BelongsTo { return $this->belongsTo(ContratoAsociado::class, 'contrato_asociado_id'); }
    public function tipoIngreso(): BelongsTo { return $this->belongsTo(TipoIngreso::class); }
    public function ingresoFijo(): BelongsTo { return $this->belongsTo(IngresoFijo::class); }
    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function sabanaSubmensual(): BelongsTo { return $this->belongsTo(SabanaSubmensual::class, 'sabana_submensual_id'); }
    public function liquidacion(): BelongsTo { return $this->belongsTo(Liquidacion::class); }
}
