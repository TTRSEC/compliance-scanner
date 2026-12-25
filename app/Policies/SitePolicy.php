<?php

namespace App\Policies;

use App\Models\Site;
use App\Models\User;

/**
 * SitePolicy enforces per-user access rules.
 */
class SitePolicy
{
    public function view(User $user, Site $site): bool
    {
        return $site->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }
}
