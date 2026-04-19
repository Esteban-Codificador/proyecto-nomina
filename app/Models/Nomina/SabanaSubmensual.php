<?php

namespace App\Models\Nomina;

use App\Models\Clientes\ContratoAsociado;
use App\Models\Clientes\EmpresaCliente;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SabanaSubmensual extends Model
{
    protected $table = 'sabanas_submensual';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'date', 'fecha_final' => 'date',
            'salario_integral' => 'boolean', 'aprobado' => 'boolean',
            'verificado' => 'boolean', 'verificado_individual' => 'boolean',
            'pila_ingreso' => 'boolean', 'pila_retiro' => 'boolean',
            'sueldo_base' => 'decimal:2', 'total_neto' => 'decimal:2',
            'total_ingresos' => 'decimal:2', 'total_deducciones' => 'decimal:2',
        ];
    }

    public function subNomina(): BelongsTo { return $this->belongsTo(SubNomina::class, 'sub_nomina_id'); }
    public function contratoAsociado(): BelongsTo { return $this->belongsTo(ContratoAsociado::class, 'contrato_asociado_id'); }
    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function otrosIngresos(): HasMany { return $this->hasMany(OtroIngreso::class, 'sabana_submensual_id'); }
    public function otrosEgresos(): HasMany { return $this->hasMany(OtroEgreso::class, 'sabana_submensual_id'); }
    public function upcSabana(): HasMany { return $this->hasMany(UpcSabana::class, 'sabana_submensual_id'); }
    public function envioCorreo(): HasMany { return $this->hasMany(EnvioCorreo::class, 'sabana_submensual_id'); }
}
