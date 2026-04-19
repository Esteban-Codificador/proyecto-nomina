<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TipoIngreso extends Model
{
    protected $table = 'tipos_ingreso';

    protected $fillable = [
        'nombre', 'es_salarial', 'es_extra_nomina', 'habilitado',
        'renta_exenta', 'tipo_interno', 'puc_id', 'tipo_retencion_id',
    ];

    protected function casts(): array
    {
        return [
            'es_salarial' => 'boolean',
            'es_extra_nomina' => 'boolean',
            'habilitado' => 'boolean',
            'renta_exenta' => 'boolean',
        ];
    }

    public function puc(): BelongsTo
    {
        return $this->belongsTo(Puc::class);
    }

    public function tipoRetencion(): BelongsTo
    {
        return $this->belongsTo(TipoRetencion::class);
    }
}
