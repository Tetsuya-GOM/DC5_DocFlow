<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Document $document): bool
    {
        return $user->isAdmin()
            || $document->submitted_by === $user->id
            || $document->approvalAssignments()->where('approver_id', $user->id)->exists();
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Document $document): bool
    {
        return $document->submitted_by === $user->id && $document->isDraft();
    }

    public function delete(User $user, Document $document): bool
    {
        return ($document->submitted_by === $user->id && $document->isDraft())
            || $user->isAdmin();
    }
}
