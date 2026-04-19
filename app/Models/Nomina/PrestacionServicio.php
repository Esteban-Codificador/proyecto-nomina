<?php

namespace App\Models\Nomina;

use App\Models\Admin\TipoRetencion;
use App\Models\Clientes\ContratoAsociado;
use App\Models\Clientes\ContratoEmpresa;
use App\Models\Clientes\EmpresaCliente;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrestacionServicio extends Model
{
    protected $table = 'prestaciones_servicios';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['verificado' => 'boolean'];
    }

    public function contratoAsociado(): BelongsTo { return $this->belongsTo(ContratoAsociado::class, 'contrato_asociado_id'); }
    public function tipoRetencion(): BelongsTo { return $this->belongsTo(TipoRetencion::class); }
    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function contratoEmpresa(): BelongsTo { return $this->belongsTo(ContratoEmpresa::class, 'contrato_empresa_id'); }
    public function subNomina(): BelongsTo { return $this->belongsTo(SubNomina::class, 'sub_nomina_id'); }
}
