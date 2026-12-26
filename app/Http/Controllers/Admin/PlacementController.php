<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Placement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlacementController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search', '');
        $items = Placement::where('name', 'like', '%'.$search.'%')
            ->orderBy('rank_order')
            ->paginate(10)
            ->withQueryString();

        return view('admin.master.index', [
            'title' => 'Peringkat',
            'route' => 'admin.placements',
            'items' => $items,
            'columns' => ['name' => 'Peringkat', 'rank_order' => 'Urutan', 'is_winner' => 'Dihitung juara'],
        ]);
    }

    public function create(): View
    {
        return view('admin.master.form', $this->formData(new Placement));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $data['is_winner'] = $request->boolean('is_winner');
        Placement::create($data);

        return redirect()->route('admin.placements.index')->with('success', 'Peringkat berhasil ditambahkan.');
    }

    public function edit(Placement $placement): View
    {
        return view('admin.master.form', $this->formData($placement));
    }

    public function update(Request $request, Placement $placement): RedirectResponse
    {
        $data = $request->validate($this->rules($placement->id));
        $data['is_winner'] = $request->boolean('is_winner');
        $placement->update($data);

        return redirect()->route('admin.placements.index')->with('success', 'Peringkat berhasil diperbarui.');
    }

    public function destroy(Placement $placement): RedirectResponse
    {
        if ($placement->achievements()->exists()) {
            return back()->with('error', 'Peringkat ini masih dipakai oleh data prestasi, jadi tidak bisa dihapus.');
        }

        $placement->delete();

        return redirect()->route('admin.placements.index')->with('success', 'Peringkat berhasil dihapus.');
    }

    private function rules(?int $id = null): array
    {
        $ignore = $id ? ','.$id : '';

        return [
            'name' => 'required|string|max:255|unique:placements,name'.$ignore,
            'rank_order' => 'required|integer|min:1|max:99',
            'is_winner' => 'boolean',
        ];
    }

    private function formData(Placement $item): array
    {
        return [
            'title' => 'Peringkat',
            'route' => 'admin.placements',
            'item' => $item,
            'fields' => [
                'name' => ['label' => 'Nama peringkat', 'type' => 'text', 'required' => true],
                'rank_order' => ['label' => 'Urutan', 'type' => 'number', 'required' => true, 'hint' => '1 untuk peringkat tertinggi (Juara 1)'],
                'is_winner' => ['label' => 'Dihitung sebagai juara di dashboard', 'type' => 'checkbox'],
            ],
        ];
    }
}
