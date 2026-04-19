<?php

namespace App\Models\ZonaTrabajador;

use App\Models\Clientes\EmpresaCliente;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Competencia360 extends Model
{
    protected $table = 'competencias_360';
    protected $fillable = ['nombre', 'empresa_cliente_id', 'form_360_id'];

    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function form360(): BelongsTo { return $this->belongsTo(Form360::class, 'form_360_id'); }
    public function preguntas(): HasMany { return $this->hasMany(Pregunta360::class, 'competencia_360_id'); }
}
