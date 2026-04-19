<?php

namespace App\Models\Clientes;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EntregaDotacion extends Model
{
    protected $table = 'entregas_dotacion';

    protected $fillable = ['fecha', 'observacion', 'asociado_id'];

    protected function casts(): array
    {
        return ['fecha' => 'date'];
    }

    public function asociado(): BelongsTo { return $this->belongsTo(Asociado::class); }
    public function dotaciones(): HasMany { return $this->hasMany(Dotacion::class, 'entrega_dotacion_id'); }
}
