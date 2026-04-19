<?php

namespace App\Models\Nomina;

use App\Models\Clientes\Asociado;
use App\Models\Clientes\EmpresaCliente;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UpcAdicional extends Model
{
    protected $table = 'upc_adicional';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'fecha_nacimiento' => 'date', 'fecha_inicial' => 'date', 'fecha_terminacion' => 'date',
            'infinito' => 'boolean', 'verificado' => 'boolean',
        ];
    }

    public function asociado(): BelongsTo { return $this->belongsTo(Asociado::class); }
    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
}
