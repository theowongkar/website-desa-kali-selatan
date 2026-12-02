<?php

namespace App\Policies;

use App\Models\FamilyCard;
use App\Models\User;

class FamilyCardPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['Super Admin', 'Admin'], true);
    }

    public function view(User $user, FamilyCard $familyCard): bool
    {
        return in_array($user->role, ['Super Admin', 'Admin'], true);
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['Super Admin', 'Admin'], true);
    }

    public function update(User $user, FamilyCard $familyCard): bool
    {
        return in_array($user->role, ['Super Admin', 'Admin'], true);
    }

    public function delete(User $user, FamilyCard $familyCard): bool
    {
        return $user->role === 'Super Admin';
    }

    public function restore(User $user, FamilyCard $familyCard): bool
    {
        return $user->role === 'Super Admin';
    }

    public function forceDelete(User $user, FamilyCard $familyCard): bool
    {
        return $user->role === 'Super Admin';
    }
}
