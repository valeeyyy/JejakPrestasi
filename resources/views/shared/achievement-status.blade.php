@php
    [$label, $color] = [
        'pending' => ['Menunggu', 'bg-amber-100 text-amber-800'],
        'revision' => ['Revisi', 'bg-sky-100 text-sky-800'],
        'approved' => ['Disetujui', 'bg-green-100 text-green-800'],
        'rejected' => ['Ditolak', 'bg-red-100 text-red-800'],
    ][$status];
@endphp

<span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $color }}">{{ $label }}</span>
