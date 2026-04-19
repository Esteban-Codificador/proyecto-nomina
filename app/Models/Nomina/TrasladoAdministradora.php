<?php

namespace App\Models\Nomina;

use App\Models\Admin\Afp;
use App\Models\Admin\Eps;
use App\Models\Clientes\Asociado;
use App\Models\Clientes\ContratoEmpresa;
use App\Models\Clientes\EmpresaCliente;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrasladoAdministradora extends Model
{
    protected $table = 'traslados_administradora';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['fecha_creacion' => 'datetime', 'fecha_traslado' => 'date', 'realizado' => 'boolean'];
    }

    public function asociado(): BelongsTo { return $this->belongsTo(Asociado::class); }
    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function eps(): BelongsTo { return $this->belongsTo(Eps::class); }
    public function afp(): BelongsTo { return $this->belongsTo(Afp::class); }
}
