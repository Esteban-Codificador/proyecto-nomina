<?php

namespace App\Models\ZonaTrabajador;

use App\Models\Clientes\EmpresaCliente;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PeriodoEncuesta extends Model
{
    protected $table = 'periodos_encuesta';
    protected $fillable = ['periodo', 'fecha_inicio', 'fecha_final', 'empresa_cliente_id'];

    protected function casts(): array
    {
        return ['fecha_inicio' => 'date', 'fecha_final' => 'date'];
    }

    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function satisfacciones(): HasMany { return $this->hasMany(Satisfaccion::class, 'periodo_encuesta_id'); }
}
