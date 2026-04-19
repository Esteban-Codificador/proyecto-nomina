<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Eps extends Model
{
    protected $table = 'eps';

    protected $fillable = [
        'nombre', 'codigo_pila', 'nit', 'digito_verificacion',
        'tercero_contable', 'codigo_ftech', 'puc_id',
    ];

    public function puc(): BelongsTo
    {
        return $this->belongsTo(Puc::class);
    }
}
