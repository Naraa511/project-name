<?php

namespace App\Policies;

use App\Models\DepartmentMenu;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class DepartmentMenuPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role?->name, ['admin', 'teacher']);
    }

    public function view(User $user, DepartmentMenu $departmentMenu): bool
    {
        if ($user->role?->name === 'admin') {
            return true;
        }

        if ($user->role?->name === 'teacher') {
            return $user->department_id === $departmentMenu->department_id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return in_array($user->role?->name, ['admin', 'teacher']);
    }

    public function update(User $user, DepartmentMenu $departmentMenu): bool
    {
        if ($user->role?->name === 'admin') {
            return true;
        }

        if ($user->role?->name === 'teacher') {
            return $user->department_id === $departmentMenu->department_id;
        }

        return false;
    }

    public function delete(User $user, DepartmentMenu $departmentMenu): bool
    {
        if ($user->role?->name === 'admin') {
            return true;
        }

        if ($user->role?->name === 'teacher') {
            return $user->department_id === $departmentMenu->department_id;
        }

        return false;
    }
}
