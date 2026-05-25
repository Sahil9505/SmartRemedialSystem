<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAssignmentSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()?->isTeacher() ?? false;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'teacher_feedback' => ['nullable', 'string', 'max:2000'],
            'grade' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:submitted,reviewed,needs_revision'],
        ];
    }
}
