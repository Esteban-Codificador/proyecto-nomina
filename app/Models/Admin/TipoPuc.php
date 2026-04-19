<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoPuc extends Model
{
    protected $table = 'tipos_puc';

    protected $fillable = ['nombre', 'codigo', 'documento', 'consecutivo'];

    public function cuentas(): HasMany
    {
        return $this->hasMany(Puc::class, 'tipo_puc_id');
    }
}
