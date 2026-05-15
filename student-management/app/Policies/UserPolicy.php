<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'teacher']);
    }

    public function view(User $user, User $model): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        if ($user->role === 'teacher') {
            return true;
        }

        if ($user->role === 'student' && $user->id === $model->id) {
            return true;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function update(User $user, User $model): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        if ($user->role === 'teacher' && $model->role === 'student') {
            return true;
        }

        if ($user->role === 'student' && $user->id === $model->id) {
            return true;
        }

        return false;
    }

    public function delete(User $user, User $model): bool
    {
        return $user->role === 'admin' && $model->id !== $user->id;
    }

    public function enroll(User $user, User $model): bool
    {
        return in_array($user->role, ['admin', 'teacher']);
    }

    public function viewAttendance(User $user, User $model): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        if ($user->role === 'teacher') {
            return true;
        }

        if ($user->role === 'student' && $user->id === $model->id) {
            return true;
        }

        return false;
    }
}
