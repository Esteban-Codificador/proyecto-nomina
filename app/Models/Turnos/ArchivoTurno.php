<?php

namespace App\Models\Turnos;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ArchivoTurno extends Model
{
    protected $table = 'archivos_turnos';

    protected $fillable = ['archivo'];

    public function importaciones(): HasMany { return $this->hasMany(ImportarTurno::class, 'archivo_turno_id'); }
}
