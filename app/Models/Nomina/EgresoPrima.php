<?php

namespace App\Models\Nomina;

use App\Models\Admin\TipoEgreso;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EgresoPrima extends Model
{
    protected $table = 'egresos_prima';
    protected $fillable = ['valor', 'descripcion', 'prima_id', 'tipo_egreso_id'];

    public function prima(): BelongsTo { return $this->belongsTo(Prima::class); }
    public function tipoEgreso(): BelongsTo { return $this->belongsTo(TipoEgreso::class); }
}
