<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Achievement extends Model
{
    use HasFactory;

    public const STATUSES = ['pending', 'revision', 'approved', 'rejected'];

    protected $fillable = [
        'competition_id', 'created_by', 'updated_by', 'verified_by',
        'description', 'status', 'verification_note', 'verified_at',
    ];

    protected function casts(): array
    {
        return ['verified_at' => 'datetime'];
    }

    public function competition(): BelongsTo
    {
        return $this->belongsTo(Competition::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function placements(): BelongsToMany
    {
        return $this->belongsToMany(Placement::class)->withPivot('title_detail')->withTimestamps();
    }

    public function lecturers(): BelongsToMany
    {
        return $this->belongsToMany(Lecturer::class)
            ->withPivot('advisor_order')
            ->withTimestamps()
            ->orderByPivot('advisor_order');
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class)
            ->using(AchievementStudent::class)
            ->withPivot(['id', 'role', 'experience', 'experience_paraphrased', 'reflection'])
            ->withTimestamps();
    }

    public function members(): HasMany
    {
        return $this->hasMany(AchievementStudent::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function scopeStatus(Builder $query, ?string $status): Builder
    {
        return $status ? $query->where('status', $status) : $query;
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', 'approved');
    }

    public function scopeOwnedBy(Builder $query, Student $student): Builder
    {
        return $query->whereHas('students', fn (Builder $q) => $q->whereKey($student->id));
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        return $query->when($term, fn (Builder $q) => $q->where(fn (Builder $q) => $q
            ->whereHas('competition', fn (Builder $c) => $c->where('name', 'like', "%{$term}%"))
            ->orWhereHas('students.user', fn (Builder $u) => $u->where('name', 'like', "%{$term}%"))));
    }

    public function isEditable(): bool
    {
        return in_array($this->status, ['pending', 'revision'], true);
    }
}
