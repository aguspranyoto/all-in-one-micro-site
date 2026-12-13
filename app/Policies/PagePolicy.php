<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Page;
use App\Models\User;

class PagePolicy
{
    public function view(User $user, Page $page): bool
    {
        return $user->id === $page->user_id || $user->isAdmin();
    }

    public function update(User $user, Page $page): bool
    {
        return $user->id === $page->user_id || $user->isAdmin();
    }

    public function delete(User $user, Page $page): bool
    {
        return $user->id === $page->user_id || $user->isAdmin();
    }
}
