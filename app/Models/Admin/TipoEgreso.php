<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TipoEgreso extends Model
{
    protected $table = 'tipos_egreso';

    protected $fillable = [
        'nombre', 'es_prestacional', 'habilitado', 'tipo_interno',
        'nit_para_contabilizar', 'nit', 'nit_secundario', 'puc_id',
    ];

    protected function casts(): array
    {
        return [
            'es_prestacional' => 'boolean',
            'habilitado' => 'boolean',
        ];
    }

    public function puc(): BelongsTo
    {
        return $this->belongsTo(Puc::class);
    }
}
