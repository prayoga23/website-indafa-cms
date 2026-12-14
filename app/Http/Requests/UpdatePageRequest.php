<?php

namespace App\Http\Requests;

use App\Support\PublicStorageHelper;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePageRequest extends FormRequest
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

        'faculty_id' =>
            'nullable|exists:faculties,id',

        'study_program_id' =>
            'nullable|exists:study_programs,id',

        'title' =>
            'required|max:255',

        'content' =>
            'required',

        'featured_image' =>
            'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:10240',

        'status' =>
            'required'
    ];
}

    public function messages(): array
    {
        return PublicStorageHelper::validationMessages([
            'featured_image' => ['label' => 'Gambar Utama Halaman', 'max_mb' => 10],
        ]);
    }
}
