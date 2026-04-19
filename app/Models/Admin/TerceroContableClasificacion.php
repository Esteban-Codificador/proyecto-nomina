<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TerceroContableClasificacion extends Model
{
    protected $table = 'terceros_contables_clasificacion';

    protected $fillable = ['nombre'];

    public function terceros(): HasMany
    {
        return $this->hasMany(TerceroContable::class, 'clasificacion_id');
    }
}
