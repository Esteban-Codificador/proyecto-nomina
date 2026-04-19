<?php

namespace App\Models\Clientes;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Prorroga extends Model
{
    protected $fillable = ['numero', 'fecha_inicio', 'fecha_final', 'estado', 'contrato_empresa_id'];

    protected function casts(): array
    {
        return ['fecha_inicio' => 'date', 'fecha_final' => 'date'];
    }

    public function contratoEmpresa(): BelongsTo { return $this->belongsTo(ContratoEmpresa::class, 'contrato_empresa_id'); }
}
