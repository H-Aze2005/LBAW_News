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

    public function update(User $authUser, Article $targetArticle): bool
    {
        return $authUser->id === $targetArticle->author_id || $authUser->isAdmin();
    }

    public function delete(User $authUser, User $targetArticle): bool
    {
        return $authUser->id === $targetArticle->author_id || $authUser->isAdmin();
    }
}
