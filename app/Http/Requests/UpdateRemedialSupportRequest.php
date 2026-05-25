<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRemedialSupportRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        if (auth()->user()?->isStudent()) {
            return [
                'progress_percent' => ['required', 'integer', 'min:0', 'max:100'],
                'status' => ['required', 'in:assigned,in_progress,completed'],
                'student_notes' => ['nullable', 'string', 'max:5000'],
                'student_attachment' => ['nullable', 'file', 'max:10240'],
            ];
        }

        return [
            'student_id' => ['required', 'exists:users,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'task_title' => ['required', 'string', 'max:255'],
            'task_details' => ['required', 'string', 'max:5000'],
            'recommendation' => ['required', 'string', 'max:5000'],
            'resource_title' => ['nullable', 'string', 'max:255'],
            'resource_file' => ['nullable', 'file', 'max:10240'],
            'quiz_title' => ['nullable', 'string', 'max:255'],
            'quiz_url' => ['nullable', 'url', 'max:500'],
            'progress_percent' => ['required', 'integer', 'min:0', 'max:100'],
            'status' => ['required', 'in:assigned,in_progress,completed'],
            'student_notes' => ['nullable', 'string', 'max:5000'],
            'due_date' => ['nullable', 'date'],
        ];
    }
}
