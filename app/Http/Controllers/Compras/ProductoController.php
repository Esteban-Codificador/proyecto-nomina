<?php

namespace App\Http\Controllers\Compras;

use App\Http\Controllers\Controller;
use App\Http\Traits\CrudControllerTrait;
use App\Models\Compras\Proveedor;
use App\Models\Compras\TipoProducto;

class ProductoController extends Controller
{
    use CrudControllerTrait;

    protected string $model = \App\Models\Compras\Producto::class;
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'compras.productos';
    protected string $title = 'Producto';
    protected array $searchFields = ['nombre'];

    protected function tableHeaders(): array
    {
        return [
            ['label' => 'Nombre', 'key' => 'nombre', 'sortable' => true],
            ['label' => 'Valor', 'key' => 'valor'],
            ['label' => 'Proveedor', 'key' => 'proveedor.nombre'],
            ['label' => 'Tipo', 'key' => 'tipo_producto.nombre'],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Nombre', 'name' => 'nombre', 'type' => 'text', 'required' => true, 'span' => 'sm:col-span-4'],
            ['label' => 'Valor', 'name' => 'valor', 'type' => 'number', 'span' => 'sm:col-span-2'],
            ['label' => 'Proveedor', 'name' => 'proveedor_id', 'type' => 'select', 'span' => 'sm:col-span-3', 'options_key' => 'proveedores'],
            ['label' => 'Tipo Producto', 'name' => 'tipo_producto_id', 'type' => 'select', 'span' => 'sm:col-span-3', 'options_key' => 'tipos_producto'],
        ];
    }

    protected function formExtras(): array
    {
        return [
            'proveedores' => Proveedor::orderBy('nombre')->get(),
            'tipos_producto' => TipoProducto::orderBy('nombre')->get(),
        ];
    }

    protected function validationRules(mixed $id = null): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'valor' => ['nullable', 'numeric', 'min:0'],
            'proveedor_id' => ['nullable', 'exists:proveedores,id'],
            'tipo_producto_id' => ['nullable', 'exists:tipos_producto,id'],
        ];
    }
}
