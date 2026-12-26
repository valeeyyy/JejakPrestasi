<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faculty;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacultyController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search', '');
        $items = Faculty::where('name', 'like', '%'.$search.'%')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.master.index', [
            'title' => 'Fakultas',
            'route' => 'admin.faculties',
            'items' => $items,
            'columns' => ['code' => 'Kode', 'name' => 'Nama fakultas'],
        ]);
    }

    public function create(): View
    {
        return view('admin.master.form', $this->formData(new Faculty));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        Faculty::create($data);

        return redirect()->route('admin.faculties.index')->with('success', 'Fakultas berhasil ditambahkan.');
    }

    public function edit(Faculty $faculty): View
    {
        return view('admin.master.form', $this->formData($faculty));
    }

    public function update(Request $request, Faculty $faculty): RedirectResponse
    {
        $data = $request->validate($this->rules($faculty->id));
        $faculty->update($data);

        return redirect()->route('admin.faculties.index')->with('success', 'Fakultas berhasil diperbarui.');
    }

    public function destroy(Faculty $faculty): RedirectResponse
    {
        if ($faculty->studyPrograms()->exists()) {
            return back()->with('error', 'Fakultas ini masih dipakai oleh program studi, jadi tidak bisa dihapus.');
        }

        $faculty->delete();

        return redirect()->route('admin.faculties.index')->with('success', 'Fakultas berhasil dihapus.');
    }

    private function rules(?int $id = null): array
    {
        $ignore = $id ? ','.$id : '';

        return [
            'code' => 'required|string|max:20|unique:faculties,code'.$ignore,
            'name' => 'required|string|max:255|unique:faculties,name'.$ignore,
        ];
    }

    private function formData(Faculty $item): array
    {
        return [
            'title' => 'Fakultas',
            'route' => 'admin.faculties',
            'item' => $item,
            'fields' => [
                'code' => ['label' => 'Kode', 'type' => 'text', 'required' => true, 'hint' => 'Singkatan untuk label grafik, contoh SIF'],
                'name' => ['label' => 'Nama fakultas', 'type' => 'text', 'required' => true],
            ],
        ];
    }
}
