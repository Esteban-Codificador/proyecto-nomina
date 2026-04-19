<?php

namespace App\Models\Clientes;

use App\Models\Admin\TipoDotacion;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dotacion extends Model
{
    protected $table = 'dotaciones';

    protected $fillable = ['talla', 'cantidad', 'entregado', 'tipo_dotacion_id', 'entrega_dotacion_id'];

    protected function casts(): array
    {
        return ['entregado' => 'boolean'];
    }

    public function tipoDotacion(): BelongsTo { return $this->belongsTo(TipoDotacion::class); }
    public function entregaDotacion(): BelongsTo { return $this->belongsTo(EntregaDotacion::class, 'entrega_dotacion_id'); }
}
