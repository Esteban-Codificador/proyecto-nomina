<?php

namespace App\Models\Nomina;

use App\Models\Clientes\Asociado;
use App\Models\Clientes\EmpresaCliente;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CertificadoIngresosRetencion extends Model
{
    protected $table = 'certificados_ingresos_retencion';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['fecha_peticion' => 'date', 'fecha_aprobacion' => 'date', 'aprobado' => 'boolean'];
    }

    public function asociado(): BelongsTo { return $this->belongsTo(Asociado::class); }
    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
}
