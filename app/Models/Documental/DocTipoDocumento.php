<?php

namespace App\Models\Documental;

use Illuminate\Database\Eloquent\Model;

class DocTipoDocumento extends Model
{
    protected $table = 'doc_tipos_documentos';
    protected $fillable = ['nombre', 'necesita_respuesta', 'dias_respuesta'];
    protected function casts(): array { return ['necesita_respuesta' => 'boolean']; }
}
