<?php

namespace App\Models\Turnos;

use App\Models\Clientes\ContratoAsociado;
use App\Models\Clientes\EmpresaCliente;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TurnoMasivoTrabajador extends Model
{
    protected $table = 'turnos_masivos_trabajadores';

    protected $fillable = ['turno_masivo_id', 'contrato_asociado_id', 'empresa_cliente_id'];

    public function turnoMasivo(): BelongsTo { return $this->belongsTo(TurnoMasivo::class); }
    public function contratoAsociado(): BelongsTo { return $this->belongsTo(ContratoAsociado::class); }
    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
}
