<?php

namespace App\Models\Nomina;

use App\Models\Admin\FormaPago;
use App\Models\Clientes\EmpresaCliente;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SubNomina extends Model
{
    protected $table = 'sub_nominas';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'fecha_inicial' => 'date', 'fecha_final' => 'date',
            'fecha_inicial_recargo' => 'date', 'fecha_final_recargo' => 'date',
            'fecha_pago' => 'date',
            'verificado' => 'boolean', 'tirilla_visible' => 'boolean',
            'enviado' => 'boolean', 'adicional' => 'boolean',
            'obligado_procesar' => 'boolean', 'importado' => 'boolean',
            'cont_incluir_liquidaciones' => 'boolean', 'cont_incluir_vacaciones' => 'boolean',
        ];
    }

    public function nominaMes(): BelongsTo { return $this->belongsTo(NominaMes::class, 'nomina_mes_id'); }
    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function formaPago(): BelongsTo { return $this->belongsTo(FormaPago::class, 'forma_pago_id'); }
    public function formaPagoPila(): BelongsTo { return $this->belongsTo(FormaPago::class, 'forma_pago_pila_id'); }
    public function periodoCesantias(): BelongsTo { return $this->belongsTo(PeriodoCesantias::class); }
    public function sabanas(): HasMany { return $this->hasMany(SabanaSubmensual::class, 'sub_nomina_id'); }
    public function horasExtras(): HasMany { return $this->hasMany(HoraExtraRecargo::class, 'sub_nomina_id'); }
    public function otrosIngresos(): HasMany { return $this->hasMany(OtroIngreso::class, 'sub_nomina_id'); }
    public function otrosEgresos(): HasMany { return $this->hasMany(OtroEgreso::class, 'sub_nomina_id'); }
}
