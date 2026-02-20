<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    /**
     * Determine whether the user can update or delete the post.
     * Only the post author can modify/delete the post.
     */
    public function modify(User $user, Post $post): bool
    {
        return $user->id === $post->user_id;
    }
}
