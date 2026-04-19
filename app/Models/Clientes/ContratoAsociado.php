<?php

namespace App\Models\Clientes;

use App\Models\Admin\RiesgoProfesional;
use App\Models\Admin\TipoContratoLaboral;
use App\Models\Admin\TipoLabor;
use App\Models\Admin\TipoPuc;
use App\Models\Admin\TipoVinculacion;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContratoAsociado extends Model
{
    use SoftDeletes;

    protected $table = 'contratos_asociado';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'date', 'fecha_final' => 'date',
            'fecha_inicio_formato' => 'date', 'fecha_final_formato' => 'date',
            'fecha_creacion' => 'datetime', 'date_send' => 'datetime',
            'indefinido' => 'boolean', 'salario_integral' => 'boolean',
            'verificado' => 'boolean', 'check_activo' => 'boolean',
            'extras' => 'boolean', 'recargos' => 'boolean',
            'pago_aux_transporte' => 'boolean', 'activos' => 'boolean',
            'pension_alto_riesgo' => 'boolean', 'actualizar_datos' => 'boolean',
            'responsable_iva' => 'boolean', 'flag_send' => 'boolean',
            'sueldo_base' => 'decimal:2', 'compensacion_basica' => 'decimal:2',
        ];
    }

    public function asociado(): BelongsTo { return $this->belongsTo(Asociado::class); }
    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function contratoEmpresa(): BelongsTo { return $this->belongsTo(ContratoEmpresa::class, 'contrato_empresa_id'); }
    public function servicioCargo(): BelongsTo { return $this->belongsTo(ServicioCargo::class); }
    public function nivelRiesgo(): BelongsTo { return $this->belongsTo(RiesgoProfesional::class, 'nivel_riesgo_id'); }
    public function tipoContratoLaboral(): BelongsTo { return $this->belongsTo(TipoContratoLaboral::class); }
    public function tipoPuc(): BelongsTo { return $this->belongsTo(TipoPuc::class); }
    public function tipoLabor(): BelongsTo { return $this->belongsTo(TipoLabor::class); }
    public function tipoVinculacion(): BelongsTo { return $this->belongsTo(TipoVinculacion::class); }
    public function historial(): HasMany { return $this->hasMany(ContratoAsociadoHistory::class, 'contrato_asociado_id'); }
    public function novedades(): HasMany { return $this->hasMany(Novedad::class, 'contrato_asociado_id'); }
    public function soportes(): HasMany { return $this->hasMany(Soporte::class, 'contrato_asociado_id'); }
    public function comentarios(): HasMany { return $this->hasMany(ComentarioContratoAsociado::class, 'contrato_asociado_id'); }
}
