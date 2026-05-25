<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAttendanceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->user()?->isTeacher() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'student_id' => ['required', 'exists:users,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'score' => ['required', 'numeric', 'min:0', 'max:100'],
            'recorded_at' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'student_id.required' => 'Please select a student.',
            'subject_id.required' => 'Please select a subject.',
            'score.required' => 'Attendance percentage is required.',
            'score.numeric' => 'Attendance must be a valid number.',
            'score.min' => 'Attendance cannot be negative.',
            'score.max' => 'Attendance cannot exceed 100%.',
            'recorded_at.required' => 'Date is required.',
            'recorded_at.date' => 'Please enter a valid date.',
        ];
    }
}
