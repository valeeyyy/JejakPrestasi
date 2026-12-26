<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Lecturer extends Model
{
    use HasFactory;

    protected $fillable = ['study_program_id', 'front_title', 'name', 'back_title'];

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function achievements(): BelongsToMany
    {
        return $this->belongsToMany(Achievement::class)->withPivot('advisor_order')->withTimestamps();
    }

    public function getFullNameAttribute(): string
    {
        $name = trim(($this->front_title ? $this->front_title.' ' : '').$this->name);

        return $this->back_title ? $name.', '.$this->back_title : $name;
    }
}
