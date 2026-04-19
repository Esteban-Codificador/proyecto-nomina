<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Puc extends Model
{
    protected $table = 'puc';

    protected $fillable = ['nombre', 'cuenta', 'naturaleza', 'tipo_puc_id'];

    public function tipoPuc(): BelongsTo
    {
        return $this->belongsTo(TipoPuc::class);
    }
}
