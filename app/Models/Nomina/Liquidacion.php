<?php

namespace App\Models\Nomina;

use App\Models\Admin\FormaPago;
use App\Models\Clientes\Asociado;
use App\Models\Clientes\ContratoAsociado;
use App\Models\Clientes\ContratoEmpresa;
use App\Models\Clientes\EmpresaCliente;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Liquidacion extends Model
{
    protected $table = 'liquidaciones';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'date', 'fecha_final' => 'date', 'fecha_liquidacion' => 'date',
            'fecha_creacion' => 'datetime', 'fecha_aprobo' => 'datetime',
            'fecha_contabilizacion' => 'datetime', 'fecha_pago_liq' => 'datetime',
            'fecha_desaprobo' => 'datetime', 'ultima_modificacion' => 'datetime',
            'vac_fecha_compensado' => 'date',
            'pagada' => 'boolean', 'visible' => 'boolean', 'enviado' => 'boolean', 'verificado' => 'boolean',
        ];
    }

    public function asociado(): BelongsTo { return $this->belongsTo(Asociado::class); }
    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function contratoEmpresa(): BelongsTo { return $this->belongsTo(ContratoEmpresa::class, 'contrato_empresa_id'); }
    public function contratoAsociado(): BelongsTo { return $this->belongsTo(ContratoAsociado::class, 'contrato_asociado_id'); }
    public function subNomina(): BelongsTo { return $this->belongsTo(SubNomina::class, 'sub_nomina_id'); }
    public function estado(): BelongsTo { return $this->belongsTo(LiquidacionEstado::class, 'estado_id'); }
    public function liquidacionMasiva(): BelongsTo { return $this->belongsTo(LiquidacionMasiva::class, 'liquidacion_masiva_id'); }
    public function formaPago(): BelongsTo { return $this->belongsTo(FormaPago::class, 'forma_pago_id'); }
    public function usuarioCreacion(): BelongsTo { return $this->belongsTo(User::class, 'usuario_creacion_id'); }
    public function usuarioAprobo(): BelongsTo { return $this->belongsTo(User::class, 'usuario_aprobo_id'); }
    public function vacaciones(): HasMany { return $this->hasMany(Vacacion::class); }
    public function cesantias(): HasMany { return $this->hasMany(Cesantia::class); }
    public function primas(): HasMany { return $this->hasMany(Prima::class); }
    public function envioCorreo(): HasMany { return $this->hasMany(EnvioCorreo::class); }
}
