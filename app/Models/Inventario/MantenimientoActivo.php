<?php

namespace App\Models\Inventario;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MantenimientoActivo extends Model
{
    protected $table = 'mantenimientos_activos';
    protected $fillable = ['fecha_entrega', 'ejecutor', 'observaciones', 'clasificacion', 'tipo', 'activo_fijo_id', 'usuario_creacion_id'];
    protected function casts(): array { return ['fecha_entrega' => 'date']; }

    public function activoFijo(): BelongsTo { return $this->belongsTo(ActivoFijo::class); }
    public function usuarioCreacion(): BelongsTo { return $this->belongsTo(User::class, 'usuario_creacion_id'); }
}
