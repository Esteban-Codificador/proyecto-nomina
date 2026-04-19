<?php

namespace App\Models\Clientes;

use App\Models\Admin\TipoContratoLaboral;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContratoEmpresa extends Model
{
    use SoftDeletes;

    protected $table = 'contratos_empresa';

    protected $fillable = [
        'numero', 'fecha_inicio', 'fecha_final', 'estado', 'con_prorroga',
        'tipo_multiple', 'meses_prorroga', 'descuento_ausencia', 'horas_descuento',
        'manejo_incapacidades', 'calculo_extras', 'empresa_cliente_id',
        'tipo_contrato_laboral_id',
    ];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'date', 'fecha_final' => 'date',
            'con_prorroga' => 'boolean', 'descuento_ausencia' => 'boolean',
        ];
    }

    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function tipoContratoLaboral(): BelongsTo { return $this->belongsTo(TipoContratoLaboral::class); }
    public function prorrogas(): HasMany { return $this->hasMany(Prorroga::class, 'contrato_empresa_id'); }
    public function contratosAsociado(): HasMany { return $this->hasMany(ContratoAsociado::class, 'contrato_empresa_id'); }
}
