<?php

namespace App\Models\Nomina;

use App\Models\Admin\Banco;
use App\Models\Admin\TipoAmortizacion;
use App\Models\Admin\TipoEgreso;
use App\Models\Clientes\Asociado;
use App\Models\Clientes\ContratoEmpresa;
use App\Models\Clientes\EmpresaCliente;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Amortizacion extends Model
{
    protected $table = 'amortizaciones';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'fecha' => 'date', 'fecha_creacion' => 'datetime', 'ultima_modificacion' => 'datetime',
            'infinito' => 'boolean', 'pagada' => 'boolean', 'verificado' => 'boolean',
            'intereses_automaticos' => 'boolean',
        ];
    }

    public function asociado(): BelongsTo { return $this->belongsTo(Asociado::class); }
    public function tipoAmortizacion(): BelongsTo { return $this->belongsTo(TipoAmortizacion::class); }
    public function tipoEgreso(): BelongsTo { return $this->belongsTo(TipoEgreso::class); }
    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function contratoEmpresa(): BelongsTo { return $this->belongsTo(ContratoEmpresa::class, 'contrato_empresa_id'); }
    public function bancoDeposito(): BelongsTo { return $this->belongsTo(Banco::class, 'banco_deposito_id'); }
    public function usuarioCreacion(): BelongsTo { return $this->belongsTo(User::class, 'usuario_creacion_id'); }
}
