<?php

namespace App\Models\Contabilidad;

use App\Models\Admin\Puc;
use App\Models\Clientes\EmpresaCliente;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PerfilContable extends Model
{
    protected $table = 'perfiles_contables';
    protected $fillable = ['nombre', 'centro_costos', 'sub_centro_costos', 'puc_id', 'empresa_cliente_id'];

    public function puc(): BelongsTo { return $this->belongsTo(Puc::class); }
    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function distribuciones(): HasMany { return $this->hasMany(DistribucionGasto::class, 'perfil_contable_id'); }
}
