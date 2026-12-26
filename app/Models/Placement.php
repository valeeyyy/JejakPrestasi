<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Placement extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'rank_order', 'is_winner'];

    protected function casts(): array
    {
        return ['is_winner' => 'boolean'];
    }

    public function achievements(): BelongsToMany
    {
        return $this->belongsToMany(Achievement::class)->withPivot('title_detail')->withTimestamps();
    }
}
