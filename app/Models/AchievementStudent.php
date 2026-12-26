<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\Pivot;

class AchievementStudent extends Pivot
{
    protected $table = 'achievement_student';

    public $incrementing = true;

    protected $fillable = ['achievement_id', 'student_id', 'role', 'experience', 'experience_paraphrased', 'reflection'];

    public function achievement(): BelongsTo
    {
        return $this->belongsTo(Achievement::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class, 'achievement_student_skill', 'achievement_student_id', 'skill_id')->withTimestamps();
    }
}
