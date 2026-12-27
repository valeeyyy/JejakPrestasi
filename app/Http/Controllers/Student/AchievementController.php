<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\AchievementRequest;
use App\Models\Achievement;
use App\Models\Competition;
use App\Models\CompetitionCategory;
use App\Models\Lecturer;
use App\Models\Level;
use App\Models\Placement;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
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

    public function create(): View
    {
        Gate::authorize('create', Achievement::class);

        return view('student.achievements.form', $this->formData(new Achievement));
    }

    public function store(AchievementRequest $request): RedirectResponse
    {
        $achievement = DB::transaction(function () use ($request) {
            $user = $request->user();
            $competition = Competition::create($this->competitionData($request));

            $achievement = $competition->achievements()->create([
                'created_by' => $user->id,
                'updated_by' => $user->id,
                'description' => $request->validated('description'),
                'status' => 'pending',
            ]);

            $this->syncRelations($achievement, $request);

            $members = [$user->student->id => ['role' => 'Ketua']];
            foreach ($request->validated('members', []) as $studentId) {
                $members[$studentId] = ['role' => 'Anggota'];
            }
            $achievement->students()->attach($members);

            $this->storeFiles($achievement, $request);

            return $achievement;
        });

        return redirect()->route('student.achievements.show', $achievement)
            ->with('success', 'Prestasi tersimpan dan menunggu verifikasi SA. Anggota tim otomatis terhubung.');
    }

    public function show(Achievement $achievement): View
    {
        Gate::authorize('view', $achievement);

        $achievement->load(['competition.level', 'competition.category', 'placements', 'lecturers', 'students.user', 'documents', 'creator', 'editor']);

        return view('student.achievements.show', compact('achievement'));
    }

    public function edit(Achievement $achievement): View
    {
        Gate::authorize('update', $achievement);

        return view('student.achievements.form', $this->formData($achievement->load(['competition', 'placements', 'lecturers', 'students', 'documents'])));
    }

    public function update(AchievementRequest $request, Achievement $achievement): RedirectResponse
    {
        Gate::authorize('update', $achievement);

        DB::transaction(function () use ($request, $achievement) {
            $achievement->competition->update($this->competitionData($request));

            $achievement->update([
                'description' => $request->validated('description'),
                'updated_by' => $request->user()->id,
                'status' => 'pending',
            ]);

            $this->syncRelations($achievement, $request);
            $this->syncMembers($achievement, $request);
            $this->storeFiles($achievement, $request);
        });

        return redirect()->route('student.achievements.show', $achievement)
            ->with('success', 'Perubahan tersimpan dan prestasi dikirim ulang untuk diverifikasi.');
    }

    public function destroy(Achievement $achievement): RedirectResponse
    {
        Gate::authorize('delete', $achievement);

        DB::transaction(function () use ($achievement) {
            Storage::disk('public')->delete($achievement->documents->pluck('file_path')->all());
            $competition = $achievement->competition;
            $achievement->delete();

            if (! $competition->achievements()->exists()) {
                $competition->delete();
            }
        });

        return redirect()->route('student.achievements.index')->with('success', 'Prestasi berhasil dihapus.');
    }

    private function formData(Achievement $achievement): array
    {
        $self = auth()->user()->student;

        return [
            'achievement' => $achievement,
            'levels' => Level::orderBy('sort_order')->pluck('name', 'id'),
            'categories' => CompetitionCategory::orderBy('name')->pluck('name', 'id'),
            'placements' => Placement::orderBy('rank_order')->get(),
            'lecturers' => Lecturer::orderBy('name')->get()->pluck('full_name', 'id'),
            'classmates' => Student::with(['user', 'studyProgram'])
                ->whereKeyNot($self->id)
                ->whereHas('user')
                ->get()
                ->sortBy('user.name'),
        ];
    }

    private function competitionData(AchievementRequest $request): array
    {
        return [
            'name' => $request->validated('competition_name'),
            'organizer' => $request->validated('organizer'),
            'level_id' => $request->validated('level_id'),
            'category_id' => $request->validated('category_id'),
            'start_date' => $request->validated('start_date'),
            'end_date' => $request->validated('end_date'),
        ];
    }

    private function syncRelations(Achievement $achievement, AchievementRequest $request): void
    {
        $detail = $request->validated('title_detail');
        $achievement->placements()->sync(
            collect($request->validated('placements'))->mapWithKeys(fn ($id) => [$id => ['title_detail' => $detail]])
        );

        $advisors = [];
        foreach ([1, 2] as $order) {
            if ($id = $request->validated("lecturer_{$order}")) {
                $advisors[$id] = ['advisor_order' => $order];
            }
        }
        $achievement->lecturers()->sync($advisors);
    }

    private function syncMembers(Achievement $achievement, AchievementRequest $request): void
    {
        $currentIds = $achievement->students()->pluck('students.id');
        $memberIds = collect($request->validated('members', []))
            ->push($achievement->creator->student->id, $request->user()->student->id)
            ->map(fn ($id) => (int) $id)
            ->unique();

        $achievement->students()->detach($currentIds->diff($memberIds));
        $achievement->students()->attach($memberIds->diff($currentIds), ['role' => 'Anggota']);
    }

    private function storeFiles(Achievement $achievement, AchievementRequest $request): void
    {
        if ($request->hasFile('certificate')) {
            $old = $achievement->documents()->where('type', 'certificate')->get();
            Storage::disk('public')->delete($old->pluck('file_path')->all());
            $old->each->delete();

            $achievement->documents()->create([
                'type' => 'certificate',
                'file_path' => $request->file('certificate')->store("achievements/{$achievement->id}", 'public'),
            ]);
        }

        foreach ($request->file('photos', []) as $photo) {
            $achievement->documents()->create([
                'type' => 'photo',
                'file_path' => $photo->store("achievements/{$achievement->id}", 'public'),
            ]);
        }
    }
}
