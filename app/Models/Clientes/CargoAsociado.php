<?php

namespace App\Models\Clientes;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CargoAsociado extends Model
{
    protected $table = 'cargos_asociado';

    protected $fillable = ['nombre', 'ciiu', 'funciones', 'oficio_id', 'empresa_cliente_id'];

    public function oficio(): BelongsTo { return $this->belongsTo(Oficio::class); }
    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
}
