<?php

namespace App\Models\Nomina;

use App\Models\Clientes\EmpresaCliente;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SoporteNomina extends Model
{
    protected $table = 'soportes_nomina';
    protected $fillable = ['nombre', 'archivo', 'empresa_cliente_id', 'nomina_mes_id'];

    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function nominaMes(): BelongsTo { return $this->belongsTo(NominaMes::class, 'nomina_mes_id'); }
}
