<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class VerificationController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('review', Achievement::class);

        $status = $request->query('status', 'pending');
        $search = $request->query('search', '');

        $achievements = Achievement::query()
            ->when($status !== 'all', fn ($q) => $q->status($status))
            ->search($search)
            ->with(['competition.level', 'placements', 'students.user', 'creator'])
            ->oldest()
            ->paginate(10)
            ->withQueryString();

        $counts = Achievement::pluck('status')->countBy();

        return view('admin.verifications.index', compact('achievements', 'counts', 'status', 'search'));
    }

    public function show(Achievement $achievement): View
    {
        Gate::authorize('review', Achievement::class);

        $achievement->load(['competition.level', 'competition.category', 'placements', 'lecturers', 'students.user', 'students.studyProgram', 'documents', 'creator', 'verifier']);

        return view('admin.verifications.show', compact('achievement'));
    }
}
