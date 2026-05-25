<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRemedialPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()?->isTeacher() || auth()->user()?->isAdmin();
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'student_id' => ['required', 'exists:users,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'recommendation' => ['required', 'string', 'max:2000'],
            'status' => ['required', 'in:pending,in_progress,completed'],
            'progress_notes' => ['nullable', 'string', 'max:2000'],
            'started_at' => ['nullable', 'date'],
            'completed_at' => ['nullable', 'date'],
        ];
    }
}