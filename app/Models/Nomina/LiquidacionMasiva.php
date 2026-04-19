<?php

namespace App\Models\Nomina;

use App\Models\Admin\FormaPago;
use App\Models\Clientes\EmpresaCliente;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LiquidacionMasiva extends Model
{
    protected $table = 'liquidaciones_masivas';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'fecha_min' => 'date', 'fecha_max' => 'date',
            'fecha_creacion' => 'datetime', 'fecha_aprobo' => 'datetime',
            'fecha_contabilizacion' => 'datetime', 'fecha_pago' => 'datetime',
            'fecha_desaprobo' => 'datetime',
            'enviado' => 'boolean', 'visible' => 'boolean', 'check_vacas_riesgo' => 'boolean',
        ];
    }

    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function formaPago(): BelongsTo { return $this->belongsTo(FormaPago::class, 'forma_pago_id'); }
    public function usuarioCreacion(): BelongsTo { return $this->belongsTo(User::class, 'usuario_creacion_id'); }
    public function liquidaciones(): HasMany { return $this->hasMany(Liquidacion::class, 'liquidacion_masiva_id'); }
}
