<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAnnouncementRequest extends FormRequest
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
            'unit_code' => 'nullable|string|in:lpm,lp2m',
            'title' => 'required|max:255',
            'excerpt' => 'nullable|string',
            'content' => 'required',
            'status' => 'required|in:draft,publish',
            'publish_date' => 'nullable|date',
            'download_url' => 'nullable|url|max:2048',
        ];
    }
}
