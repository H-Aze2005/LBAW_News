<?php

namespace App\Policies;

use App\Models\Article;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Auth;

class UserPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function create(User $user): bool
    {
        return Auth::check();
    }

    public function update(User $user): bool
    {
        return Auth::check()->id === $user->id;
    }

    public function delete(User $user): bool
    {
        return auth()->id() === $user->id; // is admin needed
    }
}
