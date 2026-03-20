<?php

namespace App\Policies;

use App\Models\Program;
use App\Models\User;

class ProgramPolicy
{
    public function update(User $user, Program $program): bool
    {
        // admin бол бүгд
        if ($user->role?->name === 'admin') return true;

        // teacher бол зөвхөн өөрийн department-ийн program
        if ($user->role?->name === 'teacher') {
            return $user->department_id && $user->department_id == $program->department_id;
        }

        return false;
    }

    public function delete(User $user, Program $program): bool
    {
        if ($user->role?->name === 'admin') return true;

        if ($user->role?->name === 'teacher') {
            return $user->department_id && $user->department_id == $program->department_id;
        }

        return false;
    }

    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Program $program): bool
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


    public function restore(User $user, Program $program): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Program $program): bool
    {
        return false;
    }
}
