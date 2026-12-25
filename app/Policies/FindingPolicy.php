<?php

namespace App\Policies;

use App\Models\Finding;
use App\Models\User;

/**
 * FindingPolicy enforces per-user access rules.
 */
class FindingPolicy
{
    public function view(User $user, Finding $finding): bool
    {
        return $finding->scan?->site?->user_id === $user->id;
    }
}
