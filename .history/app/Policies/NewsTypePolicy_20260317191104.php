<?php

namespace App\Policies;

use App\Models\NewsType;
use App\Models\User;

class NewsTypePolicy
{
    public function update(User $user, NewsType $newsType): bool
    {
        if ($user->role?->name === 'admin') {
            return true;
        }

        return $user->role?->name === 'teacher'
            && $user->department_id === $newsType->department_id;
    }

    public function delete(User $user, NewsType $newsType): bool
    {
        if ($user->role?->name === 'admin') {
            return true;
        }

        return $user->role?->name === 'teacher'
            && $user->department_id === $newsType->department_id;
    }
}