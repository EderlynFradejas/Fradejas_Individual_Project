<?php

namespace App\Policies\V1;

use App\Models\Employee;
use App\Models\User;
use App\Permissions\V1\Abilities;
use Illuminate\Auth\Access\Response;

class EmployeePolicy
{
    public function store(User $user): bool
    {
        return $user->tokenCan(Abilities::CREATE_EMPLOYEE)
            || $user->tokenCan(Abilities::CREATE_ANY_EMPLOYEE);
    }

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Employee $employee): bool
    {
        return false;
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
    public function update(User $user, Employee $employee): bool
    {
        return $user->id === $employee->user_id;

        if ($user->tokenCan(Abilities::UPDATE_ANY_EMPLOYEE)) {
            return true;
        }
        if ($user->tokenCan(Abilities::UPDATE_OWN_EMPLOYEE) && $user->id === $employee->user_id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Employee $employee): bool
    {
        if ($user->tokenCan(Abilities::DELETE_EMPLOYEE) || $user->tokenCan(Abilities::DELETE_ANY_EMPLOYEE)) {
            return true;
        }

        if ($user->tokenCan(Abilities::DELETE_OWN_EMPLOYEE) && $user->id === $employee->user_id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Employee $employee): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Employee $employee): bool
    {
        return false;
    }
}
