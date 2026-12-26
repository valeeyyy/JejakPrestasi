<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faculty;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search', '');
        $items = StudyProgram::with('faculty')->where('name', 'like', '%'.$search.'%')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.master.index', [
            'title' => 'Program Studi',
            'route' => 'admin.study-programs',
            'items' => $items,
            'columns' => ['name' => 'Nama prodi', 'degree' => 'Jenjang', 'faculty.name' => 'Fakultas'],
        ]);
    }

    public function create(): View
    {
        return view('admin.master.form', $this->formData(new StudyProgram));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        StudyProgram::create($data);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program Studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.master.form', $this->formData($studyProgram));
    }

    public function update(Request $request, StudyProgram $studyProgram): RedirectResponse
    {
        $data = $request->validate($this->rules($studyProgram->id));
        $studyProgram->update($data);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program Studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        if ($studyProgram->students()->exists()) {
            return back()->with('error', 'Program Studi ini masih dipakai oleh data mahasiswa, jadi tidak bisa dihapus.');
        }

        if ($studyProgram->lecturers()->exists()) {
            return back()->with('error', 'Program Studi ini masih dipakai oleh data dosen, jadi tidak bisa dihapus.');
        }

        $studyProgram->delete();

        return redirect()->route('admin.study-programs.index')->with('success', 'Program Studi berhasil dihapus.');
    }

    private function rules(?int $id = null): array
    {
        $ignore = $id ? ','.$id : '';

        return [
            'name' => 'required|string|max:255|unique:study_programs,name'.$ignore,
            'degree' => 'required|in:D3,S1,S2',
            'faculty_id' => 'required|exists:faculties,id',
        ];
    }

    private function formData(StudyProgram $item): array
    {
        return [
            'title' => 'Program Studi',
            'route' => 'admin.study-programs',
            'item' => $item,
            'fields' => [
                'name' => ['label' => 'Nama prodi', 'type' => 'text', 'required' => true],
                'degree' => ['label' => 'Jenjang', 'type' => 'select', 'required' => true, 'options' => ['D3' => 'D3', 'S1' => 'S1', 'S2' => 'S2']],
                'faculty_id' => ['label' => 'Fakultas', 'type' => 'select', 'required' => true, 'options' => Faculty::orderBy('name')->pluck('name', 'id')],
            ],
        ];
    }
}
