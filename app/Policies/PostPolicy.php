<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['Super Admin', 'Admin', 'Operator'], true);
    }

    public function view(User $user, Post $post): bool
    {
        return in_array($user->role, ['Super Admin', 'Admin', 'Operator'], true);
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['Super Admin', 'Admin', 'Operator'], true);
    }

    public function update(User $user, Post $post): bool
    {
        return in_array($user->role, ['Super Admin', 'Admin', 'Operator'], true);
    }

    public function delete(User $user, Post $post): bool
    {
        return $user->role === 'Super Admin';
    }

    public function restore(User $user, Post $post): bool
    {
        return $user->role === 'Super Admin';
    }

    public function forceDelete(User $user, Post $post): bool
    {
        return $user->role === 'Super Admin';
    }
}
