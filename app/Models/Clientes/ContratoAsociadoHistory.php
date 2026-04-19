<?php

namespace App\Models\Clientes;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContratoAsociadoHistory extends Model
{
    protected $table = 'contratos_asociado_history';

    protected $fillable = ['contrato_asociado_id', 'action', 'user_id', 'data'];

    protected function casts(): array
    {
        return ['data' => 'array'];
    }

    public function contratoAsociado(): BelongsTo { return $this->belongsTo(ContratoAsociado::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
