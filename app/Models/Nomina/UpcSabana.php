<?php

namespace App\Models\Nomina;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UpcSabana extends Model
{
    protected $table = 'upc_sabana';
    protected $fillable = ['valor', 'sabana_submensual_id', 'upc_adicional_id'];

    public function sabanaSubmensual(): BelongsTo { return $this->belongsTo(SabanaSubmensual::class, 'sabana_submensual_id'); }
    public function upcAdicional(): BelongsTo { return $this->belongsTo(UpcAdicional::class, 'upc_adicional_id'); }
}
