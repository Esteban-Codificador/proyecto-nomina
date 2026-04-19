<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class TipoRetencion extends Model
{
    protected $table = 'tipos_retencion';

    protected $fillable = ['nombre', 'porcentaje'];

    protected function casts(): array
    {
        return ['porcentaje' => 'decimal:4'];
    }
}
