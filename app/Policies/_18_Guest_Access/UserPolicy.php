<?php

namespace App\Policies\_18_Guest_Access;

use App\Models\User;

class UserPolicy
{

    public function viewAny(User $user): bool
    {
        return true;
    }


    public function view(User $user, User $model): bool
    {
        return $user->id == $model->id;
    }


    public function create(?User $user): bool
    {
        return $user == null;
    }


    public function update(User $user, User $model): bool
    {
        return $user->id == $model->id;
    }


    public function delete(User $user, User $model): bool
    {
        return $user->id == $model->id;
    }


    public function restore(User $user, User $model): bool
    {
        return $user->id == $model->id;
    }


    public function forceDelete(User $user, User $model): bool
    {
        return $user->id == $model->id;
    }
}
