<?php

namespace App\Models\Clientes;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Servicio extends Model
{
    protected $fillable = ['nombre', 'subgerencia_id', 'empresa_cliente_id'];

    public function subgerencia(): BelongsTo { return $this->belongsTo(Subgerencia::class); }
    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function serviciosCargo(): HasMany { return $this->hasMany(ServicioCargo::class); }
}
