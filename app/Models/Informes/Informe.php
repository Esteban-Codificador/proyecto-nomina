<?php

namespace App\Models\Informes;

use App\Models\Clientes\EmpresaCliente;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Informe extends Model
{
    protected $fillable = ['nombre', 'tabla', 'primario', 'adicionales', 'checkbox', 'checkbox_text', 'empresa_cliente_id'];
    protected function casts(): array { return ['checkbox' => 'boolean']; }

    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function campos(): HasMany { return $this->hasMany(InformeCampo::class); }
    public function condiciones(): HasMany { return $this->hasMany(InformeCondicion::class); }
    public function botones(): HasMany { return $this->hasMany(InformeBoton::class); }
    public function joins(): HasMany { return $this->hasMany(InformeJoin::class); }
}
