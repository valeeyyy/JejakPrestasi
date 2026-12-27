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
                        <div class="mt-2 flex flex-wrap items-center gap-3">
                            <button type="button" id="btn-paraphrase" class="inline-flex cursor-pointer items-center justify-center rounded-md px-4 py-2 text-sm font-semibold border border-gray-200 bg-white text-gray-700 hover:bg-gray-50 border-orange-500 text-orange-700"
                                data-url="{{ route('student.experience.paraphrase', $achievement) }}">
                                ✨ Rapikan dengan AI
                            </button>
                            <span id="ai-status" class="text-sm text-gray-500"></span>
                        </div>
                    </div>

                    <div id="ai-suggestion" class="hidden rounded-lg border border-dashed border-orange-500 bg-orange-50/60 p-4">
                        <p class="mb-2 text-xs font-semibold tracking-wide text-orange-700 uppercase">Saran dari AI</p>
                        <p id="ai-text" class="text-sm leading-relaxed whitespace-pre-line text-gray-800"></p>
                        <div class="mt-3 flex gap-2">
                            <button type="button" id="btn-use" class="inline-flex cursor-pointer items-center justify-center rounded-md px-4 py-2 text-sm font-semibold bg-orange-600 text-white hover:bg-orange-700">Pakai versi ini</button>
                            <button type="button" id="btn-dismiss" class="inline-flex cursor-pointer items-center justify-center rounded-md px-4 py-2 text-sm font-semibold border border-gray-200 bg-white text-gray-700 hover:bg-gray-50">Tolak</button>
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700" for="experience_paraphrased">Versi rapi untuk profil dan CV</label>
                        <textarea id="experience_paraphrased" name="experience_paraphrased" rows="6" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-orange-500 focus:outline-none"
                            placeholder="Opsional. Isi sendiri atau pakai saran AI, lalu edit sesukamu.">{{ old('experience_paraphrased', $member->experience_paraphrased) }}</textarea>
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

    @push('scripts')
        <script>
            const btn = document.getElementById('btn-paraphrase');
            const status = document.getElementById('ai-status');
            const box = document.getElementById('ai-suggestion');
            const out = document.getElementById('ai-text');

            btn.addEventListener('click', async () => {
                const story = document.getElementById('experience').value.trim();
                if (story.length < 30) {
                    status.textContent = 'Tulis cerita minimal 30 karakter dulu.';
                    return;
                }
                btn.disabled = true;
                status.textContent = 'Sedang merapikan...';
                try {
                    const res = await fetch(btn.dataset.url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('input[name=_token]').value,
                        },
                        body: JSON.stringify({ experience: story }),
                    });
                    const data = await res.json().catch(() => ({}));
                    if (res.status === 429) throw new Error('Batas 10 kali rapikan per jam sudah tercapai. Coba lagi nanti.');
                    if (!res.ok) throw new Error(data.message || 'AI gagal merapikan cerita.');
                    out.textContent = data.text;
                    box.classList.remove('hidden');
                    status.textContent = '';
                } catch (e) {
                    status.textContent = e.message;
                } finally {
                    btn.disabled = false;
                }
            });

            document.getElementById('btn-use').addEventListener('click', () => {
                document.getElementById('experience_paraphrased').value = out.textContent;
                box.classList.add('hidden');
                status.textContent = 'Saran dipakai. Kamu masih bisa mengeditnya sebelum menyimpan.';
            });
            document.getElementById('btn-dismiss').addEventListener('click', () => box.classList.add('hidden'));
        </script>
    @endpush
@endsection
