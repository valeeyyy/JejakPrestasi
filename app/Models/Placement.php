<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Placement extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'rank_order', 'is_winner'];

    protected function casts(): array
    {
        return ['is_winner' => 'boolean'];
    }
}
