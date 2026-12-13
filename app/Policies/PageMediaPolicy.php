<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\PageMedia;
use App\Models\User;

class PageMediaPolicy
{
    public function delete(User $user, PageMedia $media): bool
    {
        return $user->id === $media->user_id || $user->isAdmin();
    }
}
