<?php

namespace App\Policies;

use App\Models\Nomina\Liquidacion;
use App\Models\User;

class LiquidacionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyPermission(['nomina.ver']);
    }

    public function view(User $user, Liquidacion $liquidacion): bool
    {
        return $user->hasAnyPermission(['nomina.ver']);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyPermission(['nomina.crear', 'nomina.liquidar']);
    }

    public function update(User $user, Liquidacion $liquidacion): bool
    {
        if ($liquidacion->pagada) {
            return false;
        }

        return $user->hasAnyPermission(['nomina.editar', 'nomina.liquidar']);
    }

    public function delete(User $user, Liquidacion $liquidacion): bool
    {
        return !$liquidacion->pagada && $user->hasAnyPermission(['nomina.eliminar']);
    }

    public function aprobar(User $user, Liquidacion $liquidacion): bool
    {
        return !$liquidacion->verificado && $user->hasAnyPermission(['nomina.liquidar']);
    }

    public function contabilizar(User $user, Liquidacion $liquidacion): bool
    {
        return $liquidacion->verificado
            && !$liquidacion->fecha_contabilizacion
            && $user->hasAnyPermission(['nomina.liquidar']);
    }

    public function pagar(User $user, Liquidacion $liquidacion): bool
    {
        return $liquidacion->fecha_contabilizacion
            && !$liquidacion->pagada
            && $user->hasAnyPermission(['nomina.liquidar']);
    }

    public function desaprobar(User $user, Liquidacion $liquidacion): bool
    {
        return $liquidacion->verificado
            && !$liquidacion->pagada
            && $user->hasAnyPermission(['nomina.liquidar']);
    }
}
