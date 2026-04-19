<?php

namespace App\Models\ZonaTrabajador;

use App\Models\Clientes\EmpresaCliente;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Form360 extends Model
{
    protected $table = 'forms_360';
    protected $fillable = ['nombre', 'fecha_creacion', 'activo', 'relacion', 'usuario_creacion_id', 'empresa_cliente_id'];

    protected function casts(): array
    {
        return ['fecha_creacion' => 'datetime', 'activo' => 'boolean'];
    }

    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function usuarioCreacion(): BelongsTo { return $this->belongsTo(User::class, 'usuario_creacion_id'); }
    public function competencias(): HasMany { return $this->hasMany(Competencia360::class, 'form_360_id'); }
}
