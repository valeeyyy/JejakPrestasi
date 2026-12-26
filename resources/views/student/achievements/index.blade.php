@extends('shared.page')

@section('title', 'Prestasi Saya')

@section('header')
    <div>
        <h1 class="text-2xl font-bold">Prestasi Saya</h1>
        <p class="mt-1 text-sm text-gray-500">Semua prestasi kamu, termasuk lomba tim yang diinput temanmu.</p>
    </div>
    <a href="{{ route('student.achievements.create') }}" class="inline-flex cursor-pointer items-center justify-center rounded-md px-4 py-2 text-sm font-semibold bg-orange-600 text-white hover:bg-orange-700">+ Input prestasi</a>
@endsection

@section('content')
    @php($tabs = ['' => 'Semua', 'pending' => 'Menunggu', 'revision' => 'Revisi', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'])
    <div class="mb-5 flex flex-wrap gap-2">
        @foreach ($tabs as $key => $label)
            @php($total = $key === '' ? $counts->sum() : ($counts[$key] ?? 0))
            <a href="{{ route('student.achievements.index', array_filter(['status' => $key])) }}"
               class="rounded-full px-3 py-1.5 text-sm font-medium {{ request('status', '') === $key ? 'bg-orange-600 text-white' : 'bg-white text-gray-600 shadow-sm hover:text-orange-600' }}">
                {{ $label }} <span class="ml-1 opacity-75">{{ $total }}</span>
            </a>
        @endforeach
    </div>

    <div class="space-y-4">
        @forelse ($achievements as $achievement)
            <article class="flex flex-col gap-4 rounded-lg border-l-4 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between
                {{ ['pending' => 'border-amber-400', 'revision' => 'border-sky-400', 'approved' => 'border-green-500', 'rejected' => 'border-red-400'][$achievement->status] }}">
                <div class="min-w-0">
                    <div class="mb-1 flex flex-wrap items-center gap-2">
                        @include('student.achievements.status', ['status' => $achievement->status])
                        <span class="rounded bg-orange-50 px-2 py-0.5 text-xs font-semibold text-orange-700">{{ $achievement->competition->level->name }}</span>
                    </div>
                    <a href="{{ route('student.achievements.show', $achievement) }}" class="text-lg font-semibold text-gray-800 hover:text-orange-600">
                        {{ $achievement->placements->pluck('name')->join(', ') }} · {{ $achievement->competition->name }}
                    </a>
                    <p class="text-sm text-gray-500">{{ $achievement->competition->organizer }} · {{ $achievement->competition->end_date->translatedFormat('d M Y') }}</p>
                    @if ($achievement->status === 'revision' && $achievement->verification_note)
                        <p class="mt-2 rounded-md bg-sky-50 px-3 py-2 text-sm text-sky-800"><span class="font-semibold">Catatan SA:</span> {{ $achievement->verification_note }}</p>
                    @endif
                </div>
                <div class="flex shrink-0 gap-2">
                    <a href="{{ route('student.achievements.show', $achievement) }}" class="inline-flex cursor-pointer items-center justify-center rounded-md px-4 py-2 text-sm font-semibold border border-gray-200 bg-white text-gray-700 hover:bg-gray-50">Detail</a>
                    @can('update', $achievement)
                        <a href="{{ route('student.achievements.edit', $achievement) }}" class="inline-flex cursor-pointer items-center justify-center rounded-md px-4 py-2 text-sm font-semibold bg-orange-600 text-white hover:bg-orange-700">{{ $achievement->status === 'revision' ? 'Perbaiki' : 'Ubah' }}</a>
                    @endcan
                </div>
            </article>
        @empty
            <section class="rounded-lg bg-white p-5 shadow-sm">
                <div class="py-10 text-center">
                    <p class="font-semibold">Belum ada prestasi di sini.</p>
                    <p class="mt-1 text-sm text-gray-500">Mulai catat lomba pertamamu, lomba tim cukup diinput satu orang.</p>
                    <a href="{{ route('student.achievements.create') }}" class="inline-flex cursor-pointer items-center justify-center rounded-md px-4 py-2 text-sm font-semibold bg-orange-600 text-white hover:bg-orange-700 mt-4">Input prestasi</a>
                </div>
            </section>
        @endforelse
    </div>

    <div class="mt-6">{{ $achievements->links() }}</div>
@endsection
