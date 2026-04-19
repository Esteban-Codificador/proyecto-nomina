<?php

namespace App\Models\Turnos;

use App\Models\Clientes\EmpresaCliente;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlantillaHorario extends Model
{
    protected $table = 'plantillas_horario';

    protected $fillable = ['nombre', 'empresa_cliente_id'];

    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function franjas(): HasMany { return $this->hasMany(FranjaHoraria::class, 'plantilla_horario_id'); }
}
