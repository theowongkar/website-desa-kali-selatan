<?php

namespace App\Policies;

use App\Models\User;
use App\Models\VillageProfile;

class VillageProfilePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['Super Admin', 'Admin', 'Operator'], true);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, VillageProfile $villageProfile): bool
    {
        return in_array($user->role, ['Super Admin', 'Admin', 'Operator'], true);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, VillageProfile $villageProfile): bool
    {
        return $user->role === 'Super Admin';
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, VillageProfile $villageProfile): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, VillageProfile $villageProfile): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, VillageProfile $villageProfile): bool
    {
        return false;
    }
}
