<?php

namespace App\Models\Contabilidad;

use App\Models\Clientes\ContratoAsociado;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DistribucionGasto extends Model
{
    protected $table = 'distribucion_gastos';
    protected $fillable = ['porcentaje', 'automatico', 'perfil_contable_id', 'contrato_asociado_id'];
    protected function casts(): array { return ['automatico' => 'boolean', 'porcentaje' => 'decimal:4']; }

    public function perfilContable(): BelongsTo { return $this->belongsTo(PerfilContable::class); }
    public function contratoAsociado(): BelongsTo { return $this->belongsTo(ContratoAsociado::class, 'contrato_asociado_id'); }
}
