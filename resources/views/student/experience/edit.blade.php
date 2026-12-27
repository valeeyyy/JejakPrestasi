@php($chosen = collect(old('skills', $member->skills->pluck('id')->all()))->map(fn ($id) => (int) $id))

@extends('shared.page')

@section('title', 'Pengalaman saya')

@section('header')
    <div>
        <h1 class="text-2xl font-bold">Pengalaman saya</h1>
        <p class="mt-1 text-sm text-gray-500">{{ $achievement->placements->pluck('name')->join(', ').' · '.$achievement->competition->name }}</p>
    </div>
    <a href="{{ route('student.achievements.show', $achievement) }}" class="inline-flex cursor-pointer items-center justify-center rounded-md px-4 py-2 text-sm font-semibold border border-gray-200 bg-white text-gray-700 hover:bg-gray-50">&larr; Detail prestasi</a>
@endsection

@section('content')
    <div class="mb-6 rounded-lg border border-orange-100 bg-orange-50 px-4 py-3 text-sm text-orange-700">
        Isian ini milikmu sendiri. Cerita, refleksi, dan skill yang kamu tulis tidak mengubah data teman satu tim.
    </div>

    <form method="POST" action="{{ route('student.experience.update', $achievement) }}" class="grid gap-6 lg:grid-cols-3">
        @csrf @method('PUT')

        <div class="space-y-6 lg:col-span-2">
            <section class="rounded-lg bg-white p-5 shadow-sm">
                <h2 class="mb-4 font-bold text-orange-600">Cerita pengalaman</h2>
                <div class="space-y-4">
                    @include('shared.field', ['name' => 'role', 'label' => 'Peranmu di tim', 'hint' => 'Contoh: Ketua, UI Designer, Presenter', 'value' => $member->role, 'required' => true])

                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700" for="experience">Cerita asli <span class="text-red-500">*</span></label>
                        <textarea id="experience" name="experience" rows="7" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-orange-500 focus:outline-none" required
                            placeholder="Ceritakan apa yang kamu kerjakan, tantangannya, dan apa yang kamu pelajari...">{{ old('experience', $member->experience) }}</textarea>
                        @error('experience')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700" for="experience_paraphrased">Versi rapi untuk profil dan CV</label>
                        <textarea id="experience_paraphrased" name="experience_paraphrased" rows="6" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-orange-500 focus:outline-none"
                            placeholder="Opsional. Tulis versi singkat dan rapi dari ceritamu.">{{ old('experience_paraphrased', $member->experience_paraphrased) }}</textarea>
                        <p class="mt-1 text-xs text-gray-500">Jika kosong, profil memakai cerita asli. Cerita asli selalu tetap tersimpan.</p>
                        @error('experience_paraphrased')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    @include('shared.field', ['name' => 'reflection', 'label' => 'Refleksi', 'type' => 'textarea', 'hint' => 'Apa yang berubah dari cara berpikirmu setelah lomba ini?', 'value' => $member->reflection])
                </div>
            </section>
        </div>

        <div class="space-y-6">
            <section class="rounded-lg bg-white p-5 shadow-sm">
                <h2 class="mb-4 font-bold text-orange-600">Skill yang kamu pakai</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach ($skills as $skill)
                        <label class="cursor-pointer">
                            <input type="checkbox" name="skills[]" value="{{ $skill->id }}" class="peer sr-only" @checked($chosen->contains($skill->id))>
                            <span class="inline-block rounded-full border border-gray-300 px-3 py-1 text-sm text-gray-600 peer-checked:border-orange-600 peer-checked:bg-orange-600 peer-checked:text-white">{{ $skill->name }}</span>
                        </label>
                    @endforeach
                </div>
                @include('shared.field', ['class' => 'mt-4', 'name' => 'new_skills', 'label' => 'Skill lain', 'hint' => 'Pisahkan dengan koma, contoh: Flutter, Copywriting'])
            </section>

            <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-md px-4 py-2 text-sm font-semibold bg-orange-600 text-white hover:bg-orange-700 w-full py-3">Simpan pengalaman</button>
        </div>
    </form>

@endsection
