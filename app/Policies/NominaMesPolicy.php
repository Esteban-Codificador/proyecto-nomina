<?php

namespace App\Policies;

use App\Models\Nomina\NominaMes;
use App\Models\User;

class NominaMesPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyPermission(['nomina.ver']);
    }

    public function view(User $user, NominaMes $nominaMes): bool
    {
        return $user->hasAnyPermission(['nomina.ver']);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyPermission(['nomina.crear']);
    }

    public function update(User $user, NominaMes $nominaMes): bool
    {
        return $user->hasAnyPermission(['nomina.editar']);
    }

    public function compilar(User $user, NominaMes $nominaMes): bool
    {
        return $user->hasAnyPermission(['nomina.crear', 'nomina.editar']);
    }

    public function cerrarPeriodo(User $user): bool
    {
        return $user->hasAnyPermission(['nomina.cerrar_periodo']);
    }

    public function enviarDesprendibles(User $user): bool
    {
        return $user->hasAnyPermission(['nomina.desprendibles']);
    }
}
