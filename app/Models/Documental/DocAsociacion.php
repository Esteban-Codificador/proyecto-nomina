<?php

namespace App\Models\Documental;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DocAsociacion extends Model
{
    protected $table = 'doc_asociaciones';
    protected $fillable = ['nombre', 'abreviatura'];
    public function cpts(): HasMany { return $this->hasMany(DocCpt::class, 'doc_asociacion_id'); }
}
