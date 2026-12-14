<?php

namespace App\Http\Requests;

use App\Support\PublicStorageHelper;
use Illuminate\Foundation\Http\FormRequest;

class LecturerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
{
    return [
        'faculty_id' => 'required|exists:faculties,id',
        'study_program_id' => 'required|exists:study_programs,id',

        'name' => 'required|max:255',
        'nidn' => 'nullable|max:50',
        'position' => 'nullable|max:255',
        'education' => 'nullable|max:255',

        'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:10240',

        'bio' => 'nullable',
    ];
}

    public function messages(): array
    {
        return PublicStorageHelper::validationMessages([
            'photo' => ['label' => 'Foto Dosen', 'max_mb' => 10],
        ]);
    }
}
