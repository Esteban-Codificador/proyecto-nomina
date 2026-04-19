<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CodigoPuc extends Model
{
    protected $table = 'codigos_puc';

    protected $fillable = ['debito', 'credito', 'tipo_puc_id', 'cuenta_puc_id'];

    public function tipoPuc(): BelongsTo
    {
        return $this->belongsTo(TipoPuc::class);
    }

    public function cuentaPuc(): BelongsTo
    {
        return $this->belongsTo(Puc::class, 'cuenta_puc_id');
    }
}
