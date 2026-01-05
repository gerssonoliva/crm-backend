<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Lead;

class LeadPolicy
{
    /**
     * Determinar si el usuario puede ver cualquier lead
     */
    public function viewAny(User $user): bool
    {
        return true; // Todos pueden ver leads
    }

    /**
     * Determinar si el usuario puede ver un lead específico
     */
    public function view(User $user, Lead $lead): bool
    {
        // El usuario puede ver si es admin, gerente, o si es el asignado
        return in_array($user->rol, ['admin', 'gerente']) || $lead->usuario_asignado_id === $user->id;
    }

    /**
     * Determinar si el usuario puede crear leads
     */
    public function create(User $user): bool
    {
        return $user->activo;
    }

    /**
     * Determinar si el usuario puede actualizar el lead
     */
    public function update(User $user, Lead $lead): bool
    {
        return in_array($user->rol, ['admin', 'gerente']) || $lead->usuario_asignado_id === $user->id;
    }

    /**
     * Determinar si el usuario puede eliminar el lead
     */
    public function delete(User $user, Lead $lead): bool
    {
        return in_array($user->rol, ['admin', 'gerente']);
    }

    /**
     * Determinar si el usuario puede convertir el lead
     */
    public function convertir(User $user, Lead $lead): bool
    {
        return in_array($user->rol, ['admin', 'gerente', 'vendedor']) && $lead->usuario_asignado_id === $user->id;
    }
}
