<?php

namespace App\Models\Clientes;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subgerencia extends Model
{
    protected $fillable = ['nombre', 'centro_costos', 'empresa_cliente_id'];

    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function servicios(): HasMany { return $this->hasMany(Servicio::class); }
}
