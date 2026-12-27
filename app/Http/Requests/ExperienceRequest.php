<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExperienceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->student !== null;
    }

    public function rules(): array
    {
        return [
            'role' => 'required|string|max:100',
            'experience' => 'required|string|min:30|max:3000',
            'experience_paraphrased' => 'nullable|string|max:3000',
            'reflection' => 'nullable|string|max:1500',
            'skills' => 'nullable|array|max:10',
            'skills.*' => 'exists:skills,id',
            'new_skills' => 'nullable|string|max:255',
        ];
    }

    public function attributes(): array
    {
        return [
            'role' => 'peran',
            'experience' => 'cerita pengalaman',
            'experience_paraphrased' => 'versi rapi',
            'reflection' => 'refleksi',
        ];
    }
}
