<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Auth;


class CommentPolicy
{
    public function create(User $user): bool
    {
        return $user !== null;
    }

    public function update(User $user, Comment $comment): bool
    {
        return $user->id === $comment->user_id;
    }

    public function delete(User $user, Comment $comment): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
    
        if ($user->id !== $comment->user_id) {
            return false;
        }
    
        $hasReactions = $comment->reactions()
            ->whereIn('type', ['upvote', 'downvote'])
            ->count() > 0;
            
        $hasReplies = Comment::where('parent_comment_id', $comment->id)->exists();
    
        return !$hasReactions && !$hasReplies;
    }
    
}