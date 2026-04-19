<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Banco extends Model
{
    protected $fillable = [
        'nombre', 'codigo_banco', 'codigo_sudameris', 'codigo_interno',
        'codigo_davivienda', 'codigo_bancolombia', 'codigo_caja_social',
        'codigo_caudata', 'codigo_ftech', 'puc_id',
    ];

    public function puc(): BelongsTo
    {
        return $this->belongsTo(Puc::class);
    }
}
