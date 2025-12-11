<?php

namespace App\Policies;

use App\Models\Report;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Auth;


class ReportPolicy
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

    public function delete(User $user): bool
    {
        return ((auth()->id() === $user->id) || auth()->user()->isAdmin());
    }

    public function update(User $user): bool
    {
        return auth()->user()->isAdmin();
    }
}
