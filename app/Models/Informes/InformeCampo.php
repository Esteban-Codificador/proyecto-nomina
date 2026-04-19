<?php

namespace App\Models\Informes;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InformeCampo extends Model
{
    protected $table = 'informe_campos';
    protected $fillable = ['label', 'campo', 'alias', 'filtrar', 'orden', 'mostrar', 'informe_id'];
    protected function casts(): array { return ['filtrar' => 'boolean', 'mostrar' => 'boolean']; }
    public function informe(): BelongsTo { return $this->belongsTo(Informe::class); }
}
