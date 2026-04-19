<?php

namespace App\Models\ZonaTrabajador;

use App\Models\Clientes\Asociado;
use App\Models\Clientes\EmpresaCliente;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Evaluacion360 extends Model
{
    protected $table = 'evaluaciones_360';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['fecha_evaluacion' => 'date', 'revisado' => 'boolean'];
    }

    public function periodo(): BelongsTo { return $this->belongsTo(Periodo360::class, 'periodo_360_id'); }
    public function evaluado(): BelongsTo { return $this->belongsTo(Asociado::class, 'evaluado_id'); }
    public function evaluador(): BelongsTo { return $this->belongsTo(Asociado::class, 'evaluador_id'); }
    public function interventor(): BelongsTo { return $this->belongsTo(User::class, 'interventor_id'); }
    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function form360(): BelongsTo { return $this->belongsTo(Form360::class, 'form_360_id'); }
    public function respuestas(): HasMany { return $this->hasMany(Respuesta360::class, 'evaluacion_360_id'); }
}
