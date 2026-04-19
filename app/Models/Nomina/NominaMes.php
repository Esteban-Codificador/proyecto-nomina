<?php

namespace App\Models\Nomina;

use App\Models\Clientes\EmpresaCliente;
use App\Models\Clientes\ContratoEmpresa;
use App\Models\Admin\FormaPago;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NominaMes extends Model
{
    protected $table = 'nominas_mes';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'fecha_pago' => 'date', 'vac_fecha_pago' => 'date',
            'pila_pagada' => 'boolean',
        ];
    }

    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function contratoEmpresa(): BelongsTo { return $this->belongsTo(ContratoEmpresa::class, 'contrato_empresa_id'); }
    public function vacFormaPago(): BelongsTo { return $this->belongsTo(FormaPago::class, 'vac_forma_pago_id'); }
    public function subNominas(): HasMany { return $this->hasMany(SubNomina::class, 'nomina_mes_id'); }
    public function historial(): HasMany { return $this->hasMany(NominaMesHistory::class, 'nomina_mes_id'); }
    public function soportes(): HasMany { return $this->hasMany(SoporteNomina::class, 'nomina_mes_id'); }
}
