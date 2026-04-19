<?php

namespace App\Models\Turnos;

use App\Models\Clientes\EmpresaCliente;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TurnoMasivoDia extends Model
{
    protected $table = 'turnos_masivos_dias';

    protected $fillable = ['fecha', 'turno_masivo_id', 'empresa_cliente_id'];

    protected function casts(): array
    {
        return ['fecha' => 'date'];
    }

    public function turnoMasivo(): BelongsTo { return $this->belongsTo(TurnoMasivo::class); }
    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
}
