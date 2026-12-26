<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AchievementController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Achievement::class);

        $student = $request->user()->student;

        $achievements = Achievement::ownedBy($student)
            ->status($request->query('status'))
            ->with(['competition.level', 'placements'])
            ->latest()
            ->paginate(8)
            ->withQueryString();

        $counts = Achievement::ownedBy($student)->pluck('status')->countBy();

        return view('student.achievements.index', compact('achievements', 'counts'));
    }

    public function show(Achievement $achievement): View
    {
        Gate::authorize('view', $achievement);

        $achievement->load(['competition.level', 'competition.category', 'placements', 'lecturers', 'students.user', 'documents', 'creator', 'editor']);

        return view('student.achievements.show', compact('achievement'));
    }
}
