<?php

namespace App\Models\Compras;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetalleOrdenCompra extends Model
{
    protected $table = 'detalle_ordenes_compra';
    protected $fillable = ['cantidad', 'valor', 'iva', 'valor_total', 'proveedor_id', 'producto_id', 'orden_compra_id'];

    public function proveedor(): BelongsTo { return $this->belongsTo(Proveedor::class); }
    public function producto(): BelongsTo { return $this->belongsTo(Producto::class); }
    public function ordenCompra(): BelongsTo { return $this->belongsTo(OrdenCompra::class); }
}
