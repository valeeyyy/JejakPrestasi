<?php

namespace App\Policies;

use App\Models\AchievementStudent;
use App\Models\User;

class AchievementStudentPolicy
{
    public function update(User $user, AchievementStudent $member): bool
    {
        return $user->student !== null && $member->student_id === $user->student->id;
    }
}
