<?php

namespace App\Models\ZonaTrabajador;

use App\Models\Clientes\EmpresaCliente;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Periodo360 extends Model
{
    protected $table = 'periodos_360';
    protected $fillable = ['nombre', 'fecha_inicio', 'fecha_final', 'obs_interventor', 'min_completitud', 'empresa_cliente_id', 'interventor_id'];

    protected function casts(): array
    {
        return ['fecha_inicio' => 'date', 'fecha_final' => 'date'];
    }

    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function interventor(): BelongsTo { return $this->belongsTo(User::class, 'interventor_id'); }
    public function evaluaciones(): HasMany { return $this->hasMany(Evaluacion360::class, 'periodo_360_id'); }
}
