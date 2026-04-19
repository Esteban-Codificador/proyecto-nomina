<?php

namespace App\Models\Clientes;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComentarioContratoAsociado extends Model
{
    protected $table = 'comentarios_contrato_asociado';

    protected $fillable = ['comentario', 'contrato_asociado_id', 'user_id'];

    public function contratoAsociado(): BelongsTo { return $this->belongsTo(ContratoAsociado::class, 'contrato_asociado_id'); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
