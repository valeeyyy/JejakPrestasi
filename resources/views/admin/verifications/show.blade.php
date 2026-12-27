@extends('shared.page')

@section('title', 'Periksa prestasi')

@section('header')
    <div>
        <div class="mb-2 flex flex-wrap items-center gap-2">
            @include('shared.achievement-status', ['status' => $achievement->status])
            <span class="rounded bg-orange-50 px-2 py-0.5 text-xs font-semibold text-orange-700">{{ $achievement->competition->level->name }}</span>
            <span class="rounded bg-gray-200 px-2 py-0.5 text-xs font-semibold text-gray-700">{{ $achievement->competition->category->name }}</span>
        </div>
        <h1 class="text-2xl font-bold">{{ $achievement->competition->name }}</h1>
        <p class="text-sm text-gray-500">{{ $achievement->competition->organizer }} · {{ $achievement->competition->start_date->translatedFormat('d M Y') }} - {{ $achievement->competition->end_date->translatedFormat('d M Y') }}</p>
    </div>
    <a href="{{ route('admin.verifications.index') }}" class="inline-flex cursor-pointer items-center justify-center rounded-md px-4 py-2 text-sm font-semibold border border-gray-200 bg-white text-gray-700 hover:bg-gray-50">&larr; Daftar verifikasi</a>
@endsection

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <section class="rounded-lg bg-white p-5 shadow-sm">
                <h2 class="mb-4 font-bold text-orange-600">Data yang diajukan</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach ($achievement->placements as $placement)
                        <span class="rounded-full bg-orange-600 px-3 py-1 text-sm font-semibold text-white">{{ $placement->name }}</span>
                    @endforeach
                </div>
                <p class="mt-4 text-sm leading-relaxed text-gray-700">{{ $achievement->description }}</p>
                <dl class="mt-4 grid gap-2 text-sm sm:grid-cols-2">
                    <div><dt class="text-gray-500">Diajukan oleh</dt><dd>{{ $achievement->creator->name }}, {{ $achievement->created_at->translatedFormat('d M Y') }}</dd></div>
                    <div><dt class="text-gray-500">Pembimbing</dt><dd>{{ $achievement->lecturers->pluck('full_name')->join(', ') ?: '-' }}</dd></div>
                </dl>
            </section>

            <section class="rounded-lg bg-white p-5 shadow-sm">
                <h2 class="mb-4 font-bold text-orange-600">Anggota tim</h2>
                <ul class="divide-y divide-gray-100 text-sm">
                    @foreach ($achievement->students as $member)
                        <li class="flex justify-between py-2">
                            <span><span class="font-medium">{{ $member->user->name }}</span> <span class="text-gray-500">· {{ $member->nim }} · {{ $member->studyProgram->name }}</span></span>
                            <span class="text-gray-500">{{ $member->pivot->role }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>

            <section class="rounded-lg bg-white p-5 shadow-sm">
                <h2 class="mb-4 font-bold text-orange-600">Bukti</h2>
                @php($certificate = $achievement->documents->firstWhere('type', 'certificate'))
                @if ($certificate && \Illuminate\Support\Str::endsWith($certificate->file_path, ['.jpg', '.jpeg', '.png']))
                    <img src="{{ asset('storage/'.$certificate->file_path) }}" alt="Sertifikat" class="mb-3 max-h-96 rounded-md border">
                @endif
                <ul class="space-y-2 text-sm">
                    @forelse ($achievement->documents as $doc)
                        <li><a href="{{ asset('storage/'.$doc->file_path) }}" target="_blank" class="font-medium text-orange-600 hover:underline">{{ $doc->type === 'certificate' ? 'Sertifikat' : 'Foto dokumentasi' }} &nearr;</a></li>
                    @empty
                        <li class="text-gray-500">Mahasiswa belum mengunggah bukti.</li>
                    @endforelse
                </ul>
            </section>
        </div>

        <div>
            @can('verify', $achievement)
                <section class="rounded-lg bg-white p-5 shadow-sm">
                    <h2 class="mb-4 font-bold text-orange-600">Keputusan</h2>
                    <form method="POST" action="{{ route('admin.verifications.update', $achievement) }}" class="space-y-4">
                        @csrf @method('PATCH')
                        <div class="space-y-2">
                            @foreach (['approved' => ['Setujui', 'Tampil di profil dan dihitung di dashboard.'], 'revision' => ['Minta revisi', 'Mahasiswa memperbaiki lalu mengirim ulang.'], 'rejected' => ['Tolak', 'Tidak memenuhi syarat.']] as $key => [$label, $hint])
                                <label class="flex cursor-pointer gap-3 rounded-md border border-gray-200 p-3 has-[:checked]:border-orange-500 has-[:checked]:bg-orange-50">
                                    <input type="radio" name="decision" value="{{ $key }}" class="mt-1 accent-orange-600" @checked(old('decision') === $key) required>
                                    <span><span class="block font-semibold">{{ $label }}</span><span class="block text-xs text-gray-500">{{ $hint }}</span></span>
                                </label>
                            @endforeach
                            @error('decision')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                        @include('shared.field', ['name' => 'verification_note', 'label' => 'Catatan untuk mahasiswa', 'type' => 'textarea', 'hint' => 'Wajib untuk revisi dan penolakan.'])
                        <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-md px-4 py-2 text-sm font-semibold bg-orange-600 text-white hover:bg-orange-700 w-full">Simpan keputusan</button>
                    </form>
                </section>
            @else
                <section class="rounded-lg bg-white p-5 shadow-sm">
                    <h2 class="mb-4 font-bold text-orange-600">Hasil verifikasi</h2>
                    <dl class="space-y-2 text-sm">
                        <div><dt class="text-gray-500">Diverifikasi oleh</dt><dd>{{ $achievement->verifier?->name ?? '-' }}</dd></div>
                        <div><dt class="text-gray-500">Waktu</dt><dd>{{ $achievement->verified_at?->translatedFormat('d M Y H:i') ?? '-' }}</dd></div>
                        <div><dt class="text-gray-500">Catatan</dt><dd>{{ $achievement->verification_note ?: '-' }}</dd></div>
                    </dl>
                </section>
            @endcan
        </div>
    </div>
@endsection
