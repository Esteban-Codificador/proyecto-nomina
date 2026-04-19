<?php

namespace App\Models\Inventario;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistorialUbicacionActivo extends Model
{
    protected $table = 'historial_ubicacion_activos';
    protected $fillable = ['responsable', 'imagen_entrega', 'fecha_entrega', 'observaciones', 'centro_productivo', 'activo_fijo_id', 'usuario_creacion_id', 'acta_entrega_id'];
    protected function casts(): array { return ['fecha_entrega' => 'date']; }

    public function activoFijo(): BelongsTo { return $this->belongsTo(ActivoFijo::class); }
    public function usuarioCreacion(): BelongsTo { return $this->belongsTo(User::class, 'usuario_creacion_id'); }
    public function actaEntrega(): BelongsTo { return $this->belongsTo(ActaEntregaActivo::class, 'acta_entrega_id'); }
}
