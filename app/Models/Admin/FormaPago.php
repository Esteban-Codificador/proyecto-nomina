<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FormaPago extends Model
{
    protected $table = 'formas_pago';

    protected $fillable = ['nombre', 'cuenta', 'puc_id'];

    public function puc(): BelongsTo
    {
        return $this->belongsTo(Puc::class);
    }
}
