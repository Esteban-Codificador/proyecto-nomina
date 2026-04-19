<?php

namespace App\Models\Turnos;

use App\Models\Clientes\EmpresaCliente;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TurnoMasivo extends Model
{
    protected $table = 'turnos_masivos';

    protected $fillable = [
        'anio', 'mes', 'hora_inicio_1', 'hora_fin_1',
        'jornada_2', 'hora_inicio_2', 'hora_fin_2',
        'verificado', 'observaciones', 'empresa_cliente_id', 'usuario_creacion_id',
    ];

    protected function casts(): array
    {
        return ['jornada_2' => 'boolean', 'verificado' => 'boolean'];
    }

    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function usuarioCreacion(): BelongsTo { return $this->belongsTo(User::class, 'usuario_creacion_id'); }
    public function trabajadores(): HasMany { return $this->hasMany(TurnoMasivoTrabajador::class, 'turno_masivo_id'); }
    public function dias(): HasMany { return $this->hasMany(TurnoMasivoDia::class, 'turno_masivo_id'); }
    public function turnos(): HasMany { return $this->hasMany(TurnoAsociado::class, 'turno_masivo_id'); }
}
