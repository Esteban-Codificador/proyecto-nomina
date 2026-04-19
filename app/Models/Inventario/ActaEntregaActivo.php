<?php

namespace App\Models\Inventario;

use App\Models\Clientes\EmpresaCliente;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActaEntregaActivo extends Model
{
    protected $table = 'actas_entrega_activos';
    protected $fillable = ['fecha_entrega', 'responsable', 'acta_firmada', 'ciudad', 'centro_productivo', 'usuario_creacion_id', 'empresa_cliente_id'];
    protected function casts(): array { return ['fecha_entrega' => 'date']; }

    public function usuarioCreacion(): BelongsTo { return $this->belongsTo(User::class, 'usuario_creacion_id'); }
    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
}
