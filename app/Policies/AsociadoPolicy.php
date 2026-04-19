<?php

namespace App\Policies;

use App\Models\Clientes\Asociado;
use App\Models\User;

class AsociadoPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyPermission(['clientes.ver']);
    }

    public function view(User $user, Asociado $asociado): bool
    {
        return $user->hasAnyPermission(['clientes.ver']);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyPermission(['clientes.crear']);
    }

    public function update(User $user, Asociado $asociado): bool
    {
        return $user->hasAnyPermission(['clientes.editar']);
    }

    public function delete(User $user, Asociado $asociado): bool
    {
        return $user->hasAnyPermission(['clientes.eliminar']);
    }

    public function verify(User $user): bool
    {
        return $user->hasAnyPermission(['clientes.verificar']);
    }

    public function export(User $user): bool
    {
        return $user->hasAnyPermission(['clientes.exportar']);
    }
}
