<?php

namespace App\Policies;

use App\Models\TopicProposal;
use App\Models\Tag;
use App\Models\User;


class TopicProposalPolicy
{

    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }


    public function approve(User $user, TopicProposal $proposal): bool
    {
        return $user->isAdmin();
    }


    public function reject(User $user, TopicProposal $proposal): bool
    {
        return $user->isAdmin();
    }


    public function deleteTag(User $user, Tag $tag): bool
    {
        return $user->isAdmin();
    }
}
