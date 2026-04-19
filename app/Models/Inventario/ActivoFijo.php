<?php

namespace App\Models\Inventario;

use App\Models\Clientes\EmpresaCliente;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ActivoFijo extends Model
{
    protected $table = 'activos_fijos';
    protected $fillable = ['numero_inventario', 'nombre', 'serial', 'caracteristicas', 'tipo_activo_id', 'clasificacion_activo_id', 'subclasificacion_activo_id', 'empresa_cliente_id', 'estado_activo_id'];

    public function tipoActivo(): BelongsTo { return $this->belongsTo(TipoActivo::class); }
    public function clasificacion(): BelongsTo { return $this->belongsTo(ClasificacionActivo::class, 'clasificacion_activo_id'); }
    public function subclasificacion(): BelongsTo { return $this->belongsTo(SubclasificacionActivo::class, 'subclasificacion_activo_id'); }
    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function estado(): BelongsTo { return $this->belongsTo(EstadoActivo::class, 'estado_activo_id'); }
    public function historialUbicacion(): HasMany { return $this->hasMany(HistorialUbicacionActivo::class, 'activo_fijo_id'); }
    public function mantenimientos(): HasMany { return $this->hasMany(MantenimientoActivo::class, 'activo_fijo_id'); }
    public function especificacionesFisicas(): HasMany { return $this->hasMany(EspecificacionFisica::class, 'activo_fijo_id'); }
    public function especificacionesSoftware(): HasMany { return $this->hasMany(EspecificacionSoftware::class, 'activo_fijo_id'); }
    public function especificacionesTecnicas(): HasMany { return $this->hasMany(EspecificacionTecnica::class, 'activo_fijo_id'); }
}
