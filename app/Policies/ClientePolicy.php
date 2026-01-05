<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Cliente;

class ClientePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Cliente $cliente): bool
    {
        return in_array($user->rol, ['admin', 'gerente']) || $cliente->usuario_asignado_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->activo;
    }

    public function update(User $user, Cliente $cliente): bool
    {
        return in_array($user->rol, ['admin', 'gerente']) || $cliente->usuario_asignado_id === $user->id;
    }

    public function delete(User $user, Cliente $cliente): bool
    {
        return in_array($user->rol, ['admin', 'gerente']);
    }
}
