<?php

namespace App\Models\ZonaTrabajador;

use App\Models\Clientes\Asociado;
use App\Models\Clientes\EmpresaCliente;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Desempenio extends Model
{
    protected $table = 'desempenio';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'fecha_evaluacion' => 'date', 'fecha_compromiso' => 'date',
            'de_acuerdo' => 'boolean', 'revisado' => 'boolean',
            'criterios_detalle' => 'array',
        ];
    }

    public function asociado(): BelongsTo { return $this->belongsTo(Asociado::class); }
    public function evaluadorUno(): BelongsTo { return $this->belongsTo(Asociado::class, 'evaluador_uno_id'); }
    public function evaluadorDos(): BelongsTo { return $this->belongsTo(Asociado::class, 'evaluador_dos_id'); }
    public function usuarioCreacion(): BelongsTo { return $this->belongsTo(User::class, 'usuario_creacion_id'); }
    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function interventor(): BelongsTo { return $this->belongsTo(User::class, 'interventor_id'); }
}
