<?php

namespace App\Models\Informes;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InformeBoton extends Model
{
    protected $table = 'informe_botones';
    protected $fillable = ['url', 'label', 'icon', 'variable_1', 'variable_2', 'variable_3', 'informe_id'];
    public function informe(): BelongsTo { return $this->belongsTo(Informe::class); }
}
