<?php

namespace App\Models\ZonaTrabajador;

use App\Models\Clientes\EmpresaCliente;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DesempenioInterventoria extends Model
{
    protected $table = 'desempenio_interventoria';
    protected $fillable = ['periodo', 'observacion', 'fecha', 'empresa_cliente_id', 'interventor_id'];

    protected function casts(): array
    {
        return ['fecha' => 'date'];
    }

    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function interventor(): BelongsTo { return $this->belongsTo(User::class, 'interventor_id'); }
}
