<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\ExperienceRequest;
use App\Models\Achievement;
use App\Models\AchievementStudent;
use App\Models\Skill;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ExperienceController extends Controller
{
    public function edit(Request $request, Achievement $achievement): View
    {
        $member = $this->member($request, $achievement);
        $member->load('skills');
        $achievement->load(['competition', 'placements']);

        return view('student.experience.edit', [
            'achievement' => $achievement,
            'member' => $member,
            'skills' => Skill::orderBy('name')->get(),
        ]);
    }

    public function update(ExperienceRequest $request, Achievement $achievement): RedirectResponse
    {
        $member = $this->member($request, $achievement);

        DB::transaction(function () use ($request, $member) {
            $member->update($request->safe()->only(['role', 'experience', 'experience_paraphrased', 'reflection']));

            $skillIds = collect($request->validated('skills', []))
                ->map(fn ($id) => (int) $id)
                ->merge($this->createNewSkills($request->validated('new_skills')))
                ->unique();
            $member->skills()->sync($skillIds);
        });

        return redirect()->route('student.achievements.show', $achievement)
            ->with('success', 'Pengalamanmu tersimpan. Data teman satu tim tidak berubah.');
    }

    private function member(Request $request, Achievement $achievement): AchievementStudent
    {
        $member = $achievement->members()->where('student_id', $request->user()->student?->id)->first();
        abort_unless($member, 403, 'Kamu bukan anggota prestasi ini.');
        Gate::authorize('update', $member);

        return $member;
    }

    private function createNewSkills(?string $names): array
    {
        return collect(explode(',', (string) $names))
            ->map(fn ($name) => trim($name))
            ->filter()
            ->map(fn ($name) => Skill::firstOrCreate(['name' => $name])->id)
            ->all();
    }
}
