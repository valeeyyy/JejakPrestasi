<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompetitionCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompetitionCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search', '');
        $items = CompetitionCategory::where('name', 'like', '%'.$search.'%')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.master.index', [
            'title' => 'Kategori Lomba',
            'route' => 'admin.categories',
            'items' => $items,
            'columns' => ['name' => 'Kategori'],
        ]);
    }

    public function create(): View
    {
        return view('admin.master.form', $this->formData(new CompetitionCategory));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        CompetitionCategory::create($data);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori Lomba berhasil ditambahkan.');
    }

    public function edit(CompetitionCategory $category): View
    {
        return view('admin.master.form', $this->formData($category));
    }

    public function update(Request $request, CompetitionCategory $category): RedirectResponse
    {
        $data = $request->validate($this->rules($category->id));
        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori Lomba berhasil diperbarui.');
    }

    public function destroy(CompetitionCategory $category): RedirectResponse
    {
        if ($category->competitions()->exists()) {
            return back()->with('error', 'Kategori Lomba ini masih dipakai oleh data lomba, jadi tidak bisa dihapus.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Kategori Lomba berhasil dihapus.');
    }

    private function rules(?int $id = null): array
    {
        $ignore = $id ? ','.$id : '';

        return [
            'name' => 'required|string|max:255|unique:competition_categories,name'.$ignore,
        ];
    }

    private function formData(CompetitionCategory $item): array
    {
        return [
            'title' => 'Kategori Lomba',
            'route' => 'admin.categories',
            'item' => $item,
            'fields' => [
                'name' => ['label' => 'Nama kategori', 'type' => 'text', 'required' => true],
            ],
        ];
    }
}
