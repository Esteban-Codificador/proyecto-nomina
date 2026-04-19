<?php

namespace App\Models\ZonaTrabajador;

use App\Models\Clientes\EmpresaCliente;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pregunta360 extends Model
{
    protected $table = 'preguntas_360';
    protected $fillable = ['pregunta', 'fecha_creacion', 'competencia_360_id', 'empresa_cliente_id', 'usuario_creacion_id'];

    public function competencia(): BelongsTo { return $this->belongsTo(Competencia360::class, 'competencia_360_id'); }
    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function usuarioCreacion(): BelongsTo { return $this->belongsTo(User::class, 'usuario_creacion_id'); }
}
