<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AchievementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->student !== null;
    }

    public function rules(): array
    {
        $creating = $this->isMethod('post');
        $self = $this->user()->student?->id;

        return [
            'competition_name' => 'required|string|max:255',
            'organizer' => 'required|string|max:255',
            'level_id' => 'required|exists:levels,id',
            'category_id' => 'required|exists:competition_categories,id',
            'start_date' => 'required|date|before_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'description' => 'required|string|min:20|max:2000',

            'placements' => 'required|array|min:1',
            'placements.*' => 'distinct|exists:placements,id',
            'title_detail' => 'nullable|string|max:255',

            'lecturer_1' => 'nullable|required_with:lecturer_2|exists:lecturers,id',
            'lecturer_2' => 'nullable|exists:lecturers,id|different:lecturer_1',

            'members' => 'nullable|array|max:9',
            'members.*' => 'distinct|exists:students,id|not_in:'.$self,

            'certificate' => ($creating ? 'required' : 'nullable').'|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'photos' => 'nullable|array|max:3',
            'photos.*' => 'image|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'placements.required' => 'Pilih minimal satu peringkat.',
            'lecturer_2.different' => 'Pembimbing 2 harus berbeda dengan pembimbing 1.',
            'lecturer_1.required_with' => 'Pilih pembimbing 1 dulu sebelum pembimbing 2.',
            'members.*.not_in' => 'Kamu otomatis tercatat sebagai ketua, tidak perlu dipilih lagi.',
            'certificate.max' => 'Ukuran sertifikat maksimal 2 MB.',
            'photos.*.max' => 'Ukuran setiap foto maksimal 2 MB.',
        ];
    }

    public function attributes(): array
    {
        return [
            'competition_name' => 'nama lomba',
            'organizer' => 'penyelenggara',
            'level_id' => 'tingkat',
            'category_id' => 'kategori',
            'start_date' => 'tanggal mulai',
            'end_date' => 'tanggal selesai',
            'description' => 'deskripsi',
            'certificate' => 'sertifikat',
            'photos.*' => 'foto',
        ];
    }
}
