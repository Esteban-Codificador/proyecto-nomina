<?php

namespace App\Models\Documental;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocCpt extends Model
{
    protected $table = 'doc_cpt';
    protected $fillable = ['nombre', 'abreviatura', 'doc_asociacion_id'];
    public function asociacion(): BelongsTo { return $this->belongsTo(DocAsociacion::class, 'doc_asociacion_id'); }
}
