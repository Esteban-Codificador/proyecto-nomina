<?php

namespace App\Models\Clientes;

use App\Models\Admin\MotivoRetiro;
use App\Models\Admin\TipoNovedad;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Novedad extends Model
{
    protected $table = 'novedades';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'date', 'fecha_fin' => 'date',
            'fecha_cambio_inicio' => 'date', 'fecha_cambio_fin' => 'date',
            'fecha_recibido' => 'date', 'fecha_envio' => 'date',
            'fecha_radicado' => 'date', 'fecha_cobro' => 'date',
            'fecha_creacion' => 'datetime',
            'fecha_inicio_remplazo' => 'date', 'fecha_final_remplazo' => 'date',
            'verificado' => 'boolean', 'prorroga' => 'boolean', 'incapacidad_180' => 'boolean',
        ];
    }

    public function tipoNovedad(): BelongsTo { return $this->belongsTo(TipoNovedad::class); }
    public function asociado(): BelongsTo { return $this->belongsTo(Asociado::class); }
    public function contratoAsociado(): BelongsTo { return $this->belongsTo(ContratoAsociado::class, 'contrato_asociado_id'); }
    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function contratoEmpresa(): BelongsTo { return $this->belongsTo(ContratoEmpresa::class, 'contrato_empresa_id'); }
    public function motivoRetiro(): BelongsTo { return $this->belongsTo(MotivoRetiro::class); }
    public function asociadoRemplazo(): BelongsTo { return $this->belongsTo(Asociado::class, 'asociado_remplazo_id'); }
    public function cobrosIncapacidad(): HasMany { return $this->hasMany(CobroIncapacidad::class, 'novedad_id'); }
}
