<?php

namespace App\Models\Documental;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DocLlegada extends Model
{
    protected $table = 'doc_llegada';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['fecha_recibido' => 'date', 'fecha_programada_respuesta' => 'date', 'necesita_respuesta' => 'boolean'];
    }

    public function asociacion(): BelongsTo { return $this->belongsTo(DocAsociacion::class, 'doc_asociacion_id'); }
    public function area(): BelongsTo { return $this->belongsTo(DocArea::class, 'doc_area_id'); }
    public function respuestas(): HasMany { return $this->hasMany(DocSalida::class, 'doc_llegada_id'); }
}
