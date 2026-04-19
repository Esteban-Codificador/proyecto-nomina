<?php

namespace App\Models\Nomina;

use App\Models\Admin\TipoEgreso;
use App\Models\Clientes\ContratoAsociado;
use App\Models\Clientes\EmpresaCliente;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OtroEgreso extends Model
{
    protected $table = 'otros_egresos';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['verificado' => 'boolean', 'automatico' => 'boolean'];
    }

    public function subNomina(): BelongsTo { return $this->belongsTo(SubNomina::class, 'sub_nomina_id'); }
    public function contratoAsociado(): BelongsTo { return $this->belongsTo(ContratoAsociado::class, 'contrato_asociado_id'); }
    public function tipoEgreso(): BelongsTo { return $this->belongsTo(TipoEgreso::class); }
    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function sabanaSubmensual(): BelongsTo { return $this->belongsTo(SabanaSubmensual::class, 'sabana_submensual_id'); }
    public function liquidacion(): BelongsTo { return $this->belongsTo(Liquidacion::class); }
    public function cesantia(): BelongsTo { return $this->belongsTo(Cesantia::class, 'cesantia_id'); }
    public function vacacion(): BelongsTo { return $this->belongsTo(Vacacion::class, 'vacacion_id'); }
    public function amortizacion(): BelongsTo { return $this->belongsTo(Amortizacion::class); }
}
