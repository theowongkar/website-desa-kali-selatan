<?php

namespace App\Policies;

use App\Models\Resident;
use App\Models\User;

class ResidentPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['Super Admin', 'Admin'], true);
    }

    public function view(User $user, Resident $resident): bool
    {
        return in_array($user->role, ['Super Admin', 'Admin'], true);
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['Super Admin', 'Admin'], true);
    }

    public function update(User $user, Resident $resident): bool
    {
        return in_array($user->role, ['Super Admin', 'Admin'], true);
    }

    public function delete(User $user, Resident $resident): bool
    {
        return $user->role === 'Super Admin';
    }

    public function restore(User $user, Resident $resident): bool
    {
        return $user->role === 'Super Admin';
    }

    public function forceDelete(User $user, Resident $resident): bool
    {
        return $user->role === 'Super Admin';
    }
}
