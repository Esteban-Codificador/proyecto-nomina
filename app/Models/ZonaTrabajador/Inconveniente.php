<?php

namespace App\Models\ZonaTrabajador;

use App\Models\Clientes\Asociado;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inconveniente extends Model
{
    protected $fillable = [
        'fecha_creacion', 'tipo_solicitud', 'prioridad', 'asunto',
        'descripcion', 'hallazgos', 'fecha_respuesta', 'estado',
        'solicitante_id', 'revisado_por_id',
    ];

    protected function casts(): array
    {
        return ['fecha_creacion' => 'datetime', 'fecha_respuesta' => 'date'];
    }

    public function solicitante(): BelongsTo { return $this->belongsTo(Asociado::class, 'solicitante_id'); }
    public function revisadoPor(): BelongsTo { return $this->belongsTo(User::class, 'revisado_por_id'); }
}
