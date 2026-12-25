<?php

namespace App\Policies;

use App\Models\GeneratedDocument;
use App\Models\User;

/**
 * GeneratedDocumentPolicy enforces per-user access rules.
 */
class GeneratedDocumentPolicy
{
    public function view(User $user, GeneratedDocument $document): bool
    {
        return $document->site?->user_id === $user->id;
    }
}
