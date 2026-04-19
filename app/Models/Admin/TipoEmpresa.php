<?php

namespace App\Models\Admin;

use App\Models\Clientes\EmpresaCliente;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Empresa padre / Asociación.
 *
 * Nivel 1 de la jerarquía: Empresa → Proyecto (EmpresaCliente) → Contrato (ContratoEmpresa)
 */
class TipoEmpresa extends Model
{
    protected $table = 'tipos_empresa';

    protected $fillable = [
        'sigla', 'nombre', 'nit', 'digito_verificacion', 'razon_social',
        'representante_legal', 'direccion', 'telefono', 'programa_contable', 'activo',
    ];

    protected function casts(): array
    {
        return ['activo' => 'boolean'];
    }

    public function proyectos(): HasMany
    {
        return $this->hasMany(EmpresaCliente::class, 'tipo_empresa_id');
    }

    public function getNombreCompletoAttribute(): string
    {
        return $this->sigla ? "{$this->sigla} - {$this->nombre}" : $this->nombre;
    }
}
