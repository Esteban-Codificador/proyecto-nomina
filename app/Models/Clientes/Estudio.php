<?php

namespace App\Models\Clientes;

use App\Models\Admin\InstitucionEducativa;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Estudio extends Model
{
    protected $fillable = [
        'titulo', 'anio', 'tipo_estudio', 'archivo', 'verificado',
        'fecha_ultima_certificacion', 'folio', 'libro',
        'asociado_id', 'institucion_educativa_id', 'empresa_cliente_id',
    ];

    protected function casts(): array
    {
        return ['verificado' => 'boolean', 'fecha_ultima_certificacion' => 'date'];
    }

    public function asociado(): BelongsTo { return $this->belongsTo(Asociado::class); }
    public function institucionEducativa(): BelongsTo { return $this->belongsTo(InstitucionEducativa::class); }
    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
}
