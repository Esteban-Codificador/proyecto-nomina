<?php

namespace App\Models\Informes;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InformeJoin extends Model
{
    protected $table = 'informe_joins';
    protected $fillable = ['texto', 'informe_id'];
    public function informe(): BelongsTo { return $this->belongsTo(Informe::class); }
}
