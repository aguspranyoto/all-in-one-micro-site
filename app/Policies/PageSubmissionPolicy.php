<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\PageSubmission;
use App\Models\User;

class PageSubmissionPolicy
{
    public function update(User $user, PageSubmission $submission): bool
    {
        return $user->id === $submission->page->user_id || $user->isAdmin();
    }

    public function delete(User $user, PageSubmission $submission): bool
    {
        return $user->id === $submission->page->user_id || $user->isAdmin();
    }
}
