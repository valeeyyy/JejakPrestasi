<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Level;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LevelController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search', '');
        $items = Level::where('name', 'like', '%'.$search.'%')
            ->orderBy('sort_order')
            ->paginate(10)
            ->withQueryString();

        return view('admin.master.index', [
            'title' => 'Tingkat Lomba',
            'route' => 'admin.levels',
            'items' => $items,
            'columns' => ['name' => 'Tingkat', 'sort_order' => 'Urutan'],
        ]);
    }

    public function create(): View
    {
        return view('admin.master.form', $this->formData(new Level));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        Level::create($data);

        return redirect()->route('admin.levels.index')->with('success', 'Tingkat Lomba berhasil ditambahkan.');
    }

    public function edit(Level $level): View
    {
        return view('admin.master.form', $this->formData($level));
    }

    public function update(Request $request, Level $level): RedirectResponse
    {
        $data = $request->validate($this->rules($level->id));
        $level->update($data);

        return redirect()->route('admin.levels.index')->with('success', 'Tingkat Lomba berhasil diperbarui.');
    }

    public function destroy(Level $level): RedirectResponse
    {
        if ($level->competitions()->exists()) {
            return back()->with('error', 'Tingkat Lomba ini masih dipakai oleh data lomba, jadi tidak bisa dihapus.');
        }

        $level->delete();

        return redirect()->route('admin.levels.index')->with('success', 'Tingkat Lomba berhasil dihapus.');
    }

    private function rules(?int $id = null): array
    {
        $ignore = $id ? ','.$id : '';

        return [
            'name' => 'required|string|max:255|unique:levels,name'.$ignore,
            'sort_order' => 'required|integer|min:1|max:99',
        ];
    }

    private function formData(Level $item): array
    {
        return [
            'title' => 'Tingkat Lomba',
            'route' => 'admin.levels',
            'item' => $item,
            'fields' => [
                'name' => ['label' => 'Nama tingkat', 'type' => 'text', 'required' => true],
                'sort_order' => ['label' => 'Urutan', 'type' => 'number', 'required' => true, 'hint' => 'Angka lebih besar berarti tingkat lebih tinggi'],
            ],
        ];
    }
}
