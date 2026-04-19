<?php

namespace App\Models\Compras;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrdenCompra extends Model
{
    protected $table = 'ordenes_compra';
    protected $guarded = ['id'];

    public function proveedor(): BelongsTo { return $this->belongsTo(Proveedor::class); }
    public function detalles(): HasMany { return $this->hasMany(DetalleOrdenCompra::class, 'orden_compra_id'); }
}
