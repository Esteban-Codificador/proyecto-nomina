<?php

namespace App\Models\Clientes;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Soporte extends Model
{
    protected $fillable = ['archivo', 'descripcion', 'aplica', 'contrato_asociado_id', 'tipo_soporte_id'];

    protected function casts(): array
    {
        return ['aplica' => 'boolean'];
    }

    public function contratoAsociado(): BelongsTo { return $this->belongsTo(ContratoAsociado::class, 'contrato_asociado_id'); }
}
