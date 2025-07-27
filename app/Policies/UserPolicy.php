<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $auth_user): bool
    {
        return $auth_user->can('view users');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $auth_user, User $user): bool
    {
        return $auth_user->can('view users');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $auth_user): bool
    {
        return $auth_user->can('create users');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $auth_user, User $user): bool
    {
        return $auth_user->can('update users');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $auth_user, User $user): bool
    {
        return $auth_user->can('delete users');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $auth_user, User $user): bool
    {
        return $auth_user->can('restore users');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $auth_user, User $user): bool
    {
        return $auth_user->can('force delete users');
    }
}
