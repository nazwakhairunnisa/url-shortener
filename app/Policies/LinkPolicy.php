<?php

namespace App\Policies;

use App\Models\Link;
use App\Models\User;

class LinkPolicy
{
    public function toggle(User $user, Link $link): bool
    {
        return $link->user_id === $user->id && ! $link->disabled_by_admin;
    }

    public function delete(User $user, Link $link): bool
    {
        return $link->user_id === $user->id;
    }
}