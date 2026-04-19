<?php

namespace App\Models\Documental;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocSalida extends Model
{
    protected $table = 'doc_salida';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['fecha_elaboracion' => 'date', 'fecha_recibido' => 'date'];
    }

    public function tipoDocumento(): BelongsTo { return $this->belongsTo(DocTipoDocumento::class, 'doc_tipo_documento_id'); }
    public function asociacion(): BelongsTo { return $this->belongsTo(DocAsociacion::class, 'doc_asociacion_id'); }
    public function cpt(): BelongsTo { return $this->belongsTo(DocCpt::class, 'doc_cpt_id'); }
    public function area(): BelongsTo { return $this->belongsTo(DocArea::class, 'doc_area_id'); }
    public function documentoLlegada(): BelongsTo { return $this->belongsTo(DocLlegada::class, 'doc_llegada_id'); }
}
