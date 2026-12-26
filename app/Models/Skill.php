<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Skill extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public function achievementStudents(): BelongsToMany
    {
        return $this->belongsToMany(AchievementStudent::class, 'achievement_student_skill', 'skill_id', 'achievement_student_id')->withTimestamps();
    }
}
