@extends('shared.page')

@php
    $editing = $achievement->exists;
    $competition = $achievement->competition;
    $selectedPlacements = collect(old('placements', $achievement->placements?->pluck('id')->all() ?? []))->map(fn ($id) => (int) $id);
    $selectedMembers = collect(old('members', $editing ? $achievement->students->pluck('id')->all() : []))->map(fn ($id) => (int) $id);
    $advisor = fn ($order) => $achievement->lecturers?->firstWhere('pivot.advisor_order', $order)?->id;
@endphp

@section('title', $editing ? 'Ubah prestasi' : 'Input prestasi')

@section('header')
    <div>
        <h1 class="text-2xl font-bold">{{ $editing ? 'Ubah prestasi' : 'Input prestasi' }}</h1>
        <p class="mt-1 text-sm text-gray-500">Lomba tim cukup diinput sekali, anggota yang kamu pilih otomatis terhubung.</p>
    </div>
    <a href="{{ route('student.achievements.index') }}" class="inline-flex cursor-pointer items-center justify-center rounded-md px-4 py-2 text-sm font-semibold border border-gray-200 bg-white text-gray-700 hover:bg-gray-50">&larr; Prestasi Saya</a>
@endsection

@section('content')
    @if ($editing && $achievement->status === 'revision')
        <div class="mb-6 rounded-lg border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-800">
            <span class="font-semibold">Catatan revisi dari SA:</span> {{ $achievement->verification_note }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">Ada {{ $errors->count() }} isian yang perlu diperbaiki.</div>
    @endif

    <form method="POST" enctype="multipart/form-data"
          action="{{ $editing ? route('student.achievements.update', $achievement) : route('student.achievements.store') }}"
          class="grid gap-6 lg:grid-cols-3">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="space-y-6 lg:col-span-2">
            <section class="rounded-lg bg-white p-5 shadow-sm">
                <h2 class="mb-4 font-bold text-orange-600">1. Data lomba</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    @include('shared.field', ['class' => 'sm:col-span-2', 'name' => 'competition_name', 'label' => 'Nama lomba', 'value' => $competition?->name, 'required' => true])
                    @include('shared.field', ['class' => 'sm:col-span-2', 'name' => 'organizer', 'label' => 'Penyelenggara', 'value' => $competition?->organizer, 'required' => true])
                    @include('shared.field', ['name' => 'level_id', 'label' => 'Tingkat', 'type' => 'select', 'options' => $levels, 'value' => $competition?->level_id, 'required' => true])
                    @include('shared.field', ['name' => 'category_id', 'label' => 'Kategori', 'type' => 'select', 'options' => $categories, 'value' => $competition?->category_id, 'required' => true])
                    @include('shared.field', ['name' => 'start_date', 'label' => 'Tanggal mulai', 'type' => 'date', 'value' => $competition?->start_date?->format('Y-m-d'), 'required' => true])
                    @include('shared.field', ['name' => 'end_date', 'label' => 'Tanggal selesai', 'type' => 'date', 'value' => $competition?->end_date?->format('Y-m-d'), 'required' => true])
                    @include('shared.field', ['class' => 'sm:col-span-2', 'name' => 'description', 'label' => 'Deskripsi singkat lomba', 'type' => 'textarea', 'value' => $achievement->description, 'required' => true])
                </div>
            </section>

            <section class="rounded-lg bg-white p-5 shadow-sm">
                <h2 class="mb-4 font-bold text-orange-600">2. Hasil dan pembimbing</h2>
                <p class="mb-1 block text-sm font-medium text-gray-700">Peringkat yang diraih <span class="text-red-500">*</span></p>
                <p class="mb-3 text-xs text-gray-500">Boleh lebih dari satu, misalnya Juara 2 dan Best Paper di lomba yang sama.</p>
                <div class="grid gap-2 sm:grid-cols-3">
                    @foreach ($placements as $placement)
                        <label class="flex cursor-pointer items-center gap-2 rounded-md border border-gray-200 px-3 py-2 text-sm has-[:checked]:border-orange-500 has-[:checked]:bg-orange-50">
                            <input type="checkbox" name="placements[]" value="{{ $placement->id }}" class="accent-orange-600" @checked($selectedPlacements->contains($placement->id))>
                            {{ $placement->name }}
                        </label>
                    @endforeach
                </div>
                @error('placements')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror

                @include('shared.field', ['class' => 'mt-4', 'name' => 'title_detail', 'label' => 'Detail gelar (opsional)', 'hint' => 'Contoh: Juara 2 Kategori Mobile App', 'value' => $achievement->placements?->first()?->pivot?->title_detail])

                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    @include('shared.field', ['name' => 'lecturer_1', 'label' => 'Dosen pembimbing 1', 'type' => 'select', 'options' => $lecturers, 'value' => $advisor(1)])
                    @include('shared.field', ['name' => 'lecturer_2', 'label' => 'Dosen pembimbing 2', 'type' => 'select', 'options' => $lecturers, 'value' => $advisor(2)])
                </div>
            </section>
        </div>

        <div class="space-y-6">
            <section class="rounded-lg bg-white p-5 shadow-sm">
                <h2 class="mb-4 font-bold text-orange-600">3. Anggota tim</h2>
                <p class="mb-3 text-xs text-gray-500">{{ $editing ? 'Kamu dan pembuat prestasi ini selalu tercatat sebagai anggota.' : 'Kamu otomatis tercatat sebagai ketua. Kosongkan jika lomba individu.' }}</p>
                <input type="search" placeholder="Cari nama atau prodi..." class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-orange-500 focus:outline-none mb-3" data-filter="#member-list">
                <div id="member-list" class="max-h-72 space-y-1 overflow-y-auto pr-1">
                    @foreach ($classmates as $mate)
                        <label data-filter-item="{{ strtolower($mate->user->name.' '.$mate->studyProgram->name) }}" class="flex cursor-pointer items-center gap-3 rounded-md px-2 py-2 text-sm hover:bg-gray-50 has-[:checked]:bg-orange-50">
                            <input type="checkbox" name="members[]" value="{{ $mate->id }}" class="accent-orange-600" @checked($selectedMembers->contains($mate->id))>
                            <span>
                                <span class="block font-medium">{{ $mate->user->name }}</span>
                                <span class="block text-xs text-gray-500">{{ $mate->studyProgram->name }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('members.*')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </section>

            <section class="rounded-lg bg-white p-5 shadow-sm">
                <h2 class="mb-4 font-bold text-orange-600">4. Bukti</h2>
                <div class="space-y-4">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700" for="certificate">Sertifikat @unless ($editing)<span class="text-red-500">*</span>@endunless</label>
                        <input id="certificate" type="file" name="certificate" accept=".jpg,.jpeg,.png,.pdf" class="block w-full text-sm file:mr-3 file:rounded-md file:border-0 file:bg-orange-50 file:px-3 file:py-2 file:font-semibold file:text-orange-700">
                        <p class="mt-1 text-xs text-gray-500">JPG, PNG, atau PDF, maksimal 2 MB.@if ($editing) Kosongkan jika tidak diganti.@endif</p>
                        @error('certificate')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700" for="photos">Foto dokumentasi</label>
                        <input id="photos" type="file" name="photos[]" multiple accept=".jpg,.jpeg,.png" class="block w-full text-sm file:mr-3 file:rounded-md file:border-0 file:bg-orange-50 file:px-3 file:py-2 file:font-semibold file:text-orange-700">
                        <p class="mt-1 text-xs text-gray-500">Maksimal 3 foto, masing-masing 2 MB.</p>
                        @error('photos')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        @error('photos.*')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </section>

            <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-md px-4 py-2 text-sm font-semibold bg-orange-600 text-white hover:bg-orange-700 w-full py-3">{{ $editing ? 'Simpan dan kirim ulang' : 'Kirim untuk diverifikasi' }}</button>
        </div>
    </form>

    @push('scripts')
        <script>
            document.querySelectorAll('[data-filter]').forEach((input) => {
                const items = document.querySelectorAll(input.dataset.filter + ' [data-filter-item]');
                input.addEventListener('input', () => {
                    const term = input.value.toLowerCase();
                    items.forEach((item) => item.classList.toggle('hidden', !item.dataset.filterItem.includes(term)));
                });
            });
        </script>
    @endpush
@endsection
