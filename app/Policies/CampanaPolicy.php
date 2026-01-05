<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Campana;

class CampanaPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Campana $campana): bool
    {
        return in_array($user->rol, ['admin', 'gerente']) || $campana->responsable_id === $user->id;
    }

    public function create(User $user): bool
    {
        return in_array($user->rol, ['admin', 'gerente']);
    }

    public function update(User $user, Campana $campana): bool
    {
        return in_array($user->rol, ['admin', 'gerente']) || $campana->responsable_id === $user->id;
    }

    public function delete(User $user, Campana $campana): bool
    {
        return in_array($user->rol, ['admin', 'gerente']);
    }
}
