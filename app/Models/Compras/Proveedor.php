<?php

namespace App\Models\Compras;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Proveedor extends Model
{
    protected $table = 'proveedores';
    protected $fillable = ['nombre', 'nit', 'telefono', 'direccion', 'regimen', 'forma_pago', 'plazo_entrega', 'plazo_pago'];

    public function productos(): HasMany { return $this->hasMany(Producto::class, 'proveedor_id'); }
    public function ordenes(): HasMany { return $this->hasMany(OrdenCompra::class, 'proveedor_id'); }
}
