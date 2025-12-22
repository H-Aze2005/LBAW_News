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
        return $authUser->id === $targetArticle->author_id;
    }

    public function delete(User $user, Article $article): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
    
        if ($user->id !== $article->author_id) {
            return false;
        }
    
        $hasReactions = $article->reactions()
            ->whereIn('type', ['upvote', 'downvote'])
            ->count() > 0;
            
        $hasComments = $article->comments()->where('status', '!=', 'deleted')->count() > 0;
        
        return !$hasReactions && !$hasComments;
    }
}
