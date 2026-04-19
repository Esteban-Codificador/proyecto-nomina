<?php

namespace App\Models\Nomina;

use App\Models\Admin\TipoIngreso;
use App\Models\Clientes\Asociado;
use App\Models\Clientes\ContratoEmpresa;
use App\Models\Clientes\EmpresaCliente;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IngresoFijo extends Model
{
    protected $table = 'ingresos_fijos';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['fecha' => 'date', 'fecha_inicio' => 'date', 'infinito' => 'boolean', 'verificado' => 'boolean'];
    }

    public function asociado(): BelongsTo { return $this->belongsTo(Asociado::class); }
    public function tipoIngreso(): BelongsTo { return $this->belongsTo(TipoIngreso::class); }
    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function contratoEmpresa(): BelongsTo { return $this->belongsTo(ContratoEmpresa::class, 'contrato_empresa_id'); }
}
