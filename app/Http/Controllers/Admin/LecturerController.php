<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lecturer;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LecturerController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search', '');
        $items = Lecturer::with('studyProgram')->where('name', 'like', '%'.$search.'%')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.master.index', [
            'title' => 'Dosen Pembimbing',
            'route' => 'admin.lecturers',
            'items' => $items,
            'columns' => ['full_name' => 'Nama dan gelar', 'studyProgram.name' => 'Prodi'],
        ]);
    }

    public function create(): View
    {
        return view('admin.master.form', $this->formData(new Lecturer));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        Lecturer::create($data);

        return redirect()->route('admin.lecturers.index')->with('success', 'Dosen Pembimbing berhasil ditambahkan.');
    }

    public function edit(Lecturer $lecturer): View
    {
        return view('admin.master.form', $this->formData($lecturer));
    }

    public function update(Request $request, Lecturer $lecturer): RedirectResponse
    {
        $data = $request->validate($this->rules($lecturer->id));
        $lecturer->update($data);

        return redirect()->route('admin.lecturers.index')->with('success', 'Dosen Pembimbing berhasil diperbarui.');
    }

    public function destroy(Lecturer $lecturer): RedirectResponse
    {
        if ($lecturer->achievements()->exists()) {
            return back()->with('error', 'Dosen Pembimbing ini masih tercatat sebagai pembimbing prestasi, jadi tidak bisa dihapus.');
        }

        $lecturer->delete();

        return redirect()->route('admin.lecturers.index')->with('success', 'Dosen Pembimbing berhasil dihapus.');
    }

    private function rules(?int $id = null): array
    {
        return [
            'front_title' => 'nullable|string|max:30',
            'name' => 'required|string|max:255',
            'back_title' => 'nullable|string|max:50',
            'study_program_id' => 'required|exists:study_programs,id',
        ];
    }

    private function formData(Lecturer $item): array
    {
        return [
            'title' => 'Dosen Pembimbing',
            'route' => 'admin.lecturers',
            'item' => $item,
            'fields' => [
                'front_title' => ['label' => 'Gelar depan', 'type' => 'text', 'hint' => 'Kosongkan jika tidak ada, contoh Dr.'],
                'name' => ['label' => 'Nama tanpa gelar', 'type' => 'text', 'required' => true],
                'back_title' => ['label' => 'Gelar belakang', 'type' => 'text', 'hint' => 'Contoh S.Kom., M.T.'],
                'study_program_id' => ['label' => 'Prodi', 'type' => 'select', 'required' => true, 'options' => StudyProgram::orderBy('name')->pluck('name', 'id')],
            ],
        ];
    }
}
