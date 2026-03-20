<?php

namespace App\Policies;

use App\Models\News;
use App\Models\User;

class NewsPolicy
{
    public function update(User $user, News $news): bool
    {
        if ($user->role?->name === 'admin') {
            return true;
        }

        return $user->role?->name === 'teacher'
            && $user->department_id === $news->department_id;
    }

    public function delete(User $user, News $news): bool
    {
        if ($user->role?->name === 'admin') {
            return true;
        }

        return $user->role?->name === 'teacher'
            && $user->department_id === $news->department_id;
    }
}