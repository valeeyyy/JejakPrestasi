<?php

namespace App\Policies;

use App\Models\Achievement;
use App\Models\User;

class AchievementPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->student !== null;
    }

    public function create(User $user): bool
    {
        return $user->student !== null;
    }

    public function view(User $user, Achievement $achievement): bool
    {
        return $user->isAdmin() || $this->isMember($user, $achievement);
    }

    public function update(User $user, Achievement $achievement): bool
    {
        return $this->isMember($user, $achievement) && $achievement->isEditable();
    }

    public function delete(User $user, Achievement $achievement): bool
    {
        return $achievement->created_by === $user->id && $achievement->isEditable();
    }

    public function review(User $user): bool
    {
        return $user->isAdmin();
    }

    public function verify(User $user, Achievement $achievement): bool
    {
        return $user->isAdmin() && $achievement->status === 'pending';
    }

    private function isMember(User $user, Achievement $achievement): bool
    {
        return $user->student !== null
            && $achievement->students()->whereKey($user->student->id)->exists();
    }
}
