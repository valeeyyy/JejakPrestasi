<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Faculty;
use App\Models\Level;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('review', Achievement::class);

        $approved = Achievement::approved()->with(['competition', 'placements', 'students.studyProgram'])->get();
        $years = $approved->pluck('competition.end_date.year')->unique()->sortDesc()->values();
        $selectedYear = $years->first(fn ($year) => $year === $request->integer('year'));

        $achievements = $selectedYear
            ? $approved->where('competition.end_date.year', $selectedYear)
            : $approved;

        $total = $achievements->count();
        $winners = $achievements->filter(fn ($achievement) => $achievement->placements->contains('is_winner', true))->count();
        $firstPlaces = $achievements->filter(fn ($achievement) => $achievement->placements->contains('rank_order', 1))->count();

        return view('admin.dashboard', [
            'years' => $years,
            'selectedYear' => $selectedYear,
            'total' => $total,
            'winners' => $winners,
            'firstPlacePercentage' => $total > 0 ? round($firstPlaces / $total * 100, 1) : 0,
            'achievementsPerYear' => $approved->countBy('competition.end_date.year')->sortKeys(),
            'achievementsPerLevel' => $this->countPerLevel($achievements),
            'achievementsPerFaculty' => $this->countPerFaculty($achievements),
        ]);
    }

    private function countPerLevel(Collection $achievements): Collection
    {
        return Level::orderByDesc('sort_order')->get()->mapWithKeys(fn ($level) => [
            $level->name => $achievements->where('competition.level_id', $level->id)->count(),
        ]);
    }

    private function countPerFaculty(Collection $achievements): Collection
    {
        return Faculty::orderBy('id')->get()->mapWithKeys(fn ($faculty) => [
            $faculty->name => $achievements
                ->filter(fn ($achievement) => $achievement->students->contains('studyProgram.faculty_id', $faculty->id))
                ->count(),
        ]);
    }
}
