<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CajaCompensacion extends Model
{
    protected $table = 'cajas_compensacion';

    protected $fillable = [
        'nombre', 'codigo_pila', 'nit', 'digito_verificacion',
        'tercero_contable', 'codigo_ftech', 'puc_id',
    ];

    public function puc(): BelongsTo
    {
        return $this->belongsTo(Puc::class);
    }
}
