<?php

namespace App\Models\Compras;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Producto extends Model
{
    protected $fillable = ['nombre', 'valor', 'proveedor_id', 'tipo_producto_id', 'usuario_id'];

    public function proveedor(): BelongsTo { return $this->belongsTo(Proveedor::class); }
    public function tipoProducto(): BelongsTo { return $this->belongsTo(TipoProducto::class); }
    public function usuario(): BelongsTo { return $this->belongsTo(User::class, 'usuario_id'); }
}
