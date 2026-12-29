<section class="rounded-lg bg-white p-5 shadow-sm {{ $class }}">
    <h2 class="font-bold text-orange-600">{{ $title }}</h2>
    @if ($note)
        <p class="mt-1 text-xs text-gray-500">{{ $note }}</p>
    @endif

    @if ($counts->sum() === 0)
        <p class="py-16 text-center text-sm text-gray-500">Belum ada prestasi yang disetujui.</p>
    @else
        <div class="relative mt-4 h-64">
            <canvas id="{{ $id }}" role="img" aria-label="Grafik {{ strtolower($title) }}"
                data-labels="{{ $counts->keys()->toJson() }}"
                data-counts="{{ $counts->values()->toJson() }}"
                data-selected="{{ $selectedYear }}"></canvas>
        </div>
        <details class="mt-4 text-sm">
            <summary class="cursor-pointer text-gray-500 hover:text-orange-600">Lihat angka</summary>
            <table class="mt-2 w-full text-left">
                <tbody class="divide-y divide-gray-100">
                    @foreach ($counts as $label => $count)
                        <tr>
                            <th class="py-1.5 font-normal text-gray-600">{{ $label }}</th>
                            <td class="py-1.5 text-right font-semibold">{{ $count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </details>
    @endif
</section>
