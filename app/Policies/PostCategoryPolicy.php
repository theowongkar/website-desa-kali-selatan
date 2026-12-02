<?php

namespace App\Policies;

use App\Models\PostCategory;
use App\Models\User;

class PostCategoryPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['Super Admin', 'Admin', 'Operator'], true);
    }

    public function view(User $user, PostCategory $postCategory): bool
    {
        return in_array($user->role, ['Super Admin', 'Admin', 'Operator'], true);
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['Super Admin', 'Admin', 'Operator'], true);
    }

    public function update(User $user, PostCategory $postCategory): bool
    {
        return in_array($user->role, ['Super Admin', 'Admin', 'Operator'], true);
    }

    public function delete(User $user, PostCategory $postCategory): bool
    {
        return $user->role === 'Super Admin';
    }

    public function restore(User $user, PostCategory $postCategory): bool
    {
        return $user->role === 'Super Admin';
    }

    public function forceDelete(User $user, PostCategory $postCategory): bool
    {
        return $user->role === 'Super Admin';
    }
}
