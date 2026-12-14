<?php

namespace App\Http\Requests;

use App\Support\PublicStorageHelper;
use Illuminate\Foundation\Http\FormRequest;

class FacultyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|max:255',
            'dean' => 'nullable|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:10240',
            'description' => 'nullable'
        ];
    }

    public function messages(): array
    {
        return PublicStorageHelper::validationMessages([
            'logo' => ['label' => 'Logo Fakultas', 'max_mb' => 10],
        ]);
    }
}
