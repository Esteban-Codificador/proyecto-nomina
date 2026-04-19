<?php

namespace App\Models\Nomina;

use App\Models\Admin\FormaPago;
use App\Models\Clientes\Asociado;
use App\Models\Clientes\ContratoAsociado;
use App\Models\Clientes\ContratoEmpresa;
use App\Models\Clientes\EmpresaCliente;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vacacion extends Model
{
    protected $table = 'vacaciones';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'date', 'fecha_final' => 'date',
            'fecha_inicio_periodo' => 'date', 'fecha_fin_periodo' => 'date',
            'fecha_pago' => 'date', 'ultima_modificacion' => 'datetime',
            'aprobado' => 'boolean', 'visible' => 'boolean', 'pagado' => 'boolean',
            'compensado' => 'boolean', 'labora_sabado' => 'boolean', 'labora_domingo' => 'boolean',
            'seguridad_en_nomina' => 'boolean',
        ];
    }

    public function asociado(): BelongsTo { return $this->belongsTo(Asociado::class); }
    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function contratoEmpresa(): BelongsTo { return $this->belongsTo(ContratoEmpresa::class, 'contrato_empresa_id'); }
    public function contratoAsociado(): BelongsTo { return $this->belongsTo(ContratoAsociado::class, 'contrato_asociado_id'); }
    public function liquidacion(): BelongsTo { return $this->belongsTo(Liquidacion::class); }
    public function formaPago(): BelongsTo { return $this->belongsTo(FormaPago::class, 'forma_pago_id'); }
}
