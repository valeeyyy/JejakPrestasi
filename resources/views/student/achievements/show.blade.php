@extends('shared.page')

@section('title', $achievement->competition->name)

@section('header')
    <div>
        <div class="mb-2 flex flex-wrap items-center gap-2">
            @include('student.achievements.status', ['status' => $achievement->status])
            <span class="rounded bg-orange-50 px-2 py-0.5 text-xs font-semibold text-orange-700">{{ $achievement->competition->level->name }}</span>
            <span class="rounded bg-gray-200 px-2 py-0.5 text-xs font-semibold text-gray-700">{{ $achievement->competition->category->name }}</span>
        </div>
        <h1 class="text-2xl font-bold">{{ $achievement->competition->name }}</h1>
        <p class="text-sm text-gray-500">{{ $achievement->competition->organizer }} · {{ $achievement->competition->start_date->translatedFormat('d M Y') }} - {{ $achievement->competition->end_date->translatedFormat('d M Y') }}</p>
    </div>
    <div class="flex gap-2">
        @can('update', $achievement)
            <a href="{{ route('student.achievements.edit', $achievement) }}" class="inline-flex cursor-pointer items-center justify-center rounded-md px-4 py-2 text-sm font-semibold bg-orange-600 text-white hover:bg-orange-700">Ubah</a>
        @endcan
        @can('delete', $achievement)
            <form method="POST" action="{{ route('student.achievements.destroy', $achievement) }}" onsubmit="return confirm('Hapus prestasi ini untuk semua anggota tim?')">
                @csrf @method('DELETE')
                <button class="inline-flex cursor-pointer items-center justify-center rounded-md px-4 py-2 text-sm font-semibold bg-red-600 text-white hover:bg-red-700" type="submit">Hapus</button>
            </form>
        @endcan
    </div>
@endsection

@section('content')
    @if ($achievement->verification_note)
        <div class="mb-6 rounded-lg border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-800">
            <span class="font-semibold">Catatan SA:</span> {{ $achievement->verification_note }}
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <section class="rounded-lg bg-white p-5 shadow-sm">
                <h2 class="mb-4 font-bold text-orange-600">Hasil</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach ($achievement->placements as $placement)
                        <span class="rounded-full bg-orange-600 px-3 py-1 text-sm font-semibold text-white">{{ $placement->name }}</span>
                    @endforeach
                </div>
                @if ($detail = $achievement->placements->first()?->pivot->title_detail)
                    <p class="mt-2 text-sm text-gray-600">{{ $detail }}</p>
                @endif
                <p class="mt-4 text-sm leading-relaxed text-gray-700">{{ $achievement->description }}</p>
            </section>

            @php($mine = $achievement->students->firstWhere('id', auth()->user()->student?->id))
            @if ($mine)
                <section class="rounded-lg bg-white p-5 shadow-sm">
                    <h2 class="mb-4 font-bold text-orange-600">Pengalaman saya</h2>
                    @if ($mine->pivot->experience)
                        <p class="text-sm font-semibold text-gray-500">{{ $mine->pivot->role }}</p>
                        <p class="mt-2 text-sm leading-relaxed whitespace-pre-line text-gray-700">{{ $mine->pivot->experience_paraphrased ?: $mine->pivot->experience }}</p>
                        @if ($mine->pivot->reflection)
                            <p class="mt-3 border-l-4 border-orange-500 pl-3 text-sm text-gray-600 italic">{{ $mine->pivot->reflection }}</p>
                        @endif
                        <a href="{{ route('student.experience.edit', $achievement) }}" class="inline-flex cursor-pointer items-center justify-center rounded-md px-4 py-2 text-sm font-semibold border border-gray-200 bg-white text-gray-700 hover:bg-gray-50 mt-4">Ubah pengalaman</a>
                    @else
                        <p class="text-sm text-gray-600">Kamu belum menceritakan pengalamanmu di lomba ini. Cerita inilah yang nanti tampil di profil dan CV.</p>
                        <a href="{{ route('student.experience.edit', $achievement) }}" class="inline-flex cursor-pointer items-center justify-center rounded-md px-4 py-2 text-sm font-semibold bg-orange-600 text-white hover:bg-orange-700 mt-4">Isi pengalaman saya</a>
                    @endif
                </section>
            @endif

            <section class="rounded-lg bg-white p-5 shadow-sm">
                <h2 class="mb-4 font-bold text-orange-600">Anggota tim</h2>
                <ul class="divide-y divide-gray-100">
                    @foreach ($achievement->students as $member)
                        <li class="flex items-center justify-between py-3">
                            <div class="flex items-center gap-3">
                                <span class="grid h-9 w-9 place-items-center rounded-full bg-orange-100 text-sm font-bold text-orange-700">{{ \Illuminate\Support\Str::of($member->user->name)->explode(' ')->take(2)->map(fn ($w) => $w[0])->join('') }}</span>
                                <span>
                                    <span class="block font-medium">{{ $member->user->name }}</span>
                                    <span class="block text-xs text-gray-500">{{ $member->pivot->role }}</span>
                                </span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </section>
        </div>

        <div class="space-y-6">
            <section class="rounded-lg bg-white p-5 shadow-sm">
                <h2 class="mb-4 font-bold text-orange-600">Dosen pembimbing</h2>
                @forelse ($achievement->lecturers as $lecturer)
                    <p class="text-sm"><span class="text-gray-500">Pembimbing {{ $lecturer->pivot->advisor_order }}:</span> {{ $lecturer->full_name }}</p>
                @empty
                    <p class="text-sm text-gray-500">Tanpa dosen pembimbing.</p>
                @endforelse
            </section>

            <section class="rounded-lg bg-white p-5 shadow-sm">
                <h2 class="mb-4 font-bold text-orange-600">Bukti</h2>
                <ul class="space-y-2 text-sm">
                    @forelse ($achievement->documents as $doc)
                        <li><a href="{{ asset('storage/'.$doc->file_path) }}" target="_blank" class="font-medium text-orange-600 hover:underline">{{ $doc->type === 'certificate' ? 'Sertifikat' : 'Foto dokumentasi' }} &nearr;</a></li>
                    @empty
                        <li class="text-gray-500">Belum ada file.</li>
                    @endforelse
                </ul>
            </section>

            <section class="rounded-lg bg-white p-5 shadow-sm">
                <h2 class="mb-4 font-bold text-orange-600">Riwayat</h2>
                <dl class="space-y-1 text-sm">
                    <div><dt class="inline text-gray-500">Dibuat oleh:</dt> <dd class="inline">{{ $achievement->creator->name }}</dd></div>
                    <div><dt class="inline text-gray-500">Terakhir diubah:</dt> <dd class="inline">{{ $achievement->editor?->name ?? '-' }}, {{ $achievement->updated_at->diffForHumans() }}</dd></div>
                </dl>
            </section>
        </div>
    </div>
@endsection
