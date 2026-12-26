@php
    $tabs = [
        'admin.faculties' => 'Fakultas',
        'admin.study-programs' => 'Program Studi',
        'admin.levels' => 'Tingkat Lomba',
        'admin.categories' => 'Kategori Lomba',
        'admin.placements' => 'Peringkat',
        'admin.lecturers' => 'Dosen Pembimbing',
    ];
@endphp

<div class="mb-4 flex flex-wrap gap-2">
    @foreach ($tabs as $tabRoute => $label)
        <a href="{{ route($tabRoute.'.index') }}"
           class="rounded-full px-3 py-1.5 text-sm font-medium {{ $tabRoute === $route ? 'bg-orange-600 text-white' : 'bg-white text-gray-600 shadow-sm hover:text-orange-600' }}">
            {{ $label }}
        </a>
    @endforeach
</div>
