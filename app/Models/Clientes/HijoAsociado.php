<?php

namespace App\Models\Clientes;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HijoAsociado extends Model
{
    protected $table = 'hijos_asociado';

    protected $fillable = ['nombre', 'fecha_nacimiento', 'genero', 'asociado_id'];

    protected function casts(): array
    {
        return ['fecha_nacimiento' => 'date'];
    }

    public function asociado(): BelongsTo { return $this->belongsTo(Asociado::class); }
}
