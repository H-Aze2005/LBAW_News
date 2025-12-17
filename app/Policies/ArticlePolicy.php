<?php

namespace App\Policies;

use App\Models\Article;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Auth;

class ArticlePolicy
{

    public function __construct() {
    
    }

    public function create(): bool
    {
        return Auth::check();
    }

    public function update(User $user, Article $article): bool
    {
        return ((auth()->id() === $user->id) || auth()->user()->isAdmin());
    }

    public function delete(User $user, Article $article): bool
    {
        return ((auth()->id() === $user->id) || auth()->user()->isAdmin());
    }
}
