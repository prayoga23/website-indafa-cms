<?php

namespace App\Http\Requests;

use App\Support\PublicStorageHelper;
use Illuminate\Foundation\Http\FormRequest;

class UpdateGalleryRequest extends FormRequest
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
            'faculty_id' => 'nullable|exists:faculties,id',
            'study_program_id' => 'nullable|exists:study_programs,id',
            'title' => 'required|max:255',
            'description' => 'nullable',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:10240',
            'status' => 'required'
        ];
    }

    public function messages(): array
    {
        return PublicStorageHelper::validationMessages([
            'cover_image' => ['label' => 'Cover Album', 'max_mb' => 10],
        ]);
    }
}
