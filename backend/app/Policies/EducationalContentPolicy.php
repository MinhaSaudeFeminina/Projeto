<?php

namespace App\Policies;

use App\Models\AdminRole;
use App\Models\EducationalContent;
use App\Models\User;

class EducationalContentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyAdminRole([AdminRole::AUTHOR, AdminRole::REVIEWER, AdminRole::ADMIN]);
    }

    public function view(User $user, EducationalContent $content): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyAdminRole([AdminRole::AUTHOR, AdminRole::REVIEWER, AdminRole::ADMIN]);
    }

    public function update(User $user, EducationalContent $content): bool
    {
        if ($user->hasAdminRole(AdminRole::ADMIN)) {
            return $content->status !== EducationalContent::ARCHIVED;
        }

        return $user->hasAnyAdminRole([AdminRole::AUTHOR, AdminRole::REVIEWER])
            && $content->author_id === $user->id
            && $content->status === EducationalContent::DRAFT;
    }

    public function submit(User $user, EducationalContent $content): bool
    {
        return $content->status === EducationalContent::DRAFT
            && $user->hasAdminRole(AdminRole::AUTHOR)
            && $content->author_id === $user->id;
    }

    public function review(User $user, EducationalContent $content): bool
    {
        return $content->status === EducationalContent::IN_REVIEW
            && $user->hasAnyAdminRole([AdminRole::REVIEWER, AdminRole::ADMIN]);
    }

    public function approve(User $user, EducationalContent $content): bool
    {
        return in_array($content->status, [EducationalContent::DRAFT, EducationalContent::IN_REVIEW], true)
            && $user->hasAnyAdminRole([AdminRole::REVIEWER, AdminRole::ADMIN]);
    }

    public function publish(User $user, EducationalContent $content): bool
    {
        if ($content->status !== EducationalContent::APPROVED
            || $content->approved_by === null
            || $content->approved_at === null) {
            return false;
        }

        if ($user->hasAnyAdminRole([AdminRole::REVIEWER, AdminRole::ADMIN])) {
            return true;
        }

        return $user->hasAdminRole(AdminRole::AUTHOR)
            && $content->author_id === $user->id
            && $content->submitted_by === $user->id
            && $content->submitted_at !== null
            && $content->reviewed_by === $content->approved_by
            && $content->reviewed_at !== null
            && $content->approved_by !== $user->id;
    }

    public function archive(User $user, EducationalContent $content): bool
    {
        return $content->status === EducationalContent::PUBLISHED
            && $user->hasAdminRole(AdminRole::ADMIN);
    }

    public function viewAudit(User $user, EducationalContent $content): bool
    {
        return $user->hasAnyAdminRole([AdminRole::REVIEWER, AdminRole::ADMIN])
            || ($user->hasAdminRole(AdminRole::AUTHOR) && $content->author_id === $user->id);
    }
}
