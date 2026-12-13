<?php

namespace App\Http\Requests;

use App\Support\PublicStorageHelper;
use Illuminate\Foundation\Http\FormRequest;

class NewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'faculty_id' => 'nullable|exists:faculties,id',
            'study_program_id' => 'nullable|exists:study_programs,id',
            'title' => 'required|max:255',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg,gif|max:10240',
            'content' => 'required',
            'status' => 'required|in:draft,publish',
            'published_at' => 'nullable|date',
        ];
    }

    public function messages(): array
    {
        return array_merge(
            PublicStorageHelper::validationMessages([
                'thumbnail' => ['label' => 'Thumbnail berita', 'max_mb' => 10],
            ]),
            [
                'thumbnail.mimes' => 'Format gambar thumbnail harus JPG, JPEG, PNG, WEBP, SVG, atau GIF.',
            ]
        );
    }
}
