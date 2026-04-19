<?php

namespace App\Models\Informes;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InformeCondicion extends Model
{
    protected $table = 'informe_condiciones';
    protected $fillable = ['campo', 'operacion', 'tipo', 'valor', 'informe_id'];
    public function informe(): BelongsTo { return $this->belongsTo(Informe::class); }
}
