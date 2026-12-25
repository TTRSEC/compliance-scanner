<?php

namespace App\Policies;

use App\Models\Scan;
use App\Models\User;

/**
 * ScanPolicy enforces per-user access rules.
 */
class ScanPolicy
{
    public function view(User $user, Scan $scan): bool
    {
        return $scan->site?->user_id === $user->id;
    }
}
