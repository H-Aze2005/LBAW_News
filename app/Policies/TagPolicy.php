<?php

namespace App\Policies;

use App\Models\Tag;
use App\Models\User;

class TagPolicy
{
    public function follow(User $user, Tag $tag): bool
    {
        return $user!== null; 
    }

    public function unfollow(User $user, Tag $tag): bool
    {
        return $user!== null;
    }

    public function proposeTopic(User $user): bool
    {
        return $user !== null;
    }
}
